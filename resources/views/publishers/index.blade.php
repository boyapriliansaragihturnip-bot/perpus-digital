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
        flex-wrap: wrap;
    }

    .publisher-search-form {
        display: flex;
        align-items: center;
    }

    /* Kotak Live Search Modern & Menyatu Utuh */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 260px;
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

    .btn-add-publisher,
    .btn-bulk-delete-publisher {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #publisherTableWrapper {
        transition: opacity 0.2s ease;
    }
    #publisherTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .publisher-search-form {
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
        .publisher-search-form,
        .btn-add-publisher,
        .btn-bulk-delete-publisher {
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
    .table-formal tbody tr.row-selected {
        background-color: #fef2f2;
    }
    .table-formal tbody tr.row-selected:hover {
        background-color: #fee2e2;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    .form-check-input.publisher-cb {
        width: 1.05rem;
        height: 1.05rem;
        cursor: pointer;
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
    .btn-smooth:hover:not(:disabled) {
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
    {{-- Header Kartu: Judul Bagian, Hapus Terpilih, Live Search, & Tombol Tambah --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-building"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Master Penerbit</h6>
                <small class="text-muted" id="publisherTotalInfo">
                    Total terdaftar: <strong>{{ $publishers->total() }}</strong> penerbit
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            {{-- Tombol Hapus Terpilih (muncul otomatis saat ada ceklis) --}}
            <button type="button" id="btnBulkDeletePublisher"
                    class="btn btn-danger btn-sm btn-smooth btn-bulk-delete-publisher fw-semibold shadow-sm d-none"
                    data-bs-toggle="modal" data-bs-target="#bulkDeletePublisherModal">
                <i class="bi bi-trash3 me-1"></i> Hapus Terpilih (<span id="selectedPublisherCount">0</span>)
            </button>

            <form action="{{ route('publishers.index') }}" method="GET" id="publisherSearchForm" class="publisher-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="publisherSearchInput"
                           class="search-field"
                           placeholder="Ketik nama penerbit..."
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

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-publisher fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addPublisherModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Penerbit
            </button>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination (Diperbarui Otomatis Saat Pencarian) --}}
    <div id="publisherTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 48px;" class="text-center">
                            <input type="checkbox" class="form-check-input publisher-cb" id="checkAllPublishers" title="Pilih Semua">
                        </th>
                        <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                        <th>Nama Penerbit</th>
                        <th class="d-none d-md-table-cell">Ditambahkan Pada</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($publishers as $index => $publisher)
                        <tr>
                            <td class="text-center">
                                <input type="checkbox"
                                       class="form-check-input publisher-cb publisher-row-checkbox"
                                       value="{{ $publisher->id }}"
                                       data-name="{{ $publisher->nama_penerbit }}"
                                       title="Pilih {{ $publisher->nama_penerbit }}">
                            </td>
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
                            <td colspan="5" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-building-x text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Data Penerbit</div>
                                <small class="d-block mb-3">
                                    {{ $search ? 'Tidak ditemukan penerbit dengan kata kunci "' . $search . '".' : 'Silakan tambahkan data penerbit baru untuk koleksi buku.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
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
</div>

{{-- Modal Konfirmasi Hapus Banyak Penerbit --}}
<div class="modal fade" id="bulkDeletePublisherModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('publishers.bulkDestroy') }}" method="POST" id="bulkDeletePublisherForm"
              class="modal-content modal-content-formal border-0 shadow-lg publisher-submit-form">
            @csrf
            @method('DELETE')
            <div id="bulkDeletePublisherInputs"></div>

            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-exclamation-triangle me-2"></i>Hapus Penerbit Terpilih
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <p class="mb-2 text-dark">
                    Anda yakin ingin menghapus <strong id="bulkDeletePublisherModalCount" class="text-danger">0</strong> data penerbit berikut?
                </p>
                <div class="d-flex flex-wrap gap-1 p-2 bg-light border rounded-3"
                     id="bulkDeletePublisherPreview" style="max-height: 150px; overflow-y: auto;"></div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-smooth px-4 fw-semibold btn-submit-publisher">
                    <i class="bi bi-trash3 me-1"></i> Ya, Hapus Semua
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Kontainer Modal Edit Penerbit --}}
<div id="publisherEditModalsContainer">
    @foreach ($publishers as $publisher)
        @php
            $isEditError = old('_modal') === 'edit_' . $publisher->id;
        @endphp
        <div class="modal fade auto-focus-modal" id="editPublisherModal{{ $publisher->id }}" tabindex="-1" aria-hidden="true"
             data-auto-open="{{ $isEditError ? '1' : '0' }}">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('publishers.update', $publisher->id) }}" method="POST"
                      class="modal-content modal-content-formal border-0 shadow-lg publisher-submit-form" novalidate>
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
                        <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold btn-submit-publisher">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endforeach
</div>

{{-- Modal Tambah Penerbit --}}
@php
    $isAddError = old('_modal') === 'add';
@endphp
<div class="modal fade auto-focus-modal" id="addPublisherModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('publishers.store') }}" method="POST"
              class="modal-content modal-content-formal border-0 shadow-lg publisher-submit-form" novalidate>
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
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold btn-submit-publisher">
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

            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });

        // Fitur Pilih Banyak & Hapus Massal Penerbit (Event Delegation agar kompatibel dengan AJAX Live Search)
        const btnBulkDelete = document.getElementById('btnBulkDeletePublisher');
        const selectedCountEl = document.getElementById('selectedPublisherCount');
        const modalCountEl = document.getElementById('bulkDeletePublisherModalCount');
        const previewEl = document.getElementById('bulkDeletePublisherPreview');
        const inputsEl = document.getElementById('bulkDeletePublisherInputs');

        function syncPublisherBulkUI() {
            const checkAll = document.getElementById('checkAllPublishers');
            const rowCheckboxes = Array.from(document.querySelectorAll('.publisher-row-checkbox'));
            const checkedBoxes = rowCheckboxes.filter(cb => cb.checked);
            const count = checkedBoxes.length;

            if (selectedCountEl) selectedCountEl.textContent = count;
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

            if (modalCountEl) modalCountEl.textContent = count;
            if (inputsEl) {
                inputsEl.innerHTML = '';
                checkedBoxes.forEach(cb => {
                    const input = document.createElement('input');
                    input.type = 'hidden';
                    input.name = 'ids[]';
                    input.value = cb.value;
                    inputsEl.appendChild(input);
                });
            }
            if (previewEl) {
                previewEl.innerHTML = checkedBoxes
                    .map(cb => `<span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 px-2 py-1">${cb.dataset.name || cb.value}</span>`)
                    .join('');
            }
        }

        document.addEventListener('change', function (e) {
            if (e.target && e.target.id === 'checkAllPublishers') {
                const isChecked = e.target.checked;
                document.querySelectorAll('.publisher-row-checkbox').forEach(cb => {
                    cb.checked = isChecked;
                });
                syncPublisherBulkUI();
                return;
            }

            if (e.target && e.target.classList.contains('publisher-row-checkbox')) {
                syncPublisherBulkUI();
            }
        });

        syncPublisherBulkUI();

        // Anti-Spam Submit pada Modal Create, Edit & Hapus Massal Penerbit
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.publisher-submit-form');
            if (!form) return;

            const submitBtn = form.querySelector('.btn-submit-publisher');
            if (submitBtn) {
                if (submitBtn.dataset.submitting === '1') {
                    e.preventDefault();
                    return;
                }
                submitBtn.dataset.submitting = '1';
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2" role="status" aria-hidden="true"></span> Memproses...';
            }
        });

        // Live Search & AJAX Pagination
        const searchForm = document.getElementById('publisherSearchForm');
        const searchInput = document.getElementById('publisherSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('publisherTableWrapper');
        const modalsContainer = document.getElementById('publisherEditModalsContainer');
        const totalInfo = document.getElementById('publisherTotalInfo');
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

        function fetchPublishers(url) {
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

                const newTableWrapper = doc.getElementById('publisherTableWrapper');
                const newModalsContainer = doc.getElementById('publisherEditModalsContainer');
                const newTotalInfo = doc.getElementById('publisherTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                }
                if (newModalsContainer && modalsContainer) {
                    modalsContainer.innerHTML = newModalsContainer.innerHTML;
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                syncPublisherBulkUI();
                window.history.replaceState({}, '', url);
            })
            .catch(function (err) {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat hasil pencarian:', err);
                }
            })
            .finally(function () {
                setLoading(false);
            });
        }

        function triggerLiveSearch() {
            const keyword = searchInput.value.trim();
            if (btnClear) {
                btnClear.classList.toggle('d-none', keyword === '');
            }

            const baseUrl = searchForm.getAttribute('action');
            const url = new URL(baseUrl, window.location.origin);
            if (keyword !== '') {
                url.searchParams.set('search', keyword);
            }
            fetchPublishers(url.toString());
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
            const pageLink = e.target.closest('#publisherTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchPublishers(pageLink.getAttribute('href'));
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