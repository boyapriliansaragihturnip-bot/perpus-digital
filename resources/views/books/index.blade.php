@extends('layouts.app')

@section('title', 'Data Buku')
@section('page-title', 'Data & Koleksi Buku')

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

    .book-search-form {
        display: flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Kotak Live Search Modern & Menyatu Utuh */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 245px;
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

    .book-category-select {
        width: 185px;
        height: 36px;
        border-color: #cbd5e1;
        border-radius: 0.65rem;
        font-size: 0.86rem;
        color: #1e293b;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .book-category-select:hover {
        border-color: #94a3b8;
    }

    .book-category-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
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

    /* Indikator Loading Live Search */
    #bookTableWrapper {
        transition: opacity 0.2s ease;
    }
    #bookTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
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
        .live-search-box {
            width: auto;
            flex: 1 1 200px;
        }
        .book-category-select {
            width: auto;
            flex: 1 1 170px;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .book-search-form,
        .live-search-box,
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

    /* Link Judul Buku yang Interaktif */
    .book-title-link {
        color: #0f172a;
        font-weight: 700;
        text-decoration: none;
        transition: color 0.2s ease;
    }
    .book-title-link:hover {
        color: var(--lib-secondary);
        text-decoration: underline;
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
    {{-- Header Kartu & Live Filter --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Koleksi Data Buku</h6>
                <small class="text-muted" id="bookTotalInfo">
                    Total tercatat: <strong>{{ $books->total() }}</strong> judul buku terdaftar
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('books.index') }}" method="GET" id="bookSearchForm" class="book-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="bookSearchInput"
                           class="search-field"
                           placeholder="Ketik judul, ISBN, penulis..."
                           value="{{ $search }}"
                           autocomplete="off">
                    <button type="button" id="btnClearSearch"
                            class="btn-clear-search {{ $search ? '' : 'd-none' }}"
                            title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <select name="category_id" id="bookCategorySelect" class="form-select form-select-sm book-category-select">
                    <option value="">Semua Kategori</option>
                    @foreach ($categories as $cat)
                        <option value="{{ $cat->id }}" {{ (string) $categoryId === (string) $cat->id ? 'selected' : '' }}>
                            {{ $cat->nama_kategori }}
                        </option>
                    @endforeach
                </select>
            </form>

            @if ($isStaff)
                <span class="header-divider"></span>

                <a href="{{ route('books.create') }}" class="btn btn-primary btn-sm btn-smooth btn-add-book fw-semibold shadow-sm text-center">
                    <i class="bi bi-plus-lg me-1"></i> Tambah Buku
                </a>
            @endif
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination (Diperbarui Otomatis Saat Pencarian / Filter) --}}
    <div id="bookTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">Cover</th>
                        <th>Judul Buku</th>
                        <th class="d-none d-md-table-cell">Penulis &amp; Penerbit</th>
                        <th class="d-none d-lg-table-cell">Kategori</th>
                        <th class="d-none d-md-table-cell">Eksemplar / Stok</th>
                        <th class="d-none d-xl-table-cell">E-Book</th>
                        <th class="text-end" style="width: 145px;">Aksi</th>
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
                                <a href="{{ route('books.show', $book->id) }}" class="text-decoration-none" title="Lihat Detail Buku">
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
                                </a>
                            </td>
                            <td>
                                <a href="{{ route('books.show', $book->id) }}" class="book-title-link d-inline-flex align-items-center gap-1 mb-1" title="Lihat Detail Buku">
                                    <span>{{ $book->title }}</span>
                                </a>
                                <div class="small text-muted d-none d-sm-flex flex-wrap align-items-center gap-2">
                                    @if ($book->isbn)
                                        <span class="isbn-mono">ISBN: {{ $book->isbn }}</span>
                                    @else
                                        <span>ISBN: -</span>
                                    @endif
                                    <span>&bull; Tahun: <strong>{{ $book->publication_year ?: '-' }}</strong></span>
                                </div>
                                {{-- Info ringkas stok eksemplar di HP --}}
                                <div class="d-md-none mt-1">
                                    <span class="status-pill {{ $book->stok_tersedia > 0 ? 'stock-available' : 'stock-empty' }}" style="font-size: 0.7rem; padding: 0.2rem 0.55rem;">
                                        <i class="bi bi-upc-scan"></i> {{ $book->stok_tersedia }} / {{ $book->total_stok }} Unit
                                    </span>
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
                                    Tersedia: {{ $book->stok_tersedia }} / {{ $book->total_stok }} Unit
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
                                <div class="d-inline-flex flex-column flex-md-row gap-1">
                                    {{-- Tombol Mata: Hanya Detail Buku --}}
                                    <a href="{{ route('books.show', $book->id) }}"
                                       class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                       title="Detail Buku">
                                        <i class="bi bi-eye"></i>
                                        <span class="d-md-none" style="font-size: 0.75rem;">Detail</span>
                                    </a>

                                    @if ($isStaff)
                                        {{-- Tombol Eksemplar: Khusus Admin/Petugas untuk mengelola unit eksemplar --}}
                                        <a href="{{ route('books.exemplars', $book->id) }}"
                                           class="btn btn-sm btn-outline-info text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                           title="Kelola Eksemplar Buku">
                                            <i class="bi bi-upc-scan"></i>
                                            <span class="d-md-none" style="font-size: 0.75rem;">Eksemplar</span>
                                        </a>

                                        <a href="{{ route('books.edit', $book->id) }}"
                                           class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                           title="Edit Buku">
                                            <i class="bi bi-pencil-square"></i>
                                            <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                        </a>

                                        <button type="button"
                                                class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1"
                                                title="Hapus Buku"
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
                                    {{ ($search || $categoryId) ? 'Tidak ditemukan koleksi buku yang sesuai dengan filter pencarian Anda.' : 'Belum ada judul buku yang ditambahkan ke dalam data buku.' }}
                                </small>
                                @if ($search || $categoryId)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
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
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchForm = document.getElementById('bookSearchForm');
        const searchInput = document.getElementById('bookSearchInput');
        const categorySelect = document.getElementById('bookCategorySelect');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('bookTableWrapper');
        const totalInfo = document.getElementById('bookTotalInfo');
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

        function fetchBooks(url) {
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

                const newTableWrapper = doc.getElementById('bookTableWrapper');
                const newTotalInfo = doc.getElementById('bookTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                window.history.replaceState({}, '', url);
            })
            .catch(function (err) {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat hasil pencarian buku:', err);
                }
            })
            .finally(function () {
                setLoading(false);
            });
        }

        function triggerLiveSearch() {
            const keyword = searchInput ? searchInput.value.trim() : '';
            const categoryId = categorySelect ? categorySelect.value : '';

            if (btnClear) {
                btnClear.classList.toggle('d-none', keyword === '');
            }

            const baseUrl = searchForm.getAttribute('action');
            const url = new URL(baseUrl, window.location.origin);

            if (keyword !== '') {
                url.searchParams.set('search', keyword);
            }
            if (categoryId !== '') {
                url.searchParams.set('category_id', categoryId);
            }

            fetchBooks(url.toString());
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

        if (categorySelect) {
            categorySelect.addEventListener('change', function () {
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
            const pageLink = e.target.closest('#bookTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchBooks(pageLink.getAttribute('href'));
                return;
            }

            if (e.target.closest('.btn-reset-live')) {
                if (searchInput) searchInput.value = '';
                if (categorySelect) categorySelect.value = '';
                if (searchInput) searchInput.focus();
                triggerLiveSearch();
            }
        });
    });
</script>
@endpush