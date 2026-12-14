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
        if (!auth()->check()) {
            return redirect()->route('login');
        }

        if ((int) auth()->user()->role !== User::ROLE_ADMIN) {
            // Not admin → redirect to user dashboard
            return redirect()->route('user.dashboard');
        }

        return $next($request);
    }
}
