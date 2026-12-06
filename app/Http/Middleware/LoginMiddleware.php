<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class LoginMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        // Belum login -> kembali ke halaman login
        if (! session('login')) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Silakan login dulu!']);
        }

        return $next($request);
    }
}