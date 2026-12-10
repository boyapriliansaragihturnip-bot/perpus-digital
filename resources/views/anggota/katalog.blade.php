@extends('layouts.app')

@section('title', 'Katalog Peminjaman Buku')
@section('page-title', 'Etalase Peminjaman Buku')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-accent: #38bdf8;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --card-spring: cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* ==========================================================================
       1. HERO BANNER DENGAN AMBIENT ORBS & ANIMASI HALUS
       ========================================================================== */
    .catalog-hero {
        background: linear-gradient(125deg, #090d16 0%, #172554 48%, #1d4ed8 100%);
        border-radius: 1.25rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 18px 36px -12px rgba(23, 37, 84, 0.38);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }

    .catalog-hero::before,
    .catalog-hero::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(2px);
    }

    .catalog-hero::before {
        top: -35%;
        right: -8%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, rgba(56, 189, 248, 0) 70%);
        animation: floatOrb 8s ease-in-out infinite alternate;
    }

    .catalog-hero::after {
        bottom: -45%;
        left: 15%;
        width: 260px;
        height: 260px;
        background: radial-gradient(circle, rgba(99, 102, 241, 0.22) 0%, rgba(99, 102, 241, 0) 70%);
        animation: floatOrb 10s ease-in-out infinite alternate-reverse;
    }

    @keyframes floatOrb {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(-18px, 14px) scale(1.08); }
    }

    .hero-btn-glass {
        background: rgba(255, 255, 255, 0.95);
        color: #1e3a8a;
        border: 1px solid rgba(255, 255, 255, 0.4);
        border-radius: 0.75rem;
        transition: all 0.3s var(--card-spring);
    }
    .hero-btn-glass:hover {
        background: #ffffff;
        color: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(0, 0, 0, 0.25) !important;
    }

    /* ==========================================================================
       2. POLICY BANNER
       ========================================================================== */
    .policy-banner {
        background: linear-gradient(90deg, #fffbeb 0%, #fef3c7 100%);
        border: 1px solid #fde68a;
        border-left: 4px solid #d97706;
        border-radius: 0.9rem;
        color: #78350f;
    }

    /* ==========================================================================
       3. LIVE SEARCH & FILTER BAR
       ========================================================================== */
    .filter-card {
        border: 1px solid var(--lib-border);
        border-radius: 1.1rem;
        background: var(--lib-surface);
        box-shadow: 0 8px 24px -6px rgba(15, 23, 42, 0.05);
    }

    .live-search-box {
        display: flex;
        align-items: center;
        height: 44px;
        background-color: #f8fafc;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.75rem;
        padding: 0 0.85rem;
        gap: 0.55rem;
        transition: all 0.25s ease;
    }
    .live-search-box:hover {
        border-color: #94a3b8;
        background-color: #ffffff;
    }
    .live-search-box:focus-within {
        border-color: var(--lib-secondary);
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }
    .live-search-box .search-prefix {
        color: #64748b;
        display: inline-flex;
        align-items: center;
        font-size: 0.95rem;
        transition: color 0.2s ease;
    }
    .live-search-box:focus-within .search-prefix {
        color: var(--lib-secondary);
    }
    .live-search-box .search-field {
        flex: 1;
        min-width: 0;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        font-size: 0.9rem;
        color: #0f172a;
    }
    .live-search-box .btn-clear-search {
        width: 24px;
        height: 24px;
        border: none;
        border-radius: 50%;
        background-color: #e2e8f0;
        color: #475569;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.72rem;
        cursor: pointer;
        transition: all 0.2s ease;
    }
    .live-search-box .btn-clear-search:hover {
        background-color: #cbd5e1;
        color: #0f172a;
    }

    .filter-select {
        height: 44px;
        border-radius: 0.75rem;
        border: 1.5px solid #cbd5e1;
        background-color: #f8fafc;
        font-size: 0.9rem;
        color: #0f172a;
        transition: all 0.25s ease;
    }
    .filter-select:hover {
        border-color: #94a3b8;
        background-color: #ffffff;
    }
    .filter-select:focus {
        border-color: var(--lib-secondary);
        background-color: #ffffff;
        box-shadow: 0 0 0 4px rgba(37, 99, 235, 0.12);
    }

    #katalogGridWrapper {
        transition: opacity 0.22s ease, transform 0.22s ease;
    }
    #katalogGridWrapper.is-loading {
        opacity: 0.5;
        transform: scale(0.995);
        pointer-events: none;
    }

    /* ==========================================================================
       4. KARTU BUKU PREMIUM + EFEK 3D & SHIMMER
       ========================================================================== */
    .catalog-grid > [class*="col-"] {
        flex-direction: column;
        perspective: 1100px;
    }

    .book-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 1px solid #e2e8f0;
        border-radius: 1.15rem;
        background: #ffffff;
        box-shadow: 0 6px 20px -6px rgba(15, 23, 42, 0.06);
        transition: transform 0.4s var(--card-spring), box-shadow 0.4s var(--card-spring), border-color 0.3s ease;
        overflow: hidden;
        position: relative;
        will-change: transform;
    }

    .book-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 3px;
        background: linear-gradient(90deg, #2563eb, #38bdf8, #818cf8);
        opacity: 0;
        transition: opacity 0.35s ease;
        z-index: 4;
    }

    .book-card:hover {
        transform: translateY(-8px);
        border-color: #93c5fd;
        box-shadow: 0 24px 40px -12px rgba(30, 58, 138, 0.18), 0 8px 16px -6px rgba(15, 23, 42, 0.06) !important;
    }

    .book-card:hover::before {
        opacity: 1;
    }

    /* Sampul Buku dengan Spine Shading & Hover Zoom */
    .book-cover-wrapper {
        height: 250px;
        background: radial-gradient(circle at 30% 20%, #f8fafc 0%, #e2e8f0 100%);
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }

    /* Efek lipatan punggung buku (book spine) di sisi kiri */
    .book-cover-wrapper::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 14px;
        background: linear-gradient(to right, rgba(15, 23, 42, 0.22), rgba(255, 255, 255, 0.18) 45%, rgba(15, 23, 42, 0.06) 75%, transparent);
        z-index: 2;
        pointer-events: none;
    }

    .book-cover-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.65s var(--card-spring), filter 0.4s ease;
    }

    .book-card:hover .book-cover-wrapper img {
        transform: scale(1.07);
    }

    .book-cover-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.55) 0%, rgba(15, 23, 42, 0.12) 45%, transparent 100%);
        opacity: 0;
        transition: opacity 0.35s ease;
        z-index: 1;
    }

    .book-card:hover .book-cover-overlay {
        opacity: 1;
    }

    /* Quick-View Floating Badge saat Hover */
    .cover-quick-hint {
        position: absolute;
        bottom: 12px;
        left: 14px;
        right: 14px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        color: #ffffff;
        font-size: 0.74rem;
        font-weight: 500;
        opacity: 0;
        transform: translateY(8px);
        transition: all 0.35s var(--card-spring);
        z-index: 3;
        pointer-events: none;
    }

    .book-card:hover .cover-quick-hint {
        opacity: 1;
        transform: translateY(0);
    }

    /* Glassmorphism Stock Badge + Shimmer */
    .stock-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        font-size: 0.73rem;
        font-weight: 600;
        padding: 0.38rem 0.85rem;
        border-radius: 2rem;
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        letter-spacing: 0.25px;
        z-index: 3;
        overflow: hidden;
    }

    .stock-available {
        background: rgba(21, 128, 61, 0.9);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.3);
        box-shadow: 0 4px 12px rgba(21, 128, 61, 0.3);
    }

    .stock-available::after {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 60%;
        height: 100%;
        background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.35), transparent);
        animation: badgeShimmer 3.5s infinite;
    }

    @keyframes badgeShimmer {
        0%, 65% { left: -100%; }
        100% { left: 160%; }
    }

    .stock-empty {
        background: rgba(185, 28, 28, 0.9);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
        box-shadow: 0 4px 12px rgba(185, 28, 28, 0.3);
    }

    /* Kategori Pill */
    .category-row {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.5rem;
        min-height: 25px;
        overflow: hidden;
    }

    .category-pill {
        font-size: 0.71rem;
        font-weight: 600;
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        padding: 0.25rem 0.65rem;
        border-radius: 2rem;
        display: inline-block;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: all 0.25s ease;
    }

    .category-pill:hover {
        background: #1d4ed8;
        color: #ffffff;
        border-color: #1d4ed8;
        transform: translateY(-1px);
    }

    /* Judul Buku */
    .book-title {
        font-size: 1.04rem;
        font-weight: 700;
        line-height: 1.4;
        color: #0f172a;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: calc(1.04rem * 1.4 * 2);
        transition: color 0.25s ease;
    }

    .book-card:hover .book-title {
        color: var(--lib-secondary);
    }

    .book-author {
        font-size: 0.81rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    .book-synopsis {
        font-size: 0.82rem;
        line-height: 1.58;
        color: #64748b;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: calc(0.82rem * 1.58 * 2);
    }

    /* Meta Box Penerbit & Tahun */
    .book-meta-box {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 0.65rem;
        padding: 0.45rem 0.7rem;
        font-size: 0.77rem;
        color: #475569;
    }

    .book-footer-group {
        margin-top: auto;
        display: flex;
        flex-direction: column;
    }

    /* Tombol Aksi Card */
    .btn-smooth {
        border-radius: 0.68rem;
        transition: all 0.28s var(--card-spring);
        font-weight: 600;
    }
    .btn-smooth:hover:not(:disabled) {
        transform: translateY(-2px);
    }

    .btn-pinjam-glow {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        box-shadow: 0 4px 12px rgba(37, 99, 235, 0.28);
    }
    .btn-pinjam-glow:hover:not(:disabled) {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%);
        box-shadow: 0 8px 18px rgba(30, 58, 138, 0.36);
    }

    /* Modal Formal */
    .modal-content-formal {
        border-radius: 1.15rem;
        overflow: hidden;
    }
    .modal-header-formal {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    }

    /* Animasi Staggered Masuk Kartu */
    @keyframes cardEntrance {
        from {
            opacity: 0;
            transform: translateY(22px) scale(0.97);
        }
        to {
            opacity: 1;
            transform: translateY(0) scale(1);
        }
    }
    .animate-card {
        opacity: 0;
        animation: cardEntrance 0.55s var(--card-spring) var(--delay, 0s) forwards;
    }

    /* ==========================================================================
       5. RESPONSIF MOBILE (< 576px)
       ========================================================================== */
    @media (max-width: 575.98px) {
        .catalog-hero {
            border-radius: 0.95rem;
        }
        .catalog-hero h4 {
            font-size: 1.15rem;
        }
        .book-card {
            border-radius: 0.9rem;
        }
        .book-cover-wrapper {
            height: 168px;
        }
        .stock-badge {
            top: 8px;
            right: 8px;
            font-size: 0.64rem;
            padding: 0.24rem 0.55rem;
        }
        .category-row {
            margin-bottom: 0.35rem;
            min-height: 22px;
        }
        .category-pill {
            font-size: 0.64rem;
            padding: 0.18rem 0.5rem;
        }
        .book-title {
            font-size: 0.86rem;
            line-height: 1.32;
            min-height: calc(0.86rem * 1.32 * 2);
            margin-bottom: 0.25rem !important;
        }
        .book-author {
            font-size: 0.74rem;
            margin-bottom: 0.45rem !important;
        }
        .book-meta-box {
            font-size: 0.68rem !important;
            padding: 0.32rem 0.48rem !important;
            margin-bottom: 0.45rem !important;
            flex-wrap: nowrap !important;
            gap: 0.25rem;
        }
        .book-card .btn-smooth {
            font-size: 0.76rem;
            padding: 0.42rem 0.5rem !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $maksPinjam = (int) ($member->maksimal_peminjaman ?? 3);
    $kuotaPenuh = $sedangDipinjam >= $maksPinjam;
@endphp

{{-- Header Profil Anggota --}}
<div class="catalog-hero text-white p-3 p-sm-4 mb-3 mb-md-4">
    <div class="d-flex flex-column flex-sm-row justify-content-between align-items-start align-items-sm-center gap-3 position-relative z-1">
        <div>
            <span class="badge bg-white bg-opacity-10 text-white border border-white border-opacity-25 rounded-pill px-3 py-1 mb-2 small">
                <i class="bi bi-journal-bookmark-fill me-1 text-info"></i> Sistem Layanan Perpustakaan
            </span>
            <h4 class="fw-bold mb-1">Selamat Datang, {{ Auth::user()->nama_lengkap }}</h4>
            <p class="mb-0 small text-white text-opacity-75">
                <span class="d-inline-block">No. Kartu: <strong class="text-white">{{ $member->no_kartu_anggota ?? '-' }}</strong></span>
                <span class="mx-2 opacity-50 d-none d-sm-inline">|</span>
                <span class="d-block d-sm-inline mt-1 mt-sm-0">
                    Kuota Aktif:
                    <span class="badge {{ $kuotaPenuh ? 'bg-danger text-white' : 'bg-warning text-dark' }} fw-semibold ms-1">
                        {{ $sedangDipinjam }} / {{ $maksPinjam }} Buku
                    </span>
                </span>
            </p>
        </div>
        <div class="w-100 w-sm-auto">
            <a href="{{ route('anggota.dashboard') }}" class="btn hero-btn-glass w-100 w-sm-auto px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-bag-check-fill me-1"></i> Pinjaman Saya ({{ $sedangDipinjam }})
            </a>
        </div>
    </div>
</div>

{{-- Ketentuan Peminjaman --}}
<div class="policy-banner p-3 shadow-sm small d-flex align-items-start align-items-md-center gap-2 gap-sm-3 mb-3 mb-md-4">
    <div class="bg-warning bg-opacity-25 p-2 rounded-circle d-flex align-items-center justify-content-center flex-shrink-0">
        <i class="bi bi-info-circle-fill fs-6 text-dark"></i>
    </div>
    <div style="font-size: 0.83rem;">
        <strong class="d-block text-dark mb-0">Ketentuan &amp; Tata Tertib Peminjaman</strong>
        Durasi peminjaman maksimal <strong>14 hari kalender</strong> (maks. <strong>{{ $maksPinjam }} buku</strong> aktif bersamaan). Keterlambatan dikenakan <strong>denda Rp 1.000 / hari</strong>.
    </div>
</div>

{{-- Live Search & Filter Bar --}}
<div class="filter-card p-3 p-md-4 mb-3 mb-md-4">
    <form action="{{ route('anggota.katalog') }}" method="GET" id="katalogFilterForm" class="row g-2 g-md-3 align-items-center">
        <div class="col-12 col-md-7">
            <div class="live-search-box">
                <span class="search-prefix">
                    <i class="bi bi-search" id="searchIcon"></i>
                    <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                </span>
                <input type="text" name="search" id="katalogSearchInput"
                       class="search-field"
                       placeholder="Ketik judul buku, penulis, atau ISBN..."
                       value="{{ $search }}" autocomplete="off">
                <button type="button" id="btnClearSearch"
                        class="btn-clear-search {{ $search ? '' : 'd-none' }}"
                        title="Hapus Pencarian">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>
        </div>
        <div class="col-12 col-md-5 d-flex gap-2">
            <select name="category_id" id="katalogCategorySelect" class="form-select filter-select">
                <option value="">Semua Kategori Koleksi</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>
            <button type="button" id="btnResetAll"
                    class="btn btn-outline-secondary btn-smooth px-3 flex-shrink-0 {{ ($search || $categoryId) ? '' : 'd-none' }}"
                    title="Reset Semua Filter">
                <i class="bi bi-arrow-counterclockwise"></i>
            </button>
        </div>
    </form>

    <div id="activeFilterSummary">
        @if ($categoryId || $search)
            <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 small">
                <div class="text-muted">
                    Menampilkan hasil untuk:
                    @if ($search)
                        <span class="badge bg-dark bg-opacity-75 me-1">"{{ $search }}"</span>
                    @endif
                    @if ($categoryId)
                        @php $activeCat = $categories->firstWhere('id', $categoryId); @endphp
                        @if ($activeCat)
                            <span class="badge bg-primary">{{ $activeCat->nama_kategori }}</span>
                        @endif
                    @endif
                </div>
                <button type="button" class="btn btn-link btn-sm text-danger text-decoration-none fw-semibold p-0 btn-reset-live">
                    <i class="bi bi-x-circle me-1"></i>Reset Filter
                </button>
            </div>
        @endif
    </div>
</div>

{{-- Kontainer Grid Katalog + Modal + Pagination --}}
<div id="katalogGridWrapper">
    <div class="row g-2 g-sm-3 g-lg-4 catalog-grid">
        @forelse ($books as $index => $book)
            @php
                $stokSiap = $book->exemplars->count();
                $primaryCat = $book->categories->first();
                $extraCatCount = $book->categories->count() - 1;
                $isNinthCard = ($index === 8);

                $rawCover = $book->cover_image ?? $book->cover ?? $book->gambar ?? null;
                $coverUrl = null;
                if ($rawCover) {
                    if (preg_match('#^https?://#i', $rawCover)) {
                        $coverUrl = $rawCover;
                    } elseif (str_starts_with(ltrim($rawCover, '/\\'), 'uploads/')) {
                        $coverUrl = asset(ltrim($rawCover, '/\\'));
                    } else {
                        $cleanCover = preg_replace('#^(public/|storage/)#', '', ltrim($rawCover, '/\\'));
                        $coverUrl = asset('storage/' . $cleanCover);
                    }
                }
            @endphp
            <div class="col-6 col-md-6 col-lg-4 {{ $isNinthCard ? 'd-none d-lg-flex' : 'd-flex' }} animate-card" style="--delay: {{ ($index % 6) * 0.06 }}s;">
                <div class="card book-card tilt-book-card h-100 w-100">
                    <div class="book-cover-wrapper">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="{{ $book->title }}" loading="lazy"
                                 onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                            <div class="w-100 h-100 d-none d-flex flex-column align-items-center justify-content-center text-secondary p-2 text-center">
                                <div class="bg-white p-2 p-sm-3 rounded-circle shadow-sm mb-1 mb-sm-2">
                                    <i class="bi bi-book text-primary fs-4"></i>
                                </div>
                                <span class="fw-medium text-muted" style="font-size: 0.72rem;">Tanpa Sampul</span>
                            </div>
                        @else
                            <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary p-2 text-center">
                                <div class="bg-white p-2 p-sm-3 rounded-circle shadow-sm mb-1 mb-sm-2">
                                    <i class="bi bi-book text-primary fs-4"></i>
                                </div>
                                <span class="fw-medium text-muted" style="font-size: 0.72rem;">Tanpa Sampul</span>
                            </div>
                        @endif

                        <div class="book-cover-overlay"></div>

                        {{-- Info Singkat Muncul Saat Hover --}}
                        <div class="cover-quick-hint d-none d-sm-flex">
                            <span><i class="bi bi-upc-scan me-1"></i>{{ $book->isbn ?: 'ISBN -' }}</span>
                            <span>{{ $book->publication_year ?: '' }}</span>
                        </div>

                        @if ($stokSiap > 0)
                            <span class="stock-badge stock-available">
                                <i class="bi bi-check-circle-fill me-1"></i> Stok: {{ $stokSiap }}
                            </span>
                        @else
                            <span class="stock-badge stock-empty">
                                <i class="bi bi-x-circle-fill me-1"></i> Habis
                            </span>
                        @endif
                    </div>

                    <div class="card-body d-flex flex-column p-2 p-sm-3 p-lg-4">
                        <div class="category-row">
                            @if ($primaryCat)
                                <button type="button"
                                        class="category-pill btn-filter-cat {{ (string) $categoryId === (string) $primaryCat->id ? 'bg-primary text-white border-primary' : '' }}"
                                        data-category-id="{{ $primaryCat->id }}"
                                        title="Filter kategori {{ $primaryCat->nama_kategori }}">
                                    {{ $primaryCat->nama_kategori }}
                                </button>
                                @if ($extraCatCount > 0)
                                    <span class="badge bg-light text-secondary border rounded-pill flex-shrink-0" style="font-size: 0.62rem;" title="{{ $book->categories->pluck('nama_kategori')->join(', ') }}">
                                        +{{ $extraCatCount }}
                                    </span>
                                @endif
                            @else
                                <span class="category-pill">Umum</span>
                            @endif
                        </div>

                        <h5 class="book-title mb-1" title="{{ $book->title }}">{{ $book->title }}</h5>
                        <div class="book-author text-muted mb-2 mb-sm-3">
                            <i class="bi bi-person-fill me-1 text-primary opacity-75"></i>
                            {{ $book->authors->pluck('nama_penulis')->join(', ') ?: 'Penulis Tidak Diketahui' }}
                        </div>

                        <p class="book-synopsis mb-3 d-none d-sm-block">
                            {{ $book->description ?: 'Belum ada ringkasan sinopsis untuk koleksi buku ini.' }}
                        </p>

                        <div class="book-footer-group">
                            <div class="book-meta-box d-flex justify-content-between align-items-center mb-2 mb-sm-3">
                                <span class="text-truncate" style="min-width: 0;" title="{{ $book->publisher->nama_penerbit ?? '-' }}">
                                    <i class="bi bi-building me-1 text-primary opacity-75"></i>{{ $book->publisher->nama_penerbit ?? '-' }}
                                </span>
                                <span class="fw-semibold text-dark flex-shrink-0 ms-1">{{ $book->publication_year ?: '-' }}</span>
                            </div>

                            <div class="d-flex flex-column flex-sm-row gap-1 gap-sm-2">
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-secondary btn-sm btn-smooth flex-fill py-2">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>

                                @if ($stokSiap > 0 && !$kuotaPenuh)
                                    <button type="button" class="btn btn-primary btn-pinjam-glow btn-sm btn-smooth flex-fill py-2"
                                            data-bs-toggle="modal" data-bs-target="#pinjamModal{{ $book->id }}">
                                        <i class="bi bi-journal-plus me-1"></i> Pinjam
                                    </button>
                                @elseif ($kuotaPenuh)
                                    <button type="button" class="btn btn-light text-danger border btn-sm btn-smooth flex-fill py-2" disabled title="Kuota peminjaman maksimal tercapai">
                                        Kuota Penuh
                                    </button>
                                @else
                                    <button type="button" class="btn btn-light text-muted border btn-sm btn-smooth flex-fill py-2" disabled>
                                        Habis
                                    </button>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12 animate-card">
                <div class="card border-0 shadow-sm rounded-4 text-center py-5">
                    <div class="card-body py-4 text-muted">
                        <div class="bg-primary bg-opacity-10 d-inline-flex p-4 rounded-circle mb-3">
                            <i class="bi bi-journal-x text-primary" style="font-size: 2.5rem;"></i>
                        </div>
                        <h5 class="fw-bold text-dark">Koleksi Buku Tidak Ditemukan</h5>
                        <p class="small mb-3">Maaf, tidak ada buku yang sesuai dengan kata kunci atau kategori yang Anda pilih.</p>
                        @if ($search || $categoryId)
                            <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-4 btn-reset-live">
                                Tampilkan Semua Buku
                            </button>
                        @endif
                    </div>
                </div>
            </div>
        @endforelse
    </div>

    {{-- Modal Form Peminjaman --}}
    @foreach ($books as $book)
        @if ($book->exemplars->count() > 0 && !$kuotaPenuh)
        <div class="modal fade" id="pinjamModal{{ $book->id }}" tabindex="-1" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
                <form action="{{ route('anggota.pinjam', $book->id) }}" method="POST" class="modal-content modal-content-formal border-0 shadow-lg form-pinjam-buku">
                    @csrf
                    <div class="modal-header modal-header-formal text-white py-3">
                        <h5 class="modal-title fs-6 fw-bold">
                            <i class="bi bi-journal-bookmark-fill me-2"></i>Formulir Peminjaman Koleksi
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3 p-sm-4 bg-white">
                        <div class="p-3 bg-light border rounded-3 mb-3">
                            <div class="fw-bold text-dark mb-1">{{ $book->title }}</div>
                            <div class="small text-muted">
                                <i class="bi bi-person me-1"></i> {{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}
                            </div>
                            <div class="small text-muted">
                                <i class="bi bi-tag me-1"></i> {{ $book->categories->pluck('nama_kategori')->join(', ') ?: '-' }}
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-dark">Pilih Kode Eksemplar Fisik <span class="text-danger">*</span></label>
                            <select name="exemplar_id" class="form-select" required>
                                @foreach ($book->exemplars as $ex)
                                    <option value="{{ $ex->id }}">
                                        {{ $ex->copy_code }} {{ $ex->rak ? '— Lokasi Rak: ' . $ex->rak->kode_rak : '' }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row g-2 g-sm-3 mb-2">
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-dark">Mulai Pinjam <span class="text-danger">*</span></label>
                                <input type="date" id="tglPinjam{{ $book->id }}" name="tanggal_pinjam" class="form-control tgl-pinjam"
                                       data-target="#tglKembali{{ $book->id }}"
                                       data-duration="#durasiInfo{{ $book->id }}"
                                       value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                            </div>
                            <div class="col-6">
                                <label class="form-label small fw-semibold text-dark">Batas Kembali <span class="text-danger">*</span></label>
                                <input type="date" id="tglKembali{{ $book->id }}" name="tanggal_jatuh_tempo" class="form-control tgl-kembali"
                                       data-start="#tglPinjam{{ $book->id }}"
                                       data-duration="#durasiInfo{{ $book->id }}"
                                       value="{{ date('Y-m-d', strtotime('+7 days')) }}"
                                       min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                                       max="{{ date('Y-m-d', strtotime('+14 days')) }}" required>
                            </div>
                        </div>

                        <div class="small text-primary fw-medium mb-3" id="durasiInfo{{ $book->id }}">
                            <i class="bi bi-clock-history me-1"></i> Durasi peminjaman: <strong>7 hari kalender</strong>
                        </div>

                        <div class="alert alert-danger border-0 bg-danger bg-opacity-10 text-danger small mb-0 rounded-3">
                            <div class="d-flex gap-2">
                                <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                                <div>
                                    <strong>Perhatian Sanksi Keterlambatan:</strong><br>
                                    Pengembalian melewati <strong>Tanggal Batas Kembali</strong> dikenakan denda <strong>Rp 1.000/hari</strong> serta sanksi ganti rugi jika buku rusak atau hilang.
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0 px-3 px-sm-4 py-3">
                        <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-primary btn-pinjam-glow btn-smooth px-4 btn-submit-pinjam">
                            <i class="bi bi-check2-circle me-1"></i> Konfirmasi Peminjaman
                        </button>
                    </div>
                </form>
            </div>
        </div>
        @endif
    @endforeach

    {{-- Pagination --}}
    @if ($books->hasPages())
        <div class="mt-4 mt-md-5 d-flex justify-content-center">
            {{ $books->withQueryString()->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    function parseLocalDate(str) {
        const [y, m, d] = str.split('-').map(Number);
        return new Date(y, m - 1, d);
    }

    function formatLocalDate(d) {
        const y = d.getFullYear();
        const m = String(d.getMonth() + 1).padStart(2, '0');
        const day = String(d.getDate()).padStart(2, '0');
        return `${y}-${m}-${day}`;
    }

    function updateDurationBadge(startStr, endStr, durationSelector) {
        const el = document.querySelector(durationSelector);
        if (!el || !startStr || !endStr) return;
        const start = parseLocalDate(startStr);
        const end = parseLocalDate(endStr);
        const diffDays = Math.round((end - start) / (1000 * 60 * 60 * 24));
        if (diffDays > 0) {
            el.innerHTML = `<i class="bi bi-clock-history me-1"></i> Durasi peminjaman: <strong>${diffDays} hari kalender</strong>`;
        }
    }

    // Efek 3D Tilt halus saat pointer bergerak di atas kartu (khusus perangkat desktop/mouse)
    function initCardTilt() {
        if (!window.matchMedia('(hover: hover) and (pointer: fine)').matches) return;

        document.querySelectorAll('.tilt-book-card').forEach(function (card) {
            card.addEventListener('mousemove', function (e) {
                const rect = card.getBoundingClientRect();
                const x = (e.clientX - rect.left) / rect.width - 0.5;
                const y = (e.clientY - rect.top) / rect.height - 0.5;
                const rotateX = (-y * 5).toFixed(2);
                const rotateY = (x * 5).toFixed(2);
                card.style.transform = `translateY(-8px) rotateX(${rotateX}deg) rotateY(${rotateY}deg)`;
            });

            card.addEventListener('mouseleave', function () {
                card.style.transform = '';
            });
        });
    }

    document.addEventListener('DOMContentLoaded', function () {
        initCardTilt();

        // Event Delegation untuk Tanggal Peminjaman & Pengembalian
        document.addEventListener('change', function (e) {
            if (e.target.classList.contains('tgl-pinjam')) {
                const inputPinjam = e.target;
                const targetSelector = inputPinjam.getAttribute('data-target');
                const durationSelector = inputPinjam.getAttribute('data-duration');
                const inputKembali = document.querySelector(targetSelector);
                if (!inputKembali || !inputPinjam.value) return;

                const tglPinjam = parseLocalDate(inputPinjam.value);

                const minKembali = new Date(tglPinjam);
                minKembali.setDate(minKembali.getDate() + 1);

                const maxKembali = new Date(tglPinjam);
                maxKembali.setDate(maxKembali.getDate() + 14);

                const defaultKembali = new Date(tglPinjam);
                defaultKembali.setDate(defaultKembali.getDate() + 7);

                inputKembali.min = formatLocalDate(minKembali);
                inputKembali.max = formatLocalDate(maxKembali);

                if (inputKembali.value < inputKembali.min || inputKembali.value > inputKembali.max) {
                    inputKembali.value = formatLocalDate(defaultKembali);
                }

                updateDurationBadge(inputPinjam.value, inputKembali.value, durationSelector);
            }

            if (e.target.classList.contains('tgl-kembali')) {
                const inputKembali = e.target;
                const startSelector = inputKembali.getAttribute('data-start');
                const durationSelector = inputKembali.getAttribute('data-duration');
                const inputPinjam = document.querySelector(startSelector);
                if (inputPinjam && inputPinjam.value && inputKembali.value) {
                    updateDurationBadge(inputPinjam.value, inputKembali.value, durationSelector);
                }
            }
        });

        // Loading state saat submit form peminjaman
        document.addEventListener('submit', function (e) {
            if (e.target.classList.contains('form-pinjam-buku')) {
                const btn = e.target.querySelector('.btn-submit-pinjam');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
                }
            }
        });

        // Live Search & Filter Kategori AJAX
        const filterForm = document.getElementById('katalogFilterForm');
        const searchInput = document.getElementById('katalogSearchInput');
        const categorySelect = document.getElementById('katalogCategorySelect');
        const btnClearSearch = document.getElementById('btnClearSearch');
        const btnResetAll = document.getElementById('btnResetAll');
        const gridWrapper = document.getElementById('katalogGridWrapper');
        const activeFilterSummary = document.getElementById('activeFilterSummary');
        const searchIcon = document.getElementById('searchIcon');
        const searchSpinner = document.getElementById('searchSpinner');

        let debounceTimer = null;
        let currentController = null;

        function setLoading(loading) {
            if (loading) {
                gridWrapper.classList.add('is-loading');
                searchIcon.classList.add('d-none');
                searchSpinner.classList.remove('d-none');
            } else {
                gridWrapper.classList.remove('is-loading');
                searchIcon.classList.remove('d-none');
                searchSpinner.classList.add('d-none');
            }
        }

        function fetchKatalog(url) {
            if (currentController) {
                currentController.abort();
            }
            currentController = new AbortController();
            setLoading(true);

            fetch(url, {
                signal: currentController.signal,
                headers: { 'X-Requested-With': 'XMLHttpRequest' }
            })
            .then(res => res.text())
            .then(html => {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newGridWrapper = doc.getElementById('katalogGridWrapper');
                const newFilterSummary = doc.getElementById('activeFilterSummary');

                if (newGridWrapper && gridWrapper) {
                    gridWrapper.innerHTML = newGridWrapper.innerHTML;
                    initCardTilt();
                }
                if (newFilterSummary && activeFilterSummary) {
                    activeFilterSummary.innerHTML = newFilterSummary.innerHTML;
                }

                window.history.replaceState({}, '', url);
            })
            .catch(err => {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat katalog:', err);
                }
            })
            .finally(() => {
                setLoading(false);
            });
        }

        function triggerFilter() {
            const keyword = searchInput ? searchInput.value.trim() : '';
            const catId = categorySelect ? categorySelect.value : '';

            if (btnClearSearch) {
                btnClearSearch.classList.toggle('d-none', keyword === '');
            }
            if (btnResetAll) {
                btnResetAll.classList.toggle('d-none', keyword === '' && catId === '');
            }

            const baseUrl = filterForm.getAttribute('action');
            const url = new URL(baseUrl, window.location.origin);
            if (keyword !== '') url.searchParams.set('search', keyword);
            if (catId !== '') url.searchParams.set('category_id', catId);

            fetchKatalog(url.toString());
        }

        if (searchInput && filterForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(triggerFilter, 350);
            });

            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                triggerFilter();
            });
        }

        if (categorySelect) {
            categorySelect.addEventListener('change', function () {
                clearTimeout(debounceTimer);
                triggerFilter();
            });
        }

        if (btnClearSearch) {
            btnClearSearch.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.focus();
                triggerFilter();
            });
        }

        if (btnResetAll) {
            btnResetAll.addEventListener('click', function () {
                searchInput.value = '';
                if (categorySelect) categorySelect.value = '';
                triggerFilter();
            });
        }

        document.addEventListener('click', function (e) {
            const pageLink = e.target.closest('#katalogGridWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchKatalog(pageLink.getAttribute('href'));
                gridWrapper.scrollIntoView({ behavior: 'smooth', block: 'start' });
                return;
            }

            const catBtn = e.target.closest('.btn-filter-cat');
            if (catBtn && categorySelect) {
                categorySelect.value = catBtn.getAttribute('data-category-id');
                triggerFilter();
                return;
            }

            if (e.target.closest('.btn-reset-live')) {
                searchInput.value = '';
                if (categorySelect) categorySelect.value = '';
                triggerFilter();
            }
        });
    });
</script>
@endpush