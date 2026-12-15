@extends('layouts.app')

@section('title', 'Profil Saya')
@section('page-title', 'Pengaturan Profil Akun')
@section('page-icon', 'bi-person-gear')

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
        padding: 1.15rem 1.4rem;
    }

    .icon-box {
        width: 40px;
        height: 40px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    /* Kartu Identitas Ringkas Kiri */
    .profile-avatar-circle {
        width: 72px;
        height: 72px;
        border-radius: 50%;
        background: linear-gradient(135deg, #1e3a8a 0%, #2563eb 100%);
        color: #ffffff;
        font-size: 1.75rem;
        font-weight: 700;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 6px 16px rgba(37, 99, 235, 0.22);
    }

    .role-badge {
        font-size: 0.72rem;
        font-weight: 700;
        letter-spacing: 0.5px;
        padding: 0.3rem 0.75rem;
        border-radius: 2rem;
        text-transform: uppercase;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .role-admin {
        background-color: #dbeafe;
        color: #1d4ed8;
        border: 1px solid #bfdbfe;
    }
    .role-petugas {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .role-anggota {
        background-color: rgba(82, 92, 235, 0.12);
        color: #525CEB;
        border: 1px solid rgba(82, 92, 235, 0.28);
    }

    .member-card-chip {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 700;
        background-color: #f1f5f9;
        color: #0B192C;
        border: 1px solid #cbd5e1;
        padding: 0.3rem 0.8rem;
        border-radius: 2rem;
        display: inline-flex;
        align-items: center;
        gap: 0.4rem;
    }

    /* Form Controls */
    .form-label {
        font-size: 0.86rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }
    .form-control {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        padding: 0.55rem 0.85rem;
        font-size: 0.92rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .input-group-text {
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #64748b;
        border-radius: 0.6rem 0 0 0.6rem;
    }
    .input-group .form-control {
        border-radius: 0 0.6rem 0.6rem 0;
    }
    .input-group.has-toggle .form-control {
        border-radius: 0;
    }
    .btn-toggle-pass {
        border-color: #cbd5e1;
        background-color: #f8fafc;
        color: #64748b;
        border-radius: 0 0.6rem 0.6rem 0;
    }
    .btn-toggle-pass:hover {
        background-color: #f1f5f9;
        color: #1e293b;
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
@php
    $currentUser = $user ?? Auth::user();
    $roleRaw = strtolower(trim((string) ($currentUser->role->name_role ?? 'PETUGAS')));
    $roleName = strtoupper($roleRaw);
    $isAnggota = $roleRaw === 'anggota';
    $memberData = $member ?? ($isAnggota ? \App\Models\Member::where('user_id', $currentUser->id)->first() : null);

    $displayName = $currentUser->nama_lengkap ?? $currentUser->name ?? 'Pengguna';
    $initials = collect(explode(' ', trim($displayName)))
        ->filter()
        ->take(2)
        ->map(fn($w) => strtoupper(mb_substr($w, 0, 1)))
        ->implode('');

    $badgeClass = match ($roleName) {
        'ADMIN'   => 'role-admin',
        'ANGGOTA' => 'role-anggota',
        default   => 'role-petugas',
    };
    $badgeIcon = match ($roleName) {
        'ADMIN'   => 'bi-shield-lock-fill',
        'ANGGOTA' => 'bi-person-vcard-fill',
        default   => 'bi-person-badge-fill',
    };
@endphp

<div class="row g-4">
    {{-- Kolom Kiri: Ringkasan Identitas Akun --}}
    <div class="col-lg-4 animate-section">
        <div class="formal-card">
            <div class="card-body p-4 text-center">
                <div class="profile-avatar-circle mb-3">
                    {{ $initials ?: 'U' }}
                </div>

                <h5 class="fw-bold text-dark mb-1">{{ $displayName }}</h5>
                <p class="text-muted small mb-3">{{ $currentUser->email }}</p>

                <div class="d-flex flex-column align-items-center gap-2">
                    <span class="role-badge {{ $badgeClass }}">
                        <i class="bi {{ $badgeIcon }}"></i>
                        {{ $roleName }}
                    </span>

                    @if ($isAnggota && $memberData)
                        <span class="member-card-chip">
                            <i class="bi bi-credit-card-2-front text-primary"></i>
                            {{ $memberData->no_kartu_anggota }}
                        </span>
                    @endif
                </div>

                <hr class="my-4 text-muted opacity-25">

                <div class="text-start small">
                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Status Akun</span>
                        <span class="fw-semibold text-success">
                            <i class="bi bi-check-circle-fill me-1"></i> Aktif
                        </span>
                    </div>

                    @if ($isAnggota && $memberData)
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">Kuota Peminjaman</span>
                            <span class="fw-semibold text-dark">
                                Maks. {{ $memberData->maksimal_peminjaman ?? 3 }} Buku
                            </span>
                        </div>
                        <div class="d-flex justify-content-between py-2 border-bottom">
                            <span class="text-muted">No. Telepon</span>
                            <span class="fw-semibold text-dark">
                                {{ $memberData->no_telepon ?: '-' }}
                            </span>
                        </div>
                    @endif

                    <div class="d-flex justify-content-between py-2 border-bottom">
                        <span class="text-muted">Bergabung Sejak</span>
                        <span class="fw-semibold text-dark">
                            {{ $currentUser->created_at ? $currentUser->created_at->translatedFormat('d M Y') : '-' }}
                        </span>
                    </div>
                    <div class="d-flex justify-content-between pt-2">
                        <span class="text-muted">Terakhir Diperbarui</span>
                        <span class="fw-semibold text-dark">
                            {{ $currentUser->updated_at ? $currentUser->updated_at->diffForHumans() : '-' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Kolom Kanan: Form Update Informasi Profil & Form Ganti Password --}}
    <div class="col-lg-8">
        {{-- Bagian 1: Informasi Profil --}}
        <div class="formal-card mb-4 animate-section" style="animation-delay: 0.05s;">
            <div class="formal-card-header d-flex align-items-center gap-3">
                <span class="icon-box bg-primary bg-opacity-10 text-primary">
                    <i class="bi bi-person-vcard"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Informasi Profil</h6>
                    <small class="text-muted">
                        {{ $isAnggota ? 'Perbarui nama lengkap, kontak, dan alamat keanggotaan Anda' : 'Perbarui nama lengkap dan alamat email akun Anda' }}
                    </small>
                </div>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('profile.update') }}" method="POST">
                    @csrf
                    @method('PATCH')

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="nama_lengkap" class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-person"></i></span>
                                <input type="text" id="nama_lengkap" name="nama_lengkap"
                                       class="form-control @error('nama_lengkap') is-invalid @enderror"
                                       value="{{ old('nama_lengkap', $displayName) }}" required autocomplete="name">
                            </div>
                            @error('nama_lengkap')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="email" class="form-label">Alamat Email <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" id="email" name="email"
                                       class="form-control @error('email') is-invalid @enderror"
                                       value="{{ old('email', $currentUser->email) }}" required autocomplete="username">
                            </div>
                            @error('email')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        @if ($isAnggota && $memberData)
                            <div class="col-md-6">
                                <label for="no_telepon" class="form-label">Nomor Telepon / WhatsApp</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                    <input type="text" id="no_telepon" name="no_telepon"
                                           class="form-control @error('no_telepon') is-invalid @enderror"
                                           value="{{ old('no_telepon', $memberData->no_telepon) }}"
                                           placeholder="Contoh: 081234567890">
                                </div>
                                @error('no_telepon')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="col-md-6">
                                <label class="form-label">Nomor Kartu Anggota</label>
                                <div class="input-group">
                                    <span class="input-group-text"><i class="bi bi-credit-card-2-front"></i></span>
                                    <input type="text" class="form-control bg-light font-monospace fw-bold"
                                           value="{{ $memberData->no_kartu_anggota }}" disabled>
                                </div>
                            </div>

                            <div class="col-12">
                                <label for="alamat" class="form-label">Alamat Lengkap</label>
                                <textarea id="alamat" name="alamat" rows="2"
                                          class="form-control @error('alamat') is-invalid @enderror"
                                          placeholder="Masukkan alamat tempat tinggal Anda...">{{ old('alamat', $memberData->alamat) }}</textarea>
                                @error('alamat')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                        @endif
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Profil
                        </button>
                    </div>
                </form>
            </div>
        </div>

        {{-- Bagian 2: Perbarui Kata Sandi --}}
        <div class="formal-card animate-section" style="animation-delay: 0.1s;">
            <div class="formal-card-header d-flex align-items-center gap-3">
                <span class="icon-box bg-warning bg-opacity-15 text-dark">
                    <i class="bi bi-key-fill"></i>
                </span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Perbarui Kata Sandi</h6>
                    <small class="text-muted">Pastikan akun Anda menggunakan kata sandi yang panjang dan aman</small>
                </div>
            </div>

            <div class="card-body p-4">
                <form action="{{ route('profile.password') }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="row g-3">
                        <div class="col-12">
                            <label for="current_password" class="form-label">Kata Sandi Saat Ini <span class="text-danger">*</span></label>
                            <div class="input-group has-toggle">
                                <span class="input-group-text"><i class="bi bi-shield-lock"></i></span>
                                <input type="password" id="current_password" name="current_password"
                                       class="form-control @if($errors->updatePassword->has('current_password')) is-invalid @endif"
                                       autocomplete="current-password" required placeholder="Masukkan kata sandi saat ini">
                                <button type="button" class="btn btn-toggle-pass toggle-password-btn" data-target="current_password" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if ($errors->updatePassword->has('current_password'))
                                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('current_password') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="password" class="form-label">Kata Sandi Baru <span class="text-danger">*</span></label>
                            <div class="input-group has-toggle">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" id="password" name="password"
                                       class="form-control @if($errors->updatePassword->has('password')) is-invalid @endif"
                                       autocomplete="new-password" required placeholder="Minimal 8 karakter">
                                <button type="button" class="btn btn-toggle-pass toggle-password-btn" data-target="password" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if ($errors->updatePassword->has('password'))
                                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password') }}</div>
                            @endif
                        </div>

                        <div class="col-md-6">
                            <label for="password_confirmation" class="form-label">Konfirmasi Kata Sandi Baru <span class="text-danger">*</span></label>
                            <div class="input-group has-toggle">
                                <span class="input-group-text"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" id="password_confirmation" name="password_confirmation"
                                       class="form-control @if($errors->updatePassword->has('password_confirmation')) is-invalid @endif"
                                       autocomplete="new-password" required placeholder="Ulangi kata sandi baru">
                                <button type="button" class="btn btn-toggle-pass toggle-password-btn" data-target="password_confirmation" tabindex="-1">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            @if ($errors->updatePassword->has('password_confirmation'))
                                <div class="text-danger small mt-1">{{ $errors->updatePassword->first('password_confirmation') }}</div>
                            @endif
                        </div>
                    </div>

                    <div class="mt-4 pt-3 border-top d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold shadow-sm">
                            <i class="bi bi-shield-check me-1"></i> Ganti Kata Sandi
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.toggle-password-btn').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');

                if (input) {
                    if (input.type === 'password') {
                        input.type = 'text';
                        icon.classList.remove('bi-eye');
                        icon.classList.add('bi-eye-slash');
                    } else {
                        input.type = 'password';
                        icon.classList.remove('bi-eye-slash');
                        icon.classList.add('bi-eye');
                    }
                }
            });
        });
    });
</script>
@endpush