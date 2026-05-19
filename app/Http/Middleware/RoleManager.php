<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleManager
{
    public function handle(Request $request, Closure $next, $role)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        $authUserRole = Auth::user()->role;

        if (is_null($authUserRole)) {
            return redirect()->route('no.role');
        }

        if ($authUserRole !== $role) {
            return match ($authUserRole) {
                'admin'   => redirect()->route('admin.dashboard'),
                'mentor'  => redirect()->route('mentor.dashboard'),
                'peserta' => redirect()->route('dashboard'),
                default   => redirect()->route('no.role'),
            };
        }

        return $next($request);
    }
}