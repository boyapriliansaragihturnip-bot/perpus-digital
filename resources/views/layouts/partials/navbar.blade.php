@php
    $role = Auth::user()->role->name_role ?? '';
    $namaUser = Auth::user()->nama_lengkap ?? Auth::user()->name ?? 'Pengguna';
    $isAnggota = $role === 'anggota';
    $isKatalogActive = request()->routeIs('anggota.katalog') || request()->routeIs('books.show');
    $isPinjamanActive = request()->routeIs('anggota.dashboard') || request()->routeIs('anggota.pinjaman') || request()->routeIs('peminjaman.show');
    $isProfileActive = request()->routeIs('profile.*');
@endphp

<header class="navbar navbar-expand border-bottom px-3 px-md-4 py-2 navbar-top sticky-top no-print"
        style="background-color: rgba(255, 255, 255, 0.94); backdrop-filter: blur(10px); -webkit-backdrop-filter: blur(10px); border-color: #e2e8f0 !important; box-shadow: 0 2px 10px -2px rgba(15, 23, 42, 0.04); z-index: 1030;">
    
    {{-- Tombol Toggle Sidebar Mobile (Admin & Petugas) --}}
    @if (!$isAnggota)
        <button class="btn btn-outline-secondary btn-sm d-lg-none me-2 me-sm-3 d-inline-flex align-items-center justify-content-center flex-shrink-0"
                id="btnToggleSidebar" type="button"
                style="width: 36px; height: 36px; border-radius: 0.6rem; border-color: #cbd5e1;">
            <i class="bi bi-list fs-5 text-dark"></i>
        </button>
    @endif

    {{-- Judul Halaman / Brand Anggota --}}
    <div class="d-flex align-items-center gap-2 gap-md-3 min-w-0">
        @if ($isAnggota)
            <a href="{{ route('anggota.katalog') }}" class="text-decoration-none d-flex align-items-center gap-2 text-dark fw-bold">
                <div class="d-flex align-items-center justify-content-center rounded-3 flex-shrink-0"
                     style="width: 34px; height: 34px; background: linear-gradient(135deg, #1e3a8a, #2563eb); box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);">
                    <i class="bi bi-book-half text-white fs-6"></i>
                </div>
                <span class="text-nowrap" style="font-size: 1.02rem; letter-spacing: -0.2px; color: #0f172a;">E-Perpustakaan</span>
            </a>
            <span class="text-muted opacity-50 d-none d-lg-inline">|</span>
            <span class="text-secondary small fw-semibold d-none d-lg-inline text-truncate">@yield('page-title', 'Katalog')</span>
        @else
            <div class="min-w-0">
                <h5 class="mb-0 fw-bold text-truncate" style="color: #0f172a; font-size: 1.05rem; letter-spacing: -0.2px;">
                    @yield('page-title', 'Dashboard')
                </h5>
            </div>
        @endif
    </div>

    {{-- Bagian Kanan: Menu Anggota (Desktop/Tablet), Profil User, & Logout --}}
    <div class="ms-auto d-flex align-items-center gap-2 gap-md-3 flex-shrink-0">
        {{-- Navigasi Utama Anggota di Navbar Atas (Hanya layar >= 768px) --}}
        @if ($isAnggota)
            <div class="d-none d-md-flex align-items-center gap-1 bg-light p-1 rounded-3 border" style="border-color: #e2e8f0 !important;">
                <a href="{{ route('anggota.katalog') }}"
                   class="btn btn-sm px-3 fw-semibold {{ $isKatalogActive ? 'btn-primary shadow-sm' : 'btn-light text-secondary border-0 bg-transparent' }}"
                   style="border-radius: 0.5rem; transition: all 0.25s ease;">
                    <i class="bi bi-shop me-1"></i> Katalog
                </a>
                <a href="{{ route('anggota.dashboard') }}"
                   class="btn btn-sm px-3 fw-semibold {{ $isPinjamanActive ? 'btn-primary shadow-sm' : 'btn-light text-secondary border-0 bg-transparent' }}"
                   style="border-radius: 0.5rem; transition: all 0.25s ease;">
                    <i class="bi bi-speedometer2 me-1"></i> Pinjaman Saya
                </a>
            </div>
            <div class="vr d-none d-md-block opacity-25" style="height: 24px;"></div>
        @endif

        {{-- Info Akun Pengguna --}}
        @if (!$isAnggota)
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
        @else
            <div class="d-flex align-items-center gap-2">
                <div class="text-end d-none d-sm-block lh-sm">
                    <div class="fw-bold text-dark" style="font-size: 0.85rem;">{{ $namaUser }}</div>
                    <span class="badge text-uppercase mt-1"
                          style="font-size: 0.65rem; letter-spacing: 0.5px; background-color: #eff6ff; color: #1d4ed8; border: 1px solid #dbeafe; padding: 0.2rem 0.5rem; border-radius: 0.4rem;">
                        {{ $role }}
                    </span>
                </div>

                <div class="d-none d-sm-inline-flex align-items-center justify-content-center rounded-circle fw-bold text-white"
                     style="width: 36px; height: 36px; font-size: 0.85rem; background: linear-gradient(135deg, #0f172a, #1e3a8a); box-shadow: 0 2px 6px rgba(15, 23, 42, 0.15); flex-shrink: 0;">
                    {{ strtoupper(mb_substr($namaUser, 0, 1)) }}
                </div>
            </div>

            <div class="vr d-none d-sm-block opacity-25" style="height: 24px;"></div>
        @endif

        {{-- Tombol Logout --}}
        <form action="{{ route('logout') }}" method="POST" class="m-0">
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
</header>

{{-- Bottom Navigation Bar Khusus Anggota di Layar HP (< 768px) --}}
@if ($isAnggota)
    <nav class="mobile-bottom-nav d-flex d-md-none border-top shadow-lg no-print" aria-label="Navigasi Mobile">
        <a href="{{ route('anggota.katalog') }}"
           class="mobile-nav-item {{ $isKatalogActive ? 'active' : '' }}">
            <i class="bi {{ $isKatalogActive ? 'bi-shop-window' : 'bi-shop' }}"></i>
            <span>Katalog</span>
        </a>
        <a href="{{ route('anggota.dashboard') }}"
           class="mobile-nav-item {{ $isPinjamanActive ? 'active' : '' }}">
            <i class="bi {{ $isPinjamanActive ? 'bi-speedometer2' : 'bi-bag-check' }}"></i>
            <span>Pinjaman Saya</span>
        </a>
    </nav>
@endif