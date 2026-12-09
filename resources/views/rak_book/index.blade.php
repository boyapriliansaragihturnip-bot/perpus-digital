@extends('layouts.app')

@section('title', 'Manajemen Rak Buku')
@section('page-title', 'Manajemen Rak Penyimpanan Buku')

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

    .rak-search-form {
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

    .btn-add-rak {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #rakTableWrapper {
        transition: opacity 0.2s ease;
    }
    #rakTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .rak-search-form {
            flex: 1 1 260px;
        }
        .live-search-box {
            width: 100%;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .rak-search-form,
        .btn-add-rak {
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
        transition: background-color 0.18s ease;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badge Kode Rak & Eksemplar */
    .rak-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #0f172a;
        color: #ffffff;
        padding: 0.32rem 0.65rem;
        border-radius: 0.45rem;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.4px;
        display: inline-block;
    }

    .exemplar-pill {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.3rem 0.7rem;
        border-radius: 2rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Prefix RAK- Otomatis pada Input Modal */
    .rak-prefix-addon {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #0f172a;
        color: #ffffff;
        border-color: #0f172a;
        font-weight: 700;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border-radius: 0.6rem 0 0 0.6rem !important;
        padding-left: 0.75rem;
        padding-right: 0.75rem;
    }
    .rak-suffix-input {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-weight: 700;
        letter-spacing: 0.5px;
        border-radius: 0 0.6rem 0.6rem 0 !important;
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

    /* Animasi Masuk Ringan */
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
        .rak-code-badge-sm {
            padding: 0.16rem 0.45rem;
            font-size: 0.72rem;
            border-radius: 0.35rem;
        }
        .exemplar-pill-sm {
            padding: 0.16rem 0.5rem;
            font-size: 0.72rem;
        }
    }
</style>
@endpush

@section('content')
<div class="formal-card animate-section">
    {{-- Header Kartu & Live Search --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-bookshelf"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Rak Penyimpanan Buku</h6>
                <small class="text-muted" id="rakTotalInfo">
                    Total terdaftar: <strong>{{ $raks->total() }}</strong> unit rak
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('rak.index') }}" method="GET" id="rakSearchForm" class="rak-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="rakSearchInput"
                           class="search-field"
                           placeholder="Ketik kode, nama rak, lokasi..."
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

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-rak fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addRakModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Rak Buku
            </button>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination (Diperbarui Otomatis Saat Pencarian) --}}
    <div id="rakTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                        <th class="d-none d-md-table-cell" style="width: 140px;">Kode Rak</th>
                        <th>Nama Rak</th>
                        <th class="d-none d-md-table-cell">Lokasi Fisik</th>
                        <th class="d-none d-lg-table-cell">Kapasitas Terisi</th>
                        <th class="d-none d-xl-table-cell">Keterangan</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($raks as $index => $rak)
                        <tr>
                            <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $raks->firstItem() + $index }}</td>
                            <td class="d-none d-md-table-cell"><span class="rak-code-badge">{{ $rak->kode_rak }}</span></td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $rak->nama_rak }}</div>

                                {{-- Ringkasan Kode Rak, Lokasi & Eksemplar khusus tampilan HP (< 768px) --}}
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                    <span class="rak-code-badge rak-code-badge-sm">{{ $rak->kode_rak }}</span>
                                    <span class="exemplar-pill exemplar-pill-sm">
                                        <i class="bi bi-book-half"></i> {{ $rak->exemplars_count }} Eksemplar
                                    </span>
                                    @if ($rak->lokasi)
                                        <small class="text-secondary d-block w-100 mt-1" style="font-size: 0.75rem;">
                                            <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $rak->lokasi }}
                                        </small>
                                    @endif
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if ($rak->lokasi)
                                    <span class="text-secondary">
                                        <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $rak->lokasi }}
                                    </span>
                                @else
                                    <span class="text-muted fst-italic">-</span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="exemplar-pill">
                                    <i class="bi bi-book-half"></i> {{ $rak->exemplars_count }} Eksemplar
                                </span>
                            </td>
                            <td class="small text-muted d-none d-xl-table-cell" style="max-width: 240px;">
                                {{ \Illuminate\Support\Str::limit($rak->keterangan ?: '-', 65) }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-column flex-md-row gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                            title="Edit Rak"
                                            data-bs-toggle="modal" data-bs-target="#editRakModal{{ $rak->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1"
                                            title="Hapus Rak"
                                            data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                            data-action="{{ route('rak.destroy', $rak->id) }}"
                                            data-message="Hapus rak '{{ $rak->kode_rak }} - {{ $rak->nama_rak }}'?">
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
                                    <i class="bi bi-bookshelf text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Data Rak Buku</div>
                                <small class="d-block mb-3">
                                    {{ $search ? 'Tidak ditemukan rak dengan kata kunci "' . $search . '".' : 'Silakan tambahkan rak penyimpanan untuk mengelompokkan posisi fisik buku.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
                                @else
                                    <button type="button" class="btn btn-primary btn-sm btn-smooth px-3"
                                            data-bs-toggle="modal" data-bs-target="#addRakModal">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Rak Buku
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($raks->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $raks->firstItem() }} - {{ $raks->lastItem() }} dari {{ $raks->total() }} data
                </small>
                <div>
                    {{ $raks->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Kontainer Modal Edit Rak --}}
<div id="rakEditModalsContainer">
    @foreach ($raks as $rak)
        @php
            $isEditError = old('_modal') === 'edit_' . $rak->id;
            $rawEditKode = $isEditError ? old('kode_rak') : $rak->kode_rak;
            $editSuffix = preg_replace('/^RAK-?/i', '', (string) $rawEditKode);
        @endphp
        <div class="modal fade auto-focus-modal auto-open-modal" id="editRakModal{{ $rak->id }}" tabindex="-1" aria-hidden="true"
             data-auto-open="{{ $isEditError ? '1' : '0' }}">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('rak.update', $rak->id) }}" method="POST" class="modal-content modal-content-formal border-0 shadow-lg rak-prefix-form" novalidate>
                    @csrf
                    @method('PUT')
                    <div class="modal-header modal-header-formal text-white py-3">
                        <h5 class="modal-title fs-6 fw-bold">
                            <i class="bi bi-pencil-square me-2"></i>Edit Rak Penyimpanan
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-md-5">
                                <label for="edit_kode_suffix_{{ $rak->id }}" class="form-label small fw-semibold text-dark">
                                    Kode Rak <span class="text-danger">*</span>
                                </label>
                                <div class="input-group has-validation">
                                    <span class="input-group-text rak-prefix-addon">RAK-</span>
                                    <input type="text" id="edit_kode_suffix_{{ $rak->id }}"
                                           class="form-control rak-suffix-input uppercase-input {{ $isEditError && $errors->has('kode_rak') ? 'is-invalid' : '' }}"
                                           value="{{ $editSuffix }}"
                                           placeholder="B01" maxlength="46" required>
                                    <input type="hidden" name="kode_rak" class="rak-full-code"
                                           value="{{ $editSuffix !== '' ? 'RAK-' . strtoupper($editSuffix) : '' }}">
                                    @if ($isEditError && $errors->has('kode_rak'))
                                        <div class="invalid-feedback">{{ $errors->first('kode_rak') }}</div>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-7">
                                <label for="edit_nama_rak_{{ $rak->id }}" class="form-label small fw-semibold text-dark">
                                    Nama Rak <span class="text-danger">*</span>
                                </label>
                                <input type="text" id="edit_nama_rak_{{ $rak->id }}" name="nama_rak"
                                       class="form-control {{ $isEditError && $errors->has('nama_rak') ? 'is-invalid' : '' }}"
                                       value="{{ $isEditError ? old('nama_rak') : $rak->nama_rak }}"
                                       maxlength="100" required>
                                @if ($isEditError && $errors->has('nama_rak'))
                                    <div class="invalid-feedback">{{ $errors->first('nama_rak') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label for="edit_lokasi_{{ $rak->id }}" class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                            <input type="text" id="edit_lokasi_{{ $rak->id }}" name="lokasi"
                                   class="form-control {{ $isEditError && $errors->has('lokasi') ? 'is-invalid' : '' }}"
                                   value="{{ $isEditError ? old('lokasi') : $rak->lokasi }}"
                                   placeholder="Contoh: Lantai 1 - Sayap Timur" maxlength="100">
                            @if ($isEditError && $errors->has('lokasi'))
                                <div class="invalid-feedback">{{ $errors->first('lokasi') }}</div>
                            @endif
                        </div>

                        <div class="mb-0">
                            <label for="edit_keterangan_{{ $rak->id }}" class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                            <textarea id="edit_keterangan_{{ $rak->id }}" name="keterangan" rows="2"
                                      class="form-control {{ $isEditError && $errors->has('keterangan') ? 'is-invalid' : '' }}"
                                      placeholder="Catatan isi koleksi atau kapasitas rak...">{{ $isEditError ? old('keterangan') : $rak->keterangan }}</textarea>
                            @if ($isEditError && $errors->has('keterangan'))
                                <div class="invalid-feedback">{{ $errors->first('keterangan') }}</div>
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
</div>

{{-- Modal Tambah Rak --}}
@php
    $isAddError = old('_modal') === 'add';
    $addSuffix = $isAddError ? preg_replace('/^RAK-?/i', '', (string) old('kode_rak')) : '';
@endphp
<div class="modal fade auto-focus-modal auto-open-modal" id="addRakModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('rak.store') }}" method="POST" class="modal-content modal-content-formal border-0 shadow-lg rak-prefix-form" novalidate>
            @csrf
            <div class="modal-header modal-header-formal text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-plus-square-fill me-2"></i>Tambah Rak Buku Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label for="add_kode_suffix" class="form-label small fw-semibold text-dark">
                            Kode Rak <span class="text-danger">*</span>
                        </label>
                        <div class="input-group has-validation">
                            <span class="input-group-text rak-prefix-addon">RAK-</span>
                            <input type="text" id="add_kode_suffix"
                                   class="form-control rak-suffix-input uppercase-input {{ $isAddError && $errors->has('kode_rak') ? 'is-invalid' : '' }}"
                                   value="{{ $addSuffix }}" placeholder="B01" maxlength="46" required>
                            <input type="hidden" name="kode_rak" class="rak-full-code"
                                   value="{{ $addSuffix !== '' ? 'RAK-' . strtoupper($addSuffix) : '' }}">
                            @if ($isAddError && $errors->has('kode_rak'))
                                <div class="invalid-feedback">{{ $errors->first('kode_rak') }}</div>
                            @endif
                        </div>
                        <div class="form-text small">Awalan <strong>RAK-</strong> otomatis, isi lanjutannya (mis. <strong>B01</strong>).</div>
                    </div>
                    <div class="col-md-7">
                        <label for="add_nama_rak" class="form-label small fw-semibold text-dark">
                            Nama Rak <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="add_nama_rak" name="nama_rak"
                               class="form-control {{ $isAddError && $errors->has('nama_rak') ? 'is-invalid' : '' }}"
                               value="{{ $isAddError ? old('nama_rak') : '' }}" placeholder="Rak Komputer & Teknologi" maxlength="100" required>
                        @if ($isAddError && $errors->has('nama_rak'))
                            <div class="invalid-feedback">{{ $errors->first('nama_rak') }}</div>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label for="add_lokasi" class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                    <input type="text" id="add_lokasi" name="lokasi"
                           class="form-control {{ $isAddError && $errors->has('lokasi') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('lokasi') : '' }}" placeholder="Contoh: Lantai 1 - Ruang Utama" maxlength="100">
                    @if ($isAddError && $errors->has('lokasi'))
                        <div class="invalid-feedback">{{ $errors->first('lokasi') }}</div>
                    @endif
                </div>

                <div class="mb-0">
                    <label for="add_keterangan" class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                    <textarea id="add_keterangan" name="keterangan" rows="2"
                              class="form-control {{ $isAddError && $errors->has('keterangan') ? 'is-invalid' : '' }}"
                              placeholder="Catatan jenis buku yang ditempatkan di rak ini...">{{ $isAddError ? old('keterangan') : '' }}</textarea>
                    @if ($isAddError && $errors->has('keterangan'))
                        <div class="invalid-feedback">{{ $errors->first('keterangan') }}</div>
                    @endif
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Rak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Buka kembali modal secara otomatis jika terjadi error validasi
        document.querySelectorAll('.auto-open-modal').forEach(function (modalEl) {
            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });

        // 2. Helper inisialisasi sinkronisasi prefix RAK- (juga dipanggil ulang setelah AJAX live search)
        function initRakPrefixForms(scope) {
            (scope || document).querySelectorAll('.rak-prefix-form').forEach(function (formEl) {
                const suffixInput = formEl.querySelector('.rak-suffix-input');
                const fullCodeInput = formEl.querySelector('.rak-full-code');

                function syncRakCode() {
                    if (!suffixInput || !fullCodeInput) return;
                    let cleaned = suffixInput.value.toUpperCase().replace(/^RAK-?/i, '').replace(/\s+/g, '');
                    suffixInput.value = cleaned;
                    fullCodeInput.value = cleaned !== '' ? 'RAK-' + cleaned : '';
                }

                if (suffixInput && !suffixInput.dataset.bound) {
                    suffixInput.dataset.bound = '1';
                    suffixInput.addEventListener('input', syncRakCode);
                    formEl.addEventListener('submit', syncRakCode);
                    syncRakCode();
                }
            });
        }

        initRakPrefixForms(document);

        // Otomatis fokus ke kolom kode lanjutan saat modal terbuka (Event Delegation)
        document.addEventListener('shown.bs.modal', function (e) {
            const modalEl = e.target;
            if (modalEl && modalEl.classList.contains('auto-focus-modal')) {
                const input = modalEl.querySelector('.rak-suffix-input');
                if (input) {
                    input.focus();
                    const val = input.value;
                    input.value = '';
                    input.value = val;
                }
            }
        });

        // 3. Live Search & AJAX Pagination
        const searchForm = document.getElementById('rakSearchForm');
        const searchInput = document.getElementById('rakSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('rakTableWrapper');
        const modalsContainer = document.getElementById('rakEditModalsContainer');
        const totalInfo = document.getElementById('rakTotalInfo');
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

        function fetchRaks(url) {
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

                const newTableWrapper = doc.getElementById('rakTableWrapper');
                const newModalsContainer = doc.getElementById('rakEditModalsContainer');
                const newTotalInfo = doc.getElementById('rakTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                }
                if (newModalsContainer && modalsContainer) {
                    modalsContainer.innerHTML = newModalsContainer.innerHTML;
                    initRakPrefixForms(modalsContainer);
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                window.history.replaceState({}, '', url);
            })
            .catch(function (err) {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat hasil pencarian rak:', err);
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
            fetchRaks(url.toString());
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

        document.addEventListener('click', function (e) {
            const pageLink = e.target.closest('#rakTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchRaks(pageLink.getAttribute('href'));
                return;
            }

            if (e.target.closest('.btn-reset-live')) {
                searchInput.value = '';
                searchInput.focus();
                triggerLiveSearch();
            }
        });
    });
</script>
@endpush