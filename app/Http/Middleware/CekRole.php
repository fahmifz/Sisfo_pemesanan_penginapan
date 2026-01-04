<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CekRole
{
    public function handle($request, Closure $next, $role)
{
    // ❗ Belum login
    if (!session()->has('login')) {
        return redirect('/')
            ->with('error', 'Silakan login terlebih dahulu');
    }

    // ❌ Role tidak sesuai
    if (session('role') != $role) {
        return redirect('/')
            ->with('error', 'Akses ditolak!');
    }

    return $next($request);
}

}
