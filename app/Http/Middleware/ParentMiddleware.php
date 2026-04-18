<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ParentMiddleware
{
    /**
     * Handle an incoming request.
     * Ensure the user is a parent.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Check if user is authenticated and is a parent
        if (auth()->check() && auth()->user()->role === 'parent') {
            return $next($request);
        }

        // Redirect admins holding admin role to their dashboard
        return redirect()->route('admin.dashboard')->with('error', 'Unauthorized access.');
    }
}
