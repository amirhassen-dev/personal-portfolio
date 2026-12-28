<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\ChangePasswordRequest;
use App\Http\Requests\LoginRequest;
use App\Mail\PasswordResetMail;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Sanctum\PersonalAccessToken;

class AuthController extends Controller
{
    /**
     * Unified Role-Aware Login (POST /api/v1/auth/login)
     * Automatically detects role from backend DB (never from client input).
     */
    public function login(LoginRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $email = Str::lower(trim($validated['email']));
        $throttleKey = 'login:' . $email . '|' . $request->ip();

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return response()->json([
                'status' => 'error',
                'message' => "Too many login attempts. Please try again in {$seconds} seconds.",
                'retry_after' => $seconds,
            ], 429);
        }

        $user = User::with(['roles.permissions', 'clientProfile'])
            ->whereRaw('LOWER(email) = ?', [$email])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 60);

            throw ValidationException::withMessages([
                'email' => ['Invalid email or password.'],
            ]);
        }

        if (! $user->is_active) {
            RateLimiter::hit($throttleKey, 60);

            return response()->json([
                'status' => 'error',
                'message' => 'This account has been deactivated. Please contact the administrator.',
            ], 403);
        }

        $primaryRole = $user->primaryRole();
        if (! $primaryRole) {
            return response()->json([
                'status' => 'error',
                'message' => 'This account does not have an assigned role. Please contact the administrator.',
            ], 403);
        }

        RateLimiter::clear($throttleKey);

        $user->forceFill([
            'last_login_at' => now(),
            'last_login_ip' => $request->ip(),
        ])->save();

        $expirationMinutes = (int) config('sanctum.expiration', 120);
        $expiresAt = $expirationMinutes > 0 ? now()->addMinutes($expirationMinutes) : null;

        $payload = array_merge([
            'status' => 'success',
            'message' => 'Login successful.',
            'session_expires_at' => $expiresAt?->toIso8601String(),
        ], $user->authPayload());

        if ($request->hasSession()) {
            // Stateful SPA authentication using HttpOnly, SameSite=Lax cookie
            Auth::guard('web')->login($user, $request->boolean('remember'));
            $request->session()->regenerate();
            $payload['auth_mode'] = 'session';
            $sessionLifetime = (int) config('session.lifetime', 120);
            $payload['session_expires_at'] = now()->addMinutes($sessionLifetime)->toIso8601String();
        } else {
            // Stateless API client / Bearer token authentication (with explicit expiration)
            $abilities = [$primaryRole];
            $token = $user->createToken('auth-api-token', $abilities, $expiresAt)->plainTextToken;
            $payload['auth_mode'] = 'token';
            $payload['token'] = $token;
        }

        return response()->json($payload);
    }

    /**
     * Get Current Authenticated User, Roles & Permissions (GET /api/v1/auth/user)
     */
    public function user(Request $request): JsonResponse
    {
        $user = $request->user();
        $sessionLifetime = (int) config('session.lifetime', 120);

        $token = $user->currentAccessToken();
        $expiresAt = $token instanceof PersonalAccessToken && $token->expires_at
            ? $token->expires_at->toIso8601String()
            : now()->addMinutes($sessionLifetime)->toIso8601String();

        return response()->json(array_merge([
            'status' => 'success',
            'session_expires_at' => $expiresAt,
        ], $user->authPayload()));
    }

    /**
     * Change Password for Current Authenticated User (Admin or Client)
     */
    public function changePassword(ChangePasswordRequest $request): JsonResponse
    {
        $validated = $request->validated();
        $user = $request->user();

        $currentToken = $user->currentAccessToken();
        $keepTokenId = $currentToken instanceof PersonalAccessToken ? $currentToken->id : null;

        $user->update([
            'password' => Hash::make($validated['new_password']),
        ]);

        // Revoke all other active API tokens & invalidate other DB sessions
        $user->tokens()
            ->when($keepTokenId !== null, fn ($q) => $q->where('id', '!=', $keepTokenId))
            ->delete();

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'የይለፍ ቃል በተሳካ ሁኔታ ተቀይሯል (Password updated successfully)',
        ]);
    }

    /**
     * Request Password Reset Link (POST /api/v1/auth/forgot-password)
     * Always returns a generic 200 response to prevent user enumeration.
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
        ]);

        $email = Str::lower(trim($validated['email']));
        $user = User::whereRaw('LOWER(email) = ?', [$email])->first();

        if ($user && $user->is_active) {
            try {
                $token = Password::broker()->createToken($user);
                $frontendUrl = rtrim(env('FRONTEND_URL', config('app.url', 'http://localhost:5173')), '/');
                $resetUrl = $frontendUrl . '/#reset-password?token=' . urlencode($token) . '&email=' . urlencode($user->email);
                $expires = (int) config('auth.passwords.users.expire', 60);

                Mail::to($user->email)->send(new PasswordResetMail($user->name, $resetUrl, $expires));
            } catch (\Throwable $e) {
                Log::warning('Password reset email dispatch failed: ' . $e->getMessage());
            }
        }

        return response()->json([
            'status' => 'success',
            'message' => 'If an active account exists for that email address, a password reset link has been sent.',
        ]);
    }

    /**
     * Complete Password Reset (POST /api/v1/auth/reset-password)
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'token' => ['required', 'string'],
            'email' => ['required', 'string', 'email:rfc', 'max:150'],
            'password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],
        ]);

        $status = Password::broker()->reset(
            [
                'email' => Str::lower(trim($validated['email'])),
                'password' => $validated['password'],
                'password_confirmation' => $request->input('password_confirmation'),
                'token' => $validated['token'],
            ],
            function (User $user, string $password): void {
                $user->forceFill([
                    'password' => Hash::make($password),
                    'remember_token' => Str::random(60),
                ])->save();

                // Revoke every existing session & token on password reset
                $user->revokeAllSessionsAndTokens();
            }
        );

        if ($status !== Password::PASSWORD_RESET) {
            return response()->json([
                'status' => 'error',
                'message' => 'This password reset link is invalid or has expired. Please request a new one.',
            ], 422);
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Your password has been reset successfully. You can now sign in with your new password.',
        ]);
    }

    /**
     * Logout & Terminate Session / Revoke Token (POST /api/v1/auth/logout)
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();

        if ($user) {
            $token = $user->currentAccessToken();
            if ($token instanceof PersonalAccessToken) {
                $token->delete();
            }
        }

        if ($request->hasSession()) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'status' => 'success',
            'message' => 'Logged out successfully.',
        ]);
    }
}
