<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class IsAdmin
{
    /**
     * Only allow users whose role is Administrator.
     * All others are redirected to the user dashboard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()?->role?->name;

        if ($role !== 'Administrator') {
            return redirect()->route('dashboard')
                ->with('error', 'Access denied. Administrator only.');
        }

        return $next($request);
    }
}
