@extends('layouts.app')

@section('title', 'Katalog Buku')
@section('page-title', 'Katalog & Manajemen Buku')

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

    /* Kartu Utama Formal */
    .formal-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .formal-card-header {
        background-color: #f8fafc;
        border-bottom: 1px solid var(--lib-border);
        padding: 1.15rem 1.35rem;
    }

    .icon-box {
        width: 40px;
        height: 40px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Toolbar Kanan Header (Desktop Sejajar 1 Baris, HP Stack Rapi) */
    .header-actions-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .book-search-form {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .book-search-input-group {
        width: 215px;
    }

    .book-category-select {
        width: 175px;
        border-radius: 0.6rem;
    }

    .search-group .form-control,
    .search-group .form-select {
        border-color: #cbd5e1;
        transition: var(--smooth-transition);
    }
    .search-group .form-control:focus,
    .search-group .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        z-index: 2;
    }

    .header-divider {
        width: 1px;
        height: 24px;
        background-color: #cbd5e1;
        margin: 0 0.15rem;
    }

    .btn-add-book {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    @media (max-width: 1199.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .book-search-form {
            flex: 1 1 320px;
            flex-wrap: wrap;
        }
        .book-search-input-group {
            width: auto;
            flex: 1 1 180px;
        }
        .book-category-select {
            width: auto;
            flex: 1 1 160px;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .book-search-form,
        .book-search-input-group,
        .book-category-select,
        .btn-add-book {
            width: 100%;
            flex: 1 1 100%;
        }
    }

    /* Tabel Formal */
    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        font-weight: 700;
        padding: 0.9rem 1.15rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.95rem 1.15rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.9rem;
    }
    .table-formal tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    /* Thumbnail Sampul Buku */
    .book-thumb {
        width: 48px;
        height: 66px;
        object-fit: cover;
        border-radius: 0.45rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
        transition: transform 0.25s ease;
    }
    .table-formal tbody tr:hover .book-thumb {
        transform: scale(1.04);
    }
    .book-thumb-placeholder {
        width: 48px;
        height: 66px;
        border-radius: 0.45rem;
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
        color: #64748b;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    /* Badge & Pill */
    .isbn-mono {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #f1f5f9;
        color: #334155;
        padding: 0.12rem 0.45rem;
        border-radius: 0.35rem;
        font-size: 0.75rem;
        font-weight: 600;
    }

    .category-pill {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.24rem 0.6rem;
        border-radius: 2rem;
        font-size: 0.73rem;
        font-weight: 600;
        display: inline-block;
        margin: 0.1rem 0.15rem 0.1rem 0;
    }

    .status-pill {
        padding: 0.32rem 0.72rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        white-space: nowrap;
    }
    .stock-available {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .stock-empty {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .ebook-pill {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    /* Tombol Smooth */
    .btn-smooth {
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
        font-weight: 500;
    }
    .btn-smooth:hover {
        transform: translateY(-1px);
    }

    /* Animasi Masuk */
    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(12px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    .animate-section {
        animation: fadeSlideUp 0.4s ease forwards;
    }

    /* Penyesuaian khusus layar HP (< 768px) */
    @media (max-width: 767.98px) {
        .formal-card-header {
            padding: 1rem;
        }
        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.65rem;
        }
        .book-thumb,
        .book-thumb-placeholder {
            width: 42px;
            height: 58px;
        }
    }
</style>
@endpush

@section('content')
@php
    $isStaff = in_array(Auth::user()->role->name_role ?? '', ['admin', 'petugas']);
@endphp

<div class="formal-card animate-section">
    {{-- Header Kartu & Filter --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Koleksi Katalog Buku</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $books->total() }}</strong> judul koleksi buku</small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('books.index') }}" method="GET" class="book-search-form search-group">
                <div class="input-group input-group-sm book-search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari judul atau ISBN..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0;">
                </div>

                <select name="category_id" class="form-select form-select-sm book-category-select">
                    <option value="">-- Semua Kategori --</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ $categoryId == $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>

                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">Filter</button>
                    @if ($search || $categoryId)
                        <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>

            @if ($isStaff)
                <span class="header-divider"></span>

                <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm btn-smooth btn-add-book fw-semibold shadow-sm text-center">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Buku
                </a>
            @endif
        </div>
    </div>

    {{-- Tabel Data Katalog Buku --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 60px;">Cover</th>
                    <th>Judul Buku</th>
                    <th class="d-none d-md-table-cell">Penulis &amp; Penerbit</th>
                    <th class="d-none d-lg-table-cell">Kategori</th>
                    <th class="d-none d-md-table-cell">Stok Fisik</th>
                    <th class="d-none d-xl-table-cell">E-Book</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($books as $book)
                    @php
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
                    @endphp
                    <tr>
                        <td>
                            @if ($coverUrl)
                                <img src="{{ $coverUrl }}" alt="Cover {{ $book->title }}" class="book-thumb"
                                     onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                                <div class="book-thumb-placeholder d-none">
                                    <i class="bi bi-book fs-5"></i>
                                </div>
                            @else
                                <div class="book-thumb-placeholder">
                                    <i class="bi bi-book fs-5"></i>
                                </div>
                            @endif
                        </td>
                        <td>
                            <a href="{{ route('books.show', $book->id) }}" class="fw-bold text-dark text-decoration-none d-block mb-1">
                                {{ $book->title }}
                            </a>
                            {{-- Detail ISBN & Tahun hanya tampil di layar tablet/desktop agar di HP tetap ringkas --}}
                            <div class="small text-muted d-none d-sm-flex flex-wrap align-items-center gap-2">
                                @if ($book->isbn)
                                    <span class="isbn-mono">ISBN: {{ $book->isbn }}</span>
                                @else
                                    <span>ISBN: -</span>
                                @endif
                                <span>&bull; Tahun: <strong>{{ $book->publication_year ?: '-' }}</strong></span>
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell">
                            <div class="small fw-semibold text-dark">
                                {{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}
                            </div>
                            <div class="small text-muted">
                                <i class="bi bi-building me-1"></i>{{ $book->publisher->nama_penerbit ?? '-' }}
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            @forelse ($book->categories as $cat)
                                <span class="category-pill">{{ $cat->nama_kategori }}</span>
                            @empty
                                <span class="text-muted small">-</span>
                            @endforelse
                        </td>
                        <td class="d-none d-md-table-cell">
                            <span class="status-pill {{ $book->stok_tersedia > 0 ? 'stock-available' : 'stock-empty' }}">
                                <i class="bi {{ $book->stok_tersedia > 0 ? 'bi-check-circle-fill' : 'bi-x-circle-fill' }}"></i>
                                Tersedia: {{ $book->stok_tersedia }} / {{ $book->total_stok }}
                            </span>
                        </td>
                        <td class="d-none d-xl-table-cell">
                            @if ($book->berkasDigital->count() > 0)
                                <span class="status-pill ebook-pill">
                                    <i class="bi bi-file-earmark-pdf-fill"></i> {{ $book->berkasDigital->count() }} File
                                </span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end">
                            {{-- Di HP tombol disusun vertikal/rapi dengan teks singkat, di desktop sejajar ikon --}}
                            <div class="d-inline-flex flex-column flex-md-row gap-1">
                                <a href="{{ route('books.show', $book->id) }}" class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1" title="Lihat Detail Buku">
                                    <i class="bi bi-eye"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Detail</span>
                                </a>
                                @if ($isStaff)
                                    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1" title="Edit Buku">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                    </a>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1" title="Hapus Buku"
                                            data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                            data-action="{{ route('books.destroy', $book->id) }}"
                                            data-message="Hapus buku '{{ $book->title }}'?">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-md-none" style="font-size: 0.75rem;">Hapus</span>
                                    </button>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-journal-x text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Data Koleksi Buku</div>
                            <small class="d-block mb-3">
                                {{ ($search || $categoryId) ? 'Tidak ditemukan koleksi buku yang sesuai dengan filter pencarian Anda.' : 'Belum ada judul buku yang ditambahkan ke dalam katalog.' }}
                            </small>
                            @if ($search || $categoryId)
                                <a href="{{ route('books.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
                            @elseif ($isStaff)
                                <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm btn-smooth px-3">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Buku Pertama
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($books->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $books->firstItem() }} - {{ $books->lastItem() }} dari {{ $books->total() }} judul buku
            </small>
            <div>
                {{ $books->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
@endsection