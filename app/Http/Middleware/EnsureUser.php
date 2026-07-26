<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureUser
{
    /**
     * Allow access only to authenticated users whose role is NOT Administrator.
     * Admins are redirected to /admin/dashboard.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $role = Auth::user()?->role?->name;

        if ($role === 'Administrator') {
            return redirect('/admin/dashboard');
        }

        return $next($request);
    }
}
