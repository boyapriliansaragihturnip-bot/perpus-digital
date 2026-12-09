@extends('layouts.app')

@section('title', 'Detail Buku - ' . $book->title)
@section('page-title', 'Detail Informasi Buku')
@section('page-icon', 'bi-book-half')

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

    .detail-card {
        border: 1px solid rgba(226, 232, 240, 0.9);
        border-radius: 1.15rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .section-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.05rem 1.35rem;
    }

    .icon-box {
        width: 38px;
        height: 38px;
        border-radius: 0.7rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    .cover-showcase {
        background: linear-gradient(145deg, #f8fafc 0%, #eff6ff 100%);
        border-radius: 0.95rem;
        padding: 1.25rem;
        border: 1px solid #e2e8f0;
        display: flex;
        align-items: center;
        justify-content: center;
    }

    .cover-showcase img {
        max-height: 310px;
        width: auto;
        max-width: 100%;
        object-fit: cover;
        border-radius: 0.65rem;
        box-shadow: 0 10px 25px -5px rgba(15, 23, 42, 0.16);
    }

    .cover-placeholder-lg {
        width: 190px;
        height: 270px;
        border-radius: 0.65rem;
        background-color: #ffffff;
        border: 1.5px dashed #cbd5e1;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        color: #64748b;
    }

    .category-pill {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.28rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.76rem;
        font-weight: 600;
        display: inline-block;
    }

    .meta-box {
        background-color: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.85rem;
        padding: 0.8rem 1rem;
        height: 100%;
    }

    .meta-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.2rem;
    }

    .meta-value {
        font-size: 0.92rem;
        font-weight: 600;
        color: #0f172a;
    }

    .isbn-mono {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        color: #1e3a8a;
        font-weight: 700;
    }

    .copy-code-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.28rem 0.65rem;
        border-radius: 0.5rem;
        font-size: 0.78rem;
        font-weight: 700;
        display: inline-block;
    }

    .rak-pill {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.26rem 0.65rem;
        border-radius: 0.5rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    .status-pill {
        padding: 0.34rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .status-available { background-color: #dcfce7; color: #15803d; border: 1px solid #bbf7d0; }
    .status-borrowed { background-color: #fef3c7; color: #b45309; border: 1px solid #fde68a; }
    .status-maintenance { background-color: #f1f5f9; color: #475569; border: 1px solid #cbd5e1; }
    .status-lost { background-color: #fee2e2; color: #b91c1c; border: 1px solid #fecaca; }

    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.75rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        padding: 0.85rem 1.25rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.89rem;
    }
    .table-formal tbody tr:hover { background-color: #f8fafc; }

    .btn-smooth {
        border-radius: 0.65rem;
        transition: var(--smooth-transition);
        font-weight: 600;
    }
    .btn-smooth:hover { transform: translateY(-1px); }
</style>
@endpush

@section('content')
@php
    $role = Auth::user()->role->name_role ?? '';
    $isStaff = in_array($role, ['admin', 'petugas']);
    $isAnggota = $role === 'anggota';

    $rawCover = $book->cover_image ?? null;
    $coverUrl = null;
    if ($rawCover) {
        if (preg_match('#^https?://#i', $rawCover)) {
            $coverUrl = $rawCover;
        } elseif (str_starts_with(ltrim($rawCover, '/\\'), 'uploads/')) {
            $coverUrl = asset(ltrim($rawCover, '/\\'));
        } else {
            $coverUrl = asset('storage/' . preg_replace('#^(public/|storage/)#', '', ltrim($rawCover, '/\\')));
        }
    }
@endphp

{{-- Bar Navigasi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ $isAnggota ? route('anggota.katalog') : route('books.index') }}"
           class="btn btn-outline-secondary btn-sm btn-smooth px-3 py-2 bg-white">
            <i class="bi bi-arrow-left me-1"></i>
            {{ $isAnggota ? 'Kembali ke Katalog Buku' : 'Kembali ke Data Buku' }}
        </a>

        @if ($isStaff)
            <a href="{{ route('books.exemplars', $book->id) }}"
               class="btn btn-outline-info text-dark btn-sm btn-smooth px-3 py-2 bg-white">
                <i class="bi bi-upc-scan me-1"></i> Kelola Eksemplar
            </a>
        @endif
    </div>

    @if ($isStaff)
        <div class="d-flex flex-wrap align-items-center gap-2">
            <a href="{{ route('books.edit', $book->id) }}"
               class="btn btn-outline-warning text-dark btn-sm btn-smooth px-3 py-2 bg-white">
                <i class="bi bi-pencil-square me-1"></i> Edit Buku
            </a>
        </div>
    @endif
</div>

{{-- Kartu Utama Detail Informasi Buku --}}
<div class="detail-card mb-4">
    <div class="card-body p-4 p-lg-5">
        <div class="row g-4 align-items-start">
            {{-- Kolom Sampul & Status Stok --}}
            <div class="col-md-4 col-lg-3">
                <div class="cover-showcase mb-3">
                    @if ($coverUrl)
                        <img src="{{ $coverUrl }}" alt="Sampul {{ $book->title }}"
                             onerror="this.classList.add('d-none'); this.nextElementSibling.classList.remove('d-none');">
                        <div class="cover-placeholder-lg d-none">
                            <i class="bi bi-book fs-1 mb-2"></i>
                            <span class="small fw-medium">Tanpa Sampul</span>
                        </div>
                    @else
                        <div class="cover-placeholder-lg">
                            <i class="bi bi-book fs-1 mb-2"></i>
                            <span class="small fw-medium">Tanpa Sampul</span>
                        </div>
                    @endif
                </div>

                {{-- Ringkasan Ketersediaan --}}
                <div class="p-3 rounded-3 border bg-light text-center mb-3">
                    <div class="small text-muted fw-semibold mb-1">Status Ketersediaan</div>
                    @if ($book->stok_tersedia > 0)
                        <span class="status-pill status-available">
                            <i class="bi bi-check-circle-fill"></i>
                            Tersedia ({{ $book->stok_tersedia }} / {{ $book->total_stok }} Unit)
                        </span>
                    @else
                        <span class="status-pill status-lost">
                            <i class="bi bi-x-circle-fill"></i>
                            Stok Kosong (0 / {{ $book->total_stok }} Unit)
                        </span>
                    @endif
                </div>

                {{-- Tombol Pinjam Khusus Anggota --}}
                @if ($isAnggota)
                    @if ($book->stok_tersedia > 0)
                        <form action="{{ route('anggota.pinjam', $book->id) }}" method="POST"
                              onsubmit="return confirm('Ajukan peminjaman untuk buku \'{{ addslashes($book->title) }}\'?');">
                            @csrf
                            <button type="submit" class="btn btn-primary w-100 btn-smooth py-2 shadow-sm">
                                <i class="bi bi-journal-plus me-1"></i> Pinjam Buku Ini
                            </button>
                        </form>
                    @else
                        <button type="button" class="btn btn-secondary w-100 btn-smooth py-2" disabled>
                            <i class="bi bi-slash-circle me-1"></i> Stok Sedang Kosong
                        </button>
                    @endif
                @endif
            </div>

            {{-- Kolom Informasi Bibliografi Buku --}}
            <div class="col-md-8 col-lg-9">
                <div class="d-flex flex-wrap gap-1 mb-2">
                    @forelse ($book->categories as $cat)
                        <span class="category-pill">{{ $cat->nama_kategori }}</span>
                    @empty
                        <span class="badge bg-light text-muted border">Tanpa Kategori</span>
                    @endforelse
                </div>

                <h3 class="fw-bold text-dark mb-2">{{ $book->title }}</h3>

                <p class="text-muted mb-4">
                    Ditulis oleh <strong class="text-dark">{{ $book->authors->pluck('nama_penulis')->join(', ') ?: '-' }}</strong>
                    &bull; Diterbitkan oleh <strong class="text-dark">{{ $book->publisher->nama_penerbit ?? '-' }}</strong>
                </p>

                {{-- Grid Metadata --}}
                <div class="row g-3 mb-4">
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <div class="meta-label">Nomor ISBN</div>
                            <div class="meta-value isbn-mono">{{ $book->isbn ?: '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <div class="meta-label">Tahun Terbit</div>
                            <div class="meta-value">{{ $book->publication_year ?: '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <div class="meta-label">Jumlah Halaman</div>
                            <div class="meta-value">{{ $book->jumlah_halaman ? $book->jumlah_halaman . ' Halaman' : '-' }}</div>
                        </div>
                    </div>
                    <div class="col-6 col-lg-3">
                        <div class="meta-box">
                            <div class="meta-label">Bahasa &amp; Edisi</div>
                            <div class="meta-value">{{ $book->bahasa }}{{ $book->edisi ? ' • ' . $book->edisi : '' }}</div>
                        </div>
                    </div>
                </div>

                {{-- Sinopsis / Deskripsi --}}
                <div class="mb-4">
                    <h6 class="fw-bold text-dark mb-2">
                        <i class="bi bi-text-paragraph text-primary me-1"></i> Sinopsis / Deskripsi Buku
                    </h6>
                    <div class="p-3 rounded-3 bg-light border text-secondary" style="line-height: 1.7; font-size: 0.92rem;">
                        {{ $book->description ?: 'Belum ada deskripsi atau sinopsis untuk buku ini.' }}
                    </div>
                </div>

                {{-- Berkas Digital / E-Book --}}
                @if ($book->berkasDigital->count() > 0)
                    <div>
                        <h6 class="fw-bold text-dark mb-2">
                            <i class="bi bi-file-earmark-pdf-fill text-danger me-1"></i> Berkas Digital / E-Book ({{ $book->berkasDigital->count() }} File)
                        </h6>
                        <div class="d-flex flex-wrap gap-2">
                            @foreach ($book->berkasDigital as $berkas)
                                <a href="{{ route('berkas-digital.download', $berkas->id) }}"
                                   class="btn btn-outline-primary btn-sm btn-smooth d-inline-flex align-items-center gap-2 bg-white">
                                    <i class="bi bi-download"></i>
                                    <span>{{ $berkas->judul_berkas ?? $berkas->nama_file ?? 'Unduh E-Book' }}</span>
                                </a>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

{{-- Daftar Unit Eksemplar Fisik (Read-Only untuk Staf & Anggota) --}}
<div id="section-eksemplar" class="detail-card">
    <div class="section-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-bookshelf"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Unit Eksemplar &amp; Lokasi Rak</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $exemplars->total() }}</strong> unit fisik</small>
            </div>
        </div>

        <form action="{{ route('books.show', $book->id) }}#section-eksemplar" method="GET" class="d-flex flex-wrap gap-1">
            <input type="text" name="search" class="form-control form-control-sm" style="width: 155px; border-radius: 0.55rem;"
                   placeholder="Cari kode..." value="{{ $searchExemplar }}">
            <select name="status" class="form-select form-select-sm" style="width: 140px; border-radius: 0.55rem;">
                <option value="">Semua Status</option>
                <option value="available" {{ $statusExemplar === 'available' ? 'selected' : '' }}>Tersedia</option>
                <option value="borrowed" {{ $statusExemplar === 'borrowed' ? 'selected' : '' }}>Dipinjam</option>
                <option value="maintenance" {{ $statusExemplar === 'maintenance' ? 'selected' : '' }}>Perawatan</option>
                <option value="lost" {{ $statusExemplar === 'lost' ? 'selected' : '' }}>Hilang</option>
            </select>
            <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-2 bg-white">Filter</button>
            @if ($searchExemplar || $statusExemplar)
                <a href="{{ route('books.show', $book->id) }}#section-eksemplar" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
                    <i class="bi bi-arrow-counterclockwise"></i>
                </a>
            @endif
        </form>
    </div>

    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th style="width: 55px;">No</th>
                    <th>Kode Eksemplar</th>
                    <th>Lokasi Rak</th>
                    <th>Kondisi Fisik</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($exemplars as $index => $ex)
                    <tr>
                        <td class="text-muted fw-medium">{{ $exemplars->firstItem() + $index }}</td>
                        <td><span class="copy-code-badge">{{ $ex->copy_code }}</span></td>
                        <td>
                            @if ($ex->rak)
                                <span class="rak-pill">
                                    <i class="bi bi-geo-alt-fill text-primary"></i>
                                    {{ $ex->rak->kode_rak }} - {{ $ex->rak->nama_rak }}
                                </span>
                            @else
                                <span class="text-muted small fst-italic">Belum ditempatkan</span>
                            @endif
                        </td>
                        <td class="small">
                            @if ($ex->book_condition === 'Rusak')
                                <span class="badge bg-warning bg-opacity-10 text-dark border border-warning border-opacity-25">Rusak</span>
                            @elseif ($ex->book_condition === 'Hilang')
                                <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25">Hilang</span>
                            @else
                                <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25">{{ $ex->book_condition ?: 'Baik' }}</span>
                            @endif
                        </td>
                        <td>
                            @if ($ex->status === 'available')
                                <span class="status-pill status-available"><i class="bi bi-check-circle-fill"></i> Tersedia</span>
                            @elseif ($ex->status === 'borrowed')
                                <span class="status-pill status-borrowed"><i class="bi bi-clock-history"></i> Sedang Dipinjam</span>
                            @elseif ($ex->status === 'maintenance')
                                <span class="status-pill status-maintenance"><i class="bi bi-tools"></i> Perawatan</span>
                            @else
                                <span class="status-pill status-lost"><i class="bi bi-x-circle-fill"></i> Hilang</span>
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-inbox text-secondary fs-4"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Unit Eksemplar</div>
                            <small>Unit fisik untuk buku ini belum tersedia di perpustakaan.</small>
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($exemplars->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $exemplars->firstItem() }} - {{ $exemplars->lastItem() }} dari {{ $exemplars->total() }} unit
            </small>
            <div>{{ $exemplars->links('pagination::bootstrap-5') }}</div>
        </div>
    @endif
</div>
@endsection