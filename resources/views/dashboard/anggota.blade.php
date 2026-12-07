@extends('layouts.app')

@section('title', 'Dashboard Anggota')
@section('page-title', 'Dashboard & Pinjaman Saya')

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

    /* Kartu Anggota Digital Hero */
    .member-hero-card {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 60%, #2563eb 100%);
        border-radius: 1rem;
        position: relative;
        overflow: hidden;
        color: #ffffff;
        box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.28);
        transition: var(--smooth-transition);
    }
    .member-hero-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 16px 32px -6px rgba(30, 58, 138, 0.34);
    }
    .member-hero-card::before {
        content: '';
        position: absolute;
        top: -35%;
        right: -8%;
        width: 240px;
        height: 240px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    .member-card-number {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        letter-spacing: 0.08em;
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.28);
        padding: 0.35rem 0.9rem;
        border-radius: 0.6rem;
        display: inline-block;
    }

    /* Kartu Statistik */
    .stat-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        transition: var(--smooth-transition);
    }
    .stat-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 12px 24px -6px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }

    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.4rem;
        flex-shrink: 0;
    }
    .stat-label {
        font-size: 0.74rem;
        letter-spacing: 0.05em;
        font-weight: 700;
        color: #64748b;
        text-transform: uppercase;
    }
    .stat-value {
        font-size: 1.7rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
    }

    /* Kartu Tabel Formal */
    .table-card {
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

    .custom-table thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.76rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .custom-table tbody td {
        padding: 1rem 1.25rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.9rem;
    }
    .custom-table tbody tr:last-child td {
        border-bottom: none;
    }
    .custom-table tbody tr {
        transition: background-color 0.2s ease;
    }
    .custom-table tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Badge & Pill */
    .kode-pill {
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

    .book-item-pill {
        background-color: #f8fafc;
        border: 1px solid var(--lib-border);
        border-radius: 0.55rem;
        padding: 0.4rem 0.65rem;
        margin-bottom: 0.35rem;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 0.5rem;
    }
    .book-item-pill:last-child {
        margin-bottom: 0;
    }

    .copy-code-tag {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-size: 0.74rem;
        background: #ffffff;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.14rem 0.45rem;
        border-radius: 0.35rem;
        font-weight: 600;
        white-space: nowrap;
    }

    .status-pill {
        padding: 0.34rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .badge-soft-warning {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .badge-soft-success {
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

    /* Penyesuaian khusus layar HP (< 768px) */
    @media (max-width: 767.98px) {
        .formal-card-header {
            padding: 1rem;
        }
        .custom-table thead th,
        .custom-table tbody td {
            padding: 0.75rem 0.75rem;
        }
        .kode-pill-sm {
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
{{-- Grid Kartu Utama --}}
<div class="row g-3 g-xl-4 mb-4 animate-section">
    {{-- Kartu Digital Anggota --}}
    <div class="col-12 col-lg-5">
        <div class="member-hero-card p-4 h-100 d-flex flex-column justify-content-between">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="text-white-50 small text-uppercase fw-semibold mb-1" style="letter-spacing: 0.06em;">
                        Kartu Anggota Digital
                    </div>
                    <h5 class="fw-bold mb-0">{{ Auth::user()->nama_lengkap ?? 'Anggota Perpustakaan' }}</h5>
                </div>
                <div class="bg-white bg-opacity-15 p-2 rounded-3">
                    <i class="bi bi-person-vcard fs-4 text-white"></i>
                </div>
            </div>

            <div class="my-2">
                <div class="text-white-50 small mb-1">Nomor Kartu Anggota</div>
                <div class="member-card-number fs-5 fw-bold">
                    {{ $member->no_kartu_anggota ?? '-' }}
                </div>
            </div>

            <div class="d-flex align-items-center justify-content-between pt-3 mt-2 border-top border-white border-opacity-15 small">
                <span class="text-white-50">Batas Maksimal Peminjaman</span>
                <span class="badge bg-white text-primary fw-bold px-3 py-1 rounded-pill">
                    <i class="bi bi-book-half me-1"></i> {{ $member->maksimal_peminjaman ?? 0 }} Buku
                </span>
            </div>
        </div>
    </div>

    {{-- Transaksi Peminjaman Aktif --}}
    <div class="col-12 col-sm-6 col-lg-3">
        <div class="stat-card h-100">
            <div class="card-body p-4 d-flex flex-column justify-content-between h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div class="stat-label">Peminjaman<br>Aktif</div>
                    <div class="stat-icon bg-warning bg-opacity-15 text-dark">
                        <i class="bi bi-hourglass-split"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <div class="stat-value text-warning">{{ $peminjamanAktif->count() }}</div>
                    <div class="small text-muted mt-1">Transaksi berjalan</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Koleksi Katalog Buku --}}
    <div class="col-12 col-sm-6 col-lg-4">
        <div class="stat-card h-100">
            <div class="card-body p-4 d-flex flex-column justify-content-between h-100">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <div class="stat-label mb-1">Koleksi Katalog Buku</div>
                        <div class="stat-value">{{ number_format($totalBuku) }} <span class="fs-6 fw-semibold text-muted">Judul</span></div>
                    </div>
                    <div class="stat-icon bg-success bg-opacity-10 text-success">
                        <i class="bi bi-journal-richtext"></i>
                    </div>
                </div>
                <div class="mt-3 pt-2 border-top">
                    <a href="{{ route('anggota.katalog') }}" class="btn btn-sm btn-outline-success btn-smooth w-100 fw-semibold">
                        <i class="bi bi-search me-1"></i> Jelajahi Katalog Buku
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Riwayat Peminjaman Terakhir --}}
<div class="table-card animate-section" style="animation-delay: 0.08s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-check"></i>
            </span>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Riwayat Peminjaman Terakhir Anda</h6>
                <small class="text-muted">Pantau jadwal pengembalian dan rincian buku yang Anda pinjam</small>
            </div>
        </div>
        <a href="{{ route('anggota.katalog') }}" class="btn btn-sm btn-primary btn-smooth fw-semibold px-3 py-2 shadow-sm w-100 w-sm-auto text-center">
            <i class="bi bi-book me-1"></i> Cari Buku Lain
        </a>
    </div>

    <div class="table-responsive">
        <table class="table custom-table mb-0">
            <thead>
                <tr>
                    <th class="d-none d-md-table-cell">Kode Peminjaman</th>
                    <th class="d-none d-lg-table-cell">Tgl Pinjam</th>
                    <th class="d-none d-md-table-cell">Jatuh Tempo</th>
                    <th>Buku yang Dipinjam</th>
                    <th class="d-none d-md-table-cell">Status</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPeminjaman as $trx)
                    @php
                        $today = now()->startOfDay();
                        $dueDate = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->startOfDay();
                        $isOverdue = $trx->status === 'aktif' && $today->gt($dueDate);
                        $daysLeft = (int) $today->diffInDays($dueDate, false);
                    @endphp
                    <tr>
                        <td class="d-none d-md-table-cell">
                            <span class="kode-pill">{{ $trx->kode_peminjaman }}</span>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <span class="text-secondary small">
                                {{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            <div class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-dark fw-medium' }}">
                                {{ $dueDate->format('d M Y') }}
                            </div>
                            @if ($trx->status === 'aktif')
                                @if ($isOverdue)
                                    <small class="text-danger fw-semibold" style="font-size: 0.72rem;">
                                        <i class="bi bi-exclamation-triangle-fill"></i> Lewat {{ abs($daysLeft) }} hari
                                    </small>
                                @elseif ($daysLeft === 0)
                                    <small class="text-warning fw-semibold" style="font-size: 0.72rem;">
                                        <i class="bi bi-clock-fill"></i> Jatuh tempo hari ini
                                    </small>
                                @else
                                    <small class="text-muted" style="font-size: 0.72rem;">
                                        Sisa {{ $daysLeft }} hari lagi
                                    </small>
                                @endif
                            @endif
                        </td>
                        <td>
                            {{-- Ringkasan Kode Transaksi & Status khusus tampilan HP (< 768px) --}}
                            <div class="d-flex flex-wrap align-items-center gap-2 mb-2 d-md-none">
                                <span class="kode-pill kode-pill-sm">{{ $trx->kode_peminjaman }}</span>
                                @if ($trx->status === 'aktif')
                                    <span class="status-pill status-pill-sm badge-soft-warning">
                                        <i class="bi bi-book-half"></i> Dipinjam
                                    </span>
                                @else
                                    <span class="status-pill status-pill-sm badge-soft-success">
                                        <i class="bi bi-check-circle-fill"></i> Dikembalikan
                                    </span>
                                @endif
                            </div>

                            {{-- Daftar Buku --}}
                            @foreach ($trx->details as $det)
                                <div class="book-item-pill">
                                    <span class="small fw-medium text-dark text-truncate" style="max-width: 190px;" title="{{ $det->exemplar->book->title ?? '-' }}">
                                        <i class="bi bi-book text-primary me-1"></i>{{ $det->exemplar->book->title ?? '-' }}
                                    </span>
                                    @if (!empty($det->exemplar->copy_code))
                                        <span class="copy-code-tag d-none d-sm-inline-block">{{ $det->exemplar->copy_code }}</span>
                                    @endif
                                </div>
                            @endforeach

                            {{-- Info Jatuh Tempo ringkas di HP (< 768px) --}}
                            <div class="mt-1 d-md-none" style="font-size: 0.75rem;">
                                <span class="text-muted">Tempo: </span>
                                <span class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-dark fw-semibold' }}">
                                    {{ $dueDate->format('d M Y') }}
                                </span>
                                @if ($trx->status === 'aktif')
                                    @if ($isOverdue)
                                        <span class="text-danger fw-semibold ms-1">(Lewat {{ abs($daysLeft) }} hari)</span>
                                    @elseif ($daysLeft === 0)
                                        <span class="text-warning fw-semibold ms-1">(Hari ini)</span>
                                    @else
                                        <span class="text-muted ms-1">(Sisa {{ $daysLeft }} hari)</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if ($trx->status === 'aktif')
                                <span class="status-pill badge-soft-warning">
                                    <i class="bi bi-book-half"></i> Dipinjam
                                </span>
                            @else
                                <span class="status-pill badge-soft-success">
                                    <i class="bi bi-check-circle-fill"></i> Dikembalikan
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('peminjaman.show', $trx->id) }}" class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1 px-2 px-md-3" title="Lihat Detail Peminjaman">
                                <i class="bi bi-eye d-md-none"></i>
                                <span style="font-size: 0.78rem;">Detail</span>
                                <i class="bi bi-chevron-right d-none d-md-inline small"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-journal-x text-secondary fs-3"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1">Belum Ada Riwayat Peminjaman</h6>
                            <p class="small text-muted mb-3">Anda belum pernah meminjam buku. Mulai jelajahi koleksi kami sekarang!</p>
                            <a href="{{ route('anggota.katalog') }}" class="btn btn-sm btn-primary btn-smooth px-3">
                                Lihat Katalog Buku
                            </a>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection