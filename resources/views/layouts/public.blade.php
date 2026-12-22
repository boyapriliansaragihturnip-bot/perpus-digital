<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'E-Perpustakaan Digital')</title>

    {{-- Favicon --}}
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">

    {{-- Google Fonts: Plus Jakarta Sans --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Bootstrap 5 & Bootstrap Icons --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    {{-- SweetAlert2 CSS --}}
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11/dist/sweetalert2.min.css">

    <style>
        :root {
            --color-naval: #0B192C;
            --color-secret-cove: #1E3E62;
            --color-needlepoint: #525CEB;
            --color-needlepoint-hover: #4338CA;
            --color-amber: #F59E0B;
        }

        html {
            scroll-behavior: smooth;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: #1e293b;
            background-color: #ffffff;
            -webkit-font-smoothing: antialiased;
        }

        .public-navbar {
            background: rgba(11, 25, 44, 0.92);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(255, 255, 255, 0.08);
            transition: all 0.3s ease;
        }

        .public-navbar .nav-link {
            color: rgba(255, 255, 255, 0.78);
            font-weight: 500;
            padding: 0.5rem 0.9rem !important;
            border-radius: 0.6rem;
            transition: all 0.22s ease;
        }

        .public-navbar .nav-link:hover,
        .public-navbar .nav-link.active {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.08);
        }

        .btn-public-primary {
            background: linear-gradient(135deg, var(--color-needlepoint) 0%, #3b82f6 100%);
            border: none;
            color: #fff;
            border-radius: 0.65rem;
            font-weight: 600;
            box-shadow: 0 4px 14px rgba(82, 92, 235, 0.32);
            transition: all 0.25s ease;
        }

        .btn-public-primary:hover {
            color: #fff;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(82, 92, 235, 0.4);
        }

        .btn-public-warning {
            background: linear-gradient(135deg, #FBBF24 0%, #F59E0B 100%);
            border: none;
            color: #0B192C;
            border-radius: 0.65rem;
            font-weight: 700;
            box-shadow: 0 4px 14px rgba(245, 158, 11, 0.3);
            transition: all 0.25s ease;
        }

        .btn-public-warning:hover {
            color: #0B192C;
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(245, 158, 11, 0.42);
        }

        .public-footer {
            background: var(--color-naval);
            border-top: 1px solid rgba(255, 255, 255, 0.08);
        }
    </style>

    @stack('styles')
</head>
<body class="d-flex flex-column min-vh-100"
      data-success="{{ session('success') }}"
      data-error="{{ session('error') }}">

    {{-- Navbar Publik --}}
    <nav class="navbar navbar-expand-lg navbar-dark sticky-top public-navbar">
        <div class="container py-1">
            <a class="navbar-brand fw-bold d-flex align-items-center gap-2" href="{{ route('home') }}">
                <div class="d-flex align-items-center justify-content-center rounded-3 bg-white overflow-hidden"
                     style="width: 34px; height: 34px;">
                    <img src="{{ asset('images/logo.png') }}" alt="Logo"
                         style="width: 100%; height: 100%; object-fit: cover;"
                         onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                    <i class="bi bi-book-half text-primary fs-5 d-none"></i>
                </div>
                <span style="letter-spacing: -0.3px;">E-Perpustakaan</span>
            </a>

            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#publicNavbar">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="publicNavbar">
                <ul class="navbar-nav mx-auto mb-2 mb-lg-0 small gap-1 mt-2 mt-lg-0">
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#cara-kerja">Cara Kerja</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('home') }}#membership">Membership</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link {{ request()->routeIs('about.web') ? 'active' : '' }}" href="{{ route('about.web') }}">Tentang Web</a>
                    </li>
                </ul>

                <div class="d-flex flex-wrap align-items-center gap-2 mt-2 mt-lg-0">
                    @guest
                        <a href="{{ route('staff.login') }}" class="btn btn-outline-light btn-sm px-3 rounded-3">
                            Portal Staf
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-warning btn-sm px-3 rounded-3">
                            Daftar
                        </a>
                        <a href="{{ route('login') }}" class="btn btn-public-warning btn-sm px-3">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Anggota
                        </a>
                    @else
                        @php
                            $roleName = strtolower(trim((string) (auth()->user()?->role?->name_role ?? 'anggota')));
                        @endphp
                        @if ($roleName === 'anggota')
                            <a href="{{ route('anggota.katalog') }}" class="btn btn-public-warning btn-sm px-3">
                                <i class="bi bi-grid-fill me-1"></i> Katalog Buku
                            </a>
                        @else
                            <a href="{{ route('dashboard', ['role' => $roleName]) }}" class="btn btn-public-warning btn-sm px-3">
                                <i class="bi bi-speedometer2 me-1"></i> Dashboard Staf
                            </a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-outline-danger btn-sm px-3 rounded-3">
                                <i class="bi bi-box-arrow-right me-1"></i> Logout
                            </button>
                        </form>
                    @endguest
                </div>
            </div>
        </div>
    </nav>

    {{-- Konten Utama --}}
    <main class="flex-grow-1">
        @yield('content')
    </main>

    {{-- Footer --}}
    <footer class="public-footer text-white-50 py-4 mt-auto">
        <div class="container d-flex flex-wrap justify-content-between align-items-center gap-3 small">
            <div>
                &copy; {{ date('Y') }} <strong class="text-white">E-Perpustakaan Digital</strong>. Hak Cipta Dilindungi.
            </div>
            <div class="d-flex align-items-center gap-3">
                <span>
                    <i class="bi bi-whatsapp text-success me-1"></i> Admin:
                    <strong class="text-warning">089516593554</strong>
                </span>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const successMessage = document.body.getAttribute('data-success');
            const errorMessage = document.body.getAttribute('data-error');

            if (successMessage && successMessage.trim() !== '') {
                Swal.fire({
                    icon: 'success',
                    title: 'Berhasil!',
                    text: successMessage,
                    timer: 1800,
                    showConfirmButton: false,
                    timerProgressBar: true,
                    customClass: { popup: 'rounded-4 shadow-lg' }
                });
            }

            if (errorMessage && errorMessage.trim() !== '') {
                Swal.fire({
                    icon: 'error',
                    title: 'Terjadi Kesalahan!',
                    text: errorMessage,
                    confirmButtonColor: '#0B192C',
                    customClass: { popup: 'rounded-4 shadow-lg' }
                });
            }
        });
    </script>

    @stack('scripts')
</body>
</html>