@extends('layouts.app')

@section('title', 'Data Peminjaman')
@section('page-title', 'Transaksi Peminjaman Buku')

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

    .peminjaman-search-form {
        display: flex;
        align-items: center;
        gap: 0.55rem;
    }

    /* Kotak Live Search Modern & Menyatu Utuh */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 250px;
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

    /* Select Filter Status */
    .live-status-select {
        height: 36px;
        width: 175px;
        border-color: #cbd5e1;
        border-radius: 0.65rem;
        font-size: 0.86rem;
        color: #1e293b;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .live-status-select:hover {
        border-color: #94a3b8;
    }

    .live-status-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    .header-divider {
        width: 1px;
        height: 24px;
        background-color: #cbd5e1;
        margin: 0 0.15rem;
    }

    .btn-add-peminjaman {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #peminjamanTableWrapper {
        transition: opacity 0.2s ease;
    }
    #peminjamanTableWrapper.is-loading {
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
    .table-formal tbody tr.row-overdue {
        background-color: #fffafb;
    }
    .table-formal tbody tr.row-overdue:hover {
        background-color: #fff1f2;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badge Kode Peminjaman */
    .loan-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.28rem 0.6rem;
        border-radius: 0.45rem;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-block;
    }

    /* Avatar Inisial Anggota */
    .member-avatar {
        width: 34px;
        height: 34px;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Badge Eksemplar */
    .exemplar-pill {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.28rem 0.65rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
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
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .status-done {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-overdue {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
        font-size: 0.7rem;
        padding: 0.2rem 0.55rem;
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

    @media (max-width: 1199.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .peminjaman-search-form {
            flex: 1 1 380px;
        }
        .live-search-box {
            flex: 1;
            width: auto;
        }
        .header-divider {
            display: none;
        }
    }

    /* Mobile UI Enhancement */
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

        .peminjaman-search-form {
            width: 100% !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.45rem !important;
        }

        .live-search-box,
        .live-status-select {
            width: 100% !important;
            height: 38px !important;
        }

        .btn-add-peminjaman {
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
        .loan-code-badge-sm {
            padding: 0.16rem 0.45rem;
            font-size: 0.72rem;
            border-radius: 0.35rem;
        }
        .status-pill-sm {
            padding: 0.18rem 0.5rem;
            font-size: 0.7rem;
        }

        .table-formal tbody td:last-child {
            vertical-align: top !important;
            padding-top: 0.8rem !important;
            width: 105px !important;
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
            gap: 0.25rem;
        }

        #peminjamanTableWrapper > .bg-light.border-top {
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
    }
</style>
@endpush

@section('content')
@php
    $isStaff = in_array(Auth::user()->role->name_role ?? '', ['admin', 'petugas']);
@endphp

{{-- Notifikasi Sukses / Error --}}
@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 animate-section">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 animate-section">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

<div class="formal-card animate-section">
    {{-- Header Kartu & Live Search --}}
    <div class="formal-card-header d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-arrow-up"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Transaksi Peminjaman Buku</h6>
                <small class="text-muted" id="peminjamanTotalInfo">
                    Total tercatat: <strong>{{ $peminjamanList->total() }}</strong> transaksi peminjaman
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('peminjaman.index') }}" method="GET" id="peminjamanSearchForm" class="peminjaman-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="peminjamanSearchInput"
                           class="search-field"
                           placeholder="Ketik kode / nama anggota..."
                           value="{{ $search }}"
                           autocomplete="off">
                    <button type="button" id="btnClearSearch"
                            class="btn-clear-search {{ $search ? '' : 'd-none' }}"
                            title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>

                <select name="status" id="peminjamanStatusSelect" class="form-select form-select-sm live-status-select">
                    <option value="">-- Semua Status --</option>
                    <option value="aktif" {{ $status == 'aktif' ? 'selected' : '' }}>Aktif (Dipinjam)</option>
                    <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai (Kembali)</option>
                </select>
            </form>

            @if ($isStaff)
                <span class="header-divider"></span>
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm btn-smooth btn-add-peminjaman fw-semibold shadow-sm text-nowrap">
                    <i class="bi bi-plus-lg me-1"></i> Peminjaman Baru
                </a>
            @endif
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination --}}
    <div id="peminjamanTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th class="d-none d-md-table-cell">Kode Peminjaman</th>
                        <th>Anggota Peminjam</th>
                        <th class="d-none d-lg-table-cell">Tgl Pinjam</th>
                        <th class="d-none d-md-table-cell">Jatuh Tempo</th>
                        <th class="d-none d-lg-table-cell">Item Buku</th>
                        <th class="d-none d-xl-table-cell">Petugas</th>
                        <th class="d-none d-md-table-cell">Status</th>
                        <th class="text-end" style="width: 265px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjamanList as $trx)
                        @php
                            $today = \Carbon\Carbon::now()->startOfDay();
                            $dueDate = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->startOfDay();
                            $isOverdue = $trx->status === 'aktif' && $today->gt($dueDate);
                            $overdueDays = $isOverdue ? $dueDate->diffInDays($today) : 0;
                            $namaAnggota = $trx->member->user->nama_lengkap ?? '-';
                        @endphp
                        <tr class="{{ $isOverdue ? 'row-overdue' : '' }}">
                            <td class="d-none d-md-table-cell">
                                <span class="loan-code-badge">{{ $trx->kode_peminjaman }}</span>
                            </td>
                            <td>
                                <div class="d-flex align-items-start align-items-md-center gap-2">
                                    <span class="member-avatar d-none d-sm-inline-flex">
                                        {{ strtoupper(mb_substr($namaAnggota, 0, 1)) }}
                                    </span>
                                    <div class="w-100">
                                        <div class="fw-semibold text-dark">{{ $namaAnggota }}</div>
                                        <div class="small text-muted d-none d-md-block">{{ $trx->member->no_kartu_anggota ?? '-' }}</div>

                                        {{-- Ringkasan Kode Transaksi, Status & Jumlah Item khusus HP (< 768px) --}}
                                        <div class="d-flex flex-wrap align-items-center gap-1 mt-1 d-md-none">
                                            <span class="loan-code-badge loan-code-badge-sm">{{ $trx->kode_peminjaman }}</span>
                                            @if ($trx->status === 'aktif')
                                                <span class="status-pill status-pill-sm status-active">
                                                    <i class="bi bi-clock-fill"></i> Aktif
                                                </span>
                                            @else
                                                <span class="status-pill status-pill-sm status-done">
                                                    <i class="bi bi-check-circle-fill"></i> Selesai
                                                </span>
                                            @endif
                                            <span class="text-muted" style="font-size: 0.72rem;">
                                                - {{ $trx->details->count() }} Buku
                                            </span>
                                        </div>

                                        {{-- Info Jatuh Tempo ringkas di HP (< 768px) --}}
                                        <div class="mt-1 d-md-none" style="font-size: 0.74rem;">
                                            <span class="text-muted">Tempo: </span>
                                            <span class="fw-semibold {{ $isOverdue ? 'text-danger' : 'text-dark' }}">
                                                {{ $dueDate->format('d M Y') }}
                                            </span>
                                            @if ($isOverdue)
                                                <span class="status-pill status-overdue ms-1">
                                                    <i class="bi bi-exclamation-triangle-fill"></i> Telat {{ $overdueDays }} Hari
                                                </span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary small d-none d-lg-table-cell">
                                {{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d M Y') }}
                            </td>
                            <td class="d-none d-md-table-cell">
                                <div class="small fw-semibold {{ $isOverdue ? 'text-danger' : 'text-dark' }}">
                                    {{ \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->format('d M Y') }}
                                </div>
                                @if ($isOverdue)
                                    <span class="status-pill status-overdue mt-1">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Telat {{ $overdueDays }} Hari
                                    </span>
                                @endif
                            </td>
                            <td class="d-none d-lg-table-cell">
                                <span class="exemplar-pill">
                                    <i class="bi bi-book"></i> {{ $trx->details->count() }} Eksemplar
                                </span>
                            </td>
                            <td class="small text-muted d-none d-xl-table-cell">
                                <i class="bi bi-person-badge me-1"></i>{{ $trx->petugas->nama_lengkap ?? '-' }}
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if ($trx->status === 'aktif')
                                    <span class="status-pill status-active">
                                        <i class="bi bi-clock-fill"></i> Aktif
                                    </span>
                                @else
                                    <span class="status-pill status-done">
                                        <i class="bi bi-check-circle-fill"></i> Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1 action-btn-group">
                                    <a href="{{ route('peminjaman.show', $trx->id) }}" class="btn btn-sm btn-outline-primary btn-smooth px-2" title="Lihat Detail">
                                        <i class="bi bi-eye me-1"></i> Detail
                                    </a>
                                    @if ($isStaff && $trx->status === 'aktif')
                                        <a href="{{ route('peminjaman.koreksi', $trx->id) }}" class="btn btn-sm btn-outline-warning text-dark btn-smooth px-2" title="Koreksi Peminjaman">
                                            <i class="bi bi-pencil-square me-1"></i> Koreksi
                                        </a>
                                        <a href="{{ route('pengembalian.create', ['peminjaman_id' => $trx->id]) }}" class="btn btn-sm btn-success btn-smooth px-2 fw-semibold" title="Proses Pengembalian">
                                            <i class="bi bi-arrow-return-left me-1"></i> Kembali
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-journal-x text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Transaksi Peminjaman</div>
                                <small class="d-block mb-3">
                                    {{ ($search || $status) ? 'Tidak ditemukan transaksi peminjaman sesuai kriteria filter Anda.' : 'Belum ada transaksi peminjaman buku yang tercatat.' }}
                                </small>
                                @if ($search || $status)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
                                @elseif ($isStaff)
                                    <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm btn-smooth px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Buat Peminjaman Baru
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($peminjamanList->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $peminjamanList->firstItem() }} - {{ $peminjamanList->lastItem() }} dari {{ $peminjamanList->total() }} transaksi
                </small>
                <div>
                    {{ $peminjamanList->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchForm = document.getElementById('peminjamanSearchForm');
        const searchInput = document.getElementById('peminjamanSearchInput');
        const statusSelect = document.getElementById('peminjamanStatusSelect');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('peminjamanTableWrapper');
        const totalInfo = document.getElementById('peminjamanTotalInfo');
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

        function fetchPeminjaman(url) {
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

                const newTableWrapper = doc.getElementById('peminjamanTableWrapper');
                const newTotalInfo = doc.getElementById('peminjamanTotalInfo');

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
                    console.error('Gagal memuat data peminjaman:', err);
                }
            })
            .finally(function () {
                setLoading(false);
            });
        }

        function triggerLiveSearch() {
            const keyword = searchInput ? searchInput.value.trim() : '';
            const status = statusSelect ? statusSelect.value : '';

            if (btnClear) {
                btnClear.classList.toggle('d-none', keyword === '');
            }

            const baseUrl = searchForm.getAttribute('action');
            const url = new URL(baseUrl, window.location.origin);

            if (keyword !== '') {
                url.searchParams.set('search', keyword);
            }
            if (status !== '') {
                url.searchParams.set('status', status);
            }

            fetchPeminjaman(url.toString());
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

        if (statusSelect) {
            statusSelect.addEventListener('change', function () {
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
            const pageLink = e.target.closest('#peminjamanTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchPeminjaman(pageLink.getAttribute('href'));
                return;
            }

            if (e.target.closest('.btn-reset-live')) {
                searchInput.value = '';
                if (statusSelect) statusSelect.value = '';
                searchInput.focus();
                triggerLiveSearch();
            }
        });
    });
</script>
@endpush