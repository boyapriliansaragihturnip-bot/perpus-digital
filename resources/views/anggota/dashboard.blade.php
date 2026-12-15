@extends('layouts.app')

@section('title', 'Pinjaman Saya')
@section('page-title', 'Pinjaman Saya')
@section('page-icon', 'bi-journal-bookmark-fill')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-accent: #38bdf8;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --spring-ease: cubic-bezier(0.22, 1, 0.36, 1);
    }

    @keyframes fadeSlideUp {
        from {
            opacity: 0;
            transform: translateY(16px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    .animate-section {
        opacity: 0;
        animation: fadeSlideUp 0.5s var(--spring-ease) var(--delay, 0s) forwards;
    }

    .formal-card {
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.35rem;
        background: var(--lib-surface);
        box-shadow: 0 12px 32px -8px rgba(15, 23, 42, 0.06);
        overflow: hidden;
        position: relative;
    }

    .formal-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.4rem 1.75rem;
    }

    .formal-card-header h5 {
        font-size: 1.15rem;
        font-weight: 700;
        color: #0f172a;
        margin-bottom: 0.15rem;
    }

    .formal-card-header .header-sub {
        font-size: 0.92rem;
        color: #64748b;
    }

    .icon-box-lg {
        width: 48px;
        height: 48px;
        border-radius: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.35rem;
        flex-shrink: 0;
    }

    /* KPI Stat Cards */
    .stat-mini-card {
        border: 1px solid var(--lib-border);
        border-radius: 1.2rem;
        background: var(--lib-surface);
        padding: 1.4rem 1.5rem;
        box-shadow: 0 8px 22px -6px rgba(15, 23, 42, 0.05);
        transition: all 0.3s var(--spring-ease);
        position: relative;
        overflow: hidden;
    }
    .stat-mini-card:hover {
        transform: translateY(-4px);
        border-color: #bfdbfe;
        box-shadow: 0 16px 32px -8px rgba(30, 58, 138, 0.13);
    }
    .stat-label {
        font-size: 0.78rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.2rem;
    }
    .stat-value {
        font-size: 1.45rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .stat-desc {
        font-size: 0.86rem;
        color: #64748b;
    }
    .quota-progress {
        height: 8px;
        border-radius: 999px;
        background-color: #e2e8f0;
        overflow: hidden;
    }
    .quota-progress-bar {
        width: 0%;
        transition: width 0.4s ease;
    }

    /* Tabel Riwayat Peminjaman */
    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        padding: 1.05rem 1.35rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 1.15rem 1.35rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.96rem;
    }
    .table-formal tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Live Filter Riwayat */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 260px;
        height: 44px;
        background-color: #ffffff;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.75rem;
        padding: 0 0.85rem;
        gap: 0.55rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .live-search-box:focus-within {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }
    .live-search-box .search-field {
        flex: 1;
        min-width: 0;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        font-size: 0.94rem;
        color: #0f172a;
    }
    .live-status-select {
        height: 44px;
        width: 185px;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.75rem;
        font-size: 0.94rem;
        padding: 0 0.85rem;
    }

    /* Status & Kode Pills */
    .trx-code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        background-color: #eff6ff;
        color: var(--lib-primary);
        border: 1px solid #dbeafe;
        font-weight: 700;
        font-size: 0.9rem;
        padding: 0.4rem 0.8rem;
        border-radius: 0.55rem;
        display: inline-block;
    }
    .copy-code-pill {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.82rem;
        padding: 0.16rem 0.52rem;
        border-radius: 0.4rem;
    }
    .status-pill {
        padding: 0.42rem 0.9rem;
        border-radius: 2rem;
        font-size: 0.84rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.38rem;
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

    .btn-smooth {
        border-radius: 0.75rem;
        transition: all 0.28s var(--spring-ease);
        font-weight: 600;
    }
    .btn-smooth:hover:not(:disabled) {
        transform: translateY(-2px);
    }

    .btn-primary-glow {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        border: none;
        box-shadow: 0 6px 14px rgba(37, 99, 235, 0.25);
    }
    .btn-primary-glow:hover:not(:disabled) {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e3a8a 100%);
        box-shadow: 0 10px 20px rgba(30, 58, 138, 0.34);
    }

    @media (max-width: 767.98px) {
        .formal-card-header {
            padding: 1.15rem 1.25rem;
        }
        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.9rem 0.9rem;
        }
        .live-search-box,
        .live-status-select {
            width: 100%;
            height: 44px;
        }
        .trx-code-badge-sm {
            padding: 0.25rem 0.55rem;
            font-size: 0.8rem;
            border-radius: 0.45rem;
        }
        .status-pill-sm {
            padding: 0.26rem 0.65rem;
            font-size: 0.78rem;
        }
    }
</style>
@endpush

@section('content')
@php
    $maksPinjam = (int) ($member->maksimal_peminjaman ?? 3);
    $persenKuota = $maksPinjam > 0 ? min(100, round(($sedangDipinjam / $maksPinjam) * 100)) : 0;
@endphp

{{-- Ringkasan Kuota & Statistik Peminjaman Anggota --}}
<div class="row g-3 g-lg-4 mb-4 animate-section" style="--delay: 0s;">
    <div class="col-md-4">
        <div class="stat-mini-card h-100">
            <div class="d-flex align-items-center gap-3 mb-2">
                <span class="icon-box-lg bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-journal-check"></i>
                </span>
                <div>
                    <div class="stat-label">Kuota Pinjam</div>
                    <div class="stat-value">{{ $maksPinjam }} Buku</div>
                </div>
            </div>
            <div class="stat-desc">Maksimal peminjaman aktif bersamaan</div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-mini-card h-100">
            <div class="d-flex align-items-center gap-3 mb-2">
                <span class="icon-box-lg bg-warning bg-opacity-10 text-warning">
                    <i class="bi bi-hourglass-split"></i>
                </span>
                <div>
                    <div class="stat-label">Sedang Dipinjam</div>
                    <div class="stat-value">{{ $sedangDipinjam }} / {{ $maksPinjam }} Buku</div>
                </div>
            </div>
            <div class="quota-progress mt-2">
                <div class="h-100 quota-progress-bar {{ $sedangDipinjam >= $maksPinjam ? 'bg-danger' : 'bg-warning' }}"
                     data-width="{{ $persenKuota }}"></div>
            </div>
        </div>
    </div>

    <div class="col-md-4">
        <div class="stat-mini-card h-100">
            <div class="d-flex align-items-center gap-3 mb-2">
                <span class="icon-box-lg bg-success bg-opacity-10 text-success">
                    <i class="bi bi-bag-check-fill"></i>
                </span>
                <div>
                    <div class="stat-label">Total Transaksi</div>
                    <div class="stat-value">{{ $totalTransaksi }}x Pinjam</div>
                </div>
            </div>
            <div class="stat-desc">Seluruh riwayat transaksi peminjaman Anda</div>
        </div>
    </div>
</div>

{{-- Kartu Utama Riwayat Peminjaman Buku --}}
<div class="formal-card animate-section" style="--delay: 0.08s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box-lg bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-clock-history"></i>
            </span>
            <div>
                <h5>Riwayat Peminjaman Buku Anda</h5>
                <div class="header-sub">Daftar transaksi peminjaman aktif dan yang telah selesai</div>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2 w-100 w-xl-auto justify-content-xl-end">
            <div class="live-search-box">
                <i class="bi bi-search text-muted"></i>
                <input type="text" id="riwayatLiveSearch" class="search-field" placeholder="Cari kode / judul buku..." autocomplete="off">
            </div>

            <select id="riwayatStatusFilter" class="form-select live-status-select">
                <option value="">Semua Status</option>
                <option value="aktif">Sedang Dipinjam</option>
                <option value="terlambat">Terlambat</option>
                <option value="selesai">Dikembalikan</option>
            </select>

            <a href="{{ route('anggota.katalog') }}" class="btn btn-primary btn-primary-glow btn-smooth px-4 py-2 text-nowrap" style="height: 44px; display: inline-flex; align-items: center;">
                <i class="bi bi-plus-circle-fill me-2"></i> Pinjam Buku
            </a>
        </div>
    </div>

    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0" id="riwayatPeminjamanTable">
            <thead>
                <tr>
                    <th class="d-none d-md-table-cell">Kode Transaksi</th>
                    <th>Buku &amp; Eksemplar</th>
                    <th class="d-none d-lg-table-cell">Tgl Pinjam</th>
                    <th class="d-none d-md-table-cell">Batas Kembali</th>
                    <th class="d-none d-md-table-cell">Status &amp; Denda</th>
                    <th class="text-end" style="width: 130px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($riwayatPeminjaman as $trx)
                    @php
                        $jatuhTempo = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->startOfDay();
                        $hariIni = \Carbon\Carbon::now()->startOfDay();
                        $terlambat = $trx->status === 'aktif' && $hariIni->gt($jatuhTempo) ? $jatuhTempo->diffInDays($hariIni) : 0;
                        $sisaHari = $trx->status === 'aktif' && $hariIni->lte($jatuhTempo) ? $hariIni->diffInDays($jatuhTempo) : null;
                        $statusKey = $trx->status === 'aktif' ? ($terlambat > 0 ? 'terlambat' : 'aktif') : 'selesai';
                        $searchIndex = strtolower(
                            $trx->kode_peminjaman . ' ' .
                            $trx->details->map(fn($d) => ($d->exemplar->book->title ?? '') . ' ' . ($d->exemplar->copy_code ?? ''))->join(' ')
                        );
                    @endphp
                    <tr class="riwayat-row" data-status="{{ $statusKey }}" data-search="{{ $searchIndex }}">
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
                            <ul class="list-unstyled mb-0 d-flex flex-column gap-1.5">
                                @foreach ($trx->details as $det)
                                    <li class="d-flex flex-wrap align-items-center gap-2">
                                        <i class="bi bi-book text-primary"></i>
                                        <strong class="text-dark">{{ $det->exemplar->book->title ?? '-' }}</strong>
                                        @if (!empty($det->exemplar->copy_code))
                                            <span class="copy-code-pill d-none d-sm-inline-block">{{ $det->exemplar->copy_code }}</span>
                                        @endif
                                    </li>
                                @endforeach
                            </ul>

                            {{-- Info Batas Kembali & Denda ringkas di HP (< 768px) --}}
                            <div class="mt-2 d-md-none" style="font-size: 0.85rem;">
                                <span class="text-muted">Batas Kembali: </span>
                                <span class="fw-semibold {{ $terlambat > 0 ? 'text-danger' : 'text-dark' }}">
                                    {{ $jatuhTempo->format('d M Y') }}
                                </span>
                                @if ($trx->status === 'aktif')
                                    @if ($terlambat > 0)
                                        <div class="text-danger fw-bold mt-1">
                                            Denda: Rp {{ number_format($terlambat * 1000, 0, ',', '.') }}
                                        </div>
                                    @elseif ($sisaHari === 0)
                                        <span class="text-danger fw-semibold ms-1">(Hari ini!)</span>
                                    @else
                                        <span class="text-muted ms-1">(Sisa {{ $sisaHari }} hari)</span>
                                    @endif
                                @endif
                            </div>
                        </td>
                        <td class="text-muted d-none d-lg-table-cell">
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
                                    <div class="text-danger fw-bold mt-1" style="font-size: 0.86rem;">
                                        Denda: Rp {{ number_format($terlambat * 1000, 0, ',', '.') }}
                                    </div>
                                @else
                                    <span class="status-pill status-active">
                                        <i class="bi bi-hourglass-split"></i> Sedang Dipinjam
                                    </span>
                                    <div class="mt-1 {{ $sisaHari === 0 ? 'text-danger fw-semibold' : 'text-muted' }}" style="font-size: 0.85rem;">
                                        @if ($sisaHari === 0)
                                            Jatuh tempo hari ini!
                                        @else
                                            Sisa {{ $sisaHari }} hari lagi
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
                            <a href="{{ route('peminjaman.show', $trx->id) }}"
                                class="btn btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1 px-3 py-2" style="font-size: 0.88rem;" title="Lihat Detail Peminjaman">
                                <i class="bi bi-eye"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-4 rounded-circle mb-3">
                                <i class="bi bi-journal-x text-secondary fs-2"></i>
                            </div>
                            <h6 class="fw-bold text-dark fs-5">Belum Ada Riwayat Peminjaman</h6>
                            <p class="mb-3">Anda belum memiliki riwayat peminjaman buku.</p>
                            <a href="{{ route('anggota.katalog') }}" class="btn btn-primary btn-smooth px-4 py-2">
                                <i class="bi bi-book me-1"></i> Jelajahi Katalog Buku
                            </a>
                        </td>
                    </tr>
                @endforelse
                <tr id="riwayatEmptyFilterRow" class="d-none">
                    <td colspan="6" class="text-center py-5 text-muted">
                        <i class="bi bi-search fs-2 d-block mb-2 text-secondary"></i>
                        <span class="fw-bold text-dark d-block fs-6">Transaksi Tidak Ditemukan</span>
                        <span>Tidak ada riwayat peminjaman yang cocok dengan filter pencarian Anda.</span>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    @if (method_exists($riwayatPeminjaman, 'hasPages') && $riwayatPeminjaman->hasPages())
        <div class="p-3 p-md-4 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <span class="text-muted" style="font-size: 0.9rem;">
                Menampilkan {{ $riwayatPeminjaman->firstItem() }} - {{ $riwayatPeminjaman->lastItem() }} dari {{ $riwayatPeminjaman->total() }} transaksi
            </span>
            <div>
                {{ $riwayatPeminjaman->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Inisialisasi lebar progress bar kuota pinjaman
        document.querySelectorAll('.quota-progress-bar').forEach(function (bar) {
            const width = bar.getAttribute('data-width') || 0;
            bar.style.width = width + '%';
        });

        // 2. Live Search & Filter Status Riwayat Peminjaman
        const searchInput = document.getElementById('riwayatLiveSearch');
        const statusSelect = document.getElementById('riwayatStatusFilter');
        const rows = document.querySelectorAll('#riwayatPeminjamanTable .riwayat-row');
        const emptyFilterRow = document.getElementById('riwayatEmptyFilterRow');

        function filterRiwayat() {
            if (!rows.length) return;
            const keyword = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const status = statusSelect ? statusSelect.value : '';
            let visibleCount = 0;

            rows.forEach(function (row) {
                const rowText = row.getAttribute('data-search') || '';
                const rowStatus = row.getAttribute('data-status') || '';
                const matchKeyword = keyword === '' || rowText.includes(keyword);
                const matchStatus = status === '' || rowStatus === status;

                if (matchKeyword && matchStatus) {
                    row.classList.remove('d-none');
                    visibleCount++;
                } else {
                    row.classList.add('d-none');
                }
            });

            if (emptyFilterRow) {
                emptyFilterRow.classList.toggle('d-none', visibleCount > 0);
            }
        }

        if (searchInput) searchInput.addEventListener('input', filterRiwayat);
        if (statusSelect) statusSelect.addEventListener('change', filterRiwayat);
    });
</script>
@endpush