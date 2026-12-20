@extends('layouts.app')

@section('title', 'Detail Peminjaman - ' . $peminjaman->kode_peminjaman)
@section('page-title', 'Detail Transaksi Peminjaman')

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

    .btn-back-formal {
        border-radius: 0.65rem;
        border: 1px solid var(--lib-border);
        background-color: var(--lib-surface);
        color: #334155;
        font-weight: 500;
        transition: var(--smooth-transition);
    }
    .btn-back-formal:hover {
        background-color: #f1f5f9;
        color: var(--lib-primary);
        border-color: #cbd5e1;
        transform: translateX(-3px);
    }

    .detail-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .section-card-header {
        background-color: #f8fafc;
        border-bottom: 1px solid var(--lib-border);
        padding: 1.1rem 1.35rem;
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

    .loan-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.3rem 0.7rem;
        border-radius: 0.5rem;
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: 0.3px;
    }

    .return-code-link {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        padding: 0.22rem 0.6rem;
        border-radius: 0.45rem;
        font-size: 0.85rem;
        font-weight: 700;
        text-decoration: none;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        transition: var(--smooth-transition);
    }
    .return-code-link:hover {
        background-color: #d1fae5;
        color: #065f46;
    }

    .meta-item {
        background-color: var(--lib-bg-subtle);
        border: 1px solid #f1f5f9;
        border-radius: 0.75rem;
        padding: 0.85rem 1.05rem;
        height: 100%;
        transition: var(--smooth-transition);
    }
    .meta-item:hover {
        background-color: #f1f5f9;
        border-color: #e2e8f0;
    }
    .meta-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.25rem;
    }
    .meta-value {
        font-size: 0.94rem;
        font-weight: 600;
        color: #0f172a;
    }

    .copy-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #f1f5f9;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        padding: 0.25rem 0.6rem;
        border-radius: 0.45rem;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-block;
    }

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
    .status-damaged {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
    }
    .status-lost {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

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

    .btn-smooth {
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
        font-weight: 500;
    }
    .btn-smooth:hover {
        transform: translateY(-1px);
    }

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

    @media (max-width: 767.98px) {
        .top-action-bar {
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.55rem !important;
        }
        .top-action-bar > a.btn {
            width: 100% !important;
            height: 38px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
        }
        .top-action-right {
            display: flex !important;
            width: 100% !important;
            gap: 0.5rem !important;
        }
        .top-action-right .btn {
            flex: 1 1 auto !important;
            height: 38px !important;
            display: inline-flex !important;
            align-items: center !important;
            justify-content: center !important;
            font-size: 0.82rem !important;
        }

        .section-card-header {
            padding: 1rem !important;
        }
        .status-badge-lg-mobile {
            font-size: 0.78rem !important;
            padding: 0.35rem 0.75rem !important;
        }

        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem !important;
        }
        .copy-code-badge-sm {
            padding: 0.16rem 0.45rem;
            font-size: 0.72rem;
            border-radius: 0.35rem;
        }
        .status-pill-sm {
            padding: 0.2rem 0.55rem;
            font-size: 0.72rem;
        }
    }

    @media print {
        .no-print, .sidebar, .navbar, footer {
            display: none !important;
        }
        .detail-card {
            box-shadow: none !important;
            border: 1px solid #cbd5e1 !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $role = Auth::user()->role->name_role ?? '';
    $isStaff = in_array($role, ['admin', 'petugas']);
    $today = \Carbon\Carbon::now()->startOfDay();
    $dueDate = \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
    $isOverdue = $peminjaman->status === 'aktif' && $today->gt($dueDate);
    $overdueDays = $isOverdue ? $dueDate->diffInDays($today) : 0;
@endphp

@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 animate-section no-print">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 animate-section no-print">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

{{-- Bar Navigasi & Aksi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 animate-section no-print top-action-bar">
    <a href="{{ $role === 'anggota' ? route('anggota.dashboard') : route('peminjaman.index') }}" class="btn btn-back-formal btn-sm px-3 py-2 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> {{ $role === 'anggota' ? 'Kembali ke Dashboard' : 'Kembali ke Daftar Peminjaman' }}
    </a>

    <div class="d-flex flex-wrap gap-2 top-action-right">
        <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm btn-smooth px-3 py-2 bg-white shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak Bukti
        </button>

        @if ($isStaff && $peminjaman->status === 'aktif')
            <a href="{{ route('peminjaman.koreksi', $peminjaman->id) }}" class="btn btn-outline-warning text-dark btn-sm btn-smooth px-3 py-2 bg-white fw-semibold shadow-sm">
                <i class="bi bi-pencil-square me-1"></i> Koreksi
            </a>
            <a href="{{ route('pengembalian.create', ['peminjaman_id' => $peminjaman->id]) }}" class="btn btn-success btn-sm btn-smooth px-3 py-2 fw-semibold shadow-sm">
                <i class="bi bi-arrow-return-left me-1"></i> Proses Pengembalian
            </a>
        @endif
    </div>
</div>

{{-- Kartu Informasi Transaksi --}}
<div class="detail-card mb-4 animate-section" style="animation-delay: 0.06s;">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
            <div>
                <div class="small text-muted mb-1">Bukti Transaksi Peminjaman</div>
                <span class="loan-code-badge">{{ $peminjaman->kode_peminjaman }}</span>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            @if ($isOverdue)
                <span class="status-pill status-lost px-3 py-2">
                    <i class="bi bi-exclamation-triangle-fill"></i> Terlambat {{ $overdueDays }} Hari
                </span>
            @endif

            @if ($peminjaman->status === 'aktif')
                <span class="status-pill status-active px-3 py-2 fs-6 status-badge-lg-mobile">
                    <i class="bi bi-clock-fill"></i> Status: Aktif (Dipinjam)
                </span>
            @else
                <span class="status-pill status-done px-3 py-2 fs-6 status-badge-lg-mobile">
                    <i class="bi bi-check-circle-fill"></i> Status: Selesai (Dikembalikan)
                </span>
            @endif
        </div>
    </div>

    <div class="card-body p-3 p-md-4">
        <div class="row g-3">
            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-person me-1"></i> Nama Anggota Peminjam</div>
                    <div class="meta-value">{{ $peminjaman->member->user->nama_lengkap ?? '-' }}</div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-card-heading me-1"></i> No. Kartu Anggota</div>
                    <div class="meta-value">{{ $peminjaman->member->no_kartu_anggota ?? '-' }}</div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-person-badge me-1"></i> Petugas Layanan</div>
                    <div class="meta-value">{{ $peminjaman->petugas->nama_lengkap ?? '-' }}</div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-calendar-event me-1"></i> Tanggal Pinjam</div>
                    <div class="meta-value text-dark">
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('d F Y') }}
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-calendar-x me-1"></i> Tanggal Jatuh Tempo</div>
                    <div class="meta-value {{ $isOverdue ? 'text-danger' : 'text-primary' }}">
                        {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d F Y') }}
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-receipt me-1"></i> Referensi Pengembalian</div>
                    <div class="meta-value mt-1">
                        @if ($peminjaman->pengembalian)
                            <a href="{{ route('pengembalian.show', $peminjaman->pengembalian->id) }}" class="return-code-link">
                                {{ $peminjaman->pengembalian->kode_pengembalian }}
                                <i class="bi bi-box-arrow-up-right no-print" style="font-size: 0.7rem;"></i>
                            </a>
                        @else
                            <span class="text-muted fw-normal small fst-italic">Belum dikembalikan</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Kartu Rincian Buku yang Dipinjam --}}
<div class="detail-card animate-section" style="animation-delay: 0.12s;">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-book"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Rincian Buku yang Dipinjam</h6>
                <small class="text-muted">Daftar eksemplar fisik dan status pengembalian tiap buku</small>
            </div>
        </div>
        <span class="badge bg-light text-dark border px-3 py-2">
            {{ $peminjaman->details->count() }} Eksemplar
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                    <th class="d-none d-md-table-cell" style="width: 160px;">Kode Eksemplar</th>
                    <th>Judul Buku</th>
                    <th class="d-none d-lg-table-cell" style="width: 180px;">Lokasi Rak</th>
                    <th class="text-end text-md-start" style="width: 150px;">Status Item</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($peminjaman->details as $index => $detail)
                    <tr>
                        <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $index + 1 }}</td>
                        <td class="d-none d-md-table-cell">
                            <span class="copy-code-badge">{{ $detail->exemplar->copy_code ?? '-' }}</span>
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $detail->exemplar->book->title ?? '-' }}</div>

                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                <span class="copy-code-badge copy-code-badge-sm">{{ $detail->exemplar->copy_code ?? '-' }}</span>
                                @if ($detail->exemplar && $detail->exemplar->rak)
                                    <span class="text-secondary small fw-medium" style="font-size: 0.74rem;">
                                        <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $detail->exemplar->rak->kode_rak }}
                                    </span>
                                @endif
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            @if ($detail->exemplar && $detail->exemplar->rak)
                                <span class="text-secondary small fw-medium">
                                    <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $detail->exemplar->rak->kode_rak }}
                                </span>
                            @else
                                <span class="text-muted small">-</span>
                            @endif
                        </td>
                        <td class="text-end text-md-start">
                            @if ($detail->status === 'dipinjam')
                                <span class="status-pill status-pill-sm status-active">
                                    <i class="bi bi-clock-fill"></i> Dipinjam
                                </span>
                            @elseif ($detail->status === 'dikembalikan')
                                <span class="status-pill status-pill-sm status-done">
                                    <i class="bi bi-check-circle-fill"></i> Dikembalikan
                                </span>
                            @elseif ($detail->status === 'rusak')
                                <span class="status-pill status-pill-sm status-damaged">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Rusak
                                </span>
                            @else
                                <span class="status-pill status-pill-sm status-lost">
                                    <i class="bi bi-x-circle-fill"></i> Hilang
                                </span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted small">
                            Tidak ada rincian buku pada transaksi peminjaman ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection