<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, $roles): Response
    {
        if (!auth()->check()) {
            return redirect('/login');
        }

        $roleArray = explode('|', $roles);

        // Jika yang diminta adalah 'user', maka cek khusus:
        // - User biasa BOLEH diakses
        // - Admin (yang memiliki role admin) DILARANG
        if (in_array('user', $roleArray)) {
            // Admin (yang memiliki role admin) tidak boleh akses
            if (auth()->user()->hasRole('admin')) {
                abort(403, 'AKSES DITOLAK: Admin dilarang mengakses dashboard customer.');
            }
        }

        if (!auth()->user()->hasAnyRole($roleArray)) {
            abort(403, 'AKSES DITOLAK: Anda tidak memiliki wewenang untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}