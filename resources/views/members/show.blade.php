@extends('layouts.app')

@section('title', 'Detail Anggota - ' . ($member->user->nama_lengkap ?? ''))
@section('page-title', 'Profil & Riwayat Anggota')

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

    /* Tombol Kembali */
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

    /* Kartu Formal */
    .detail-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .profile-sticky-wrapper {
        position: sticky;
        top: 1.5rem;
    }

    /* Header Kartu Identitas Anggota */
    .member-card-banner {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 65%, #2563eb 100%);
        padding: 1.5rem 1.25rem 2.75rem;
        position: relative;
        overflow: hidden;
    }
    .member-card-banner::after {
        content: '';
        position: absolute;
        top: -40%;
        right: -15%;
        width: 180px;
        height: 180px;
        background: radial-gradient(circle, rgba(255,255,255,0.12) 0%, transparent 70%);
        border-radius: 50%;
    }

    .member-profile-avatar {
        width: 78px;
        height: 78px;
        border-radius: 50%;
        background: #ffffff;
        color: var(--lib-primary);
        border: 4px solid #ffffff;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.15);
        font-size: 1.85rem;
        font-weight: 800;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        margin-top: -39px;
        position: relative;
        z-index: 2;
    }

    .card-number-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.3rem 0.75rem;
        border-radius: 0.5rem;
        font-size: 0.82rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        display: inline-block;
    }

    /* List Info Profil */
    .profile-info-item {
        background-color: var(--lib-bg-subtle);
        border: 1px solid #f1f5f9;
        border-radius: 0.7rem;
        padding: 0.7rem 0.95rem;
        margin-bottom: 0.6rem;
    }
    .profile-info-item:last-child {
        margin-bottom: 0;
    }
    .profile-info-label {
        font-size: 0.7rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.15rem;
    }
    .profile-info-value {
        font-size: 0.9rem;
        font-weight: 600;
        color: #0f172a;
    }

    /* Mini Stat Box */
    .stat-mini-card {
        background-color: var(--lib-surface);
        border: 1px solid var(--lib-border);
        border-radius: 0.85rem;
        padding: 0.95rem 1.15rem;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.03);
        transition: var(--smooth-transition);
    }
    .stat-mini-card:hover {
        transform: translateY(-2px);
        border-color: #cbd5e1;
    }

    /* Section Header */
    .section-card-header {
        background-color: #f8fafc;
        border-bottom: 1px solid var(--lib-border);
        padding: 1.05rem 1.35rem;
    }
    .icon-box {
        width: 36px;
        height: 36px;
        border-radius: 0.6rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.05rem;
        flex-shrink: 0;
    }

    /* Tabel Formal */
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
    .loan-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.25rem 0.55rem;
        border-radius: 0.45rem;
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
        font-size: 0.74rem;
        font-weight: 600;
    }

    /* Soft Status Pills */
    .status-pill {
        padding: 0.32rem 0.7rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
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
    .status-loan-active {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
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
        .section-card-header {
            padding: 1rem;
        }
        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem;
        }
        .stat-mini-card {
            padding: 0.75rem 0.65rem;
        }
        .stat-mini-card .small {
            font-size: 0.72rem;
        }
        .loan-code-badge-sm {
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
@php
    $namaAnggota = $member->user->nama_lengkap ?? '-';
    $statusAkun = $member->user->status ?? 'inactive';
    $totalTransaksi = $member->peminjaman->count();
    $sedangAktif = $member->peminjaman->where('status', 'aktif')->count();
    $sudahSelesai = $member->peminjaman->where('status', '!=', 'aktif')->count();
@endphp

{{-- Bar Navigasi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 animate-section">
    <a href="{{ route('members.index') }}" class="btn btn-back-formal btn-sm px-3 py-2 shadow-sm flex-fill flex-sm-grow-0 text-center">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar Anggota
    </a>

    <a href="{{ route('members.edit', $member->id) }}" class="btn btn-outline-warning text-dark btn-sm btn-smooth px-3 py-2 bg-white shadow-sm fw-semibold flex-fill flex-sm-grow-0 text-center">
        <i class="bi bi-pencil-square me-1"></i> Edit Profil Anggota
    </a>
</div>

<div class="row g-4">
    {{-- Kolom Kiri: Kartu Anggota --}}
    <div class="col-lg-4 animate-section" style="animation-delay: 0.05s;">
        <div class="profile-sticky-wrapper">
            <div class="detail-card">
                <div class="member-card-banner text-white text-center">
                    <span class="badge bg-white bg-opacity-15 text-white border border-white border-opacity-25 rounded-pill px-3 py-1 small">
                        <i class="bi bi-person-vcard me-1"></i> Kartu Anggota Perpustakaan
                    </span>
                </div>

                <div class="card-body px-3 px-sm-4 pb-4 pt-0 text-center">
                    <div class="member-profile-avatar">
                        {{ strtoupper(mb_substr($namaAnggota, 0, 1)) }}
                    </div>

                    <h5 class="fw-bold text-dark mt-2 mb-1">{{ $namaAnggota }}</h5>
                    <div class="mb-2">
                        <span class="card-number-badge">{{ $member->no_kartu_anggota }}</span>
                    </div>

                    <div class="mb-4">
                        @if ($statusAkun === 'active')
                            <span class="status-pill status-active">
                                <i class="bi bi-check-circle-fill"></i> Akun Aktif
                            </span>
                        @elseif ($statusAkun === 'suspended')
                            <span class="status-pill status-suspended">
                                <i class="bi bi-slash-circle-fill"></i> Ditangguhkan
                            </span>
                        @else
                            <span class="status-pill status-inactive">
                                <i class="bi bi-dash-circle-fill"></i> Nonaktif
                            </span>
                        @endif
                    </div>

                    <div class="text-start">
                        <div class="profile-info-item">
                            <div class="profile-info-label"><i class="bi bi-envelope me-1"></i> Email Login</div>
                            <div class="profile-info-value text-break">{{ $member->user->email ?? '-' }}</div>
                        </div>

                        <div class="profile-info-item">
                            <div class="profile-info-label"><i class="bi bi-telephone me-1"></i> No. Telepon / WhatsApp</div>
                            <div class="profile-info-value">{{ $member->no_telepon ?: '-' }}</div>
                        </div>

                        <div class="profile-info-item">
                            <div class="profile-info-label"><i class="bi bi-book me-1"></i> Kuota Maksimal Peminjaman</div>
                            <div class="profile-info-value text-primary">Maksimal {{ $member->maksimal_peminjaman }} Buku</div>
                        </div>

                        <div class="profile-info-item">
                            <div class="profile-info-label"><i class="bi bi-geo-alt me-1"></i> Alamat Lengkap</div>
                            <div class="profile-info-value fw-normal text-secondary small" style="line-height: 1.55;">
                                {{ $member->alamat ?: 'Alamat belum dilengkapi.' }}
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Ringkasan & Riwayat Transaksi Peminjaman --}}
    <div class="col-lg-8 animate-section" style="animation-delay: 0.1s;">
        {{-- Ringkasan Statistik Peminjaman Anggota --}}
        <div class="row g-2 g-sm-3 mb-4">
            <div class="col-4">
                <div class="stat-mini-card text-center text-sm-start h-100">
                    <div class="small text-muted mb-1">Total Transaksi</div>
                    <div class="fs-4 fw-bold text-dark">{{ $totalTransaksi }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-mini-card text-center text-sm-start h-100">
                    <div class="small text-muted mb-1">Sedang Dipinjam</div>
                    <div class="fs-4 fw-bold text-warning">{{ $sedangAktif }}</div>
                </div>
            </div>
            <div class="col-4">
                <div class="stat-mini-card text-center text-sm-start h-100">
                    <div class="small text-muted mb-1">Selesai Kembali</div>
                    <div class="fs-4 fw-bold text-success">{{ $sudahSelesai }}</div>
                </div>
            </div>
        </div>

        {{-- Tabel Riwayat Peminjaman --}}
        <div class="detail-card">
            <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                <div class="d-flex align-items-center gap-2">
                    <span class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-clock-history"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Riwayat Transaksi Peminjaman</h6>
                        <small class="text-muted">Catatan seluruh aktivitas peminjaman buku oleh anggota ini</small>
                    </div>
                </div>
                <span class="badge bg-light text-dark border px-3 py-2">
                    {{ $totalTransaksi }} Riwayat
                </span>
            </div>

            <div class="table-responsive">
                <table class="table table-formal align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="d-none d-md-table-cell">Kode Transaksi</th>
                            <th class="d-none d-lg-table-cell">Jadwal Pinjam</th>
                            <th>Daftar Buku</th>
                            <th class="d-none d-md-table-cell">Status</th>
                            <th class="text-end" style="width: 105px;">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($member->peminjaman as $trx)
                            @php
                                $today = \Carbon\Carbon::now()->startOfDay();
                                $dueDate = \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->startOfDay();
                                $isOverdue = $trx->status === 'aktif' && $today->gt($dueDate);
                            @endphp
                            <tr>
                                <td class="d-none d-md-table-cell">
                                    <span class="loan-code-badge">{{ $trx->kode_peminjaman }}</span>
                                </td>
                                <td class="small d-none d-lg-table-cell">
                                    <div class="text-muted">
                                        Pinjam: <strong class="text-dark">{{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d M Y') }}</strong>
                                    </div>
                                    <div class="{{ $isOverdue ? 'text-danger fw-semibold' : 'text-muted' }}">
                                        Tempo: {{ \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->format('d M Y') }}
                                        @if ($isOverdue)
                                            <span class="badge bg-danger ms-1" style="font-size: 0.65rem;">Telat</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    {{-- Ringkasan Kode Transaksi & Status khusus HP (< 768px) --}}
                                    <div class="d-flex flex-wrap align-items-center gap-2 mb-2 d-md-none">
                                        <span class="loan-code-badge loan-code-badge-sm">{{ $trx->kode_peminjaman }}</span>
                                        @if ($trx->status === 'aktif')
                                            <span class="status-pill status-pill-sm status-loan-active">
                                                <i class="bi bi-clock-fill"></i> Aktif
                                            </span>
                                        @else
                                            <span class="status-pill status-pill-sm status-active">
                                                <i class="bi bi-check-circle-fill"></i> Selesai
                                            </span>
                                        @endif
                                    </div>

                                    {{-- Daftar Buku --}}
                                    <ul class="list-unstyled mb-0 small d-flex flex-column gap-1">
                                        @foreach ($trx->details as $det)
                                            <li class="d-flex flex-wrap align-items-center gap-1">
                                                <i class="bi bi-book text-primary"></i>
                                                <span class="fw-medium text-dark">{{ $det->exemplar->book->title ?? '-' }}</span>
                                                @if (!empty($det->exemplar->copy_code))
                                                    <span class="copy-code-mini d-none d-sm-inline-block">{{ $det->exemplar->copy_code }}</span>
                                                @endif
                                            </li>
                                        @endforeach
                                    </ul>

                                    {{-- Jadwal Pinjam & Tempo ringkas di layar < 992px (HP & Tablet) --}}
                                    <div class="mt-2 d-lg-none" style="font-size: 0.75rem;">
                                        <span class="text-muted">Pinjam: </span>
                                        <span class="text-dark fw-medium">{{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d M Y') }}</span>
                                        <span class="text-muted mx-1">•</span>
                                        <span class="text-muted">Tempo: </span>
                                        <span class="{{ $isOverdue ? 'text-danger fw-semibold' : 'text-dark fw-medium' }}">
                                            {{ \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->format('d M Y') }}
                                        </span>
                                        @if ($isOverdue)
                                            <span class="badge bg-danger ms-1" style="font-size: 0.62rem;">Telat</span>
                                        @endif
                                    </div>
                                </td>
                                <td class="d-none d-md-table-cell">
                                    @if ($trx->status === 'aktif')
                                        <span class="status-pill status-loan-active">
                                            <i class="bi bi-clock-fill"></i> Aktif
                                        </span>
                                    @else
                                        <span class="status-pill status-active">
                                            <i class="bi bi-check-circle-fill"></i> Selesai
                                        </span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('peminjaman.show', $trx->id) }}" class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1 px-2 px-md-3" title="Lihat Detail Peminjaman">
                                        <i class="bi bi-eye d-md-none"></i>
                                        <span style="font-size: 0.78rem;">Detail</span>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                        <i class="bi bi-journal-x text-secondary fs-3"></i>
                                    </div>
                                    <div class="fw-semibold text-dark">Belum Ada Riwayat Peminjaman</div>
                                    <small>Anggota ini belum pernah melakukan transaksi peminjaman buku.</small>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection