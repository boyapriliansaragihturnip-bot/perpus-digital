@extends('layouts.app')

@section('title', 'Manajemen Penerbit')
@section('page-title', 'Manajemen Data Penerbit')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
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

    .publisher-search-form {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .publisher-search-input-group {
        width: 240px;
    }

    .search-group .form-control {
        border-color: #cbd5e1;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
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

    .btn-add-publisher {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .publisher-search-form {
            flex: 1 1 260px;
        }
        .publisher-search-input-group {
            width: auto;
            flex: 1;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .publisher-search-form,
        .btn-add-publisher {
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
        padding: 0.9rem 1.35rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.95rem 1.35rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.92rem;
    }
    .table-formal tbody tr {
        transition: background-color 0.18s ease;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    /* Avatar Inisial Penerbit */
    .publisher-avatar {
        width: 34px;
        height: 34px;
        border-radius: 0.55rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Tombol Smooth */
    .btn-smooth {
        border-radius: 0.6rem;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        font-weight: 500;
    }
    .btn-smooth:hover {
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
    .modal-content-formal .form-control {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .modal-content-formal .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Animasi Masuk Ringan (Fade-in saja tanpa pergeseran fisik) */
    @keyframes fadeInSoft {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .animate-section {
        animation: fadeInSoft 0.25s ease forwards;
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
        .publisher-avatar {
            width: 32px;
            height: 32px;
            font-size: 0.8rem;
        }
    }
</style>
@endpush

@section('content')
<div class="formal-card animate-section">
    {{-- Header Kartu: Judul Bagian, Pencarian, & Tombol Tambah --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-building"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Master Penerbit</h6>
                <small class="text-muted">Total terdaftar: <strong>{{ $publishers->total() }}</strong> penerbit</small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('publishers.index') }}" method="GET" class="publisher-search-form search-group">
                <div class="input-group input-group-sm publisher-search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari nama penerbit..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0;">
                </div>

                <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">Cari</button>
                @if ($search)
                    <a href="{{ route('publishers.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Pencarian">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <span class="header-divider"></span>

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-publisher fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addPublisherModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Penerbit
            </button>
        </div>
    </div>

    {{-- Tabel Data Penerbit --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                    <th>Nama Penerbit</th>
                    <th class="d-none d-md-table-cell">Ditambahkan Pada</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($publishers as $index => $publisher)
                    <tr>
                        <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $publishers->firstItem() + $index }}</td>
                        <td>
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <span class="publisher-avatar">
                                    {{ strtoupper(mb_substr($publisher->nama_penerbit, 0, 1)) }}
                                </span>
                                <div>
                                    <span class="fw-semibold text-dark d-block">{{ $publisher->nama_penerbit }}</span>
                                    {{-- Info tanggal tampil ringkas di bawah nama saat dibuka di HP --}}
                                    <small class="text-muted d-md-none" style="font-size: 0.75rem;">
                                        {{ $publisher->created_at ? $publisher->created_at->format('d M Y') : '-' }}
                                    </small>
                                </div>
                            </div>
                        </td>
                        <td class="text-muted small d-none d-md-table-cell">
                            <i class="bi bi-clock me-1"></i>
                            {{ $publisher->created_at ? $publisher->created_at->format('d M Y, H:i') : '-' }}
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-column flex-md-row gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Edit Penerbit"
                                        data-bs-toggle="modal" data-bs-target="#editPublisherModal{{ $publisher->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Hapus Penerbit"
                                        data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                        data-action="{{ route('publishers.destroy', $publisher->id) }}"
                                        data-message="Hapus penerbit '{{ $publisher->nama_penerbit }}'?">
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
                                <i class="bi bi-building-x text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Data Penerbit</div>
                            <small class="d-block mb-3">
                                {{ $search ? 'Tidak ditemukan penerbit dengan kata kunci "' . $search . '".' : 'Silakan tambahkan data penerbit baru untuk koleksi buku.' }}
                            </small>
                            @if ($search)
                                <a href="{{ route('publishers.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
                            @else
                                <button type="button" class="btn btn-primary btn-sm btn-smooth px-3"
                                        data-bs-toggle="modal" data-bs-target="#addPublisherModal">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Penerbit
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($publishers->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $publishers->firstItem() }} - {{ $publishers->lastItem() }} dari {{ $publishers->total() }} data
            </small>
            <div>
                {{ $publishers->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

{{-- Modal Edit Penerbit (Validasi Server-Side Penuh) --}}
@foreach ($publishers as $publisher)
    @php
        $isEditError = old('_modal') === 'edit_' . $publisher->id;
    @endphp
    <div class="modal fade auto-focus-modal" id="editPublisherModal{{ $publisher->id }}" tabindex="-1" aria-hidden="true"
         data-auto-open="{{ $isEditError ? '1' : '0' }}">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('publishers.update', $publisher->id) }}" method="POST"
                  class="modal-content modal-content-formal border-0 shadow-lg" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-header modal-header-formal text-white py-3">
                    <h5 class="modal-title fs-6 fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>Edit Data Penerbit
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="mb-2">
                        <label for="edit_nama_penerbit_{{ $publisher->id }}" class="form-label small fw-semibold text-dark">
                            Nama Penerbit <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="edit_nama_penerbit_{{ $publisher->id }}" name="nama_penerbit"
                               class="form-control {{ $isEditError && $errors->has('nama_penerbit') ? 'is-invalid' : '' }}"
                               value="{{ $isEditError ? old('nama_penerbit') : $publisher->nama_penerbit }}">
                        @if ($isEditError && $errors->has('nama_penerbit'))
                            <div class="invalid-feedback">{{ $errors->first('nama_penerbit') }}</div>
                        @endif
                        <div class="form-text small">Maksimal 100 karakter. Pastikan nama penerbit belum terdaftar.</div>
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

{{-- Modal Tambah Penerbit (Validasi Server-Side Penuh) --}}
@php
    $isAddError = old('_modal') === 'add';
@endphp
<div class="modal fade auto-focus-modal" id="addPublisherModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('publishers.store') }}" method="POST"
              class="modal-content modal-content-formal border-0 shadow-lg" novalidate>
            @csrf
            <div class="modal-header modal-header-formal text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-building-add me-2"></i>Tambah Penerbit Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="mb-2">
                    <label for="add_nama_penerbit" class="form-label small fw-semibold text-dark">
                        Nama Penerbit <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="add_nama_penerbit" name="nama_penerbit"
                           class="form-control {{ $isAddError && $errors->has('nama_penerbit') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('nama_penerbit') : '' }}"
                           placeholder="Contoh: Gramedia Pustaka Utama">
                    @if ($isAddError && $errors->has('nama_penerbit'))
                        <div class="invalid-feedback">{{ $errors->first('nama_penerbit') }}</div>
                    @endif
                    <div class="form-text small">Masukkan nama resmi penerbit buku (maksimal 100 karakter dan belum terdaftar).</div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Penerbit
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.auto-focus-modal').forEach(function (modalEl) {
            modalEl.addEventListener('shown.bs.modal', function () {
                const input = modalEl.querySelector('input[type="text"]');
                if (input) {
                    input.focus();
                    const val = input.value;
                    input.value = '';
                    input.value = val;
                }
            });

            // Buka kembali modal secara otomatis jika terjadi error validasi dari controller
            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });
    });
</script>
@endpush