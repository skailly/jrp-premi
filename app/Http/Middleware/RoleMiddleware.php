<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;  // TAMBAH INI
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, string $role): Response
    {
        if (!Auth::check() || Auth::user()->role !== $role) {  // GUNAKAN Auth::check() & Auth::user()
            abort(403, 'Akses ditolak. Role Anda: ' . (Auth::check() ? Auth::user()->role : 'Guest'));
        }
        return $next($request);
    }
}