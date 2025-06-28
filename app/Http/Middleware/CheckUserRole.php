<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        if (!auth()->check()) {
            return redirect()->route('login'); // Redirect ke login jika belum login
        }

        if (!auth()->user()->role) {
            // Jika user tidak memiliki role (misal: baru daftar tapi role_id null)
            abort(403, 'Anda tidak memiliki peran yang valid.');
        }

        // Periksa apakah peran user ada di daftar peran yang diizinkan
        if (!in_array(auth()->user()->role->name, $roles)) {
            abort(403, 'Akses Ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}