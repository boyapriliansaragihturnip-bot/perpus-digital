@extends('layouts.app')

@section('title', 'Detail Buku - ' . $book->title)
@section('page-title', 'Detail Informasi Koleksi Buku')
@section('page-icon', 'bi-journal-text')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --smooth-transition: all 0.22s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .detail-card {
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.15rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .section-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.1rem 1.35rem;
    }

    .icon-box {
        width: 40px;
        height: 40px;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* =========================================
       SISTEM TOMBOL MODERN & TERSTRUKTUR
       ========================================= */
    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        height: 38px;
        padding: 0 1rem;
        border-radius: 0.7rem;
        font-size: 0.835rem;
        font-weight: 600;
        letter-spacing: 0.1px;
        transition: var(--smooth-transition);
        white-space: nowrap;
        text-decoration: none;
        cursor: pointer;
        border: 1px solid transparent;
    }

    .btn-ui i {
        font-size: 0.95rem;
        line-height: 1;
    }

    .btn-ui:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .btn-ui:active:not(:disabled) {
        transform: translateY(0);
    }

    .btn-ui-sm {
        height: 34px;
        padding: 0 0.85rem;
        border-radius: 0.6rem;
        font-size: 0.8rem;
    }

    /* Tombol Kembali / Netral Putih */
    .btn-ui-back {
        background-color: #ffffff;
        color: #334155;
        border-color: #cbd5e1;
        box-shadow: 0 1px 2px rgba(15, 23, 42, 0.04);
    }
    .btn-ui-back:hover {
        background-color: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
        box-shadow: 0 4px 10px -2px rgba(15, 23, 42, 0.07);
    }

    /* Grup Aksi Terpadu (Segmented Action Bar) */
    .action-dock {
        display: inline-flex;
        align-items: center;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.75rem;
        padding: 3px;
        gap: 3px;
        box-shadow: 0 1px 3px rgba(15, 23, 42, 0.05);
    }

    .action-dock .dock-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.42rem;
        height: 32px;
        padding: 0 0.85rem;
        border-radius: 0.55rem;
        font-size: 0.81rem;
        font-weight: 600;
        color: #334155;
        background: transparent;
        border: none;
        text-decoration: none;
        white-space: nowrap;
        transition: var(--smooth-transition);
        cursor: pointer;
    }

    .action-dock .dock-btn i {
        font-size: 0.9rem;
    }

    .action-dock .dock-btn:hover {
        background-color: #f1f5f9;
        color: #0f172a;
    }

    .action-dock .dock-btn-primary {
        background-color: #eff6ff;
        color: #1d4ed8;
    }
    .action-dock .dock-btn-primary:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    .action-dock .dock-btn-edit:hover {
        background-color: #fef3c7;
        color: #92400e;
    }

    .action-dock .dock-btn-delete {
        color: #dc2626;
    }
    .action-dock .dock-btn-delete:hover {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    .action-dock .dock-sep {
        width: 1px;
        height: 18px;
        background-color: #e2e8f0;
    }

    /* Tombol Utama Gradien */
    .btn-ui-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        border-color: #1d4ed8;
        box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.32);
    }
    .btn-ui-primary:hover:not(:disabled) {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
        box-shadow: 0 6px 16px -2px rgba(37, 99, 235, 0.42);
    }

    /* Tombol Sekunder Soft */
    .btn-ui-soft {
        background-color: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }
    .btn-ui-soft:hover {
        background-color: #2563eb;
        color: #ffffff;
        border-color: #2563eb;
    }

    /* Kotak Live Search Eksemplar */
    .ex-search-box {
        display: flex;
        align-items: center;
        width: 230px;
        height: 36px;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        padding: 0 0.65rem;
        gap: 0.45rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .ex-search-box:hover {
        border-color: #94a3b8;
    }
    .ex-search-box:focus-within {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }
    .ex-search-box .search-prefix {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .ex-search-box .search-field {
        flex: 1;
        min-width: 0;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        font-size: 0.83rem;
        color: #1e293b;
        padding: 0;
    }
    .ex-search-box .btn-clear-ex {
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
        padding: 0;
        flex-shrink: 0;
        cursor: pointer;
    }
    .ex-search-box .btn-clear-ex:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }

    .ex-status-select {
        width: 165px;
        height: 36px;
        border-color: #cbd5e1;
        border-radius: 0.65rem;
        font-size: 0.83rem;
        color: #1e293b;
    }
    .ex-status-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    #exemplarTableWrapper {
        transition: opacity 0.2s ease;
    }
    #exemplarTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    /* Sampul Buku Besar */
    .cover-showcase {
        width: 100%;
        max-width: 220px;
        aspect-ratio: 2 / 3;
        object-fit: cover;
        border-radius: 0.9rem;
        border: 1px solid #cbd5e1;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.18);
        display: block;
        margin: 0 auto;
    }

    .cover-showcase-placeholder {
        width: 100%;
        max-width: 220px;
        aspect-ratio: 2 / 3;
        border-radius: 0.9rem;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        border: 1.5px dashed #cbd5e1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
        margin: 0 auto;
        padding: 1rem;
        text-align: center;
    }

    /* Kotak Statistik & Metadata */
    .meta-tile {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.8rem;
        padding: 0.75rem 0.95rem;
        height: 100%;
        transition: var(--smooth-transition);
    }
    .meta-tile:hover {
        background-color: #f1f5f9;
        border-color: #cbd5e1;
    }

    .meta-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        font-weight: 600;
        margin-bottom: 0.2rem;
    }

    .meta-value {
        font-size: 0.9rem;
        font-weight: 700;
        color: #0f172a;
    }

    .isbn-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #1e3a8a;
        font-weight: 700;
    }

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

    .synopsis-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-left: 3.5px solid var(--lib-secondary);
        border-radius: 0.75rem;
        padding: 1rem 1.15rem;
        color: #334155;
        font-size: 0.9rem;
        line-height: 1.65;
    }

    /* Tabel & Badge Eksemplar */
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

    .status-pill {
        padding: 0.34rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
    }
    .status-available { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .status-borrowed { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .status-sold { background-color: #dbeafe; color: #1d4ed8; border: 1px solid #bfdbfe; }
    .status-maintenance { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .status-lost { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

    /* Sembunyikan teks "Showing X to Y of Z results" bawaan pagination Bootstrap 5 */
    .pagination-clean nav > div:first-child,
    .pagination-clean nav .small.text-muted {
        display: none !important;
    }

    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.89rem;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Item E-Book / Berkas Digital */
    .ebook-item {
        border: 1px solid #e2e8f0;
        border-radius: 0.8rem;
        padding: 0.85rem 1rem;
        background-color: #ffffff;
        transition: var(--smooth-transition);
    }
    .ebook-item:hover {
        border-color: #93c5fd;
        background-color: #f8fafc;
    }

    @media (max-width: 575.98px) {
        .top-action-bar,
        .btn-ui-back,
        .action-dock,
        .ex-filter-form,
        .ex-search-box,
        .ex-status-select {
            width: 100%;
        }
        .action-dock {
            justify-content: space-between;
        }
        .action-dock .dock-btn {
            flex: 1 1 auto;
            padding: 0 0.5rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $userRole = Auth::user()->role->name_role ?? '';
    $isStaff = in_array($userRole, ['admin', 'petugas']);
    $isMember = $userRole === 'anggota';

    // Normalisasi path gambar sampul
    $rawCover = $book->cover_image
        ?? $book->cover
        ?? $book->cover_path
        ?? null;

    $coverUrl = null;
    if (!empty($rawCover)) {
        $cleanPath = ltrim(str_replace('\\', '/', (string) $rawCover), '/');
        if (preg_match('#^https?://#i', $cleanPath)) {
            $coverUrl = $cleanPath;
        } elseif (str_starts_with($cleanPath, 'uploads/')) {
            $coverUrl = asset($cleanPath);
        } elseif (str_starts_with($cleanPath, 'storage/')) {
            $coverUrl = asset($cleanPath);
        } else {
            $coverUrl = asset('storage/' . preg_replace('#^public/#', '', $cleanPath));
        }
    }

    // Dukung baik variabel $exemplars (paginated dari controller) maupun relasi $book->exemplars
    $exemplarRecords = isset($exemplars) ? $exemplars : ($book->exemplars ?? collect());
    $isPaginated = $exemplarRecords instanceof \Illuminate\Pagination\AbstractPaginator;
    $totalExemplarsCount = $isPaginated ? $exemplarRecords->total() : $exemplarRecords->count();
    $digitalFiles = $book->berkasDigital ?? collect();

    $searchExVal = $searchExemplar ?? request('search', '');
    $statusExVal = $statusExemplar ?? request('status', '');

    // Default tanggal peminjaman untuk modal anggota
    $todayDate = date('Y-m-d');
    $minReturnDate = date('Y-m-d', strtotime('+1 day'));
    $defaultReturnDate = date('Y-m-d', strtotime('+7 days'));
    $maxReturnDate = date('Y-m-d', strtotime('+14 days'));
@endphp

{{-- Bar Navigasi & Aksi Atas yang Rapi --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 top-action-bar">
    <a href="{{ route('books.index') }}" class="btn-ui btn-ui-back">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Data Buku</span>
    </a>

    @if ($isStaff)
        <div class="action-dock" role="group" aria-label="Aksi Pengelolaan Buku">
            <a href="{{ route('books.exemplars', $book->id) }}" class="dock-btn dock-btn-primary">
                <i class="bi bi-upc-scan"></i>
                <span>Eksemplar</span>
            </a>
            <span class="dock-sep"></span>
            <a href="{{ route('books.edit', $book->id) }}" class="dock-btn dock-btn-edit">
                <i class="bi bi-pencil-square"></i>
                <span>Edit</span>
            </a>
            <span class="dock-sep"></span>
            <button type="button" class="dock-btn dock-btn-delete btn-delete"
                    data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                    data-action="{{ route('books.destroy', $book->id) }}"
                    data-message="Hapus buku '{{ $book->title }}'?">
                <i class="bi bi-trash"></i>
                <span>Hapus</span>
            </button>
        </div>
    @elseif ($isMember && $book->stok_tersedia > 0 && \Illuminate\Support\Facades\Route::has('borrowings.store'))
        <button type="button" class="btn-ui btn-ui-primary"
                data-bs-toggle="modal" data-bs-target="#pinjamDetailModal">
            <i class="bi bi-journal-arrow-up"></i>
            <span>Ajukan Peminjaman</span>
        </button>
    @endif
</div>

<div class="row g-4 mb-4">
    {{-- Kolom Kiri: Sampul & Ringkasan Ketersediaan --}}
    <div class="col-lg-4">
        <div class="detail-card h-100">
            <div class="section-card-header d-flex align-items-center gap-3">
                <span class="icon-box bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-book-half"></i>
                </span>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Sampul &amp; Status Stok</h6>
                    <small class="text-muted">Identitas visual &amp; ketersediaan fisik</small>
                </div>
            </div>

            <div class="p-4 text-center">
                <div class="mb-3">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="Sampul {{ $book->title }}" class="cover-showcase"
                             onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                        <div class="cover-showcase-placeholder d-none">
                            <i class="bi bi-book fs-1 mb-2"></i>
                            <span class="small fw-semibold">Sampul Tidak Tersedia</span>
                        </div>
                    @else
                        <div class="cover-showcase-placeholder">
                            <i class="bi bi-book fs-1 mb-2"></i>
                            <span class="small fw-semibold">Belum Ada Sampul</span>
                        </div>
                    @endif
                </div>

                {{-- Status Ketersediaan --}}
                <div class="mb-3">
                    @if ($book->stok_tersedia > 0)
                        <span class="status-pill status-available px-3 py-2">
                            <i class="bi bi-check-circle-fill"></i>
                            Tersedia {{ $book->stok_tersedia }} dari {{ $book->total_stok }} Eksemplar
                        </span>
                    @else
                        <span class="status-pill status-lost px-3 py-2">
                            <i class="bi bi-x-circle-fill"></i>
                            Stok Kosong (0 / {{ $book->total_stok }} Eksemplar)
                        </span>
                    @endif
                </div>

                <div class="row g-2 text-start mt-2">
                    <div class="col-6">
                        <div class="meta-tile text-center">
                            <div class="meta-label">Total Unit</div>
                            <div class="fs-5 fw-bold text-dark">{{ $book->total_stok }}</div>
                        </div>
                    </div>
                    <div class="col-6">
                        <div class="meta-tile text-center">
                            <div class="meta-label">Siap Pinjam</div>
                            <div class="fs-5 fw-bold {{ $book->stok_tersedia > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $book->stok_tersedia }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Informasi Bibliografi Lengkap --}}
    <div class="col-lg-8">
        <div class="detail-card h-100">
            <div class="section-card-header d-flex align-items-center gap-3">
                <span class="icon-box bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </span>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Informasi Bibliografi &amp; Spesifikasi</h6>
                    <small class="text-muted">Rincian data induk buku dalam katalog perpustakaan</small>
                </div>
            </div>

            <div class="p-4">
                {{-- Kategori --}}
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @forelse ($book->categories as $cat)
                        <span class="category-pill">
                            <i class="bi bi-tag-fill"></i> {{ $cat->nama_kategori }}
                        </span>
                    @empty
                        <span class="badge bg-light text-muted border">Tanpa Kategori</span>
                    @endforelse
                </div>

                {{-- Judul Buku --}}
                <h3 class="fw-bold text-dark mb-2">{{ $book->title }}</h3>

                {{-- Penulis & Penerbit --}}
                <p class="text-muted small mb-4">
                    <i class="bi bi-person-fill text-primary me-1"></i>
                    Penulis: <strong class="text-dark">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</strong>
                    <span class="mx-2">&bull;</span>
                    <i class="bi bi-building text-primary me-1"></i>
                    Penerbit: <strong class="text-dark">{{ $book->publisher->nama_penerbit ?? '-' }}</strong>
                </p>

                {{-- Grid Metadata --}}
                <div class="row g-3 mb-4">
                    <div class="col-sm-6 col-md-4">
                        <div class="meta-tile">
                            <div class="meta-label">Nomor ISBN</div>
                            <div class="meta-value isbn-mono">{{ $book->isbn ?: '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="meta-tile">
                            <div class="meta-label">Tahun Terbit</div>
                            <div class="meta-value">{{ $book->publication_year ?: '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="meta-tile">
                            <div class="meta-label">Bahasa</div>
                            <div class="meta-value">{{ $book->bahasa ?: 'Indonesia' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="meta-tile">
                            <div class="meta-label">Jumlah Halaman</div>
                            <div class="meta-value">{{ $book->jumlah_halaman ? number_format($book->jumlah_halaman, 0, ',', '.') . ' Halaman' : '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="meta-tile">
                            <div class="meta-label">Edisi / Cetakan</div>
                            <div class="meta-value">{{ $book->edisi ?: '-' }}</div>
                        </div>
                    </div>
                    <div class="col-sm-6 col-md-4">
                        <div class="meta-tile">
                            <div class="meta-label">Harga Buku (Acuan Denda)</div>
                            <div class="meta-value text-primary">
                                {{ $book->harga !== null ? 'Rp ' . number_format((float) $book->harga, 0, ',', '.') : '-' }}
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Sinopsis / Ringkasan --}}
                <div>
                    <div class="meta-label mb-2">Sinopsis / Ringkasan Buku</div>
                    @if (!empty(trim((string) $book->description)))
                        <div class="synopsis-box">
                            {!! nl2br(e($book->description)) !!}
                        </div>
                    @else
                        <div class="p-3 rounded-3 bg-light border text-muted small fst-italic">
                            Belum ada sinopsis atau ringkasan isi buku yang ditambahkan.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Bagian Berkas Digital / E-Book (Jika Ada) --}}
@if ($digitalFiles->count() > 0)
    <div class="detail-card mb-4">
        <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <span class="icon-box bg-info bg-opacity-10 text-info">
                    <i class="bi bi-file-earmark-pdf-fill"></i>
                </span>
                <div>
                    <h6 class="fw-bold text-dark mb-0">Berkas Digital / E-Book Terkait</h6>
                    <small class="text-muted">Tersedia {{ $digitalFiles->count() }} berkas digital untuk koleksi ini</small>
                </div>
            </div>
        </div>

        <div class="p-4">
            <div class="row g-3">
                @foreach ($digitalFiles as $file)
                    <div class="col-md-6">
                        <div class="ebook-item d-flex align-items-center justify-content-between gap-3">
                            <div class="d-flex align-items-center gap-3 min-w-0">
                                <span class="icon-box bg-danger bg-opacity-10 text-danger">
                                    <i class="bi bi-file-earmark-pdf-fill"></i>
                                </span>
                                <div class="min-w-0">
                                    <div class="fw-bold text-dark text-truncate">
                                        {{ $file->judul_berkas ?? $file->title ?? 'Berkas Digital #' . $loop->iteration }}
                                    </div>
                                    <small class="text-muted d-block">
                                        Format: {{ strtoupper($file->format_file ?? 'PDF') }}
                                        @if (!empty($file->ukuran_file))
                                            &bull; {{ $file->ukuran_file }}
                                        @endif
                                    </small>
                                </div>
                            </div>

                            @if (\Illuminate\Support\Facades\Route::has('berkas-digital.show'))
                                <a href="{{ route('berkas-digital.show', $file->id) }}" class="btn-ui btn-ui-sm btn-ui-soft">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                    <span>Buka</span>
                                </a>
                            @elseif (!empty($file->file_path))
                                <a href="{{ asset('storage/' . ltrim($file->file_path, '/')) }}" target="_blank" class="btn-ui btn-ui-sm btn-ui-soft">
                                    <i class="bi bi-box-arrow-up-right"></i>
                                    <span>Buka</span>
                                </a>
                            @endif
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endif

{{-- Daftar Unit Eksemplar Fisik & Lokasi Rak (Live Search & Filter AJAX) --}}
<div class="detail-card">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-upc-scan"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Unit Eksemplar &amp; Lokasi Rak</h6>
                <small class="text-muted" id="exemplarTotalInfo">
                    Total terdaftar: <strong>{{ $totalExemplarsCount }}</strong> unit eksemplar fisik
                </small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('books.show', $book->id) }}" method="GET" id="exemplarFilterForm"
                  class="d-flex flex-wrap align-items-center gap-2 ex-filter-form">
                <div class="ex-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="exSearchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="exSearchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="exemplarSearchInput"
                           class="search-field"
                           placeholder="Cari kode / lokasi rak..."
                           value="{{ $searchExVal }}"
                           autocomplete="off">
                    <button type="button" id="btnClearExSearch"
                            class="btn-clear-ex {{ $searchExVal ? '' : 'd-none' }}"
                            title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <select name="status" id="exemplarStatusSelect" class="form-select form-select-sm ex-status-select">
                    <option value="">Semua Status</option>
                    <option value="available" {{ $statusExVal === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="borrowed" {{ $statusExVal === 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                    <option value="sold" {{ $statusExVal === 'sold' ? 'selected' : '' }}>Terjual</option>
                    <option value="maintenance" {{ $statusExVal === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                    <option value="lost" {{ $statusExVal === 'lost' ? 'selected' : '' }}>Hilang</option>
                </select>
            </form>

            @if ($isStaff)
                <a href="{{ route('books.exemplars', $book->id) }}" class="btn-ui btn-ui-sm btn-ui-primary">
                    <i class="bi bi-sliders"></i>
                    <span>Kelola Unit</span>
                </a>
            @endif
        </div>
    </div>

    <div id="exemplarTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 55px;">No</th>
                        <th>Kode Eksemplar</th>
                        <th>Lokasi Rak</th>
                        <th>Kondisi Fisik</th>
                        <th>Status Ketersediaan</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($exemplarRecords as $index => $ex)
                        <tr>
                            <td class="text-muted fw-medium">
                                {{ $isPaginated ? ($exemplarRecords->firstItem() + $index) : ($index + 1) }}
                            </td>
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
                                    <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25">Rusak</span>
                                @elseif ($ex->book_condition === 'Hilang')
                                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Hilang</span>
                                @else
                                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">{{ $ex->book_condition ?: 'Baik' }}</span>
                                @endif
                            </td>
                            <td>
                                @if ($ex->status === 'available')
                                    <span class="status-pill status-available"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                                @elseif ($ex->status === 'borrowed')
                                    <span class="status-pill status-borrowed"><i class="bi bi-clock-history"></i> Sedang Dipinjam</span>
                                @elseif ($ex->status === 'sold')
                                    <span class="status-pill status-sold"><i class="bi bi-bag-check-fill"></i> Terjual</span>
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
                                    <i class="bi bi-upc-scan text-secondary fs-4"></i>
                                </div>
                                <div class="fw-semibold text-dark">
                                    {{ ($searchExVal || $statusExVal) ? 'Unit Eksemplar Tidak Ditemukan' : 'Belum Ada Unit Eksemplar Fisik' }}
                                </div>
                                <small class="d-block mb-3">
                                    {{ ($searchExVal || $statusExVal)
                                        ? 'Tidak ada unit eksemplar yang sesuai dengan filter pencarian Anda.'
                                        : 'Buku ini belum memiliki unit eksemplar fisik yang terdaftar di rak.' }}
                                </small>
                                @if ($searchExVal || $statusExVal)
                                    <button type="button" class="btn-ui btn-ui-sm btn-ui-soft btn-reset-ex-live">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        <span>Tampilkan Semua Unit</span>
                                    </button>
                                @elseif ($isStaff)
                                    <a href="{{ route('books.exemplars', $book->id) }}" class="btn-ui btn-ui-sm btn-ui-primary">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah Unit Eksemplar</span>
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($isPaginated && $exemplarRecords->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $exemplarRecords->firstItem() }} - {{ $exemplarRecords->lastItem() }} dari {{ $exemplarRecords->total() }} unit
                </small>
                <div class="pagination-clean">
                    {{ $exemplarRecords->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Modal Pengajuan Peminjaman Buku (Khusus Anggota) --}}
@if ($isMember && $book->stok_tersedia > 0 && \Illuminate\Support\Facades\Route::has('borrowings.store'))
    <div class="modal fade" id="pinjamDetailModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('borrowings.store') }}" method="POST" id="formPinjamDetail"
                  class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                @csrf
                <input type="hidden" name="book_id" value="{{ $book->id }}">

                <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                    <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-journal-arrow-up me-2"></i>Ajukan Peminjaman Buku</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>

                <div class="modal-body p-4">
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <div class="small text-muted">Koleksi yang dipinjam:</div>
                        <div class="fw-bold text-dark">{{ $book->title }}</div>
                        <small class="text-success fw-semibold">Tersedia {{ $book->stok_tersedia }} eksemplar siap pinjam</small>
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="detailTglPinjam" class="form-label small fw-semibold text-dark">Tanggal Pinjam <span class="text-danger">*</span></label>
                            <input type="date" name="borrow_date" id="detailTglPinjam" class="form-control"
                                   value="{{ $todayDate }}" min="{{ $todayDate }}" required>
                        </div>
                        <div class="col-sm-6">
                            <label for="detailTglKembali" class="form-label small fw-semibold text-dark">Rencana Kembali <span class="text-danger">*</span></label>
                            <input type="date" name="due_date" id="detailTglKembali" class="form-control"
                                   value="{{ $defaultReturnDate }}" min="{{ $minReturnDate }}" max="{{ $maxReturnDate }}" required>
                        </div>
                    </div>

                    <div class="p-2 px-3 rounded-3 bg-primary bg-opacity-10 text-primary small" id="detailDurasiInfo">
                        <i class="bi bi-clock-history me-1"></i> Durasi peminjaman: <strong>7 hari kalender</strong>
                    </div>
                </div>

                <div class="modal-footer bg-light border-top-0 px-4 py-3 gap-2">
                    <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-ui btn-ui-primary" id="btnSubmitPinjamDetail">
                        <i class="bi bi-check2-circle"></i>
                        <span>Konfirmasi Pinjam</span>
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