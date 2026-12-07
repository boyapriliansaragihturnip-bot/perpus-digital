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
        width: 38px;
        height: 38px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Search Input */
    .search-group .form-control {
        border-color: #cbd5e1;
        transition: var(--smooth-transition);
    }
    .search-group .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        z-index: 2;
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

        /* Search Bar 1 Baris Rapi & Proporsional */
        .search-group {
            width: 100% !important;
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 0.4rem !important;
        }
        .search-group .input-group {
            flex: 1 1 auto !important;
            min-width: 0 !important;
        }
        .search-group .form-control {
            height: 38px !important;
            font-size: 0.875rem !important;
            min-width: 0 !important;
        }
        .search-group .btn {
            height: 38px !important;
            padding-left: 0.85rem !important;
            padding-right: 0.85rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        /* Tombol Utama Proses Pengembalian Full-Width */
        .btn-add-mobile {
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
        .formal-card > .bg-light.border-top {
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
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-journal-check"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Riwayat Transaksi Pengembalian Buku</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $pengembalianList->total() }}</strong> transaksi pengembalian</small>
            </div>
        </div>

        <div class="d-flex flex-column flex-sm-row align-items-stretch align-items-sm-center gap-2 header-actions-wrapper">
            <form action="{{ route('pengembalian.index') }}" method="GET" class="d-flex gap-1 search-group">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari kode kembali / pinjam / anggota..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0; min-width: 240px;">
                </div>
                <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white fw-semibold">Cari</button>
                @if ($search)
                    <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Pencarian">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <a href="{{ route('pengembalian.create') }}" class="btn btn-success btn-sm btn-smooth px-3 py-2 fw-semibold shadow-sm text-nowrap btn-add-mobile">
                <i class="bi bi-plus-lg me-1"></i> Proses Pengembalian
            </a>
        </div>
    </div>

    {{-- Tabel Data Pengembalian --}}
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
                                <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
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
@endsection