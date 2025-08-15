<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class CheckUserRole
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     * @param  string  ...$roles // Ini adalah variabel yang menerima argumen dari rute
     * @return \Symfony\Component\HttpFoundation\Response
     */
    public function handle(Request $request, Closure $next, ...$roles): Response
    {
        // --- DEBUGGING START: (DINONAKTIFKAN) ---
        // dd('Middleware CheckUserRole Aktif!', [
        //     'User Authenticated' => Auth::check(),
        //     'User ID' => Auth::user() ? Auth::user()->id : 'N/A',
        //     'User Role Name (dari users.role_id melalui relasi)' => (Auth::user() && Auth::user()->role) ? Auth::user()->role->name : 'N/A (Role not loaded or not exists)',
        //     'isBendaharaAktif()' => Auth::user() ? Auth::user()->isBendaharaAktif() : 'N/A (User not authenticated)',
        //     'isAdmin()' => Auth::user() ? Auth::user()->isAdmin() : 'N/A (User not authenticated)',
        //     'Roles Diharapkan (dari rute - RAW)' => $roles,
        //     'Required Roles (setelah flatten)' => $requiredRoles,
        //     'Roles yang dimiliki user (oleh middleware)' => $userHasRoles,
        //     'URL yang diakses' => $request->fullUrl(),
        // ]);
        // --- DEBUGGING END ---


        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();

        $userHasRoles = [];

        if ($user->role && $user->role->name) {
            $userHasRoles[] = $user->role->name;
        }

        if ($user->isBendaharaAktif()) {
            $userHasRoles[] = 'Bendahara';
        }

        $requiredRoles = [];
        foreach ($roles as $role) {
            if (is_array($role)) {
                $requiredRoles = array_merge($requiredRoles, $role);
            } else {
                $requiredRoles[] = $role;
            }
        }

        $isAuthorized = false;
        foreach ($requiredRoles as $reqRole) {
            if (in_array($reqRole, $userHasRoles)) {
                $isAuthorized = true;
                break;
            }
        }

        if (!$isAuthorized) {
            abort(403, 'Akses Ditolak. Anda tidak memiliki izin untuk mengakses halaman ini.');
        }

        return $next($request);
    }
}
