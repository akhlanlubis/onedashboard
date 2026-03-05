<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            abort(403);
        }

        $user = Auth::user();
        $positionName = $user->employee?->position?->name;

        $allowed =
            $user->role_id === 1 ||
            $user->role_id === 6 ||
            (
                in_array($user->role_id, [3, 4]) &&
                Str::contains($positionName, 'HRD')
            );

        if (!$allowed) {
            abort(403);
        }

        return $next($request);
    }
}