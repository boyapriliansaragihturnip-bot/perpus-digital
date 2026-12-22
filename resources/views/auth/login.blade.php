<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Anggota - E-Perpustakaan</title>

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
            padding: 1.5rem;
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
            max-width: 940px;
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
            padding: 3rem 2.5rem;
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

        .feature-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0 0;
        }

        .feature-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.95rem;
            font-size: 0.9rem;
            color: #f1f5f9;
        }

        .feature-list i {
            color: #38bdf8;
            font-size: 1.1rem;
        }

        /* Bagian Kanan (Form Login) */
        .auth-form-container {
            padding: 2.75rem 2.5rem;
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

        .staff-portal-btn {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.55rem;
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

        .staff-portal-btn:hover {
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
            <!-- Panel Kiri: Informasi & Branding (Desktop) -->
            <div class="col-md-5 auth-banner d-none d-md-flex">
                <div>
                    <div class="brand-badge mb-4">
                        <i class="bi bi-book-half text-info"></i>
                        <span>E-Perpustakaan Digital</span>
                    </div>
                    <h3 class="fw-bold lh-base mb-3">Jelajahi Ribuan Koleksi Literasi dalam Satu Genggaman</h3>
                    <p class="text-white-50 small lh-relaxed">
                        Akses e-book, jurnal akademik, dan reservasi peminjaman buku fisik kapan saja secara cepat dan
                        mudah.
                    </p>

                    <ul class="feature-list">
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Peminjaman &amp; perpanjangan buku online</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Akses bacaan digital 24/7 tanpa batas</span>
                        </li>
                        <li>
                            <i class="bi bi-check-circle-fill"></i>
                            <span>Notifikasi jadwal pengembalian otomatis</span>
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
                    <i class="bi bi-book-half"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5" style="line-height: 1.25;">E-Perpustakaan Digital</div>
                    <div class="text-white-50 small">Portal Layanan Anggota</div>
                </div>
            </div>

            <!-- Panel Kanan: Form Login -->
            <div class="col-md-7 auth-form-container">
                <div class="mb-3">
                    <a href="{{ route('home') }}" class="back-home-link">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Halaman Utama</span>
                    </a>
                </div>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="auth-title-icon">
                        <i class="bi bi-person-badge"></i>
                    </span>
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Selamat Datang Kembali</h4>
                        <p class="text-muted small mb-0">Masuk menggunakan akun anggota perpustakaan Anda.</p>
                    </div>
                </div>

                <!-- Alert Sukses -->
                @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show small rounded-3 border-0 bg-success bg-opacity-10 text-success py-2 px-3 mb-3"
                    role="alert">
                    <i class="bi bi-check-circle-fill me-1"></i> {{ session('success') }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <!-- Alert Error -->
                @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show small rounded-3 border-0 bg-danger bg-opacity-10 text-danger py-2 px-3 mb-3"
                    role="alert">
                    <i class="bi bi-exclamation-circle-fill me-1"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('login.process') }}" method="POST" id="loginForm" novalidate>
                    @csrf
                    <!-- Email Input -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Anggota</label>
                        <div class="input-group input-group-custom @error('email') border-danger @enderror">
                            <span class="input-group-text"><i class="bi bi-envelope"></i></span>
                            <input type="email" class="form-control" id="email" name="email" value="{{ old('email') }}"
                                placeholder="nama@email.com" autofocus>
                        </div>
                    </div>

                    <!-- Password Input -->
                    <div class="mb-3">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group input-group-custom @error('password') border-danger @enderror">
                            <span class="input-group-text"><i class="bi bi-lock"></i></span>
                            <input type="password" class="form-control" id="password" name="password"
                                placeholder="Masukkan password Anda">
                            <button type="button" class="btn-toggle-pass" id="togglePassword"
                                title="Tampilkan/Sembunyikan Password">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Remember Me & Lupa Password -->
                    <div class="d-flex justify-content-between align-items-center mb-4">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" name="remember" id="remember">
                            <label class="form-check-label text-muted small" for="remember">
                                Ingat sesi saya
                            </label>
                        </div>
                        <a href="{{ route('password.request') }}" class="small fw-semibold text-primary text-decoration-none">
                            Lupa Password?
                        </a>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-primary btn-primary-custom text-white" id="loginSubmitBtn">
                            Masuk ke Portal Anggota <i class="bi bi-arrow-right ms-1"></i>
                        </button>
                    </div>
                </form>

                <!-- Link Daftar -->
                <div class="text-center text-muted small mb-3">
                    Belum terdaftar sebagai anggota?
                    <a href="{{ route('register') }}" class="fw-semibold text-primary text-decoration-none">Daftar
                        Sekarang</a>
                </div>

                <!-- Portal Staf -->
                <div class="pt-3 border-top">
                    <a href="{{ route('staff.login') }}" class="staff-portal-btn">
                        <i class="bi bi-shield-lock text-primary"></i>
                        <span>Masuk sebagai Staf / Admin</span>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Toggle Show/Hide Password
        const togglePassword = document.getElementById('togglePassword');
        const passwordInput = document.getElementById('password');
        const toggleIcon = document.getElementById('toggleIcon');

        if (togglePassword && passwordInput && toggleIcon) {
            togglePassword.addEventListener('click', function () {
                const type = passwordInput.getAttribute('type') === 'password' ? 'text' : 'password';
                passwordInput.setAttribute('type', type);
                toggleIcon.classList.toggle('bi-eye');
                toggleIcon.classList.toggle('bi-eye-slash');
            });
        }

        // Loading State saat Login Disubmit
        const loginForm = document.getElementById('loginForm');
        const loginSubmitBtn = document.getElementById('loginSubmitBtn');
        if (loginForm && loginSubmitBtn) {
            loginForm.addEventListener('submit', function () {
                loginSubmitBtn.disabled = true;
                loginSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses...';
            });
        }
    </script>
</body>

</html>