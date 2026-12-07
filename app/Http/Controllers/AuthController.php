<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;

class AuthController extends Controller
{
    // Helper redirect berdasarkan role
    private function redirectByRole($user)
    {
        $roleName = $user->role->name_role ?? '';
        if ($roleName === 'anggota') {
            return redirect()->route('anggota.katalog');
        }
        return redirect()->route('dashboard');
    }

    // Halaman Login Khusus ANGGOTA (Peminjam)
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    // Proses Login Khusus ANGGOTA
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Password wajib diisi.',
        ]);

        $useRemember = $request->boolean('remember') && Schema::hasColumn('users', 'remember_token');

        if (Auth::attempt($credentials, $useRemember)) {
            $user = Auth::user();
            $roleName = $user->role->name_role ?? '';

            // Tolak Admin/Petugas di portal login Anggota
            if ($roleName !== 'anggota') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Halaman ini khusus untuk Anggota Peminjam. Admin & Petugas silakan login melalui Portal Staf.',
                ])->onlyInput('email');
            }

            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Akun anggota Anda berstatus ' . $user->status . '. Silakan hubungi Admin.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->route('anggota.katalog')->with('success', 'Selamat datang, ' . $user->nama_lengkap . '!');
        }

        return back()->withErrors([
            'email' => 'Email atau password anggota salah.',
        ])->onlyInput('email');
    }

    // Halaman Login Khusus ADMIN & PETUGAS
    public function showStaffLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.staff_login');
    }

    // Proses Login Khusus ADMIN & PETUGAS
    public function staffLogin(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'Email staf wajib diisi.',
            'password.required' => 'Password wajib diisi.',
        ]);

        if (Auth::attempt($credentials)) {
            $user = Auth::user();
            $roleName = $user->role->name_role ?? '';

            // Pastikan hanya Admin atau Petugas terdaftar yang bisa masuk
            if (!in_array($roleName, ['admin', 'petugas'])) {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Akses ditolak! Halaman ini hanya untuk Admin dan Petugas terdaftar.',
                ])->onlyInput('email');
            }

            if ($user->status !== 'active') {
                Auth::logout();
                $request->session()->invalidate();
                $request->session()->regenerateToken();
                return back()->withErrors([
                    'email' => 'Akun staf Anda nonaktif. Hubungi Administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            return redirect()->route('dashboard')->with('success', 'Login berhasil sebagai ' . strtoupper($roleName) . '.');
        }

        return back()->withErrors([
            'email' => 'Kredensial Admin/Petugas tidak valid.',
        ])->onlyInput('email');
    }

    // Halaman Register Khusus ANGGOTA
    public function showRegister()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.register');
    }

    // Proses Register Anggota Baru
    public function register(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.unique' => 'Email sudah terdaftar sebagai anggota.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        try {
            $user = DB::transaction(function () use ($validated) {
                $roleAnggota = Role::firstOrCreate(['name_role' => 'anggota']);

                $newUser = User::create([
                    'role_id' => $roleAnggota->id,
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'status' => 'active',
                ]);

                $prefix = 'KRT-' . date('Ym') . '-';
                $lastMember = Member::withTrashed()
                    ->where('no_kartu_anggota', 'like', $prefix . '%')
                    ->orderByDesc('id')
                    ->first();

                $nextNumber = $lastMember ? ((int) substr($lastMember->no_kartu_anggota, -3)) + 1 : 1;
                $noKartu = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                Member::create([
                    'user_id' => $newUser->id,
                    'no_kartu_anggota' => $noKartu,
                    'no_telepon' => $validated['no_telepon'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'maksimal_peminjaman' => 3,
                ]);

                return $newUser;
            });

            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('anggota.katalog')
                ->with('success', 'Pendaftaran anggota berhasil! Silakan pilih buku yang ingin Anda pinjam.');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors([
                'email' => 'Gagal mendaftar: ' . $e->getMessage(),
            ]);
        }
    }

    // Proses Logout (Hapus sesi total & arahkan kembali sesuai asal portal)
    public function logout(Request $request)
    {
        $roleName = Auth::check() ? (Auth::user()->role->name_role ?? 'anggota') : 'anggota';

        Auth::logout();

        $request->session()->flush();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        $forgetSessionCookie = Cookie::forget(config('session.cookie'));

        $redirectResponse = in_array($roleName, ['admin', 'petugas'])
            ? redirect()->route('staff.login')->with('success', 'Anda telah keluar dari Portal Staf.')
            : redirect()->route('login')->with('success', 'Anda telah berhasil logout.');

        return $redirectResponse
            ->withCookie($forgetSessionCookie)
            ->withHeaders([
                'Cache-Control' => 'no-cache, no-store, max-age=0, must-revalidate',
                'Pragma' => 'no-cache',
                'Expires' => 'Sat, 01 Jan 1990 00:00:00 GMT',
            ]);
    }
}