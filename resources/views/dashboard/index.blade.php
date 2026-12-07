@extends('layouts.app')

@section('title', 'Dashboard Staf')
@section('page-title', 'Dashboard Admin & Petugas')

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

    /* Banner Selamat Datang */
    .welcome-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 65%, #2563eb 100%);
        border-radius: 1rem;
        position: relative;
        overflow: hidden;
        box-shadow: 0 10px 25px -5px rgba(30, 58, 138, 0.25);
    }
    .welcome-banner::after {
        content: '';
        position: absolute;
        top: -45%;
        right: -8%;
        width: 280px;
        height: 280px;
        background: radial-gradient(circle, rgba(255, 255, 255, 0.16) 0%, rgba(255, 255, 255, 0) 70%);
        border-radius: 50%;
        pointer-events: none;
    }

    /* Kartu Statistik */
    .stat-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        transition: var(--smooth-transition);
        position: relative;
        overflow: hidden;
    }
    .stat-card:hover {
        transform: translateY(-4px);
        box-shadow: 0 12px 24px -8px rgba(15, 23, 42, 0.08);
        border-color: #cbd5e1;
    }
    .stat-icon {
        width: 52px;
        height: 52px;
        border-radius: 0.85rem;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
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
        font-size: 1.65rem;
        font-weight: 800;
        color: #0f172a;
        letter-spacing: -0.02em;
        font-variant-numeric: tabular-nums;
    }

    /* Kartu Tabel Formal */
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
        padding: 0.95rem 1.25rem;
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

    /* Avatar & Badge */
    .avatar-circle {
        width: 38px;
        height: 38px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.82rem;
        display: flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(30, 58, 138, 0.2);
    }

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
    .badge-soft-info {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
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
        .avatar-circle {
            width: 34px;
            height: 34px;
            font-size: 0.76rem;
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
        .stat-value {
            font-size: 1.4rem;
        }
    }
</style>
@endpush

@section('content')
{{-- Header Banner & Quick Action --}}
<div class="welcome-banner p-3 p-md-4 mb-4 text-white animate-section">
    <div class="row align-items-center justify-content-between g-3">
        <div class="col-12 col-lg-7">
            <div class="d-flex align-items-center gap-2 mb-2">
                <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25 px-3 py-1 rounded-pill small">
                    <i class="bi bi-calendar3 me-1"></i> {{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}
                </span>
            </div>
            <h4 class="fw-bold mb-1">Ringkasan Operasional Perpustakaan</h4>
            <p class="text-white-50 mb-0 small">Pantau ketersediaan koleksi, aktivitas sirkulasi anggota, dan status denda secara real-time.</p>
        </div>
        <div class="col-12 col-lg-5 text-lg-end d-flex flex-wrap justify-content-lg-end gap-2">
            <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-light btn-smooth fw-semibold px-3 py-2 flex-fill flex-sm-grow-0 text-center">
                <i class="bi bi-arrow-down-left-circle me-1"></i> Pengembalian
            </a>
            <a href="{{ route('peminjaman.index') }}" class="btn btn-light text-primary btn-smooth fw-bold px-4 py-2 shadow-sm flex-fill flex-sm-grow-0 text-center">
                <i class="bi bi-plus-lg me-1"></i> Kelola Peminjaman
            </a>
        </div>
    </div>
</div>

{{-- Grid Statistik Utama --}}
<div class="row g-3 g-xl-4 mb-4 animate-section" style="animation-delay: 0.06s;">
    {{-- Total Judul Buku --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card h-100">
            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Judul Buku</div>
                    <div class="stat-value">{{ number_format($totalBuku) }}</div>
                    <div class="small text-muted mt-1">Koleksi terdaftar</div>
                </div>
                <div class="stat-icon bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-bookmark-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Eksemplar Fisik --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card h-100">
            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Eksemplar Fisik</div>
                    <div class="stat-value">{{ number_format($totalEksemplar) }}</div>
                    <div class="small text-muted mt-1">Unit fisik tercatat</div>
                </div>
                <div class="stat-icon bg-info bg-opacity-10 text-info">
                    <i class="bi bi-upc-scan"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Anggota Terdaftar --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card h-100">
            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Anggota Terdaftar</div>
                    <div class="stat-value">{{ number_format($totalAnggota) }}</div>
                    <div class="small text-muted mt-1">Pemustaka terdaftar</div>
                </div>
                <div class="stat-icon bg-success bg-opacity-10 text-success">
                    <i class="bi bi-people-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Peminjaman Aktif --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card h-100">
            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Peminjaman Aktif</div>
                    <div class="stat-value text-warning">{{ number_format($peminjamanAktif) }}</div>
                    <div class="small text-muted mt-1">Sedang dipinjam</div>
                </div>
                <div class="stat-icon bg-warning bg-opacity-15 text-dark">
                    <i class="bi bi-arrow-up-right-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Total Pengembalian --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card h-100">
            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Total Pengembalian</div>
                    <div class="stat-value">{{ number_format($totalPengembalian) }}</div>
                    <div class="small text-muted mt-1">Transaksi selesai</div>
                </div>
                <div class="stat-icon bg-secondary bg-opacity-10 text-secondary">
                    <i class="bi bi-arrow-down-left-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Denda Belum Lunas --}}
    <div class="col-12 col-sm-6 col-xl-4">
        <div class="stat-card h-100">
            <div class="card-body p-3 p-md-4 d-flex align-items-center justify-content-between">
                <div>
                    <div class="stat-label mb-1">Denda Belum Lunas</div>
                    <div class="stat-value text-danger">Rp {{ number_format($dendaBelumLunas, 0, ',', '.') }}</div>
                    <div class="small text-muted mt-1">Menunggu pembayaran</div>
                </div>
                <div class="stat-icon bg-danger bg-opacity-10 text-danger">
                    <i class="bi bi-cash-coin"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- Tabel Transaksi Peminjaman Terbaru --}}
<div class="formal-card animate-section" style="animation-delay: 0.12s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-clock-history"></i>
            </span>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Transaksi Peminjaman Terbaru</h6>
                <small class="text-muted">Daftar sirkulasi peminjaman buku terkini</small>
            </div>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-sm btn-outline-primary btn-smooth bg-white fw-semibold px-3 py-2 w-100 w-sm-auto text-center">
            Lihat Semua <i class="bi bi-arrow-right ms-1"></i>
        </a>
    </div>

    <div class="table-responsive">
        <table class="table custom-table mb-0">
            <thead>
                <tr>
                    <th class="d-none d-md-table-cell">Kode Transaksi</th>
                    <th>Anggota</th>
                    <th class="d-none d-lg-table-cell">Tgl Pinjam</th>
                    <th class="d-none d-md-table-cell">Jatuh Tempo</th>
                    <th class="d-none d-lg-table-cell">Jumlah</th>
                    <th class="d-none d-md-table-cell">Status</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($recentPeminjaman as $item)
                    @php
                        $namaAnggota = $item->member->user->nama_lengkap ?? 'Anggota';
                        $inisial = collect(explode(' ', $namaAnggota))->map(fn($w) => mb_substr($w, 0, 1))->take(2)->implode('');
                        $today = now()->startOfDay();
                        $dueDate = \Carbon\Carbon::parse($item->tanggal_jatuh_tempo)->startOfDay();
                        $isOverdue = $item->status === 'aktif' && $today->gt($dueDate);
                    @endphp
                    <tr>
                        <td class="d-none d-md-table-cell">
                            <span class="kode-pill">{{ $item->kode_peminjaman }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <div class="avatar-circle d-none d-sm-flex">
                                    {{ strtoupper($inisial) }}
                                </div>
                                <div class="w-100">
                                    <div class="fw-semibold text-dark">{{ $item->member->user->nama_lengkap ?? '-' }}</div>
                                    <div class="small text-muted d-none d-md-block">
                                        <i class="bi bi-person-badge me-1"></i>{{ $item->member->no_kartu_anggota ?? 'Tanpa Kartu' }}
                                    </div>

                                    {{-- Ringkasan Kode Transaksi, Status, Jumlah Buku & Jatuh Tempo khusus HP (< 768px) --}}
                                    <div class="d-flex flex-wrap align-items-center gap-1 mt-1 d-md-none">
                                        <span class="kode-pill kode-pill-sm">{{ $item->kode_peminjaman }}</span>
                                        @if ($item->status === 'aktif')
                                            <span class="status-pill status-pill-sm badge-soft-warning">
                                                <i class="bi bi-hourglass-split"></i> Aktif
                                            </span>
                                        @else
                                            <span class="status-pill status-pill-sm badge-soft-success">
                                                <i class="bi bi-check-circle-fill"></i> Selesai
                                            </span>
                                        @endif
                                        <span class="status-pill status-pill-sm badge-soft-info">
                                            <i class="bi bi-book"></i> {{ $item->details->count() }} Buku
                                        </span>
                                    </div>
                                    <div class="mt-1 d-md-none" style="font-size: 0.75rem;">
                                        <span class="text-muted">Tempo: </span>
                                        <span class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-dark fw-medium' }}">
                                            {{ $dueDate->format('d M Y') }}
                                        </span>
                                        @if ($isOverdue)
                                            <span class="text-danger fw-semibold ms-1">(Terlambat)</span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <span class="text-secondary small">
                                {{ \Carbon\Carbon::parse($item->tanggal_pinjam)->format('d M Y') }}
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            <span class="{{ $isOverdue ? 'text-danger fw-bold' : 'text-secondary small' }}">
                                {{ $dueDate->format('d M Y') }}
                            </span>
                            @if ($isOverdue)
                                <div class="small text-danger fw-semibold" style="font-size: 0.72rem;">
                                    <i class="bi bi-exclamation-circle-fill"></i> Terlambat
                                </div>
                            @endif
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <span class="status-pill badge-soft-info">
                                <i class="bi bi-book"></i> {{ $item->details->count() }} Buku
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if ($item->status === 'aktif')
                                <span class="status-pill badge-soft-warning">
                                    <i class="bi bi-hourglass-split"></i> Aktif
                                </span>
                            @else
                                <span class="status-pill badge-soft-success">
                                    <i class="bi bi-check-circle-fill"></i> Selesai
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <a href="{{ route('peminjaman.show', $item->id) }}" class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1 px-2 px-md-3 fw-medium" title="Lihat Detail Transaksi">
                                <i class="bi bi-eye d-md-none"></i>
                                <span style="font-size: 0.78rem;">Detail</span>
                                <i class="bi bi-chevron-right d-none d-md-inline small"></i>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-inbox text-secondary fs-3"></i>
                            </div>
                            <h6 class="fw-semibold text-dark mb-1">Belum Ada Transaksi</h6>
                            <p class="small text-muted mb-0">Data peminjaman terbaru akan muncul di sini setelah transaksi dibuat.</p>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection