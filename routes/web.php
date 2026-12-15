<?php

use App\Http\Controllers\AnggotaPortalController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AuthorController;
use App\Http\Controllers\BerkasDigitalController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DendaController;
use App\Http\Controllers\ExemplarBookController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\PengembalianController;
use App\Http\Controllers\PetugasController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublisherController;
use App\Http\Controllers\RakBookController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

// =========================================================================
// 1. HALAMAN UTAMA (http://127.0.0.1:8000/)
// =========================================================================
Route::get('/', function () {
    if (!Auth::check()) {
        return redirect()->route('login');
    }

    // Jika user mengetik manual http://127.0.0.1:8000/ saat berada di suatu halaman,
    // pertahankan user tetap berada di halaman sebelumnya.
    $previous = url()->previous();
    $ignoredUrls = [
        url('/'),
        route('login'),
        route('register'),
        route('staff.login'),
    ];

    if ($previous && !in_array($previous, $ignoredUrls, true)) {
        return redirect($previous);
    }

    $role = strtolower(trim((string) (Auth::user()?->role?->name_role ?? '')));

    return $role === 'anggota'
        ? redirect()->route('anggota.katalog')
        : redirect()->route('dashboard');
})->name('home');

// Route pengecekan status sesi aktif (untuk proteksi tombol Back / bfcache setelah logout)
Route::get('/auth/check-session', function () {
    return response()->json([
        'authenticated' => Auth::check(),
    ]);
})->name('auth.check-session')->middleware('prevent-back');

// =========================================================================
// 2. ROUTE AUTENTIKASI & REGISTRASI (BELUM LOGIN / GUEST)
// =========================================================================
Route::middleware(['guest', 'prevent-back'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.process');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.process');

    Route::get('/staff/login', [AuthController::class, 'showStaffLogin'])->name('staff.login');
    Route::post('/staff/login', [AuthController::class, 'staffLogin'])->name('staff.login.process');
});

// =========================================================================
// 3. ROUTE TERPROTEKSI DENGAN PREFIX ROLE OTOMATIS ({role}/...)
// =========================================================================
Route::middleware(['auth', 'prevent-back'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // =========================================================================
    // PORTAL KHUSUS ANGGOTA (URL: /anggota/...)
    // =========================================================================
    Route::middleware('role:anggota')->prefix('anggota')->name('anggota.')->group(function () {
        Route::get('/katalog', [AnggotaPortalController::class, 'katalog'])->name('katalog');
        Route::get('/dashboard', [AnggotaPortalController::class, 'dashboard'])->name('dashboard');
        Route::post('/pinjam/{book}', [AnggotaPortalController::class, 'pinjam'])->name('pinjam');
        Route::post('/password', [AnggotaPortalController::class, 'updatePassword'])->name('password.update');
    });

    // =========================================================================
    // PORTAL ADMIN & PETUGAS (URL: /admin/... atau /petugas/...)
    // =========================================================================
    Route::middleware('role:admin,petugas')
        ->prefix('{role}')
        ->where(['role' => 'admin|petugas'])
        ->group(function () {
            Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

            // Profil Akun Admin & Petugas (Ubah Nama, Email & Password)
            Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
            Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
            Route::put('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

            // Master Data
            Route::resource('authors', AuthorController::class)->except(['create', 'show', 'edit']);
            Route::resource('categories', CategoryController::class)->except(['create', 'show', 'edit']);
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
            Route::put('/exemplars/{exemplar}', [ExemplarBookController::class, 'update'])->name('exemplars.update');
            Route::delete('/exemplars/{exemplar}', [ExemplarBookController::class, 'destroy'])->name('exemplars.destroy');

            // Data Anggota
            Route::resource('members', MemberController::class);

            // Sirkulasi Peminjaman, Pengembalian & Denda
            Route::get('/peminjaman/create', [PeminjamanController::class, 'create'])->name('peminjaman.create');
            Route::post('/peminjaman', [PeminjamanController::class, 'store'])->name('peminjaman.store');
            Route::resource('pengembalian', PengembalianController::class)->only(['index', 'create', 'store', 'show']);

            Route::get('/denda', [DendaController::class, 'index'])->name('denda.index');
            Route::post('/denda/{denda}/bayar', [DendaController::class, 'bayar'])->name('denda.bayar');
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
            Route::get('/books/{book}', [BookController::class, 'show'])->name('books.show');
            Route::get('/berkas-digital/{berkas}/download', [BerkasDigitalController::class, 'download'])->name('berkas-digital.download');
            Route::get('/peminjaman', [PeminjamanController::class, 'index'])->name('peminjaman.index');
            Route::get('/peminjaman/{peminjaman}', [PeminjamanController::class, 'show'])->name('peminjaman.show');
        });
});