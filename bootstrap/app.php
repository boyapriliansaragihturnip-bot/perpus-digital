<?php

use App\Http\Middleware\PreventBackHistory;
use App\Http\Middleware\RoleMiddleware;
use App\Http\Middleware\SetDefaultRoleUrl;
use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware) {
        // 1. Pengecualian CSRF agar webhook Midtrans bisa masuk tanpa error 419
        $middleware->validateCsrfTokens(except: [
            'midtrans/callback',
        ]);

        // 2. Daftarkan alias middleware
        $middleware->alias([
            'role'         => RoleMiddleware::class,
            'prevent-back' => PreventBackHistory::class,
        ]);

        // 3. Daftarkan class middleware (wajib string class, bukan Closure)
        $middleware->web(append: [
            SetDefaultRoleUrl::class,
        ]);

        // 4. Jika user sudah login lalu mencoba akses /login, /register, atau /staff/login,
        //    kembalikan ke halaman aktif terakhir atau dashboard sesuai rolenya
        $middleware->redirectUsersTo(function (Request $request) {
            $ignoredUrls = [
                url('/'),
                route('login'),
                route('register'),
                route('staff.login'),
            ];

            // Cek session halaman terakhir terlebih dahulu
            $lastUrl = $request->session()->get('last_active_url');
            if ($lastUrl && !in_array($lastUrl, $ignoredUrls, true)) {
                return $lastUrl;
            }

            // Fallback ke url()->previous()
            $previous = url()->previous();
            if ($previous && !in_array($previous, $ignoredUrls, true)) {
                return $previous;
            }

            // Fallback terakhir ke dashboard masing-masing role
            $role = strtolower(trim((string) (Auth::user()?->role?->name_role ?? '')));

            return $role === 'anggota'
                ? route('anggota.katalog')
                : route('dashboard');
        });
    })
    ->withExceptions(function (Exceptions $exceptions) {
        //
    })->create();