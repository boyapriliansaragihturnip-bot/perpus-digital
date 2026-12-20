@extends('layouts.app')

@section('title', 'Detail Pengembalian - ' . $pengembalian->kode_pengembalian)
@section('page-title', 'Detail Transaksi Pengembalian')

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
    }

    .return-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #ecfdf5;
        color: #047857;
        border: 1px solid #a7f3d0;
        padding: 0.3rem 0.7rem;
        border-radius: 0.5rem;
        font-size: 0.9rem;
        font-weight: 700;
        letter-spacing: 0.3px;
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

    .loan-code-link {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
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
    .loan-code-link:hover {
        background-color: #dbeafe;
        color: #1e3a8a;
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
    .status-good {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-damaged {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .status-lost {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }

    .fine-item-box {
        background-color: #fff1f2;
        border: 1px solid #fecdd3;
        border-radius: 0.55rem;
        padding: 0.45rem 0.7rem;
        margin-bottom: 0.35rem;
    }
    .fine-item-box:last-child {
        margin-bottom: 0;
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
    $totalSemuaDenda = 0;
    foreach ($pengembalian->details as $itemDet) {
        foreach ($itemDet->denda as $itemDenda) {
            $totalSemuaDenda += $itemDenda->jumlah_denda;
        }
    }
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

{{-- Bar Navigasi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 animate-section no-print">
    <a href="{{ route('pengembalian.index') }}" class="btn btn-back-formal btn-sm px-3 py-2 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Pengembalian
    </a>

    <div class="d-flex flex-wrap gap-2">
        <a href="{{ route('pengembalian.koreksi', $pengembalian->id) }}" class="btn btn-outline-warning text-dark btn-sm btn-smooth px-3 py-2 bg-white fw-semibold shadow-sm">
            <i class="bi bi-pencil-square me-1"></i> Koreksi Pengembalian
        </a>
        <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm btn-smooth px-3 py-2 bg-white shadow-sm">
            <i class="bi bi-printer me-1"></i> Cetak Bukti Pengembalian
        </button>
    </div>
</div>

{{-- Kartu Informasi Utama Transaksi --}}
<div class="detail-card mb-4 animate-section" style="animation-delay: 0.06s;">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-receipt-cutoff"></i>
            </span>
            <div>
                <div class="small text-muted mb-1">Bukti Transaksi Pengembalian</div>
                <span class="return-code-badge">{{ $pengembalian->kode_pengembalian }}</span>
            </div>
        </div>

        <div>
            @if ($pengembalian->terlambat_hari > 0)
                <span class="status-pill status-lost px-3 py-2 fs-6">
                    <i class="bi bi-exclamation-circle-fill"></i> Terlambat {{ $pengembalian->terlambat_hari }} Hari
                </span>
            @else
                <span class="status-pill status-good px-3 py-2 fs-6">
                    <i class="bi bi-check-circle-fill"></i> Tepat Waktu
                </span>
            @endif
        </div>
    </div>

    <div class="card-body p-4">
        <div class="row g-3">
            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-journal-bookmark me-1"></i> Kode Peminjaman Asal</div>
                    <div class="meta-value mt-1">
                        @if ($pengembalian->peminjaman)
                            <a href="{{ route('peminjaman.show', $pengembalian->peminjaman_id) }}" class="loan-code-link">
                                {{ $pengembalian->peminjaman->kode_peminjaman }}
                                <i class="bi bi-box-arrow-up-right no-print" style="font-size: 0.7rem;"></i>
                            </a>
                        @else
                            <span>-</span>
                        @endif
                    </div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-person me-1"></i> Nama Anggota Peminjam</div>
                    <div class="meta-value">{{ $pengembalian->peminjaman->member->user->nama_lengkap ?? '-' }}</div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-person-badge me-1"></i> Petugas Penerima</div>
                    <div class="meta-value">{{ $pengembalian->petugas->nama_lengkap ?? '-' }}</div>
                </div>
            </div>

            <div class="col-sm-6 col-lg-4">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-calendar2-check me-1"></i> Waktu Dikembalikan</div>
                    <div class="meta-value text-primary">
                        {{ \Carbon\Carbon::parse($pengembalian->waktu_kembali)->format('d F Y, H:i') }} WIB
                    </div>
                </div>
            </div>

            <div class="col-sm-12 col-lg-8">
                <div class="meta-item">
                    <div class="meta-label"><i class="bi bi-chat-left-text me-1"></i> Catatan Transaksi</div>
                    <div class="meta-value fw-normal text-secondary">
                        {{ $pengembalian->catatan ?: 'Tidak ada catatan tambahan pada transaksi ini.' }}
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Kartu Rincian Buku & Tagihan Denda --}}
<div class="detail-card animate-section" style="animation-delay: 0.12s;">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-list-check"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Rincian Buku Dikembalikan & Tagihan Denda</h6>
                <small class="text-muted">Daftar kondisi fisik masing-masing eksemplar dan rincian sanksi denda</small>
            </div>
        </div>
        <span class="badge bg-light text-dark border px-3 py-2">
            {{ $pengembalian->details->count() }} Eksemplar
        </span>
    </div>

    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th width="160">Kode Eksemplar</th>
                    <th>Judul Buku</th>
                    <th width="200">Kondisi Kembali</th>
                    <th>Catatan Kondisi</th>
                    <th width="300">Denda Timbul</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengembalian->details as $det)
                    <tr>
                        <td>
                            <span class="copy-code-badge">{{ $det->exemplar->copy_code ?? '-' }}</span>
                        </td>
                        <td class="fw-semibold text-dark">{{ $det->exemplar->book->title ?? '-' }}</td>
                        <td>
                            @if ($det->kondisi_kembali === 'dikembalikan baik')
                                <span class="status-pill status-good">
                                    <i class="bi bi-check-circle-fill"></i> Dikembalikan Baik
                                </span>
                            @elseif ($det->kondisi_kembali === 'dikembalikan rusak')
                                <span class="status-pill status-damaged">
                                    <i class="bi bi-exclamation-triangle-fill"></i> Dikembalikan Rusak
                                </span>
                            @else
                                <span class="status-pill status-lost">
                                    <i class="bi bi-x-circle-fill"></i> Dinyatakan Hilang
                                </span>
                            @endif
                        </td>
                        <td class="small text-muted">{{ $det->notes ?: '-' }}</td>
                        <td>
                            @forelse ($det->denda as $d)
                                <div class="fine-item-box small">
                                    <div class="d-flex justify-content-between align-items-center gap-2 mb-1">
                                        <span class="badge bg-danger">
                                            {{ ucfirst(str_replace('_', ' ', $d->jenis_denda)) }}
                                        </span>
                                        <span class="fw-bold text-danger">
                                            Rp {{ number_format($d->jumlah_denda, 0, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        Status:
                                        <strong class="{{ $d->status_pembayaran === 'lunas' ? 'text-success' : 'text-danger' }}">
                                            {{ ucwords(str_replace('_', ' ', $d->status_pembayaran)) }}
                                        </strong>
                                    </div>

                                    @if ($d->status_dana === 'kelebihan' && !$d->dana_diselesaikan)
                                        <div class="mt-1 px-2 py-1 rounded bg-info bg-opacity-10 border border-info-subtle text-info-emphasis" style="font-size: 0.74rem;">
                                            <i class="bi bi-info-circle-fill me-1"></i>
                                            <strong>Dana Kelebihan:</strong> Rp {{ number_format(abs($d->selisih_dana), 0, ',', '.') }} (akan dikembalikan ke anggota)
                                        </div>
                                    @elseif ($d->status_dana === 'kekurangan' && !$d->dana_diselesaikan)
                                        <div class="mt-1 px-2 py-1 rounded bg-warning bg-opacity-15 border border-warning-subtle text-dark" style="font-size: 0.74rem;">
                                            <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                                            <strong>Dana Kekurangan:</strong> Rp {{ number_format(abs($d->selisih_dana), 0, ',', '.') }} (perlu dilunasi)
                                        </div>
                                    @endif
                                </div>
                            @empty
                                <span class="text-muted small fst-italic">
                                    <i class="bi bi-shield-check text-success me-1"></i>Tidak ada denda
                                </span>
                            @endforelse
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-4 text-muted small">
                            Tidak ada rincian buku pada transaksi pengembalian ini.
                        </td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr class="bg-light">
                    <td colspan="4" class="text-end fw-bold text-dark py-3 px-4">
                        Total Keseluruhan Denda Transaksi:
                    </td>
                    <td class="py-3 px-4">
                        <span class="fs-6 fw-bold {{ $totalSemuaDenda > 0 ? 'text-danger' : 'text-success' }}">
                            Rp {{ number_format($totalSemuaDenda, 0, ',', '.') }}
                        </span>
                    </td>
                </tr>
            </tfoot>
        </table>
    </div>
</div>
@endsection