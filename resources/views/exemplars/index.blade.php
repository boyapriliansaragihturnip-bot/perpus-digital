@extends('layouts.app')

@section('title', 'Eksemplar Buku')
@section('page-title', 'Manajemen Unit Eksemplar Fisik Buku')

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

    .exemplar-search-form {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .exemplar-search-input-group {
        width: 215px;
    }

    .exemplar-status-select {
        width: 165px;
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

    .btn-add-exemplar {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    @media (max-width: 1199.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .exemplar-search-form {
            flex: 1 1 320px;
            flex-wrap: wrap;
        }
        .exemplar-search-input-group {
            width: auto;
            flex: 1 1 180px;
        }
        .exemplar-status-select {
            width: auto;
            flex: 1 1 155px;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .exemplar-search-form,
        .exemplar-search-input-group,
        .exemplar-status-select,
        .btn-add-exemplar {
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
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.95rem 1.25rem;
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

    /* Badge Kode Eksemplar */
    .copy-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.3rem 0.65rem;
        border-radius: 0.45rem;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-block;
    }

    /* Badge Lokasi Rak */
    .rak-pill {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.28rem 0.65rem;
        border-radius: 0.45rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Badge Kondisi Fisik Enum */
    .cond-pill {
        padding: 0.26rem 0.62rem;
        border-radius: 0.45rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
    }
    .cond-baik {
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
    }
    .cond-rusak {
        background-color: #fffbeb;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .cond-hilang {
        background-color: #fef2f2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    /* Soft Status Pills */
    .status-pill {
        padding: 0.35rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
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

    /* Preview Box di Bulk Modal */
    .preview-code-box {
        background-color: #eff6ff;
        border: 1px dashed #93c5fd;
        border-radius: 0.7rem;
        padding: 0.75rem 1rem;
        color: #1e3a8a;
        font-size: 0.85rem;
    }

    /* Kotak Statis Terkunci (Non-Clickable & Tanpa Kursor Ketik) */
    .locked-code-display {
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-radius: 0.6rem;
        padding: 0.45rem 0.75rem;
        color: #334155;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-weight: 700;
        font-size: 0.92rem;
        min-height: 38px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        pointer-events: none;
        user-select: none;
        -webkit-user-select: none;
    }

    /* Form & Modal */
    .modal-formal .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .form-control, .form-select {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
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
            padding: 0.75rem 0.75rem;
        }
        .copy-code-badge-sm {
            padding: 0.16rem 0.45rem;
            font-size: 0.72rem;
            border-radius: 0.35rem;
        }
        .status-pill-sm {
            padding: 0.18rem 0.5rem;
            font-size: 0.7rem;
        }
    }
</style>
@endpush

@section('content')
<div class="formal-card animate-section">
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-upc-scan"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Unit Eksemplar Fisik Buku</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $exemplars->total() }}</strong> unit fisik koleksi</small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('exemplars.index') }}" method="GET" class="exemplar-search-form search-group">
                <div class="input-group input-group-sm exemplar-search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari kode / judul buku..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0;">
                </div>

                <select name="status" class="form-select form-select-sm exemplar-status-select">
                    <option value="">-- Semua Status --</option>
                    <option value="available" {{ $status == 'available' ? 'selected' : '' }}>Available</option>
                    <option value="borrowed" {{ $status == 'borrowed' ? 'selected' : '' }}>Borrowed</option>
                    <option value="maintenance" {{ $status == 'maintenance' ? 'selected' : '' }}>Maintenance</option>
                    <option value="lost" {{ $status == 'lost' ? 'selected' : '' }}>Lost</option>
                </select>

                <div class="d-flex gap-1">
                    <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">Filter</button>
                    @if ($search || $status)
                        <a href="{{ route('exemplars.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>

            <span class="header-divider"></span>

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-exemplar fw-semibold shadow-sm text-center"
                    data-bs-toggle="modal" data-bs-target="#addExemplarModal">
                <i class="bi bi-layers-fill me-1"></i> Tambah Eksemplar (Bulk)
            </button>
        </div>
    </div>

    {{-- Tabel Data Eksemplar --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                    <th class="d-none d-md-table-cell" style="width: 165px;">Kode Eksemplar</th>
                    <th>Judul Buku</th>
                    <th class="d-none d-lg-table-cell">Rak Penyimpanan</th>
                    <th class="d-none d-xl-table-cell">Kondisi Fisik</th>
                    <th class="d-none d-md-table-cell">Status</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exemplars as $index => $ex)
                    @php
                        $condValue = $ex->book_condition ?: 'Baik';
                        $condClass = match ($condValue) {
                            'Baik'   => 'cond-baik',
                            'Rusak'  => 'cond-rusak',
                            'Hilang' => 'cond-hilang',
                            default  => 'cond-baik',
                        };
                    @endphp
                    <tr>
                        <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $exemplars->firstItem() + $index }}</td>
                        <td class="d-none d-md-table-cell">
                            <span class="copy-code-badge">{{ $ex->copy_code }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $ex->book->title ?? '-' }}</div>

                            {{-- Ringkasan Kode Eksemplar, Kondisi, Status & Lokasi Rak khusus tampilan HP (< 768px) --}}
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                <span class="copy-code-badge copy-code-badge-sm">{{ $ex->copy_code }}</span>

                                <span class="cond-pill {{ $condClass }}" style="padding: 0.16rem 0.45rem; font-size: 0.68rem;">
                                    {{ $condValue }}
                                </span>

                                @if ($ex->status === 'available')
                                    <span class="status-pill status-pill-sm status-available">
                                        <i class="bi bi-check-circle-fill"></i> Available
                                    </span>
                                @elseif ($ex->status === 'borrowed')
                                    <span class="status-pill status-pill-sm status-borrowed">
                                        <i class="bi bi-clock-fill"></i> Borrowed
                                    </span>
                                @elseif ($ex->status === 'maintenance')
                                    <span class="status-pill status-pill-sm status-maintenance">
                                        <i class="bi bi-tools"></i> Maintenance
                                    </span>
                                @else
                                    <span class="status-pill status-pill-sm status-lost">
                                        <i class="bi bi-x-circle-fill"></i> Lost
                                    </span>
                                @endif

                                @if ($ex->rak)
                                    <small class="text-secondary d-block w-100 mt-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $ex->rak->kode_rak }} - {{ $ex->rak->nama_rak }}
                                    </small>
                                @endif
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            @if ($ex->rak)
                                <span class="rak-pill">
                                    <i class="bi bi-geo-alt-fill text-primary"></i>
                                    {{ $ex->rak->kode_rak }} - {{ $ex->rak->nama_rak }}
                                </span>
                            @else
                                <span class="text-muted small fst-italic">Belum ditempatkan</span>
                            @endif
                        </td>
                        <td class="d-none d-xl-table-cell">
                            <span class="cond-pill {{ $condClass }}">
                                {{ $condValue }}
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if ($ex->status === 'available')
                                <span class="status-pill status-available">
                                    <i class="bi bi-check-circle-fill"></i> Available
                                </span>
                            @elseif ($ex->status === 'borrowed')
                                <span class="status-pill status-borrowed">
                                    <i class="bi bi-clock-fill"></i> Borrowed
                                </span>
                            @elseif ($ex->status === 'maintenance')
                                <span class="status-pill status-maintenance">
                                    <i class="bi bi-tools"></i> Maintenance
                                </span>
                            @else
                                <span class="status-pill status-lost">
                                    <i class="bi bi-x-circle-fill"></i> Lost
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-column flex-md-row gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Edit Unit Eksemplar"
                                        data-bs-toggle="modal" data-bs-target="#editExemplarModal{{ $ex->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Hapus Unit Eksemplar"
                                        data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                        data-action="{{ route('exemplars.destroy', $ex->id) }}"
                                        data-message="Hapus unit eksemplar '{{ $ex->copy_code }}'?">
                                    <i class="bi bi-trash"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-upc-scan text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Data Unit Eksemplar</div>
                            <small class="d-block mb-3">
                                {{ ($search || $status) ? 'Tidak ditemukan unit eksemplar sesuai kriteria filter Anda.' : 'Belum ada unit fisik eksemplar buku yang terdaftar.' }}
                            </small>
                            @if ($search || $status)
                                <a href="{{ route('exemplars.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
                            @else
                                <button type="button" class="btn btn-primary btn-sm btn-smooth px-3"
                                        data-bs-toggle="modal" data-bs-target="#addExemplarModal">
                                    <i class="bi bi-layers-fill me-1"></i> Tambah Eksemplar (Bulk)
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($exemplars->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $exemplars->firstItem() }} - {{ $exemplars->lastItem() }} dari {{ $exemplars->total() }} unit eksemplar
            </small>
            <div>
                {{ $exemplars->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

{{-- Modal Edit Satuan Unit Eksemplar (Validasi Penuh dari Controller) --}}
@foreach ($exemplars as $ex)
@php
    $isEditError = old('_modal') === 'edit_' . $ex->id;
    $selectedBookId = $isEditError ? old('book_id') : $ex->book_id;
    $selectedRakId = $isEditError ? old('rak_id') : $ex->rak_id;
    $selectedCond = $isEditError ? old('book_condition') : ($ex->book_condition ?: 'Baik');
    $selectedStatus = $isEditError ? old('status') : $ex->status;
@endphp
<div class="modal fade modal-formal auto-open-modal" id="editExemplarModal{{ $ex->id }}" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isEditError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('exemplars.update', $ex->id) }}" method="POST" class="modal-content" novalidate>
            @csrf
            @method('PUT')
            <div class="modal-header bg-light border-bottom py-3">
                <h5 class="modal-title fs-6 fw-bold text-dark">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Edit Unit Eksemplar: <span class="text-primary">{{ $ex->copy_code }}</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Judul Buku <span class="text-danger">*</span></label>
                    <select name="book_id" class="form-select {{ $isEditError && $errors->has('book_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Judul Buku --</option>
                        @foreach ($books as $b)
                            @php
                                $isbnDigits = preg_replace('/\D/', '', (string) $b->isbn);
                                $isbnLast3 = strlen($isbnDigits) >= 3 ? substr($isbnDigits, -3) : null;
                            @endphp
                            <option value="{{ $b->id }}" {{ (string) $selectedBookId === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->title }} ({{ $isbnLast3 ? 'ISBN: ...' . $isbnLast3 : 'ID #' . $b->id }})
                            </option>
                        @endforeach
                    </select>
                    @if ($isEditError && $errors->has('book_id'))
                        <div class="invalid-feedback">{{ $errors->first('book_id') }}</div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">
                        Kode Eksemplar Unik <span class="badge bg-secondary bg-opacity-10 text-secondary ms-1" style="font-size: 0.68rem;">Otomatis</span>
                    </label>
                    <div class="locked-code-display">
                        <span>{{ $ex->copy_code }}</span>
                        <i class="bi bi-lock-fill text-secondary small"></i>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Lokasi Rak</label>
                    <select name="rak_id" class="form-select {{ $isEditError && $errors->has('rak_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Belum Ditempatkan --</option>
                        @foreach ($raks as $r)
                            <option value="{{ $r->id }}" {{ (string) $selectedRakId === (string) $r->id ? 'selected' : '' }}>
                                {{ $r->kode_rak }} - {{ $r->nama_rak }}
                            </option>
                        @endforeach
                    </select>
                    @if ($isEditError && $errors->has('rak_id'))
                        <div class="invalid-feedback">{{ $errors->first('rak_id') }}</div>
                    @endif
                </div>
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Kondisi Fisik <span class="text-danger">*</span></label>
                    <select name="book_condition" class="form-select {{ $isEditError && $errors->has('book_condition') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Kondisi Fisik --</option>
                        <option value="Baik" {{ $selectedCond === 'Baik' ? 'selected' : '' }}>Baik</option>
                        <option value="Rusak" {{ $selectedCond === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                        <option value="Hilang" {{ $selectedCond === 'Hilang' ? 'selected' : '' }}>Hilang</option>
                    </select>
                    @if ($isEditError && $errors->has('book_condition'))
                        <div class="invalid-feedback">{{ $errors->first('book_condition') }}</div>
                    @endif
                </div>
                <div class="mb-0">
                    <label class="form-label small fw-semibold text-dark">Status Ketersediaan <span class="text-danger">*</span></label>
                    <select name="status" class="form-select {{ $isEditError && $errors->has('status') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Status --</option>
                        <option value="available" {{ $selectedStatus === 'available' ? 'selected' : '' }}>Available (Tersedia - Bisa Dipinjam)</option>
                        <option value="borrowed" {{ $selectedStatus === 'borrowed' ? 'selected' : '' }}>Borrowed (Sedang Dipinjam)</option>
                        <option value="maintenance" {{ $selectedStatus === 'maintenance' ? 'selected' : '' }}>Maintenance (Rusak / Perawatan)</option>
                        <option value="lost" {{ $selectedStatus === 'lost' ? 'selected' : '' }}>Lost (Hilang)</option>
                    </select>
                    @if ($isEditError && $errors->has('status'))
                        <div class="invalid-feedback">{{ $errors->first('status') }}</div>
                    @endif
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endforeach

{{-- Modal Bulk Insert Unit Eksemplar (Validasi Penuh dari Controller) --}}
@php
    $isAddError = old('_modal') === 'add';
@endphp
<div class="modal fade modal-formal auto-open-modal" id="addExemplarModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('exemplars.store') }}" method="POST" class="modal-content" novalidate>
            @csrf
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-layers-fill me-2"></i>Tambah Unit Eksemplar (Bulk Insert)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="mb-3">
                    <label for="bulkBookId" class="form-label small fw-semibold text-dark">Judul Buku <span class="text-danger">*</span></label>
                    <select name="book_id" id="bulkBookId" class="form-select {{ $isAddError && $errors->has('book_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Pilih Judul Buku --</option>
                        @foreach ($books as $b)
                            @php
                                $isbnDigits = preg_replace('/\D/', '', (string) $b->isbn);
                                $isbnLast3 = strlen($isbnDigits) >= 3 ? substr($isbnDigits, -3) : null;
                            @endphp
                            <option value="{{ $b->id }}" {{ $isAddError && (string) old('book_id') === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->title }} ({{ $isbnLast3 ? 'ISBN: ...' . $isbnLast3 : 'ID #' . $b->id }})
                            </option>
                        @endforeach
                    </select>
                    @if ($isAddError && $errors->has('book_id'))
                        <div class="invalid-feedback">{{ $errors->first('book_id') }}</div>
                    @endif
                </div>

                <div class="row g-2 mb-3">
                    <div class="col-md-7">
                        <label class="form-label small fw-semibold text-dark">
                            Awalan Kode <span class="badge bg-primary bg-opacity-10 text-primary ms-1" style="font-size: 0.68rem;">Otomatis</span>
                        </label>
                        <div class="locked-code-display">
                            <span id="bulkPrefixDisplay">-</span>
                            <i class="bi bi-lock-fill text-secondary small"></i>
                        </div>
                        <div class="form-text small" style="font-size: 0.72rem;">Otomatis dari Inisial Judul + 3 Digit Akhir ISBN</div>
                    </div>
                    <div class="col-md-5">
                        <label for="bulkCount" class="form-label small fw-semibold text-dark">Jumlah Unit <span class="text-danger">*</span></label>
                        <input type="text" name="jumlah_unit" id="bulkCount"
                               class="form-control {{ $isAddError && $errors->has('jumlah_unit') ? 'is-invalid' : '' }}"
                               value="{{ $isAddError ? old('jumlah_unit') : '5' }}">
                        @if ($isAddError && $errors->has('jumlah_unit'))
                            <div class="invalid-feedback">{{ $errors->first('jumlah_unit') }}</div>
                        @endif
                    </div>
                </div>

                <div class="preview-code-box d-flex align-items-center gap-2 mb-3">
                    <i class="bi bi-upc fs-5 text-primary"></i>
                    <div>
                        <div class="small text-muted" id="codePreviewInfo">Pratinjau Kode Otomatis:</div>
                        <strong id="codePreview" class="font-monospace">Pilih judul buku terlebih dahulu...</strong>
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Lokasi Rak</label>
                    <select name="rak_id" class="form-select {{ $isAddError && $errors->has('rak_id') ? 'is-invalid' : '' }}">
                        <option value="">-- Belum Ditempatkan --</option>
                        @foreach ($raks as $r)
                            <option value="{{ $r->id }}" {{ $isAddError && (string) old('rak_id') === (string) $r->id ? 'selected' : '' }}>
                                {{ $r->kode_rak }} - {{ $r->nama_rak }}
                            </option>
                        @endforeach
                    </select>
                    @if ($isAddError && $errors->has('rak_id'))
                        <div class="invalid-feedback">{{ $errors->first('rak_id') }}</div>
                    @endif
                </div>

                <div class="row g-2 mb-0">
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Kondisi Fisik <span class="text-danger">*</span></label>
                        <select name="book_condition" class="form-select {{ $isAddError && $errors->has('book_condition') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Kondisi --</option>
                            <option value="Baik" {{ ($isAddError ? old('book_condition') : 'Baik') === 'Baik' ? 'selected' : '' }}>Baik</option>
                            <option value="Rusak" {{ ($isAddError ? old('book_condition') : '') === 'Rusak' ? 'selected' : '' }}>Rusak</option>
                            <option value="Hilang" {{ ($isAddError ? old('book_condition') : '') === 'Hilang' ? 'selected' : '' }}>Hilang</option>
                        </select>
                        @if ($isAddError && $errors->has('book_condition'))
                            <div class="invalid-feedback">{{ $errors->first('book_condition') }}</div>
                        @endif
                    </div>
                    <div class="col-md-6">
                        <label class="form-label small fw-semibold text-dark">Status Awal <span class="text-danger">*</span></label>
                        <select name="status" class="form-select {{ $isAddError && $errors->has('status') ? 'is-invalid' : '' }}">
                            <option value="">-- Pilih Status --</option>
                            <option value="available" {{ ($isAddError ? old('status') : 'available') === 'available' ? 'selected' : '' }}>Available (Tersedia)</option>
                            <option value="maintenance" {{ ($isAddError ? old('status') : '') === 'maintenance' ? 'selected' : '' }}>Maintenance (Perawatan)</option>
                        </select>
                        @if ($isAddError && $errors->has('status'))
                            <div class="invalid-feedback">{{ $errors->first('status') }}</div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold shadow-sm">
                    <i class="bi bi-check2-all me-1"></i> Generate & Simpan
                </button>
            </div>
        </form>
    </div>
</div>

<script type="application/json" id="bookCodeMetaData">@json($bookCodeMeta ?? [])</script>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const metaEl = document.getElementById('bookCodeMetaData');
        const bookCodeMeta = metaEl ? JSON.parse(metaEl.textContent || '{}') : {};

        const bookSelect = document.getElementById('bulkBookId');
        const prefixDisplay = document.getElementById('bulkPrefixDisplay');
        const countInput = document.getElementById('bulkCount');
        const previewEl = document.getElementById('codePreview');
        const previewInfoEl = document.getElementById('codePreviewInfo');

        function pad3(n) {
            return String(n).padStart(3, '0');
        }

        function getLastNumberForPrefix(prefix) {
            let maxNum = 0;
            Object.values(bookCodeMeta).forEach(function (meta) {
                if (meta && meta.prefix === prefix && meta.last_number > maxNum) {
                    maxNum = meta.last_number;
                }
            });
            return maxNum;
        }

        function updatePreview() {
            const selectedBookId = bookSelect ? bookSelect.value : '';
            const count = Math.max(1, parseInt(countInput ? countInput.value : '1', 10) || 1);

            if (!selectedBookId || !bookCodeMeta[selectedBookId]) {
                if (prefixDisplay) prefixDisplay.textContent = '-';
                if (previewInfoEl) {
                    previewInfoEl.textContent = 'Pratinjau Kode Otomatis:';
                }
                if (previewEl) {
                    previewEl.textContent = 'Pilih judul buku terlebih dahulu...';
                }
                return;
            }

            const rawPrefix = bookCodeMeta[selectedBookId].prefix;
            if (prefixDisplay) prefixDisplay.textContent = rawPrefix;

            const lastNum = Math.max(
                getLastNumberForPrefix(rawPrefix),
                bookCodeMeta[selectedBookId].last_number
            );

            const start = lastNum + 1;
            const end = start + count - 1;

            if (previewInfoEl) {
                previewInfoEl.textContent = lastNum > 0
                    ? `Nomor terakhir (${rawPrefix}-${pad3(lastNum)}) — Otomatis lanjut:`
                    : 'Pratinjau Kode Otomatis (Mulai unit pertama):';
            }

            if (previewEl) {
                if (count === 1) {
                    previewEl.textContent = `${rawPrefix}-${pad3(start)} (1 unit)`;
                } else {
                    previewEl.textContent = `${rawPrefix}-${pad3(start)} s/d ${rawPrefix}-${pad3(end)} (${count} unit)`;
                }
            }
        }

        if (bookSelect) {
            bookSelect.addEventListener('change', updatePreview);
        }

        if (countInput) {
            countInput.addEventListener('input', updatePreview);
        }

        updatePreview();

        // Buka kembali modal secara otomatis jika terjadi error validasi dari controller
        document.querySelectorAll('.auto-open-modal').forEach(function (modalEl) {
            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });
    });
</script>
@endpush