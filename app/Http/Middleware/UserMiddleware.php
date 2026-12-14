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
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ((int) auth()->user()->role !== User::ROLE_USER) {
            // Not user → redirect to admin dashboard
            return redirect()->route('admin.dashboard');
        }

        return $next($request);
    }
}
