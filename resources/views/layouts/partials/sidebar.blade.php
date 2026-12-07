@php
    $role = Auth::user()->role->name_role ?? '';
@endphp

<aside class="sidebar" id="appSidebar">
    {{-- Brand Header Formal --}}
    <div class="brand">
        <div class="d-flex align-items-center justify-content-center rounded-3"
             style="width: 38px; height: 38px; background: linear-gradient(135deg, #2563eb, #38bdf8); box-shadow: 0 4px 12px rgba(37, 99, 235, 0.35); flex-shrink: 0;">
            <i class="bi bi-book-half text-white fs-5"></i>
        </div>
        <div class="d-flex flex-column lh-sm">
            <span style="font-size: 1.05rem; font-weight: 800; letter-spacing: -0.2px;">E-Perpustakaan</span>
            <small class="text-white text-opacity-50 fw-medium" style="font-size: 0.68rem; letter-spacing: 0.4px;">SISTEM INFORMASI</small>
        </div>
    </div>

    {{-- Navigasi Menu --}}
    <nav class="nav flex-column pt-2 pb-4" id="sidebarNavMenu">
        @if ($role === 'anggota')
            <div class="nav-section">Menu Peminjam</div>
            <a href="{{ route('anggota.katalog') }}" class="nav-link {{ request()->routeIs('anggota.katalog') || request()->routeIs('books.show') ? 'active' : '' }}">
                <i class="bi bi-shop"></i>
                <span>Katalog Pinjam Buku</span>
            </a>
            <a href="{{ route('anggota.dashboard') }}" class="nav-link {{ request()->routeIs('anggota.dashboard') || request()->routeIs('peminjaman.show') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                <span>Dashboard & Pinjaman</span>
            </a>
        @endif

        @if (in_array($role, ['admin', 'petugas']))
            <div class="nav-section">Utama</div>
            <a href="{{ route('dashboard') }}" class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard Staf</span>
            </a>
            <a href="{{ route('books.index') }}" class="nav-link {{ request()->routeIs('books.*') ? 'active' : '' }}">
                <i class="bi bi-journal-bookmark"></i>
                <span>Katalog Buku</span>
            </a>

            <div class="nav-section">Master Data Buku</div>
            <a href="{{ route('authors.index') }}" class="nav-link {{ request()->routeIs('authors.*') ? 'active' : '' }}">
                <i class="bi bi-person-badge"></i>
                <span>Penulis</span>
            </a>
            <a href="{{ route('categories.index') }}" class="nav-link {{ request()->routeIs('categories.*') ? 'active' : '' }}">
                <i class="bi bi-tags"></i>
                <span>Kategori</span>
            </a>
            <a href="{{ route('publishers.index') }}" class="nav-link {{ request()->routeIs('publishers.*') ? 'active' : '' }}">
                <i class="bi bi-building"></i>
                <span>Penerbit</span>
            </a>
            <a href="{{ route('berkas-digital.index') }}" class="nav-link {{ request()->routeIs('berkas-digital.*') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-pdf"></i>
                <span>Berkas Digital</span>
            </a>

            <div class="nav-section">Inventaris & Pengguna</div>
            <a href="{{ route('rak.index') }}" class="nav-link {{ request()->routeIs('rak.*') ? 'active' : '' }}">
                <i class="bi bi-grid-3x3-gap"></i>
                <span>Rak Buku</span>
            </a>
            <a href="{{ route('exemplars.index') }}" class="nav-link {{ request()->routeIs('exemplars.*') ? 'active' : '' }}">
                <i class="bi bi-upc-scan"></i>
                <span>Eksemplar Buku</span>
            </a>
            <a href="{{ route('members.index') }}" class="nav-link {{ request()->routeIs('members.*') ? 'active' : '' }}">
                <i class="bi bi-people"></i>
                <span>Data Anggota</span>
            </a>
            @if ($role === 'admin')
                <a href="{{ route('petugas.index') }}" class="nav-link {{ request()->routeIs('petugas.*') ? 'active' : '' }}">
                    <i class="bi bi-person-workspace"></i>
                    <span>Data Petugas</span>
                </a>
            @endif

            <div class="nav-section">Sirkulasi & Denda</div>
            <a href="{{ route('peminjaman.index') }}" class="nav-link {{ request()->routeIs('peminjaman.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-up-right-circle"></i>
                <span>Peminjaman</span>
            </a>
            <a href="{{ route('pengembalian.index') }}" class="nav-link {{ request()->routeIs('pengembalian.*') ? 'active' : '' }}">
                <i class="bi bi-arrow-down-left-circle"></i>
                <span>Pengembalian</span>
            </a>
            <a href="{{ route('denda.index') }}" class="nav-link {{ request()->routeIs('denda.*') ? 'active' : '' }}">
                <i class="bi bi-cash-coin"></i>
                <span>Data Denda</span>
            </a>
        @endif

        @if ($role === 'admin')
            <div class="nav-section">Laporan</div>
            <a href="{{ route('laporan.buku') }}" class="nav-link {{ request()->routeIs('laporan.buku') ? 'active' : '' }}">
                <i class="bi bi-file-earmark-bar-graph"></i>
                <span>Laporan Buku</span>
            </a>
            <a href="{{ route('laporan.anggota') }}" class="nav-link {{ request()->routeIs('laporan.anggota') ? 'active' : '' }}">
                <i class="bi bi-person-lines-fill"></i>
                <span>Laporan Anggota</span>
            </a>
            <a href="{{ route('laporan.peminjaman') }}" class="nav-link {{ request()->routeIs('laporan.peminjaman') ? 'active' : '' }}">
                <i class="bi bi-journal-arrow-up"></i>
                <span>Laporan Peminjaman</span>
            </a>
            <a href="{{ route('laporan.pengembalian') }}" class="nav-link {{ request()->routeIs('laporan.pengembalian') ? 'active' : '' }}">
                <i class="bi bi-journal-arrow-down"></i>
                <span>Laporan Pengembalian</span>
            </a>
            <a href="{{ route('laporan.denda') }}" class="nav-link {{ request()->routeIs('laporan.denda') ? 'active' : '' }}">
                <i class="bi bi-receipt"></i>
                <span>Laporan Denda</span>
            </a>
        @endif
    </nav>
</aside>

<script>
    // Otomatis memposisikan scroll sidebar agar menu yang sedang aktif tetap terlihat di layar
    document.addEventListener('DOMContentLoaded', function () {
        const sidebar = document.getElementById('appSidebar');
        const activeLink = sidebar ? sidebar.querySelector('.nav-link.active') : null;
        if (sidebar && activeLink) {
            const linkRect = activeLink.getBoundingClientRect();
            const sidebarRect = sidebar.getBoundingClientRect();
            if (linkRect.bottom > sidebarRect.bottom || linkRect.top < sidebarRect.top + 80) {
                activeLink.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }
    });
</script>