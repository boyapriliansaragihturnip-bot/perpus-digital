@extends('layouts.app')

@section('title', 'Data Pengembalian')
@section('page-title', 'Transaksi Pengembalian Buku')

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

    .pengembalian-search-form {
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

    .btn-add-pengembalian {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #pengembalianTableWrapper {
        transition: opacity 0.2s ease;
    }
    #pengembalianTableWrapper.is-loading {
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

    /* Badge Kode Transaksi */
    .return-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        padding: 0.28rem 0.6rem;
        border-radius: 0.45rem;
        font-size: 0.8rem;
        font-weight: 700;
        display: inline-block;
    }

    .loan-code-link {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.25rem 0.55rem;
        border-radius: 0.45rem;
        font-size: 0.78rem;
        font-weight: 600;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
        transition: var(--smooth-transition);
    }
    .loan-code-link:hover {
        background-color: #dbeafe;
        color: #1e3a8a;
    }

    /* Avatar Inisial Anggota */
    .member-avatar {
        width: 32px;
        height: 32px;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        font-weight: 700;
        font-size: 0.78rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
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
    .status-ontime {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-late {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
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
        .pengembalian-search-form {
            flex: 1 1 280px;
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

        .header-actions-wrapper {
            width: 100% !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.55rem !important;
        }

        .pengembalian-search-form {
            width: 100% !important;
        }

        .live-search-box {
            width: 100% !important;
            height: 38px !important;
        }

        /* Tombol Utama Proses Pengembalian Full-Width */
        .btn-add-pengembalian {
            width: 100% !important;
            height: 40px !important;
            display: flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 0.875rem !important;
        }

        /* Tabel Ringkas Tanpa Geser Samping */
        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem !important;
        }
        .return-code-badge-sm,
        .loan-code-link-sm {
            padding: 0.16rem 0.45rem;
            font-size: 0.72rem;
            border-radius: 0.35rem;
        }
        .status-pill-sm {
            padding: 0.18rem 0.5rem;
            font-size: 0.7rem;
        }

        /* Kolom Aksi Seragam di Sisi Kanan */
        .table-formal tbody td:last-child {
            vertical-align: top !important;
            padding-top: 0.8rem !important;
            width: 92px !important;
        }
        .table-formal tbody td:last-child .btn {
            width: 100%;
            padding: 0.35rem 0.5rem !important;
            font-size: 0.75rem !important;
            border-radius: 0.5rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }

        /* Pagination Rapi di Tengah */
        #pengembalianTableWrapper > .bg-light.border-top {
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
<div class="formal-card animate-section">
    {{-- Header Kartu & Live Search --}}
    <div class="formal-card-header d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-journal-check"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Riwayat Transaksi Pengembalian Buku</h6>
                <small class="text-muted" id="pengembalianTotalInfo">
                    Total tercatat: <strong>{{ $pengembalianList->total() }}</strong> transaksi pengembalian
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('pengembalian.index') }}" method="GET" id="pengembalianSearchForm" class="pengembalian-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="pengembalianSearchInput"
                           class="search-field"
                           placeholder="Ketik kode kembali / pinjam / anggota..."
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

            <a href="{{ route('pengembalian.create') }}" class="btn btn-success btn-sm btn-smooth btn-add-pengembalian fw-semibold shadow-sm text-nowrap">
                <i class="bi bi-plus-lg me-1"></i> Proses Pengembalian
            </a>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination (Diperbarui Otomatis Saat Pencarian) --}}
    <div id="pengembalianTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th class="d-none d-md-table-cell">Kode Pengembalian</th>
                        <th class="d-none d-lg-table-cell">Kode Peminjaman</th>
                        <th>Nama Anggota</th>
                        <th class="d-none d-lg-table-cell">Waktu Kembali</th>
                        <th class="d-none d-md-table-cell">Status Keterlambatan</th>
                        <th class="d-none d-xl-table-cell">Petugas Penerima</th>
                        <th class="text-end" style="width: 120px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pengembalianList as $ret)
                        @php
                            $namaAnggota = $ret->peminjaman->member->user->nama_lengkap ?? '-';
                        @endphp
                        <tr>
                            <td class="d-none d-md-table-cell">
                                <span class="return-code-badge">{{ $ret->kode_pengembalian }}</span>
                            </td>
                            <td class="d-none d-lg-table-cell">
                                @if ($ret->peminjaman)
                                    <a href="{{ route('peminjaman.show', $ret->peminjaman_id) }}" class="loan-code-link" title="Lihat Detail Peminjaman">
                                        {{ $ret->peminjaman->kode_peminjaman }}
                                        <i class="bi bi-box-arrow-up-right" style="font-size: 0.68rem;"></i>
                                    </a>
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                <div class="d-flex align-items-start align-items-md-center gap-2">
                                    <span class="member-avatar d-none d-sm-inline-flex">
                                        {{ strtoupper(mb_substr($namaAnggota, 0, 1)) }}
                                    </span>
                                    <div class="w-100">
                                        <div class="fw-semibold text-dark">{{ $namaAnggota }}</div>

                                        {{-- Ringkasan Kode Pengembalian & Status Keterlambatan khusus HP (< 768px) --}}
                                        <div class="d-flex flex-wrap align-items-center gap-1 mt-1 d-md-none">
                                            <span class="return-code-badge return-code-badge-sm">{{ $ret->kode_pengembalian }}</span>
                                            @if ($ret->terlambat_hari > 0)
                                                <span class="status-pill status-pill-sm status-late">
                                                    <i class="bi bi-exclamation-circle-fill"></i> Telat {{ $ret->terlambat_hari }} Hari
                                                </span>
                                            @else
                                                <span class="status-pill status-pill-sm status-ontime">
                                                    <i class="bi bi-check-circle-fill"></i> Tepat Waktu
                                                </span>
                                            @endif
                                        </div>

                                        {{-- Referensi Kode Peminjaman & Waktu Kembali ringkas (< 992px) --}}
                                        <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-lg-none" style="font-size: 0.74rem;">
                                            @if ($ret->peminjaman)
                                                <a href="{{ route('peminjaman.show', $ret->peminjaman_id) }}" class="loan-code-link loan-code-link-sm" title="Lihat Detail Peminjaman">
                                                    {{ $ret->peminjaman->kode_peminjaman }}
                                                    <i class="bi bi-box-arrow-up-right" style="font-size: 0.62rem;"></i>
                                                </a>
                                            @endif
                                            <span class="text-muted">
                                                <i class="bi bi-calendar2-check text-primary me-1"></i>{{ \Carbon\Carbon::parse($ret->waktu_kembali)->format('d M Y, H:i') }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="text-secondary small d-none d-lg-table-cell">
                                <i class="bi bi-calendar2-check text-primary me-1"></i>
                                {{ \Carbon\Carbon::parse($ret->waktu_kembali)->format('d M Y, H:i') }}
                            </td>
                            <td class="d-none d-md-table-cell">
                                @if ($ret->terlambat_hari > 0)
                                    <span class="status-pill status-late">
                                        <i class="bi bi-exclamation-circle-fill"></i> Terlambat {{ $ret->terlambat_hari }} Hari
                                    </span>
                                @else
                                    <span class="status-pill status-ontime">
                                        <i class="bi bi-check-circle-fill"></i> Tepat Waktu
                                    </span>
                                @endif
                            </td>
                            <td class="small text-muted d-none d-xl-table-cell">
                                <i class="bi bi-person-badge me-1"></i>{{ $ret->petugas->nama_lengkap ?? '-' }}
                            </td>
                            <td class="text-end">
                                <a href="{{ route('pengembalian.show', $ret->id) }}" class="btn btn-sm btn-outline-primary btn-smooth px-3">
                                    <i class="bi bi-eye me-1"></i> Detail
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-journal-x text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Transaksi Pengembalian</div>
                                <small class="d-block mb-3">
                                    {{ $search ? 'Tidak ditemukan transaksi dengan kata kunci "' . $search . '".' : 'Belum ada buku yang diproses pengembaliannya.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
                                @else
                                    <a href="{{ route('pengembalian.create') }}" class="btn btn-success btn-sm btn-smooth px-3">
                                        <i class="bi bi-plus-lg me-1"></i> Proses Pengembalian Pertama
                                    </a>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($pengembalianList->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $pengembalianList->firstItem() }} - {{ $pengembalianList->lastItem() }} dari {{ $pengembalianList->total() }} transaksi
                </small>
                <div>
                    {{ $pengembalianList->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const searchForm = document.getElementById('pengembalianSearchForm');
        const searchInput = document.getElementById('pengembalianSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('pengembalianTableWrapper');
        const totalInfo = document.getElementById('pengembalianTotalInfo');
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

        function fetchPengembalian(url) {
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

                const newTableWrapper = doc.getElementById('pengembalianTableWrapper');
                const newTotalInfo = doc.getElementById('pengembalianTotalInfo');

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
                    console.error('Gagal memuat hasil pencarian pengembalian:', err);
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
            fetchPengembalian(url.toString());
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
            const pageLink = e.target.closest('#pengembalianTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchPengembalian(pageLink.getAttribute('href'));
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