@extends('layouts.app')

@section('title', 'Dashboard Anggota')
@section('page-title', 'Dashboard Anggota')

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

    /* Kartu Formal */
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
        padding: 1.1rem 1.35rem;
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

    /* Sidebar Profil Anggota */
    .member-profile-banner {
        background: linear-gradient(145deg, #0f172a 0%, #1e3a8a 65%, #2563eb 100%);
        color: #ffffff;
        padding: 1.75rem 1.25rem;
        position: relative;
        overflow: hidden;
    }
    .member-avatar-ring {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: rgba(255, 255, 255, 0.95);
        color: var(--lib-primary);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.25);
        border: 3px solid rgba(255, 255, 255, 0.3);
    }
    .member-card-badge {
        background: rgba(255, 255, 255, 0.14);
        border: 1px solid rgba(255, 255, 255, 0.25);
        backdrop-filter: blur(6px);
        color: #ffffff;
        font-size: 0.78rem;
        font-weight: 600;
        padding: 0.3rem 0.85rem;
        border-radius: 2rem;
        display: inline-block;
    }

    /* Navigasi Tab Sidebar */
    .member-nav .list-group-item {
        border: none;
        border-bottom: 1px solid #f1f5f9;
        padding: 0.9rem 1.25rem;
        font-size: 0.9rem;
        color: #334155;
        background-color: #ffffff;
        transition: var(--smooth-transition);
    }
    .member-nav .list-group-item:last-child {
        border-bottom: none;
    }
    .member-nav .list-group-item:hover:not(.active) {
        background-color: #f8fafc;
        color: var(--lib-primary);
        padding-left: 1.45rem;
    }
    .member-nav .list-group-item.active {
        background-color: #eff6ff;
        color: var(--lib-primary);
        font-weight: 700;
        border-left: 4px solid var(--lib-secondary);
    }

    /* KPI Stat Cards */
    .stat-mini-card {
        border: 1px solid var(--lib-border);
        border-radius: 0.95rem;
        background: var(--lib-surface);
        padding: 1.15rem 1.25rem;
        box-shadow: 0 3px 10px -2px rgba(15, 23, 42, 0.03);
        transition: var(--smooth-transition);
    }
    .stat-mini-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px -5px rgba(15, 23, 42, 0.08);
    }

    /* Tabel Biodata & Riwayat */
    .biodata-table th {
        color: #64748b;
        font-weight: 600;
        font-size: 0.88rem;
        padding: 0.75rem 0.5rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .biodata-table td {
        color: #0f172a;
        font-size: 0.92rem;
        padding: 0.75rem 0.5rem;
        border-bottom: 1px solid #f1f5f9;
    }
    .biodata-table tr:last-child th,
    .biodata-table tr:last-child td {
        border-bottom: none;
    }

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
        padding: 0.95rem 1.15rem;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.88rem;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }

    /* Status & Kode Pills */
    .trx-code-badge {
        background-color: #eff6ff;
        color: var(--lib-primary);
        border: 1px solid #dbeafe;
        font-weight: 700;
        font-size: 0.8rem;
        padding: 0.3rem 0.6rem;
        border-radius: 0.45rem;
        display: inline-block;
    }
    .copy-code-pill {
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.74rem;
        padding: 0.1rem 0.4rem;
        border-radius: 0.35rem;
    }
    .status-pill {
        padding: 0.3rem 0.68rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.3rem;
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

    /* Form Controls */
    .form-control {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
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
        .biodata-table th,
        .biodata-table td {
            display: block;
            width: 100% !important;
            padding: 0.35rem 0;
        }
        .biodata-table th {
            border-bottom: none;
            font-size: 0.78rem;
            padding-top: 0.65rem;
        }
        .biodata-table td {
            padding-bottom: 0.65rem;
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
@php
    // Tentukan tab aktif otomatis (jika habis submit ganti password, buka tab password)
    $activeTab = session('active_tab') ?? ($errors->has('current_password') || $errors->has('password') ? 'password' : 'profil');
@endphp

<div class="row g-4">
    {{-- Sidebar Menu Khusus Halaman Dashboard Anggota --}}
    <div class="col-md-4 col-lg-3 animate-section">
        <div class="formal-card">
            <div class="member-profile-banner text-center">
                <div class="member-avatar-ring mb-3">
                    <i class="bi bi-person-fill fs-1"></i>
                </div>
                <h6 class="fw-bold mb-1">{{ $user->nama_lengkap }}</h6>
                <div class="small text-white-50 mb-2">{{ $user->email }}</div>
                <span class="member-card-badge">
                    <i class="bi bi-credit-card-2-front me-1"></i> {{ $member->no_kartu_anggota ?? '-' }}
                </span>
            </div>

            <div class="list-group list-group-flush nav member-nav" id="anggotaDashboardTabs" role="tablist">
                <button type="button"
                    class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ $activeTab === 'profil' ? 'active' : '' }}"
                    id="tab-profil-btn" data-bs-toggle="pill" data-bs-target="#tab-profil" role="tab">
                    <i class="bi bi-person-vcard"></i> Profil Saya
                </button>

                <button type="button"
                    class="list-group-item list-group-item-action d-flex align-items-center justify-content-between {{ $activeTab === 'riwayat' ? 'active' : '' }}"
                    id="tab-riwayat-btn" data-bs-toggle="pill" data-bs-target="#tab-riwayat" role="tab">
                    <span><i class="bi bi-clock-history me-2"></i> Riwayat Peminjaman</span>
                    @if ($sedangDipinjam > 0)
                        <span class="badge bg-warning text-dark rounded-pill">{{ $sedangDipinjam }}</span>
                    @endif
                </button>

                <button type="button"
                    class="list-group-item list-group-item-action d-flex align-items-center gap-2 {{ $activeTab === 'password' ? 'active' : '' }}"
                    id="tab-password-btn" data-bs-toggle="pill" data-bs-target="#tab-password" role="tab">
                    <i class="bi bi-key"></i> Ganti Password
                </button>
            </div>
        </div>
    </div>

    {{-- Konten Utama Tab Dashboard Anggota --}}
    <div class="col-md-8 col-lg-9 animate-section" style="animation-delay: 0.06s;">
        <div class="tab-content" id="anggotaDashboardTabContent">
            {{-- TAB 1: PROFIL SAYA --}}
            <div class="tab-pane fade {{ $activeTab === 'profil' ? 'show active' : '' }}" id="tab-profil"
                role="tabpanel">
                <div class="row g-3 mb-4">
                    <div class="col-sm-4">
                        <div class="stat-mini-card d-flex align-items-center gap-3">
                            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-journal-check"></i>
                            </span>
                            <div>
                                <div class="small text-muted fw-semibold" style="font-size: 0.74rem;">KUOTA PINJAM</div>
                                <h5 class="fw-bold text-dark mb-0">{{ $member->maksimal_peminjaman ?? 3 }} Buku</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="stat-mini-card d-flex align-items-center gap-3">
                            <span class="icon-box bg-warning bg-opacity-10 text-warning">
                                <i class="bi bi-hourglass-split"></i>
                            </span>
                            <div>
                                <div class="small text-muted fw-semibold" style="font-size: 0.74rem;">SEDANG DIPINJAM</div>
                                <h5 class="fw-bold text-dark mb-0">{{ $sedangDipinjam }} Buku</h5>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="stat-mini-card d-flex align-items-center gap-3">
                            <span class="icon-box bg-success bg-opacity-10 text-success">
                                <i class="bi bi-bag-check-fill"></i>
                            </span>
                            <div>
                                <div class="small text-muted fw-semibold" style="font-size: 0.74rem;">TOTAL TRANSAKSI</div>
                                <h5 class="fw-bold text-dark mb-0">{{ $totalTransaksi }}x Pinjam</h5>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="formal-card">
                    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
                        <div class="d-flex align-items-center gap-2">
                            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-person-lines-fill"></i>
                            </span>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Informasi Biodata &amp; Kartu Anggota</h6>
                                <small class="text-muted">Detail identitas keanggotaan perpustakaan Anda</small>
                            </div>
                        </div>
                        <span class="status-pill status-returned text-uppercase">
                            <i class="bi bi-patch-check-fill"></i> {{ $user->status }}
                        </span>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <table class="table biodata-table align-middle mb-0">
                            <tr>
                                <th width="195">No. Kartu Anggota</th>
                                <td><span class="trx-code-badge">{{ $member->no_kartu_anggota ?? '-' }}</span></td>
                            </tr>
                            <tr>
                                <th>Nama Lengkap</th>
                                <td class="fw-semibold">{{ $user->nama_lengkap }}</td>
                            </tr>
                            <tr>
                                <th>Alamat Email</th>
                                <td class="text-break">{{ $user->email }}</td>
                            </tr>
                            <tr>
                                <th>No. Telepon / WA</th>
                                <td>{{ $member->no_telepon ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Alamat Lengkap</th>
                                <td>{{ $member->alamat ?: '-' }}</td>
                            </tr>
                            <tr>
                                <th>Terdaftar Sejak</th>
                                <td>
                                    <i class="bi bi-calendar3 text-muted me-1"></i>
                                    {{ $user->created_at ? $user->created_at->format('d F Y') : '-' }}
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>

            {{-- TAB 2: RIWAYAT PEMINJAMAN --}}
            <div class="tab-pane fade {{ $activeTab === 'riwayat' ? 'show active' : '' }}" id="tab-riwayat"
                role="tabpanel">
                <div class="formal-card">
                    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                                <i class="bi bi-clock-history"></i>
                            </span>
                            <div>
                                <h6 class="mb-0 fw-bold text-dark">Riwayat Peminjaman Buku Anda</h6>
                                <small class="text-muted">Daftar transaksi peminjaman aktif dan yang telah selesai</small>
                            </div>
                        </div>
                        <a href="{{ route('anggota.katalog') }}" class="btn btn-primary btn-sm btn-smooth px-3 py-2 fw-semibold shadow-sm w-100 w-sm-auto text-center">
                            <i class="bi bi-plus-circle-fill me-1"></i> Pinjam Buku
                        </a>
                    </div>
                    <div class="table-responsive">
                        <table class="table table-formal align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="d-none d-md-table-cell">Kode Transaksi</th>
                                    <th>Buku &amp; Eksemplar</th>
                                    <th class="d-none d-lg-table-cell">Tgl Pinjam</th>
                                    <th class="d-none d-md-table-cell">Batas Kembali</th>
                                    <th class="d-none d-md-table-cell">Status &amp; Denda</th>
                                    <th class="text-end" style="width: 110px;">Aksi</th>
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
                                                        <strong class="text-dark">{{ $det->exemplar->book->title ?? '-' }}</strong>
                                                        @if (!empty($det->exemplar->copy_code))
                                                            <span class="copy-code-pill d-none d-sm-inline-block">{{ $det->exemplar->copy_code }}</span>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>

                                            {{-- Info Batas Kembali & Denda ringkas di HP (< 768px) --}}
                                            <div class="mt-2 d-md-none" style="font-size: 0.75rem;">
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
                                        <td class="small text-muted d-none d-lg-table-cell">
                                            {{ \Carbon\Carbon::parse($trx->tanggal_pinjam)->format('d M Y') }}
                                        </td>
                                        <td class="small fw-semibold {{ $terlambat > 0 ? 'text-danger' : 'text-dark' }} d-none d-md-table-cell">
                                            {{ $jatuhTempo->format('d M Y') }}
                                        </td>
                                        <td class="d-none d-md-table-cell">
                                            @if ($trx->status === 'aktif')
                                                @if ($terlambat > 0)
                                                    <span class="status-pill status-overdue">
                                                        <i class="bi bi-exclamation-triangle-fill"></i> Terlambat {{ $terlambat }} Hari
                                                    </span>
                                                    <div class="small text-danger fw-bold mt-1">
                                                        Denda: Rp {{ number_format($terlambat * 1000, 0, ',', '.') }}
                                                    </div>
                                                @else
                                                    <span class="status-pill status-active">
                                                        <i class="bi bi-hourglass-split"></i> Sedang Dipinjam
                                                    </span>
                                                    <div class="small mt-1 {{ $sisaHari === 0 ? 'text-danger fw-semibold' : 'text-muted' }}">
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
                                                class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1 px-2 px-md-3" title="Lihat Detail Peminjaman">
                                                <i class="bi bi-eye d-md-none"></i>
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
                                            <small class="d-block">Anda belum memiliki riwayat peminjaman buku.</small>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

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
            </div>

            {{-- TAB 3: GANTI PASSWORD --}}
            <div class="tab-pane fade {{ $activeTab === 'password' ? 'show active' : '' }}" id="tab-password"
                role="tabpanel">
                <div class="formal-card">
                    <div class="formal-card-header d-flex align-items-center gap-2">
                        <span class="icon-box bg-warning bg-opacity-10 text-warning">
                            <i class="bi bi-shield-lock-fill"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark">Ganti Password Akun</h6>
                            <small class="text-muted">Perbarui kata sandi secara berkala untuk menjaga keamanan akun Anda</small>
                        </div>
                    </div>
                    <div class="card-body p-3 p-md-4">
                        <form action="{{ route('anggota.password.update') }}" method="POST" style="max-width: 480px;" id="changePasswordForm">
                            @csrf
                            <div class="mb-3">
                                <label for="currentPassword" class="form-label small fw-semibold text-dark">
                                    Password Saat Ini <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" id="currentPassword" name="current_password"
                                        class="form-control @error('current_password') is-invalid @enderror"
                                        placeholder="Masukkan password saat ini" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="currentPassword" title="Tampilkan/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('current_password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-3">
                                <label for="newPassword" class="form-label small fw-semibold text-dark">
                                    Password Baru <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" id="newPassword" name="password"
                                        class="form-control @error('password') is-invalid @enderror" minlength="6"
                                        placeholder="Minimal 6 karakter" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="newPassword" title="Tampilkan/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="mb-4">
                                <label for="confirmNewPassword" class="form-label small fw-semibold text-dark">
                                    Konfirmasi Password Baru <span class="text-danger">*</span>
                                </label>
                                <div class="input-group">
                                    <input type="password" id="confirmNewPassword" name="password_confirmation"
                                        class="form-control" minlength="6"
                                        placeholder="Ketik ulang password baru" required>
                                    <button type="button" class="btn btn-outline-secondary toggle-pwd-btn" data-target="confirmNewPassword" title="Tampilkan/Sembunyikan">
                                        <i class="bi bi-eye"></i>
                                    </button>
                                </div>
                                <div id="pwdMatchIndicator" class="small mt-1 d-none"></div>
                            </div>

                            <button type="submit" class="btn btn-primary btn-smooth px-4 py-2 fw-semibold shadow-sm w-100 w-sm-auto" id="savePwdBtn">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Password Baru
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
        // Toggle Show/Hide Password
        document.querySelectorAll('.toggle-pwd-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(this.getAttribute('data-target'));
                const icon = this.querySelector('i');
                if (!input) return;
                const isPwd = input.type === 'password';
                input.type = isPwd ? 'text' : 'password';
                icon.classList.toggle('bi-eye', !isPwd);
                icon.classList.toggle('bi-eye-slash', isPwd);
            });
        });

        // Indikator Kecocokan Password Baru
        const newPwd = document.getElementById('newPassword');
        const confirmPwd = document.getElementById('confirmNewPassword');
        const indicator = document.getElementById('pwdMatchIndicator');

        function checkMatch() {
            if (!confirmPwd.value) {
                indicator.classList.add('d-none');
                return;
            }
            indicator.classList.remove('d-none');
            if (newPwd.value === confirmPwd.value) {
                indicator.className = 'small mt-1 text-success fw-medium';
                indicator.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Konfirmasi password cocok';
            } else {
                indicator.className = 'small mt-1 text-danger fw-medium';
                indicator.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> Konfirmasi password belum cocok';
            }
        }

        if (newPwd && confirmPwd) {
            newPwd.addEventListener('input', checkMatch);
            confirmPwd.addEventListener('input', checkMatch);
        }

        // Loading state saat simpan password
        const pwdForm = document.getElementById('changePasswordForm');
        const savePwdBtn = document.getElementById('savePwdBtn');
        if (pwdForm && savePwdBtn) {
            pwdForm.addEventListener('submit', function () {
                savePwdBtn.disabled = true;
                savePwdBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
            });
        }
    });
</script>
@endpush