@extends('layouts.public')

@section('title', 'Beranda — E-Perpustakaan Digital')

@push('styles')
<style>
    .hero-section {
        background: linear-gradient(125deg, #090d16 0%, #0B192C 45%, #1E3E62 100%);
        position: relative;
        overflow: hidden;
    }

    .hero-section::before,
    .hero-section::after {
        content: '';
        position: absolute;
        border-radius: 50%;
        pointer-events: none;
        filter: blur(8px);
    }

    .hero-section::before {
        top: -25%;
        right: -5%;
        width: 460px;
        height: 460px;
        background: radial-gradient(circle, rgba(82, 92, 235, 0.28) 0%, transparent 70%);
    }

    .hero-section::after {
        bottom: -35%;
        left: -5%;
        width: 380px;
        height: 380px;
        background: radial-gradient(circle, rgba(56, 189, 248, 0.18) 0%, transparent 70%);
    }

    .hero-badge {
        background: rgba(255, 255, 255, 0.1);
        border: 1px solid rgba(255, 255, 255, 0.18);
        backdrop-filter: blur(8px);
        color: #fbbf24;
    }

    .status-card {
        background: rgba(255, 255, 255, 0.98);
        border-radius: 1.25rem;
        box-shadow: 0 24px 48px -12px rgba(0, 0, 0, 0.35);
    }

    .feature-card {
        border: 1px solid #e2e8f0;
        border-radius: 1.15rem;
        background: #ffffff;
        transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .feature-card:hover {
        transform: translateY(-6px);
        border-color: #cbd5e1;
        box-shadow: 0 18px 34px -12px rgba(15, 23, 42, 0.12) !important;
    }

    .feature-icon {
        width: 52px;
        height: 52px;
        border-radius: 0.9rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.45rem;
    }

    .pricing-card {
        border-radius: 1.25rem;
        transition: all 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }

    .pricing-card:hover {
        transform: translateY(-5px);
    }

    .pricing-card-featured {
        border: 2px solid #525CEB !important;
        box-shadow: 0 20px 40px -12px rgba(82, 92, 235, 0.22);
    }

    .check-list li {
        display: flex;
        align-items: flex-start;
        gap: 0.55rem;
        margin-bottom: 0.65rem;
    }
</style>
@endpush

@section('content')
{{-- HERO SECTION --}}
<section class="py-5 hero-section text-white">
    <div class="container py-4 py-lg-5 position-relative z-1">
        <div class="row align-items-center g-5">
            <div class="col-lg-7">
                <span class="badge hero-badge fw-semibold px-3 py-2 rounded-pill mb-3">
                    <i class="bi bi-stars me-1"></i> E-Perpustakaan Modern • Pinjam &amp; Toko Buku Resmi
                </span>
                <h1 class="display-5 fw-bold mb-3 lh-sm" style="letter-spacing: -0.6px;">
                    Akses Ribuan Buku Digital, Pinjam Legal, &amp; Koleksi Edisi Cetak
                </h1>
                <p class="lead text-white text-opacity-75 mb-4" style="font-size: 1.08rem;">
                    Satu platform perpustakaan digital dengan lisensi transparan: pinjam koleksi terbuka/berizin, baca cuplikan, beli e-book, atau miliki versi cetak fisik langsung ke rumah Anda.
                </p>
                <div class="d-flex flex-wrap gap-2">
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-public-warning btn-lg px-4">
                            <i class="bi bi-box-arrow-in-right me-1"></i> Masuk Anggota
                        </a>
                        <a href="#cara-kerja" class="btn btn-outline-light btn-lg px-4 rounded-3">
                            Pelajari Cara Kerja
                        </a>
                    @else
                        <a href="{{ route('anggota.katalog') }}" class="btn btn-public-warning btn-lg px-4">
                            <i class="bi bi-book-half me-1"></i> Buka Katalog Buku
                        </a>
                        {{-- PERBAIKAN: diarahkan ke anggota.dashboard (bukan anggota.pinjaman) --}}
                        <a href="{{ route('anggota.dashboard') }}" class="btn btn-outline-light btn-lg px-4 rounded-3">
                            <i class="bi bi-journal-bookmark me-1"></i> Pinjaman Saya
                        </a>
                    @endguest
                </div>
            </div>

            <div class="col-lg-5">
                <div class="card border-0 status-card text-dark p-4 p-md-4">
                    <div class="d-flex align-items-center gap-2 mb-3">
                        <span class="badge bg-primary bg-opacity-10 text-primary p-2 rounded-3">
                            <i class="bi bi-shield-check fs-5"></i>
                        </span>
                        <div>
                            <h6 class="fw-bold mb-0 text-dark">Status Akses Anda Saat Ini</h6>
                            <small class="text-muted">Keamanan hak cipta &amp; transaksi terproteksi</small>
                        </div>
                    </div>

                    @guest
                        <p class="small text-muted mb-3">
                            Anda berada di <strong>Halaman Publik (Guest)</strong>. Menu berikut terbuka penuh setelah Anda login sebagai anggota:
                        </p>
                        <ul class="list-group list-group-flush small mb-3">
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-lock-fill text-danger me-2"></i>Katalog Buku (Pinjam &amp; Beli)</span>
                                <span class="badge bg-danger-subtle text-danger rounded-pill">Terkunci</span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-lock-fill text-danger me-2"></i>Pinjaman Saya &amp; Jatuh Tempo</span>
                                <span class="badge bg-danger-subtle text-danger rounded-pill">Terkunci</span>
                            </li>
                            <li class="list-group-item px-0 d-flex justify-content-between align-items-center">
                                <span><i class="bi bi-lock-fill text-danger me-2"></i>Profil &amp; Membership</span>
                                <span class="badge bg-danger-subtle text-danger rounded-pill">Terkunci</span>
                            </li>
                        </ul>
                        <a href="{{ route('login') }}" class="btn btn-public-primary w-100 py-2">
                            Login untuk Membuka Akses
                        </a>
                    @else
                        <div class="p-3 bg-success bg-opacity-10 border border-success-subtle rounded-3 small mb-3">
                            <i class="bi bi-check-circle-fill text-success me-1"></i>
                            Login sebagai <strong>{{ auth()->user()->nama_lengkap ?? auth()->user()->name }}</strong>. Seluruh fitur katalog, pinjaman, dan profil Anda sudah aktif.
                        </div>
                        <a href="{{ route('anggota.katalog') }}" class="btn btn-public-primary w-100 py-2">
                            <i class="bi bi-shop me-1"></i> Jelajahi Katalog Sekarang
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>

{{-- CARA KERJA REALISTIS --}}
<section id="cara-kerja" class="py-5 bg-light">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill px-3 py-1 fw-semibold mb-2">
                Alur Layanan
            </span>
            <h2 class="fw-bold text-dark">Cara Kerja &amp; Model Lisensi Realistis</h2>
            <p class="text-muted mx-auto" style="max-width: 680px;">
                Dirancang mengikuti praktik industri perpustakaan digital dan penerbitan modern agar legal, berkelanjutan, dan menguntungkan pembaca maupun penerbit.
            </p>
        </div>

        <div class="row g-4">
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm feature-card p-4">
                    <div class="feature-icon bg-primary bg-opacity-10 text-primary mb-3">
                        <i class="bi bi-layout-split"></i>
                    </div>
                    <h6 class="fw-bold text-dark">1. Katalog Pinjam &amp; Jual Terpisah</h6>
                    <p class="small text-muted mb-0">
                        Judul berizin pinjam menampilkan tombol <strong>Pinjam / Cuplikan</strong>. Judul komersial menampilkan tombol <strong>Beli E-book / Cetak</strong> untuk konversi penjualan langsung.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm feature-card p-4">
                    <div class="feature-icon bg-success bg-opacity-10 text-success mb-3">
                        <i class="bi bi-printer"></i>
                    </div>
                    <h6 class="fw-bold text-dark">2. Buku Cetak sebagai Upsell</h6>
                    <p class="small text-muted mb-0">
                        Banyak pembaca tetap gemar mengoleksi buku fisik setelah membaca cuplikan digital. Integrasi edisi cetak menjadi nilai tambah sekaligus sumber margin utama.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm feature-card p-4">
                    <div class="feature-icon bg-warning bg-opacity-10 text-warning mb-3">
                        <i class="bi bi-file-earmark-lock2"></i>
                    </div>
                    <h6 class="fw-bold text-dark">3. Lisensi &amp; Hak Cipta Jelas</h6>
                    <p class="small text-muted mb-0">
                        Buku komersial modern memisahkan perjanjian pinjam &amp; jual dengan penerbit. Koleksi gratis dipastikan berstatus <strong>domain publik</strong> atau <strong>izin resmi</strong>.
                    </p>
                </div>
            </div>
            <div class="col-md-6 col-lg-3">
                <div class="card h-100 shadow-sm feature-card p-4">
                    <div class="feature-icon bg-info bg-opacity-10 text-info mb-3">
                        <i class="bi bi-whatsapp"></i>
                    </div>
                    <h6 class="fw-bold text-dark">4. Bayar Midtrans &amp; Auto-WA</h6>
                    <p class="small text-muted mb-0">
                        Pembayaran instan via <strong>Midtrans Sandbox</strong>. Begitu lunas, bukti pembelian otomatis masuk ke WhatsApp anggota dari nomor admin tanpa menunggu klik manual.
                    </p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- BUNDLE & MEMBERSHIP --}}
<section id="membership" class="py-5">
    <div class="container py-3">
        <div class="text-center mb-5">
            <span class="badge bg-warning bg-opacity-15 text-dark rounded-pill px-3 py-1 fw-semibold mb-2">
                Pilihan Paket
            </span>
            <h2 class="fw-bold text-dark">Paket Bundle &amp; Membership</h2>
            <p class="text-muted">Solusi hemat untuk pembaca aktif dan kolektor buku</p>
        </div>

        <div class="row justify-content-center g-4">
            <div class="col-md-5">
                <div class="card h-100 border pricing-card shadow-sm p-4 p-lg-5">
                    <h5 class="fw-bold text-dark">Anggota Reguler</h5>
                    <h2 class="fw-bold text-dark my-2">Gratis</h2>
                    <p class="small text-muted mb-4">Cocok untuk pembaca harian &amp; peminjam koleksi umum.</p>
                    <ul class="list-unstyled small text-muted check-list mb-4">
                        <li><i class="bi bi-check-circle-fill text-success mt-1"></i> <span>Pinjam koleksi domain publik &amp; berizin pinjam</span></li>
                        <li><i class="bi bi-check-circle-fill text-success mt-1"></i> <span>Akses cuplikan buku digital</span></li>
                        <li><i class="bi bi-check-circle-fill text-success mt-1"></i> <span>Beli e-book &amp; buku cetak satuan via Midtrans</span></li>
                        <li><i class="bi bi-check-circle-fill text-success mt-1"></i> <span>Notifikasi WhatsApp otomatis saat pembelian berhasil</span></li>
                    </ul>
                    <a href="{{ route('login') }}" class="btn btn-outline-primary rounded-3 py-2 fw-semibold mt-auto">
                        Mulai Sekarang
                    </a>
                </div>
            </div>

            <div class="col-md-5">
                <div class="card h-100 pricing-card pricing-card-featured p-4 p-lg-5 position-relative bg-white">
                    <span class="badge bg-primary position-absolute top-0 end-0 m-3 rounded-pill px-3 py-2">
                        Paling Diminati
                    </span>
                    <h5 class="fw-bold text-primary">Bundle Plus Membership</h5>
                    <h2 class="fw-bold text-dark my-2">
                        Rp 49.000 <small class="fs-6 text-muted fw-normal">/ bulan</small>
                    </h2>
                    <p class="small text-muted mb-4">Keuntungan maksimal bagi kolektor &amp; pembaca aktif.</p>
                    <ul class="list-unstyled small text-muted check-list mb-4">
                        <li><i class="bi bi-check-circle-fill text-primary mt-1"></i> <span>Semua fitur Anggota Reguler</span></li>
                        <li><i class="bi bi-check-circle-fill text-primary mt-1"></i> <span>Langganan baca koleksi premium pilihan</span></li>
                        <li><i class="bi bi-check-circle-fill text-primary mt-1"></i> <span><strong>Voucher diskon 15%</strong> untuk beli buku cetak/e-book</span></li>
                        <li><i class="bi bi-check-circle-fill text-primary mt-1"></i> <span>Akses grup komunitas &amp; diskusi buku bulanan</span></li>
                    </ul>
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-public-primary py-2 mt-auto">
                            Login untuk Berlangganan
                        </a>
                    @else
                        <a href="{{ route('anggota.katalog') }}#bundle" class="btn btn-public-primary py-2 mt-auto">
                            Pilih Paket Bundle
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </div>
</section>
@endsection