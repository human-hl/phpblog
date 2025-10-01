<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Handle an incoming request.
     *
     * Usage: ->middleware('role:admin')
     */
    public function handle(Request $request, Closure $next, string $role = null): Response
    {
        $user = $request->user();

        if (! $user) {
            // неавторизован
            return redirect()->route('login');
        }

        if ($role && $user->role !== $role) {
            abort(403); // или redirect()->route('home') — по вкусу
        }

        return $next($request);
    }
}

