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

    /* Toolbar Kanan Header */
    .header-actions-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
        flex-wrap: wrap;
    }

    .author-search-form {
        display: flex;
        align-items: center;
    }

    /* Kotak Live Search Modern & Menyatu Utuh */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 280px;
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

    .btn-add-author,
    .btn-bulk-delete-author {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #authorTableWrapper {
        transition: opacity 0.2s ease;
    }
    #authorTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .author-search-form {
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
        .author-search-form,
        .btn-add-author,
        .btn-bulk-delete-author {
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
    .table-formal tbody tr.row-selected {
        background-color: #fef2f2;
    }
    .table-formal tbody tr.row-selected:hover {
        background-color: #fee2e2;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    .form-check-input.author-cb {
        width: 1.05rem;
        height: 1.05rem;
        cursor: pointer;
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

    /* Pill Kontak Pembeda */
    .contact-pill {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        font-size: 0.8rem;
        padding: 0.22rem 0.6rem;
        border-radius: 0.45rem;
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        color: #334155;
    }

    /* Modal & Form */
    .modal-formal .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12);
        overflow: visible;
    }
    .modal-formal .modal-header {
        border-top-left-radius: 1rem;
        border-top-right-radius: 1rem;
    }
    .modal-formal .modal-footer {
        border-bottom-left-radius: 1rem;
        border-bottom-right-radius: 1rem;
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

    /* Custom Country Picker dengan Bendera Negara */
    .country-phone-group {
        display: flex;
        align-items: stretch;
        position: relative;
    }
    .country-picker-btn {
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        padding: 0.48rem 0.75rem;
        background-color: #f8fafc;
        border: 1px solid #cbd5e1;
        border-right: none;
        border-top-left-radius: 0.6rem;
        border-bottom-left-radius: 0.6rem;
        font-size: 0.86rem;
        font-weight: 600;
        color: #1e293b;
        cursor: pointer;
        white-space: nowrap;
        transition: background-color 0.2s ease, border-color 0.2s ease;
    }
    .country-picker-btn:hover {
        background-color: #f1f5f9;
    }
    .country-phone-group .form-control {
        border-top-left-radius: 0 !important;
        border-bottom-left-radius: 0 !important;
        border-top-right-radius: 0.6rem !important;
        border-bottom-right-radius: 0.6rem !important;
    }
    .country-flag-img {
        width: 22px;
        height: 15px;
        object-fit: cover;
        border-radius: 2px;
        box-shadow: 0 0 0 1px rgba(15, 23, 42, 0.12);
        flex-shrink: 0;
    }
    .country-dropdown-menu {
        max-height: 230px;
        overflow-y: auto;
        min-width: 245px;
        border-radius: 0.75rem;
        border: 1px solid #e2e8f0;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.18);
        padding: 0.35rem;
        z-index: 1060;
    }
    .country-option-item {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.6rem;
        padding: 0.45rem 0.65rem;
        border-radius: 0.5rem;
        font-size: 0.84rem;
        color: #1e293b;
        cursor: pointer;
        transition: background-color 0.15s ease;
    }
    .country-option-item:hover,
    .country-option-item.active {
        background-color: #eff6ff;
        color: #1d4ed8;
    }

    /* Tombol Smooth */
    .btn-smooth {
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
        font-weight: 500;
    }
    .btn-smooth:hover:not(:disabled) {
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
@php
    $nameCounts = $authors->getCollection()
        ->groupBy(fn($item) => mb_strtolower(trim($item->nama_penulis)))
        ->map->count();

    $countries = [
        ['code' => '+62',  'iso' => 'id', 'name' => 'Indonesia',         'max' => 13],
        ['code' => '+60',  'iso' => 'my', 'name' => 'Malaysia',          'max' => 10],
        ['code' => '+65',  'iso' => 'sg', 'name' => 'Singapura',         'max' => 8],
        ['code' => '+673', 'iso' => 'bn', 'name' => 'Brunei Darussalam', 'max' => 7],
        ['code' => '+66',  'iso' => 'th', 'name' => 'Thailand',          'max' => 9],
        ['code' => '+63',  'iso' => 'ph', 'name' => 'Filipina',          'max' => 10],
        ['code' => '+81',  'iso' => 'jp', 'name' => 'Jepang',            'max' => 10],
        ['code' => '+82',  'iso' => 'kr', 'name' => 'Korea Selatan',     'max' => 10],
        ['code' => '+86',  'iso' => 'cn', 'name' => 'Tiongkok',          'max' => 11],
        ['code' => '+91',  'iso' => 'in', 'name' => 'India',             'max' => 10],
        ['code' => '+1',   'iso' => 'us', 'name' => 'Amerika Serikat',   'max' => 10],
        ['code' => '+44',  'iso' => 'gb', 'name' => 'Inggris',           'max' => 10],
        ['code' => '+61',  'iso' => 'au', 'name' => 'Australia',         'max' => 9],
        ['code' => '+49',  'iso' => 'de', 'name' => 'Jerman',            'max' => 11],
        ['code' => '+33',  'iso' => 'fr', 'name' => 'Prancis',           'max' => 9],
        ['code' => '+966', 'iso' => 'sa', 'name' => 'Arab Saudi',        'max' => 9],
    ];

    $countriesByCode = collect($countries)->keyBy('code');
@endphp

<div class="formal-card animate-section">
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-pen-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Penulis Koleksi Buku</h6>
                <small class="text-muted" id="authorTotalInfo">
                    Total tercatat: <strong>{{ $authors->total() }}</strong> penulis terdaftar
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            {{-- Tombol Hapus Terpilih (muncul otomatis saat ada ceklis) --}}
            <button type="button" id="btnBulkDeleteAuthor"
                    class="btn btn-danger btn-sm btn-smooth btn-bulk-delete-author fw-semibold shadow-sm d-none"
                    data-bs-toggle="modal" data-bs-target="#bulkDeleteAuthorModal">
                <i class="bi bi-trash3 me-1"></i> Hapus Terpilih (<span id="selectedAuthorCount">0</span>)
            </button>

            <form action="{{ route('authors.index') }}" method="GET" id="authorSearchForm" class="author-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="authorSearchInput"
                           class="search-field"
                           placeholder="Ketik nama, email, no. tlp..."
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

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-author fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addAuthorModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Penulis
            </button>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination --}}
    <div id="authorTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th style="width: 48px;" class="text-center">
                            <input type="checkbox" class="form-check-input author-cb" id="checkAllAuthors" title="Pilih Semua">
                        </th>
                        <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                        <th>Nama Penulis</th>
                        <th class="d-none d-md-table-cell">Kontak / Identitas Pembeda</th>
                        <th class="d-none d-lg-table-cell">Ditambahkan Pada</th>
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
                            $isDuplicateName = ($nameCounts[mb_strtolower(trim($author->nama_penulis))] ?? 0) > 1;
                            $labelHapus = $author->label_lengkap ?? $author->nama_penulis;
                        @endphp
                        <tr>
                            <td class="text-center">
                                <input type="checkbox"
                                       class="form-check-input author-cb author-row-checkbox"
                                       value="{{ $author->id }}"
                                       data-name="{{ $author->nama_penulis }}"
                                       title="Pilih {{ $author->nama_penulis }}">
                            </td>
                            <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $authors->firstItem() + $index }}</td>
                            <td>
                                <div class="d-flex align-items-center gap-2 gap-md-3">
                                    <span class="author-avatar">{{ strtoupper($inisial ?: 'P') }}</span>
                                    <div>
                                        <div class="d-flex flex-wrap align-items-center gap-1">
                                            <span class="fw-semibold text-dark">{{ $author->nama_penulis }}</span>
                                            @if ($isDuplicateName)
                                                <span class="badge bg-info bg-opacity-10 text-info border border-info border-opacity-25"
                                                      style="font-size: 0.68rem;">
                                                    Nama Sama &bull; ID #{{ $author->id }}
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Tampilan ringkas kontak saat dibuka di layar HP (< md) --}}
                                        <div class="d-md-none mt-1 d-flex flex-wrap gap-1">
                                            @if ($author->email)
                                                <small class="text-primary" style="font-size: 0.74rem;">
                                                    <i class="bi bi-envelope me-1"></i>{{ $author->email }}
                                                </small>
                                            @endif
                                            @if ($author->no_telepon)
                                                <small class="text-muted" style="font-size: 0.74rem;">
                                                    <i class="bi bi-telephone me-1"></i>{{ $author->no_telepon }}
                                                </small>
                                            @endif
                                            @if (!$author->email && !$author->no_telepon)
                                                <small class="text-muted fst-italic" style="font-size: 0.73rem;">Tanpa kontak pembeda</small>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if ($author->email || $author->no_telepon)
                                    <div class="d-flex flex-wrap gap-1">
                                        @if ($author->email)
                                            <span class="contact-pill">
                                                <i class="bi bi-envelope-fill text-primary"></i>
                                                <span>{{ $author->email }}</span>
                                            </span>
                                        @endif
                                        @if ($author->no_telepon)
                                            <span class="contact-pill">
                                                <i class="bi bi-telephone-fill text-success"></i>
                                                <span>{{ $author->no_telepon }}</span>
                                            </span>
                                        @endif
                                    </div>
                                @else
                                    <span class="text-muted small fst-italic">-</span>
                                @endif
                            </td>
                            <td class="text-muted small d-none d-lg-table-cell">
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
                                            data-delete-url="{{ route('authors.destroy', $author->id) }}"
                                            data-action="{{ route('authors.destroy', $author->id) }}"
                                            data-delete-message="Apakah Anda yakin ingin menghapus penulis '{{ $labelHapus }}'?"
                                            data-message="Apakah Anda yakin ingin menghapus penulis '{{ $labelHapus }}'?">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-md-none" style="font-size: 0.75rem;">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-person-lines-fill text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Data Penulis</div>
                                <small class="d-block mb-3">
                                    {{ $search ? 'Tidak ditemukan penulis yang sesuai dengan kata kunci "' . $search . '".' : 'Silakan tambahkan data penulis baru untuk melengkapi katalog buku.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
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
</div>

{{-- Modal Konfirmasi Hapus Banyak Penulis --}}
<div class="modal fade modal-formal" id="bulkDeleteAuthorModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('authors.bulkDestroy') }}" method="POST" id="bulkDeleteAuthorForm"
              class="modal-content author-submit-form overflow-hidden">
            @csrf
            @method('DELETE')
            <div id="bulkDeleteAuthorInputs"></div>

            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #991b1b 0%, #dc2626 100%);">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-exclamation-triangle me-2"></i>Hapus Penulis Terpilih
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <p class="mb-2 text-dark">
                    Anda yakin ingin menghapus <strong id="bulkDeleteAuthorModalCount" class="text-danger">0</strong> data penulis berikut?
                </p>
                <div class="d-flex flex-wrap gap-1 p-2 bg-light border rounded-3"
                     id="bulkDeleteAuthorPreview" style="max-height: 150px; overflow-y: auto;"></div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-smooth px-4 fw-semibold btn-submit-author">
                    <i class="bi bi-trash3 me-1"></i> Ya, Hapus Semua
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Kontainer Modal Edit Penulis --}}
<div id="authorEditModalsContainer">
    @foreach ($authors as $author)
    @php
        $isEditError = old('_modal') === 'edit_' . $author->id;
        $rawPhone = (string) ($author->no_telepon ?? '');
        $detectedCode = '+62';
        $detectedNumber = $rawPhone;

        $sortedCodes = collect($countries)->pluck('code')->sortByDesc(fn($c) => strlen($c))->values();
        foreach ($sortedCodes as $code) {
            if (str_starts_with($rawPhone, $code)) {
                $detectedCode = $code;
                $detectedNumber = trim(substr($rawPhone, strlen($code)));
                break;
            }
        }

        $selectedEditCode = $isEditError ? old('country_code', '+62') : $detectedCode;
        $selectedEditCountry = $countriesByCode[$selectedEditCode] ?? $countries[0];
        $selectedEditPhone = $isEditError ? old('no_telepon') : $detectedNumber;
    @endphp
    <div class="modal fade modal-formal auto-open-modal" id="editAuthorModal{{ $author->id }}" tabindex="-1" aria-hidden="true"
         data-auto-open="{{ $isEditError ? '1' : '0' }}">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('authors.update', $author->id) }}" method="POST" class="modal-content author-submit-form" novalidate>
                @csrf
                @method('PUT')
                <input type="hidden" name="_modal" value="edit_{{ $author->id }}">
                <div class="modal-header bg-light border-bottom py-3">
                    <h5 class="modal-title fs-6 fw-bold text-dark">
                        <i class="bi bi-pencil-square text-warning me-2"></i>Edit Data Penulis
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4 bg-white">
                    <div class="mb-3">
                        <label for="editAuthor{{ $author->id }}" class="form-label small fw-semibold text-dark">
                            Nama Penulis <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="editAuthor{{ $author->id }}" name="nama_penulis"
                               class="form-control {{ $isEditError && $errors->has('nama_penulis') ? 'is-invalid' : '' }}"
                               value="{{ $isEditError ? old('nama_penulis') : $author->nama_penulis }}" required>
                        @if ($isEditError && $errors->has('nama_penulis'))
                            <div class="invalid-feedback">{{ $errors->first('nama_penulis') }}</div>
                        @endif
                    </div>

                    <div class="mb-3">
                        <label for="editAuthorEmail{{ $author->id }}" class="form-label small fw-semibold text-dark">
                            Email Penulis <span class="text-muted fw-normal">(Pembeda jika nama sama)</span>
                        </label>
                        <input type="email" id="editAuthorEmail{{ $author->id }}" name="email"
                               class="form-control {{ $isEditError && $errors->has('email') ? 'is-invalid' : '' }}"
                               value="{{ $isEditError ? old('email') : $author->email }}"
                               placeholder="Contoh: penulis@email.com">
                        @if ($isEditError && $errors->has('email'))
                            <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                        @endif
                    </div>

                    <div class="mb-0">
                        <label for="editAuthorPhone{{ $author->id }}" class="form-label small fw-semibold text-dark">
                            No. Telepon <span class="text-muted fw-normal">(Opsional)</span>
                        </label>
                        <div class="country-phone-group dropdown">
                            <input type="hidden" name="country_code" class="country-code-input" value="{{ $selectedEditCountry['code'] }}">
                            <button type="button" class="country-picker-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                                <img src="https://flagcdn.com/w40/{{ $selectedEditCountry['iso'] }}.png"
                                     alt="{{ $selectedEditCountry['name'] }}"
                                     class="country-flag-img selected-flag-img">
                                <span class="selected-code-text">{{ $selectedEditCountry['code'] }}</span>
                            </button>
                            <ul class="dropdown-menu country-dropdown-menu">
                                @foreach ($countries as $country)
                                    <li>
                                        <button type="button"
                                                class="dropdown-item country-option-item {{ $selectedEditCountry['code'] === $country['code'] ? 'active' : '' }}"
                                                data-code="{{ $country['code'] }}"
                                                data-iso="{{ $country['iso'] }}"
                                                data-name="{{ $country['name'] }}"
                                                data-max="{{ $country['max'] }}">
                                            <span class="d-flex align-items-center gap-2">
                                                <img src="https://flagcdn.com/w40/{{ $country['iso'] }}.png"
                                                     alt="{{ $country['name'] }}"
                                                     class="country-flag-img">
                                                <span>{{ $country['name'] }}</span>
                                            </span>
                                            <span class="fw-bold text-muted small">{{ $country['code'] }}</span>
                                        </button>
                                    </li>
                                @endforeach
                            </ul>
                            <input type="tel" id="editAuthorPhone{{ $author->id }}" name="no_telepon"
                                   inputmode="tel" pattern="[0-9\-]*"
                                   maxlength="{{ $selectedEditCountry['max'] + 3 }}"
                                   data-max-digits="{{ $selectedEditCountry['max'] }}"
                                   class="form-control phone-only-input {{ $isEditError && $errors->has('no_telepon') ? 'is-invalid' : '' }}"
                                   value="{{ $selectedEditPhone }}"
                                   placeholder="Maks. {{ $selectedEditCountry['max'] }} digit angka" autocomplete="off">
                        </div>
                        <small class="text-muted phone-limit-hint d-block mt-1"></small>
                        @if ($isEditError && $errors->has('no_telepon'))
                            <div class="text-danger small mt-1">{{ $errors->first('no_telepon') }}</div>
                        @endif
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold btn-submit-author">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
    @endforeach
</div>

{{-- Modal Tambah Penulis --}}
@php
    $isAddError = old('_modal') === 'add';
    $selectedAddCode = $isAddError ? old('country_code', '+62') : '+62';
    $selectedAddCountry = $countriesByCode[$selectedAddCode] ?? $countries[0];
@endphp
<div class="modal fade modal-formal auto-open-modal" id="addAuthorModal" tabindex="-1" aria-hidden="true"
     data-auto-open="{{ $isAddError ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('authors.store') }}" method="POST" class="modal-content author-submit-form" novalidate>
            @csrf
            <input type="hidden" name="_modal" value="add">
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-plus-circle-fill me-2"></i>Tambah Penulis Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                <div class="mb-3">
                    <label for="addAuthor" class="form-label small fw-semibold text-dark">
                        Nama Penulis <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="addAuthor" name="nama_penulis"
                           class="form-control {{ $isAddError && $errors->has('nama_penulis') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('nama_penulis') : '' }}"
                           placeholder="Contoh: Tere Liye" required>
                    @if ($isAddError && $errors->has('nama_penulis'))
                        <div class="invalid-feedback">{{ $errors->first('nama_penulis') }}</div>
                    @endif
                </div>

                <div class="mb-3">
                    <label for="addAuthorEmail" class="form-label small fw-semibold text-dark">
                        Email Penulis <span class="text-muted fw-normal">(Pembeda jika nama sama)</span>
                    </label>
                    <input type="email" id="addAuthorEmail" name="email"
                           class="form-control {{ $isAddError && $errors->has('email') ? 'is-invalid' : '' }}"
                           value="{{ $isAddError ? old('email') : '' }}"
                           placeholder="Contoh: tereliye@email.com">
                    @if ($isAddError && $errors->has('email'))
                        <div class="invalid-feedback">{{ $errors->first('email') }}</div>
                    @endif
                </div>

                <div class="mb-0">
                    <label for="addAuthorPhone" class="form-label small fw-semibold text-dark">
                        No. Telepon <span class="text-muted fw-normal">(Opsional)</span>
                    </label>
                    <div class="country-phone-group dropdown">
                        <input type="hidden" name="country_code" class="country-code-input" value="{{ $selectedAddCountry['code'] }}">
                        <button type="button" class="country-picker-btn dropdown-toggle" data-bs-toggle="dropdown" aria-expanded="false">
                            <img src="https://flagcdn.com/w40/{{ $selectedAddCountry['iso'] }}.png"
                                 alt="{{ $selectedAddCountry['name'] }}"
                                 class="country-flag-img selected-flag-img">
                            <span class="selected-code-text">{{ $selectedAddCountry['code'] }}</span>
                        </button>
                        <ul class="dropdown-menu country-dropdown-menu">
                            @foreach ($countries as $country)
                                <li>
                                    <button type="button"
                                            class="dropdown-item country-option-item {{ $selectedAddCountry['code'] === $country['code'] ? 'active' : '' }}"
                                            data-code="{{ $country['code'] }}"
                                            data-iso="{{ $country['iso'] }}"
                                            data-name="{{ $country['name'] }}"
                                            data-max="{{ $country['max'] }}">
                                        <span class="d-flex align-items-center gap-2">
                                            <img src="https://flagcdn.com/w40/{{ $country['iso'] }}.png"
                                                 alt="{{ $country['name'] }}"
                                                 class="country-flag-img">
                                            <span>{{ $country['name'] }}</span>
                                        </span>
                                        <span class="fw-bold text-muted small">{{ $country['code'] }}</span>
                                    </button>
                                </li>
                            @endforeach
                        </ul>
                        <input type="tel" id="addAuthorPhone" name="no_telepon"
                               inputmode="tel" pattern="[0-9\-]*"
                               maxlength="{{ $selectedAddCountry['max'] + 3 }}"
                               data-max-digits="{{ $selectedAddCountry['max'] }}"
                               class="form-control phone-only-input {{ $isAddError && $errors->has('no_telepon') ? 'is-invalid' : '' }}"
                               value="{{ $isAddError ? old('no_telepon') : '' }}"
                               placeholder="Maks. {{ $selectedAddCountry['max'] }} digit angka" autocomplete="off">
                    </div>
                    <small class="text-muted phone-limit-hint d-block mt-1"></small>
                    @if ($isAddError && $errors->has('no_telepon'))
                        <div class="text-danger small mt-1">{{ $errors->first('no_telepon') }}</div>
                    @endif
                    <div class="form-text small mt-1">
                        Jika ada penulis dengan nama sama, isi <strong>Email</strong> atau <strong>No. Telepon</strong> sebagai pembeda.
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold shadow-sm btn-submit-author">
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

        // 0. Pembatasan Digit Maksimal Per Negara (berbasis jumlah angka 0-9)
        const COUNTRY_MAX_DIGITS = {
            '+62': 13,  // Indonesia  (total 15 dengan +62)
            '+60': 10,  // Malaysia   (total 12 dengan +60)
            '+65': 8,   // Singapura  (total 10 dengan +65)
            '+673': 7,  // Brunei     (total 10 dengan +673)
            '+66': 9,   // Thailand   (total 11 dengan +66)
            '+63': 10,  // Filipina   (total 12 dengan +63)
            '+81': 10,  // Jepang     (total 12 dengan +81)
            '+82': 10,  // Korea      (total 12 dengan +82)
            '+86': 11,  // Tiongkok   (total 13 dengan +86)
            '+91': 10,  // India      (total 12 dengan +91)
            '+1': 10,   // AS         (total 11 dengan +1)
            '+44': 10,  // Inggris    (total 12 dengan +44)
            '+61': 9,   // Australia  (total 11 dengan +61)
            '+49': 11,  // Jerman     (total 13 dengan +49)
            '+33': 9,   // Prancis    (total 11 dengan +33)
            '+966': 9,  // Arab Saudi (total 12 dengan +966)
        };

        const PHONE_SELECTOR = '.phone-only-input, input[name="no_telepon"]';

        function getPhoneMaxDigits(input) {
            const group = input.closest('.country-phone-group');
            const codeInput = group ? group.querySelector('.country-code-input') : null;
            const code = codeInput ? codeInput.value : '+62';
            return COUNTRY_MAX_DIGITS[code] || 13;
        }

        function cleanPhone(value, maxDigits) {
            const filtered = String(value || '').replace(/[^0-9-]/g, '').replace(/^0+/, '');
            if (!maxDigits) return filtered;

            let result = '';
            let digitCount = 0;
            for (const ch of filtered) {
                if (ch >= '0' && ch <= '9') {
                    if (digitCount >= maxDigits) break;
                    digitCount++;
                }
                result += ch;
            }
            return result;
        }

        function syncPhoneLimitUI(group) {
            if (!group) return;
            const phoneInput = group.querySelector(PHONE_SELECTOR);
            const codeInput = group.querySelector('.country-code-input');
            if (!phoneInput) return;

            const code = codeInput ? codeInput.value : '+62';
            const maxDigits = COUNTRY_MAX_DIGITS[code] || 13;
            const codeDigitLen = code.replace(/\D/g, '').length;

            phoneInput.setAttribute('data-max-digits', maxDigits);
            phoneInput.setAttribute('maxlength', maxDigits + 3);
            phoneInput.setAttribute('placeholder', `Maks. ${maxDigits} digit angka`);

            const cleaned = cleanPhone(phoneInput.value, maxDigits);
            if (phoneInput.value !== cleaned) {
                phoneInput.value = cleaned;
            }

            const hint = group.parentElement ? group.parentElement.querySelector('.phone-limit-hint') : null;
            if (hint) {
                hint.textContent = `Maksimal ${maxDigits} digit angka (total ${maxDigits + codeDigitLen} digit termasuk ${code}).`;
            }
        }

        document.querySelectorAll('.country-phone-group').forEach(syncPhoneLimitUI);

        // Pilihan Negara & Bendera (Event Delegation agar tetap aktif saat AJAX search/pagination)
        document.addEventListener('click', function (e) {
            const optionBtn = e.target.closest('.country-option-item');
            if (!optionBtn) return;

            const group = optionBtn.closest('.country-phone-group');
            if (!group) return;

            const code = optionBtn.getAttribute('data-code');
            const iso = optionBtn.getAttribute('data-iso');
            const name = optionBtn.getAttribute('data-name');

            const hiddenInput = group.querySelector('.country-code-input');
            const flagImg = group.querySelector('.selected-flag-img');
            const codeText = group.querySelector('.selected-code-text');
            const phoneInput = group.querySelector(PHONE_SELECTOR);

            if (hiddenInput) hiddenInput.value = code;
            if (flagImg) {
                flagImg.src = `https://flagcdn.com/w40/${iso}.png`;
                flagImg.alt = name;
            }
            if (codeText) codeText.textContent = code;

            group.querySelectorAll('.country-option-item').forEach(function (item) {
                item.classList.remove('active');
            });
            optionBtn.classList.add('active');

            syncPhoneLimitUI(group);
            if (phoneInput) phoneInput.focus();
        });

        // 1. Blokir ketikan selain angka/strip & blokir jika sudah mencapai batas digit negara
        document.addEventListener('keydown', function (e) {
            const target = e.target;
            if (!target || !target.matches(PHONE_SELECTOR)) return;

            if (
                e.ctrlKey || e.metaKey || e.altKey ||
                ['Backspace', 'Delete', 'Tab', 'Escape', 'Enter', 'ArrowLeft', 'ArrowRight', 'ArrowUp', 'ArrowDown', 'Home', 'End'].includes(e.key)
            ) {
                return;
            }

            if (!/^[0-9-]$/.test(e.key)) {
                e.preventDefault();
                return;
            }

            if (/^[0-9]$/.test(e.key)) {
                const maxDigits = getPhoneMaxDigits(target);
                const selectedText = target.value.slice(target.selectionStart, target.selectionEnd);
                const currentDigits = target.value.replace(/[^0-9]/g, '').length - selectedText.replace(/[^0-9]/g, '').length;
                if (currentDigits >= maxDigits) {
                    e.preventDefault();
                }
            }
        });

        document.addEventListener('beforeinput', function (e) {
            const target = e.target;
            if (!target || !target.matches(PHONE_SELECTOR)) return;

            if (e.data && /[^0-9-]/.test(e.data)) {
                e.preventDefault();
            }
        });

        document.addEventListener('input', function (e) {
            const target = e.target;
            if (!target || !target.matches(PHONE_SELECTOR)) return;

            const maxDigits = getPhoneMaxDigits(target);
            const cleaned = cleanPhone(target.value, maxDigits);
            if (target.value !== cleaned) {
                target.value = cleaned;
            }
        });

        // 2. Fitur Pilih Banyak & Hapus Massal Penulis (Event Delegation agar kompatibel dengan AJAX Live Search)
        const btnBulkDelete = document.getElementById('btnBulkDeleteAuthor');
        const selectedCountEl = document.getElementById('selectedAuthorCount');
        const modalCountEl = document.getElementById('bulkDeleteAuthorModalCount');
        const previewEl = document.getElementById('bulkDeleteAuthorPreview');
        const inputsEl = document.getElementById('bulkDeleteAuthorInputs');

        function syncAuthorBulkUI() {
            const checkAll = document.getElementById('checkAllAuthors');
            const rowCheckboxes = Array.from(document.querySelectorAll('.author-row-checkbox'));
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
            if (e.target && e.target.id === 'checkAllAuthors') {
                const isChecked = e.target.checked;
                document.querySelectorAll('.author-row-checkbox').forEach(cb => {
                    cb.checked = isChecked;
                });
                syncAuthorBulkUI();
                return;
            }

            if (e.target && e.target.classList.contains('author-row-checkbox')) {
                syncAuthorBulkUI();
            }
        });

        syncAuthorBulkUI();

        // 3. Anti-Spam Submit ("Menyimpan...") pada Modal Create, Edit & Hapus Massal Penulis
        document.addEventListener('submit', function (e) {
            const form = e.target.closest('.author-submit-form');
            if (!form) return;

            form.querySelectorAll(PHONE_SELECTOR).forEach(function (input) {
                input.value = cleanPhone(input.value, getPhoneMaxDigits(input));
            });

            const submitBtn = form.querySelector('.btn-submit-author');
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

        // 4. Live Search & AJAX Pagination
        const searchForm = document.getElementById('authorSearchForm');
        const searchInput = document.getElementById('authorSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('authorTableWrapper');
        const modalsContainer = document.getElementById('authorEditModalsContainer');
        const totalInfo = document.getElementById('authorTotalInfo');
        const searchIcon = document.getElementById('searchIcon');
        const searchSpinner = document.getElementById('searchSpinner');

        let debounceTimer = null;
        let currentController = null;

        function setLoading(loading) {
            if (loading) {
                if (tableWrapper) tableWrapper.classList.add('is-loading');
                if (searchIcon) searchIcon.classList.add('d-none');
                if (searchSpinner) searchSpinner.classList.remove('d-none');
            } else {
                if (tableWrapper) tableWrapper.classList.remove('is-loading');
                if (searchIcon) searchIcon.classList.remove('d-none');
                if (searchSpinner) searchSpinner.classList.add('d-none');
            }
        }

        function fetchAuthors(url) {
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

                const newTableWrapper = doc.getElementById('authorTableWrapper');
                const newModalsContainer = doc.getElementById('authorEditModalsContainer');
                const newTotalInfo = doc.getElementById('authorTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                }
                if (newModalsContainer && modalsContainer) {
                    modalsContainer.innerHTML = newModalsContainer.innerHTML;
                    document.querySelectorAll('.country-phone-group').forEach(syncPhoneLimitUI);
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                syncAuthorBulkUI();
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
            fetchAuthors(url.toString());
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
            const pageLink = e.target.closest('#authorTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchAuthors(pageLink.getAttribute('href'));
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