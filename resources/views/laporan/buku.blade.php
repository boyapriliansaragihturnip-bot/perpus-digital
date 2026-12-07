@extends('layouts.app')

@section('title', 'Laporan Data Buku')
@section('page-title', 'Laporan Data Koleksi Buku')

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

    /* Badge ISBN & Stok */
    .isbn-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.2rem 0.5rem;
        border-radius: 0.4rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-block;
    }

    .stock-pill {
        padding: 0.25rem 0.65rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 700;
        display: inline-block;
    }
    .stock-available {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .stock-empty {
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
        .isbn-badge,
        .stock-pill {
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
    $totalJudul = $books->count();
    $totalSemuaStok = $books->sum('total_stok');
    $totalTersedia = $books->sum('stok_tersedia');
    $totalDipinjam = max(0, $totalSemuaStok - $totalTersedia);
@endphp

{{-- Ringkasan Statistik Inventaris (Hanya Tampil di Layar) --}}
<div class="row g-3 mb-4 no-print animate-section">
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Judul Buku</div>
                <div class="fs-4 fw-bold text-dark">{{ $totalJudul }}</div>
            </div>
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-bookmark-fill"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Total Eksemplar</div>
                <div class="fs-4 fw-bold text-primary">{{ $totalSemuaStok }}</div>
            </div>
            <span class="icon-box bg-info bg-opacity-10 text-info">
                <i class="bi bi-upc-scan"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Eksemplar Tersedia</div>
                <div class="fs-4 fw-bold text-success">{{ $totalTersedia }}</div>
            </div>
            <span class="icon-box bg-success bg-opacity-10 text-success">
                <i class="bi bi-check-circle-fill"></i>
            </span>
        </div>
    </div>
    <div class="col-6 col-lg-3">
        <div class="summary-stat-card d-flex align-items-center justify-content-between">
            <div>
                <div class="small text-muted mb-1">Dipinjam / Lainnya</div>
                <div class="fs-4 fw-bold text-warning">{{ $totalDipinjam }}</div>
            </div>
            <span class="icon-box bg-warning bg-opacity-15 text-dark">
                <i class="bi bi-arrow-up-right-circle-fill"></i>
            </span>
        </div>
    </div>
</div>

{{-- Kartu Laporan Utama --}}
<div class="formal-card animate-section" style="animation-delay: 0.06s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2 no-print">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-file-earmark-bar-graph-fill"></i>
            </span>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Rekapitulasi Data Koleksi Buku</h6>
                <small class="text-muted">Laporan resmi inventaris judul buku, metadata penerbitan, dan ketersediaan stok</small>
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
            <h4 class="fw-bold mb-1">LAPORAN DATA KOLEKSI BUKU PERPUSTAKAAN</h4>
            <div class="small text-muted">Dicetak pada: {{ date('d F Y, H:i') }} WIB &bull; Oleh: {{ Auth::user()->nama_lengkap ?? 'Administrator' }}</div>
            <hr class="border-dark border-2 opacity-75 mt-3 mb-0">
        </div>

        {{-- Tabel Rekapitulasi Buku --}}
        <div class="table-responsive">
            <table class="table table-bordered table-report align-middle mb-0">
                <thead>
                    <tr>
                        <th width="50" class="text-center">No</th>
                        <th>Judul Buku</th>
                        <th width="145">ISBN</th>
                        <th>Penulis</th>
                        <th>Penerbit</th>
                        <th>Kategori</th>
                        <th width="80" class="text-center">Tahun</th>
                        <th width="95" class="text-center">Total Stok</th>
                        <th width="100" class="text-center">Tersedia</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($books as $index => $book)
                        <tr>
                            <td class="text-center text-muted fw-medium">{{ $index + 1 }}</td>
                            <td class="fw-semibold text-dark">{{ $book->title }}</td>
                            <td>
                                @if ($book->isbn)
                                    <span class="isbn-badge">{{ $book->isbn }}</span>
                                @else
                                    <span class="text-muted small">-</span>
                                @endif
                            </td>
                            <td class="small">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</td>
                            <td class="small text-secondary">{{ $book->publisher->nama_penerbit ?? '-' }}</td>
                            <td class="small text-secondary">{{ $book->categories->pluck('nama_kategori')->join(', ') ?: '-' }}</td>
                            <td class="text-center small">{{ $book->publication_year ?: '-' }}</td>
                            <td class="text-center fw-semibold">{{ $book->total_stok }}</td>
                            <td class="text-center">
                                <span class="stock-pill {{ $book->stok_tersedia > 0 ? 'stock-available' : 'stock-empty' }}">
                                    {{ $book->stok_tersedia }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="text-center py-5 text-muted">
                                <i class="bi bi-journal-x fs-3 d-block mb-1"></i>
                                Tidak ada data koleksi buku yang tersedia untuk dilaporkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="7" class="text-end fw-bold">Total Keseluruhan Eksemplar:</td>
                        <td class="text-center fw-bold text-primary">{{ $totalSemuaStok }}</td>
                        <td class="text-center fw-bold text-success">{{ $totalTersedia }}</td>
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