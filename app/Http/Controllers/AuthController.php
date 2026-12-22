<?php

namespace App\Http\Controllers;

use App\Mail\OtpVerificationMail;
use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\URL;

class AuthController extends Controller
{
    // Helper redirect berdasarkan role
    private function redirectByRole($user)
    {
        $roleName = strtolower(trim((string) ($user->role->name_role ?? '')));

        if ($roleName === 'anggota') {
            return redirect()->route('anggota.katalog');
        }

        $staffRole = in_array($roleName, ['admin', 'petugas'], true) ? $roleName : 'petugas';
        URL::defaults(['role' => $staffRole]);

        return redirect()->route('dashboard', ['role' => $staffRole]);
    }

    // Helper membersihkan sesi jika login ditolak (role salah / akun nonaktif / belum verifikasi)
    private function forceLogout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    }

    // Helper cek apakah email menggunakan domain @gmail.com
    private function isGmailAddress(string $email): bool
    {
        return str_ends_with(strtolower(trim($email)), '@gmail.com');
    }

    // Helper membuat dan mengirim kode OTP 6 digit ke email asli
    private function generateAndSendOtp(User $user): void
    {
        $otp = (string) random_int(100000, 999999);

        $user->update([
            'otp_code' => $otp,
            'otp_expires_at' => Carbon::now()->addMinutes(10),
        ]);

        Mail::to($user->email)->send(new OtpVerificationMail($user->nama_lengkap, $otp));
    }

    // Halaman Login Khusus ANGGOTA (Peminjam)
    public function showLogin()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.login');
    }

    // Proses Login Khusus ANGGOTA (Wajib OTP hanya jika email @gmail.com)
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
            $roleName = strtolower(trim((string) ($user->role->name_role ?? '')));

            // Tolak Admin/Petugas di portal login Anggota
            if ($roleName !== 'anggota') {
                $this->forceLogout($request);
                return back()->withErrors([
                    'email' => 'Halaman ini khusus untuk Anggota Peminjam. Admin & Petugas silakan login melalui Portal Staf.',
                ])->onlyInput('email');
            }

            // Jika email @gmail.com dan belum diverifikasi OTP, kirim kode & arahkan ke halaman verifikasi
            if ($this->isGmailAddress($user->email) && is_null($user->email_verified_at)) {
                $emailTujuan = $user->email;
                try {
                    $this->generateAndSendOtp($user);
                } catch (\Exception $e) {
                    // Tetap arahkan ke halaman input OTP meski pengiriman ulang tertunda
                }
                $this->forceLogout($request);
                $request->session()->put('otp_verify_email', $emailTujuan);

                return redirect()->route('otp.verify.form')
                    ->with('warning', 'Email Gmail Anda belum diverifikasi. Kode verifikasi baru telah dikirim ke ' . $emailTujuan . '.');
            }

            // Jika bukan @gmail.com dan status masih inactive, aktifkan otomatis agar langsung bisa login
            if (!$this->isGmailAddress($user->email) && is_null($user->email_verified_at)) {
                User::where('id', $user->id)->update([
                    'email_verified_at' => Carbon::now(),
                    'status' => 'active',
                ]);
                $user->status = 'active';
                $user->email_verified_at = Carbon::now();
            }

            if ($user->status !== 'active') {
                $this->forceLogout($request);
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
            $roleName = strtolower(trim((string) ($user->role->name_role ?? '')));

            // Pastikan hanya Admin atau Petugas terdaftar yang bisa masuk
            if (!in_array($roleName, ['admin', 'petugas'], true)) {
                $this->forceLogout($request);
                return back()->withErrors([
                    'email' => 'Akses ditolak! Halaman ini hanya untuk Admin dan Petugas terdaftar.',
                ])->onlyInput('email');
            }

            if ($user->status !== 'active') {
                $this->forceLogout($request);
                return back()->withErrors([
                    'email' => 'Akun staf Anda nonaktif. Hubungi Administrator.',
                ])->onlyInput('email');
            }

            $request->session()->regenerate();
            URL::defaults(['role' => $roleName]);

            return redirect()
                ->route('dashboard', ['role' => $roleName])
                ->with('success', 'Login berhasil sebagai ' . strtoupper($roleName) . '.');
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

    // Proses Register Anggota Baru:
    // - @gmail.com -> Kirim OTP & verifikasi dulu
    // - Selain @gmail.com -> Tanpa verifikasi OTP, langsung aktif & login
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
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar sebagai anggota.',
            'password.min' => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        $emailBersih = strtolower(trim($validated['email']));
        $isGmail = $this->isGmailAddress($emailBersih);

        try {
            $user = DB::transaction(function () use ($validated, $emailBersih, $isGmail) {
                $roleAnggota = Role::firstOrCreate(['name_role' => 'anggota']);

                $newUser = User::create([
                    'role_id' => $roleAnggota->id,
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email' => $emailBersih,
                    'password' => Hash::make($validated['password']),
                    'email_verified_at' => $isGmail ? null : Carbon::now(),
                    'status' => $isGmail ? 'inactive' : 'active',
                ]);

                $prefix = 'KRT-' . date('Ym') . '-';
                $lastMember = Member::withTrashed()
                    ->where('no_kartu_anggota', 'like', $prefix . '%')
                    ->lockForUpdate()
                    ->orderByDesc('id')
                    ->first();

                $nextNumber = $lastMember ? ((int) substr($lastMember->no_kartu_anggota, -3)) + 1 : 1;
                $noKartu = $prefix . str_pad((string) $nextNumber, 3, '0', STR_PAD_LEFT);

                Member::create([
                    'user_id' => $newUser->id,
                    'no_kartu_anggota' => $noKartu,
                    'no_telepon' => $validated['no_telepon'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'maksimal_peminjaman' => 3,
                ]);

                return $newUser;
            });

            // Jika memakai @gmail.com -> wajib verifikasi OTP
            if ($isGmail) {
                $this->generateAndSendOtp($user);
                $request->session()->put('otp_verify_email', $user->email);

                return redirect()->route('otp.verify.form')
                    ->with('success', 'Pendaftaran berhasil! Masukkan kode verifikasi 6 digit yang telah dikirim ke email ' . $user->email);
            }

            // Jika bukan @gmail.com -> langsung login tanpa verifikasi OTP
            Auth::login($user);
            $request->session()->regenerate();

            return redirect()->route('anggota.katalog')
                ->with('success', 'Pendaftaran berhasil! Selamat datang, ' . $user->nama_lengkap . '!');
        } catch (\Exception $e) {
            return back()->withInput()->withErrors([
                'email' => 'Gagal memproses pendaftaran: ' . $e->getMessage(),
            ]);
        }
    }

    // Halaman Input Kode Verifikasi OTP
    public function showVerifyOtp(Request $request)
    {
        $email = $request->session()->get('otp_verify_email');
        if (!$email) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi verifikasi tidak ditemukan. Silakan login atau daftar ulang.']);
        }

        return view('auth.verify-otp', compact('email'));
    }

    // Proses Verifikasi Kode OTP
    public function verifyOtp(Request $request)
    {
        $email = $request->session()->get('otp_verify_email');
        if (!$email) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Sesi verifikasi habis. Silakan login kembali.']);
        }

        $request->validate([
            'otp_code' => ['required', 'digits:6'],
        ], [
            'otp_code.required' => 'Kode verifikasi wajib diisi.',
            'otp_code.digits' => 'Kode verifikasi harus berupa 6 digit angka.',
        ]);

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register')->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        if ($user->otp_code !== $request->otp_code) {
            return back()->withErrors(['otp_code' => 'Kode verifikasi salah. Silakan cek kembali inbox atau folder spam email Anda.']);
        }

        if (!$user->otp_expires_at || Carbon::now()->gt(Carbon::parse($user->otp_expires_at))) {
            return back()->withErrors(['otp_code' => 'Kode verifikasi sudah kedaluwarsa. Klik "Kirim Ulang Kode Verifikasi".']);
        }

        $user->update([
            'email_verified_at' => Carbon::now(),
            'otp_code' => null,
            'otp_expires_at' => null,
            'status' => 'active',
        ]);

        $request->session()->forget('otp_verify_email');
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('anggota.katalog')
            ->with('success', 'Email berhasil diverifikasi! Selamat datang, ' . $user->nama_lengkap . '!');
    }

    // Kirim Ulang Kode OTP
    public function resendOtp(Request $request)
    {
        $email = $request->session()->get('otp_verify_email');
        if (!$email) {
            return redirect()->route('login');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('register');
        }

        try {
            $this->generateAndSendOtp($user);
            return back()->with('success', 'Kode verifikasi baru telah dikirim ke ' . $email);
        } catch (\Exception $e) {
            return back()->withErrors(['otp_code' => 'Gagal mengirim ulang kode: ' . $e->getMessage()]);
        }
    }

    // =========================================================================
    // FITUR LUPA PASSWORD ANGGOTA (VERIFIKASI KODE OTP EMAIL)
    // =========================================================================

    // 1. Halaman Input Email Lupa Password
    public function showForgotPassword()
    {
        if (Auth::check()) {
            return $this->redirectByRole(Auth::user());
        }
        return view('auth.forgot-password');
    }

    // 2. Proses Kirim Kode OTP Reset Password ke Email Anggota
    public function sendResetOtp(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
        ]);

        $email = strtolower(trim($request->email));
        $user = User::where('email', $email)->first();

        if (!$user) {
            return back()->withErrors([
                'email' => 'Email tersebut tidak terdaftar di sistem perpustakaan.',
            ])->onlyInput('email');
        }

        $roleName = strtolower(trim((string) ($user->role->name_role ?? '')));
        if ($roleName !== 'anggota') {
            return back()->withErrors([
                'email' => 'Fitur lupa password ini khusus untuk akun Anggota. Admin/Petugas silakan hubungi Administrator.',
            ])->onlyInput('email');
        }

        try {
            $this->generateAndSendOtp($user);
            $request->session()->put('password_reset_email', $user->email);

            return redirect()->route('password.reset.form')
                ->with('success', 'Kode OTP 6 digit untuk reset password telah dikirim ke ' . $user->email);
        } catch (\Exception $e) {
            return back()->withInput()->withErrors([
                'email' => 'Gagal mengirim kode OTP ke email: ' . $e->getMessage(),
            ]);
        }
    }

    // 3. Halaman Input Kode OTP & Password Baru
    public function showResetPassword(Request $request)
    {
        $email = $request->session()->get('password_reset_email');
        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi reset password tidak ditemukan. Silakan masukkan email Anda kembali.']);
        }

        return view('auth.reset-password', compact('email'));
    }

    // 4. Proses Validasi OTP & Simpan Password Baru
    public function resetPassword(Request $request)
    {
        $email = $request->session()->get('password_reset_email');
        if (!$email) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Sesi reset password telah habis. Silakan ulangi permintaan.']);
        }

        $request->validate([
            'otp_code' => ['required', 'digits:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'otp_code.required' => 'Kode OTP wajib diisi.',
            'otp_code.digits' => 'Kode OTP harus berupa 6 digit angka.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('password.request')
                ->withErrors(['email' => 'Akun tidak ditemukan.']);
        }

        if ($user->otp_code !== $request->otp_code) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP salah. Periksa kembali kotak masuk atau folder Spam email Anda.',
            ]);
        }

        if (!$user->otp_expires_at || Carbon::now()->gt(Carbon::parse($user->otp_expires_at))) {
            return back()->withErrors([
                'otp_code' => 'Kode OTP sudah kedaluwarsa. Klik "Kirim Ulang Kode OTP".',
            ]);
        }

        $user->update([
            'password' => Hash::make($request->password),
            'otp_code' => null,
            'otp_expires_at' => null,
            'email_verified_at' => $user->email_verified_at ?? Carbon::now(),
            'status' => 'active',
        ]);

        $request->session()->forget('password_reset_email');

        return redirect()->route('login')
            ->with('success', 'Password berhasil diperbarui! Silakan login menggunakan password baru Anda.');
    }

    // 5. Kirim Ulang Kode OTP Reset Password
    public function resendResetOtp(Request $request)
    {
        $email = $request->session()->get('password_reset_email');
        if (!$email) {
            return redirect()->route('password.request');
        }

        $user = User::where('email', $email)->first();
        if (!$user) {
            return redirect()->route('password.request');
        }

        try {
            $this->generateAndSendOtp($user);
            return back()->with('success', 'Kode OTP reset password baru telah dikirim ke ' . $email);
        } catch (\Exception $e) {
            return back()->withErrors(['otp_code' => 'Gagal mengirim ulang kode OTP: ' . $e->getMessage()]);
        }
    }

    // Proses Logout (Hapus sesi & arahkan kembali sesuai asal portal)
    public function logout(Request $request)
    {
        $roleName = Auth::check() ? strtolower(trim((string) (Auth::user()->role->name_role ?? 'anggota'))) : 'anggota';

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (in_array($roleName, ['admin', 'petugas'], true)) {
            return redirect()->route('staff.login')
                ->with('success', 'Anda telah keluar dari Portal Staf.');
        }

        // Anggota setelah logout kembali ke Beranda Publik
        return redirect()->route('home')
            ->with('success', 'Anda telah berhasil logout.');
    }
}