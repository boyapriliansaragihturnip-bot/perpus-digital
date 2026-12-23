<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') - Sistem Informasi Perpustakaan</title>

    {{-- Favicon / Ikon Tab Browser menggunakan Logo Sendiri --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('images/logo.png') }}">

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
            --color-naval: #0B192C;
            --color-secret-cove: #1E3E62;
            --color-needlepoint: #525CEB;
            --color-needlepoint-hover: #4338CA;
            --app-bg: #F4F7FA;
            --sidebar-width: 265px;
            --smooth-transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            background-color: var(--app-bg);
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            overflow-x: hidden;
            -webkit-font-smoothing: antialiased;
        }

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

        /* Sidebar Fixed (Admin & Petugas) */
        .sidebar {
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            width: var(--sidebar-width);
            height: 100vh;
            overflow-y: auto;
            overflow-x: hidden;
            background: linear-gradient(180deg, var(--color-naval) 0%, #0F233C 100%);
            color: #cbd5e1;
            transition: var(--smooth-transition);
            box-shadow: 4px 0 24px rgba(11, 25, 44, 0.16);
            z-index: 1045;
            padding-bottom: 1.5rem;
        }

        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        .sidebar::-webkit-scrollbar-track {
            background: rgba(11, 25, 44, 0.3);
        }
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(148, 163, 184, 0.25);
            border-radius: 10px;
        }

        .sidebar .brand {
            position: sticky;
            top: 0;
            z-index: 10;
            background-color: var(--color-naval);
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
            color: #94A3B8;
            transition: transform 0.25s ease, color 0.25s ease;
        }
        .sidebar .nav-link:hover {
            color: #ffffff;
            background-color: var(--color-secret-cove);
        }
        .sidebar .nav-link:hover i {
            transform: translateX(2px);
            color: #38BDF8;
        }
        .sidebar .nav-link.active {
            color: #ffffff;
            background: linear-gradient(90deg, var(--color-secret-cove) 0%, rgba(30, 62, 98, 0.65) 100%);
            font-weight: 600;
            box-shadow: inset 3.5px 0 0 var(--color-needlepoint), 0 4px 12px rgba(11, 25, 44, 0.2);
        }
        .sidebar .nav-link.active i {
            color: #38BDF8;
        }

        .sidebar-backdrop {
            position: fixed;
            inset: 0;
            background: rgba(11, 25, 44, 0.45);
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

        /* Navbar Atas */
        .navbar-top {
            background-color: rgba(255, 255, 255, 0.96);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid #e2e8f0 !important;
            box-shadow: 0 2px 14px -4px rgba(11, 25, 44, 0.06);
            z-index: 1030;
        }

        .page-title-icon-badge {
            width: 34px;
            height: 34px;
            border-radius: 0.6rem;
            background: linear-gradient(135deg, rgba(11, 25, 44, 0.08) 0%, rgba(82, 92, 235, 0.14) 100%);
            color: var(--color-needlepoint);
            border: 1px solid rgba(82, 92, 235, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1rem;
            flex-shrink: 0;
        }

        /* Khusus Navigasi Pill Anggota */
        .anggota-nav-pills {
            background-color: #f1f5f9;
            border: 1px solid #e2e8f0;
            padding: 0.25rem;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            gap: 0.2rem;
        }
        .anggota-nav-link {
            font-size: 0.84rem;
            font-weight: 600;
            padding: 0.42rem 0.85rem;
            border-radius: 0.55rem;
            color: #475569;
            text-decoration: none;
            white-space: nowrap;
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            transition: all 0.22s ease;
        }
        .anggota-nav-link:hover {
            color: var(--color-naval);
            background-color: rgba(255, 255, 255, 0.7);
        }
        .anggota-nav-link.active {
            background-color: var(--color-needlepoint);
            color: #ffffff !important;
            box-shadow: 0 3px 10px rgba(82, 92, 235, 0.28);
        }

        /* Badge Jam & Tanggal Real-Time */
        .live-clock-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.45rem;
            padding: 0.36rem 0.75rem;
            border-radius: 0.65rem;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #0B192C;
            font-size: 0.76rem;
            font-weight: 600;
            white-space: nowrap;
            font-variant-numeric: tabular-nums;
        }
        .live-clock-badge i {
            color: var(--color-needlepoint);
            font-size: 0.88rem;
        }

        /* Override Tombol Bootstrap */
        .btn-primary {
            background-color: var(--color-needlepoint) !important;
            border-color: var(--color-needlepoint) !important;
            color: #ffffff !important;
            border-radius: 0.6rem;
            font-weight: 600;
            box-shadow: 0 3px 10px rgba(82, 92, 235, 0.22);
            transition: all 0.25s ease;
        }
        .btn-primary:hover, .btn-primary:focus {
            background-color: var(--color-needlepoint-hover) !important;
            border-color: var(--color-needlepoint-hover) !important;
            transform: translateY(-1px);
            box-shadow: 0 5px 14px rgba(82, 92, 235, 0.32);
        }
        .btn-outline-primary {
            color: var(--color-needlepoint) !important;
            border-color: var(--color-needlepoint) !important;
            border-radius: 0.6rem;
            font-weight: 600;
            transition: all 0.25s ease;
        }
        .btn-outline-primary:hover {
            background-color: var(--color-needlepoint) !important;
            color: #ffffff !important;
            transform: translateY(-1px);
        }
        .btn-secondary {
            background-color: var(--color-secret-cove) !important;
            border-color: var(--color-secret-cove) !important;
            color: #ffffff !important;
            border-radius: 0.6rem;
            font-weight: 500;
            transition: all 0.25s ease;
        }
        .btn-secondary:hover {
            background-color: var(--color-naval) !important;
            border-color: var(--color-naval) !important;
            transform: translateY(-1px);
        }
        .btn-dark {
            background-color: var(--color-naval) !important;
            border-color: var(--color-naval) !important;
            border-radius: 0.6rem;
        }

        /* Tombol Profil di Navbar Atas */
        .staff-profile-link {
            padding: 0.28rem 0.55rem;
            border-radius: 0.7rem;
            border: 1px solid transparent;
            transition: all 0.25s ease;
        }
        .staff-profile-link:hover {
            background-color: #f8fafc;
            border-color: #e2e8f0;
        }
        .staff-profile-link.active {
            background-color: rgba(82, 92, 235, 0.08);
            border-color: rgba(82, 92, 235, 0.25);
        }

        .main-wrapper {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-width: 0;
            min-height: 100vh;
            padding-bottom: 62px;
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
            padding: 0.75rem 1.75rem;
            color: #64748b;
            font-size: 0.82rem;
            box-shadow: 0 -2px 10px -2px rgba(11, 25, 44, 0.04);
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
            .anggota-nav-pills {
                flex-direction: column;
                align-items: stretch;
                padding: 0.4rem;
            }
            .anggota-nav-link {
                padding: 0.55rem 0.85rem;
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
                padding-bottom: 74px;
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
    $isPesananActive = request()->routeIs('anggota.pesanan.*');
    $isProfileActive = request()->routeIs('profile.*');

    $autoPageIcon = match (true) {
        request()->routeIs('dashboard')            => 'bi-speedometer2',
        request()->routeIs('books.*')              => 'bi-book-half',
        request()->routeIs('exemplars.*')          => 'bi-upc-scan',
        request()->routeIs('categories.*')         => 'bi-tags-fill',
        request()->routeIs('publishers.*')         => 'bi-building',
        request()->routeIs('authors.*')            => 'bi-pen-fill',
        request()->routeIs('rak.*')                => 'bi-bookshelf',
        request()->routeIs('members.*')            => 'bi-people-fill',
        request()->routeIs('users.*')              => 'bi-person-badge-fill',
        request()->routeIs('peminjaman.*')         => 'bi-journal-arrow-up',
        request()->routeIs('pengembalian.*')       => 'bi-journal-check',
        request()->routeIs('denda.*')              => 'bi-cash-coin',
        request()->routeIs('berkas-digital.*')     => 'bi-file-earmark-pdf-fill',
        request()->routeIs('laporan.*')            => 'bi-file-earmark-bar-graph-fill',
        request()->routeIs('profile.*')            => 'bi-person-gear',
        request()->routeIs('about.web')            => 'bi-info-circle-fill',
        request()->routeIs('anggota.katalog')      => 'bi-shop',
        request()->routeIs('anggota.dashboard')    => 'bi-journal-bookmark-fill',
        request()->routeIs('anggota.pesanan.*')    => 'bi-bag-check-fill',
        default                                    => 'bi-journal-richtext',
    };
@endphp
<body class="{{ !$isAnggota ? 'has-sidebar' : '' }}"
      data-success="{{ session('success') }}"
      data-error="{{ session('error') }}"
      data-wa-url="{{ session('wa_url') }}">
    <div>
        @if (!$isAnggota)
            @include('layouts.partials.sidebar')
            <div class="sidebar-backdrop d-lg-none" id="sidebarBackdrop"></div>
        @endif

        <div class="main-wrapper">
            {{-- NAVBAR ATAS --}}
            <header class="navbar {{ $isAnggota ? 'navbar-expand-lg' : 'navbar-expand-md' }} px-3 px-md-4 py-2 navbar-top sticky-top no-print">
                <div class="{{ $isAnggota ? 'container' : 'container-fluid' }} px-0 d-flex align-items-center justify-content-between gap-2">

                    {{-- Kiri: Logo / Judul Halaman --}}
                    <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
                        @if (!$isAnggota)
                            <button class="btn btn-outline-secondary btn-sm d-lg-none d-inline-flex align-items-center justify-content-center flex-shrink-0"
                                    id="btnToggleSidebar" type="button"
                                    style="width: 36px; height: 36px; border-radius: 0.6rem; border-color: #cbd5e1;">
                                <i class="bi bi-list fs-5 text-dark"></i>
                            </button>
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <span class="page-title-icon-badge">
                                    <i class="bi @yield('page-icon', $autoPageIcon)"></i>
                                </span>
                                <h5 class="mb-0 fw-bold text-truncate" style="color: #0B192C; font-size: 1.05rem; letter-spacing: -0.2px;">
                                    @yield('page-title', 'Dashboard')
                                </h5>
                            </div>
                        @else
                            <a href="{{ route('anggota.katalog') }}" class="text-decoration-none d-flex align-items-center gap-2 text-dark fw-bold flex-shrink-0">
                                <div class="d-flex align-items-center justify-content-center rounded-3 overflow-hidden bg-white border"
                                     style="width: 38px; height: 38px; box-shadow: 0 3px 8px rgba(11, 25, 44, 0.1);">
                                    <img src="{{ asset('images/logo.png') }}"
                                         alt="Logo E-Perpustakaan"
                                         style="width: 100%; height: 100%; object-fit: cover;">
                                </div>
                                <span class="text-nowrap" style="font-size: 1.05rem; letter-spacing: -0.25px; color: #0B192C;">E-Perpustakaan</span>
                            </a>
                            <span class="text-muted opacity-50 d-none d-xl-inline">|</span>
                            <span class="text-secondary small fw-semibold d-none d-xl-inline-flex align-items-center gap-1 text-truncate">
                                <i class="bi @yield('page-icon', $autoPageIcon) text-primary"></i>
                                <span>@yield('page-title', 'Katalog')</span>
                            </span>
                        @endif
                    </div>

                    {{-- Kanan: Toggle Mobile (Anggota) atau Info Staff --}}
                    @if ($isAnggota)
                        <button class="btn btn-outline-primary btn-sm d-lg-none d-inline-flex align-items-center gap-1 fw-semibold px-2.5 py-1 flex-shrink-0"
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
                            <div class="live-clock-badge d-none d-lg-inline-flex" title="Waktu Indonesia Barat (WIB)">
                                <i class="bi bi-clock"></i>
                                <span class="live-clock-text">Memuat waktu...</span>
                            </div>
                            <div class="vr d-none d-lg-block opacity-25" style="height: 24px;"></div>

                            <a href="{{ route('profile.edit') }}"
                               class="staff-profile-link d-flex align-items-center gap-2 text-decoration-none {{ $isProfileActive ? 'active' : '' }}"
                               title="Pengaturan Profil Akun">
                                <div class="text-end d-none d-sm-block lh-sm">
                                    <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $namaUser }}</div>
                                    <span class="badge text-uppercase mt-1"
                                          style="font-size: 0.65rem; letter-spacing: 0.5px; background-color: rgba(82, 92, 235, 0.1); color: #525CEB; border: 1px solid rgba(82, 92, 235, 0.25); padding: 0.2rem 0.5rem; border-radius: 0.4rem;">
                                        {{ $role }}
                                    </span>
                                </div>
                                <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                                     style="width: 36px; height: 36px; font-size: 0.85rem; background: linear-gradient(135deg, #0B192C, #1E3E62); box-shadow: 0 2px 6px rgba(11, 25, 44, 0.2); flex-shrink: 0;">
                                    {{ strtoupper(mb_substr($namaUser, 0, 1)) }}
                                </div>
                            </a>

                            <div class="vr d-none d-sm-block opacity-25" style="height: 24px;"></div>

                            <a href="{{ route('profile.edit') }}"
                               class="btn {{ $isProfileActive ? 'btn-primary' : 'btn-outline-primary' }} btn-sm px-2 px-sm-3 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                               style="border-radius: 0.6rem; height: 34px;"
                               title="Pengaturan Profil Akun">
                                <i class="bi bi-person-gear"></i>
                                <span class="d-none d-sm-inline">Profil</span>
                            </a>

                            <form action="{{ route('logout') }}" method="POST" class="m-0" id="logoutFormStaff">
                                @csrf
                                <button type="button"
                                        class="btn btn-outline-danger btn-sm px-2 px-sm-3 py-1 fw-semibold d-inline-flex align-items-center gap-1 btn-logout-swal"
                                        style="border-radius: 0.6rem; height: 34px;"
                                        title="Keluar dari Aplikasi">
                                    <i class="bi bi-box-arrow-right"></i>
                                    <span class="d-none d-sm-inline">Logout</span>
                                </button>
                            </form>
                        </div>
                    @endif

                    {{-- Menu Collapse Khusus Anggota --}}
                    @if ($isAnggota)
                        <div class="collapse navbar-collapse mt-2 mt-lg-0" id="anggotaNavbarMenu">
                            <div class="ms-lg-auto d-flex flex-column flex-lg-row align-items-stretch align-items-lg-center gap-2 gap-lg-3 pt-2 pt-lg-0 border-top border-lg-0"
                                 style="border-color: #e2e8f0 !important;">

                                {{-- Kartu Akun Mobile/Tablet --}}
                                <a href="{{ route('profile.edit') }}" class="d-flex d-lg-none align-items-center gap-2 p-2 rounded-3 bg-light border text-decoration-none">
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white flex-shrink-0"
                                         style="width: 34px; height: 34px; font-size: 0.82rem; background: linear-gradient(135deg, #0B192C, #1E3E62);">
                                        {{ strtoupper(mb_substr($namaUser, 0, 1)) }}
                                    </div>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-dark text-truncate" style="font-size: 0.84rem;">{{ $namaUser }}</div>
                                        <span class="badge text-uppercase"
                                              style="font-size: 0.62rem; background-color: rgba(82, 92, 235, 0.1); color: #525CEB; border: 1px solid rgba(82, 92, 235, 0.25);">
                                            {{ $role }}
                                        </span>
                                    </div>
                                </a>

                                {{-- Navigasi Pill Rapi --}}
                                <nav class="anggota-nav-pills">
                                    <a href="{{ route('anggota.katalog') }}" class="anggota-nav-link {{ $isKatalogActive ? 'active' : '' }}">
                                        <i class="bi bi-shop"></i>
                                        <span>Katalog</span>
                                    </a>
                                    <a href="{{ route('anggota.dashboard') }}" class="anggota-nav-link {{ $isPinjamanActive ? 'active' : '' }}">
                                        <i class="bi bi-journal-bookmark-fill"></i>
                                        <span>Pinjaman Saya</span>
                                    </a>
                                    <a href="{{ route('anggota.pesanan.index') }}" class="anggota-nav-link {{ $isPesananActive ? 'active' : '' }}">
                                        <i class="bi bi-bag-check-fill"></i>
                                        <span>Pesanan Saya</span>
                                    </a>
                                    <a href="{{ route('profile.edit') }}" class="anggota-nav-link {{ $isProfileActive ? 'active' : '' }}">
                                        <i class="bi bi-person-gear"></i>
                                        <span>Profil</span>
                                    </a>
                                </nav>

                                <div class="vr d-none d-xl-block opacity-25" style="height: 24px;"></div>

                                {{-- Jam Real-Time (Tampil di layar lebar XL+) --}}
                                <div class="live-clock-badge d-none d-xl-inline-flex" title="Waktu Indonesia Barat (WIB)">
                                    <i class="bi bi-clock"></i>
                                    <span class="live-clock-text">Memuat waktu...</span>
                                </div>

                                <div class="vr d-none d-lg-block opacity-25" style="height: 24px;"></div>

                                {{-- Info Akun Desktop --}}
                                <a href="{{ route('profile.edit') }}"
                                   class="staff-profile-link d-none d-lg-flex align-items-center gap-2 text-decoration-none {{ $isProfileActive ? 'active' : '' }}"
                                   title="Pengaturan Profil Akun">
                                    <div class="text-end lh-sm">
                                        <div class="fw-bold text-dark text-truncate" style="font-size: 0.84rem; max-width: 140px;">{{ $namaUser }}</div>
                                        <span class="badge text-uppercase mt-1"
                                              style="font-size: 0.62rem; letter-spacing: 0.5px; background-color: rgba(82, 92, 235, 0.1); color: #525CEB; border: 1px solid rgba(82, 92, 235, 0.25); padding: 0.16rem 0.45rem; border-radius: 0.4rem;">
                                            {{ $role }}
                                        </span>
                                    </div>
                                    <div class="d-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white flex-shrink-0"
                                         style="width: 36px; height: 36px; font-size: 0.85rem; background: linear-gradient(135deg, #0B192C, #1E3E62); box-shadow: 0 2px 6px rgba(11, 25, 44, 0.2);">
                                        {{ strtoupper(mb_substr($namaUser, 0, 1)) }}
                                    </div>
                                </a>

                                {{-- Tombol Logout Anggota --}}
                                <form action="{{ route('logout') }}" method="POST" class="m-0" id="logoutFormAnggota">
                                    @csrf
                                    <button type="button"
                                            class="btn btn-outline-danger btn-sm w-100 w-lg-auto px-3 py-2 py-lg-1 fw-semibold d-inline-flex align-items-center justify-content-center gap-1 btn-logout-swal"
                                            style="border-radius: 0.6rem; height: 36px;"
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
                @yield('content')
            </main>

            <footer class="app-footer d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
                <span>&copy; {{ date('Y') }} <strong>Sistem Informasi Perpustakaan</strong>. Hak Cipta Dilindungi.</span>
                <div class="d-flex align-items-center gap-3">
                    <span class="text-muted d-none d-sm-inline">Layanan Digital &amp; Manajemen Koleksi</span>
                    <a href="{{ route('about.web') }}"
                       class="btn btn-sm {{ request()->routeIs('about.web') ? 'btn-primary' : 'btn-outline-primary' }} px-3 py-1 fw-semibold d-inline-flex align-items-center gap-1"
                       style="border-radius: 2rem; font-size: 0.78rem;">
                        <i class="bi bi-info-circle"></i>
                        <span>Tentang Web</span>
                    </a>
                </div>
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
                    <form id="globalDeleteForm" method="POST" action="javascript:void(0)">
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
        // 1. Override alert() bawaan browser menjadi SweetAlert2
        window.alert = function (message) {
            if (typeof Swal !== 'undefined') {
                Swal.fire({
                    icon: String(message).toLowerCase().includes('berhasil') ? 'success' : 'info',
                    title: String(message).toLowerCase().includes('berhasil') ? 'Berhasil!' : 'Informasi',
                    text: message,
                    confirmButtonColor: '#525CEB',
                    confirmButtonText: 'OK',
                    customClass: { popup: 'rounded-4 shadow-lg' }
                });
            }
        };

        // 2. Helper Midtrans Snap + Auto-Polling
        let midtransPollTimer = null;

        window.stopMidtransPolling = function () {
            if (midtransPollTimer) {
                clearInterval(midtransPollTimer);
                midtransPollTimer = null;
            }
        };

        window.handleMidtransSuccess = function (message) {
            window.stopMidtransPolling();

            if (window.snap && typeof window.snap.hide === 'function') {
                try { window.snap.hide(); } catch (e) {}
            }

            Swal.fire({
                icon: 'success',
                title: 'Pembayaran Berhasil!',
                text: message || 'Pembayaran berhasil! Status Membership / Pesanan Anda langsung aktif.',
                confirmButtonColor: '#525CEB',
                confirmButtonText: 'OK',
                allowOutsideClick: false,
                customClass: { popup: 'rounded-4 shadow-lg' }
            }).then(() => {
                window.location.reload();
            });
        };

        window.openMidtransSnap = function (snapToken, orderId) {
            window.stopMidtransPolling();

            if (orderId) {
                midtransPollTimer = setInterval(async () => {
                    try {
                        const res = await fetch(`/payment/check-status/${encodeURIComponent(orderId)}`, {
                            headers: { 'Accept': 'application/json' }
                        });
                        if (!res.ok) return;
                        const data = await res.json();

                        if (['paid', 'settlement', 'capture'].includes(data.status)) {
                            window.handleMidtransSuccess(data.message);
                        } else if (['expire', 'cancel', 'deny'].includes(data.status)) {
                            window.stopMidtransPolling();
                            if (window.snap && typeof window.snap.hide === 'function') {
                                try { window.snap.hide(); } catch (e) {}
                            }
                            Swal.fire({
                                icon: 'error',
                                title: 'Pembayaran Gagal / Kedaluwarsa',
                                text: 'Silakan lakukan pemesanan ulang.',
                                confirmButtonColor: '#0B192C',
                                customClass: { popup: 'rounded-4 shadow-lg' }
                            }).then(() => window.location.reload());
                        }
                    } catch (err) {
                        console.error('Polling error:', err);
                    }
                }, 3000);
            }

            window.snap.pay(snapToken, {
                onSuccess: function () {
                    window.handleMidtransSuccess();
                },
                onPending: function () {},
                onError: function () {
                    window.stopMidtransPolling();
                    Swal.fire({
                        icon: 'error',
                        title: 'Pembayaran Gagal',
                        text: 'Terjadi kendala saat memproses pembayaran.',
                        confirmButtonColor: '#0B192C',
                        customClass: { popup: 'rounded-4 shadow-lg' }
                    });
                },
                onClose: function () {
                    window.stopMidtransPolling();
                }
            });
        };

        // 3. Script Utama Aplikasi (Flash SweetAlert, Sidebar, Modal Hapus, Logout, Jam WIB)
        document.addEventListener('DOMContentLoaded', function () {
            const successMessage = document.body.getAttribute('data-success');
            const errorMessage = document.body.getAttribute('data-error');
            const waUrl = document.body.getAttribute('data-wa-url');

            if (successMessage && successMessage.trim() !== '') {
                if (waUrl && waUrl.trim() !== '') {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: successMessage,
                        showCancelButton: true,
                        confirmButtonColor: '#16a34a',
                        cancelButtonColor: '#64748b',
                        confirmButtonText: '<i class="bi bi-whatsapp me-1"></i> Kirim ke WA',
                        cancelButtonText: 'Tutup',
                        customClass: { popup: 'rounded-4 shadow-lg' }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.open(waUrl, '_blank', 'noopener');
                        }
                    });
                } else {
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: successMessage,
                        timer: 1500,
                        showConfirmButton: false,
                        timerProgressBar: true,
                        customClass: { popup: 'rounded-4 shadow-lg' }
                    });
                }
            }

            if (errorMessage && errorMessage.trim() !== '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: errorMessage,
                    confirmButtonColor: '#0B192C',
                    customClass: { popup: 'rounded-4 shadow-lg' }
                });
            }

            const sidebar = document.querySelector('.sidebar');
            const sidebarBackdrop = document.getElementById('sidebarBackdrop');
            const btnToggleSidebar = document.getElementById('btnToggleSidebar');

            function closeSidebar() {
                if (sidebar) sidebar.classList.remove('show');
                if (sidebarBackdrop) sidebarBackdrop.classList.remove('show');
            }

            if (btnToggleSidebar && sidebar) {
                btnToggleSidebar.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                    if (sidebarBackdrop) sidebarBackdrop.classList.toggle('show');
                });
            }

            if (sidebarBackdrop) {
                sidebarBackdrop.addEventListener('click', closeSidebar);
            }

            const globalDeleteModalEl = document.getElementById('globalDeleteModal');
            const globalDeleteForm = document.getElementById('globalDeleteForm');
            const globalDeleteMessage = document.getElementById('globalDeleteMessage');

            function applyDeleteTriggerData(trigger) {
                if (!trigger || !globalDeleteForm) return false;
                let deleteUrl = trigger.getAttribute('data-delete-url')
                    || trigger.getAttribute('data-action')
                    || trigger.getAttribute('data-url')
                    || (trigger.tagName === 'A' ? trigger.getAttribute('href') : '');
                if ((!deleteUrl || deleteUrl === '#' || deleteUrl.startsWith('javascript:')) && trigger.getAttribute('data-id')) {
                    const basePath = window.location.pathname.replace(/\/+$/, '');
                    deleteUrl = `${basePath}/${trigger.getAttribute('data-id')}`;
                }
                if (!deleteUrl || deleteUrl === '#' || deleteUrl.startsWith('javascript:')) return false;

                globalDeleteForm.action = deleteUrl;
                globalDeleteForm.setAttribute('action', deleteUrl);

                if (globalDeleteMessage) {
                    const customMsg = trigger.getAttribute('data-delete-message')
                        || trigger.getAttribute('data-message')
                        || trigger.getAttribute('data-nama');
                    globalDeleteMessage.textContent = customMsg
                        ? (customMsg.toLowerCase().startsWith('apakah') ? customMsg : `Apakah Anda yakin ingin menghapus "${customMsg}"?`)
                        : 'Apakah Anda yakin ingin menghapus data ini?';
                }
                return true;
            }

            if (globalDeleteModalEl && globalDeleteForm && window.bootstrap) {
                const deleteModal = bootstrap.Modal.getOrCreateInstance(globalDeleteModalEl);
                globalDeleteModalEl.addEventListener('show.bs.modal', function (event) {
                    if (event.relatedTarget) applyDeleteTriggerData(event.relatedTarget);
                });
                document.addEventListener('click', function (e) {
                    const trigger = e.target.closest('.btn-delete, .btn-delete-modal, [data-delete-url], [data-action]');
                    if (!trigger) return;
                    if (!trigger.classList.contains('btn-delete')
                        && !trigger.classList.contains('btn-delete-modal')
                        && !trigger.hasAttribute('data-delete-url')
                        && trigger.getAttribute('data-bs-target') !== '#globalDeleteModal') return;
                    if (applyDeleteTriggerData(trigger) && !trigger.hasAttribute('data-bs-toggle')) {
                        e.preventDefault();
                        deleteModal.show();
                    }
                });
                globalDeleteForm.addEventListener('submit', function (e) {
                    const action = (this.getAttribute('action') || '').trim();
                    if (!action || action === '#' || action.startsWith('javascript:')) {
                        e.preventDefault();
                        e.stopImmediatePropagation();
                    }
                }, true);
            }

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
                        customClass: { popup: 'rounded-4 shadow-lg' }
                    }).then((result) => {
                        if (result.isConfirmed && form) form.submit();
                    });
                });
            });

            document.addEventListener('submit', function (e) {
                const form = e.target;
                if (!form || !form.classList.contains('form-delete-swal')) return;
                if (form.dataset.confirmed === 'true') return;
                e.preventDefault();
                e.stopImmediatePropagation();
                const message = form.getAttribute('data-delete-message') || 'Apakah Anda yakin ingin menghapus data ini?';
                Swal.fire({
                    title: 'Konfirmasi Hapus',
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#dc2626',
                    cancelButtonColor: '#64748b',
                    confirmButtonText: '<i class="bi bi-trash3 me-1"></i> Ya, Hapus',
                    cancelButtonText: 'Batal',
                    reverseButtons: true,
                    customClass: { popup: 'rounded-4 shadow-lg' }
                }).then((result) => {
                    if (result.isConfirmed) {
                        form.dataset.confirmed = 'true';
                        if (typeof form.requestSubmit === 'function') form.requestSubmit();
                        else form.submit();
                    }
                });
            }, true);

            const clockElements = document.querySelectorAll('.live-clock-text');
            if (clockElements.length > 0) {
                const dateFormatter = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    weekday: 'short',
                    day: '2-digit',
                    month: 'short',
                    year: 'numeric'
                });
                const timeFormatter = new Intl.DateTimeFormat('id-ID', {
                    timeZone: 'Asia/Jakarta',
                    hour: '2-digit',
                    minute: '2-digit',
                    second: '2-digit',
                    hour12: false
                });
                function updateIndonesianClock() {
                    const now = new Date();
                    const text = `${dateFormatter.format(now)} • ${timeFormatter.format(now).replaceAll('.', ':')} WIB`;
                    clockElements.forEach((el) => { el.textContent = text; });
                }
                updateIndonesianClock();
                setInterval(updateIndonesianClock, 1000);
            }
        });
    </script>

    @stack('scripts')
</body>
</html>