<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Message;
use App\Models\Project;
use App\Models\ProjectConversation;
use App\Models\ProjectDocument;
use App\Models\ProjectUpdate;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ClientPortalController extends Controller
{
    /**
     * Authenticated Client Dashboard Overview
     * GET /api/v1/client/dashboard
     */
    public function dashboard(Request $request): JsonResponse
    {
        $user = $request->user()->load('clientProfile');

        $projects = $this->scopedProjectsQuery($user)
            ->withCount([
                'milestones',
                'milestones as completed_milestones_count' => fn ($q) => $q->where('status', 'completed'),
                'documents as visible_documents_count' => fn ($q) => $q->where('is_client_visible', true),
                'updates as public_updates_count' => fn ($q) => $q->where('is_internal', false),
            ])
            ->get()
            ->map(fn (Project $p) => $this->formatClientProjectSummary($p, $user));

        $inquiries = $this->scopedInquiriesQuery($user)
            ->withCount('conversations')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => [
                'client' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->primaryRole(),
                    'client_profile' => $user->clientProfile,
                ],
                'summary' => [
                    'assigned_projects_count' => $projects->count(),
                    'completed_projects_count' => $projects->where('delivery_status', 'completed')->count(),
                    'active_projects_count' => $projects->whereIn('delivery_status', ['planning', 'in_progress', 'in_review'])->count(),
                    'inquiries_count' => $inquiries->count(),
                ],
                'projects' => $projects->values(),
                'inquiries' => $inquiries,
            ],
        ]);
    }

    /**
     * List ONLY projects assigned to the authenticated client
     * GET /api/v1/client/projects
     */
    public function projects(Request $request): JsonResponse
    {
        $user = $request->user();

        $projects = $this->scopedProjectsQuery($user)
            ->withCount([
                'milestones',
                'milestones as completed_milestones_count' => fn ($q) => $q->where('status', 'completed'),
                'documents as visible_documents_count' => fn ($q) => $q->where('is_client_visible', true),
            ])
            ->get()
            ->map(fn (Project $p) => $this->formatClientProjectSummary($p, $user));

        return response()->json([
            'status' => 'success',
            'data' => $projects->values(),
        ]);
    }

    /**
     * Show one assigned project with strict server-side ownership & permission enforcement
     * GET /api/v1/client/projects/{projectId}
     */
    public function showProject(Request $request, int $projectId): JsonResponse
    {
        $user = $request->user();
        $project = Project::with(['skills', 'milestones'])->findOrFail($projectId);

        $assignment = $this->resolveProjectAccess($user, $project);
        if (! $assignment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access denied. This project is not assigned to your account.',
            ], 403);
        }

        $canViewDocs = $user->isAdmin() || (bool) $assignment['can_view_documents'];
        $canComment = $user->isAdmin() || (bool) $assignment['can_comment'];

        $documents = $canViewDocs
            ? $project->documents()->where('is_client_visible', true)->get()
            : collect();

        $updates = $project->updates()
            ->where('is_internal', false)
            ->with('author:id,name')
            ->get()
            ->map(fn (ProjectUpdate $u) => [
                'id' => $u->id,
                'sender_role' => $u->sender_role,
                'author_name' => $u->author?->name ?? ucfirst($u->sender_role),
                'body' => $u->body,
                'created_at' => $u->created_at?->toIso8601String(),
            ]);

        return response()->json([
            'status' => 'success',
            'data' => [
                'id' => $project->id,
                'title' => $project->title,
                'slug' => $project->slug,
                'category' => $project->category,
                'summary' => $project->summary,
                'description' => $project->description,
                'deliverables_summary' => $project->deliverables_summary,
                'delivery_status' => $project->delivery_status,
                'progress_percentage' => $project->progress_percentage,
                'target_launch_date' => $project->target_launch_date?->format('Y-m-d'),
                'thumbnail_url' => $project->thumbnail_url,
                'live_demo_url' => $project->live_demo_url,
                'skills' => $project->skills,
                'permissions' => [
                    'access_level' => $assignment['access_level'],
                    'can_view_documents' => $canViewDocs,
                    'can_comment' => $canComment,
                ],
                'milestones' => $project->milestones,
                'documents' => $documents->values(),
                'updates' => $updates->values(),
            ],
        ]);
    }

    /**
     * Client posts a message/comment on an assigned project
     * POST /api/v1/client/projects/{projectId}/updates
     */
    public function storeProjectUpdate(Request $request, int $projectId): JsonResponse
    {
        $user = $request->user();
        $project = Project::findOrFail($projectId);

        $assignment = $this->resolveProjectAccess($user, $project);
        if (! $assignment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access denied. This project is not assigned to your account.',
            ], 403);
        }

        if (! $user->isAdmin() && ! $assignment['can_comment']) {
            return response()->json([
                'status' => 'error',
                'message' => 'Commenting is disabled for your account on this project.',
            ], 403);
        }

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:5000'],
        ]);

        $update = ProjectUpdate::create([
            'project_id' => $project->id,
            'user_id' => $user->id,
            'sender_role' => $user->isAdmin() ? 'admin' : 'client',
            'body' => trim($validated['body']),
            'is_internal' => false,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Message posted to project timeline.',
            'data' => [
                'id' => $update->id,
                'sender_role' => $update->sender_role,
                'author_name' => $user->name,
                'body' => $update->body,
                'created_at' => $update->created_at?->toIso8601String(),
            ],
        ], 201);
    }

    /**
     * Authorized private document download
     * GET /api/v1/client/documents/{documentId}/download
     */
    public function downloadDocument(Request $request, int $documentId): StreamedResponse|JsonResponse
    {
        $user = $request->user();
        $document = ProjectDocument::with('project')->findOrFail($documentId);

        if (! $document->project) {
            abort(404);
        }

        $assignment = $this->resolveProjectAccess($user, $document->project);
        if (! $assignment) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access denied. You are not authorized to access this document.',
            ], 403);
        }

        if (! $user->isAdmin() && (! $assignment['can_view_documents'] || ! $document->is_client_visible)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Document access is restricted for your account.',
            ], 403);
        }

        if (! Storage::disk('local')->exists($document->file_path)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Document file not found on storage.',
            ], 404);
        }

        return Storage::disk('local')->download(
            $document->file_path,
            $document->original_name,
            ['X-Content-Type-Options' => 'nosniff']
        );
    }

    /**
     * List authenticated client's own contact inquiries
     * GET /api/v1/client/inquiries
     */
    public function inquiries(Request $request): JsonResponse
    {
        $inquiries = $this->scopedInquiriesQuery($request->user())
            ->withCount('conversations')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json([
            'status' => 'success',
            'data' => $inquiries,
        ]);
    }

    /**
     * Show a single client-owned inquiry & conversation
     * GET /api/v1/client/inquiries/{id}
     */
    public function showInquiry(Request $request, int $id): JsonResponse
    {
        $message = Message::with('conversations')->findOrFail($id);

        if (! $this->ownsInquiry($request->user(), $message)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access denied. You can only view your own inquiries.',
            ], 403);
        }

        ProjectConversation::where('message_id', $message->id)
            ->where('sender_type', 'admin')
            ->where('is_read_by_client', false)
            ->update(['is_read_by_client' => true]);

        return response()->json([
            'status' => 'success',
            'data' => $message,
        ]);
    }

    /**
     * Client updates their own inquiry
     * PUT /api/v1/client/inquiries/{id}
     */
    public function updateInquiry(Request $request, int $id): JsonResponse
    {
        $message = Message::findOrFail($id);

        if (! $this->ownsInquiry($request->user(), $message)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access denied. You can only update your own inquiries.',
            ], 403);
        }

        $validated = $request->validate([
            'project_type' => 'nullable|string|max:100',
            'budget_range' => 'nullable|string|max:100',
            'message' => 'required|string|min:10|max:5000',
        ]);

        $message->update([
            'project_type' => $validated['project_type'] ?? $message->project_type,
            'budget_range' => $validated['budget_range'] ?? $message->budget_range,
            'message' => $validated['message'],
            'is_read' => false,
            'last_client_activity_at' => now(),
        ]);

        ProjectConversation::create([
            'message_id' => $message->id,
            'sender_type' => 'system',
            'sender_name' => 'System',
            'sender_email' => 'system@portfolio.local',
            'message' => 'Client updated inquiry details.',
            'is_read_by_admin' => false,
            'is_read_by_client' => true,
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Inquiry updated successfully.',
            'data' => $message->fresh('conversations'),
        ]);
    }

    /**
     * Client replies to their own inquiry conversation
     * POST /api/v1/client/inquiries/{id}/reply
     */
    public function replyInquiry(Request $request, int $id): JsonResponse
    {
        $message = Message::findOrFail($id);

        if (! $this->ownsInquiry($request->user(), $message)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access denied. You can only reply to your own inquiries.',
            ], 403);
        }

        $validated = $request->validate([
            'message' => 'required|string|min:2|max:5000',
        ]);

        $conversation = ProjectConversation::create([
            'message_id' => $message->id,
            'sender_type' => 'client',
            'sender_name' => $request->user()->name,
            'sender_email' => $request->user()->email,
            'message' => trim($validated['message']),
            'is_read_by_admin' => false,
            'is_read_by_client' => true,
        ]);

        $message->update([
            'is_read' => false,
            'last_client_activity_at' => now(),
        ]);

        return response()->json([
            'status' => 'success',
            'message' => 'Reply sent to administrator.',
            'data' => $conversation,
        ], 201);
    }

    private function scopedProjectsQuery(User $user)
    {
        if ($user->isAdmin()) {
            return Project::query()->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
        }

        return $user->assignedProjects()->orderBy('sort_order', 'asc')->orderBy('created_at', 'desc');
    }

    private function scopedInquiriesQuery(User $user)
    {
        if ($user->isAdmin()) {
            return Message::query();
        }

        $email = Str::lower(trim($user->email));

        return Message::where(function ($q) use ($user, $email) {
            $q->where('user_id', $user->id)
              ->orWhereRaw('LOWER(sender_email) = ?', [$email]);
        });
    }

    private function ownsInquiry(User $user, Message $message): bool
    {
        if ($user->isAdmin()) {
            return true;
        }

        if ($message->user_id !== null && (int) $message->user_id === (int) $user->id) {
            return true;
        }

        return $message->user_id === null
            && Str::lower(trim($message->sender_email)) === Str::lower(trim($user->email));
    }

    /**
     * @return array{access_level: string, can_view_documents: bool, can_comment: bool}|null
     */
    private function resolveProjectAccess(User $user, Project $project): ?array
    {
        if ($user->isAdmin()) {
            return [
                'access_level' => 'admin',
                'can_view_documents' => true,
                'can_comment' => true,
            ];
        }

        $assigned = $user->assignedProjects()->where('projects.id', $project->id)->first();
        if (! $assigned) {
            return null;
        }

        return [
            'access_level' => (string) $assigned->pivot->access_level,
            'can_view_documents' => (bool) $assigned->pivot->can_view_documents,
            'can_comment' => (bool) $assigned->pivot->can_comment,
        ];
    }

    private function formatClientProjectSummary(Project $project, User $user): array
    {
        $pivot = $project->pivot;

        return [
            'id' => $project->id,
            'title' => $project->title,
            'slug' => $project->slug,
            'category' => $project->category,
            'summary' => $project->summary,
            'thumbnail_url' => $project->thumbnail_url,
            'delivery_status' => $project->delivery_status,
            'progress_percentage' => $project->progress_percentage,
            'target_launch_date' => $project->target_launch_date?->format('Y-m-d'),
            'milestones_count' => (int) ($project->milestones_count ?? 0),
            'completed_milestones_count' => (int) ($project->completed_milestones_count ?? 0),
            'documents_count' => (int) ($project->visible_documents_count ?? 0),
            'updates_count' => (int) ($project->public_updates_count ?? 0),
            'permissions' => [
                'access_level' => $user->isAdmin() ? 'admin' : ($pivot?->access_level ?? 'viewer'),
                'can_view_documents' => $user->isAdmin() ? true : (bool) ($pivot?->can_view_documents ?? false),
                'can_comment' => $user->isAdmin() ? true : (bool) ($pivot?->can_comment ?? false),
            ],
        ];
    }
}
