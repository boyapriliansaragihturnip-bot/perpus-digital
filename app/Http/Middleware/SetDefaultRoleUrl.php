<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class SetDefaultRoleUrl
{
    public function handle(Request $request, Closure $next): Response
    {
        if (Auth::check()) {
            $role = strtolower(trim((string) (Auth::user()?->role?->name_role ?? 'anggota')));
            URL::defaults(['role' => $role]);

            // Jika URL memakai prefix role orang lain (misal /admin/publishers saat login petugas),
            // arahkan otomatis ke prefix role user aktif (/petugas/publishers)
            $routeRole = $request->route('role');
            if ($routeRole !== null && strtolower((string) $routeRole) !== $role) {
                $correctedUri = preg_replace(
                    '#^/' . preg_quote((string) $routeRole, '#') . '(?=/|$)#i',
                    '/' . $role,
                    $request->getRequestUri()
                );

                return redirect($correctedUri);
            }

            // Simpan URL halaman GET terakhir (selain /, /login, /register, /staff/login, dan AJAX)
            // ke session agar tetap terjaga meski user mengetik URL secara manual di address bar
            if (
                $request->isMethod('GET') &&
                !$request->expectsJson() &&
                !$request->ajax() &&
                !$request->is('/', 'login', 'register', 'staff/login', 'auth/check-session')
            ) {
                $request->session()->put('last_active_url', $request->fullUrl());
            }
        }

        return $next($request);
    }
}