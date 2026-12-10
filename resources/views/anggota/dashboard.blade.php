@extends('layouts.app')

@section('title', 'Dashboard Anggota')
@section('page-title', 'Dashboard Anggota')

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

    /* ==========================================================================
       1. ANIMASI & KARTU FORMAL SKALA LEGA
       ========================================================================== */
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

    @keyframes floatOrb {
        0% { transform: translate(0, 0) scale(1); }
        100% { transform: translate(-14px, 12px) scale(1.08); }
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

    /* ==========================================================================
       2. SIDEBAR PROFIL ANGGOTA & NAVIGASI TAB
       ========================================================================== */
    .member-profile-banner {
        background: linear-gradient(135deg, #090d16 0%, #172554 52%, #1d4ed8 100%);
        color: #ffffff;
        padding: 2.35rem 1.5rem 2rem;
        position: relative;
        overflow: hidden;
    }

    .member-profile-banner::before {
        content: '';
        position: absolute;
        top: -35%;
        right: -20%;
        width: 230px;
        height: 230px;
        border-radius: 50%;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.25) 0%, transparent 70%);
        animation: floatOrb 7s ease-in-out infinite alternate;
        pointer-events: none;
    }

    .member-avatar-ring {
        width: 92px;
        height: 92px;
        border-radius: 50%;
        background: linear-gradient(145deg, #ffffff 0%, #eff6ff 100%);
        color: var(--lib-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 2.2rem;
        font-weight: 800;
        box-shadow: 0 12px 26px rgba(9, 13, 22, 0.38);
        border: 4px solid rgba(255, 255, 255, 0.35);
        position: relative;
        z-index: 1;
        transition: transform 0.35s var(--spring-ease);
    }
    .member-profile-banner:hover .member-avatar-ring {
        transform: scale(1.05);
    }

    .member-name-title {
        font-size: 1.15rem;
        font-weight: 700;
        line-height: 1.35;
    }

    .member-email-text {
        font-size: 0.92rem;
    }

    .member-card-badge {
        background: rgba(255, 255, 255, 0.15);
        border: 1px solid rgba(255, 255, 255, 0.3);
        backdrop-filter: blur(8px);
        -webkit-backdrop-filter: blur(8px);
        color: #ffffff;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.88rem;
        font-weight: 700;
        padding: 0.45rem 1.1rem;
        border-radius: 2rem;
        display: inline-flex;
        align-items: center;
        gap: 0.45rem;
        position: relative;
        z-index: 1;
    }

    .member-nav .list-group-item {
        border: none;
        border-bottom: 1px solid #f1f5f9;
        padding: 1.15rem 1.5rem;
        font-size: 1rem;
        font-weight: 500;
        color: #334155;
        background-color: #ffffff;
        transition: all 0.25s var(--spring-ease);
    }
    .member-nav .list-group-item i {
        font-size: 1.15rem;
    }
    .member-nav .list-group-item:last-child {
        border-bottom: none;
    }
    .member-nav .list-group-item:hover:not(.active) {
        background-color: #f8fafc;
        color: var(--lib-primary);
        padding-left: 1.7rem;
    }
    .member-nav .list-group-item.active {
        background: linear-gradient(90deg, #eff6ff 0%, #f8fafc 100%);
        color: var(--lib-primary);
        font-weight: 700;
        border-left: 5px solid var(--lib-secondary);
    }

    /* ==========================================================================
       3. KPI STAT CARDS & QUOTA PROGRESS
       ========================================================================== */
    .stat-mini-card {
        border: 1px solid var(--lib-border);
        border-radius: 1.2rem;
        background: var(--lib-surface);
        padding: 1.5rem 1.55rem;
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
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        text-transform: uppercase;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.2rem;
    }
    .stat-value {
        font-size: 1.5rem;
        font-weight: 800;
        color: #0f172a;
        line-height: 1.2;
    }
    .stat-desc {
        font-size: 0.88rem;
        color: #64748b;
    }
    .quota-progress {
        height: 8px;
        border-radius: 999px;
        background-color: #e2e8f0;
        overflow: hidden;
    }

    /* ==========================================================================
       4. BIODATA & TABEL RIWAYAT PEMINJAMAN
       ========================================================================== */
    .biodata-grid-item {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 1.05rem;
        padding: 1.2rem 1.35rem;
        height: 100%;
        transition: border-color 0.2s ease, background-color 0.2s ease, transform 0.2s ease;
    }
    .biodata-grid-item:hover {
        background-color: #ffffff;
        border-color: #cbd5e1;
        transform: translateY(-2px);
    }
    .biodata-label {
        font-size: 0.8rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.35rem;
    }
    .biodata-value {
        font-size: 1.06rem;
        font-weight: 600;
        color: #0f172a;
        line-height: 1.45;
    }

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

    /* Form Controls & Tombol */
    .form-label-lg-custom {
        font-size: 0.95rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.45rem;
    }
    .form-control-lg-custom {
        min-height: 48px;
        font-size: 0.98rem;
        border: 1.5px solid #cbd5e1;
        border-radius: 0.75rem;
        padding: 0.65rem 1rem;
        transition: all 0.25s ease;
    }
    .form-control-lg-custom:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }
    .toggle-pwd-btn {
        border: 1.5px solid #cbd5e1;
        border-left: none;
        border-radius: 0 0.75rem 0.75rem 0;
        padding: 0 1rem;
        font-size: 1.05rem;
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

    /* Password Strength Bar */
    .pwd-strength-track {
        height: 6px;
        border-radius: 999px;
        background-color: #e2e8f0;
        overflow: hidden;
    }
    .pwd-strength-fill {
        height: 100%;
        width: 0%;
        transition: width 0.3s ease, background-color 0.3s ease;
    }

    /* Penyesuaian khusus layar HP (< 768px) */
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
    $activeTab = session('active_tab') ?? ($errors->has('current_password') || $errors->has('password') ? 'password' : 'profil');
    $maksPinjam = (int) ($member->maksimal_peminjaman ?? 3);
    $persenKuota = $maksPinjam > 0 ? min(100, round(($sedangDipinjam / $maksPinjam) * 100)) : 0;
    $inisialNama = strtoupper(mb_substr(trim($user->nama_lengkap ?? 'A'), 0, 1));
@endphp

<div class="row g-4">
    {{-- Sidebar Menu Khusus Halaman Dashboard Anggota --}}
    <div class="col-lg-3 col-md-4 animate-section" style="--delay: 0s;">
        <div class="formal-card">
            <div class="member-profile-banner text-center">
                <div class="member-avatar-ring mb-3">
                    {{ $inisialNama }}
                </div>
                <h5 class="member-name-title mb-1 position-relative z-1">{{ $user->nama_lengkap }}</h5>
                <div class="member-email-text text-white text-opacity-75 mb-3 position-relative z-1">{{ $user->email }}</div>
                <span class="member-card-badge">
                    <i class="bi bi-credit-card-2-front text-info"></i>
                    {{ $member->no_kartu_anggota ?? '-' }}
                </span>
            </div>

            <div class="list-group list-group-flush nav member-nav" id="anggotaDashboardTabs" role="tablist">
                <button type="button"
                    class="list-group-item list-group-item-action d-flex align-items-center gap-3 {{ $activeTab === 'profil' ? 'active' : '' }}"
                    id="tab-profil-btn" data-bs-toggle="pill" data-bs-target="#tab-profil" role="tab">
                    <i class="bi bi-person-vcard"></i>
                    <span>Profil Saya</span>
                </button>

                <button type="button"
                    class="list-group-item list-group-item-action d-flex align-items-center justify-content-between {{ $activeTab === 'riwayat' ? 'active' : '' }}"
                    id="tab-riwayat-btn" data-bs-toggle="pill" data-bs-target="#tab-riwayat" role="tab">
                    <span class="d-flex align-items-center gap-3">
                        <i class="bi bi-clock-history"></i>
                        <span>Riwayat Peminjaman</span>
                    </span>
                    @if ($sedangDipinjam > 0)
                        <span class="badge bg-warning text-dark rounded-pill px-2.5 py-1 fs-6">{{ $sedangDipinjam }}</span>
                    @endif
                </button>

                <button type="button"
                    class="list-group-item list-group-item-action d-flex align-items-center gap-3 {{ $activeTab === 'password' ? 'active' : '' }}"
                    id="tab-password-btn" data-bs-toggle="pill" data-bs-target="#tab-password" role="tab">
                    <i class="bi bi-key"></i>
                    <span>Ganti Password</span>
                </button>
            </div>
        </div>
    </div>

    {{-- Konten Utama Tab Dashboard Anggota --}}
    <div class="col-lg-9 col-md-8 animate-section" style="--delay: 0.08s;">
        <div class="tab-content" id="anggotaDashboardTabContent">
            {{-- TAB 1: PROFIL SAYA --}}
            <div class="tab-pane fade {{ $activeTab === 'profil' ? 'show active' : '' }}" id="tab-profil" role="tabpanel">
                <div class="row g-3 g-lg-4 mb-4">
                    <div class="col-sm-4">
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
                            <div class="stat-desc">Maksimal aktif bersamaan</div>
                        </div>
                    </div>

                    <div class="col-sm-4">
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

                    <div class="col-sm-4">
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
                            <div class="stat-desc">Riwayat peminjaman tercatat</div>
                        </div>
                    </div>
                </div>

                <div class="formal-card">
                    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-3">
                            <span class="icon-box-lg bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-person-lines-fill"></i>
                            </span>
                            <div>
                                <h5>Informasi Biodata &amp; Kartu Anggota</h5>
                                <div class="header-sub">Detail identitas keanggotaan perpustakaan Anda</div>
                            </div>
                        </div>
                        <span class="status-pill status-returned text-uppercase">
                            <i class="bi bi-patch-check-fill"></i> {{ $user->status }}
                        </span>
                    </div>
                    <div class="card-body p-4 p-lg-4">
                        <div class="row g-3 g-lg-4">
                            <div class="col-sm-6">
                                <div class="biodata-grid-item">
                                    <div class="biodata-label">No. Kartu Anggota</div>
                                    <div class="biodata-value">
                                        <span class="trx-code-badge">{{ $member->no_kartu_anggota ?? '-' }}</span>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="biodata-grid-item">
                                    <div class="biodata-label">Nama Lengkap</div>
                                    <div class="biodata-value">{{ $user->nama_lengkap }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="biodata-grid-item">
                                    <div class="biodata-label">Alamat Email</div>
                                    <div class="biodata-value text-break">{{ $user->email }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="biodata-grid-item">
                                    <div class="biodata-label">No. Telepon / WhatsApp</div>
                                    <div class="biodata-value">{{ $member->no_telepon ?: '-' }}</div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="biodata-grid-item">
                                    <div class="biodata-label">Terdaftar Sejak</div>
                                    <div class="biodata-value">
                                        <i class="bi bi-calendar3 text-primary me-1"></i>
                                        {{ $user->created_at ? $user->created_at->format('d F Y') : '-' }}
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-6">
                                <div class="biodata-grid-item">
                                    <div class="biodata-label">Alamat Lengkap</div>
                                    <div class="biodata-value">{{ $member->alamat ?: '-' }}</div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- TAB 2: RIWAYAT PEMINJAMAN --}}
            <div class="tab-pane fade {{ $activeTab === 'riwayat' ? 'show active' : '' }}" id="tab-riwayat" role="tabpanel">
                <div class="formal-card">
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
            </div>

            {{-- TAB 3: GANTI PASSWORD --}}
            <div class="tab-pane fade {{ $activeTab === 'password' ? 'show active' : '' }}" id="tab-password" role="tabpanel">
                <div class="formal-card">
                    <div class="formal-card-header d-flex align-items-center gap-3">
                        <span class="icon-box-lg bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-shield-lock-fill"></i>
                        </span>
                        <div>
                            <h5>Ganti Password Akun</h5>
                            <div class="header-sub">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda</div>
                        </div>
                    </div>
                    <div class="card-body p-4 p-lg-5">
                        <form action="{{ route('anggota.password.update') }}" method="POST" style="max-width: 560px;" id="changePasswordForm">
                            @csrf
                            <div class="mb-4">
                                <label for="currentPassword" class="form-label form-label-lg-custom">
                                    Password Saat Ini <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" id="currentPassword" name="current_password"
                                        class="form-control form-control-lg-custom @error('current_password') is-invalid @enderror"
                                        placeholder="Masukkan password saat ini" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="currentPassword" title="Tampilkan/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="newPassword" class="form-label form-label-lg-custom">
                                    Password Baru <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" id="newPassword" name="password"
                                        class="form-control form-control-lg-custom @error('password') is-invalid @enderror" minlength="6"
                                        placeholder="Minimal 6 karakter" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="newPassword" title="Tampilkan/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                {{-- Indikator Kekuatan Password --}}
                                <div class="mt-2 d-none" id="pwdStrengthWrapper">
                                    <div class="pwd-strength-track mb-1">
                                        <div class="pwd-strength-fill" id="pwdStrengthBar"></div>
                                    </div>
                                    <div class="text-muted" id="pwdStrengthLabel" style="font-size: 0.85rem;"></div>
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="confirmNewPassword" class="form-label form-label-lg-custom">
                                    Konfirmasi Password Baru <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" id="confirmNewPassword" name="password_confirmation"
                                        class="form-control form-control-lg-custom" minlength="6"
                                        placeholder="Ketik ulang password baru" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="confirmNewPassword" title="Tampilkan/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div id="pwdMatchIndicator" class="mt-2 d-none" style="font-size: 0.88rem;"></div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-primary-glow btn-smooth px-4 py-2.5 fw-semibold w-100 w-sm-auto" style="font-size: 1rem;" id="savePwdBtn">
                                <i class="bi bi-check2-circle me-2"></i> Simpan Password Baru
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Live Search & Filter Status pada Riwayat Peminjaman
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

        // 2. Toggle Show/Hide Password
        document.querySelectorAll('.toggle-pwd-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');
                if (!input) return;

                if (input.type === 'password') {
                    input.type = 'text';
                    if (icon) icon.classList.replace('bi-eye', 'bi-eye-slash');
                } else {
                    input.type = 'password';
                    if (icon) icon.classList.replace('bi-eye-slash', 'bi-eye');
                }
            });
        });

        // 3. Indikator Kekuatan & Kecocokan Password Baru
        const newPwd = document.getElementById('newPassword');
        const confirmPwd = document.getElementById('confirmNewPassword');
        const matchIndicator = document.getElementById('pwdMatchIndicator');
        const strengthWrapper = document.getElementById('pwdStrengthWrapper');
        const strengthBar = document.getElementById('pwdStrengthBar');
        const strengthLabel = document.getElementById('pwdStrengthLabel');

        function checkPasswordStrength() {
            if (!newPwd || !strengthWrapper) return;
            const val = newPwd.value;
            if (!val) {
                strengthWrapper.classList.add('d-none');
                return;
            }
            strengthWrapper.classList.remove('d-none');

            let score = 0;
            if (val.length >= 6) score++;
            if (val.length >= 10) score++;
            if (/[A-Z]/.test(val) && /[a-z]/.test(val)) score++;
            if (/\d/.test(val) || /[^A-Za-z0-9]/.test(val)) score++;

            if (score <= 1) {
                strengthBar.style.width = '30%';
                strengthBar.style.backgroundColor = '#ef4444';
                strengthLabel.innerHTML = 'Kekuatan password: <strong class="text-danger">Lemah</strong>';
            } else if (score <= 3) {
                strengthBar.style.width = '68%';
                strengthBar.style.backgroundColor = '#f59e0b';
                strengthLabel.innerHTML = 'Kekuatan password: <strong class="text-warning">Sedang</strong>';
            } else {
                strengthBar.style.width = '100%';
                strengthBar.style.backgroundColor = '#16a34a';
                strengthLabel.innerHTML = 'Kekuatan password: <strong class="text-success">Kuat</strong>';
            }
        }

        function checkPasswordMatch() {
            if (!newPwd || !confirmPwd || !matchIndicator) return;
            if (!confirmPwd.value) {
                matchIndicator.classList.add('d-none');
                return;
            }
            matchIndicator.classList.remove('d-none');
            if (newPwd.value === confirmPwd.value) {
                matchIndicator.className = 'mt-2 text-success fw-semibold';
                matchIndicator.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Konfirmasi password cocok';
            } else {
                matchIndicator.className = 'mt-2 text-danger fw-semibold';
                matchIndicator.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> Konfirmasi password belum cocok';
            }
        }

        if (newPwd) {
            newPwd.addEventListener('input', function () {
                checkPasswordStrength();
                checkPasswordMatch();
            });
        }
        if (confirmPwd) {
            confirmPwd.addEventListener('input', checkPasswordMatch);
        }

        // 4. Loading state saat simpan password
        const pwdForm = document.getElementById('changePasswordForm');
        if (pwdForm) {
            pwdForm.addEventListener('submit', function () {
                const btn = document.getElementById('savePwdBtn');
                if (btn) {
                    btn.disabled = true;
                    btn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
                }
            });
        }
    });
</script>
@endpush