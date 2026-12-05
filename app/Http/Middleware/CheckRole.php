<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckRole
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!$request->user() || $request->user()->role !== $role) {
            return response()->view('errors.403', [
                'requiredRole' => $role,
                'currentRole' => $request->user()?->role ?? 'guest',
            ], 403);
        }

        return $next($request);
    }
}