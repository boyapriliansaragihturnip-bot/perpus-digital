@extends('layouts.app')

@section('title', 'Manajemen Penulis')
@section('page-title', 'Manajemen Data Penulis')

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

    .author-search-form {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .author-search-input-group {
        width: 240px;
    }

    .search-group .form-control {
        border-color: #cbd5e1;
        transition: var(--smooth-transition);
    }
    .search-group .form-control:focus {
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

    .btn-add-author {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .author-search-form {
            flex: 1 1 260px;
        }
        .author-search-input-group {
            width: auto;
            flex: 1;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .author-search-form,
        .btn-add-author {
            width: 100%;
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

    /* Avatar Inisial Penulis */
    .author-avatar {
        width: 36px;
        height: 36px;
        border-radius: 0.6rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Modal & Form */
    .modal-formal .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .form-control {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus {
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
        .author-avatar {
            width: 32px;
            height: 32px;
            font-size: 0.75rem;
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
                <i class="bi bi-pen-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Penulis Koleksi Buku</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $authors->total() }}</strong> penulis terdaftar</small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('authors.index') }}" method="GET" class="author-search-form search-group">
                <div class="input-group input-group-sm author-search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari nama penulis..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0;">
                </div>

                <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">Cari</button>
                @if ($search)
                    <a href="{{ route('authors.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Pencarian">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <span class="header-divider"></span>

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-author fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addAuthorModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Penulis
            </button>
        </div>
    </div>

    {{-- Tabel Data Penulis --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                    <th>Nama Penulis</th>
                    <th class="d-none d-md-table-cell">Ditambahkan Pada</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($authors as $index => $author)
                    @php
                        $inisial = collect(explode(' ', $author->nama_penulis))
                            ->filter()
                            ->map(fn($w) => mb_substr($w, 0, 1))
                            ->take(2)
                            ->implode('');
                    @endphp
                    <tr>
                        <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $authors->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <span class="author-avatar">{{ strtoupper($inisial ?: 'P') }}</span>
                                <div>
                                    <span class="fw-semibold text-dark d-block">{{ $author->nama_penulis }}</span>
                                    {{-- Info tanggal tampil ringkas di bawah nama saat dibuka di HP --}}
                                    <small class="text-muted d-md-none" style="font-size: 0.75rem;">
                                        {{ $author->created_at ? $author->created_at->format('d M Y') : '-' }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted small d-none d-md-table-cell">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ $author->created_at ? $author->created_at->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-column flex-md-row gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Edit Penulis"
                                        data-bs-toggle="modal" data-bs-target="#editAuthorModal{{ $author->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Hapus Penulis"
                                        data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                        data-action="{{ route('authors.destroy', $author->id) }}"
                                        data-message="Hapus penulis '{{ $author->nama_penulis }}'?">
                                    <i class="bi bi-trash"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-person-lines-fill text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Data Penulis</div>
                            <small class="d-block mb-3">
                                {{ $search ? 'Tidak ditemukan penulis yang sesuai dengan kata kunci "' . $search . '".' : 'Silakan tambahkan data penulis baru untuk melengkapi katalog buku.' }}
                            </small>
                            @if ($search)
                                <a href="{{ route('authors.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
                            @else
                                <button type="button" class="btn btn-primary btn-sm btn-smooth px-3"
                                        data-bs-toggle="modal" data-bs-target="#addAuthorModal">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Penulis
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($authors->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $authors->firstItem() }} - {{ $authors->lastItem() }} dari {{ $authors->total() }} penulis
            </small>
            <div>
                {{ $authors->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

{{-- Modal Edit Penulis (Validasi Penuh dari Controller) --}}
@foreach ($authors as $author)
@php
    $isEditError = old('_modal') === 'edit_' . $author->id;
@endphp
<div class="modal fade modal-formal auto-open-modal" id="editAuthorModal{{ $author->id }}" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isEditError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('authors.update', $author->id) }}" method="POST" class="modal-content" novalidate>
            @csrf
            @method('PUT')
            <div class="modal-header bg-light border-bottom py-3">
                <h5 class="modal-title fs-6 fw-bold text-dark">
                    <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Penulis
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="mb-0">
                    <label for="editAuthor{{ $author->id }}" class="form-label small fw-semibold text-dark">
                        Nama Penulis <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="editAuthor{{ $author->id }}" name="nama_penulis"
                           class="form-control {{ $isEditError && $errors->has('nama_penulis') ? 'is-invalid' : '' }}"
                           value="{{ $isEditError ? old('nama_penulis') : $author->nama_penulis }}">
                    @if ($isEditError && $errors->has('nama_penulis'))
                        <div class="invalid-feedback">{{ $errors->first('nama_penulis') }}</div>
                    @endif
                    <div class="form-text small">Maksimal 100 karakter.</div>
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

{{-- Modal Tambah Penulis (Validasi Penuh dari Controller) --}}
@php
    $isAddError = old('_modal') === 'add';
@endphp
<div class="modal fade modal-formal auto-open-modal" id="addAuthorModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('authors.store') }}" method="POST" class="modal-content" novalidate>
            @csrf
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-plus-circle-fill me-2"></i>Tambah Penulis Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="mb-0">
                    <label for="addAuthor" class="form-label small fw-semibold text-dark">
                        Nama Penulis <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="addAuthor" name="nama_penulis"
                           class="form-control {{ $isAddError && $errors->has('nama_penulis') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('nama_penulis') : '' }}"
                           placeholder="Contoh: Tere Liye">
                    @if ($isAddError && $errors->has('nama_penulis'))
                        <div class="invalid-feedback">{{ $errors->first('nama_penulis') }}</div>
                    @endif
                    <div class="form-text small">Masukkan nama lengkap penulis buku (maksimal 100 karakter).</div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold shadow-sm">
                    <i class="bi bi-check2-circle me-1"></i> Simpan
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
    });
</script>
@endpush