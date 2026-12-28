<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureRole
{
    /**
     * @param  string  ...$roles
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authentication required.',
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'status' => 'error',
                'message' => 'This account is inactive.',
            ], 403);
        }

        if (! $user->hasAnyRole($roles)) {
            return response()->json([
                'status' => 'error',
                'message' => 'Access denied. You do not have the required role for this resource.',
            ], 403);
        }

        return $next($request);
    }
}
