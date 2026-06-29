<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use Illuminate\Support\Facades\Auth;

class RolePermissionMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Usage:
     * role:admin
     * permission:view products
     * role:admin|customer
     * permission:view products|edit products
     */
    public function handle(Request $request, Closure $next, string $ability): Response
    {
        if (!Auth::check()) {
            abort(401, 'Unauthenticated');
        }

        $user = Auth::user();

        // multiple values support (| separator)
        $items = explode('|', $ability);

        foreach ($items as $item) {

            // ROLE CHECK
            if ($user->hasRole($item)) {
                return $next($request);
            }

            // PERMISSION CHECK
            if ($user->can($item)) {
                return $next($request);
            }
        }

        abort(403, 'Unauthorized access');
    }
}
