<?php

namespace App\Http\Middleware;

use App\Enums\UserRole;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next, string $role): Response
    {
        $requiredRole = UserRole::tryFrom($role);

        if ($request->user()?->role !== $requiredRole?->value) {
            abort(403, 'Halaman ini hanya untuk '.mb_strtolower($requiredRole?->label() ?? $role));
        }

        return $next($request);
    }
}
