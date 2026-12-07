@extends('layouts.app')

@section('title', 'Laporan Data Anggota')
@section('page-title', 'Laporan Data Anggota Perpustakaan')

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

    /* Tabel Laporan Formal */
    .table-report thead th {
        background-color: #f8fafc;
        color: #334155;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        font-weight: 700;
        padding: 0.85rem 0.9rem;
        border-color: #cbd5e1;
    }
    .table-report tbody td {
        padding: 0.8rem 0.9rem;
        border-color: #e2e8f0;
        color: #1e293b;
        font-size: 0.88rem;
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

    /* Badge Nomor Kartu */
    .card-number-badge {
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

    /* Pill Frekuensi Pinjam */
    .loan-count-pill {
        background-color: #f1f5f9;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        padding: 0.22rem 0.6rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-block;
    }

    /* Soft Status Pills */
    .status-pill {
        padding: 0.28rem 0.65rem;
        border-radius: 2rem;
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-block;
    }
    .status-active {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-suspended {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .status-inactive {
        background-color: #f1f5f9;
        color: #475569;
        border: 1px solid #cbd5e1;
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
        .card-number-badge,
        .loan-count-pill,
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
    $totalAnggota = $members->count();
    $anggotaAktif = $members->filter(fn($m) => ($m->user->status ?? '') === 'active')->count();
    $anggotaNonAktif = $totalAnggota - $anggotaAktif;
    $totalPinjamanSemua = $members->sum('peminjaman_count');
@endphp

{{-- Ringkasan Statistik (Hanya Tampil di Layar) --}}
<div class="row g-3 mb-4 no-print animate-section">
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Anggota</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalAnggota }}</div>
            </div>
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-people-fill"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Status Aktif</div>
                <div class="fs-4 fw-bold text-success">{{ $anggotaAktif }}</div>
            </div>
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-person-check-fill"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Nonaktif / Suspend</div>
                <div class="fs-4 fw-bold text-secondary">{{ $anggotaNonAktif }}</div>
            </div>
            <span class="icon-box bg-secondary bg-opacity-10 text-secondary">
                <i class="bi bi-person-dash-fill"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Transaksi Pinjam</div>
                <div class="fs-4 fw-bold text-primary">{{ $totalPinjamanSemua }}x</div>
            </div>
            <span class="icon-box bg-info bg-opacity-10 text-info">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
        </div>
    </div>
</div>

{{-- Kartu Laporan Utama --}}
<div class="formal-card animate-section" style="animation-delay: 0.06s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-person-lines-fill"></i>
            </span>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Rekapitulasi Data Anggota Terdaftar</h6>
                <small class="text-muted">Laporan resmi keanggotaan dan frekuensi peminjaman perpustakaan</small>
            </div>
        </div>

        <button type="button" onclick="window.print()" class="btn btn-primary btn-sm btn-smooth px-3 py-2 fw-semibold shadow-sm">
            <i class="bi bi-printer-fill me-1"></i> Cetak / Simpan PDF
        </button>
    </div>

    <div class="card-body p-4">
        {{-- Kop Laporan Resmi (Hanya Muncul Saat Dicetak / PDF) --}}
        <div class="text-center mb-4 d-none d-print-block">
            <h5 class="fw-bold text-uppercase mb-1" style="letter-spacing: 0.5px;">SISTEM INFORMASI PERPUSTAKAAN</h5>
            <h4 class="fw-bold mb-1">LAPORAN DATA ANGGOTA PERPUSTAKAAN</h4>
            <div class="small text-muted">Dicetak pada: {{ date('d F Y, H:i') }} WIB &bull; Oleh: {{ Auth::user()->nama_lengkap ?? 'Administrator' }}</div>
            <hr class="border-dark border-2 opacity-75 mt-3 mb-0">
        </div>

        {{-- Tabel Rekapitulasi Anggota --}}
        <div class="table-responsive">
            <table class="table table-bordered table-report align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th width="155">No. Kartu Anggota</th>
                        <th>Nama Lengkap</th>
                        <th>Email</th>
                        <th width="135">No. Telepon</th>
                        <th>Alamat</th>
                        <th width="110" class="text-center">Total Pinjam</th>
                        <th width="120" class="text-center">Status Akun</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($members as $index => $member)
                        @php $st = $member->user->status ?? 'inactive'; @endphp
                        <tr>
                            <td class="text-center text-muted fw-medium">{{ $index + 1 }}</td>
                            <td>
                                <span class="card-number-badge">{{ $member->no_kartu_anggota }}</span>
                            </td>
                            <td class="fw-semibold text-dark">{{ $member->user->nama_lengkap ?? '-' }}</td>
                            <td class="small text-secondary">{{ $member->user->email ?? '-' }}</td>
                            <td class="small">{{ $member->no_telepon ?: '-' }}</td>
                            <td class="small text-muted">{{ $member->alamat ?: '-' }}</td>
                            <td class="text-center">
                                <span class="loan-count-pill">{{ $member->peminjaman_count }}x</span>
                            </td>
                            <td class="text-center text-uppercase">
                                @if ($st === 'active')
                                    <span class="status-pill status-active">ACTIVE</span>
                                @elseif ($st === 'suspended')
                                    <span class="status-pill status-suspended">SUSPENDED</span>
                                @else
                                    <span class="status-pill status-inactive">{{ strtoupper($st) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="text-center py-5 text-muted">
                                <i class="bi bi-person-x fs-3 d-block mb-1"></i>
                                Tidak ada data anggota yang terdaftar untuk dilaporkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="6" class="text-end fw-bold">Total Anggota Terdaftar:</td>
                        <td colspan="2" class="text-center fw-bold text-primary">{{ $totalAnggota }} Orang</td>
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