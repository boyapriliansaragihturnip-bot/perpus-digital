@extends('layouts.app')

@section('title', 'Pinjaman Saya')
@section('page-title', 'Daftar Pinjaman & Tenggat Pengembalian')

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
        padding: 1rem 1.25rem;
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

    /* Badge Kode & Eksemplar */
    .trx-code-badge {
        background-color: #eff6ff;
        color: var(--lib-primary);
        border: 1px solid #dbeafe;
        font-weight: 700;
        font-size: 0.82rem;
        padding: 0.35rem 0.65rem;
        border-radius: 0.5rem;
        display: inline-block;
    }

    .copy-code-pill {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.75rem;
        padding: 0.12rem 0.45rem;
        border-radius: 0.35rem;
    }

    /* Status Pills */
    .status-pill {
        padding: 0.32rem 0.72rem;
        border-radius: 2rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .status-overdue {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .status-active {
        background-color: #fef3c7;
        color: #92400e;
        border: 1px solid #fde68a;
    }
    .status-returned {
        background-color: #dcfce7;
        color: #166534;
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

    /* Penyesuaian khusus layar HP (< 768px) */
    @media (max-width: 767.98px) {
        .formal-card-header {
            padding: 1rem;
        }
        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem;
        }
        .trx-code-badge-sm {
            padding: 0.16rem 0.45rem;
            font-size: 0.72rem;
            border-radius: 0.35rem;
        }
        .status-pill-sm {
            padding: 0.18rem 0.5rem;
            font-size: 0.7rem;
        }
    }
</style>
@endpush

@section('content')
<div class="formal-card animate-section">
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Riwayat &amp; Status Peminjaman Saya</h6>
                <small class="text-muted">Pantau jadwal jatuh tempo pengembalian agar terhindar dari denda keterlambatan</small>
            </div>
        </div>

        <a href="{{ route('anggota.katalog') }}" class="btn btn-primary btn-sm btn-smooth px-3 py-2 fw-semibold shadow-sm w-100 w-sm-auto text-center">
            <i class="bi bi-plus-circle-fill me-1"></i> Pinjam Buku Lainnya
        </a>
    </div>

    {{-- Tabel Riwayat Peminjaman --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th class="d-none d-md-table-cell" style="width: 170px;">Kode Transaksi</th>
                    <th>Buku &amp; Kode Eksemplar</th>
                    <th class="d-none d-lg-table-cell" style="width: 135px;">Tanggal Pinjam</th>
                    <th class="d-none d-md-table-cell" style="width: 135px;">Batas Kembali</th>
                    <th class="d-none d-md-table-cell" style="width: 245px;">Status &amp; Peringatan Denda</th>
                    <th class="text-end" style="width: 105px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPeminjaman as $trx)
                    @php
                        $jatuhTempo = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->startOfDay();
                        $hariIni = \Carbon\Carbon::now()->startOfDay();
                        $terlambat = $trx->status === 'aktif' && $hariIni->gt($jatuhTempo) ? $jatuhTempo->diffInDays($hariIni) : 0;
                        $sisaHari = $trx->status === 'aktif' && $hariIni->lte($jatuhTempo) ? $hariIni->diffInDays($jatuhTempo) : null;
                    @endphp
                    <tr>
                        <td class="d-none d-md-table-cell">
                            <span class="trx-code-badge">{{ $trx->kode_peminjaman }}</span>
                        </td>
                        <td>
                            {{-- Ringkasan Kode Transaksi & Status khusus tampilan HP (< 768px) --}}
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2 d-md-none">
                                <span class="trx-code-badge trx-code-badge-sm">{{ $trx->kode_peminjaman }}</span>
                                @if ($trx->status === 'aktif')
                                    @if ($terlambat > 0)
                                        <span class="status-pill status-pill-sm status-overdue">
                                            <i class="bi bi-exclamation-triangle-fill"></i> Terlambat {{ $terlambat }} Hari
                                        </span>
                                    @else
                                        <span class="status-pill status-pill-sm status-active">
                                            <i class="bi bi-hourglass-split"></i> Dipinjam
                                        </span>
                                    @endif
                                @else
                                    <span class="status-pill status-pill-sm status-returned">
                                        <i class="bi bi-check-circle-fill"></i> Dikembalikan
                                    </span>
                                @endif
                            </div>

                            {{-- Daftar Buku --}}
                            <ul class="list-unstyled mb-0 small d-flex flex-column gap-1">
                                @foreach ($trx->details as $det)
                                    <li class="d-flex flex-wrap align-items-center gap-1">
                                        <i class="bi bi-book text-primary"></i>
                                        <span class="fw-semibold text-dark">{{ $det->exemplar->book->title ?? '-' }}</span>
                                        @if (!empty($det->exemplar->copy_code))
                                            <span class="copy-code-pill d-none d-sm-inline-block">{{ $det->exemplar->copy_code }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            {{-- Info Batas Kembali & Peringatan Denda ringkas di HP (< 768px) --}}
                            <div class="mt-2 d-md-none" style="font-size: 0.75rem;">
                                <span class="text-muted">Batas Kembali: </span>
                                <span class="fw-semibold {{ $terlambat > 0 ? 'text-danger' : 'text-dark' }}">
                                    {{ $jatuhTempo->format('d M Y') }}
                                </span>
                                @if ($trx->status === 'aktif')
                                    @if ($terlambat > 0)
                                        <div class="text-danger fw-bold mt-1">
                                            Estimasi Denda: Rp {{ number_format($terlambat * 1000, 0, ',', '.') }}
                                        </div>
                                    @elseif ($sisaHari === 0)
                                        <span class="text-danger fw-semibold ms-1">(Hari ini!)</span>
                                    @else
                                        <span class="text-muted ms-1">(Sisa {{ $sisaHari }} hari)</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="text-muted small d-none d-lg-table-cell">
                            <i class="bi bi-calendar3 me-1"></i>
                            {{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d M Y') }}
                        </td>
                        <td class="fw-semibold {{ $terlambat > 0 ? 'text-danger' : 'text-dark' }} d-none d-md-table-cell">
                            {{ $jatuhTempo->format('d M Y') }}
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if ($trx->status === 'aktif')
                                @if ($terlambat > 0)
                                    <span class="status-pill status-overdue">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Terlambat {{ $terlambat }} Hari
                                    </span>
                                    <div class="small text-danger fw-bold mt-1">
                                        Estimasi Denda: Rp {{ number_format($terlambat * 1000, 0, ',', '.') }}
                                    </div>
                                @else
                                    <span class="status-pill status-active">
                                        <i class="bi bi-hourglass-split"></i> Sedang Dipinjam
                                    </span>
                                    <div class="small mt-1 {{ $sisaHari === 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
                                        @if ($sisaHari === 0)
                                            Jatuh tempo hari ini! Segera kembalikan.
                                        @else
                                            Sisa waktu {{ $sisaHari }} hari lagi
                                        @endif
                                    </div>
                                @endif
                            @else
                                <span class="status-pill status-returned">
                                    <i class="bi bi-check-circle-fill"></i> Sudah Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('peminjaman.show', $trx->id) }}" class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1 px-2 px-md-3" title="Lihat Detail Peminjaman">
                                <i class="bi bi-eye"></i>
                                <span style="font-size: 0.78rem;">Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-journal-x text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Riwayat Peminjaman</div>
                            <small class="d-block mb-3">
                                Anda belum meminjam buku apapun. Jelajahi koleksi kami dan ajukan peminjaman pertama Anda.
                            </small>
                            <a href="{{ route('anggota.katalog') }}" class="btn btn-primary btn-sm btn-smooth px-3">
                                <i class="bi bi-search me-1"></i> Buka Katalog Peminjaman
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if (method_exists($riwayatPeminjaman, 'hasPages') && $riwayatPeminjaman->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $riwayatPeminjaman->firstItem() }} - {{ $riwayatPeminjaman->lastItem() }} dari {{ $riwayatPeminjaman->total() }} transaksi
            </small>
            <div>
                {{ $riwayatPeminjaman->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
@endsection