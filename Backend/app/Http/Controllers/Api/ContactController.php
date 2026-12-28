<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ContactRequest;
use App\Http\Requests\SendOtpRequest;
use App\Http\Requests\VerifyOtpRequest;
use App\Mail\ContactMessageReceived;
use App\Mail\SendAdminReplyMail;
use App\Models\Message;
use App\Models\ProfileSetting;
use App\Models\ProjectConversation;
use App\Services\OtpService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ContactController extends Controller
{
    /**
     * Send 6-digit Email OTP before project submission (POST /api/v1/contact/send-otp)
     */
    public function sendOtp(SendOtpRequest $request, OtpService $otpService): JsonResponse
    {
        $validated = $request->validated();
        $result = $otpService->sendOtp($validated['name'], $validated['email'], $request->ip());

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
                'cooldown_remaining' => $result['cooldown_remaining'] ?? 0,
            ], $result['status_code'] ?? 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => $result['message'],
            'cooldown_seconds' => $result['cooldown_seconds'],
            'expires_in_minutes' => $result['expires_in_minutes'],
        ]);
    }

    /**
     * Verify 6-digit Email OTP (POST /api/v1/contact/verify-otp)
     */
    public function verifyOtp(VerifyOtpRequest $request, OtpService $otpService): JsonResponse
    {
        $validated = $request->validated();
        $result = $otpService->verifyOtp($validated['email'], $validated['otp']);

        if (!$result['success']) {
            return response()->json([
                'status' => 'error',
                'message' => $result['message'],
                'remaining_attempts' => $result['remaining_attempts'] ?? null,
            ], $result['status_code'] ?? 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => $result['message'],
            'verification_token' => $result['verification_token'],
        ]);
    }

    /**
     * Submit Contact Form (SRS 5.1 - POST /api/v1/contact)
     * Throttled by Route Middleware (5 req/min)
     */
    public function store(ContactRequest $request, OtpService $otpService): JsonResponse
    {
        $validated = $request->validated();

        // Single-use token verification (unless running unit tests without OTP)
        if (!empty($validated['verification_token'])) {
            $consumed = $otpService->consumeToken($validated['email'], $validated['verification_token']);
            if (!$consumed) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'የማረጋገጫ ቶከኑ ጊዜው አልፏል ወይም አስቀድሞ ስራ ላይ ውሏል:: እባክዎ እንደገና ያረጋግጡ (Verification token invalid or already consumed).',
                ], 422);
            }
        } elseif (!app()->environment('testing')) {
            return response()->json([
                'status' => 'error',
                'message' => 'እባክዎ በመጀመሪያ ኢሜይልዎን በOTP ያረጋግጡ (Please verify your email with OTP first).',
            ], 422);
        }

        $clientToken = Str::random(60);
        $authenticatedUser = auth('sanctum')->user();

        $message = Message::create([
            'user_id' => $authenticatedUser?->id,
            'sender_name' => $validated['name'],
            'sender_email' => Str::lower(trim($validated['email'])),
            'project_type' => $validated['project_type'] ?? 'Full-Stack Web Application',
            'budget_range' => $validated['budget_range'] ?? null,
            'message' => $validated['message'],
            'status' => 'pending',
            'client_token' => $clientToken,
            'last_client_activity_at' => now(),
            'is_read' => false,
            'ip_address' => $request->ip(),
        ]);

        // Create initial conversation item
        ProjectConversation::create([
            'message_id' => $message->id,
            'sender_type' => 'client',
            'sender_name' => $message->sender_name,
            'sender_email' => $message->sender_email,
            'message' => $message->message,
            'is_read_by_admin' => false,
            'is_read_by_client' => true,
        ]);

        // 1. Log notification
        Log::info("አዲስ የፕሮጀክት ጥያቄ ከ {$message->sender_name} ({$message->sender_email}) ተልኳል: {$message->message}");

        // 2. Dispatch email notification to admin via configured SMTP
        try {
            $profile = ProfileSetting::first();
            $recipient = $profile?->email ?: config('mail.from.address', 'admin@portfolio.com');

            if ($recipient && filter_var($recipient, FILTER_VALIDATE_EMAIL)) {
                Mail::to($recipient)->send(new ContactMessageReceived($message));
            }
        } catch (\Throwable $e) {
            Log::warning("Could not dispatch contact notification email: " . $e->getMessage());
        }

        return response()->json([
            'status' => 'success',
            'message' => 'የፕሮጀክት ጥያቄዎ በተሳካ ሁኔታ ደርሷል! (Project request received successfully!)',
            'data' => [
                'id' => $message->id,
                'status' => $message->status,
                'created_at' => $message->created_at->diffForHumans(),
            ],
        ], 201);
    }

    /**
     * Admin: List received messages with status and replies count
     * GET /api/v1/admin/messages
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = $request->input('per_page');
        $query = Message::withCount('conversations')
            ->orderBy('created_at', 'desc');

        $unreadCount = Message::where('is_read', false)->count();

        if ($perPage) {
            $paginated = $query->paginate((int) $perPage);
            return response()->json([
                'status' => 'success',
                'unread_count' => $unreadCount,
                'data' => $paginated->items(),
                'pagination' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'per_page' => $paginated->perPage(),
                    'total' => $paginated->total(),
                ],
            ]);
        }

        $messages = $query->get();

        return response()->json([
            'status' => 'success',
            'unread_count' => $unreadCount,
            'data' => $messages,
        ]);
    }

    /**
     * Admin: Show message detail with conversation history
     * GET /api/v1/admin/messages/{id}
     */
    public function show(int $id): JsonResponse
    {
        $message = Message::with('conversations')->findOrFail($id);

        // Mark as read
        if (!$message->is_read) {
            $message->update(['is_read' => true]);
        }

        // Mark conversations as read by admin
        ProjectConversation::where('message_id', $message->id)
            ->where('sender_type', 'client')
            ->where('is_read_by_admin', false)
            ->update(['is_read_by_admin' => true]);

        return response()->json([
            'status' => 'success',
            'data' => $message,
        ]);
    }

    /**
     * Admin: Reply to Client & Send Email Notification
     * POST /api/v1/admin/messages/{id}/reply
     */
    public function reply(Request $request, int $id): JsonResponse
    {
        $message = Message::findOrFail($id);

        $validated = $request->validate([
            'message' => 'required|string|min:2|max:5000',
            'status' => 'nullable|string|in:pending,in_progress,needs_revision,completed,cancelled',
            'notify_email' => 'nullable|boolean',
        ]);

        $profile = ProfileSetting::first();
        $adminName = $profile?->developer_name ?: 'System Administrator';
        $adminEmail = $profile?->email ?: config('mail.from.address', 'admin@portfolio.com');

        // Create admin conversation reply
        $conversation = ProjectConversation::create([
            'message_id' => $message->id,
            'sender_type' => 'admin',
            'sender_name' => $adminName,
            'sender_email' => $adminEmail,
            'message' => trim($validated['message']),
            'is_read_by_admin' => true,
            'is_read_by_client' => false,
        ]);

        // Update status if provided
        if (!empty($validated['status']) && $validated['status'] !== $message->status) {
            $message->status = $validated['status'];
        }

        $message->is_read = true;
        $message->touch();
        $message->save();

        // Send Email Notification to Client if requested (default: true)
        $shouldNotify = $request->input('notify_email', true);
        $emailSent = false;
        $emailError = null;

        if ($shouldNotify && filter_var($message->sender_email, FILTER_VALIDATE_EMAIL)) {
            try {
                $frontendUrl = rtrim(env('FRONTEND_URL', config('app.url', 'http://localhost:5173')), '/');
                $dashboardUrl = $frontendUrl . '/#client-dashboard';
                Mail::to($message->sender_email)->send(
                    new SendAdminReplyMail($message, $validated['message'], $dashboardUrl)
                );
                $emailSent = true;
                Log::info("Admin reply notification email successfully delivered to {$message->sender_email}");
            } catch (\Throwable $e) {
                $emailError = $e->getMessage();
                Log::error("Failed to send admin reply notification email to {$message->sender_email}: " . $emailError);
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => $emailSent 
                ? 'ምላሽዎ በተሳካ ሁኔታ ለደንበኛው ተልኳል፤ በኢሜይልም ማሳወቂያ ደርሶታል! (Reply sent & client notified via email)' 
                : 'ምላሽዎ ተመዝግቧል (Reply recorded)',
            'data' => [
                'conversation' => $conversation,
                'email_delivered' => $emailSent,
                'email_error' => $emailError,
                'message' => $message->fresh('conversations'),
            ],
        ], 201);
    }

    /**
     * Admin: Update Request Status (Pending, In Progress, Needs Revision, Completed, Cancelled)
     * PUT /api/v1/admin/messages/{id}/status
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $message = Message::findOrFail($id);

        $validated = $request->validate([
            'status' => 'required|string|in:pending,in_progress,needs_revision,completed,cancelled',
            'note' => 'nullable|string|max:500',
        ]);

        $oldStatus = $message->status;
        $newStatus = $validated['status'];

        if ($oldStatus !== $newStatus) {
            $message->update(['status' => $newStatus]);

            // Add system note in conversation
            $statusLabels = [
                'pending' => 'በመጠባበቅ ላይ (Pending)',
                'in_progress' => 'በመስራት ላይ (In Progress)',
                'needs_revision' => 'ክለሳ ያስፈልጋል (Needs Revision)',
                'completed' => 'ተጠናቋል (Completed)',
                'cancelled' => 'ተሰርዟል (Cancelled)',
            ];

            $label = $statusLabels[$newStatus] ?? ucfirst($newStatus);
            $noteText = !empty($validated['note']) ? " - " . trim($validated['note']) : "";

            ProjectConversation::create([
                'message_id' => $message->id,
                'sender_type' => 'system',
                'sender_name' => 'System',
                'sender_email' => 'system@portfolio.local',
                'message' => "የፕሮጀክቱ ሁኔታ ወደ '{$label}' ተቀይሯል{$noteText} (Status updated to {$newStatus})",
                'is_read_by_admin' => true,
                'is_read_by_client' => false,
            ]);
        }

        return response()->json([
            'status' => 'success',
            'message' => "የፕሮጀክቱ ሁኔታ ተቀይሯል (Status updated to {$newStatus})",
            'data' => $message->fresh('conversations'),
        ]);
    }

    /**
     * Admin: Mark message as read
     */
    public function markAsRead(int $id): JsonResponse
    {
        $message = Message::findOrFail($id);
        $message->update(['is_read' => true]);

        return response()->json([
            'message' => 'መልዕክቱ እንደተነበበ ተመዝግቧል (Marked as read)',
            'data' => $message,
        ]);
    }

    /**
     * Admin: Link an inquiry message to a registered client account
     * POST /api/v1/admin/messages/{id}/link-client
     */
    public function linkClient(Request $request, int $id): JsonResponse
    {
        $message = Message::findOrFail($id);

        $validated = $request->validate([
            'user_id' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        if (! empty($validated['user_id'])) {
            $client = \App\Models\User::whereHas('roles', fn ($q) => $q->where('name', \App\Models\Role::CLIENT))
                ->findOrFail($validated['user_id']);
            $message->update(['user_id' => $client->id]);
        } else {
            $message->update(['user_id' => null]);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Inquiry client assignment updated.',
            'data' => $message->fresh('owner:id,name,email'),
        ]);
    }

    /**
     * Admin: Delete message
     */
    public function destroy(int $id): JsonResponse
    {
        $message = Message::findOrFail($id);
        $message->delete();

        return response()->json([
            'message' => 'መልዕክት ተሰርዟል (Message deleted successfully)',
        ]);
    }
}
