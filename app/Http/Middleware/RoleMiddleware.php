<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        $user = Auth::user();
        $activeRole = session('active_role') ?? $user->primaryRoleName();

        if (! $activeRole || ! in_array($activeRole, $roles, true)) {
            return match ($activeRole) {
                'Kader 1' => redirect()->route('kader1.dashboard'),
                'Kader 2' => redirect()->route('kader2.dashboard'),
                'Bidan' => redirect()->route('bidan.dashboard'),
                default => redirect()->route('login'),
            };
        }

        return $next($request);
    }
}
