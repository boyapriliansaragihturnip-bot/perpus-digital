@extends('layouts.app')

@section('title', 'Edit Anggota - ' . ($member->user->nama_lengkap ?? ''))
@section('page-title', 'Edit Data Anggota')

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

    /* Panel Sub-Bagian Form */
    .form-section-box {
        background-color: var(--lib-bg-subtle);
        border: 1px solid var(--lib-border);
        border-radius: 0.85rem;
        padding: 1.25rem 1.35rem;
    }

    .section-subtitle {
        font-size: 0.82rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        color: var(--lib-primary);
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    /* Form Controls */
    .form-control, .form-select {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .card-number-input {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        font-weight: 700;
        color: #1e3a8a;
        letter-spacing: 0.4px;
    }

    .card-code-pill {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.2rem 0.55rem;
        border-radius: 0.4rem;
        font-size: 0.78rem;
        font-weight: 700;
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
</style>
@endpush

@section('content')
{{-- Notifikasi Validasi Error --}}
@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 animate-section">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal Memperbarui Data Anggota:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="formal-card animate-section">
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-warning bg-opacity-15 text-dark">
                <i class="bi bi-person-gear"></i>
            </span>
            <div>
                <div class="d-flex flex-wrap align-items-center gap-2">
                    <h6 class="mb-0 fw-bold text-dark">Edit Data Anggota: {{ $member->user->nama_lengkap ?? '-' }}</h6>
                    <span class="card-code-pill">{{ $member->no_kartu_anggota }}</span>
                </div>
                <small class="text-muted">Perbarui informasi profil keanggotaan, kuota peminjaman, atau status akun</small>
            </div>
        </div>

        <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-3 bg-white">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('members.update', $member->id) }}" method="POST">
            @csrf
            @method('PUT')

            {{-- Bagian 1: Identitas & Profil Anggota --}}
            <div class="form-section-box mb-4">
                <div class="section-subtitle">
                    <i class="bi bi-person-lines-fill"></i> 1. Identitas & Profil Anggota
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="no_kartu_anggota" class="form-label small fw-semibold text-dark">
                            No. Kartu Anggota <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="no_kartu_anggota" name="no_kartu_anggota"
                               class="form-control bg-white card-number-input uppercase-input @error('no_kartu_anggota') is-invalid @enderror"
                               value="{{ old('no_kartu_anggota', $member->no_kartu_anggota) }}" maxlength="30" required>
                        @error('no_kartu_anggota')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-8">
                        <label for="nama_lengkap" class="form-label small fw-semibold text-dark">
                            Nama Lengkap <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="nama_lengkap" name="nama_lengkap"
                               class="form-control bg-white @error('nama_lengkap') is-invalid @enderror"
                               value="{{ old('nama_lengkap', $member->user->nama_lengkap ?? '') }}" maxlength="100" required>
                        @error('nama_lengkap')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="col-md-4">
                        <label for="no_telepon" class="form-label small fw-semibold text-dark">
                            No. Telepon / WhatsApp
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="bi bi-telephone"></i></span>
                            <input type="text" id="no_telepon" name="no_telepon"
                                   class="form-control bg-white @error('no_telepon') is-invalid @enderror"
                                   value="{{ old('no_telepon', $member->no_telepon) }}" placeholder="08xxxxxxxxxx" maxlength="20">
                            @error('no_telepon')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-8">
                        <label for="alamat" class="form-label small fw-semibold text-dark">Alamat Lengkap</label>
                        <textarea id="alamat" name="alamat" rows="2"
                                  class="form-control bg-white @error('alamat') is-invalid @enderror"
                                  placeholder="Alamat domisili atau unit/jurusan anggota...">{{ old('alamat', $member->alamat) }}</textarea>
                        @error('alamat')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Akun Login & Hak Peminjaman --}}
            <div class="form-section-box mb-4">
                <div class="section-subtitle">
                    <i class="bi bi-shield-lock-fill"></i> 2. Akun Login & Hak Peminjaman
                </div>

                <div class="row g-3">
                    <div class="col-md-4">
                        <label for="email" class="form-label small fw-semibold text-dark">
                            Alamat Email (Login) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-white text-muted"><i class="bi bi-envelope"></i></span>
                            <input type="email" id="email" name="email"
                                   class="form-control bg-white @error('email') is-invalid @enderror"
                                   value="{{ old('email', $member->user->email ?? '') }}" maxlength="100" required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="maksimal_peminjaman" class="form-label small fw-semibold text-dark">
                            Maksimal Peminjaman (Buku) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" id="maksimal_peminjaman" name="maksimal_peminjaman"
                                   class="form-control bg-white @error('maksimal_peminjaman') is-invalid @enderror"
                                   value="{{ old('maksimal_peminjaman', $member->maksimal_peminjaman) }}" min="1" max="20" required>
                            <span class="input-group-text bg-white text-muted">Buku</span>
                            @error('maksimal_peminjaman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="col-md-4">
                        <label for="status" class="form-label small fw-semibold text-dark">
                            Status Akun <span class="text-danger">*</span>
                        </label>
                        <select id="status" name="status" class="form-select bg-white @error('status') is-invalid @enderror" required>
                            <option value="active" {{ old('status', $member->user->status ?? '') == 'active' ? 'selected' : '' }}>Active (Aktif)</option>
                            <option value="inactive" {{ old('status', $member->user->status ?? '') == 'inactive' ? 'selected' : '' }}>Inactive (Nonaktif)</option>
                            <option value="suspended" {{ old('status', $member->user->status ?? '') == 'suspended' ? 'selected' : '' }}>Suspended (Ditangguhkan)</option>
                        </select>
                        @error('status')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                <button type="submit" class="btn btn-primary btn-smooth px-4 py-2 fw-semibold shadow-sm">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
                <a href="{{ route('members.index') }}" class="btn btn-outline-secondary btn-smooth px-4 py-2">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Otomatis kapital pada Nomor Kartu Anggota
    document.querySelectorAll('.uppercase-input').forEach(function (el) {
        el.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
        });
    });
</script>
@endpush