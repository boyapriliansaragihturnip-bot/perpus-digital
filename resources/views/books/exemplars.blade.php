@extends('layouts.app')

@section('title', 'Kelola Eksemplar - ' . $book->title)
@section('page-title', 'Detail Buku & Manajemen Eksemplar')
@section('page-icon', 'bi-upc-scan')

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

    .btn-ui-danger {
        background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
        color: #ffffff;
        border-color: #b91c1c;
        box-shadow: 0 4px 12px -2px rgba(220, 38, 38, 0.28);
    }
    .btn-ui-danger:hover:not(:disabled) {
        background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
        color: #ffffff;
        box-shadow: 0 6px 16px -2px rgba(220, 38, 38, 0.38);
    }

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

    .action-dock .dock-btn-info:hover {
        background-color: #eff6ff;
        color: #1d4ed8;
    }

    .action-dock .dock-btn-edit:hover {
        background-color: #fef3c7;
        color: #92400e;
    }

    .action-dock .dock-btn-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
    }
    .action-dock .dock-btn-primary:hover {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
    }

    .action-dock .dock-sep {
        width: 1px;
        height: 18px;
        background-color: #e2e8f0;
    }

    .table-action-dock {
        display: inline-flex;
        align-items: center;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.6rem;
        padding: 2px;
        gap: 2px;
    }

    .table-action-dock .tbl-btn {
        width: 30px;
        height: 30px;
        border-radius: 0.45rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        font-size: 0.88rem;
        transition: var(--smooth-transition);
        cursor: pointer;
    }

    .table-action-dock .tbl-btn-edit {
        color: #b45309;
    }
    .table-action-dock .tbl-btn-edit:hover {
        background-color: #fef3c7;
        color: #92400e;
    }

    .table-action-dock .tbl-btn-delete {
        color: #dc2626;
    }
    .table-action-dock .tbl-btn-delete:hover {
        background-color: #fee2e2;
        color: #b91c1c;
    }

    .filter-control-sm {
        height: 34px;
        border-radius: 0.6rem;
        border-color: #cbd5e1;
        font-size: 0.82rem;
        transition: var(--smooth-transition);
    }
    .filter-control-sm:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    .toolbar-divider {
        width: 1px;
        height: 22px;
        background-color: #cbd5e1;
    }

    .cover-mini {
        width: 90px;
        height: 126px;
        object-fit: cover;
        border-radius: 0.65rem;
        border: 1px solid #cbd5e1;
        box-shadow: 0 4px 12px rgba(15, 23, 42, 0.12);
    }

    .cover-mini-placeholder {
        width: 90px;
        height: 126px;
        border-radius: 0.65rem;
        background-color: #f8fafc;
        border: 1.5px dashed #cbd5e1;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
    }

    .isbn-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #1e3a8a;
        font-weight: 700;
    }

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
    .status-maintenance { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .status-lost { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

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
    .table-formal tbody tr:hover { background-color: #f8fafc; }
    .table-formal tbody tr.row-selected { background-color: #fef2f2; }
    .table-formal tbody tr.row-selected:hover { background-color: #fee2e2; }

    .form-check-input.exemplar-cb {
        width: 1.05rem;
        height: 1.05rem;
        cursor: pointer;
    }
    .form-check-input.exemplar-cb:disabled {
        cursor: not-allowed;
        opacity: 0.45;
    }

    .locked-code-wrapper {
        cursor: not-allowed;
    }
    .locked-code-group {
        pointer-events: none;
        user-select: none;
    }
    .locked-code-group .form-control:disabled {
        background-color: #f1f5f9;
        color: var(--lib-primary);
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        opacity: 1;
    }

    .preview-code-box {
        background: linear-gradient(135deg, #eff6ff 0%, #f8fafc 100%);
        border: 1px dashed #93c5fd;
        border-radius: 0.75rem;
        padding: 0.85rem 1rem;
    }
    .preview-code-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 700;
        background-color: #ffffff;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
        padding: 0.22rem 0.55rem;
        border-radius: 0.4rem;
        display: inline-block;
    }

    @media (max-width: 575.98px) {
        .top-action-bar,
        .btn-ui-back,
        .action-dock {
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

    // Hitung prefix akurat: Inisial Judul (termasuk angka setelah titik seperti Vol.1 -> KCV1)
    // + 3 angka terakhir ISBN (atau 3 digit acak unik jika ISBN kosong)
    $resolvedSuffix3 = old('preview_suffix') ?: \App\Http\Controllers\ExemplarBookController::resolveBookSuffix3($book);
    $resolvedPrefix  = \App\Http\Controllers\ExemplarBookController::buildBookCodePrefix($book, $resolvedSuffix3);
    $resolvedLastNum = \App\Http\Controllers\ExemplarBookController::getMaxSequenceForPrefix($resolvedPrefix);
@endphp

{{-- Bar Navigasi & Aksi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3 top-action-bar">
    <a href="{{ route('books.index') }}" class="btn-ui btn-ui-back">
        <i class="bi bi-arrow-left"></i>
        <span>Kembali ke Data Buku</span>
    </a>

    <div class="action-dock" role="group" aria-label="Aksi Manajemen Eksemplar">
        <a href="{{ route('books.show', $book->id) }}" class="dock-btn dock-btn-info">
            <i class="bi bi-eye"></i>
            <span>Detail Buku</span>
        </a>
        <span class="dock-sep"></span>
        <a href="{{ route('books.edit', $book->id) }}" class="dock-btn dock-btn-edit">
            <i class="bi bi-pencil-square"></i>
            <span>Edit Buku</span>
        </a>
        <span class="dock-sep"></span>
        <button type="button" class="dock-btn dock-btn-primary"
                data-bs-toggle="modal" data-bs-target="#addExemplarModal">
            <i class="bi bi-plus-lg"></i>
            <span>Tambah Unit</span>
        </button>
    </div>
</div>

{{-- Kartu Ringkasan Detail Buku --}}
<div class="detail-card mb-4">
    <div class="card-body p-4">
        <div class="d-flex flex-column flex-md-row align-items-start gap-4">
            <div class="flex-shrink-0">
                @if ($coverUrl)
                    <img src="{{ $coverUrl }}" alt="{{ $book->title }}" class="cover-mini"
                         onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                    <div class="cover-mini-placeholder d-none"><i class="bi bi-book fs-2"></i></div>
                @else
                    <div class="cover-mini-placeholder"><i class="bi bi-book fs-2"></i></div>
                @endif
            </div>

            <div class="flex-grow-1 min-w-0">
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @foreach ($book->categories as $cat)
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2 py-1">
                            {{ $cat->nama_kategori }}
                        </span>
                    @endforeach
                </div>

                <h4 class="fw-bold text-dark mb-1">{{ $book->title }}</h4>
                <p class="text-muted small mb-3">
                    Penulis: <strong class="text-dark">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</strong>
                    &bull; Penerbit: <strong class="text-dark">{{ $book->publisher->nama_penerbit ?? '-' }}</strong>
                </p>

                <div class="row g-2">
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 bg-light rounded-3 border">
                            <div class="small text-muted" style="font-size: 0.72rem;">ISBN</div>
                            <div class="isbn-mono small">{{ $book->isbn ?: '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 bg-light rounded-3 border">
                            <div class="small text-muted" style="font-size: 0.72rem;">Tahun &amp; Bahasa</div>
                            <div class="fw-bold text-dark small">{{ $book->publication_year ?: '-' }} &bull; {{ $book->bahasa }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 bg-light rounded-3 border">
                            <div class="small text-muted" style="font-size: 0.72rem;">Total Koleksi</div>
                            <div class="fw-bold text-dark small">{{ $book->total_stok }} Eksemplar</div>
                        </div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="p-2 px-3 bg-light rounded-3 border">
                            <div class="small text-muted" style="font-size: 0.72rem;">Siap Dipinjam</div>
                            <div class="fw-bold small {{ $book->stok_tersedia > 0 ? 'text-success' : 'text-danger' }}">
                                {{ $book->stok_tersedia }} Eksemplar
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Kartu Manajemen Unit Eksemplar Fisik --}}
<div id="section-eksemplar" class="detail-card">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-upc-scan"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Kelola Unit Eksemplar Fisik &amp; Lokasi Rak</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $exemplars->total() }}</strong> unit eksemplar</small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            {{-- Tombol Hapus Terpilih (muncul otomatis saat ada ceklis) --}}
            <button type="button" id="btnBulkDelete" class="btn-ui btn-ui-sm btn-ui-danger d-none"
                    data-bs-toggle="modal" data-bs-target="#bulkDeleteExemplarModal">
                <i class="bi bi-trash3"></i>
                <span>Hapus Terpilih (<span id="selectedCountBadge">0</span>)</span>
            </button>

            <form action="{{ route('books.exemplars', $book->id) }}#section-eksemplar" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <input type="text" name="search" class="form-control form-control-sm filter-control-sm" style="width: 165px;"
                       placeholder="Cari kode..." value="{{ $searchExemplar }}">
                <select name="status" class="form-select form-select-sm filter-control-sm" style="width: 145px;">
                    <option value="">Semua Status</option>
                    <option value="available" {{ $statusExemplar === 'available' ? 'selected' : '' }}>Tersedia</option>
                    <option value="borrowed" {{ $statusExemplar === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                    <option value="maintenance" {{ $statusExemplar === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                    <option value="lost" {{ $statusExemplar === 'lost' ? 'selected' : '' }}>Hilang</option>
                </select>
                <button type="submit" class="btn-ui btn-ui-sm btn-ui-soft">
                    <i class="bi bi-funnel"></i>
                    <span>Filter</span>
                </button>
                @if ($searchExemplar || $statusExemplar)
                    <a href="{{ route('books.exemplars', $book->id) }}#section-eksemplar"
                       class="btn-ui btn-ui-sm btn-ui-back px-2" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <span class="toolbar-divider d-none d-md-inline-block"></span>

            <button type="button" class="btn-ui btn-ui-sm btn-ui-primary"
                    data-bs-toggle="modal" data-bs-target="#addExemplarModal">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Unit</span>
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 48px;" class="text-center">
                        <input type="checkbox" class="form-check-input exemplar-cb" id="checkAllExemplars" title="Pilih Semua">
                    </th>
                    <th style="width: 55px;">No</th>
                    <th>Kode Eksemplar</th>
                    <th>Lokasi Rak</th>
                    <th>Kondisi Fisik</th>
                    <th>Status</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exemplars as $index => $ex)
                    @php $isBorrowed = $ex->status === 'borrowed'; @endphp
                    <tr>
                        <td class="text-center">
                            <input type="checkbox"
                                   class="form-check-input exemplar-cb exemplar-row-checkbox"
                                   value="{{ $ex->id }}"
                                   data-code="{{ $ex->copy_code }}"
                                   {{ $isBorrowed ? 'disabled' : '' }}
                                   title="{{ $isBorrowed ? 'Sedang dipinjam, tidak dapat dihapus' : 'Pilih ' . $ex->copy_code }}">
                        </td>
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
                            @elseif ($ex->status === 'maintenance')
                                <span class="status-pill status-maintenance"><i class="bi bi-tools"></i> Perawatan</span>
                            @else
                                <span class="status-pill status-lost"><i class="bi bi-x-circle-fill"></i> Hilang</span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="table-action-dock" role="group" aria-label="Aksi Unit Eksemplar">
                                <button type="button" class="tbl-btn tbl-btn-edit"
                                        title="Edit Unit Eksemplar"
                                        data-bs-toggle="modal" data-bs-target="#editExemplarModal{{ $ex->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" class="tbl-btn tbl-btn-delete btn-delete"
                                        title="Hapus Unit Eksemplar"
                                        data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                        data-action="{{ route('exemplars.destroy', $ex->id) }}"
                                        data-message="Hapus unit eksemplar '{{ $ex->copy_code }}'?">
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-upc-scan text-secondary fs-4"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Unit Eksemplar</div>
                            <small class="d-block mb-3">Silakan tambahkan unit eksemplar fisik agar buku ini tersedia untuk dipinjam.</small>
                            <button type="button" class="btn-ui btn-ui-sm btn-ui-primary"
                                    data-bs-toggle="modal" data-bs-target="#addExemplarModal">
                                <i class="bi bi-plus-lg"></i>
                                <span>Tambah Unit Eksemplar</span>
                            </button>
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
            <div>{{ $exemplars->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>

{{-- Modal Konfirmasi Hapus Banyak Eksemplar --}}
<div class="modal fade" id="bulkDeleteExemplarModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('exemplars.bulkDestroy') }}" method="POST" id="bulkDeleteForm"
              class="modal-content border-0 shadow-lg rounded-4 overflow-hidden exemplar-submit-form">
            @csrf
            @method('DELETE')
            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <div id="bulkDeleteInputs"></div>

            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-exclamation-triangle me-2"></i>Hapus Unit Eksemplar Terpilih</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <p class="mb-2 text-dark">
                    Anda akan menghapus <strong id="bulkDeleteModalCount" class="text-danger">0</strong> unit eksemplar berikut secara permanen:
                </p>
                <div class="d-flex flex-wrap gap-1 p-2 bg-light border rounded-3 mb-3" id="bulkDeleteCodePreview" style="max-height: 150px; overflow-y: auto;"></div>
                <small class="text-muted d-block">
                    <i class="bi bi-info-circle me-1"></i>Stok buku akan otomatis disinkronkan ulang setelah penghapusan.
                </small>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3 gap-2">
                <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-ui btn-ui-danger btn-submit-exemplar">
                    <i class="bi bi-trash3"></i>
                    <span>Ya, Hapus Semua</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Edit Unit Eksemplar --}}
@foreach ($exemplars as $ex)
    @php $isEditError = old('_modal') === 'edit_' . $ex->id; @endphp
    <div class="modal fade auto-open-modal" id="editExemplarModal{{ $ex->id }}" tabindex="-1" aria-hidden="true"
         data-auto-open="{{ $isEditError ? '1' : '0' }}">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('exemplars.update', $ex->id) }}" method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden exemplar-submit-form" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" name="book_id" value="{{ $book->id }}">
                <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                    <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Unit Eksemplar</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Kode Eksemplar <span class="text-danger">*</span></label>
                        <input type="hidden" name="copy_code" value="{{ $ex->copy_code }}">
                        <div class="locked-code-wrapper">
                            <div class="input-group locked-code-group">
                                <span class="input-group-text bg-light text-muted"><i class="bi bi-lock-fill"></i></span>
                                <input type="text"
                                       class="form-control"
                                       value="{{ $ex->copy_code }}"
                                       disabled tabindex="-1" aria-disabled="true">
                            </div>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                            Kode eksemplar dibuat otomatis oleh sistem dan tidak dapat diubah.
                        </small>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Lokasi Rak</label>
                        @php $selectedEditRak = $isEditError ? old('rak_id') : $ex->rak_id; @endphp
                        <select name="rak_id" class="form-select">
                            <option value="">-- Belum Ditempatkan --</option>
                            @foreach ($raks as $r)
                                <option value="{{ $r->id }}" {{ (string) $selectedEditRak === (string) $r->id ? 'selected' : '' }}>
                                    {{ $r->kode_rak }} - {{ $r->nama_rak }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label small fw-semibold text-dark">Kondisi Fisik <span class="text-danger">*</span></label>
                        @php $selectedEditCond = $isEditError ? old('book_condition') : ($ex->book_condition ?: 'Baik'); @endphp
                        <select name="book_condition" class="form-select">
                            <option value="Baik" {{ $selectedEditCond === 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak" {{ $selectedEditCond === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                            <option value="Hilang" {{ $selectedEditCond === 'Hilang' ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>
                    <div class="mb-0">
                        <label class="form-label small fw-semibold text-dark">Status Ketersediaan <span class="text-danger">*</span></label>
                        @php $selectedEditStatus = $isEditError ? old('status') : $ex->status; @endphp
                        <select name="status" class="form-select">
                            <option value="available" {{ $selectedEditStatus === 'available' ? 'selected' : '' }}>Tersedia</option>
                            <option value="borrowed" {{ $selectedEditStatus === 'borrowed' ? 'selected' : '' }}>Sedang Dipinjam</option>
                            <option value="maintenance" {{ $selectedEditStatus === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                            <option value="lost" {{ $selectedEditStatus === 'lost' ? 'selected' : '' }}>Hilang</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 px-4 py-3 gap-2">
                    <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn-ui btn-ui-primary btn-submit-exemplar">
                        <i class="bi bi-check2-circle"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Modal Tambah Unit Eksemplar --}}
@php $isAddError = old('_modal') === 'add'; @endphp
<div class="modal fade auto-open-modal" id="addExemplarModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('exemplars.store') }}" method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden exemplar-submit-form" novalidate>
            @csrf
            <input type="hidden" name="book_id" value="{{ $book->id }}">
            <input type="hidden" name="preview_suffix" value="{{ $resolvedSuffix3 }}">
            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-upc-scan me-2"></i>Tambah Unit Eksemplar Buku</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-2 mb-3">
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-dark">Jumlah Eksemplar <span class="text-danger">*</span></label>
                        <input type="number" name="jumlah_eksemplar" id="jumlahEksemplarInput"
                               class="form-control {{ $isAddError && $errors->has('jumlah_eksemplar') ? 'is-invalid' : '' }}"
                               value="{{ $isAddError ? old('jumlah_eksemplar', 1) : 1 }}" min="1" max="100" placeholder="Contoh: 5">
                        @if ($isAddError && $errors->has('jumlah_eksemplar'))
                            <div class="invalid-feedback">{{ $errors->first('jumlah_eksemplar') }}</div>
                        @endif
                    </div>
                    <div class="col-sm-6">
                        <label class="form-label small fw-semibold text-dark">Lokasi Rak</label>
                        <select name="rak_id" class="form-select">
                            <option value="">-- Belum Ditempatkan --</option>
                            @foreach ($raks as $r)
                                <option value="{{ $r->id }}" {{ ($isAddError ? old('rak_id') : '') == $r->id ? 'selected' : '' }}>
                                    {{ $r->kode_rak }} - {{ $r->nama_rak }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Kondisi Fisik <span class="text-danger">*</span></label>
                    @php $selectedAddCond = $isAddError ? old('book_condition', 'Baik') : 'Baik'; @endphp
                    <select name="book_condition" class="form-select">
                        <option value="Baik" {{ $selectedAddCond === 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak" {{ $selectedAddCond === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="Hilang" {{ $selectedAddCond === 'Hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                </div>

                <div class="preview-code-box" id="codePreviewContainer"
                     data-prefix="{{ $resolvedPrefix }}"
                     data-last-number="{{ $resolvedLastNum }}">
                    <div class="d-flex align-items-center justify-content-between mb-1">
                        <span class="small fw-bold text-primary"><i class="bi bi-magic me-1"></i> Pratinjau Kode Otomatis</span>
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25">Auto-Generate</span>
                    </div>
                    <div class="d-flex flex-wrap gap-1 mt-2" id="codePreviewList"></div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3 gap-2">
                <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-ui btn-ui-primary btn-submit-exemplar">
                    <i class="bi bi-check2-circle"></i>
                    <span>Simpan Unit Eksemplar</span>
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.auto-open-modal').forEach(function (modalEl) {
            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });

        const previewContainer = document.getElementById('codePreviewContainer');
        const qtyInput = document.getElementById('jumlahEksemplarInput');
        const previewList = document.getElementById('codePreviewList');

        function renderCodePreview() {
            if (!previewContainer || !qtyInput || !previewList) return;
            const prefix = previewContainer.getAttribute('data-prefix') || 'BK-001';
            const lastNum = parseInt(previewContainer.getAttribute('data-last-number'), 10) || 0;
            const qty = Math.min(Math.max(parseInt(qtyInput.value, 10) || 1, 1), 100);
            const startNum = lastNum + 1;

            const chips = [];
            const maxVisible = 6;
            const displayCount = Math.min(qty, maxVisible);

            for (let i = 0; i < displayCount; i++) {
                const seq = String(startNum + i).padStart(3, '0');
                chips.push('<span class="preview-code-chip">' + prefix + '-' + seq + '</span>');
            }
            if (qty > maxVisible) {
                const lastSeq = String(startNum + qty - 1).padStart(3, '0');
                chips.push('<span class="small text-muted align-self-center mx-1">... s/d</span>');
                chips.push('<span class="preview-code-chip">' + prefix + '-' + lastSeq + '</span>');
            }
            previewList.innerHTML = chips.join('');
        }

        if (qtyInput && previewContainer) {
            qtyInput.addEventListener('input', renderCodePreview);
            renderCodePreview();
        }

        // Fitur Pilih Banyak & Hapus Massal Eksemplar
        const checkAll = document.getElementById('checkAllExemplars');
        const rowCheckboxes = Array.from(document.querySelectorAll('.exemplar-row-checkbox:not(:disabled)'));
        const btnBulkDelete = document.getElementById('btnBulkDelete');
        const selectedCountBadge = document.getElementById('selectedCountBadge');
        const bulkDeleteModalCount = document.getElementById('bulkDeleteModalCount');
        const bulkDeleteCodePreview = document.getElementById('bulkDeleteCodePreview');
        const bulkDeleteInputs = document.getElementById('bulkDeleteInputs');

        function syncBulkSelectionUI() {
            const checkedBoxes = rowCheckboxes.filter(cb => cb.checked);
            const count = checkedBoxes.length;

            if (selectedCountBadge) selectedCountBadge.textContent = count;
            if (btnBulkDelete) btnBulkDelete.classList.toggle('d-none', count === 0);

            rowCheckboxes.forEach(cb => {
                const tr = cb.closest('tr');
                if (tr) tr.classList.toggle('row-selected', cb.checked);
            });

            if (checkAll) {
                if (rowCheckboxes.length === 0) {
                    checkAll.checked = false;
                    checkAll.indeterminate = false;
                    checkAll.disabled = true;
                } else {
                    checkAll.disabled = false;
                    checkAll.checked = count === rowCheckboxes.length;
                    checkAll.indeterminate = count > 0 && count < rowCheckboxes.length;
                }
            }

            if (bulkDeleteModalCount) bulkDeleteModalCount.textContent = count;
            if (bulkDeleteInputs) {
                bulkDeleteInputs.innerHTML = '';
                checkedBoxes.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    bulkDeleteInputs.appendChild(input);
                });
            }
            if (bulkDeleteCodePreview) {
                bulkDeleteCodePreview.innerHTML = checkedBoxes
                    .map(cb => '<span class="copy-code-badge">' + (cb.dataset.code || cb.value) + '</span>')
                    .join('');
            }
        }

        if (checkAll) {
            checkAll.addEventListener('change', function () {
                rowCheckboxes.forEach(cb => { cb.checked = checkAll.checked; });
                syncBulkSelectionUI();
            });
        }

        rowCheckboxes.forEach(cb => {
            cb.addEventListener('change', syncBulkSelectionUI);
        });

        syncBulkSelectionUI();

        // Anti-Spam Submit pada Modal Tambah, Edit & Hapus Massal Eksemplar
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.exemplar-submit-form');
            if (!form) return;

            const submitBtn = form.querySelector('.btn-submit-exemplar');
            if (submitBtn) {
                if (submitBtn.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                submitBtn.dataset.submitting = '1';
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span><span>Memproses...</span>';
            }
        });
    });
</script>
@endpush