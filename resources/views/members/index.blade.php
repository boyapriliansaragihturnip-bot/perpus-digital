@extends('layouts.app')

@section('title', 'Manajemen Anggota')
@section('page-title', 'Manajemen Data Anggota')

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
        width: 40px;
        height: 40px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Toolbar Kanan Header (Desktop Sejajar 1 Baris, HP Stack Rapi) */
    .header-actions-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .member-search-form {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .member-search-input-group {
        width: 250px;
    }

    .search-group .form-control {
        border-color: #cbd5e1;
        transition: var(--smooth-transition);
    }
    .search-group .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        z-index: 2;
    }

    .header-divider {
        width: 1px;
        height: 24px;
        background-color: #cbd5e1;
        margin: 0 0.15rem;
    }

    .btn-add-member {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .member-search-form {
            flex: 1 1 260px;
        }
        .member-search-input-group {
            width: auto;
            flex: 1;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .member-search-form,
        .btn-add-member {
            width: 100%;
        }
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
        padding: 0.95rem 1.25rem;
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

    /* Badge Nomor Kartu Anggota */
    .card-number-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.3rem 0.65rem;
        border-radius: 0.45rem;
        font-size: 0.8rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-block;
    }

    /* Avatar Inisial Anggota */
    .member-avatar {
        width: 36px;
        height: 36px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a, #3b82f6);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
        box-shadow: 0 2px 6px rgba(30, 58, 138, 0.2);
    }

    /* Badge Kuota Buku */
    .quota-pill {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.28rem 0.65rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Soft Status Pills */
    .status-pill {
        padding: 0.35rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.75rem;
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
        .member-avatar {
            width: 34px;
            height: 34px;
            font-size: 0.78rem;
        }
        .card-number-badge-sm {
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
{{-- Notifikasi Sukses --}}
@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 animate-section">
        <i class="bi bi-check-circle-fill fs-5"></i>
        <div>{{ session('success') }}</div>
    </div>
@endif

<div class="formal-card animate-section">
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-people-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Anggota Perpustakaan</h6>
                <small class="text-muted">Total terdaftar: <strong>{{ $members->total() }}</strong> anggota perpustakaan</small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('members.index') }}" method="GET" class="member-search-form search-group">
                <div class="input-group input-group-sm member-search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari nama, email, no. kartu..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0;">
                </div>

                <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">Cari</button>
                @if ($search)
                    <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Pencarian">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <span class="header-divider"></span>

            <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm btn-smooth btn-add-member fw-semibold shadow-sm text-center">
                <i class="bi bi-person-plus-fill me-1"></i> Tambah Anggota
            </a>
        </div>
    </div>

    {{-- Tabel Data Anggota --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                    <th class="d-none d-md-table-cell" style="width: 165px;">No. Kartu Anggota</th>
                    <th>Nama Lengkap &amp; Email</th>
                    <th class="d-none d-lg-table-cell">No. Telepon</th>
                    <th class="d-none d-xl-table-cell">Maks. Pinjam</th>
                    <th class="d-none d-md-table-cell">Status Akun</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($members as $index => $member)
                    @php
                        $namaLengkap = $member->user->nama_lengkap ?? '-';
                        $st = $member->user->status ?? 'inactive';
                    @endphp
                    <tr>
                        <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $members->firstItem() + $index }}</td>
                        <td class="d-none d-md-table-cell">
                            <span class="card-number-badge">{{ $member->no_kartu_anggota }}</span>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-2 gap-md-3">
                                <span class="member-avatar d-none d-sm-inline-flex">
                                    {{ strtoupper(mb_substr($namaLengkap, 0, 1)) }}
                                </span>
                                <div class="w-100">
                                    <div class="fw-semibold text-dark">{{ $namaLengkap }}</div>
                                    <div class="small text-muted text-break">
                                        <i class="bi bi-envelope me-1"></i>{{ $member->user->email ?? '-' }}
                                    </div>

                                    {{-- Ringkasan No. Kartu & Status khusus tampilan HP (< 768px) --}}
                                    <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                        <span class="card-number-badge card-number-badge-sm">{{ $member->no_kartu_anggota }}</span>
                                        @if ($st === 'active')
                                            <span class="status-pill status-pill-sm status-active">
                                                <i class="bi bi-check-circle-fill"></i> Active
                                            </span>
                                        @elseif ($st === 'suspended')
                                            <span class="status-pill status-pill-sm status-suspended">
                                                <i class="bi bi-slash-circle-fill"></i> Suspended
                                            </span>
                                        @else
                                            <span class="status-pill status-pill-sm status-inactive">
                                                <i class="bi bi-dash-circle-fill"></i> Inactive
                                            </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary small d-none d-lg-table-cell">
                            @if ($member->no_telepon)
                                <i class="bi bi-telephone me-1 text-primary"></i>{{ $member->no_telepon }}
                            @else
                                <span class="text-muted fst-italic">-</span>
                            @endif
                        </td>
                        <td class="d-none d-xl-table-cell">
                            <span class="quota-pill">
                                <i class="bi bi-book"></i> {{ $member->maksimal_peminjaman }} Buku
                            </span>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if ($st === 'active')
                                <span class="status-pill status-active">
                                    <i class="bi bi-check-circle-fill"></i> Active
                                </span>
                            @elseif ($st === 'suspended')
                                <span class="status-pill status-suspended">
                                    <i class="bi bi-slash-circle-fill"></i> Suspended
                                </span>
                            @else
                                <span class="status-pill status-inactive">
                                    <i class="bi bi-dash-circle-fill"></i> Inactive
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-column flex-md-row gap-1">
                                <a href="{{ route('members.show', $member->id) }}" class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1" title="Detail Anggota">
                                    <i class="bi bi-eye"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Detail</span>
                                </a>
                                <a href="{{ route('members.edit', $member->id) }}" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1" title="Edit Anggota">
                                    <i class="bi bi-pencil-square"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                </a>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1" title="Hapus Anggota"
                                        data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                        data-action="{{ route('members.destroy', $member->id) }}"
                                        data-message="Hapus anggota '{{ $member->user->nama_lengkap ?? $member->no_kartu_anggota }}'?">
                                    <i class="bi bi-trash"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-person-x text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Data Anggota</div>
                            <small class="d-block mb-3">
                                {{ $search ? 'Tidak ditemukan anggota dengan kata kunci "' . $search . '".' : 'Belum ada anggota perpustakaan yang terdaftar.' }}
                            </small>
                            @if ($search)
                                <a href="{{ route('members.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
                            @else
                                <a href="{{ route('members.create') }}" class="btn btn-primary btn-sm btn-smooth px-3">
                                    <i class="bi bi-person-plus-fill me-1"></i> Daftarkan Anggota Baru
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($members->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $members->firstItem() }} - {{ $members->lastItem() }} dari {{ $members->total() }} anggota
            </small>
            <div>
                {{ $members->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>
@endsection