@extends('layouts.app')

@section('title', 'Manajemen Petugas')
@section('page-title', 'Manajemen Akun Petugas Perpustakaan')
@section('hide-global-errors', true)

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

    /* Toolbar Kanan Header */
    .header-actions-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .petugas-search-form {
        display: flex;
        align-items: center;
    }

    /* Kotak Live Search Modern & Menyatu Utuh */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 270px;
        height: 36px;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        padding: 0 0.65rem;
        gap: 0.45rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .live-search-box:hover {
        border-color: #94a3b8;
    }

    .live-search-box:focus-within {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    .live-search-box .search-prefix {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 0.88rem;
        flex-shrink: 0;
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
        font-size: 0.86rem;
        color: #1e293b;
        padding: 0;
    }

    .live-search-box .search-field::placeholder {
        color: #94a3b8;
    }

    .live-search-box .btn-clear-search {
        width: 22px;
        height: 22px;
        border: none;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        padding: 0;
        flex-shrink: 0;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .live-search-box .btn-clear-search:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }

    .header-divider {
        width: 1px;
        height: 24px;
        background-color: #cbd5e1;
        margin: 0 0.15rem;
    }

    .btn-add-petugas {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #petugasTableWrapper {
        transition: opacity 0.2s ease;
    }
    #petugasTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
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

    /* Avatar Inisial Petugas */
    .staff-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(30, 58, 138, 0.2);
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
    .status-active {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-suspended {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .status-inactive {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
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

    /* Modal Formal */
    .modal-content-formal {
        border-radius: 1rem;
        overflow: hidden;
    }
    .modal-header-formal {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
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

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .petugas-search-form {
            flex: 1 1 260px;
        }
        .live-search-box {
            width: 100%;
        }
        .header-divider {
            display: none;
        }
    }

    /* ==========================================================================
       MOBILE UI & UX ENHANCEMENT (< 768px)
       ========================================================================== */
    @media (max-width: 767.98px) {
        .formal-card-header {
            padding: 1rem !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.85rem !important;
        }

        .header-actions-toolbar {
            width: 100% !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.55rem !important;
        }

        .petugas-search-form {
            width: 100% !important;
        }

        .live-search-box {
            width: 100% !important;
            height: 38px !important;
        }

        .btn-add-petugas {
            width: 100% !important;
            height: 40px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 0.875rem !important;
        }

        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem !important;
        }
        .staff-avatar {
            width: 34px;
            height: 34px;
            font-size: 0.78rem;
        }
        .status-pill-sm {
            padding: 0.18rem 0.55rem;
            font-size: 0.7rem;
        }

        .table-formal tbody td:last-child {
            vertical-align: top !important;
            padding-top: 0.8rem !important;
            width: 92px !important;
        }
        .table-formal tbody td:last-child .action-btn-group {
            width: 100%;
            display: flex !important;
            flex-direction: column !important;
            gap: 0.35rem !important;
        }
        .table-formal tbody td:last-child .btn {
            width: 100%;
            padding: 0.32rem 0.5rem !important;
            font-size: 0.75rem !important;
            border-radius: 0.5rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.3rem;
        }

        #petugasTableWrapper > .bg-light.border-top {
            flex-direction: column !important;
            text-align: center !important;
            gap: 0.65rem !important;
        }
        .pagination {
            margin-bottom: 0 !important;
            justify-content: center !important;
            flex-wrap: wrap;
            gap: 0.2rem;
        }
        .page-link {
            padding: 0.35rem 0.65rem !important;
            font-size: 0.8rem !important;
            border-radius: 0.45rem !important;
        }

        .modal-dialog {
            margin: 0.75rem !important;
        }
        .modal-footer {
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 0.5rem !important;
        }
        .modal-footer .btn {
            flex: 1 1 50% !important;
            height: 40px !important;
        }
    }
</style>
@endpush

@section('content')
<div class="formal-card animate-section">
    {{-- Header Kartu & Live Search --}}
    <div class="formal-card-header d-flex flex-column flex-lg-row justify-content-between align-items-lg-center gap-3">
        {{-- Kiri: Ikon & Judul --}}
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-person-badge-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Akun Petugas Perpustakaan</h6>
                <small class="text-muted" id="petugasTotalInfo">
                    Total terdaftar: <strong>{{ $petugasList->total() }}</strong> akun petugas
                </small>
            </div>
        </div>

        {{-- Kanan: Live Search & Tombol Tambah --}}
        <div class="header-actions-toolbar">
            <form action="{{ route('petugas.index') }}" method="GET" id="petugasSearchForm" class="petugas-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="petugasSearchInput"
                           class="search-field"
                           placeholder="Ketik nama atau email petugas..."
                           value="{{ $search }}"
                           autocomplete="off">
                    <button type="button" id="btnClearSearch"
                            class="btn-clear-search {{ $search ? '' : 'd-none' }}"
                            title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </form>

            <span class="header-divider"></span>

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-petugas fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addPetugasModal">
                <i class="bi bi-person-plus-fill me-1"></i> Daftarkan Petugas Baru
            </button>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination (Diperbarui Otomatis Saat Pencarian) --}}
    <div id="petugasTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                        <th>Nama Lengkap Petugas</th>
                        <th class="d-none d-md-table-cell">Email Login</th>
                        <th class="d-none d-md-table-cell">Status Akun</th>
                        <th class="d-none d-lg-table-cell">Terdaftar Sejak</th>
                        <th class="text-end" style="width: 130px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($petugasList as $index => $ptg)
                        <tr>
                            <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $petugasList->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-start align-items-md-center gap-2 gap-md-3">
                                    <span class="staff-avatar d-none d-sm-inline-flex">
                                        {{ strtoupper(mb_substr($ptg->nama_lengkap, 0, 1)) }}
                                    </span>
                                    <div class="w-100">
                                        <div class="fw-semibold text-dark">{{ $ptg->nama_lengkap }}</div>
                                        <small class="text-muted d-none d-md-block">Staf Perpustakaan</small>

                                        {{-- Ringkasan Email, Status & Tgl Terdaftar khusus tampilan HP (< 768px) --}}
                                        <div class="small text-muted text-break d-md-none mt-1">
                                            <i class="bi bi-envelope me-1 text-primary"></i>{{ $ptg->email }}
                                        </div>
                                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                            @if ($ptg->status === 'active')
                                                <span class="status-pill status-pill-sm status-active">
                                                    <i class="bi bi-check-circle-fill"></i> Active
                                                </span>
                                            @elseif ($ptg->status === 'suspended')
                                                <span class="status-pill status-pill-sm status-suspended">
                                                    <i class="bi bi-slash-circle-fill"></i> Suspended
                                                </span>
                                            @else
                                                <span class="status-pill status-pill-sm status-inactive">
                                                    <i class="bi bi-dash-circle-fill"></i> Inactive
                                                </span>
                                            @endif

                                            @if ($ptg->created_at)
                                                <span class="text-muted" style="font-size: 0.72rem;">
                                                    <i class="bi bi-calendar3 me-1"></i>{{ $ptg->created_at->format('d M Y') }}
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span class="text-secondary">
                                    <i class="bi bi-envelope me-1 text-primary"></i>{{ $ptg->email }}
                                </span>
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if ($ptg->status === 'active')
                                    <span class="status-pill status-active">
                                        <i class="bi bi-check-circle-fill"></i> Active
                                    </span>
                                @elseif ($ptg->status === 'suspended')
                                    <span class="status-pill status-suspended">
                                        <i class="bi bi-slash-circle-fill"></i> Suspended
                                    </span>
                                @else
                                    <span class="status-pill status-inactive">
                                        <i class="bi bi-dash-circle-fill"></i> Inactive
                                    </span>
                                @endif
                            </td>
                            <td class="small text-muted d-none d-lg-table-cell">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $ptg->created_at ? $ptg->created_at->format('d M Y') : '-' }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 action-btn-group">
                                    <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-smooth"
                                            title="Edit Akun Petugas"
                                            data-bs-toggle="modal" data-bs-target="#editPetugasModal{{ $ptg->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-md-none">Edit</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete"
                                            title="Hapus Akun Petugas"
                                            data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                            data-action="{{ route('petugas.destroy', $ptg->id) }}"
                                            data-message="Hapus akun petugas '{{ $ptg->nama_lengkap }}'?">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-md-none">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-people text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Akun Petugas</div>
                                <small class="d-block mb-3">
                                    {{ $search ? 'Tidak ditemukan petugas dengan kata kunci "' . $search . '".' : 'Belum ada akun petugas perpustakaan yang didaftarkan.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($petugasList->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $petugasList->firstItem() }} - {{ $petugasList->lastItem() }} dari {{ $petugasList->total() }} akun
                </small>
                <div>
                    {{ $petugasList->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Kontainer Modal Edit Petugas (Validasi Server-Side Penuh) --}}
<div id="petugasEditModalsContainer">
    @foreach ($petugasList as $ptg)
    @php
        $isEditError = old('_modal') === 'edit_' . $ptg->id;
    @endphp
    <div class="modal fade auto-focus-modal" id="editPetugasModal{{ $ptg->id }}" tabindex="-1" aria-hidden="true"
         data-auto-open="{{ $isEditError ? '1' : '0' }}">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('petugas.update', $ptg->id) }}" method="POST"
                  class="modal-content modal-content-formal border-0 shadow-lg" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-header modal-header-formal text-white py-3">
                    <h5 class="modal-title fs-6 fw-bold">
                        <i class="bi bi-person-gear me-2"></i>Edit Akun Petugas
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-3 p-sm-4 bg-white">
                    <div class="mb-3">
                        <label for="edit_nama_{{ $ptg->id }}" class="form-label small fw-semibold text-dark">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="edit_nama_{{ $ptg->id }}" name="nama_lengkap"
                               class="form-control {{ $isEditError && $errors->has('nama_lengkap') ? 'is-invalid' : '' }}"
                               value="{{ $isEditError ? old('nama_lengkap') : $ptg->nama_lengkap }}">
                        @if ($isEditError && $errors->has('nama_lengkap'))
                            <div class="invalid-feedback">{{ $errors->first('nama_lengkap') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="edit_email_{{ $ptg->id }}" class="form-label small fw-semibold text-dark">
                            Email Login <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="edit_email_{{ $ptg->id }}" name="email"
                               class="form-control {{ $isEditError && $errors->has('email') ? 'is-invalid' : '' }}"
                               value="{{ $isEditError ? old('email') : $ptg->email }}">
                        @if ($isEditError && $errors->has('email'))
                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="edit_pass_{{ $ptg->id }}" class="form-label small fw-semibold text-dark">
                            Password Baru <span class="text-muted fw-normal">(Kosongkan jika tidak diubah)</span>
                        </label>
                        <div class="input-group">
                            <input type="password" id="edit_pass_{{ $ptg->id }}" name="password"
                                   class="form-control {{ $isEditError && $errors->has('password') ? 'is-invalid' : '' }}"
                                   placeholder="Minimal 6 karakter" autocomplete="new-password">
                            <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#edit_pass_{{ $ptg->id }}" title="Tampilkan/Sembunyikan Password">
                                <i class="bi bi-eye"></i>
                            </button>
                            @if ($isEditError && $errors->has('password'))
                                <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="mb-0">
                        <label for="edit_status_{{ $ptg->id }}" class="form-label small fw-semibold text-dark">
                            Status Akun <span class="text-danger">*</span>
                        </label>
                        @php
                            $selectedEditStatus = $isEditError ? old('status') : $ptg->status;
                        @endphp
                        <select id="edit_status_{{ $ptg->id }}" name="status"
                                class="form-select {{ $isEditError && $errors->has('status') ? 'is-invalid' : '' }}">
                            <option value="active" {{ $selectedEditStatus == 'active' ? 'selected' : '' }}>Active (Aktif)</option>
                            <option value="inactive" {{ $selectedEditStatus == 'inactive' ? 'selected' : '' }}>Inactive (Nonaktif)</option>
                            <option value="suspended" {{ $selectedEditStatus == 'suspended' ? 'selected' : '' }}>Suspended (Ditangguhkan)</option>
                        </select>
                        @if ($isEditError && $errors->has('status'))
                            <div class="invalid-feedback">{{ $errors->first('status') }}</div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 px-3 px-sm-4 py-3">
                    <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- Modal Tambah Petugas oleh Admin (Validasi Server-Side Penuh) --}}
@php
    $isAddError = old('_modal') === 'add';
@endphp
<div class="modal fade auto-focus-modal" id="addPetugasModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('petugas.store') }}" method="POST"
              class="modal-content modal-content-formal border-0 shadow-lg" novalidate>
            @csrf
            <div class="modal-header modal-header-formal text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-person-plus-fill me-2"></i>Daftarkan Petugas Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-3 p-sm-4 bg-white">
                <div class="mb-3">
                    <label for="add_nama" class="form-label small fw-semibold text-dark">
                        Nama Lengkap Petugas <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="add_nama" name="nama_lengkap"
                           class="form-control {{ $isAddError && $errors->has('nama_lengkap') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('nama_lengkap') : '' }}" placeholder="Contoh: Budi Santoso, S.I.Pust.">
                    @if ($isAddError && $errors->has('nama_lengkap'))
                        <div class="invalid-feedback">{{ $errors->first('nama_lengkap') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="add_email" class="form-label small fw-semibold text-dark">
                        Email Login <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="add_email" name="email"
                           class="form-control {{ $isAddError && $errors->has('email') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('email') : '' }}" placeholder="petugas@perpustakaan.ac.id">
                    @if ($isAddError && $errors->has('email'))
                        <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="add_pass" class="form-label small fw-semibold text-dark">
                        Password <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <input type="password" id="add_pass" name="password"
                               class="form-control {{ $isAddError && $errors->has('password') ? 'is-invalid' : '' }}"
                               placeholder="Minimal 6 karakter" autocomplete="new-password">
                        <button type="button" class="btn btn-outline-secondary toggle-password" data-target="#add_pass" title="Tampilkan/Sembunyikan Password">
                            <i class="bi bi-eye"></i>
                        </button>
                        @if ($isAddError && $errors->has('password'))
                            <div class="invalid-feedback">{{ $errors->first('password') }}</div>
                        @endif
                    </div>
                </div>

                <div class="mb-0">
                    <label for="add_status" class="form-label small fw-semibold text-dark">
                        Status Awal <span class="text-danger">*</span>
                    </label>
                    <select id="add_status" name="status"
                            class="form-select {{ $isAddError && $errors->has('status') ? 'is-invalid' : '' }}">
                        <option value="active" {{ ($isAddError ? old('status', 'active') : 'active') == 'active' ? 'selected' : '' }}>Active (Aktif)</option>
                        <option value="inactive" {{ ($isAddError ? old('status') : '') == 'inactive' ? 'selected' : '' }}>Inactive (Nonaktif)</option>
                    </select>
                    @if ($isAddError && $errors->has('status'))
                        <div class="invalid-feedback">{{ $errors->first('status') }}</div>
                    @endif
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-3 px-sm-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Akun Petugas
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Auto-open modal jika terjadi error validasi dari controller
        document.querySelectorAll('.auto-focus-modal').forEach(function (modalEl) {
            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });

        // 2. Auto-focus & Toggle Password dengan Event Delegation (tetap aktif setelah AJAX Live Search)
        document.addEventListener('shown.bs.modal', function (e) {
            const modalEl = e.target;
            if (modalEl && modalEl.classList.contains('auto-focus-modal')) {
                const input = modalEl.querySelector('input[type="text"]');
                if (input) {
                    input.focus();
                    const val = input.value;
                    input.value = '';
                    input.value = val;
                }
            }
        });

        document.addEventListener('click', function (e) {
            const toggleBtn = e.target.closest('.toggle-password');
            if (toggleBtn) {
                const targetInput = document.querySelector(toggleBtn.getAttribute('data-target'));
                const icon = toggleBtn.querySelector('i');
                if (!targetInput) return;

                if (targetInput.type === 'password') {
                    targetInput.type = 'text';
                    icon.classList.remove('bi-eye');
                    icon.classList.add('bi-eye-slash');
                } else {
                    targetInput.type = 'password';
                    icon.classList.remove('bi-eye-slash');
                    icon.classList.add('bi-eye');
                }
                return;
            }

            const pageLink = e.target.closest('#petugasTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchPetugas(pageLink.getAttribute('href'));
                return;
            }

            if (e.target.closest('.btn-reset-live')) {
                searchInput.value = '';
                searchInput.focus();
                triggerLiveSearch();
            }
        });

        // 3. Live Search & AJAX Pagination
        const searchForm = document.getElementById('petugasSearchForm');
        const searchInput = document.getElementById('petugasSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('petugasTableWrapper');
        const modalsContainer = document.getElementById('petugasEditModalsContainer');
        const totalInfo = document.getElementById('petugasTotalInfo');
        const searchIcon = document.getElementById('searchIcon');
        const searchSpinner = document.getElementById('searchSpinner');

        let debounceTimer = null;
        let currentController = null;

        function setLoading(loading) {
            if (loading) {
                tableWrapper.classList.add('is-loading');
                searchIcon.classList.add('d-none');
                searchSpinner.classList.remove('d-none');
            } else {
                tableWrapper.classList.remove('is-loading');
                searchIcon.classList.remove('d-none');
                searchSpinner.classList.add('d-none');
            }
        }

        function fetchPetugas(url) {
            if (currentController) {
                currentController.abort();
            }
            currentController = new AbortController();
            setLoading(true);

            fetch(url, {
                signal: currentController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function (response) {
                return response.text();
            })
            .then(function (html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newTableWrapper = doc.getElementById('petugasTableWrapper');
                const newModalsContainer = doc.getElementById('petugasEditModalsContainer');
                const newTotalInfo = doc.getElementById('petugasTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                }
                if (newModalsContainer && modalsContainer) {
                    modalsContainer.innerHTML = newModalsContainer.innerHTML;
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                window.history.replaceState({}, '', url);
            })
            .catch(function (err) {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat hasil pencarian petugas:', err);
                }
            })
            .finally(function () {
                setLoading(false);
            });
        }

        function triggerLiveSearch() {
            const keyword = searchInput ? searchInput.value.trim() : '';
            if (btnClear) {
                btnClear.classList.toggle('d-none', keyword === '');
            }

            const baseUrl = searchForm.getAttribute('action');
            const url = new URL(baseUrl, window.location.origin);
            if (keyword !== '') {
                url.searchParams.set('search', keyword);
            }
            fetchPetugas(url.toString());
        }

        if (searchInput && searchForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(triggerLiveSearch, 350);
            });

            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                triggerLiveSearch();
            });
        }

        if (btnClear) {
            btnClear.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.focus();
                triggerLiveSearch();
            });
        }
    });
</script>
@endpush