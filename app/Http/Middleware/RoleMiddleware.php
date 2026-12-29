<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     * Expect roles as comma separated list: role:admin,superadmin
     */
    public function handle(Request $request, Closure $next, string $roles): Response
    {
        $user = $request->user();

        if (! $user) {
            abort(403, 'Unauthorized');
        }

        $allowed = array_map('trim', explode(',', $roles));

        if (! $user->hasRole($allowed)) {
            abort(403, 'Forbidden');
        }

        return $next($request);
    }
}
