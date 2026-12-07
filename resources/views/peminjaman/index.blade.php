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
        width: 38px;
        height: 38px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Search & Filter Input */
    .search-group .form-control,
    .search-group .form-select {
        border-color: #cbd5e1;
        transition: var(--smooth-transition);
    }
    .search-group .form-control:focus,
    .search-group .form-select:focus {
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

    /* Mobile UI Enhancement */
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

        .search-group {
            width: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 0.45rem !important;
        }
        .search-group .input-group {
            width: 100% !important;
        }
        .search-group .form-control,
        .search-group .form-select {
            height: 38px !important;
            font-size: 0.875rem !important;
            min-width: 0 !important;
        }
        .filter-row-mobile {
            display: flex !important;
            width: 100% !important;
            gap: 0.4rem !important;
        }
        .filter-row-mobile .form-select {
            flex: 1 1 auto !important;
            width: auto !important;
        }
        .filter-row-mobile .btn {
            height: 38px !important;
            padding-left: 0.85rem !important;
            padding-right: 0.85rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .btn-add-mobile {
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
            width: 96px !important;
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
@php
    $isStaff = in_array(Auth::user()->role->name_role ?? '', ['admin', 'petugas']);
@endphp

{{-- Notifikasi Sukses --}}
@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 animate-section">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

<div class="formal-card animate-section">
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-arrow-up"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Transaksi Peminjaman Buku</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $peminjamanList->total() }}</strong> transaksi peminjaman</small>
            </div>
        </div>

        <div class="d-flex flex-column flex-md-row align-items-stretch align-items-md-center gap-2 header-actions-wrapper">
            <form action="{{ route('peminjaman.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 search-group">
                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari kode / nama anggota..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0; min-width: 210px;">
                </div>

                <div class="d-flex align-items-center gap-1 filter-row-mobile">
                    <select name="status" class="form-select form-select-sm" style="width: 170px; border-radius: 0.6rem;">
                        <option value="">-- Semua Status --</option>
                        <option value="aktif" {{ $status == 'aktif' ? 'selected' : '' }}>Aktif (Dipinjam)</option>
                        <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai (Kembali)</option>
                    </select>

                    <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white fw-semibold">Filter</button>
                    @if ($search || $status)
                        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
                            <i class="bi bi-arrow-counterclockwise"></i>
                        </a>
                    @endif
                </div>
            </form>

            @if ($isStaff)
                <a href="{{ route('peminjaman.create') }}" class="btn btn-primary btn-sm btn-smooth px-3 py-2 fw-semibold shadow-sm text-nowrap btn-add-mobile">
                    <i class="bi bi-plus-lg me-1"></i> Peminjaman Baru
                </a>
            @endif
        </div>
    </div>

    {{-- Tabel Data Peminjaman --}}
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
                    <th class="text-end" style="width: 190px;">Aksi</th>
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
                                            • {{ $trx->details->count() }} Buku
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
                                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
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
@endsection