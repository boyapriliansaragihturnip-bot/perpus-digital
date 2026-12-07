@extends('layouts.app')

@section('title', 'Laporan Peminjaman')
@section('page-title', 'Laporan Transaksi Peminjaman')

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
    }

    /* Kartu Statistik Ringkasan */
    .summary-stat-card {
        background: var(--lib-surface);
        border: 1px solid var(--lib-border);
        border-radius: 0.9rem;
        padding: 1rem 1.2rem;
        box-shadow: 0 2px 8px -2px rgba(15, 23, 42, 0.04);
        transition: var(--smooth-transition);
    }
    .summary-stat-card:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
    }

    /* Filter Controls */
    .filter-group .form-control,
    .filter-group .form-select {
        border-color: #cbd5e1;
        border-radius: 0.55rem;
        transition: var(--smooth-transition);
    }
    .filter-group .form-control:focus,
    .filter-group .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Tabel Laporan Formal */
    .table-report thead th {
        background-color: #f8fafc;
        color: #334155;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        font-weight: 700;
        padding: 0.85rem 0.85rem;
        border-color: #cbd5e1;
    }
    .table-report tbody td {
        padding: 0.8rem 0.85rem;
        border-color: #e2e8f0;
        color: #1e293b;
        font-size: 0.87rem;
    }
    .table-report tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-report tfoot td {
        background-color: #f1f5f9;
        color: #0f172a;
        padding: 0.85rem 1rem;
        border-color: #cbd5e1;
        font-size: 0.9rem;
    }

    /* Badge Kode Peminjaman & Eksemplar */
    .loan-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.22rem 0.55rem;
        border-radius: 0.4rem;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-block;
    }

    .copy-code-mini {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.1rem 0.4rem;
        border-radius: 0.35rem;
        font-size: 0.73rem;
        font-weight: 600;
    }

    /* Soft Status Pills */
    .status-pill {
        padding: 0.26rem 0.65rem;
        border-radius: 2rem;
        font-size: 0.71rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-block;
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

    /* Mode Cetak Dokumen / PDF */
    @media print {
        .formal-card {
            border: none !important;
            box-shadow: none !important;
            border-radius: 0 !important;
        }
        .card-body {
            padding: 0 !important;
        }
        .table-report thead th,
        .table-report tbody td,
        .table-report tfoot td {
            border: 1px solid #64748b !important;
            color: #000000 !important;
            font-size: 11px !important;
            padding: 6px 8px !important;
        }
        .loan-code-badge,
        .copy-code-mini,
        .status-pill {
            border: none !important;
            background: transparent !important;
            color: #000000 !important;
            padding: 0 !important;
        }
    }
</style>
@endpush

@section('content')
@php
    $totalTransaksi = $peminjaman->count();
    $transaksiAktif = $peminjaman->where('status', 'aktif')->count();
    $transaksiSelesai = $peminjaman->where('status', 'selesai')->count();
    $totalEksemplarDipinjam = $peminjaman->sum(fn($trx) => $trx->details->count());
@endphp

{{-- Ringkasan Statistik Sirkulasi Peminjaman (Hanya Tampil di Layar) --}}
<div class="row g-3 mb-4 no-print animate-section">
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Transaksi</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalTransaksi }}</div>
            </div>
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-arrow-up"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Masih Aktif (Dipinjam)</div>
                <div class="fs-4 fw-bold text-warning">{{ $transaksiAktif }}</div>
            </div>
            <span class="icon-box bg-warning bg-opacity-15 text-dark">
                <i class="bi bi-clock-history"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Selesai (Dikembalikan)</div>
                <div class="fs-4 fw-bold text-success">{{ $transaksiSelesai }}</div>
            </div>
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Buku Dipinjam</div>
                <div class="fs-4 fw-bold text-primary">{{ $totalEksemplarDipinjam }} <span class="fs-6 fw-normal text-muted">Eks</span></div>
            </div>
            <span class="icon-box bg-info bg-opacity-10 text-info">
                <i class="bi bi-book-fill"></i>
            </span>
        </div>
    </div>
</div>

{{-- Kartu Laporan Utama --}}
<div class="formal-card animate-section" style="animation-delay: 0.06s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3 no-print">
        <form action="{{ route('laporan.peminjaman') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 filter-group">
            <div class="d-flex align-items-center gap-1">
                <label for="dari_tanggal" class="small fw-semibold text-secondary mb-0">Dari:</label>
                <input type="date" id="dari_tanggal" name="dari_tanggal" class="form-control form-control-sm" style="width: auto;" value="{{ $dari }}">
            </div>

            <div class="d-flex align-items-center gap-1">
                <label for="sampai_tanggal" class="small fw-semibold text-secondary mb-0">Sampai:</label>
                <input type="date" id="sampai_tanggal" name="sampai_tanggal" class="form-control form-control-sm" style="width: auto;" value="{{ $sampai }}">
            </div>

            <select name="status" class="form-select form-select-sm" style="width: auto; min-width: 165px;">
                <option value="">-- Semua Status --</option>
                <option value="aktif" {{ $status == 'aktif' ? 'selected' : '' }}>Aktif (Dipinjam)</option>
                <option value="selesai" {{ $status == 'selesai' ? 'selected' : '' }}>Selesai (Kembali)</option>
            </select>

            <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">
                <i class="bi bi-funnel me-1"></i> Tampilkan
            </button>
            @if ($dari || $sampai || $status)
                <a href="{{ route('laporan.peminjaman') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>

        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm btn-smooth px-3 py-2 fw-semibold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="card-body p-4">
        {{-- Kop Laporan Resmi (Hanya Muncul Saat Dicetak / PDF) --}}
        <div class="text-center mb-4 d-none d-print-block">
            <h5 class="fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">SISTEM INFORMASI PERPUSTAKAAN</h5>
            <h4 class="fw-bold mb-1">LAPORAN TRANSAKSI PEMINJAMAN BUKU</h4>
            <div class="small text-muted">
                Periode: <strong>{{ $dari ? \Carbon\Carbon::parse($dari)->format('d/m/Y') : 'Awal' }}</strong> s/d <strong>{{ $sampai ? \Carbon\Carbon::parse($sampai)->format('d/m/Y') : 'Sekarang' }}</strong>
                @if ($status)
                    &bull; Status: <strong class="text-uppercase">{{ $status }}</strong>
                @endif
                <br>Dicetak pada: {{ date('d F Y, H:i') }} WIB &bull; Oleh: {{ Auth::user()->nama_lengkap ?? 'Administrator' }}
            </div>
            <hr class="border-dark border-2 opacity-75 mt-3 mb-0">
        </div>

        {{-- Tabel Rekapitulasi Peminjaman --}}
        <div class="table-responsive">
            <table class="table table-bordered table-report align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th width="150">Kode Peminjaman</th>
                        <th>Anggota Peminjam</th>
                        <th width="110">Tgl Pinjam</th>
                        <th width="115">Jatuh Tempo</th>
                        <th>Daftar Buku</th>
                        <th width="150">Petugas</th>
                        <th width="115" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($peminjaman as $index => $trx)
                        @php
                            $today = \Carbon\Carbon::now()->startOfDay();
                            $dueDate = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->startOfDay();
                            $isOverdue = $trx->status === 'aktif' && $today->gt($dueDate);
                        @endphp
                        <tr>
                            <td class="text-center text-muted fw-medium">{{ $index + 1 }}</td>
                            <td>
                                <span class="loan-code-badge">{{ $trx->kode_peminjaman }}</span>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark">{{ $trx->member->user->nama_lengkap ?? '-' }}</div>
                                @if (!empty($trx->member->no_kartu_anggota))
                                    <div class="small text-muted">{{ $trx->member->no_kartu_anggota }}</div>
                                @endif
                            </td>
                            <td class="small text-secondary">{{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d/m/Y') }}</td>
                            <td class="small {{ $isOverdue ? 'text-danger fw-bold' : 'text-secondary' }}">
                                {{ \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->format('d/m/Y') }}
                                @if ($isOverdue)
                                    <span class="badge bg-danger ms-1 no-print" style="font-size: 0.65rem;">Telat</span>
                                @endif
                            </td>
                            <td>
                                <ul class="list-unstyled mb-0 small d-flex flex-column gap-1">
                                    @foreach ($trx->details as $det)
                                        <li>
                                            <span class="text-dark fw-medium">{{ $det->exemplar->book->title ?? '-' }}</span>
                                            @if (!empty($det->exemplar->copy_code))
                                                <span class="copy-code-mini ms-1">{{ $det->exemplar->copy_code }}</span>
                                            @endif
                                        </li>
                                    @endforeach
                                </ul>
                            </td>
                            <td class="small text-muted">{{ $trx->petugas->nama_lengkap ?? '-' }}</td>
                            <td class="text-center text-uppercase">
                                @if ($trx->status === 'aktif')
                                    <span class="status-pill status-active">AKTIF</span>
                                @else
                                    <span class="status-pill status-done">{{ strtoupper($trx->status) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-3 d-block mb-1"></i>
                                Tidak ada data transaksi peminjaman pada periode atau filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-end fw-bold">Total Transaksi Peminjaman:</td>
                        <td colspan="2" class="text-center fw-bold text-primary">{{ $totalTransaksi }} Transaksi ({{ $totalEksemplarDipinjam }} Buku)</td>
                    </tr>
                </tfoot>
            </table>
        </div>

        {{-- Kolom Tanda Tangan Pengesahan (Hanya Muncul Saat Dicetak / PDF) --}}
        <div class="row mt-5 pt-3 d-none d-print-flex justify-content-end">
            <div class="col-4 text-center small">
                <div class="mb-5">Mengetahui,<br>Kepala / Petugas Perpustakaan</div>
                <div class="fw-bold text-decoration-underline mt-4">{{ Auth::user()->nama_lengkap ?? '_________________________' }}</div>
                <div class="text-muted">NIP / ID Petugas</div>
            </div>
        </div>
    </div>
</div>
@endsection