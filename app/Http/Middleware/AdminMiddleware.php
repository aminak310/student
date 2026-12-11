<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class AdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || (int) auth()->user()->role !== User::ROLE_ADMIN) {
            abort(403, 'Access Denied. Admins only.');
        }

        return $next($request);
    }
}
