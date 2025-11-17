<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class IsAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next)
    {
        // Check if user is authenticated and has role_id = 1 (Super Admin)
        if (auth()->check() && auth()->user()->role_id == 1) {
            return $next($request);
        }

        return redirect()->route('dashboard')
            ->with('error', 'Unauthorized access. Admin only.');
    }
}
