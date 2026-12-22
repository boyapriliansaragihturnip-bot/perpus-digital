<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar Anggota - Sistem Informasi Perpustakaan</title>

    <!-- Favicon / Ikon Tab Browser -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%230B192C'/%3E%3Cstop offset='100%25' stop-color='%232563EB'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Cpath d='M18 19a4 4 0 0 1 4-4h9v34h-9a4 4 0 0 0-4 4V19zm28 0a4 4 0 0 0-4-4h-9v34h9a4 4 0 0 1 4 4V19z' fill='%23ffffff'/%3E%3C/svg%3E">

    <!-- Google Fonts: Plus Jakarta Sans -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <!-- Bootstrap 5 & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <style>
        :root {
            --lib-primary: #1e3a8a;
            --primary-color: #2563eb;
            --primary-hover: #1d4ed8;
            --dark-slate: #0f172a;
            --smooth-transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            min-height: 100vh;
            min-height: 100dvh;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            padding: 2rem 1.25rem;
            color: #1e293b;
            margin: 0;
            position: relative;
            overflow-x: hidden;
            background-color: var(--dark-slate);
        }

        /* Video Background Fullscreen */
        .video-bg-wrapper {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: -2;
            overflow: hidden;
        }

        .video-bg-wrapper video {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }

        /* Lapisan Overlay Gelap + Blur Tipis */
        .video-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.85) 0%, rgba(30, 58, 138, 0.74) 100%);
            backdrop-filter: blur(4px);
            z-index: -1;
        }

        /* Container Utama */
        .auth-wrapper {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(16px);
            border-radius: 1.35rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.45);
            overflow: hidden;
            max-width: 1020px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.25);
            animation: authFadeUp 0.45s cubic-bezier(0.25, 0.8, 0.25, 1) forwards;
        }

        @keyframes authFadeUp {
            from {
                opacity: 0;
                transform: translateY(14px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Bagian Kiri (Visual & Branding Desktop) */
        .auth-banner {
            background: linear-gradient(160deg, rgba(15, 23, 42, 0.92) 0%, rgba(30, 58, 138, 0.88) 100%);
            color: #ffffff;
            padding: 3rem 2.25rem;
            position: relative;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
        }

        .brand-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.6rem;
            background: rgba(255, 255, 255, 0.14);
            backdrop-filter: blur(8px);
            padding: 0.5rem 1rem;
            border-radius: 2rem;
            font-size: 0.85rem;
            font-weight: 600;
            border: 1px solid rgba(255, 255, 255, 0.2);
            width: fit-content;
        }

        .benefit-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0 0;
        }

        .benefit-list li {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            font-size: 0.9rem;
            color: #f1f5f9;
        }

        .benefit-list i {
            color: #38bdf8;
            font-size: 1.1rem;
            margin-top: 0.1rem;
        }

        /* Bagian Kanan (Form Pendaftaran) */
        .auth-form-container {
            padding: 2.5rem 2.5rem;
            background-color: #ffffff;
        }

        .auth-title-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, rgba(30, 58, 138, 0.1) 0%, rgba(37, 99, 235, 0.15) 100%);
            color: var(--primary-color);
            border: 1px solid rgba(37, 99, 235, 0.2);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            font-size: 1.15rem;
            flex-shrink: 0;
        }

        .form-label {
            font-size: 0.9rem;
            color: #334155;
            margin-bottom: 0.45rem;
        }

        .input-group-custom {
            border: 1.5px solid #e2e8f0;
            border-radius: 0.8rem;
            overflow: hidden;
            transition: var(--smooth-transition);
            background-color: #f8fafc;
        }

        .input-group-custom:focus-within {
            background-color: #ffffff;
            border-color: var(--primary-color);
            box-shadow: 0 0 0 3.5px rgba(37, 99, 235, 0.12);
        }

        .input-group-custom.is-invalid-group {
            border-color: #dc3545;
        }

        .input-group-custom .input-group-text {
            background: transparent;
            border: none;
            color: #64748b;
            padding-left: 1rem;
            padding-right: 0.55rem;
            font-size: 1.05rem;
        }

        .input-group-custom .form-control {
            background: transparent;
            border: none;
            padding: 0.82rem 0.85rem 0.82rem 0.25rem;
            font-size: 1rem;
            box-shadow: none !important;
        }

        .input-group-custom textarea.form-control {
            padding-top: 0.82rem;
            resize: none;
        }

        .btn-toggle-pass {
            background: transparent;
            border: none;
            color: #64748b;
            padding: 0 1rem;
            font-size: 1.05rem;
            cursor: pointer;
            transition: color 0.2s ease;
        }

        .btn-toggle-pass:hover {
            color: #1e293b;
        }

        .btn-primary-custom {
            background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
            border: none;
            border-radius: 0.8rem;
            padding: 0.88rem 1.25rem;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--smooth-transition);
        }

        .btn-primary-custom:hover {
            background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -4px rgba(37, 99, 235, 0.35);
        }

        .login-redirect-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.45rem;
            width: 100%;
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            color: #334155;
            padding: 0.78rem 1rem;
            border-radius: 0.8rem;
            font-size: 0.9rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--smooth-transition);
        }

        .login-redirect-btn:hover {
            background-color: #eff6ff;
            border-color: #bfdbfe;
            color: var(--primary-color);
        }

        .back-home-link {
            display: inline-flex;
            align-items: center;
            gap: 0.4rem;
            color: #64748b;
            font-size: 0.88rem;
            font-weight: 600;
            text-decoration: none;
            transition: var(--smooth-transition);
        }

        .back-home-link:hover {
            color: var(--primary-color);
            transform: translateX(-2px);
        }

        /* ==========================================================================
           RESPONSIVE HP (< 768px) — UKURAN NORMAL, LEGA & PROPORSIONAL PENUH LAYAR
           ========================================================================== */
        @media (max-width: 767.98px) {
            body {
                padding: 1rem;
                justify-content: center;
            }

            .auth-wrapper {
                width: 100%;
                max-width: 100%;
                border-radius: 1.25rem;
            }

            .mobile-top-header {
                background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
                color: #ffffff;
                padding: 1.5rem 1.5rem;
                display: flex;
                align-items: center;
                gap: 0.9rem;
            }

            .mobile-logo-icon {
                width: 46px;
                height: 46px;
                border-radius: 0.8rem;
                background: rgba(255, 255, 255, 0.14);
                border: 1px solid rgba(255, 255, 255, 0.22);
                display: flex;
                align-items: center;
                justify-content: center;
                font-size: 1.35rem;
                color: #38bdf8;
                flex-shrink: 0;
            }

            .auth-form-container {
                padding: 1.85rem 1.5rem;
            }
        }
    </style>
</head>

<body>

    <!-- Background Video -->
    <div class="video-bg-wrapper">
        <video id="bgVideo" autoplay muted loop playsinline>
            <source src="{{ asset('video/perpustakaan.mp4') }}" type="video/mp4">
            <source src="https://assets.mixkit.co/videos/preview/mixkit-hands-turning-pages-of-a-book-4821-large.mp4"
                type="video/mp4">
        </video>
    </div>
    <div class="video-overlay"></div>

    <div class="auth-wrapper">
        <div class="row g-0">
            <!-- Panel Kiri: Informasi Keanggotaan (Desktop) -->
            <div class="col-lg-4 col-md-5 auth-banner d-none d-md-flex">
                <div>
                    <div class="brand-badge mb-4">
                        <i class="bi bi-person-plus-fill text-info"></i>
                        <span>Keanggotaan Baru</span>
                    </div>
                    <h4 class="fw-bold lh-base mb-3">Bergabung &amp; Mulai Membaca Hari Ini</h4>
                    <p class="text-white-50 small lh-relaxed">
                        Lengkapi formulir pendaftaran untuk mengaktifkan akun anggota dan mengakses seluruh layanan
                        perpustakaan.
                    </p>

                    <ul class="benefit-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Registrasi cepat dengan kartu anggota digital</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Riwayat peminjaman &amp; status buku real-time</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Akses koleksi buku cetak maupun digital</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-4 border-top border-white border-opacity-10 small text-white-50">
                    &copy; {{ date('Y') }} Sistem Informasi Perpustakaan
                </div>
            </div>

            <!-- Header Branding Khusus HP (< 768px) -->
            <div class="col-12 mobile-top-header d-md-none">
                <div class="mobile-logo-icon">
                    <i class="bi bi-person-plus-fill"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5" style="line-height: 1.25;">E-Perpustakaan Digital</div>
                    <div class="text-white-50 small">Registrasi Anggota Baru</div>
                </div>
            </div>

            <!-- Panel Kanan: Form Pendaftaran -->
            <div class="col-lg-8 col-md-7 auth-form-container">
                <div class="mb-3">
                    <a href="{{ route('home') }}" class="back-home-link">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Halaman Utama</span>
                    </a>
                </div>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="auth-title-icon">
                        <i class="bi bi-person-vcard"></i>
                    </span>
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Formulir Pendaftaran</h4>
                        <p class="text-muted small mb-0">Isi data diri Anda dengan benar untuk pembuatan akun.</p>
                    </div>
                </div>

                <!-- Alert Validasi Error -->
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small rounded-3 border-0 bg-danger bg-opacity-10 text-danger py-2 px-3 mb-3"
                    role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal Mendaftar:</div>
                    <ul class="mb-0 ps-3">
                        @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('register.process') }}" method="POST" id="registerForm" novalidate>
                    @csrf

                    <!-- Nama Lengkap -->
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label fw-semibold">Nama Lengkap <span
                                class="text-danger">*</span></label>
                        <div class="input-group input-group-custom @error('nama_lengkap') is-invalid-group @enderror">
                            <span class="input-group-text"><i class="bi bi-person"></i></span>
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap"
                                value="{{ old('nama_lengkap') }}" placeholder="Masukkan nama lengkap Anda" autofocus>
                        </div>
                    </div>

                    <!-- Email & No. Telepon -->
                    <div class="row g-3 mb-3">
                        <div class="col-sm-6">
                            <label for="email" class="form-label fw-semibold">Alamat Email <span
                                    class="text-danger">*</span></label>
                            <div class="input-group input-group-custom @error('email') is-invalid-group @enderror">
                                <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                                <input type="email" class="form-control" id="email" name="email"
                                    value="{{ old('email') }}" placeholder="nama@email.com">
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="no_telepon" class="form-label fw-semibold">No. Telepon / WA</label>
                            <div class="input-group input-group-custom @error('no_telepon') is-invalid-group @enderror">
                                <span class="input-group-text"><i class="bi bi-telephone"></i></span>
                                <input type="tel" class="form-control" id="no_telepon" name="no_telepon"
                                    value="{{ old('no_telepon') }}" placeholder="0812xxxxxxxx">
                            </div>
                        </div>
                    </div>

                    <!-- Alamat Lengkap -->
                    <div class="mb-3">
                        <label for="alamat" class="form-label fw-semibold">Alamat Lengkap</label>
                        <div class="input-group input-group-custom @error('alamat') is-invalid-group @enderror">
                            <span class="input-group-text align-items-start pt-3"><i class="bi bi-geo-alt"></i></span>
                            <textarea class="form-control" id="alamat" name="alamat" rows="2"
                                placeholder="Alamat tempat tinggal saat ini">{{ old('alamat') }}</textarea>
                        </div>
                    </div>

                    <!-- Password & Konfirmasi Password -->
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <label for="password" class="form-label fw-semibold">Password <span
                                    class="text-danger">*</span></label>
                            <div class="input-group input-group-custom @error('password') is-invalid-group @enderror">
                                <span class="input-group-text"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="password" name="password"
                                    placeholder="Min. 6 karakter">
                                <button type="button" class="btn-toggle-pass toggle-pass-btn" data-target="password"
                                    title="Tampilkan/Sembunyikan Password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <label for="password_confirmation" class="form-label fw-semibold">Ulangi Password <span
                                    class="text-danger">*</span></label>
                            <div class="input-group input-group-custom" id="confirmGroup">
                                <span class="input-group-text"><i class="bi bi-shield-check"></i></span>
                                <input type="password" class="form-control" id="password_confirmation"
                                    name="password_confirmation" placeholder="Ketik ulang password">
                                <button type="button" class="btn-toggle-pass toggle-pass-btn"
                                    data-target="password_confirmation"
                                    title="Tampilkan/Sembunyikan Konfirmasi Password">
                                    <i class="bi bi-eye"></i>
                                </button>
                            </div>
                            <div id="passwordMatchHint" class="small mt-1 d-none"></div>
                        </div>
                    </div>

                    <!-- Tombol Daftar -->
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-primary-custom text-white" id="registerSubmitBtn">
                            <i class="bi bi-check-circle me-1"></i> Daftar Sekarang
                        </button>
                    </div>
                </form>

                <!-- Link Login -->
                <div class="pt-3 border-top">
                    <a href="{{ route('login') }}" class="login-redirect-btn">
                        <span class="text-muted fw-normal">Sudah punya akun?</span>
                        <span class="text-primary">Masuk di sini <i class="bi bi-arrow-right"></i></span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Show/Hide untuk Password & Konfirmasi Password
        document.querySelectorAll('.toggle-pass-btn').forEach(button => {
            button.addEventListener('click', function () {
                const targetId = this.getAttribute('data-target');
                const input = document.getElementById(targetId);
                const icon = this.querySelector('i');
                const isPassword = input.getAttribute('type') === 'password';

                input.setAttribute('type', isPassword ? 'text' : 'password');
                icon.classList.toggle('bi-eye', !isPassword);
                icon.classList.toggle('bi-eye-slash', isPassword);
            });
        });

        // Indikator Kecocokan Password Real-Time
        const passwordInput = document.getElementById('password');
        const confirmInput = document.getElementById('password_confirmation');
        const matchHint = document.getElementById('passwordMatchHint');

        function checkPasswordMatch() {
            if (!confirmInput.value) {
                matchHint.classList.add('d-none');
                return;
            }
            matchHint.classList.remove('d-none');
            if (passwordInput.value === confirmInput.value) {
                matchHint.className = 'small mt-1 text-success fw-medium';
                matchHint.innerHTML = '<i class="bi bi-check-circle-fill me-1"></i> Password cocok';
            } else {
                matchHint.className = 'small mt-1 text-danger fw-medium';
                matchHint.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> Password belum cocok';
            }
        }

        if (passwordInput && confirmInput) {
            passwordInput.addEventListener('input', checkPasswordMatch);
            confirmInput.addEventListener('input', checkPasswordMatch);
        }

        // Loading State saat Form Pendaftaran Disubmit
        const registerForm = document.getElementById('registerForm');
        const registerSubmitBtn = document.getElementById('registerSubmitBtn');
        if (registerForm && registerSubmitBtn) {
            registerForm.addEventListener('submit', function () {
                registerSubmitBtn.disabled = true;
                registerSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Mendaftarkan...';
            });
        }
    </script>
</body>
</html>