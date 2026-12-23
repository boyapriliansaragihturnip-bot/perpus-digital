@extends(auth()->check() ? 'layouts.app' : 'layouts.public')

@section('title', 'Tentang Web')
@section('page-title', 'Tentang Web & Pengembang')
@section('page-icon', 'bi-info-circle-fill')

@push('styles')
<style>
    .about-container {
        max-width: 1120px;
        margin: 0 auto;
    }

    /* Hero Banner Modern */
    .about-hero {
        background: linear-gradient(135deg, #0B192C 0%, #162E4D 52%, #1E3E62 100%);
        border-radius: 1.5rem;
        color: #ffffff;
        position: relative;
        overflow: hidden;
        box-shadow: 0 20px 40px -15px rgba(11, 25, 44, 0.35);
        border: 1px solid rgba(255, 255, 255, 0.08);
    }
    .about-hero::before {
        content: "";
        position: absolute;
        top: -55%;
        right: -8%;
        width: 420px;
        height: 420px;
        background: radial-gradient(circle, rgba(82, 92, 235, 0.42) 0%, transparent 70%);
        pointer-events: none;
    }
    .about-hero::after {
        content: "";
        position: absolute;
        bottom: -60%;
        left: 15%;
        width: 340px;
        height: 340px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.18) 0%, transparent 70%);
        pointer-events: none;
    }

    /* Feature Mini Cards di dalam Hero */
    .hero-feature-pill {
        background: rgba(255, 255, 255, 0.08);
        backdrop-filter: blur(10px);
        -webkit-backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.14);
        border-radius: 1rem;
        padding: 0.9rem 1.1rem;
        transition: all 0.25s ease;
    }
    .hero-feature-pill:hover {
        background: rgba(255, 255, 255, 0.13);
        transform: translateY(-2px);
    }

    /* Kartu Utama */
    .elevated-card {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 1.4rem;
        box-shadow: 0 10px 30px -10px rgba(11, 25, 44, 0.07);
        overflow: hidden;
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    .elevated-card:hover {
        transform: translateY(-3px);
        box-shadow: 0 18px 38px -12px rgba(11, 25, 44, 0.12);
    }

    /* Header Banner Profil Pengembang */
    .creator-cover {
        height: 115px;
        background: linear-gradient(120deg, #0B192C 0%, #1E3E62 55%, #525CEB 100%);
        position: relative;
    }
    .creator-cover::after {
        content: "";
        position: absolute;
        inset: 0;
        background-image: radial-gradient(rgba(255, 255, 255, 0.14) 1px, transparent 1px);
        background-size: 16px 16px;
    }

    /* Bingkai Logo Besar (public/images/logo.png) */
    .creator-logo-showcase {
        width: 124px;
        height: 124px;
        border-radius: 1.5rem;
        background: #ffffff;
        padding: 8px;
        margin-top: -62px;
        position: relative;
        z-index: 3;
        box-shadow: 0 14px 32px -6px rgba(11, 25, 44, 0.25), 0 0 0 4px rgba(255, 255, 255, 0.95);
        transition: transform 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .creator-logo-showcase:hover {
        transform: scale(1.04);
    }
    .creator-logo-showcase img {
        width: 100%;
        height: 100%;
        object-fit: contain;
        border-radius: 1.1rem;
        background-color: #f8fafc;
    }

    /* Badge Tech Stack */
    .tech-badge {
        font-size: 0.75rem;
        font-weight: 600;
        padding: 0.38rem 0.78rem;
        border-radius: 2rem;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #e2e8f0;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Kartu Sosial Media */
    .social-card-btn {
        display: flex;
        align-items: center;
        gap: 0.9rem;
        padding: 0.85rem 1.1rem;
        border-radius: 1rem;
        border: 1.5px solid #e2e8f0;
        background-color: #f8fafc;
        text-decoration: none;
        color: #0f172a;
        transition: all 0.28s cubic-bezier(0.25, 0.8, 0.25, 1);
    }
    .social-card-btn:hover {
        background-color: #ffffff;
        transform: translateX(4px);
        box-shadow: 0 8px 20px -6px rgba(11, 25, 44, 0.12);
    }
    .social-card-btn.wa:hover { border-color: #25D366; }
    .social-card-btn.ig:hover { border-color: #E1306C; }
    .social-card-btn.yt:hover { border-color: #FF0000; }

    .social-icon-box {
        width: 44px;
        height: 44px;
        border-radius: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.3rem;
        flex-shrink: 0;
    }

    /* Map Container */
    .map-wrapper {
        position: relative;
        border-radius: 1.15rem;
        overflow: hidden;
        border: 1.5px solid #e2e8f0;
        box-shadow: inset 0 2px 6px rgba(0, 0, 0, 0.05);
    }
    .map-frame {
        border: 0;
        width: 100%;
        height: 340px;
        display: block;
    }
</style>
@endpush

@section('content')
<div class="about-container {{ auth()->check() ? 'pb-3' : 'container py-4' }}">

    {{-- 1. HERO BANNER TENTANG WEB --}}
    <div class="about-hero p-4 p-md-5 mb-4">
        <div class="row align-items-center g-4 position-relative" style="z-index: 2;">
            <div class="col-lg-8">
                <div class="d-inline-flex align-items-center gap-2 px-3 py-1 rounded-pill mb-3"
                     style="background: rgba(56, 189, 248, 0.16); border: 1px solid rgba(56, 189, 248, 0.35); color: #7dd3fc; font-size: 0.78rem; font-weight: 600;">
                    <i class="bi bi-stars"></i>
                    <span>Tentang Aplikasi &amp; Pengembang</span>
                </div>
                <h2 class="fw-bold mb-3" style="letter-spacing: -0.4px;">
                    Sistem Informasi E-Perpustakaan Digital
                </h2>
                <p class="text-white-50 mb-4 lh-relaxed" style="font-size: 0.96rem; max-width: 650px;">
                    Aplikasi manajemen perpustakaan terpadu yang menghadirkan kemudahan pencarian katalog literasi, peminjaman dan pengembalian buku terotomatisasi, verifikasi keamanan akun berbasis OTP email, serta akses berkas digital kapan saja.
                </p>

                <div class="row g-2 g-md-3">
                    <div class="col-sm-4">
                        <div class="hero-feature-pill">
                            <div class="d-flex align-items-center gap-2 text-info fw-bold small mb-1">
                                <i class="bi bi-lightning-charge-fill"></i>
                                <span>Sirkulasi Cepat</span>
                            </div>
                            <div class="text-white-50" style="font-size: 0.76rem;">Peminjaman &amp; tracking buku real-time</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="hero-feature-pill">
                            <div class="d-flex align-items-center gap-2 text-warning fw-bold small mb-1">
                                <i class="bi bi-shield-check"></i>
                                <span>Keamanan OTP</span>
                            </div>
                            <div class="text-white-50" style="font-size: 0.76rem;">Verifikasi email asli &amp; reset sandi aman</div>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="hero-feature-pill">
                            <div class="d-flex align-items-center gap-2 text-success fw-bold small mb-1">
                                <i class="bi bi-cloud-arrow-down-fill"></i>
                                <span>Koleksi Digital</span>
                            </div>
                            <div class="text-white-50" style="font-size: 0.76rem;">Akses e-book &amp; dokumen 24/7</div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-lg-4 text-lg-end">
                <div class="p-4 rounded-4 text-start text-lg-end"
                     style="background: rgba(255, 255, 255, 0.08); backdrop-filter: blur(12px); border: 1px solid rgba(255, 255, 255, 0.16);">
                    <div class="small text-white-50 text-uppercase fw-semibold" style="letter-spacing: 0.08em;">Rilis Sistem</div>
                    <div class="fs-4 fw-bold text-white my-1">v2.0 Web Edition</div>
                    <div class="small text-white-50 mb-3">Diperbarui Tahun {{ date('Y') }}</div>
                    <span class="badge rounded-pill bg-success px-3 py-2 fw-semibold">
                        <i class="bi bi-check-circle-fill me-1"></i> Sistem Berjalan Optimal
                    </span>
                </div>
            </div>
        </div>
    </div>

    {{-- 2. KONTEN UTAMA: PROFIL PEMBUAT & LOKASI MAPS --}}
    <div class="row g-4">
        {{-- KOLOM KIRI: KARTU PROFIL PENGEMBANG DENGAN LOGO BESAR (public/images/logo.png) --}}
        <div class="col-lg-6">
            <div class="elevated-card h-100 d-flex flex-column">
                {{-- Cover Atas Kartu --}}
                <div class="creator-cover">
                    <span class="badge position-absolute top-0 end-0 m-3 px-3 py-2 rounded-pill fw-semibold"
                          style="z-index: 2; background: rgba(11, 25, 44, 0.65); backdrop-filter: blur(6px); border: 1px solid rgba(255, 255, 255, 0.2); font-size: 0.74rem;">
                        <i class="bi bi-code-slash text-info me-1"></i> Developer Profile
                    </span>
                </div>

                <div class="p-4 pt-0 flex-grow-1 d-flex flex-column justify-content-between">
                    <div>
                        {{-- Logo Besar dari public/images/logo.png --}}
                        <div class="d-flex flex-column flex-sm-row align-items-center align-items-sm-end gap-3 mb-3 text-center text-sm-start">
                            <div class="creator-logo-showcase">
                                <img src="{{ asset('images/logo.png') }}" alt="Logo Pengembang E-Perpustakaan">
                            </div>
                            <div class="pb-1">
                                <div class="d-inline-flex align-items-center gap-1 text-primary fw-bold small mb-1">
                                    <i class="bi bi-patch-check-fill"></i>
                                    <span>Pembuat &amp; Pengembang Web</span>
                                </div>
                                <h4 class="fw-bold text-dark mb-0">Boy Aprilian</h4>
                                <div class="text-muted small">Full-Stack Web Developer &amp; UI/UX Designer</div>
                            </div>
                        </div>

                        <p class="text-secondary small lh-relaxed mb-3">
                            Sistem ini dirancang dan dibangun secara penuh untuk mendukung transformasi digital layanan perpustakaan yang modern, responsif di semua perangkat, dan mudah digunakan oleh anggota maupun staf pengelola.
                        </p>

                        {{-- Teknologi yang Digunakan --}}
                        <div class="d-flex flex-wrap gap-2 mb-4">
                            <span class="tech-badge"><i class="bi bi-filetype-php text-primary"></i> Laravel Framework</span>
                            <span class="tech-badge"><i class="bi bi-bootstrap-fill text-indigo"></i> Bootstrap 5</span>
                            <span class="tech-badge"><i class="bi bi-database-fill text-success"></i> MySQL</span>
                            <span class="tech-badge"><i class="bi bi-envelope-check-fill text-danger"></i> SMTP OTP</span>
                        </div>

                        <hr class="border-secondary-subtle my-3">

                        <div class="small fw-bold text-uppercase text-muted mb-3" style="letter-spacing: 0.06em;">
                            Hubungi &amp; Ikuti Kanal Resmi
                        </div>

                        {{-- Kontak WhatsApp, Instagram & YouTube --}}
                        <div class="d-flex flex-column gap-2">
                            {{-- WhatsApp --}}
                            <a href="https://wa.me/6289516593554?text=Halo%20Boy%20Aprilian,%20saya%20ingin%20bertanya%20mengenai%20Web%20E-Perpustakaan"
                               target="_blank" rel="noopener" class="social-card-btn wa">
                                <span class="social-icon-box bg-success bg-opacity-10 text-success">
                                    <i class="bi bi-whatsapp"></i>
                                </span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold text-dark" style="font-size: 0.92rem;">WhatsApp</div>
                                    <div class="text-muted small text-truncate">+62 895-1659-3554 &bull; Konsultasi &amp; Bantuan</div>
                                </div>
                                <span class="badge rounded-pill bg-success bg-opacity-10 text-success px-2 py-1">Chat</span>
                            </a>

                            {{-- Instagram --}}
                            <a href="https://instagram.com/boyyaprz"
                               target="_blank" rel="noopener" class="social-card-btn ig">
                                <span class="social-icon-box" style="background-color: rgba(225, 48, 108, 0.12); color: #E1306C;">
                                    <i class="bi bi-instagram"></i>
                                </span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold text-dark" style="font-size: 0.92rem;">Instagram</div>
                                    <div class="text-muted small text-truncate">@boyyaprz &bull; Portofolio &amp; Update</div>
                                </div>
                                <span class="badge rounded-pill px-2 py-1" style="background-color: rgba(225, 48, 108, 0.1); color: #E1306C;">Follow</span>
                            </a>

                            {{-- YouTube --}}
                            <a href="https://youtube.com/@boyturnip-yt"
                               target="_blank" rel="noopener" class="social-card-btn yt">
                                <span class="social-icon-box bg-danger bg-opacity-10 text-danger">
                                    <i class="bi bi-youtube"></i>
                                </span>
                                <div class="min-w-0 flex-grow-1">
                                    <div class="fw-bold text-dark" style="font-size: 0.92rem;">YouTube</div>
                                    <div class="text-muted small text-truncate">Channel Resmi &amp; Demo Penggunaan Aplikasi</div>
                                </div>
                                <span class="badge rounded-pill bg-danger bg-opacity-10 text-danger px-2 py-1">Tonton</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- KOLOM KANAN: LOKASI GOOGLE MAPS & INFORMASI OPERASIONAL --}}
        <div class="col-lg-6">
            <div class="elevated-card p-4 h-100 d-flex flex-column justify-content-between">
                <div>
                    <div class="d-flex flex-wrap align-items-center justify-content-between gap-2 mb-3">
                        <div class="d-flex align-items-center gap-2">
                            <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-primary bg-opacity-10 text-primary"
                                  style="width: 38px; height: 38px;">
                                <i class="bi bi-geo-alt-fill fs-5"></i>
                            </span>
                            <div>
                                <h6 class="fw-bold text-dark mb-0">Lokasi &amp; Peta Wilayah</h6>
                                <small class="text-muted">Titik lokasi perpustakaan &amp; pengembang</small>
                            </div>
                        </div>

                        <a href="https://maps.google.com/?q=Metro+Timur,+Kota+Metro,+Lampung"
                           target="_blank" rel="noopener"
                           class="btn btn-outline-primary btn-sm px-3 py-1 fw-semibold">
                            <i class="bi bi-box-arrow-up-right me-1"></i> Buka Google Maps
                        </a>
                    </div>

                    {{-- Peta Interaktif Google Maps --}}
                    <div class="map-wrapper mb-3">
                        <iframe
                            class="map-frame"
                            loading="lazy"
                            allowfullscreen
                            referrerpolicy="no-referrer-when-downgrade"
                            src="https://www.google.com/maps?q=Metro%20Timur,%20Kota%20Metro,%20Lampung&output=embed">
                        </iframe>
                    </div>

                    {{-- Detail Alamat & Jam Layanan --}}
                    <div class="row g-2">
                        <div class="col-12">
                            <div class="p-3 rounded-4 bg-light border d-flex align-items-start gap-3">
                                <span class="d-inline-flex align-items-center justify-content-center rounded-3 bg-danger bg-opacity-10 text-danger flex-shrink-0"
                                      style="width: 38px; height: 38px;">
                                    <i class="bi bi-pin-map-fill"></i>
                                </span>
                                <div>
                                    <div class="fw-bold text-dark small">Alamat Lengkap</div>
                                    <div class="text-muted small">
                                        Kecamatan Metro Timur, Kota Metro, Provinsi Lampung, Indonesia
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 bg-light border h-100">
                                <div class="fw-bold text-dark small mb-1">
                                    <i class="bi bi-globe2 text-primary me-1"></i> Akses Portal Digital
                                </div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    Online 24 Jam (Katalog &amp; E-Book)
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-6">
                            <div class="p-3 rounded-4 bg-light border h-100">
                                <div class="fw-bold text-dark small mb-1">
                                    <i class="bi bi-headset text-success me-1"></i> Dukungan Teknis
                                </div>
                                <div class="text-muted" style="font-size: 0.78rem;">
                                    Senin – Sabtu (08.00 – 16.00 WIB)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Footer Kartu Kanan: Tombol Kembali --}}
                <div class="mt-4 pt-3 border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                    <span class="text-muted small">
                        <i class="bi bi-heart-fill text-danger me-1"></i> Dibuat untuk kemajuan literasi digital
                    </span>
                    <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}"
                       class="btn btn-primary btn-sm px-4 py-2">
                        <i class="bi bi-arrow-left me-1"></i> Kembali ke Halaman Sebelumnya
                    </a>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection