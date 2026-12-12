<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Memastikan pengguna sudah login dan memiliki role Admin
        abort_unless(
            Auth::check() && Auth::user()->role === 'admin',
            403,
            'Access denied. Admin privileges required.'
        );

        return $next($request);
    }
}