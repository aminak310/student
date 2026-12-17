<?php

namespace App\Http\Middleware;

use App\Models\User;
use Closure;
use Illuminate\Http\Request;

class ApiAdminMiddleware
{
    public function handle(Request $request, Closure $next)
    {
        $user = $request->user();

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'Unauthenticated.',
                'data' => null,
            ], 401);
        }

        if ((int) $user->role !== User::ROLE_ADMIN) {
            return response()->json([
                'success' => false,
                'message' => 'Forbidden. Admin access required.',
                'data' => null,
            ], 403);
        }

        return $next($request);
    }
}
