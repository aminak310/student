<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use App\Models\User;
use Symfony\Component\HttpFoundation\Response;

class UserMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!auth()->check() || (int) auth()->user()->role !== User::ROLE_USER) {
            abort(403, 'Access Denied. Users only.');
        }

        return $next($request);
    }
}
