@extends('layouts.app')

@section('title', 'Manajemen Rak Buku')
@section('page-title', 'Manajemen Rak Buku')
@section('page-icon', 'bi-bookshelf')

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

    .rak-card {
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.15rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .rak-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.15rem 1.35rem;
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

    .rak-code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        background-color: #0f172a;
        color: #ffffff;
        padding: 0.34rem 0.75rem;
        border-radius: 0.55rem;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        display: inline-block;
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

    /* Kotak Live Search */
    .rak-search-box {
        display: flex;
        align-items: center;
        width: 240px;
        height: 36px;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        padding: 0 0.65rem;
        gap: 0.45rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .rak-search-box:hover {
        border-color: #94a3b8;
    }
    .rak-search-box:focus-within {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }
    .rak-search-box .search-prefix {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 0.85rem;
        flex-shrink: 0;
    }
    .rak-search-box .search-field {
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
    .rak-search-box .btn-clear-search {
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
    .rak-search-box .btn-clear-search:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }

    #rakTableWrapper {
        transition: opacity 0.2s ease;
    }
    #rakTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    /* Tombol Modern Seragam */
    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        height: 36px;
        padding: 0 1rem;
        border-radius: 0.65rem;
        font-size: 0.83rem;
        font-weight: 600;
        transition: var(--smooth-transition);
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-ui:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .btn-ui-back {
        background-color: #ffffff;
        color: #334155;
        border-color: #cbd5e1;
    }
    .btn-ui-back:hover {
        background-color: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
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
    }

    .btn-ui-soft {
        background-color: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }
    .btn-ui-soft:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    /* Tombol Aksi di Tabel */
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
        width: 32px;
        height: 32px;
        border-radius: 0.45rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        font-size: 0.9rem;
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

    /* Field Kode Rak Otomatis Terkunci */
    .locked-rak-code {
        cursor: not-allowed;
        user-select: none;
    }

    @media (max-width: 575.98px) {
        .rak-search-box {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
<div class="rak-card">
    <div class="rak-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-bookshelf"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Lokasi &amp; Rak Penyimpanan Buku</h6>
                <small class="text-muted" id="rakTotalInfo">
                    Total terdaftar: <strong>{{ $raks->total() }}</strong> rak buku
                </small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('rak.index') }}" method="GET" id="rakSearchForm" class="d-flex align-items-center gap-2">
                <div class="rak-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="rakSearchInput" class="search-field"
                           placeholder="Cari kode / nama rak..." value="{{ $search ?? '' }}" autocomplete="off">
                    <button type="button" id="btnClearSearch"
                            class="btn-clear-search {{ !empty($search) ? '' : 'd-none' }}"
                            title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </form>

            <button type="button" class="btn-ui btn-ui-primary" data-bs-toggle="modal" data-bs-target="#addRakModal">
                <i class="bi bi-plus-lg"></i>
                <span>Tambah Rak</span>
            </button>
        </div>
    </div>

    <div id="rakTableWrapper" data-existing-codes='@json($existingRakCodes ?? [])'>
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">No</th>
                        <th style="width: 155px;">Kode Rak</th>
                        <th>Nama Rak</th>
                        <th>Lokasi Fisik</th>
                        <th>Jumlah Eksemplar</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($raks as $index => $rak)
                        <tr>
                            <td class="text-muted fw-medium">{{ $raks->firstItem() + $index }}</td>
                            <td><span class="rak-code-badge">{{ $rak->kode_rak }}</span></td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $rak->nama_rak }}</div>
                                @if (!empty($rak->keterangan))
                                    <small class="text-muted d-block text-truncate" style="max-width: 320px;">
                                        {{ $rak->keterangan }}
                                    </small>
                                @endif
                            </td>
                            <td>
                                @if (!empty($rak->lokasi))
                                    <span class="badge bg-light text-dark border">
                                        <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $rak->lokasi }}
                                    </span>
                                @else
                                    <span class="text-muted small fst-italic">-</span>
                                @endif
                            </td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-1">
                                    {{ $rak->exemplars_count ?? 0 }} Unit
                                </span>
                            </td>
                            <td class="text-end">
                                <div class="table-action-dock">
                                    <button type="button" class="tbl-btn tbl-btn-edit" title="Edit Rak"
                                            data-bs-toggle="modal" data-bs-target="#editRakModal{{ $rak->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <button type="button" class="tbl-btn tbl-btn-delete btn-open-delete-rak" title="Hapus Rak"
                                            data-bs-toggle="modal" data-bs-target="#deleteRakModal"
                                            data-delete-url="{{ route('rak.destroy', $rak->id) }}"
                                            data-rak-label="{{ $rak->kode_rak }} - {{ $rak->nama_rak }}">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-bookshelf text-secondary fs-4"></i>
                                </div>
                                <div class="fw-semibold text-dark">
                                    {{ !empty($search) ? 'Rak Buku Tidak Ditemukan' : 'Belum Ada Data Rak Buku' }}
                                </div>
                                <small class="d-block mb-3">
                                    {{ !empty($search)
                                        ? 'Tidak ada data rak yang sesuai dengan kata kunci pencarian Anda.'
                                        : 'Silakan tambahkan rak buku untuk mengatur lokasi penyimpanan koleksi.' }}
                                </small>
                                @if (!empty($search))
                                    <button type="button" class="btn-ui btn-ui-soft btn-reset-live">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        <span>Tampilkan Semua Rak</span>
                                    </button>
                                @else
                                    <button type="button" class="btn-ui btn-ui-primary" data-bs-toggle="modal" data-bs-target="#addRakModal">
                                        <i class="bi bi-plus-lg"></i>
                                        <span>Tambah Rak Baru</span>
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($raks->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $raks->firstItem() }} - {{ $raks->lastItem() }} dari {{ $raks->total() }} data
                </small>
                <div>{{ $raks->withQueryString()->links('pagination::bootstrap-5') }}</div>
            </div>
        @endif
    </div>
</div>

{{-- =========================================================================
     MODAL TAMBAH RAK BUKU
     ========================================================================= --}}
@php $isAddError = old('_modal') === 'add'; @endphp
<div class="modal fade auto-open-modal auto-focus-modal" id="addRakModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('rak.store') }}" method="POST"
              class="modal-content border-0 shadow-lg rounded-4 overflow-hidden rak-submit-form" novalidate>
            @csrf
            <input type="hidden" name="kode_rak" id="createRakFullCode" value="{{ $isAddError ? old('kode_rak') : '' }}">

            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-plus-square me-2"></i>Tambah Rak Buku Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-sm-5">
                        <label class="form-label small fw-semibold text-dark">Kode Rak <span class="text-danger">*</span></label>
                        <div class="input-group locked-rak-code">
                            <span class="input-group-text bg-dark text-white fw-bold font-monospace">RAK-</span>
                            <span class="form-control bg-light font-monospace text-muted fw-normal" id="createRakSuffixPreview">OTOMATIS</span>
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-magic"></i></span>
                        </div>
                        <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                            Otomatis dari inisial nama rak.
                        </small>
                    </div>

                    <div class="col-sm-7">
                        <label for="createNamaRak" class="form-label small fw-semibold text-dark">Nama Rak <span class="text-danger">*</span></label>
                        <input type="text" name="nama_rak" id="createNamaRak"
                               class="form-control rak-name-source {{ $isAddError && $errors->has('nama_rak') ? 'is-invalid' : '' }}"
                               value="{{ $isAddError ? old('nama_rak') : '' }}"
                               placeholder="Contoh: Buku Sastra" required>
                        @if ($isAddError && $errors->has('nama_rak'))
                            <div class="invalid-feedback">{{ $errors->first('nama_rak') }}</div>
                        @endif
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                    <input type="text" name="lokasi" class="form-control"
                           value="{{ $isAddError ? old('lokasi') : '' }}"
                           placeholder="Contoh: Lantai 1 - Sayap Kiri">
                </div>

                <div class="mb-0">
                    <label class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                    <textarea name="keterangan" rows="2" class="form-control"
                              placeholder="Catatan kategori buku pada rak ini...">{{ $isAddError ? old('keterangan') : '' }}</textarea>
                </div>
            </div>

            <div class="modal-footer bg-light border-top-0 px-4 py-3 gap-2">
                <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-ui btn-ui-primary btn-submit-rak">
                    <i class="bi bi-check2-circle"></i>
                    <span>Simpan Rak</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =========================================================================
     CONTAINER MODAL EDIT RAK (Diperbarui juga saat Live Search / Pagination AJAX)
     ========================================================================= --}}
<div id="rakEditModalsContainer">
    @foreach ($raks as $rak)
        @php
            $isEditError = old('_modal') === 'edit_' . $rak->id;
            $initialSuffix = preg_replace('/^RAK-/i', '', (string) $rak->kode_rak);
        @endphp
        <div class="modal fade auto-open-modal auto-focus-modal" id="editRakModal{{ $rak->id }}" tabindex="-1" aria-hidden="true"
             data-auto-open="{{ $isEditError ? '1' : '0' }}">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('rak.update', $rak->id) }}" method="POST"
                      class="modal-content border-0 shadow-lg rounded-4 overflow-hidden rak-submit-form edit-rak-form"
                      data-original-code="{{ strtoupper((string) $rak->kode_rak) }}"
                      novalidate>
                    @csrf
                    @method('PUT')
                    <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                        <h5 class="modal-title fs-6 fw-bold">
                            <i class="bi bi-pencil-square me-2"></i>Edit Rak: <span class="edit-rak-title-code">{{ $rak->kode_rak }}</span>
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <div class="modal-body p-4">
                        <div class="row g-3 mb-3">
                            <div class="col-sm-5">
                                <label class="form-label small fw-semibold text-dark">Kode Rak <span class="text-danger">*</span></label>
                                <div class="input-group locked-rak-code">
                                    <span class="input-group-text bg-dark text-white fw-bold font-monospace">RAK-</span>
                                    <span class="form-control bg-light font-monospace text-primary fw-bold edit-rak-suffix-preview">{{ $initialSuffix }}</span>
                                    <span class="input-group-text bg-light text-muted"><i class="bi bi-magic"></i></span>
                                </div>
                                <small class="text-muted d-block mt-1" style="font-size: 0.72rem;">
                                    Berubah otomatis mengikuti inisial nama rak.
                                </small>
                            </div>

                            <div class="col-sm-7">
                                <label class="form-label small fw-semibold text-dark">Nama Rak <span class="text-danger">*</span></label>
                                <input type="text" name="nama_rak"
                                       class="form-control rak-name-source edit-rak-name {{ $isEditError && $errors->has('nama_rak') ? 'is-invalid' : '' }}"
                                       value="{{ $isEditError ? old('nama_rak') : $rak->nama_rak }}"
                                       required>
                                @if ($isEditError && $errors->has('nama_rak'))
                                    <div class="invalid-feedback">{{ $errors->first('nama_rak') }}</div>
                                @endif
                            </div>
                        </div>

                        <div class="mb-3">
                            <label class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                            <input type="text" name="lokasi" class="form-control"
                                   value="{{ $isEditError ? old('lokasi') : $rak->lokasi }}"
                                   placeholder="Contoh: Lantai 1 - Sayap Kiri">
                        </div>

                        <div class="mb-0">
                            <label class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                            <textarea name="keterangan" rows="2" class="form-control"
                                      placeholder="Catatan kategori buku pada rak ini...">{{ $isEditError ? old('keterangan') : $rak->keterangan }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer bg-light border-top-0 px-4 py-3 gap-2">
                        <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-ui btn-ui-primary btn-submit-rak">
                            <i class="bi bi-check2-circle"></i>
                            <span>Simpan Perubahan</span>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>

{{-- =========================================================================
     MODAL KONFIRMASI HAPUS RAK BUKU
     ========================================================================= --}}
<div class="modal fade" id="deleteRakModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form id="deleteRakForm" action="" method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger text-white py-3">
                <h5 class="modal-title fs-6 fw-bold"><i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center">
                <p class="text-muted small mb-2">Apakah Anda yakin ingin menghapus data rak berikut?</p>
                <div class="p-2 bg-light rounded-3 border fw-bold text-dark small" id="deleteRakTargetName">-</div>
            </div>
            <div class="modal-footer bg-light border-top-0 justify-content-center px-3 py-3 gap-2">
                <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger px-3 fw-semibold" style="height: 36px; border-radius: 0.65rem; font-size: 0.83rem;" id="btnConfirmDeleteRak">
                    <i class="bi bi-trash me-1"></i> Ya, Hapus Data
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

        // 2. Modal Konfirmasi Hapus Rak
        const deleteRakForm = document.getElementById('deleteRakForm');
        const deleteRakTargetName = document.getElementById('deleteRakTargetName');
        const btnConfirmDeleteRak = document.getElementById('btnConfirmDeleteRak');

        document.addEventListener('click', function (e) {
            const triggerBtn = e.target.closest('.btn-open-delete-rak');
            if (!triggerBtn) return;

            const deleteUrl = triggerBtn.getAttribute('data-delete-url') || '';
            const rakLabel = triggerBtn.getAttribute('data-rak-label') || '';

            if (deleteRakForm) deleteRakForm.setAttribute('action', deleteUrl);
            if (deleteRakTargetName) deleteRakTargetName.textContent = rakLabel;
            if (btnConfirmDeleteRak) {
                btnConfirmDeleteRak.disabled = false;
                delete btnConfirmDeleteRak.dataset.submitting;
                btnConfirmDeleteRak.innerHTML = '<i class="bi bi-trash me-1"></i> Ya, Hapus Data';
            }
        });

        if (deleteRakForm && btnConfirmDeleteRak) {
            deleteRakForm.addEventListener('submit', function (e) {
                if (btnConfirmDeleteRak.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                btnConfirmDeleteRak.dataset.submitting = '1';
                btnConfirmDeleteRak.disabled = true;
                btnConfirmDeleteRak.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menghapus...';
            });
        }

        // 3. Generator Kode Rak Otomatis Berurut: RAK-{INISIAL}-{01} (Tambah & Edit)
        const tableWrapper = document.getElementById('rakTableWrapper');
        let existingCodes = [];
        try {
            existingCodes = JSON.parse(tableWrapper.getAttribute('data-existing-codes') || '[]');
        } catch (e) {
            existingCodes = [];
        }

        function extractInitialsFromName(namaRak) {
            const words = String(namaRak || '').trim().split(/\s+/).filter(Boolean);
            let initials = '';

            for (const word of words) {
                const clean = word.replace(/[^A-Za-z0-9]/g, '');
                if (clean !== '') {
                    initials += clean.charAt(0).toUpperCase();
                }
                if (initials.length >= 4) break;
            }

            if (initials.length === 1 && words.length > 0) {
                const firstClean = words[0].replace(/[^A-Za-z0-9]/g, '');
                if (firstClean.length >= 2) {
                    initials = firstClean.substring(0, 2).toUpperCase();
                }
            }

            return initials !== '' ? initials : '';
        }

        function getNextSequenceSuffix(initials, ignoreCode = '') {
            if (!initials) return '';
            const prefix = 'RAK-' + initials + '-';
            const upperIgnore = String(ignoreCode || '').toUpperCase();

            // Jika sedang edit & inisialnya tetap sama dengan kode asli, pertahankan nomor urut aslinya
            if (upperIgnore !== '' && upperIgnore.startsWith(prefix)) {
                return upperIgnore.replace(/^RAK-/i, '');
            }

            const regex = new RegExp('^' + prefix.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '(\\d+)$', 'i');
            let maxSeq = 0;

            existingCodes.forEach(function (code) {
                const upperCode = String(code || '').toUpperCase();
                if (upperIgnore !== '' && upperCode === upperIgnore) return;

                const match = upperCode.match(regex);
                if (match) {
                    const num = parseInt(match[1], 10);
                    if (!isNaN(num) && num > maxSeq) {
                        maxSeq = num;
                    }
                }
            });

            const nextNum = String(maxSeq + 1).padStart(2, '0');
            return initials + '-' + nextNum;
        }

        // Sinkronisasi Modal Tambah Rak
        const createNamaRakInput = document.getElementById('createNamaRak');
        const createSuffixPreview = document.getElementById('createRakSuffixPreview');
        const createFullCodeInput = document.getElementById('createRakFullCode');

        function syncAutoRakCode() {
            if (!createNamaRakInput || !createSuffixPreview || !createFullCodeInput) return;
            const initials = extractInitialsFromName(createNamaRakInput.value);
            const suffix = getNextSequenceSuffix(initials);

            if (suffix !== '') {
                createSuffixPreview.textContent = suffix;
                createSuffixPreview.classList.remove('text-muted', 'fw-normal');
                createSuffixPreview.classList.add('text-primary', 'fw-bold');
                createFullCodeInput.value = 'RAK-' + suffix;
            } else {
                createSuffixPreview.textContent = 'OTOMATIS';
                createSuffixPreview.classList.remove('text-primary', 'fw-bold');
                createSuffixPreview.classList.add('text-muted', 'fw-normal');
                createFullCodeInput.value = '';
            }
        }

        if (createNamaRakInput) {
            createNamaRakInput.addEventListener('input', syncAutoRakCode);
            syncAutoRakCode();
        }

        // Sinkronisasi Modal Edit Rak (Live saat mengetik nama rak baru)
        function syncEditRakCode(form) {
            if (!form) return;
            const nameInput = form.querySelector('.edit-rak-name');
            const suffixPreview = form.querySelector('.edit-rak-suffix-preview');
            const titleCode = form.querySelector('.edit-rak-title-code');
            const originalCode = form.getAttribute('data-original-code') || '';

            if (!nameInput || !suffixPreview) return;

            const initials = extractInitialsFromName(nameInput.value);
            const suffix = initials !== ''
                ? getNextSequenceSuffix(initials, originalCode)
                : originalCode.replace(/^RAK-/i, '');

            suffixPreview.textContent = suffix;
            if (titleCode) {
                titleCode.textContent = 'RAK-' + suffix;
            }
        }

        document.addEventListener('input', function (e) {
            if (e.target.classList.contains('edit-rak-name')) {
                syncEditRakCode(e.target.closest('.edit-rak-form'));
            }
        });

        document.querySelectorAll('.edit-rak-form').forEach(syncEditRakCode);

        // Anti-spam submit pada form tambah/edit rak
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.rak-submit-form');
            if (!form) return;
            const btn = form.querySelector('.btn-submit-rak');
            if (btn) {
                if (btn.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                btn.dataset.submitting = '1';
                btn.disabled = true;
                btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
            }
        });

        // Otomatis fokus ke kolom Nama Rak saat modal terbuka & sinkronkan kodenya
        document.addEventListener('shown.bs.modal', function (e) {
            const modalEl = e.target;
            if (!modalEl) return;

            const editForm = modalEl.querySelector('.edit-rak-form');
            if (editForm) {
                syncEditRakCode(editForm);
            }

            if (modalEl.classList.contains('auto-focus-modal')) {
                const input = modalEl.querySelector('.rak-name-source');
                if (input) {
                    input.focus();
                    const val = input.value;
                    input.value = '';
                    input.value = val;
                }
            }
        });

        // 4. Live Search & AJAX Pagination
        const searchForm = document.getElementById('rakSearchForm');
        const searchInput = document.getElementById('rakSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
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
                    const updatedCodesAttr = newTableWrapper.getAttribute('data-existing-codes');
                    if (updatedCodesAttr) {
                        tableWrapper.setAttribute('data-existing-codes', updatedCodesAttr);
                        try {
                            existingCodes = JSON.parse(updatedCodesAttr);
                            syncAutoRakCode();
                        } catch (e) {}
                    }
                }
                if (newModalsContainer && modalsContainer) {
                    modalsContainer.innerHTML = newModalsContainer.innerHTML;
                    modalsContainer.querySelectorAll('.edit-rak-form').forEach(syncEditRakCode);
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