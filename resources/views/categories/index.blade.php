@extends('layouts.app')

@section('title', 'Manajemen Kategori')
@section('page-title', 'Manajemen Kategori Buku')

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

    .category-search-form {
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

    .btn-add-category {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #categoryTableWrapper {
        transition: opacity 0.2s ease;
    }
    #categoryTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .category-search-form {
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
        .category-search-form,
        .btn-add-category {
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

    /* Pill Kategori */
    .category-pill {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.32rem 0.75rem;
        border-radius: 0.55rem;
        font-size: 0.84rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    /* Modal & Form */
    .modal-formal .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .modal-formal .form-control {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .modal-formal .form-control:focus {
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
        .category-pill {
            font-size: 0.78rem;
            padding: 0.28rem 0.6rem;
            white-space: normal;
            text-align: left;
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
                <i class="bi bi-tags-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Kategori Koleksi Buku</h6>
                <small class="text-muted" id="categoryTotalInfo">
                    Total tercatat: <strong>{{ $categories->total() }}</strong> kategori klasifikasi
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('categories.index') }}" method="GET" id="categorySearchForm" class="category-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="categorySearchInput"
                           class="search-field"
                           placeholder="Ketik nama kategori..."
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

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-category fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
            </button>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination (Diperbarui Otomatis Saat Pencarian) --}}
    <div id="categoryTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                        <th>Nama Kategori</th>
                        <th class="d-none d-md-table-cell">Ditambahkan Pada</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($categories as $index => $category)
                        <tr>
                            <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $categories->firstItem() + $index }}</td>
                            <td>
                                <span class="category-pill">
                                    <i class="bi bi-tag-fill flex-shrink-0"></i>
                                    <span>{{ $category->nama_kategori }}</span>
                                </span>
                                {{-- Info tanggal tampil ringkas di bawah pill kategori saat dibuka di HP --}}
                                <small class="text-muted d-block d-md-none mt-1" style="font-size: 0.75rem;">
                                    {{ $category->created_at ? $category->created_at->format('d M Y') : '-' }}
                                </small>
                            </td>
                            <td class="text-muted small d-none d-md-table-cell">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $category->created_at ? $category->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-column flex-md-row gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                            title="Edit Kategori"
                                            data-bs-toggle="modal" data-bs-target="#editCategoryModal{{ $category->id }}">
                                        <i class="bi bi-pencil-square"></i>
                                        <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                    </button>
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1"
                                            title="Hapus Kategori"
                                            data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                            data-action="{{ route('categories.destroy', $category->id) }}"
                                            data-message="Hapus kategori '{{ $category->nama_kategori }}'?">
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
                                    <i class="bi bi-tags text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Data Kategori</div>
                                <small class="d-block mb-3">
                                    {{ $search ? 'Tidak ditemukan kategori yang sesuai dengan kata kunci "' . $search . '".' : 'Silakan tambahkan kategori baru untuk mengelompokkan koleksi buku.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
                                @else
                                    <button type="button" class="btn btn-primary btn-sm btn-smooth px-3"
                                            data-bs-toggle="modal" data-bs-target="#addCategoryModal">
                                        <i class="bi bi-plus-lg me-1"></i> Tambah Kategori
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($categories->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $categories->firstItem() }} - {{ $categories->lastItem() }} dari {{ $categories->total() }} kategori
                </small>
                <div>
                    {{ $categories->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Kontainer Modal Edit Kategori --}}
<div id="categoryEditModalsContainer">
    @foreach ($categories as $category)
    @php
        $isEditError = old('_modal') === 'edit_' . $category->id;
    @endphp
    <div class="modal fade modal-formal auto-open-modal" id="editCategoryModal{{ $category->id }}" tabindex="-1" aria-hidden="true"
         data-auto-open="{{ $isEditError ? '1' : '0' }}">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('categories.update', $category->id) }}" method="POST" class="modal-content" novalidate>
                @csrf
                @method('PUT')
                <div class="modal-header bg-light border-bottom py-3">
                    <h5 class="modal-title fs-6 fw-bold text-dark">
                        <i class="bi bi-pencil-square text-warning me-2"></i>Edit Kategori Buku
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <div class="mb-0">
                        <label for="editKategori{{ $category->id }}" class="form-label small fw-semibold text-dark">
                            Nama Kategori <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="editKategori{{ $category->id }}" name="nama_kategori"
                               class="form-control {{ $isEditError && $errors->has('nama_kategori') ? 'is-invalid' : '' }}"
                               value="{{ $isEditError ? old('nama_kategori') : $category->nama_kategori }}">
                        @if ($isEditError && $errors->has('nama_kategori'))
                            <div class="invalid-feedback">{{ $errors->first('nama_kategori') }}</div>
                        @endif
                        <div class="form-text small">Maksimal 50 karakter.</div>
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

{{-- Modal Tambah Kategori --}}
@php
    $isAddError = old('_modal') === 'add';
@endphp
<div class="modal fade modal-formal auto-open-modal" id="addCategoryModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('categories.store') }}" method="POST" class="modal-content" novalidate>
            @csrf
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-plus-circle-fill me-2"></i>Tambah Kategori Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="mb-0">
                    <label for="addKategori" class="form-label small fw-semibold text-dark">
                        Nama Kategori <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="addKategori" name="nama_kategori"
                           class="form-control {{ $isAddError && $errors->has('nama_kategori') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('nama_kategori') : '' }}"
                           placeholder="Contoh: Teknologi Informasi">
                    @if ($isAddError && $errors->has('nama_kategori'))
                        <div class="invalid-feedback">{{ $errors->first('nama_kategori') }}</div>
                    @endif
                    <div class="form-text small">Masukkan nama kategori klasifikasi buku (maksimal 50 karakter).</div>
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

        const searchForm = document.getElementById('categorySearchForm');
        const searchInput = document.getElementById('categorySearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('categoryTableWrapper');
        const modalsContainer = document.getElementById('categoryEditModalsContainer');
        const totalInfo = document.getElementById('categoryTotalInfo');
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

        function fetchCategories(url) {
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

                const newTableWrapper = doc.getElementById('categoryTableWrapper');
                const newModalsContainer = doc.getElementById('categoryEditModalsContainer');
                const newTotalInfo = doc.getElementById('categoryTotalInfo');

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
            fetchCategories(url.toString());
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
            const pageLink = e.target.closest('#categoryTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchCategories(pageLink.getAttribute('href'));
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