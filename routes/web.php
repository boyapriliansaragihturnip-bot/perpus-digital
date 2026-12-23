<?php

use App\Http\Controllers\AnggotaPortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BerandaController;
use App\Http\Controllers\BerkasDigitalController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\ExemplarBookController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaymentStatusController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\RakBookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. HALAMAN UTAMA PUBLIK (http://127.0.0.1:8000/)
// =========================================================================
Route::get('/', [BerandaController::class, 'index'])->name('home');

// Webhook Midtrans Sandbox (Harus publik agar Midtrans bisa mengirim status pembayaran)
Route::post('/midtrans/callback', [CheckoutController::class, 'callback'])->name('midtrans.callback');

// Halaman Tentang Web & Profil Pengembang (Publik: bisa diakses sebelum maupun sesudah login)
Route::view('/tentang-web', 'about')->name('about.web');

// Route pengecekan status sesi aktif (untuk proteksi tombol Back / bfcache setelah logout)
Route::get('/auth/check-session', function () {
    return response()->json([
        'authenticated' => Auth::check(),
    ]);
})->name('auth.check-session')->middleware('prevent-back');

// =========================================================================
// 2. ROUTE AUTENTIKASI, REGISTRASI, OTP & LUPA PASSWORD (BELUM LOGIN / GUEST)
// =========================================================================
Route::middleware(['guest', 'prevent-back'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    // Verifikasi Kode OTP Email Pendaftaran Anggota
    Route::get('/verify-otp', [AuthController::class, 'showVerifyOtp'])->name('otp.verify.form');
    Route::post('/verify-otp', [AuthController::class, 'verifyOtp'])->name('otp.verify.process');
    Route::post('/resend-otp', [AuthController::class, 'resendOtp'])->name('otp.resend');

    // Lupa Password & Reset Password via Kode OTP Email Anggota
    Route::get('/forgot-password', [AuthController::class, 'showForgotPassword'])->name('password.request');
    Route::post('/forgot-password', [AuthController::class, 'sendResetOtp'])->name('password.email');
    Route::get('/reset-password', [AuthController::class, 'showResetPassword'])->name('password.reset.form');
    Route::post('/reset-password', [AuthController::class, 'resetPassword'])->name('password.update.otp');
    Route::post('/reset-password/resend-otp', [AuthController::class, 'resendResetOtp'])->name('password.resend.otp');

    Route::get('/staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staff/login', [AuthController::class, 'staffLogin'])->name('staff.login.process');
});

// =========================================================================
// 3. ROUTE TERPROTEKSI DENGAN PREFIX ROLE OTOMATIS ({role}/...)
// =========================================================================
Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Auto-polling status pembayaran Midtrans & kirim WA otomatis
    Route::get('/payment/check-status/{orderId}', [PaymentStatusController::class, 'checkStatus'])
        ->name('payment.check-status');

    // =========================================================================
    // PORTAL KHUSUS ANGGOTA (URL: /anggota/...) — Wajib Login
    // =========================================================================
    Route::middleware('role:anggota')->prefix('anggota')->name('anggota.')->group(function () {
        // Pengaman jika tombol kembali mengarah ke /anggota/books
        Route::get('/books', fn () => redirect()->route('anggota.katalog'));

        Route::get('/katalog', [AnggotaPortalController::class, 'katalog'])->name('katalog');
        Route::get('/dashboard', [AnggotaPortalController::class, 'dashboard'])->name('dashboard');
        Route::post('/pinjam/{book}', [AnggotaPortalController::class, 'pinjam'])->name('pinjam');
        Route::post('/password', [AnggotaPortalController::class, 'updatePassword'])->name('password.update');

        // Checkout Online Midtrans Sandbox (Buku Fisik / Bundle Membership) & Riwayat Pesanan
        Route::post('/checkout', [CheckoutController::class, 'createOrder'])->name('checkout.create');
        Route::post('/checkout/verify', [CheckoutController::class, 'verifyPayment'])->name('checkout.verify');
        Route::get('/pesanan', [CheckoutController::class, 'riwayatPesanan'])->name('pesanan.index');
    });

    // =========================================================================
    // PORTAL ADMIN & PETUGAS (URL: /admin/... atau /petugas/...)
    // =========================================================================
    Route::middleware('role:admin,petugas')
        ->prefix('{role}')
        ->where(['role' => 'admin|petugas'])
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Master Data
            Route::delete('/authors/bulk-destroy', [AuthorController::class, 'bulkDestroy'])->name('authors.bulkDestroy');
            Route::resource('authors', AuthorController::class)->except(['create', 'show', 'edit']);

            Route::delete('/categories/bulk-destroy', [CategoryController::class, 'bulkDestroy'])->name('categories.bulkDestroy');
            Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);

            Route::delete('/publishers/bulk-destroy', [PublisherController::class, 'bulkDestroy'])->name('publishers.bulkDestroy');
            Route::resource('publishers', PublisherController::class)->except(['create', 'show', 'edit']);

            // Manajemen Data Buku & Halaman Khusus Kelola Eksemplar
            Route::resource('books', BookController::class)->except(['show']);
            Route::get('/books/{book}/exemplars', [BookController::class, 'exemplars'])->name('books.exemplars');

            // Berkas Digital
            Route::get('/berkas-digital', [BerkasDigitalController::class, 'index'])->name('berkas-digital.index');
            Route::post('/berkas-digital', [BerkasDigitalController::class, 'store'])->name('berkas-digital.store');
            Route::delete('/berkas-digital/{berkasDigital}', [BerkasDigitalController::class, 'destroy'])->name('berkas-digital.destroy');

            // Rak Buku
            Route::resource('rak', RakBookController::class)->except(['create', 'show', 'edit']);

            // Proses CRUD Unit Eksemplar (dipanggil dari halaman books.exemplars)
            Route::get('/exemplars', fn () => redirect()->route('books.index'))->name('exemplars.index');
            Route::post('/exemplars', [ExemplarBookController::class, 'store'])->name('exemplars.store');
            Route::delete('/exemplars/bulk-destroy', [ExemplarBookController::class, 'bulkDestroy'])->name('exemplars.bulkDestroy');
            Route::put('/exemplars/{exemplar}', [ExemplarBookController::class, 'update'])->name('exemplars.update');
            Route::delete('/exemplars/{exemplar}', [ExemplarBookController::class, 'destroy'])->name('exemplars.destroy');

            // Data Anggota
            Route::resource('members', MemberController::class);

            // Sirkulasi Peminjaman, Koreksi, Pengembalian & Denda
            Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
            Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
            Route::get('/peminjaman/{peminjaman}/koreksi', [PeminjamanController::class, 'koreksi'])->name('peminjaman.koreksi');
            Route::put('/peminjaman/{peminjaman}/koreksi', [PeminjamanController::class, 'updateKoreksi'])->name('peminjaman.updateKoreksi');

            Route::resource('pengembalian', PengembalianController::class)->only(['index', 'create', 'store', 'show']);
            Route::get('/pengembalian/{pengembalian}/koreksi', [PengembalianController::class, 'koreksi'])->name('pengembalian.koreksi');
            Route::put('/pengembalian/{pengembalian}/koreksi', [PengembalianController::class, 'updateKoreksi'])->name('pengembalian.updateKoreksi');

            Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
            Route::post('/denda/{denda}/bayar', [DendaController::class, 'bayar'])->name('denda.bayar');
            Route::post('/denda/{denda}/selesaikan-kelebihan', [DendaController::class, 'selesaikanKelebihan'])->name('denda.selesaikanKelebihan');
        });

    // =========================================================================
    // PORTAL KHUSUS ADMIN (URL: /admin/petugas & /admin/laporan/...)
    // =========================================================================
    Route::middleware('role:admin')
        ->prefix('{role}')
        ->where(['role' => 'admin'])
        ->group(function () {
            Route::resource('petugas', PetugasController::class)
                ->parameters(['petugas' => 'petugas'])
                ->except(['create', 'show', 'edit']);

            Route::prefix('laporan')->name('laporan.')->group(function () {
                Route::get('/buku', [LaporanController::class, 'buku'])->name('buku');
                Route::get('/anggota', [LaporanController::class, 'anggota'])->name('anggota');
                Route::get('/peminjaman', [LaporanController::class, 'peminjaman'])->name('peminjaman');
                Route::get('/pengembalian', [LaporanController::class, 'pengembalian'])->name('pengembalian');
                Route::get('/denda', [LaporanController::class, 'denda'])->name('denda');
            });
        });

    // =========================================================================
    // AKSES BERSAMA (URL: /admin/..., /petugas/..., atau /anggota/...)
    // =========================================================================
    Route::middleware('role:admin,petugas,anggota')
        ->prefix('{role}')
        ->where(['role' => 'admin|petugas|anggota'])
        ->group(function () {
            // Profil Akun (Admin, Petugas & Anggota)
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

            Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
            Route::get('/berkas-digital/{berkas}/download', [BerkasDigitalController::class, 'download'])->name('berkas-digital.download');
            Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
        });
});