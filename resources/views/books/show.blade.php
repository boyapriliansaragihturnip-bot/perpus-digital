@extends('layouts.app')

@section('title', 'Detail Buku - ' . $book->title)
@section('page-title', 'Detail Informasi Buku')
@section('page-icon', 'bi-book-half')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-accent: #38bdf8;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --spring-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    /* ==========================================================================
       1. ANIMASI & KARTU UTAMA ELEGAN
       ========================================================================== */
    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(18px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-section {
        opacity: 0;
        animation: fadeSlideUp 0.55s var(--spring-ease) var(--delay, 0s) forwards;
    }

    .detail-card {
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.25rem;
        background: var(--lib-surface);
        box-shadow: 0 12px 32px -10px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        position: relative;
    }

    .detail-card-accent::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: linear-gradient(90deg, #0f172a 0%, #1e3a8a 45%, #2563eb 75%, #38bdf8 100%);
        z-index: 2;
    }

    .section-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.15rem 1.45rem;
    }

    .icon-box {
        width: 40px;
        height: 40px;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    /* ==========================================================================
       2. SHOWCASE SAMPUL BUKU 3D & BOOK SPINE
       ========================================================================== */
    .cover-showcase {
        background: radial-gradient(circle at 50% 25%, #eff6ff 0%, #f1f5f9 65%, #e2e8f0 100%);
        border-radius: 1.1rem;
        padding: 1.65rem 1.35rem;
        border: 1px solid #dbeafe;
        display: flex;
        align-items: center;
        justify-content: center;
        position: relative;
        overflow: hidden;
    }

    .cover-showcase::before {
        content: '';
        position: absolute;
        width: 190px;
        height: 190px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.14) 0%, transparent 70%);
        top: -30px;
        right: -30px;
        pointer-events: none;
    }

    .book-3d-frame {
        position: relative;
        display: inline-flex;
        border-radius: 0.45rem 0.85rem 0.85rem 0.45rem;
        box-shadow:
            -6px 10px 22px rgba(15, 23, 42, 0.22),
            0 4px 10px rgba(30, 58, 138, 0.12);
        transition: transform 0.45s var(--spring-ease), box-shadow 0.45s var(--spring-ease);
        overflow: hidden;
        background: #ffffff;
    }

    .cover-showcase:hover .book-3d-frame {
        transform: translateY(-5px) rotateY(-4deg) scale(1.02);
        box-shadow:
            -10px 18px 32px rgba(15, 23, 42, 0.26),
            0 6px 16px rgba(37, 99, 235, 0.18);
    }

    /* Efek lipatan punggung buku di sisi kiri */
    .book-3d-frame::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 16px;
        background: linear-gradient(
            to right,
            rgba(15, 23, 42, 0.28),
            rgba(255, 255, 255, 0.26) 40%,
            rgba(15, 23, 42, 0.08) 72%,
            transparent
        );
        pointer-events: none;
        z-index: 2;
    }

    .book-3d-frame img {
        max-height: 315px;
        width: auto;
        max-width: 100%;
        object-fit: cover;
        display: block;
    }

    .cover-placeholder-lg {
        width: 195px;
        height: 275px;
        background: linear-gradient(160deg, #ffffff 0%, #f8fafc 100%);
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
        padding: 1rem;
        text-align: center;
    }

    /* ==========================================================================
       3. STATUS & KATEGORI PILLS
       ========================================================================== */
    .availability-box {
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-radius: 0.95rem;
        padding: 0.95rem;
    }

    .category-pill {
        background: linear-gradient(135deg, #eff6ff 0%, #dbeafe 100%);
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        padding: 0.32rem 0.85rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: all 0.25s ease;
    }
    .category-pill:hover {
        background: #1d4ed8;
        color: #ffffff;
        border-color: #1d4ed8;
        transform: translateY(-1px);
    }

    /* ==========================================================================
       4. GRID METADATA & SINOPSIS EDITORIAL
       ========================================================================== */
    .book-main-title {
        font-size: clamp(1.35rem, 2.2vw, 1.85rem);
        line-height: 1.3;
        letter-spacing: -0.015em;
        color: #0f172a;
    }

    .meta-box {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border: 1px solid #e2e8f0;
        border-radius: 0.95rem;
        padding: 0.9rem 1rem;
        height: 100%;
        display: flex;
        align-items: flex-start;
        gap: 0.75rem;
        transition: all 0.28s var(--spring-ease);
    }
    .meta-box:hover {
        border-color: #93c5fd;
        transform: translateY(-3px);
        box-shadow: 0 10px 20px -8px rgba(37, 99, 235, 0.14);
    }

    .meta-icon {
        width: 34px;
        height: 34px;
        border-radius: 0.6rem;
        background-color: #eff6ff;
        color: #2563eb;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.95rem;
        flex-shrink: 0;
    }

    .meta-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.18rem;
    }

    .meta-value {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
        word-break: break-word;
    }

    .isbn-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #1e3a8a;
    }

    .synopsis-box {
        background: linear-gradient(135deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1px solid #e2e8f0;
        border-left: 4px solid #2563eb;
        border-radius: 0.95rem;
        padding: 1.15rem 1.3rem;
        color: #334155;
        line-height: 1.75;
        font-size: 0.93rem;
    }

    .ebook-chip {
        border: 1px solid #dbeafe;
        background: #ffffff;
        color: #1e3a8a;
        border-radius: 0.75rem;
        padding: 0.55rem 0.95rem;
        font-size: 0.84rem;
        font-weight: 600;
        transition: all 0.25s var(--spring-ease);
    }
    .ebook-chip:hover {
        background: #eff6ff;
        border-color: #2563eb;
        color: #1d4ed8;
        transform: translateY(-2px);
        box-shadow: 0 6px 14px -4px rgba(37, 99, 235, 0.18);
    }

    /* ==========================================================================
       5. LIVE SEARCH & TABEL EKSEMPLAR FISIK
       ========================================================================== */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 215px;
        height: 36px;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        padding: 0 0.65rem;
        gap: 0.45rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .live-search-box:hover { border-color: #94a3b8; }
    .live-search-box:focus-within {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }
    .live-search-box .search-prefix {
        color: #64748b;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
    }
    .live-search-box:focus-within .search-prefix { color: var(--lib-secondary); }
    .live-search-box .search-field {
        flex: 1;
        min-width: 0;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        font-size: 0.85rem;
        color: #0f172a;
    }
    .live-search-box .btn-clear-search {
        width: 20px;
        height: 20px;
        border: none;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        cursor: pointer;
    }
    .live-search-box .btn-clear-search:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }

    .live-status-select {
        height: 36px;
        width: 165px;
        border-color: #cbd5e1;
        border-radius: 0.65rem;
        font-size: 0.85rem;
        color: #0f172a;
    }
    .live-status-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    #exemplarTableWrapper {
        transition: opacity 0.22s ease;
    }
    #exemplarTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    .copy-code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.3rem 0.68rem;
        border-radius: 0.5rem;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-block;
    }

    .rak-pill {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.28rem 0.68rem;
        border-radius: 0.5rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .status-pill {
        padding: 0.34rem 0.78rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .status-available { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .status-borrowed { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .status-maintenance { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .status-lost { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.92rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.89rem;
    }
    .table-formal tbody tr { transition: background-color 0.2s ease; }
    .table-formal tbody tr:hover { background-color: #f8fafc; }

    /* ==========================================================================
       6. TOMBOL & MODAL FORMAL
       ========================================================================== */
    .btn-smooth {
        border-radius: 0.7rem;
        transition: all 0.28s var(--spring-ease);
        font-weight: 600;
    }
    .btn-smooth:hover:not(:disabled) { transform: translateY(-2px); }

    .btn-pinjam-glow {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.28);
    }
    .btn-pinjam-glow:hover:not(:disabled) {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%);
        box-shadow: 0 10px 22px rgba(30, 58, 138, 0.36);
    }

    .modal-content-formal {
        border-radius: 1.15rem;
        overflow: hidden;
    }
    .modal-header-formal {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    }

    /* ==========================================================================
       7. RESPONSIF MOBILE (< 768px)
       ========================================================================== */
    @media (max-width: 767.98px) {
        .section-card-header {
            padding: 1rem !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.8rem !important;
        }
        .exemplar-filter-form {
            width: 100% !important;
            flex-direction: column !important;
        }
        .live-search-box,
        .live-status-select {
            width: 100% !important;
            height: 38px !important;
        }
        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $role = Auth::user()->role->name_role ?? '';
    $isStaff = in_array($role, ['admin', 'petugas']);
    $isAnggota = $role === 'anggota';

    $rawCover = $book->cover_image ?? null;
    $coverUrl = null;
    if ($rawCover) {
        if (preg_match('#^https?://#i', $rawCover)) {
            $coverUrl = $rawCover;
        } elseif (str_starts_with(ltrim($rawCover, '/\\'), 'uploads/')) {
            $coverUrl = asset(ltrim($rawCover, '/\\'));
        } else {
            $coverUrl = asset('storage/' . preg_replace('#^(public/|storage/)#', '', ltrim($rawCover, '/\\')));
        }
    }

    $availableUnitList = $book->exemplars()->with('rak')->where('status', 'available')->get();
    $berkasList = $book->berkasDigital ?? collect();
@endphp

{{-- Bar Navigasi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 animate-section" style="--delay: 0s;">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ $isAnggota ? route('anggota.katalog') : route('books.index') }}"
           class="btn btn-outline-secondary btn-sm btn-smooth px-3 py-2 bg-white shadow-sm">
            <i class="bi bi-arrow-left me-1"></i>
            {{ $isAnggota ? 'Kembali ke Katalog Buku' : 'Kembali ke Data Buku' }}
        </a>

        @if ($isStaff)
            <a href="{{ route('books.exemplars', $book->id) }}"
               class="btn btn-outline-primary btn-sm btn-smooth px-3 py-2 bg-white shadow-sm">
                <i class="bi bi-upc-scan me-1"></i> Kelola Eksemplar
            </a>
        @endif
    </div>

    @if ($isStaff)
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('books.edit', $book->id) }}"
               class="btn btn-warning text-dark btn-sm btn-smooth px-3 py-2 shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Edit Informasi Buku
            </a>
        </div>
    @endif
</div>

{{-- Kartu Utama Detail Informasi Buku --}}
<div class="detail-card detail-card-accent mb-4 animate-section" style="--delay: 0.06s;">
    <div class="card-body p-3 p-sm-4 p-lg-5">
        <div class="row g-4 g-lg-5 align-items-start">
            {{-- Kolom Sampul & Status Stok --}}
            <div class="col-md-4 col-lg-3">
                <div class="cover-showcase mb-3">
                    <div class="book-3d-frame">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" alt="Sampul {{ $book->title }}"
                                 onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                            <div class="cover-placeholder-lg d-none">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle mb-2">
                                    <i class="bi bi-book text-primary fs-2"></i>
                                </div>
                                <span class="small fw-semibold text-dark">Tanpa Sampul</span>
                                <small class="text-muted" style="font-size: 0.72rem;">Koleksi Perpustakaan</small>
                            </div>
                        @else
                            <div class="cover-placeholder-lg">
                                <div class="bg-primary bg-opacity-10 p-3 rounded-circle mb-2">
                                    <i class="bi bi-book text-primary fs-2"></i>
                                </div>
                                <span class="small fw-semibold text-dark">Tanpa Sampul</span>
                                <small class="text-muted" style="font-size: 0.72rem;">Koleksi Perpustakaan</small>
                            </div>
                        @endif
                    </div>
                </div>

                {{-- Ringkasan Ketersediaan --}}
                <div class="availability-box text-center mb-3">
                    <div class="small text-muted fw-semibold mb-2">Status Ketersediaan Fisik</div>
                    @if ($book->stok_tersedia > 0)
                        <span class="status-pill status-available">
                            <i class="bi bi-check-circle-fill"></i>
                            Tersedia ({{ $book->stok_tersedia }} / {{ $book->total_stok }} Unit)
                        </span>
                    @else
                        <span class="status-pill status-lost">
                            <i class="bi bi-x-circle-fill"></i>
                            Stok Kosong (0 / {{ $book->total_stok }} Unit)
                        </span>
                    @endif
                </div>

                {{-- Tombol Pinjam Khusus Anggota --}}
                @if ($isAnggota)
                    @if ($book->stok_tersedia > 0)
                        <button type="button"
                                class="btn btn-primary btn-pinjam-glow w-100 btn-smooth py-2.5"
                                data-bs-toggle="modal" data-bs-target="#pinjamDetailModal">
                            <i class="bi bi-journal-plus me-1"></i> Ajukan Peminjaman
                        </button>
                    @else
                        <button type="button" class="btn btn-light text-muted border w-100 btn-smooth py-2.5" disabled>
                            <i class="bi bi-slash-circle me-1"></i> Stok Sedang Kosong
                        </button>
                    @endif
                @endif
            </div>

            {{-- Kolom Informasi Bibliografi Buku --}}
            <div class="col-md-8 col-lg-9">
                {{-- Kategori --}}
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @forelse ($book->categories as $cat)
                        <span class="category-pill">
                            <i class="bi bi-bookmark-fill" style="font-size: 0.65rem;"></i>
                            {{ $cat->nama_kategori }}
                        </span>
                    @empty
                        <span class="badge bg-light text-muted border rounded-pill px-3 py-1">Tanpa Kategori</span>
                    @endforelse
                </div>

                {{-- Judul & Penulis --}}
                <h1 class="book-main-title fw-bold mb-2">{{ $book->title }}</h1>

                <div class="d-flex flex-wrap align-items-center gap-2 text-muted mb-4 pb-3 border-bottom" style="font-size: 0.92rem;">
                    <span>
                        <i class="bi bi-person-fill text-primary me-1"></i>
                        Penulis: <strong class="text-dark">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</strong>
                    </span>
                    <span class="opacity-50 d-none d-sm-inline">&bull;</span>
                    <span>
                        <i class="bi bi-building text-primary me-1"></i>
                        Penerbit: <strong class="text-dark">{{ $book->publisher->nama_penerbit ?? '-' }}</strong>
                    </span>
                </div>

                {{-- Grid Metadata --}}
                <div class="row g-3 mb-4">
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <span class="meta-icon"><i class="bi bi-upc-scan"></i></span>
                            <div class="min-w-0">
                                <div class="meta-label">Nomor ISBN</div>
                                <div class="meta-value isbn-mono">{{ $book->isbn ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <span class="meta-icon"><i class="bi bi-calendar-event"></i></span>
                            <div class="min-w-0">
                                <div class="meta-label">Tahun Terbit</div>
                                <div class="meta-value">{{ $book->publication_year ?: '-' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <span class="meta-icon"><i class="bi bi-file-earmark-text"></i></span>
                            <div class="min-w-0">
                                <div class="meta-label">Ketebalan</div>
                                <div class="meta-value">{{ $book->jumlah_halaman ? $book->jumlah_halaman . ' Halaman' : '-' }}</div>
                            </div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <span class="meta-icon"><i class="bi bi-translate"></i></span>
                            <div class="min-w-0">
                                <div class="meta-label">Bahasa &amp; Edisi</div>
                                <div class="meta-value">{{ $book->bahasa ?: '-' }}{{ $book->edisi ? ' • ' . $book->edisi : '' }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Berkas Digital / E-Book (Selalu Tampil) --}}
                <div class="pt-2">
                    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                        <h6 class="fw-bold text-dark mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-file-earmark-pdf-fill text-danger"></i>
                            <span>Berkas Digital / E-Book ({{ $berkasList->count() }} Berkas)</span>
                        </h6>

                        @if ($isStaff && Route::has('berkas-digital.index'))
                            <a href="{{ route('berkas-digital.index', ['book_id' => $book->id]) }}"
                               class="btn btn-outline-primary btn-sm btn-smooth">
                                <i class="bi bi-plus-circle me-1"></i> Kelola Berkas Digital
                            </a>
                        @endif
                    </div>

                    @if ($berkasList->count() > 0)
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($berkasList as $berkas)
                                @php
                                    $rawBerkasPath = \App\Http\Controllers\BerkasDigitalController::getRawPath($berkas);
                                    $isExternalBerkas = \App\Http\Controllers\BerkasDigitalController::isExternalUrl($rawBerkasPath);
                                    $formatBadge = strtoupper($berkas->file_format ?? $berkas->format_file ?? ($isExternalBerkas ? 'URL' : 'FILE'));
                                    $labelBerkas = $berkas->judul_berkas
                                        ?? $berkas->nama_file
                                        ?? $berkas->file_name
                                        ?? ($isExternalBerkas ? 'Buka Tautan E-Book (' . $formatBadge . ')' : 'Unduh E-Book (' . $formatBadge . ')');
                                @endphp
                                <a href="{{ $isExternalBerkas ? $rawBerkasPath : route('berkas-digital.download', $berkas->id) }}"
                                   @if ($isExternalBerkas) target="_blank" rel="noopener noreferrer" @endif
                                   class="btn ebook-chip d-inline-flex align-items-center gap-2">
                                    <i class="bi {{ $isExternalBerkas ? 'bi-box-arrow-up-right text-info' : 'bi-cloud-arrow-down-fill text-primary' }}"></i>
                                    <span>{{ $labelBerkas }}</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" style="font-size: 0.7rem;">
                                        {{ $formatBadge }}
                                    </span>
                                </a>
                            @endforeach
                        </div>
                    @else
                        <div class="p-3 rounded-3 bg-light border text-muted small d-flex align-items-center gap-2">
                            <i class="bi bi-info-circle text-primary"></i>
                            <span>Belum ada berkas digital / e-book yang dilampirkan untuk buku ini.</span>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Daftar Unit Eksemplar Fisik (Dengan Live Search & Filter Status AJAX) --}}
<div id="section-eksemplar" class="detail-card animate-section" style="--delay: 0.14s;">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-bookshelf"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Unit Eksemplar &amp; Lokasi Rak</h6>
                <small class="text-muted" id="exemplarTotalInfo">
                    Total tercatat: <strong>{{ $exemplars->total() }}</strong> unit fisik
                </small>
            </div>
        </div>

        <form action="{{ route('books.show', $book->id) }}" method="GET" id="exemplarFilterForm"
              class="d-flex flex-wrap align-items-center gap-2 exemplar-filter-form">
            <div class="live-search-box">
                <span class="search-prefix">
                    <i class="bi bi-search" id="exSearchIcon"></i>
                    <span class="spinner-border spinner-border-sm text-primary d-none" id="exSearchSpinner" role="status"></span>
                </span>
                <input type="text" name="search" id="exemplarSearchInput"
                       class="search-field"
                       placeholder="Cari kode eksemplar..."
                       value="{{ $searchExemplar }}"
                       autocomplete="off">
                <button type="button" id="btnClearExSearch"
                        class="btn-clear-search {{ $searchExemplar ? '' : 'd-none' }}"
                        title="Hapus Pencarian">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <select name="status" id="exemplarStatusSelect" class="form-select form-select-sm live-status-select">
                <option value="">-- Semua Status --</option>
                <option value="available" {{ $statusExemplar === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="borrowed" {{ $statusExemplar === 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                <option value="maintenance" {{ $statusExemplar === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                <option value="lost" {{ $statusExemplar === 'lost' ? 'selected' : '' }}>Hilang</option>
            </select>
        </form>
    </div>

    <div id="exemplarTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th>Kode Eksemplar</th>
                        <th>Lokasi Rak</th>
                        <th>Kondisi Fisik</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exemplars as $index => $ex)
                        <tr>
                            <td class="text-muted fw-medium">{{ $exemplars->firstItem() + $index }}</td>
                            <td><span class="copy-code-badge">{{ $ex->copy_code }}</span></td>
                            <td>
                                @if ($ex->rak)
                                    <span class="rak-pill">
                                        <i class="bi bi-geo-alt-fill text-primary"></i>
                                        {{ $ex->rak->kode_rak }} - {{ $ex->rak->nama_rak }}
                                    </span>
                                @else
                                    <span class="text-muted small fst-italic">Belum ditempatkan</span>
                                @endif
                            </td>
                            <td class="small">
                                @if ($ex->book_condition === 'Rusak')
                                    <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25 rounded-pill px-2.5">Rusak</span>
                                @elseif ($ex->book_condition === 'Hilang')
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2.5">Hilang</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5">{{ $ex->book_condition ?: 'Baik' }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($ex->status === 'available')
                                    <span class="status-pill status-available"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                                @elseif ($ex->status === 'borrowed')
                                    <span class="status-pill status-borrowed"><i class="bi bi-clock-history"></i> Sedang Dipinjam</span>
                                @elseif ($ex->status === 'maintenance')
                                    <span class="status-pill status-maintenance"><i class="bi bi-tools"></i> Perawatan</span>
                                @else
                                    <span class="status-pill status-lost"><i class="bi bi-x-circle-fill"></i> Hilang</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-inbox text-secondary fs-4"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Unit Eksemplar</div>
                                <small class="d-block mb-3">
                                    {{ ($searchExemplar || $statusExemplar) ? 'Tidak ditemukan eksemplar sesuai filter pencarian.' : 'Unit fisik untuk buku ini belum tersedia di perpustakaan.' }}
                                </small>
                                @if ($searchExemplar || $statusExemplar)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-ex-live">
                                        Tampilkan Semua Unit
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($exemplars->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $exemplars->firstItem() }} - {{ $exemplars->lastItem() }} dari {{ $exemplars->total() }} unit
                </small>
                <div>{{ $exemplars->withQueryString()->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif
    </div>
</div>

{{-- Modal Formulir Peminjaman Khusus Anggota --}}
@if ($isAnggota && $book->stok_tersedia > 0)
<div class="modal fade" id="pinjamDetailModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-fullscreen-sm-down">
        <form action="{{ route('anggota.pinjam', $book->id) }}" method="POST"
              class="modal-content modal-content-formal border-0 shadow-lg" id="formPinjamDetail">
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

                @if ($availableUnitList->count() > 0)
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Pilih Kode Eksemplar Fisik <span class="text-danger">*</span></label>
                        <select name="exemplar_id" class="form-select" required>
                            @foreach ($availableUnitList as $unit)
                                <option value="{{ $unit->id }}">
                                    {{ $unit->copy_code }} {{ $unit->rak ? '— Lokasi Rak: ' . $unit->rak->kode_rak : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endif

                <div class="row g-2 g-sm-3 mb-2">
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-dark">Mulai Pinjam <span class="text-danger">*</span></label>
                        <input type="date" id="detailTglPinjam" name="tanggal_pinjam" class="form-control"
                               value="{{ date('Y-m-d') }}" min="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="col-6">
                        <label class="form-label small fw-semibold text-dark">Batas Kembali <span class="text-danger">*</span></label>
                        <input type="date" id="detailTglKembali" name="tanggal_jatuh_tempo" class="form-control"
                               value="{{ date('Y-m-d', strtotime('+7 days')) }}"
                               min="{{ date('Y-m-d', strtotime('+1 day')) }}"
                               max="{{ date('Y-m-d', strtotime('+14 days')) }}" required>
                    </div>
                </div>

                <div class="small text-primary fw-medium mb-3" id="detailDurasiInfo">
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
                <button type="submit" class="btn btn-primary btn-pinjam-glow btn-smooth px-4" id="btnSubmitPinjamDetail">
                    <i class="bi bi-check2-circle me-1"></i> Konfirmasi Peminjaman
                </button>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Live Search & Filter Status Unit Eksemplar (AJAX)
        const filterForm = document.getElementById('exemplarFilterForm');
        const searchInput = document.getElementById('exemplarSearchInput');
        const statusSelect = document.getElementById('exemplarStatusSelect');
        const btnClear = document.getElementById('btnClearExSearch');
        const tableWrapper = document.getElementById('exemplarTableWrapper');
        const totalInfo = document.getElementById('exemplarTotalInfo');
        const searchIcon = document.getElementById('exSearchIcon');
        const searchSpinner = document.getElementById('exSearchSpinner');

        let debounceTimer = null;
        let currentController = null;

        function setLoading(loading) {
            if (!tableWrapper) return;
            if (loading) {
                tableWrapper.classList.add('is-loading');
                if (searchIcon) searchIcon.classList.add('d-none');
                if (searchSpinner) searchSpinner.classList.remove('d-none');
            } else {
                tableWrapper.classList.remove('is-loading');
                if (searchIcon) searchIcon.classList.remove('d-none');
                if (searchSpinner) searchSpinner.classList.add('d-none');
            }
        }

        function fetchExemplars(url) {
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

                const newTableWrapper = doc.getElementById('exemplarTableWrapper');
                const newTotalInfo = doc.getElementById('exemplarTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                window.history.replaceState({}, '', url);
            })
            .catch(err => {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat daftar eksemplar:', err);
                }
            })
            .finally(() => {
                setLoading(false);
            });
        }

        function triggerExemplarFilter() {
            const keyword = searchInput ? searchInput.value.trim() : '';
            const status = statusSelect ? statusSelect.value : '';

            if (btnClear) {
                btnClear.classList.toggle('d-none', keyword === '');
            }

            const baseUrl = filterForm.getAttribute('action');
            const url = new URL(baseUrl, window.location.origin);
            if (keyword !== '') url.searchParams.set('search', keyword);
            if (status !== '') url.searchParams.set('status', status);

            fetchExemplars(url.toString());
        }

        if (searchInput && filterForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(triggerExemplarFilter, 350);
            });

            filterForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                triggerExemplarFilter();
            });
        }

        if (statusSelect) {
            statusSelect.addEventListener('change', function () {
                clearTimeout(debounceTimer);
                triggerExemplarFilter();
            });
        }

        if (btnClear) {
            btnClear.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.focus();
                triggerExemplarFilter();
            });
        }

        document.addEventListener('click', function (e) {
            const pageLink = e.target.closest('#exemplarTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchExemplars(pageLink.getAttribute('href'));
                return;
            }

            if (e.target.closest('.btn-reset-ex-live')) {
                searchInput.value = '';
                if (statusSelect) statusSelect.value = '';
                searchInput.focus();
                triggerExemplarFilter();
            }
        });

        // 2. Kalkulasi Durasi Peminjaman & Loading Submit Modal Anggota
        const tglPinjam = document.getElementById('detailTglPinjam');
        const tglKembali = document.getElementById('detailTglKembali');
        const durasiInfo = document.getElementById('detailDurasiInfo');
        const formPinjam = document.getElementById('formPinjamDetail');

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

        function refreshDuration() {
            if (!tglPinjam || !tglKembali || !durasiInfo || !tglPinjam.value || !tglKembali.value) return;
            const diffDays = Math.round((parseLocalDate(tglKembali.value) - parseLocalDate(tglPinjam.value)) / (1000 * 60 * 60 * 24));
            if (diffDays > 0) {
                durasiInfo.innerHTML = `<i class="bi bi-clock-history me-1"></i> Durasi peminjaman: <strong>${diffDays} hari kalender</strong>`;
            }
        }

        if (tglPinjam && tglKembali) {
            tglPinjam.addEventListener('change', function () {
                if (!this.value) return;
                const start = parseLocalDate(this.value);

                const minEnd = new Date(start);
                minEnd.setDate(minEnd.getDate() + 1);

                const maxEnd = new Date(start);
                maxEnd.setDate(maxEnd.getDate() + 14);

                const defEnd = new Date(start);
                defEnd.setDate(defEnd.getDate() + 7);

                tglKembali.min = formatLocalDate(minEnd);
                tglKembali.max = formatLocalDate(maxEnd);

                if (tglKembali.value < tglKembali.min || tglKembali.value > tglKembali.max) {
                    tglKembali.value = formatLocalDate(defEnd);
                }
                refreshDuration();
            });

            tglKembali.addEventListener('change', refreshDuration);
        }

        if (formPinjam) {
            formPinjam.addEventListener('submit', function () {
                const btn = document.getElementById('btnSubmitPinjamDetail');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
                }
            });
        }
    });
</script>
@endpush