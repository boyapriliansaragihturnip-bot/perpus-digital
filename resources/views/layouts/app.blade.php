<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sistem Informasi Perpustakaan</title>

    {{-- Google Fonts: Plus Jakarta Sans untuk kesan formal & modern --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5.3.3 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- SweetAlert2 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --app-bg: #f1f5f9;
            --sidebar-bg: #0f172a;
            --sidebar-width: 265px;
            --lib-primary: #1e3a8a;
            --lib-secondary: #2563eb;
            --smooth-transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            background-color: var(--app-bg);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

        /* Custom Scrollbar Halus untuk Konten Utama */
        ::-webkit-scrollbar {
            width: 7px;
            height: 7px;
        }
        ::-webkit-scrollbar-track {
            background: #f1f5f9;
        }
        ::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        ::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }

        /* Sidebar Fixed (Diam di Kiri) */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            background: linear-gradient(180deg, #0f172a 0%, #172554 100%);
            color: #cbd5e1;
            transition: var(--smooth-transition);
            box-shadow: 4px 0 20px rgba(15, 23, 42, 0.08);
            z-index: 1045;
            padding-bottom: 1.5rem;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(15, 23, 42, 0.3);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
            border-radius: 10px;
        }
        .sidebar::-webkit-scrollbar-thumb:hover {
            background: rgba(148, 163, 184, 0.45);
        }

        .sidebar .brand {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: #0f172a;
            padding: 1.35rem 1.5rem;
            font-size: 1.15rem;
            font-weight: 800;
            color: #ffffff;
            letter-spacing: -0.2px;
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            display: flex;
            align-items: center;
            gap: 0.7rem;
        }
        .sidebar .nav-section {
            font-size: 0.7rem;
            text-transform: uppercase;
            letter-spacing: 0.09em;
            color: #64748b;
            padding: 1.15rem 1.5rem 0.4rem;
            font-weight: 700;
        }
        .sidebar .nav-link {
            color: #cbd5e1;
            padding: 0.65rem 1.35rem;
            margin: 0.15rem 0.75rem;
            border-radius: 0.65rem;
            display: flex;
            align-items: center;
            gap: 0.75rem;
            font-size: 0.9rem;
            font-weight: 500;
            transition: all 0.25s ease;
        }
        .sidebar .nav-link i {
            font-size: 1.05rem;
            opacity: 0.85;
            transition: transform 0.25s ease;
        }
        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: rgba(255, 255, 255, 0.08);
        }
        .sidebar .nav-link:hover i {
            transform: translateX(2px);
            opacity: 1;
        }
        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, rgba(37, 99, 235, 0.85) 0%, rgba(59, 130, 246, 0.65) 100%);
            font-weight: 600;
            box-shadow: 0 4px 12px rgba(37, 99, 235, 0.25);
        }
        .sidebar .nav-link.active i {
            opacity: 1;
        }

        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(15, 23, 42, 0.45);
            backdrop-filter: blur(2px);
            z-index: 1040;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s ease;
        }
        .sidebar-backdrop.show {
            opacity: 1;
            visibility: visible;
        }

        /* Tombol Profil Admin & Petugas di Navbar Atas */
        .staff-profile-link {
            padding: 0.3rem 0.6rem;
            border-radius: 0.7rem;
            border: 1px solid transparent;
            transition: all 0.25s ease;
        }
        .staff-profile-link:hover {
            background-color: #f8fafc;
            border-color: #e2e8f0;
        }
        .staff-profile-link.active {
            background-color: #eff6ff;
            border-color: #bfdbfe;
        }

        .main-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
            padding-bottom: 58px;
            transition: var(--smooth-transition);
        }

        .content-area {
            padding: 1.75rem;
            flex-grow: 1;
        }

        .app-footer {
            position: fixed;
            bottom: 0;
            left: 0;
            right: 0;
            z-index: 1025;
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(8px);
            -webkit-backdrop-filter: blur(8px);
            border-top: 1px solid #e2e8f0;
            padding: 0.85rem 1.75rem;
            color: #64748b;
            font-size: 0.82rem;
            box-shadow: 0 -2px 10px -2px rgba(15, 23, 42, 0.04);
        }

        @media (min-width: 992px) {
            body.has-sidebar .main-wrapper {
                margin-left: var(--sidebar-width);
                width: calc(100% - var(--sidebar-width));
            }
            body.has-sidebar .app-footer {
                left: var(--sidebar-width);
            }
        }

        @media (max-width: 991.98px) {
            .sidebar {
                left: calc(var(--sidebar-width) * -1);
            }
            .sidebar.show {
                left: 0;
            }
            .content-area {
                padding: 1.25rem;
            }
        }

        @media (max-width: 575.98px) {
            .app-footer {
                padding: 0.65rem 1rem;
                font-size: 0.75rem;
                justify-content: center !important;
                text-align: center;
            }
            .main-wrapper {
                padding-bottom: 66px;
            }
        }

        @media print {
            .sidebar, .sidebar-backdrop, .navbar-top, .app-footer, .no-print {
                display: none !important;
            }
            body {
                background-color: #ffffff !important;
            }
            body.has-sidebar .main-wrapper {
                margin-left: 0 !important;
                width: 100% !important;
                padding-bottom: 0 !important;
            }
            .main-wrapper {
                padding-bottom: 0 !important;
            }
            .content-area {
                padding: 0 !important;
            }
        }
    </style>
    @stack('styles')
</head>
@php
    $role = Auth::user()->role->name_role ?? '';
    $namaUser = Auth::user()->nama_lengkap ?? Auth::user()->name ?? 'Pengguna';
    $isAnggota = $role === 'anggota';
    $isKatalogActive = request()->routeIs('anggota.katalog') || request()->routeIs('books.show');
    $isPinjamanActive = request()->routeIs('anggota.dashboard') || request()->routeIs('anggota.pinjaman') || request()->routeIs('peminjaman.show');
    $isProfileActive = request()->routeIs('profile.*');
@endphp
<body class="{{ !$isAnggota ? 'has-sidebar' : '' }}" 
      data-success="{{ session('success') }}" 
      data-error="{{ session('error') }}">
    <div>
        @if (!$isAnggota)
            @include('layouts.partials.sidebar')
            <div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop"></div>
        @endif

        <div class="main-wrapper">
            {{-- NAVBAR ATAS --}}
            <header class="navbar navbar-expand-md border-bottom px-3 px-md-4 py-2 navbar-top sticky-top no-print"
                    style="background-color: rgba(255, 255, 255, 0.96); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-color: #e2e8f0 !important; box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04); z-index: 1030;">
                <div class="{{ $isAnggota ? 'container px-0' : 'container-fluid px-0' }} d-flex flex-wrap align-items-center justify-content-between">

                    <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
                        @if (!$isAnggota)
                            <button class="btn btn-outline-secondary btn-sm d-lg-none d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                    id="btnToggleSidebar" type="button"
                                    style="width: 36px; height: 36px; border-radius: 0.6rem; border-color: #cbd5e1;">
                                <i class="bi bi-list fs-5 text-dark"></i>
                            </button>
                            <h5 class="mb-0 fw-bold text-truncate" style="color: #0f172a; font-size: 1.05rem; letter-spacing: -0.2px;">
                                @yield('page-title', 'Dashboard')
                            </h5>
                        @else
                            <a href="{{ route('anggota.katalog') }}" class="text-decoration-none d-flex align-items-center gap-2 text-dark fw-bold">
                                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                                     style="width: 34px; height: 34px; background: linear-gradient(135deg, #1e3a8a, #2563eb); box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);">
                                    <i class="bi bi-book-half text-white fs-6"></i>
                                </div>
                                <span class="text-nowrap" style="font-size: 1.02rem; letter-spacing: -0.2px; color: #0f172a;">E-Perpustakaan</span>
                            </a>
                            <span class="text-muted opacity-50 d-none d-lg-inline">|</span>
                            <span class="text-secondary small fw-semibold d-none d-lg-inline text-truncate">@yield('page-title', 'Katalog')</span>
                        @endif
                    </div>

                    @if ($isAnggota)
                        <button class="btn btn-outline-primary btn-sm d-md-none d-inline-flex align-items-center gap-1 fw-semibold px-2 py-1"
                                type="button"
                                data-bs-toggle="collapse"
                                data-bs-target="#anggotaNavbarMenu"
                                aria-controls="anggotaNavbarMenu"
                                aria-expanded="false"
                                aria-label="Toggle Menu"
                                style="border-radius: 0.6rem; height: 36px;">
                            <i class="bi bi-list fs-5"></i>
                            <span class="small">Menu</span>
                        </button>
                    @else
                        <div class="d-flex align-items-center gap-2 ms-auto">
                            {{-- Info Akun Pengguna --}}
                            <a href="{{ route('profile.edit') }}"
                               class="staff-profile-link d-flex align-items-center gap-2 text-decoration-none {{ $isProfileActive ? 'active' : '' }}"
                               title="Pengaturan Profil Akun">
                                <div class="text-end d-none d-sm-block lh-sm">
                                    <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $namaUser }}</div>
                                    <span class="badge text-uppercase mt-1"
                                          style="font-size: 0.65rem; letter-spacing: 0.5px; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; padding: 0.2rem 0.5rem; border-radius: 0.4rem;">
                                        {{ $role }}
                                    </span>
                                </div>

                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                                     style="width: 36px; height: 36px; font-size: 0.85rem; background: linear-gradient(135deg, #0f172a, #1e3a8a); box-shadow: 0 2px 6px rgba(15, 23, 42, 0.15); flex-shrink: 0;">
                                    {{ strtoupper(mb_substr($namaUser, 0, 1)) }}
                                </div>
                            </a>

                            <div class="vr d-none d-sm-block opacity-25" style="height: 24px;"></div>

                            {{-- Tombol Profil yang Jelas Terlihat untuk Admin & Petugas --}}
                            <a href="{{ route('profile.edit') }}"
                               class="btn {{ $isProfileActive ? 'btn-primary' : 'btn-outline-primary' }} btn-sm px-2 px-sm-3 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                               style="border-radius: 0.6rem; transition: all 0.25s ease; height: 34px;"
                               title="Pengaturan Profil Akun">
                                <i class="bi bi-person-gear"></i>
                                <span class="d-none d-sm-inline">Profil</span>
                            </a>

                            {{-- Tombol Logout --}}
                            <form action="{{ route('logout') }}" method="POST" class="m-0" id="logoutFormStaff">
                                @csrf
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm px-2 px-sm-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 btn-logout-swal"
                                        style="border-radius: 0.6rem; transition: all 0.25s ease; height: 34px;"
                                        title="Keluar dari Aplikasi">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span class="d-none d-sm-inline">Logout</span>
                                </button>
                            </form>
                        </div>
                    @endif

                    @if ($isAnggota)
                        <div class="collapse navbar-collapse mt-2 mt-md-0" id="anggotaNavbarMenu">
                            <div class="ms-md-auto d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2 gap-md-3 pt-2 pt-md-0 border-top border-md-0"
                                 style="border-color: #e2e8f0 !important;">

                                <div class="d-flex d-md-none align-items-center gap-2 p-2 rounded-3 bg-light border">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white flex-shrink-0"
                                         style="width: 34px; height: 34px; font-size: 0.82rem; background: linear-gradient(135deg, #0f172a, #1e3a8a);">
                                        {{ strtoupper(mb_substr($namaUser, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-dark text-truncate" style="font-size: 0.84rem;">{{ $namaUser }}</div>
                                        <span class="badge text-uppercase"
                                              style="font-size: 0.62rem; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe;">
                                            {{ $role }}
                                        </span>
                                    </div>
                                </div>

                                <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-1 bg-light p-1 rounded-3 border"
                                     style="border-color: #e2e8f0 !important;">
                                    <a href="{{ route('anggota.katalog') }}"
                                       class="btn btn-sm px-3 py-2 py-md-1 fw-semibold text-start text-md-center {{ $isKatalogActive ? 'btn-primary shadow-sm' : 'btn-light text-secondary border-0 bg-transparent' }}"
                                       style="border-radius: 0.5rem; transition: all 0.25s ease;">
                                        <i class="bi bi-shop me-1"></i> Katalog
                                    </a>
                                    <a href="{{ route('anggota.dashboard') }}"
                                       class="btn btn-sm px-3 py-2 py-md-1 fw-semibold text-start text-md-center {{ $isPinjamanActive ? 'btn-primary shadow-sm' : 'btn-light text-secondary border-0 bg-transparent' }}"
                                       style="border-radius: 0.5rem; transition: all 0.25s ease;">
                                        <i class="bi bi-speedometer2 me-1"></i> Pinjaman Saya
                                    </a>
                                </div>

                                <div class="vr d-none d-md-block opacity-25" style="height: 24px;"></div>

                                <div class="d-none d-md-flex align-items-center gap-2">
                                    <div class="text-end lh-sm">
                                        <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $namaUser }}</div>
                                        <span class="badge text-uppercase mt-1"
                                              style="font-size: 0.65rem; letter-spacing: 0.5px; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; padding: 0.2rem 0.5rem; border-radius: 0.4rem;">
                                            {{ $role }}
                                        </span>
                                    </div>
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                                         style="width: 36px; height: 36px; font-size: 0.85rem; background: linear-gradient(135deg, #0f172a, #1e3a8a); box-shadow: 0 2px 6px rgba(15, 23, 42, 0.15); flex-shrink: 0;">
                                        {{ strtoupper(mb_substr($namaUser, 0, 1)) }}
                                    </div>
                                </div>

                                <div class="vr d-none d-md-block opacity-25" style="height: 24px;"></div>

                                <form action="{{ route('logout') }}" method="POST" class="m-0" id="logoutFormAnggota">
                                    @csrf
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm w-100 w-md-auto px-3 py-2 py-md-1 fw-semibold d-inline-flex align-items-center justify-content-center gap-1 btn-logout-swal"
                                            style="border-radius: 0.6rem; transition: all 0.25s ease;"
                                            title="Keluar dari Aplikasi">
                                        <i class="bi bi-box-arrow-right"></i>
                                        <span>Logout</span>
                                    </button>
                                </form>
                            </div>
                        </div>
                    @endif

                </div>
            </header>

            <main class="content-area {{ $isAnggota ? 'container py-3 py-md-4' : '' }}">
                {{-- Validasi Error Form Umum --}}
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show shadow-sm mb-4 no-print rounded-3 border-0" role="alert">
                        <div class="d-flex align-items-start gap-2">
                            <i class="bi bi-exclamation-triangle-fill fs-5 mt-1"></i>
                            <div class="flex-grow-1">
                                <div class="fw-bold mb-1">Terdapat kesalahan pada data yang dikirimkan:</div>
                                <ul class="mb-0 ps-3 small">
                                    @foreach ($errors->all() as $err)
                                        <li>{{ $err }}</li>
                                    @endforeach
                                </ul>
                            </div>
                            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    </div>
                @endif

                @yield('content')
            </main>

            <footer class="app-footer d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
                <span>&copy; {{ date('Y') }} <strong>Sistem Informasi Perpustakaan</strong>. Hak Cipta Dilindungi.</span>
                <span class="text-muted">Layanan Digital &amp; Manajemen Koleksi</span>
            </footer>
        </div>
    </div>

    {{-- Global Modal Konfirmasi Hapus --}}
    <div class="modal fade" id="globalDeleteModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                <div class="modal-header bg-danger text-white py-3">
                    <h5 class="modal-title fs-6 fw-bold">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Penghapusan Data
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-1 text-dark fw-medium" id="globalDeleteMessage">Apakah Anda yakin ingin menghapus data ini?</p>
                    <small class="text-muted">Tindakan ini tidak dapat dibatalkan setelah data dihapus.</small>
                </div>
                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary px-3" style="border-radius: 0.6rem;" data-bs-dismiss="modal">Batal</button>
                    <form id="globalDeleteForm" method="POST" action="">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger px-4 fw-semibold" style="border-radius: 0.6rem;">
                            <i class="bi bi-trash3 me-1"></i> Ya, Hapus Data
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    {{-- Bootstrap & SweetAlert2 JS --}}
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const successMessage = document.body.getAttribute('data-success');
            const errorMessage = document.body.getAttribute('data-error');

            if (successMessage && successMessage.trim() !== '') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: successMessage,
                    timer: 1500,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: {
                        popup: 'rounded-4 shadow-lg'
                    }
                });
            }

            if (errorMessage && errorMessage.trim() !== '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: errorMessage,
                    confirmButtonColor: '#1e3a8a',
                    customClass: {
                        popup: 'rounded-4 shadow-lg'
                    }
                });
            }

            // Konfirmasi Logout menggunakan SweetAlert2
            document.querySelectorAll('.btn-logout-swal').forEach(function (btn) {
                btn.addEventListener('click', function (e) {
                    e.preventDefault();
                    const form = this.closest('form');

                    Swal.fire({
                        title: 'Keluar Aplikasi?',
                        text: 'Apakah Anda yakin ingin keluar dari sesi saat ini?',
                        icon: 'question',
                        showCancelButton: true,
                        confirmButtonColor: '#dc2626',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: '<i class="bi bi-box-arrow-right me-1"></i> Ya, Keluar',
                        cancelButtonText: 'Batal',
                        reverseButtons: true,
                        customClass: {
                            popup: 'rounded-4 shadow-lg'
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            form.submit();
                        }
                    });
                });
            });
        });

        // Toggle Sidebar & Backdrop Mobile
        const btnToggleSidebar = document.getElementById('btnToggleSidebar');
        const appSidebar = document.getElementById('appSidebar');
        const sidebarBackdrop = document.getElementById('sidebarBackdrop');

        function toggleMobileSidebar() {
            if (!appSidebar) return;
            appSidebar.classList.toggle('show');
            if (sidebarBackdrop) {
                sidebarBackdrop.classList.toggle('show');
            }
        }

        if (btnToggleSidebar) {
            btnToggleSidebar.addEventListener('click', toggleMobileSidebar);
        }
        if (sidebarBackdrop) {
            sidebarBackdrop.addEventListener('click', toggleMobileSidebar);
        }

        // Event Delegation untuk Global Delete Modal
        document.addEventListener('click', function (e) {
            const deleteBtn = e.target.closest('.btn-delete');
            if (!deleteBtn) return;

            const actionUrl = deleteBtn.getAttribute('data-action');
            const message = deleteBtn.getAttribute('data-message') || 'Apakah Anda yakin ingin menghapus data ini?';

            const deleteForm = document.getElementById('globalDeleteForm');
            const deleteMsg = document.getElementById('globalDeleteMessage');

            if (deleteForm && actionUrl) deleteForm.setAttribute('action', actionUrl);
            if (deleteMsg) deleteMsg.textContent = message;
        });
    </script>
    @stack('scripts')
</body>
</html>