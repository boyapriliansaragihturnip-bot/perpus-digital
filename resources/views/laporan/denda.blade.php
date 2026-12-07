@extends('layouts.app')

@section('title', 'Laporan Denda')
@section('page-title', 'Laporan Denda & Pembayaran')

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
        padding: 0.85rem 0.9rem;
        border-color: #cbd5e1;
        font-size: 0.89rem;
    }

    /* Badge Jenis Denda */
    .fine-type-badge {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.22rem 0.55rem;
        border-radius: 0.4rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-block;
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
    .status-paid {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-partial {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .status-unpaid {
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
        .fine-type-badge,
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
{{-- Ringkasan Statistik Finansial Denda (Hanya Tampil di Layar) --}}
<div class="row g-3 mb-4 no-print animate-section">
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Jumlah Catatan Denda</div>
                <div class="fs-4 fw-bold text-dark">{{ $denda->count() }} <span class="fs-6 fw-normal text-muted">Item</span></div>
            </div>
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-receipt-cutoff"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Tagihan Denda</div>
                <div class="fs-5 fw-bold text-dark">Rp {{ number_format($totalDenda, 0, ',', '.') }}</div>
            </div>
            <span class="icon-box bg-warning bg-opacity-15 text-dark">
                <i class="bi bi-cash-coin"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Sudah Dibayar</div>
                <div class="fs-5 fw-bold text-success">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</div>
            </div>
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Sisa Tunggakan</div>
                <div class="fs-5 fw-bold text-danger">Rp {{ number_format($totalSisa, 0, ',', '.') }}</div>
            </div>
            <span class="icon-box bg-danger bg-opacity-10 text-danger">
                <i class="bi bi-exclamation-circle-fill"></i>
            </span>
        </div>
    </div>
</div>

{{-- Kartu Laporan Utama --}}
<div class="formal-card animate-section" style="animation-delay: 0.06s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3 no-print">
        <form action="{{ route('laporan.denda') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 filter-group">
            <div class="d-flex align-items-center gap-1">
                <label for="dari_tanggal" class="small fw-semibold text-secondary mb-0">Dari:</label>
                <input type="date" id="dari_tanggal" name="dari_tanggal" class="form-control form-control-sm" style="width: auto;" value="{{ $dari }}">
            </div>

            <div class="d-flex align-items-center gap-1">
                <label for="sampai_tanggal" class="small fw-semibold text-secondary mb-0">Sampai:</label>
                <input type="date" id="sampai_tanggal" name="sampai_tanggal" class="form-control form-control-sm" style="width: auto;" value="{{ $sampai }}">
            </div>

            <select name="status_pembayaran" class="form-select form-select-sm" style="width: auto; min-width: 165px;">
                <option value="">-- Semua Status --</option>
                <option value="belum_dibayar" {{ $status == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="sebagian" {{ $status == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
                <option value="lunas" {{ $status == 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>

            <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">
                <i class="bi bi-funnel me-1"></i> Tampilkan
            </button>
            @if ($dari || $sampai || $status)
                <a href="{{ route('laporan.denda') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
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
            <h4 class="fw-bold mb-1">LAPORAN DENDA &amp; PEMBAYARAN PERPUSTAKAAN</h4>
            <div class="small text-muted">
                Periode: <strong>{{ $dari ? \Carbon\Carbon::parse($dari)->format('d/m/Y') : 'Awal' }}</strong> s/d <strong>{{ $sampai ? \Carbon\Carbon::parse($sampai)->format('d/m/Y') : 'Sekarang' }}</strong>
                @if ($status)
                    &bull; Status: <strong class="text-uppercase">{{ str_replace('_', ' ', $status) }}</strong>
                @endif
                <br>Dicetak pada: {{ date('d F Y, H:i') }} WIB &bull; Oleh: {{ Auth::user()->nama_lengkap ?? 'Administrator' }}
            </div>
            <hr class="border-dark border-2 opacity-75 mt-3 mb-0">
        </div>

        {{-- Tabel Rekapitulasi Denda --}}
        <div class="table-responsive">
            <table class="table table-bordered table-report align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th width="105">Tanggal</th>
                        <th>Nama Anggota</th>
                        <th>Judul Buku</th>
                        <th width="135">Jenis Denda</th>
                        <th width="130" class="text-end">Total Denda</th>
                        <th width="130" class="text-end">Sudah Dibayar</th>
                        <th width="130" class="text-end">Sisa</th>
                        <th width="130" class="text-center">Status</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($denda as $index => $d)
                        @php $sisa = $d->jumlah_denda - $d->jumlah_dibayar; @endphp
                        <tr>
                            <td class="text-center text-muted fw-medium">{{ $index + 1 }}</td>
                            <td class="small text-secondary">{{ $d->created_at ? $d->created_at->format('d/m/Y') : '-' }}</td>
                            <td class="fw-semibold text-dark">{{ $d->detailPengembalian->pengembalian->peminjaman->member->user->nama_lengkap ?? '-' }}</td>
                            <td class="small">{{ $d->detailPengembalian->exemplar->book->title ?? '-' }}</td>
                            <td class="text-uppercase">
                                <span class="fine-type-badge">{{ str_replace('_', ' ', $d->jenis_denda) }}</span>
                            </td>
                            <td class="text-end fw-medium">Rp {{ number_format($d->jumlah_denda, 0, ',', '.') }}</td>
                            <td class="text-end text-success fw-medium">Rp {{ number_format($d->jumlah_dibayar, 0, ',', '.') }}</td>
                            <td class="text-end fw-bold {{ $sisa > 0 ? 'text-danger' : 'text-muted' }}">
                                Rp {{ number_format($sisa, 0, ',', '.') }}
                            </td>
                            <td class="text-center text-uppercase">
                                @if ($d->status_pembayaran === 'lunas')
                                    <span class="status-pill status-paid">LUNAS</span>
                                @elseif ($d->status_pembayaran === 'sebagian')
                                    <span class="status-pill status-partial">SEBAGIAN</span>
                                @else
                                    <span class="status-pill status-unpaid">{{ str_replace('_', ' ', $d->status_pembayaran) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-cash-stack fs-3 d-block mb-1"></i>
                                Tidak ada data denda pada periode atau filter yang dipilih.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end fw-bold">Total Rekapitulasi:</td>
                        <td class="text-end fw-bold text-dark">Rp {{ number_format($totalDenda, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-success">Rp {{ number_format($totalDibayar, 0, ',', '.') }}</td>
                        <td class="text-end fw-bold text-danger">Rp {{ number_format($totalSisa, 0, ',', '.') }}</td>
                        <td></td>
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