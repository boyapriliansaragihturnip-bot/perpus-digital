<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class RoleMiddleware
{
    /**
     * Memeriksa apakah user yang login memiliki status aktif dan role yang diizinkan.
     * Contoh penggunaan di route: middleware('role:admin,petugas')
     */
    public function handle(Request $request, Closure $next, string ...$roles): Response
    {
        if (!Auth::check()) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Unauthenticated.'], 401);
            }

            return redirect()->route('login');
        }

        $user = Auth::user();

        // Pastikan status akun user masih active
        if (($user->status ?? 'active') !== 'active') {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akun Anda tidak aktif.'], 403);
            }

            return redirect()->route('login')->withErrors([
                'email' => 'Akun Anda tidak aktif. Silakan hubungi Administrator.',
            ]);
        }

        $userRole = strtolower(trim((string) ($user->role?->name_role ?? '')));
        $allowedRoles = array_map(fn (string $role) => strtolower(trim($role)), $roles);

        // Set default parameter {role} agar helper route() otomatis memakai role user aktif
        if ($userRole !== '') {
            URL::defaults(['role' => $userRole]);
        }

        // Cek apakah role user diizinkan mengakses route ini
        if ($userRole === '' || !in_array($userRole, $allowedRoles, true)) {
            if ($request->expectsJson()) {
                return response()->json(['message' => 'Akses Ditolak: Anda tidak memiliki izin.'], 403);
            }

            abort(403, 'Akses Ditolak: Anda tidak memiliki izin untuk membuka halaman ini.');
        }

        // Jika URL menggunakan prefix {role} (misal /admin/books) tetapi tidak sesuai role user,
        // arahkan otomatis ke URL prefix milik user tersebut (misal /petugas/books)
        $routeRole = $request->route('role');
        if ($routeRole !== null) {
            if (strtolower((string) $routeRole) !== $userRole) {
                $correctedUri = preg_replace(
                    '#^/' . preg_quote((string) $routeRole, '#') . '(?=/|$)#i',
                    '/' . $userRole,
                    $request->getRequestUri()
                );

                return redirect($correctedUri);
            }

            // Hapus parameter {role} dari route setelah divalidasi agar tidak ikut
            // dikirim sebagai argumen pertama ke method Controller (edit, show, update, destroy, dll.)
            $request->route()?->forgetParameter('role');
        }

        return $next($request);
    }
}