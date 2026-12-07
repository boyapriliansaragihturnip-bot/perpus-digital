@extends('layouts.app')

@section('title', 'Katalog Peminjaman Buku')
@section('page-title', 'Etalase Peminjaman Buku')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --smooth-transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    /* Hero Banner Formal & Elegan */
    .catalog-hero {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
        border-radius: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.25);
    }
    .catalog-hero::before {
        content: '';
        position: absolute;
        top: -50%;
        right: -10%;
        width: 320px;
        height: 320px;
        background: radial-gradient(circle, rgba(255,255,255,0.1) 0%, rgba(255,255,255,0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Alert Ketentuan Formal */
    .policy-banner {
        background-color: #fffbeb;
        border-left: 4px solid #d97706;
        border-radius: 0.75rem;
        color: #78350f;
    }

    /* Search & Filter Bar */
    .filter-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.03);
    }
    .filter-card .form-control,
    .filter-card .form-select {
        border-radius: 0.65rem;
        border-color: #cbd5e1;
        padding: 0.6rem 1rem;
        transition: var(--smooth-transition);
    }
    .filter-card .form-control:focus,
    .filter-card .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Grid Buku: pastikan setiap kolom merenggangkan tinggi card */
    .catalog-grid > [class*="col-"] {
        flex-direction: column;
    }

    /* Kartu Buku */
    .book-card {
        display: flex;
        flex-direction: column;
        height: 100%;
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        transition: var(--smooth-transition);
        overflow: hidden;
        position: relative;
    }
    .book-card:hover {
        transform: translateY(-6px);
        border-color: #bfdbfe;
        box-shadow: 0 20px 30px -10px rgba(15, 23, 42, 0.12) !important;
    }

    /* Sampul Buku dengan Efek Zoom Smooth */
    .book-cover-wrapper {
        height: 245px;
        background: linear-gradient(145deg, #f1f5f9, #e2e8f0);
        position: relative;
        overflow: hidden;
        flex-shrink: 0;
    }
    .book-cover-wrapper img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transition: transform 0.6s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .book-card:hover .book-cover-wrapper img {
        transform: scale(1.06);
    }
    .book-cover-overlay {
        position: absolute;
        inset: 0;
        background: linear-gradient(to top, rgba(15, 23, 42, 0.35) 0%, transparent 40%);
        opacity: 0;
        transition: opacity 0.35s ease;
    }
    .book-card:hover .book-cover-overlay {
        opacity: 1;
    }

    /* Glassmorphism Stock Badge */
    .stock-badge {
        position: absolute;
        top: 12px;
        right: 12px;
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.4rem 0.85rem;
        border-radius: 2rem;
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        letter-spacing: 0.2px;
        z-index: 2;
    }
    .stock-available {
        background: rgba(22, 163, 74, 0.9);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }
    .stock-empty {
        background: rgba(220, 38, 38, 0.9);
        color: #ffffff;
        border: 1px solid rgba(255, 255, 255, 0.25);
    }

    /* Wrapper Kategori agar Rapi 1 Baris & Terpotong di Dalam Pill */
    .category-row {
        display: flex;
        align-items: center;
        gap: 0.35rem;
        margin-bottom: 0.45rem;
        min-height: 24px;
        overflow: hidden;
    }
    .category-pill {
        font-size: 0.72rem;
        font-weight: 600;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.25rem 0.6rem;
        border-radius: 0.45rem;
        display: inline-block;
        max-width: 100%;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
        transition: var(--smooth-transition);
    }
    .category-pill:hover {
        background-color: #1d4ed8;
        color: #ffffff;
        border-color: #1d4ed8;
    }

    /* Judul Buku: Kunci tinggi tepat 2 baris agar semua card sejajar */
    .book-title {
        font-size: 1.05rem;
        line-height: 1.4;
        color: #0f172a;
        display: -webkit-box;
        -webkit-line-clamp: 2;
        -webkit-box-orient: vertical;
        overflow: hidden;
        min-height: calc(1.05rem * 1.4 * 2);
        transition: color 0.25s ease;
    }
    .book-card:hover .book-title {
        color: var(--lib-secondary);
    }

    .book-author {
        font-size: 0.8rem;
        white-space: nowrap;
        overflow: hidden;
        text-overflow: ellipsis;
    }

    /* Bagian Bawah Card selalu sejajar rata bawah */
    .book-footer-group {
        margin-top: auto;
        display: flex;
        flex-direction: column;
    }

    /* Tombol Smooth */
    .btn-smooth {
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
        font-weight: 500;
    }
    .btn-smooth:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    /* Modal Formal */
    .modal-content-formal {
        border-radius: 1rem;
        overflow: hidden;
    }
    .modal-header-formal {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    }

    /* Animasi Masuk Kartu Bertahap */
    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(14px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-card {
        animation: fadeSlideUp 0.45s ease var(--delay, 0s) forwards;
    }

    /* Optimasi Responsif HP (2 Kolom Card Sejajar Presisi) */
    @media (max-width: 575.98px) {
        .catalog-hero {
            border-radius: 0.85rem;
        }
        .catalog-hero h4 {
            font-size: 1.15rem;
        }
        .book-card {
            border-radius: 0.85rem;
        }
        .book-cover-wrapper {
            height: 165px;
        }
        .stock-badge {
            top: 8px;
            right: 8px;
            font-size: 0.65rem;
            padding: 0.25rem 0.55rem;
        }
        .category-row {
            margin-bottom: 0.35rem;
            min-height: 21px;
        }
        .category-pill {
            font-size: 0.64rem;
            padding: 0.18rem 0.48rem;
        }
        .book-title {
            font-size: 0.86rem;
            line-height: 1.32;
            min-height: calc(0.86rem * 1.32 * 2);
            margin-bottom: 0.25rem !important;
        }
        .book-author {
            font-size: 0.74rem;
            margin-bottom: 0.5rem !important;
        }
        .book-meta-box {
            font-size: 0.68rem !important;
            padding: 0.32rem 0.45rem !important;
            margin-bottom: 0.45rem !important;
            flex-wrap: nowrap !important;
            gap: 0.25rem;
        }
        .book-card .btn-smooth {
            font-size: 0.76rem;
            padding: 0.4rem 0.5rem !important;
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
                <i class="bi bi-journal-bookmark-fill me-1"></i> Sistem Layanan Perpustakaan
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
            <a href="{{ route('anggota.dashboard') }}" class="btn btn-light btn-smooth w-100 w-sm-auto px-3 py-2 fw-semibold text-primary shadow-sm">
                <i class="bi bi-bag-check-fill me-1"></i> Pinjaman Saya ({{ $sedangDipinjam }})
            </a>
        </div>
    </div>
</div>

{{-- Ketentuan Peminjaman --}}
<div class="policy-banner p-3 shadow-sm small d-flex align-items-start align-items-md-center gap-2 gap-sm-3 mb-3 mb-md-4">
    <div class="bg-warning bg-opacity-25 p-2 rounded-circle text-warning d-flex align-items-center justify-content-center flex-shrink-0">
        <i class="bi bi-info-circle-fill fs-6 fs-sm-5 text-dark"></i>
    </div>
    <div style="font-size: 0.82rem;">
        <strong class="d-block text-dark mb-0">Ketentuan &amp; Tata Tertib Peminjaman</strong>
        Durasi peminjaman maksimal <strong>14 hari kalender</strong> (maks. <strong>{{ $maksPinjam }} buku</strong> aktif bersamaan). Keterlambatan dikenakan <strong>denda Rp 1.000 / hari</strong>.
    </div>
</div>

{{-- Form Pencarian & Filter --}}
<div class="filter-card p-3 p-md-4 mb-3 mb-md-4">
    <form action="{{ route('anggota.katalog') }}" method="GET" class="row g-2 align-items-center">
        <div class="col-12 col-md-6">
            <div class="input-group">
                <span class="input-group-text bg-light border-end-0 text-muted" style="border-radius: 0.65rem 0 0 0.65rem;">
                    <i class="bi bi-search"></i>
                </span>
                <input type="text" name="search" class="form-control border-start-0 ps-1"
                       placeholder="Cari judul buku, penulis, atau ISBN..."
                       value="{{ $search }}" style="border-radius: 0 0.65rem 0.65rem 0;">
            </div>
        </div>
        <div class="col-8 col-md-4">
            <select name="category_id" class="form-select" onchange="this.form.submit()">
                <option value="">Semua Kategori</option>
                @foreach ($categories as $cat)
                    <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                        {{ $cat->nama_kategori }}
                    </option>
                @endforeach
            </select>
        </div>
        <div class="col-4 col-md-2 d-flex gap-1 gap-sm-2">
            <button type="submit" class="btn btn-primary btn-smooth w-100 py-2 fw-semibold">
                Cari
            </button>
            @if ($search || $categoryId)
                <a href="{{ route('anggota.katalog') }}" class="btn btn-outline-secondary btn-smooth py-2 px-2 px-sm-3" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </div>
    </form>

    @if ($categoryId || $search)
        <div class="mt-3 pt-2 border-top d-flex flex-wrap align-items-center justify-content-between gap-2 small">
            <div class="text-muted">
                Hasil untuk:
                @if ($search)
                    <span class="badge bg-secondary me-1">"{{ $search }}"</span>
                @endif
                @if ($categoryId)
                    @php $activeCat = $categories->firstWhere('id', $categoryId); @endphp
                    @if ($activeCat)
                        <span class="badge bg-primary">{{ $activeCat->nama_kategori }}</span>
                    @endif
                @endif
            </div>
            <a href="{{ route('anggota.katalog') }}" class="text-danger text-decoration-none fw-semibold">
                <i class="bi bi-x-circle me-1"></i>Reset
            </a>
        </div>
    @endif
</div>

{{-- Grid Katalog Buku: 8 Card di HP/Tablet (2x4) dan 9 Card di Desktop (3x3) --}}
<div class="row g-2 g-sm-3 g-lg-4 catalog-grid">
    @forelse ($books as $index => $book)
        @php
            $stokSiap = $book->exemplars->count();
            $primaryCat = $book->categories->first();
            $extraCatCount = $book->categories->count() - 1;
            $isNinthCard = ($index === 8);

            // Resolusi URL Sampul (Mendukung URL eksternal, uploads/covers, maupun storage)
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
            <div class="card book-card h-100 w-100 shadow-sm">
                <div class="book-cover-wrapper">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="{{ $book->title }}" loading="lazy"
                             onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                        <div class="w-100 h-100 d-none d-flex flex-column align-items-center justify-content-center text-secondary p-2 text-center">
                            <div class="bg-white p-2 p-sm-3 rounded-circle shadow-sm mb-1 mb-sm-2">
                                <i class="bi bi-book text-primary fs-4 fs-sm-2"></i>
                            </div>
                            <span class="fw-medium text-muted" style="font-size: 0.72rem;">Tanpa Sampul</span>
                        </div>
                    @else
                        <div class="w-100 h-100 d-flex flex-column align-items-center justify-content-center text-secondary p-2 text-center">
                            <div class="bg-white p-2 p-sm-3 rounded-circle shadow-sm mb-1 mb-sm-2">
                                <i class="bi bi-book text-primary fs-4 fs-sm-2"></i>
                            </div>
                            <span class="fw-medium text-muted" style="font-size: 0.72rem;">Tanpa Sampul</span>
                        </div>
                    @endif

                    <div class="book-cover-overlay"></div>

                    @if ($stokSiap > 0)
                        <span class="stock-badge stock-available shadow-sm">
                            <i class="bi bi-check-circle-fill me-1"></i> Stok: {{ $stokSiap }}
                        </span>
                    @else
                        <span class="stock-badge stock-empty shadow-sm">
                            <i class="bi bi-x-circle-fill me-1"></i> Habis
                        </span>
                    @endif
                </div>

                <div class="card-body d-flex flex-column p-2 p-sm-3 p-lg-4">
                    {{-- Kategori utama ditampilkan rapi dalam 1 baris tanpa "..." di luar pill --}}
                    <div class="category-row">
                        @if ($primaryCat)
                            <a href="{{ route('anggota.katalog', array_filter(['category_id' => $primaryCat->id, 'search' => $search])) }}"
                               class="category-pill text-decoration-none {{ (string) $categoryId === (string) $primaryCat->id ? 'bg-primary text-white border-primary' : '' }}"
                               title="Filter kategori {{ $primaryCat->nama_kategori }}">
                                {{ $primaryCat->nama_kategori }}
                            </a>
                            @if ($extraCatCount > 0)
                                <span class="badge bg-light text-secondary border flex-shrink-0" style="font-size: 0.62rem;" title="{{ $book->categories->pluck('nama_kategori')->join(', ') }}">
                                    +{{ $extraCatCount }}
                                </span>
                            @endif
                        @else
                            <span class="category-pill">Umum</span>
                        @endif
                    </div>

                    <h5 class="book-title fw-bold mb-1" title="{{ $book->title }}">{{ $book->title }}</h5>
                    <div class="book-author text-muted mb-2 mb-sm-3">
                        <i class="bi bi-person me-1 text-primary"></i>
                        {{ $book->authors->pluck('nama_penulis')->join(', ') ?: 'Penulis Tidak Diketahui' }}
                    </div>

                    {{-- Sinopsis hanya tampil di layar >= sm agar card di HP tetap ringkas dan seragam --}}
                    <p class="card-text small text-secondary mb-3 d-none d-sm-block" style="line-height: 1.6;">
                        {{ \Illuminate\Support\Str::limit($book->description ?: 'Belum ada ringkasan sinopsis untuk koleksi buku ini.', 95) }}
                    </p>

                    {{-- Kelompok Bawah (Penerbit + Tombol) selalu sejajar rata bawah --}}
                    <div class="book-footer-group">
                        <div class="book-meta-box d-flex justify-content-between align-items-center small text-muted border-top border-bottom py-2 mb-2 mb-sm-3 bg-light px-2 rounded">
                            <span class="text-truncate" style="min-width: 0;" title="{{ $book->publisher->nama_penerbit ?? '-' }}">
                                <i class="bi bi-building me-1"></i>{{ $book->publisher->nama_penerbit ?? '-' }}
                            </span>
                            <span class="flex-shrink-0 ms-1">{{ $book->publication_year ?: '-' }}</span>
                        </div>

                        <div class="d-flex flex-column flex-sm-row gap-1 gap-sm-2">
                            <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-secondary btn-sm btn-smooth flex-fill py-2">
                                <i class="bi bi-eye me-1"></i> Detail
                            </a>

                            @if ($stokSiap > 0 && !$kuotaPenuh)
                                <button type="button" class="btn btn-primary btn-sm btn-smooth flex-fill py-2 fw-semibold shadow-sm"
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
        <div class="col-12">
            <div class="card border-0 shadow-sm rounded-4 text-center py-5">
                <div class="card-body py-4 text-muted">
                    <div class="bg-light d-inline-flex p-4 rounded-circle mb-3">
                        <i class="bi bi-journal-x text-secondary" style="font-size: 2.5rem;"></i>
                    </div>
                    <h5 class="fw-bold text-dark">Koleksi Buku Tidak Ditemukan</h5>
                    <p class="small mb-3">Maaf, tidak ada buku yang sesuai dengan kata kunci atau kategori yang Anda pilih.</p>
                    @if ($search || $categoryId)
                        <a href="{{ route('anggota.katalog') }}" class="btn btn-outline-primary btn-sm btn-smooth px-4">
                            Tampilkan Semua Buku
                        </a>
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
                    <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold btn-submit-pinjam">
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

    // Otomatis menyesuaikan batas tanggal kembali (maksimal 14 hari dari tanggal pinjam)
    document.querySelectorAll('.tgl-pinjam').forEach(function (inputPinjam) {
        inputPinjam.addEventListener('change', function () {
            const targetSelector = this.getAttribute('data-target');
            const durationSelector = this.getAttribute('data-duration');
            const inputKembali = document.querySelector(targetSelector);
            if (!inputKembali || !this.value) return;

            const tglPinjam = parseLocalDate(this.value);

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

            updateDurationBadge(this.value, inputKembali.value, durationSelector);
        });
    });

    // Perbarui hitungan durasi hari ketika tanggal pengembalian diubah
    document.querySelectorAll('.tgl-kembali').forEach(function (inputKembali) {
        inputKembali.addEventListener('change', function () {
            const startSelector = this.getAttribute('data-start');
            const durationSelector = this.getAttribute('data-duration');
            const inputPinjam = document.querySelector(startSelector);
            if (inputPinjam && inputPinjam.value && this.value) {
                updateDurationBadge(inputPinjam.value, this.value, durationSelector);
            }
        });
    });

    // Loading state saat konfirmasi peminjaman disubmit
    document.querySelectorAll('.form-pinjam-buku').forEach(function (form) {
        form.addEventListener('submit', function () {
            const btn = this.querySelector('.btn-submit-pinjam');
            if (btn) {
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
            }
        });
    });
</script>
@endpush