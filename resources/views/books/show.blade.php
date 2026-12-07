@extends('layouts.app')

@section('title', 'Detail Buku - ' . $book->title)
@section('page-title', 'Detail Informasi Koleksi Buku')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --ease-out-expo: cubic-bezier(0.16, 1, 0.3, 1);
        --smooth-transition: all 0.35s cubic-bezier(0.16, 1, 0.3, 1);
    }

    /* Mode Split-Pane Desktop: Tombol Kembali & Cover Diam, Hanya Detail Kanan yang Scroll */
    @media (min-width: 992px) {
        body {
            overflow: hidden;
            height: 100vh;
        }
        .main-wrapper {
            height: 100vh;
            min-height: 0 !important;
            overflow: hidden;
            padding-bottom: 46px !important;
        }
        .content-area {
            display: flex;
            flex-direction: column;
            flex: 1;
            min-height: 0;
            overflow: hidden;
            padding-top: 1.15rem !important;
            padding-bottom: 0.75rem !important;
        }
        .book-detail-viewport {
            flex: 1;
            min-height: 0;
            display: flex;
            flex-direction: column;
        }
        .book-detail-row {
            flex: 1;
            min-height: 0;
        }
        .left-fixed-pane {
            height: 100%;
            overflow-y: auto;
            scrollbar-width: none;
        }
        .left-fixed-pane::-webkit-scrollbar {
            display: none;
        }
        .right-scroll-pane {
            height: 100%;
            overflow-y: auto;
            scroll-behavior: smooth;
            padding-right: 0.5rem;
            padding-bottom: 1.5rem;
            overscroll-behavior: contain;
        }
        .right-scroll-pane::-webkit-scrollbar {
            width: 6px;
        }
        .right-scroll-pane::-webkit-scrollbar-track {
            background: transparent;
        }
        .right-scroll-pane::-webkit-scrollbar-thumb {
            background: #cbd5e1;
            border-radius: 10px;
        }
        .right-scroll-pane::-webkit-scrollbar-thumb:hover {
            background: #94a3b8;
        }
    }

    /* Tombol Kembali & Aksi Atas */
    .btn-back-formal {
        border-radius: 0.7rem;
        border: 1px solid var(--lib-border);
        background-color: var(--lib-surface);
        color: #334155;
        font-weight: 600;
        transition: var(--smooth-transition);
    }
    .btn-back-formal:hover {
        background-color: #f8fafc;
        color: var(--lib-primary);
        border-color: #cbd5e1;
        transform: translateX(-4px);
        box-shadow: 0 6px 16px -4px rgba(15, 23, 42, 0.08);
    }

    /* Kartu Formal Premium */
    .detail-card {
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 1.15rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05);
        overflow: hidden;
        transition: transform 0.35s var(--ease-out-expo), box-shadow 0.35s var(--ease-out-expo);
    }
    .detail-card:hover {
        box-shadow: 0 12px 28px -8px rgba(15, 23, 42, 0.08);
    }

    /* Area Sampul Buku dengan Efek 3D Book Spine */
    .cover-showcase {
        background: radial-gradient(circle at 50% 0%, #dbeafe 0%, #f1f5f9 65%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.5rem 1.25rem;
        text-align: center;
        position: relative;
        overflow: hidden;
    }
    .cover-showcase::before {
        content: '';
        position: absolute;
        width: 220px;
        height: 220px;
        background: radial-gradient(circle, rgba(37, 99, 235, 0.12) 0%, transparent 70%);
        top: -40px;
        right: -40px;
        border-radius: 50%;
        pointer-events: none;
    }
    .book-3d-frame {
        display: inline-block;
        position: relative;
        border-radius: 0.65rem;
        transition: transform 0.45s var(--ease-out-expo), box-shadow 0.45s var(--ease-out-expo);
        box-shadow:
            -6px 8px 18px rgba(15, 23, 42, 0.18),
            0 2px 6px rgba(15, 23, 42, 0.08);
    }
    .book-3d-frame:hover {
        transform: translateY(-5px) scale(1.02);
        box-shadow:
            -10px 16px 28px rgba(15, 23, 42, 0.22),
            0 4px 12px rgba(37, 99, 235, 0.12);
    }
    .book-3d-frame::after {
        content: '';
        position: absolute;
        top: 0;
        bottom: 0;
        left: 0;
        width: 10px;
        background: linear-gradient(90deg, rgba(255,255,255,0.35) 0%, rgba(0,0,0,0.12) 55%, rgba(255,255,255,0.15) 100%);
        border-radius: 0.65rem 0 0 0.65rem;
        pointer-events: none;
    }
    .cover-showcase img {
        max-height: 255px;
        object-fit: cover;
        border-radius: 0.65rem;
        display: block;
    }
    .cover-placeholder-box {
        width: 160px;
        height: 225px;
        margin: 0 auto;
        border-radius: 0.85rem;
        background-color: #ffffff;
        border: 1.5px dashed #cbd5e1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
    }

    /* Section Header */
    .section-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.05rem 1.35rem;
    }
    .icon-box {
        width: 38px;
        height: 38px;
        border-radius: 0.7rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Pill Kategori & Quick Anchor */
    .category-pill {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.28rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .quick-jump-pill {
        background-color: #ffffff;
        color: #475569;
        border: 1px solid #e2e8f0;
        padding: 0.34rem 0.8rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: var(--smooth-transition);
    }
    .quick-jump-pill:hover {
        background-color: #eff6ff;
        color: var(--lib-primary);
        border-color: #bfdbfe;
    }

    /* Metadata Info Box */
    .meta-info-box {
        background-color: var(--lib-bg-subtle);
        border: 1px solid #edf2f7;
        border-radius: 0.85rem;
        padding: 0.85rem 1rem;
        height: 100%;
        transition: var(--smooth-transition);
    }
    .meta-info-box:hover {
        background-color: #ffffff;
        border-color: #cbd5e1;
        transform: translateY(-2px);
        box-shadow: 0 6px 16px -6px rgba(15, 23, 42, 0.08);
    }
    .meta-info-label {
        font-size: 0.69rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.28rem;
    }
    .meta-info-value {
        font-size: 0.92rem;
        font-weight: 700;
        color: #0f172a;
    }

    .isbn-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #1e3a8a;
        letter-spacing: 0.3px;
    }

    /* Sinopsis Smooth Expand */
    .synopsis-content {
        line-height: 1.8;
        font-size: 0.93rem;
        color: #334155;
    }
    .synopsis-collapsed {
        display: -webkit-box;
        -webkit-line-clamp: 4;
        -webkit-box-orient: vertical;
        overflow: hidden;
    }

    /* Tabel Formal */
    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        padding: 0.85rem 1.3rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.9rem 1.3rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.89rem;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badge Kode Eksemplar & Rak */
    .copy-code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.28rem 0.65rem;
        border-radius: 0.5rem;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-block;
    }

    .rak-pill {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.26rem 0.65rem;
        border-radius: 0.5rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Soft Status Pills */
    .status-pill {
        padding: 0.34rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .status-available {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-borrowed {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .status-maintenance {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .status-lost {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .btn-smooth {
        border-radius: 0.65rem;
        transition: var(--smooth-transition);
        font-weight: 600;
    }
    .btn-smooth:hover {
        transform: translateY(-2px);
    }

    /* Anchor Offset di dalam Panel Kanan */
    .scroll-section-target {
        scroll-margin-top: 0.5rem;
    }
</style>
@endpush

@section('content')
@php
    $isAnggota = Auth::check() && Auth::user()->role && Auth::user()->role->name_role === 'anggota';
    $totalKoleksi = $book->exemplars->where('status', '!=', 'lost')->count();
    $siapDipinjam = $book->exemplars->where('status', 'available')->count();
    $deskripsiText = $book->description ?: 'Tidak ada deskripsi atau sinopsis yang ditambahkan untuk buku ini.';
    $isLongSynopsis = mb_strlen($deskripsiText) > 260;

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

<div class="book-detail-viewport">
    {{-- Bar Navigasi Atas (Diam / Tidak Ikut Scroll) --}}
    <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 flex-shrink-0">
        <div class="d-flex flex-wrap align-items-center gap-2">
            @if ($isAnggota)
                <a href="{{ route('anggota.katalog') }}" class="btn btn-back-formal btn-sm px-3 py-2 shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog
                </a>
            @else
                <a href="{{ route('books.index') }}" class="btn btn-back-formal btn-sm px-3 py-2 shadow-sm">
                    <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Buku
                </a>
            @endif
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="#section-info" class="quick-jump-pill d-none d-md-inline-flex">
                <i class="bi bi-journal-text text-primary"></i> Info Buku
            </a>
            <a href="#section-ebook" class="quick-jump-pill d-none d-sm-inline-flex">
                <i class="bi bi-file-earmark-pdf text-danger"></i> E-Book ({{ $book->berkasDigital->count() }})
            </a>
            <a href="#section-eksemplar" class="quick-jump-pill d-none d-sm-inline-flex">
                <i class="bi bi-upc-scan text-primary"></i> Stok &amp; Rak ({{ $book->exemplars->count() }})
            </a>

            @if (!$isAnggota)
                <a href="{{ route('books.edit', $book->id) }}" class="btn btn-outline-warning text-dark btn-sm btn-smooth px-3 py-2 bg-white shadow-sm">
                    <i class="bi bi-pencil-square me-1"></i> Edit Buku
                </a>
            @endif
        </div>
    </div>

    {{-- Kontainer Dua Kolom --}}
    <div class="row g-4 book-detail-row">
        {{-- Kolom Kiri: Sampul & Ringkasan Stok Fisik (Diam / Tidak Ikut Scroll) --}}
        <div class="col-lg-4 left-fixed-pane">
            <div class="detail-card">
                <div class="cover-showcase">
                    @if ($coverUrl)
                        <div class="book-3d-frame" id="bookCoverFrame">
                            <img src="{{ $coverUrl }}" alt="{{ $book->title }}" class="img-fluid"
                                 onerror="document.getElementById('bookCoverFrame').style.display='none'; document.getElementById('bookCoverFallback').classList.remove('d-none');">
                        </div>
                        <div class="cover-placeholder-box shadow-sm d-none" id="bookCoverFallback">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px;">
                                <i class="bi bi-book fs-2"></i>
                            </div>
                            <span class="small fw-semibold">Sampul Belum Tersedia</span>
                        </div>
                    @else
                        <div class="cover-placeholder-box shadow-sm">
                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex align-items-center justify-content-center mb-2" style="width: 52px; height: 52px;">
                                <i class="bi bi-book fs-2"></i>
                            </div>
                            <span class="small fw-semibold">Sampul Belum Tersedia</span>
                        </div>
                    @endif
                </div>

                <div class="card-body p-3 p-xl-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <span class="small text-uppercase fw-bold text-muted" style="font-size: 0.7rem; letter-spacing: 0.5px;">
                            Ketersediaan Fisik
                        </span>
                        @if ($siapDipinjam > 0)
                            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                <i class="bi bi-check-circle-fill me-1"></i>Tersedia
                            </span>
                        @else
                            <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2 py-1" style="font-size: 0.7rem;">
                                <i class="bi bi-x-circle-fill me-1"></i>Stok Kosong
                            </span>
                        @endif
                    </div>

                    <div class="row g-2 text-center">
                        <div class="col-6">
                            <div class="p-2 p-xl-3 bg-light rounded-3 border">
                                <div class="small text-muted mb-1" style="font-size: 0.78rem;">Total Koleksi</div>
                                <div class="fs-5 fw-bold text-dark">{{ $totalKoleksi }} <span class="fs-6 fw-normal text-muted">Eks</span></div>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="p-2 p-xl-3 bg-light rounded-3 border">
                                <div class="small text-muted mb-1" style="font-size: 0.78rem;">Siap Dipinjam</div>
                                <div class="fs-5 fw-bold {{ $siapDipinjam > 0 ? 'text-success' : 'text-danger' }}">
                                    {{ $siapDipinjam }} <span class="fs-6 fw-normal text-muted">Eks</span>
                                </div>
                            </div>
                        </div>
                    </div>

                    @if ($isAnggota)
                        <div class="mt-3 p-2 p-xl-3 rounded-3 small d-flex align-items-start gap-2" style="background-color: #eff6ff; border: 1px solid #dbeafe; color: #1e3a8a; font-size: 0.8rem;">
                            <i class="bi bi-info-circle-fill text-primary mt-1 flex-shrink-0"></i>
                            <div>
                                Tunjukkan kode eksemplar yang berstatus <strong>Tersedia</strong> kepada petugas sirkulasi atau pinjam langsung dari halaman Katalog.
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Detail Buku (Hanya Bagian Ini yang Bergerak / Scroll) --}}
        <div class="col-lg-8 right-scroll-pane" id="detailRightScroll">
            {{-- Kartu Informasi & Metadata Buku --}}
            <div id="section-info" class="detail-card mb-4 scroll-section-target">
                <div class="card-body p-4">
                    @if ($book->categories->isNotEmpty())
                        <div class="d-flex flex-wrap gap-1 mb-3">
                            @foreach ($book->categories as $cat)
                                <span class="category-pill">
                                    <i class="bi bi-tag-fill"></i> {{ $cat->nama_kategori }}
                                </span>
                            @endforeach
                        </div>
                    @endif

                    <h3 class="fw-bold text-dark mb-1" style="letter-spacing: -0.35px; line-height: 1.3;">{{ $book->title }}</h3>
                    <p class="text-muted mb-4">
                        Oleh <strong class="text-primary">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</strong>
                    </p>

                    <div class="row g-3 mb-4">
                        <div class="col-6 col-md-4">
                            <div class="meta-info-box">
                                <div class="meta-info-label"><i class="bi bi-building me-1 text-primary"></i> Penerbit</div>
                                <div class="meta-info-value">{{ $book->publisher->nama_penerbit ?? '-' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="meta-info-box">
                                <div class="meta-info-label"><i class="bi bi-upc me-1 text-primary"></i> Nomor ISBN</div>
                                <div class="meta-info-value isbn-mono">{{ $book->isbn ?: '-' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-4">
                            <div class="meta-info-box">
                                <div class="meta-info-label"><i class="bi bi-calendar-event me-1 text-primary"></i> Tahun Terbit</div>
                                <div class="meta-info-value">{{ $book->publication_year ?: '-' }}</div>
                            </div>
                        </div>
                        <div class="col-6 col-md-6">
                            <div class="meta-info-box">
                                <div class="meta-info-label"><i class="bi bi-file-earmark-text me-1 text-primary"></i> Ketebalan Buku</div>
                                <div class="meta-info-value">{{ $book->jumlah_halaman }} Halaman</div>
                            </div>
                        </div>
                        <div class="col-12 col-md-6">
                            <div class="meta-info-box">
                                <div class="meta-info-label"><i class="bi bi-translate me-1 text-primary"></i> Bahasa &amp; Edisi</div>
                                <div class="meta-info-value">{{ $book->bahasa }} {{ $book->edisi ? '(' . $book->edisi . ')' : '' }}</div>
                            </div>
                        </div>
                    </div>

                    <div class="pt-3 border-top">
                        <h6 class="fw-bold text-dark mb-2">
                            <i class="bi bi-text-left me-1 text-primary"></i> Deskripsi &amp; Sinopsis
                        </h6>
                        <p id="bookSynopsisText" class="synopsis-content mb-0 {{ $isLongSynopsis ? 'synopsis-collapsed' : '' }}">
                            {{ $deskripsiText }}
                        </p>
                        @if ($isLongSynopsis)
                            <button type="button" id="toggleSynopsisBtn" class="btn btn-link btn-sm text-primary fw-semibold px-0 mt-1 text-decoration-none">
                                Baca Selengkapnya <i class="bi bi-chevron-down ms-1"></i>
                            </button>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Berkas Digital --}}
            <div id="section-ebook" class="detail-card mb-4 scroll-section-target">
                <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="icon-box bg-danger bg-opacity-10 text-danger">
                            <i class="bi bi-file-earmark-pdf-fill"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Berkas Digital (E-Book)</h6>
                            <small class="text-muted">Akses baca atau unduh salinan digital resmi koleksi ini</small>
                        </div>
                    </div>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        {{ $book->berkasDigital->count() }} Berkas
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-formal align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Format Berkas</th>
                                <th>Ukuran File</th>
                                <th class="text-end">Tindakan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($book->berkasDigital as $berkas)
                                @php
                                    $sizeBytes = (int) ($berkas->file_size ?? $berkas->ukuran_file ?? 0);
                                    $format = $berkas->file_format ?? $berkas->format_file ?? 'PDF';

                                    $rawPath = $berkas->lokasi_berkas
                                        ?? $berkas->file_path
                                        ?? $berkas->path_file
                                        ?? $berkas->nama_file
                                        ?? $berkas->file
                                        ?? $berkas->berkas
                                        ?? null;

                                    $cleanPath = $rawPath ? preg_replace('#^(public/|storage/)#', '', ltrim($rawPath, '/\\')) : null;
                                    $resolvedPhysical = \App\Http\Controllers\BerkasDigitalController::resolvePhysicalPath($berkas);

                                    $downloadUrl = $resolvedPhysical
                                        ? route('berkas-digital.download', $berkas->id)
                                        : ($cleanPath ? asset('storage/' . $cleanPath) : '#');
                                @endphp
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <i class="bi bi-file-earmark-pdf-fill text-danger fs-5"></i>
                                            <span class="fw-bold text-dark">{{ strtoupper($format ?: 'PDF') }}</span>
                                        </div>
                                    </td>
                                    <td class="small text-secondary fw-medium">
                                        @if ($sizeBytes >= 1048576)
                                            {{ number_format($sizeBytes / 1048576, 2) }} MB
                                        @elseif ($sizeBytes > 0)
                                            {{ number_format($sizeBytes / 1024, 1) }} KB
                                        @else
                                            -
                                        @endif
                                    </td>
                                    <td class="text-end">
                                        @if ($downloadUrl !== '#')
                                            <a href="{{ $downloadUrl }}" target="_blank" class="btn btn-sm btn-primary btn-smooth px-3 shadow-sm">
                                                <i class="bi bi-download me-1"></i> Unduh E-Book
                                            </a>
                                        @else
                                            <button type="button" class="btn btn-sm btn-outline-secondary btn-smooth px-3" disabled>
                                                <i class="bi bi-file-earmark-x me-1"></i> Tidak Tersedia
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-center py-4 text-muted small">
                                        Tidak ada berkas digital yang tersedia untuk buku ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>

            {{-- Daftar Eksemplar Fisik & Lokasi Rak --}}
            <div id="section-eksemplar" class="detail-card scroll-section-target">
                <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <div class="d-flex align-items-center gap-2">
                        <span class="icon-box bg-primary bg-opacity-10 text-primary">
                            <i class="bi bi-upc-scan"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold text-dark mb-0">Daftar Eksemplar Fisik &amp; Lokasi Rak</h6>
                            <small class="text-muted">Informasi nomor induk salinan buku dan posisi rak penyimpanan</small>
                        </div>
                    </div>
                    <span class="badge bg-light text-dark border px-3 py-2 rounded-pill">
                        {{ $book->exemplars->count() }} Unit
                    </span>
                </div>

                <div class="table-responsive">
                    <table class="table table-formal align-middle mb-0">
                        <thead>
                            <tr>
                                <th>Kode Eksemplar</th>
                                <th>Lokasi Rak Penyimpanan</th>
                                <th>Kondisi Fisik</th>
                                <th>Status Ketersediaan</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse ($book->exemplars as $ex)
                                <tr>
                                    <td>
                                        <span class="copy-code-badge">{{ $ex->copy_code }}</span>
                                    </td>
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
                                    <td class="small text-secondary">{{ $ex->book_condition ?: '-' }}</td>
                                    <td>
                                        @if ($ex->status === 'available')
                                            <span class="status-pill status-available">
                                                <i class="bi bi-check-circle-fill"></i> Tersedia
                                            </span>
                                        @elseif ($ex->status === 'borrowed')
                                            <span class="status-pill status-borrowed">
                                                <i class="bi bi-clock-history"></i> Sedang Dipinjam
                                            </span>
                                        @elseif ($ex->status === 'maintenance')
                                            <span class="status-pill status-maintenance">
                                                <i class="bi bi-tools"></i> Rusak / Perawatan
                                            </span>
                                        @else
                                            <span class="status-pill status-lost">
                                                <i class="bi bi-x-circle-fill"></i> Hilang
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="4" class="text-center py-4 text-muted small">
                                        Belum ada unit eksemplar fisik yang tercatat untuk buku ini.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // Toggle Baca Selengkapnya untuk Sinopsis Panjang
        const toggleBtn = document.getElementById('toggleSynopsisBtn');
        const synopsisText = document.getElementById('bookSynopsisText');
        if (toggleBtn && synopsisText) {
            toggleBtn.addEventListener('click', function () {
                const isCollapsed = synopsisText.classList.toggle('synopsis-collapsed');
                toggleBtn.innerHTML = isCollapsed
                    ? 'Baca Selengkapnya <i class="bi bi-chevron-down ms-1"></i>'
                    : 'Tampilkan Lebih Sedikit <i class="bi bi-chevron-up ms-1"></i>';
            });
        }

        // Smooth scroll internal untuk tombol lompat cepat di dalam panel kanan
        const rightPane = document.getElementById('detailRightScroll');
        document.querySelectorAll('.quick-jump-pill').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                const targetEl = document.querySelector(targetId);
                if (targetEl) {
                    e.preventDefault();
                    if (rightPane && window.innerWidth >= 992) {
                        rightPane.scrollTo({
                            top: targetEl.offsetTop - rightPane.offsetTop,
                            behavior: 'smooth'
                        });
                    } else {
                        targetEl.scrollIntoView({ behavior: 'smooth' });
                    }
                }
            });
        });
    });
</script>
@endpush