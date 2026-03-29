<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureRouteAccess
{
    /**
     * Enforces route-level access for authenticated users.
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return $next($request);
        }

        /** @var \App\Models\User $user */
        $user = Auth::user();

        $routeName = $request->route()?->getName();

        // Unnamed routes are allowed (health, etc). Named routes are permission-checked.
        if ($routeName === null) {
            return $next($request);
        }

        if ($user->canAccessRoute($routeName)) {
            return $next($request);
        }

        // For non-GET, return forbidden instead of redirecting.
        if (!$request->isMethod('GET')) {
            abort(403, 'Unauthorized.');
        }

        return redirect()->route('settings.profile');
    }
}

