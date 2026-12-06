<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    // $role diisi dari route, misalnya roleManual:admin
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (session('role') !== $role) {
            abort(403, 'Akses ditolak');
        }

        return $next($request);
    }
}