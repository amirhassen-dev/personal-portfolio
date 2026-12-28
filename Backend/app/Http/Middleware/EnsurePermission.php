<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsurePermission
{
    /**
     * @param  string  ...$permissions
     */
    public function handle(Request $request, Closure $next, string ...$permissions): Response
    {
        $user = $request->user();

        if (! $user) {
            return response()->json([
                'status' => 'error',
                'message' => 'Authentication required.',
            ], 401);
        }

        $granted = $user->permissionNames();

        foreach ($permissions as $permission) {
            if (! in_array($permission, $granted, true)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Access denied. Missing required permission.',
                ], 403);
            }
        }

        return $next($request);
    }
}
