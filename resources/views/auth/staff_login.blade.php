<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Portal Staf (Admin &amp; Petugas) - E-Perpustakaan</title>

    <!-- Favicon / Ikon Tab Browser Portal Staf -->
    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 64 64'%3E%3Cdefs%3E%3ClinearGradient id='g' x1='0' y1='0' x2='1' y2='1'%3E%3Cstop offset='0%25' stop-color='%230F172A'/%3E%3Cstop offset='100%25' stop-color='%23B91C1C'/%3E%3C/linearGradient%3E%3C/defs%3E%3Crect width='64' height='64' rx='16' fill='url(%23g)'/%3E%3Cpath d='M32 14l16 7v11c0 10.5-6.8 20.2-16 23-9.2-2.8-16-12.5-16-23V21l16-7z' fill='%23ffffff'/%3E%3C/svg%3E">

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
            --staff-accent: #b91c1c;
            --staff-accent-hover: #991b1b;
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
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.86) 0%, rgba(30, 41, 59, 0.76) 100%);
            backdrop-filter: blur(4px);
            z-index: -1;
        }

        /* Container Utama */
        .auth-wrapper {
            background: rgba(255, 255, 255, 0.98);
            backdrop-filter: blur(16px);
            border-radius: 1.35rem;
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
            overflow: hidden;
            max-width: 940px;
            width: 100%;
            border: 1px solid rgba(255, 255, 255, 0.2);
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

        /* Bagian Kiri (Visual & Branding Staf Desktop) */
        .auth-banner {
            background: linear-gradient(160deg, rgba(15, 23, 42, 0.94) 0%, rgba(127, 29, 29, 0.88) 100%);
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

        .security-list {
            list-style: none;
            padding: 0;
            margin: 2rem 0 0;
        }

        .security-list li {
            display: flex;
            align-items: center;
            gap: 0.75rem;
            margin-bottom: 0.95rem;
            font-size: 0.9rem;
            color: #f1f5f9;
        }

        .security-list i {
            color: #fca5a5;
            font-size: 1.1rem;
        }

        /* Bagian Kanan (Form Login Staf) */
        .auth-form-container {
            padding: 2.75rem 2.5rem;
            background-color: #ffffff;
        }

        .staff-title-icon {
            width: 38px;
            height: 38px;
            border-radius: 0.75rem;
            background: linear-gradient(135deg, rgba(15, 23, 42, 0.08) 0%, rgba(185, 28, 28, 0.14) 100%);
            color: var(--staff-accent);
            border: 1px solid rgba(185, 28, 28, 0.22);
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
            border-color: var(--staff-accent);
            box-shadow: 0 0 0 3.5px rgba(185, 28, 28, 0.12);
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

        .btn-staff-custom {
            background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%);
            border: none;
            border-radius: 0.8rem;
            padding: 0.88rem 1.25rem;
            font-weight: 600;
            font-size: 1rem;
            transition: var(--smooth-transition);
        }

        .btn-staff-custom:hover {
            background: linear-gradient(135deg, #b91c1c 0%, #991b1b 100%);
            transform: translateY(-1px);
            box-shadow: 0 8px 18px -4px rgba(185, 28, 28, 0.35);
        }

        .member-portal-btn {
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

        .member-portal-btn:hover {
            background-color: #fef2f2;
            border-color: #fecaca;
            color: var(--staff-accent);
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
            color: var(--staff-accent);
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
                background: linear-gradient(135deg, #0f172a 0%, #7f1d1d 100%);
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
                color: #fca5a5;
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
            <!-- Panel Kiri: Informasi Keamanan Staf (Desktop) -->
            <div class="col-md-5 auth-banner d-none d-md-flex">
                <div>
                    <div class="brand-badge mb-4">
                        <i class="bi bi-shield-lock-fill text-danger-emphasis bg-white rounded-circle p-1"></i>
                        <span>Akses Pengelola</span>
                    </div>
                    <h3 class="fw-bold lh-base mb-3">Portal Khusus Admin &amp; Petugas Perpustakaan</h3>
                    <p class="text-white-50 small lh-relaxed">
                        Kelola katalog koleksi, sirkulasi peminjaman, keanggotaan, dan laporan perpustakaan secara
                        terpusat.
                    </p>

                    <ul class="security-list">
                        <li>
                            <i class="bi bi-shield-check-fill"></i>
                            <span>Autentikasi khusus staf terdaftar</span>
                        </li>
                        <li>
                            <i class="bi bi-journal-check"></i>
                            <span>Manajemen peminjaman &amp; pengembalian</span>
                        </li>
                        <li>
                            <i class="bi bi-graph-up-arrow"></i>
                            <span>Rekapitulasi data &amp; statistik koleksi</span>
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
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <div>
                    <div class="fw-bold fs-5" style="line-height: 1.25;">Portal Staf Perpustakaan</div>
                    <div class="text-white-50 small">Akses Admin &amp; Petugas</div>
                </div>
            </div>

            <!-- Panel Kanan: Form Login Staf -->
            <div class="col-md-7 auth-form-container">
                <div class="mb-3">
                    <a href="{{ route('home') }}" class="back-home-link">
                        <i class="bi bi-arrow-left"></i>
                        <span>Kembali ke Halaman Utama</span>
                    </a>
                </div>

                <div class="d-flex align-items-center gap-3 mb-4">
                    <span class="staff-title-icon">
                        <i class="bi bi-shield-lock"></i>
                    </span>
                    <div>
                        <h4 class="fw-bold text-dark mb-1">Masuk Dashboard Staf</h4>
                        <p class="text-muted small mb-0">Akses terbatas hanya untuk admin dan petugas terdaftar.</p>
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
                    <i class="bi bi-exclamation-octagon-fill me-1"></i> {{ $errors->first() }}
                    <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif

                <form action="{{ route('staff.login.process') }}" method="POST" id="staffLoginForm" novalidate>
                    @csrf

                    <!-- Email Staf -->
                    <div class="mb-3">
                        <label for="email" class="form-label fw-semibold">Email Admin / Petugas</label>
                        <div class="input-group input-group-custom @error('email') border-danger @enderror">
                            <span class="input-group-text"><i class="bi bi-person-badge"></i></span>
                            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}"
                                placeholder="Masukkan email admin" autofocus>
                        </div>
                    </div>

                    <!-- Password Staf -->
                    <div class="mb-4">
                        <label for="password" class="form-label fw-semibold">Password</label>
                        <div class="input-group input-group-custom @error('password') border-danger @enderror">
                            <span class="input-group-text"><i class="bi bi-key"></i></span>
                            <input type="password" id="password" name="password" class="form-control"
                                placeholder="Masukkan password staf">
                            <button type="button" class="btn-toggle-pass" id="togglePassword"
                                title="Tampilkan/Sembunyikan Password">
                                <i class="bi bi-eye" id="toggleIcon"></i>
                            </button>
                        </div>
                    </div>

                    <!-- Submit Button -->
                    <div class="d-grid mb-3">
                        <button type="submit" class="btn btn-dark btn-staff-custom text-white" id="staffSubmitBtn">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk ke Dashboard Staf
                        </button>
                    </div>
                </form>

                <!-- Kembali ke Login Anggota -->
                <div class="pt-3 border-top">
                    <a href="{{ route('login') }}" class="member-portal-btn">
                        <i class="bi bi-arrow-left text-danger"></i>
                        <span>Kembali ke Portal Login Anggota</span>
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

        // Loading State saat Login Staf Disubmit
        const staffLoginForm = document.getElementById('staffLoginForm');
        const staffSubmitBtn = document.getElementById('staffSubmitBtn');
        if (staffLoginForm && staffSubmitBtn) {
            staffLoginForm.addEventListener('submit', function () {
                staffSubmitBtn.disabled = true;
                staffSubmitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memverifikasi...';
            });
        }
    </script>
</body>

</html>