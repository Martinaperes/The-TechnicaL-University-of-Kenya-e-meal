<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class StudentMiddleware
{
    /**
     * Handle an incoming request.
     */
   public function handle(Request $request, Closure $next): Response
{
    // Check if user is authenticated and has student role
    if (Auth::check() && Auth::user()->role === 'student') {
        return $next($request);
    }

    // Redirect based on authentication status
    if (Auth::check()) {
        // User is logged in but not student - redirect to home
        return redirect()->route('home')->with('error', 'Access denied. Student account required.');
    }

    // User is not logged in
    return redirect()->route('login')->with('error', 'Please login as student.');
}
}