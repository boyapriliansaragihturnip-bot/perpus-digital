@extends('layouts.app')

@section('title', 'Laporan Pengembalian')
@section('page-title', 'Laporan Pengembalian Koleksi Buku')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-border: #e2e8f0;
        --smooth-transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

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

    .stat-summary-box {
        border: 1px solid var(--lib-border);
        border-radius: 0.9rem;
        background: #ffffff;
        padding: 1rem 1.25rem;
        box-shadow: 0 2px 8px rgba(15, 23, 42, 0.03);
    }

    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        font-weight: 700;
        padding: 0.85rem 1.15rem;
        border-bottom: 1px solid var(--lib-border);
    }

    .table-formal tbody td {
        padding: 0.9rem 1.15rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.88rem;
        vertical-align: middle;
    }

    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }

    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    .code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.24rem 0.55rem;
        border-radius: 0.45rem;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-block;
    }

    .btn-smooth {
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
        font-weight: 600;
    }
    .btn-smooth:hover {
        transform: translateY(-1px);
    }

    .print-header {
        display: none;
    }

    @media print {
        .print-header {
            display: block !important;
            text-align: center;
            border-bottom: 2px solid #0f172a;
            padding-bottom: 0.85rem;
            margin-bottom: 1.25rem;
        }
        .formal-card {
            border: 1px solid #cbd5e1 !important;
            box-shadow: none !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $totalTransaksi = $pengembalian->count();
    $totalUnitKembali = $pengembalian->sum(fn($item) => $item->details->count());
@endphp

{{-- Kop Cetak (Hanya Tampil Saat Print) --}}
<div class="print-header">
    <h4 class="fw-bold mb-1 text-uppercase">Laporan Pengembalian Koleksi Buku</h4>
    <div class="small text-muted">
        Sistem Informasi E-Perpustakaan
        @if ($dari || $sampai)
            &bull; Periode:
            {{ $dari ? \Carbon\Carbon::parse($dari)->format('d/m/Y') : 'Awal' }}
            s/d
            {{ $sampai ? \Carbon\Carbon::parse($sampai)->format('d/m/Y') : 'Sekarang' }}
        @endif
        &bull; Dicetak pada: {{ now()->format('d/m/Y H:i') }}
    </div>
</div>

{{-- Ringkasan Statistik --}}
<div class="row g-3 mb-4 no-print">
    <div class="col-sm-6 col-lg-4">
        <div class="stat-summary-box d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-arrow-down"></i>
            </span>
            <div>
                <div class="small text-muted fw-semibold">Total Transaksi Pengembalian</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalTransaksi }} <span class="fs-6 fw-normal text-muted">Transaksi</span></div>
            </div>
        </div>
    </div>
    <div class="col-sm-6 col-lg-4">
        <div class="stat-summary-box d-flex align-items-center gap-3">
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-book-half"></i>
            </span>
            <div>
                <div class="small text-muted fw-semibold">Total Unit Buku Dikembalikan</div>
                <div class="fs-4 fw-bold text-success">{{ $totalUnitKembali }} <span class="fs-6 fw-normal text-muted">Eksemplar</span></div>
            </div>
        </div>
    </div>
</div>

{{-- Kartu Filter & Tabel Laporan --}}
<div class="formal-card">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3 no-print">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-file-earmark-check"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Data Riwayat Pengembalian Buku</h6>
                <small class="text-muted">Filter berdasarkan rentang tanggal waktu pengembalian</small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('laporan.pengembalian') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2">
                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-white text-muted">Dari</span>
                    <input type="date" name="dari_tanggal" class="form-control" value="{{ $dari }}">
                </div>
                <div class="input-group input-group-sm" style="width: auto;">
                    <span class="input-group-text bg-white text-muted">Sampai</span>
                    <input type="date" name="sampai_tanggal" class="form-control" value="{{ $sampai }}">
                </div>
                <button type="submit" class="btn btn-primary btn-sm btn-smooth px-3">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if ($dari || $sampai)
                    <a href="{{ route('laporan.pengembalian') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <button type="button" onclick="window.print()" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">
                <i class="bi bi-printer me-1"></i> Cetak Laporan
            </button>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-formal mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Peminjaman</th>
                    <th>Anggota Peminjam</th>
                    <th>Buku &amp; Kode Eksemplar</th>
                    <th>Waktu Kembali</th>
                    <th>Petugas Penerima</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pengembalian as $index => $item)
                    @php
                        $peminjaman = $item->peminjaman;
                        $member = $peminjaman?->member;
                        $namaAnggota = $member?->user?->nama_lengkap ?? $member?->nama_anggota ?? '-';
                        $kodeAnggota = $member?->kode_anggota ?? '';
                    @endphp
                    <tr>
                        <td class="text-muted fw-medium">{{ $index + 1 }}</td>
                        <td>
                            <span class="code-badge">{{ $peminjaman->kode_peminjaman ?? '-' }}</span>
                            @if ($peminjaman?->tanggal_jatuh_tempo)
                                <div class="small text-muted mt-1">
                                    Jatuh Tempo: {{ \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('d/m/Y') }}
                                </div>
                            @endif
                        </td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $namaAnggota }}</div>
                            @if ($kodeAnggota)
                                <small class="text-muted">{{ $kodeAnggota }}</small>
                            @endif
                        </td>
                        <td>
                            @forelse ($item->details as $det)
                                <div class="mb-1">
                                    <span class="fw-semibold text-dark">{{ $det->exemplar?->book?->title ?? 'Judul tidak ditemukan' }}</span>
                                    <span class="badge bg-light text-primary border ms-1" style="font-family: monospace;">
                                        {{ $det->exemplar?->copy_code ?? '-' }}
                                    </span>
                                    @if (!empty($det->kondisi_kembali))
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border ms-1">
                                            {{ $det->kondisi_kembali }}
                                        </span>
                                    @endif
                                </div>
                            @empty
                                <span class="text-muted small">-</span>
                            @endforelse
                        </td>
                        <td>
                            <div class="fw-medium text-dark">
                                {{ $item->waktu_kembali ? \Carbon\Carbon::parse($item->waktu_kembali)->format('d M Y, H:i') : '-' }}
                            </div>
                        </td>
                        <td>
                            <span class="text-dark">{{ $item->petugas?->nama_lengkap ?? '-' }}</span>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-journal-x text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Data Pengembalian</div>
                            <small>Tidak ditemukan catatan pengembalian buku pada periode yang dipilih.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection