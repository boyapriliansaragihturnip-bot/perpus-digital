@extends('layouts.app')

@section('title', 'Edit Buku')
@section('page-title', 'Edit Data Buku')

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

    /* Tombol Kembali */
    .btn-back-formal {
        border-radius: 0.65rem;
        border: 1px solid var(--lib-border);
        background-color: var(--lib-surface);
        color: #334155;
        font-weight: 500;
        transition: var(--smooth-transition);
    }
    .btn-back-formal:hover {
        background-color: #f1f5f9;
        color: var(--lib-primary);
        border-color: #cbd5e1;
        transform: translateX(-3px);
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
        padding: 1.15rem 1.4rem;
    }

    .icon-box {
        width: 38px;
        height: 38px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Section Divider */
    .form-section-title {
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        font-weight: 700;
        color: var(--lib-primary);
        padding-bottom: 0.5rem;
        border-bottom: 1px solid #f1f5f9;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    /* Form Controls */
    .form-label {
        font-size: 0.86rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }
    .form-control, .form-select {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        padding: 0.55rem 0.85rem;
        font-size: 0.92rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Cover Preview Box */
    .cover-preview-panel {
        background-color: var(--lib-bg-subtle);
        border: 1px dashed #cbd5e1;
        border-radius: 0.75rem;
        padding: 0.75rem 1rem;
        display: flex;
        align-items: center;
        gap: 1rem;
        margin-top: 0.65rem;
    }
    .cover-preview-thumb {
        width: 54px;
        height: 74px;
        object-fit: cover;
        border-radius: 0.45rem;
        border: 1px solid #cbd5e1;
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.1);
        flex-shrink: 0;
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
@php
    $selectedAuthors = old('author_ids', $book->authors->pluck('id')->toArray());
    $selectedCategories = old('category_ids', $book->categories->pluck('id')->toArray());

    // Resolusi URL Sampul (Mendukung URL eksternal, uploads/covers, maupun storage lokal InfinityFree)
    $rawCover = $book->cover_image ?? null;
    $coverUrl = null;
    if ($rawCover) {
        if (preg_match('#^https?://#i', $rawCover)) {
            $coverUrl = $rawCover;
        } elseif (str_starts_with(ltrim($rawCover, '/\\'), 'uploads/')) {
            $coverUrl = asset(ltrim($rawCover, '/\\'));
        } else {
            $cleanCover = preg_replace('#^(public/|storage/)#', '', ltrim($rawCover, '/\\'));
            $coverUrl = asset('storage/' . $cleanCover);
        }
    }
@endphp

{{-- Bar Navigasi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4 animate-section">
    <a href="{{ route('books.index') }}" class="btn btn-back-formal btn-sm px-3 py-2 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Katalog Buku
    </a>

    <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-primary btn-sm btn-smooth px-3 py-2 bg-white shadow-sm fw-semibold">
        <i class="bi bi-eye me-1"></i> Lihat Detail Buku
    </a>
</div>

{{-- Kartu Form Edit Buku --}}
<div class="formal-card animate-section" style="animation-delay: 0.06s;">
    <div class="formal-card-header d-flex align-items-center gap-3">
        <span class="icon-box bg-warning bg-opacity-15 text-dark">
            <i class="bi bi-pencil-square"></i>
        </span>
        <div>
            <h6 class="mb-0 fw-bold text-dark">Edit Data Koleksi: {{ $book->title }}</h6>
            <small class="text-muted">Perbarui metadata bibliografi, klasifikasi kategori, penulis, atau sampul buku</small>
        </div>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            {{-- Bagian 1: Informasi Bibliografi Utama --}}
            <div class="form-section-title">
                <i class="bi bi-journal-text"></i> Informasi &amp; Spesifikasi Bibliografi
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-8">
                    <label for="title" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                    <input type="text" id="title" name="title"
                           class="form-control @error('title') is-invalid @enderror"
                           value="{{ old('title', $book->title) }}" maxlength="200" required>
                    @error('title')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="publisher_id" class="form-label">Penerbit <span class="text-danger">*</span></label>
                    <select id="publisher_id" name="publisher_id"
                            class="form-select @error('publisher_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Penerbit --</option>
                        @foreach ($publishers as $pub)
                            <option value="{{ $pub->id }}" {{ old('publisher_id', $book->publisher_id) == $pub->id ? 'selected' : '' }}>
                                {{ $pub->nama_penerbit }}
                            </option>
                        @endforeach
                    </select>
                    @error('publisher_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="isbn" class="form-label">Nomor ISBN</label>
                    <input type="text" id="isbn" name="isbn"
                           class="form-control @error('isbn') is-invalid @enderror"
                           value="{{ old('isbn', $book->isbn) }}" maxlength="20" placeholder="Contoh: 978-602-...">
                    @error('isbn')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="publication_year" class="form-label">Tahun Terbit</label>
                    <input type="number" id="publication_year" name="publication_year"
                           class="form-control @error('publication_year') is-invalid @enderror"
                           value="{{ old('publication_year', $book->publication_year) }}" min="1900" max="{{ date('Y') + 1 }}">
                    @error('publication_year')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="jumlah_halaman" class="form-label">Jumlah Halaman <span class="text-danger">*</span></label>
                    <input type="number" id="jumlah_halaman" name="jumlah_halaman"
                           class="form-control @error('jumlah_halaman') is-invalid @enderror"
                           value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}" min="1" required>
                    @error('jumlah_halaman')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="bahasa" class="form-label">Bahasa <span class="text-danger">*</span></label>
                    <select id="bahasa" name="bahasa"
                            class="form-select @error('bahasa') is-invalid @enderror" required>
                        <option value="Indonesia" {{ old('bahasa', $book->bahasa) == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                        <option value="Inggris" {{ old('bahasa', $book->bahasa) == 'Inggris' ? 'selected' : '' }}>Inggris</option>
                        <option value="Lainnya" {{ old('bahasa', $book->bahasa) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                    </select>
                    @error('bahasa')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="edisi" class="form-label">Edisi / Cetakan</label>
                    <input type="text" id="edisi" name="edisi"
                           class="form-control @error('edisi') is-invalid @enderror"
                           value="{{ old('edisi', $book->edisi) }}" maxlength="50" placeholder="Contoh: Edisi Revisi">
                    @error('edisi')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-4">
                    <label for="coverInput" class="form-label">Ganti Cover Buku <span class="text-muted fw-normal">(Opsional)</span></label>
                    <input type="file" id="coverInput" name="cover_image"
                           class="form-control @error('cover_image') is-invalid @enderror" accept="image/jpeg,image/png,image/webp">
                    @error('cover_image')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror

                    <div class="cover-preview-panel">
                        @if ($coverUrl)
                            <img src="{{ $coverUrl }}" id="coverPreviewImg" alt="Cover Buku" class="cover-preview-thumb"
                                 onerror="this.classList.add('d-none'); document.getElementById('coverPlaceholderIcon').classList.remove('d-none'); document.getElementById('coverPreviewLabel').textContent='Sampul Belum Tersedia';">
                            <div id="coverPlaceholderIcon" class="d-none d-flex align-items-center justify-content-center bg-white border rounded text-muted" style="width: 54px; height: 74px; flex-shrink: 0;">
                                <i class="bi bi-image fs-4"></i>
                            </div>
                            <div class="small lh-sm">
                                <div class="fw-semibold text-dark" id="coverPreviewLabel">Sampul Saat Ini</div>
                                <span class="text-muted" style="font-size: 0.76rem;">Pilih file baru jika ingin mengganti gambar sampul.</span>
                            </div>
                        @else
                            <img src="" id="coverPreviewImg" alt="Pratinjau Cover" class="cover-preview-thumb d-none">
                            <div id="coverPlaceholderIcon" class="d-flex align-items-center justify-content-center bg-white border rounded text-muted" style="width: 54px; height: 74px; flex-shrink: 0;">
                                <i class="bi bi-image fs-4"></i>
                            </div>
                            <div class="small lh-sm">
                                <div class="fw-semibold text-dark" id="coverPreviewLabel">Belum Ada Sampul</div>
                                <span class="text-muted" style="font-size: 0.76rem;">Format JPG, PNG, atau WEBP.</span>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Bagian 2: Klasifikasi Penulis & Kategori --}}
            <div class="form-section-title">
                <i class="bi bi-tags"></i> Klasifikasi Penulis &amp; Kategori
            </div>

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="author_ids" class="form-label">Penulis <span class="text-danger">*</span></label>
                    <select id="author_ids" name="author_ids[]"
                            class="form-select @error('author_ids') is-invalid @enderror" multiple size="5" required>
                        @foreach ($authors as $author)
                            <option value="{{ $author->id }}" {{ in_array($author->id, $selectedAuthors) ? 'selected' : '' }}>
                                {{ $author->nama_penulis }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text small">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Cmd</strong> (Mac) untuk memilih lebih dari satu penulis.</div>
                    @error('author_ids')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

                <div class="col-md-6">
                    <label for="category_ids" class="form-label">Kategori <span class="text-danger">*</span></label>
                    <select id="category_ids" name="category_ids[]"
                            class="form-select @error('category_ids') is-invalid @enderror" multiple size="5" required>
                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}" {{ in_array($category->id, $selectedCategories) ? 'selected' : '' }}>
                                {{ $category->nama_kategori }}
                            </option>
                        @endforeach
                    </select>
                    <div class="form-text small">Tahan tombol <strong>Ctrl</strong> (Windows) atau <strong>Cmd</strong> (Mac) untuk memilih lebih dari satu kategori.</div>
                    @error('category_ids')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            {{-- Bagian 3: Deskripsi / Sinopsis --}}
            <div class="form-section-title">
                <i class="bi bi-text-left"></i> Deskripsi &amp; Sinopsis
            </div>

            <div class="mb-4">
                <label for="description" class="form-label">Ringkasan / Sinopsis Buku</label>
                <textarea id="description" name="description" rows="4"
                          class="form-control @error('description') is-invalid @enderror"
                          placeholder="Tuliskan ringkasan isi atau sinopsis buku...">{{ old('description', $book->description) }}</textarea>
                @error('description')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            {{-- Footer Aksi --}}
            <div class="pt-3 border-top d-flex flex-wrap justify-content-end gap-2">
                <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-smooth px-4">
                    Batal
                </a>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold shadow-sm">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Pratinjau gambar sampul buku secara langsung saat file dipilih
    document.addEventListener('DOMContentLoaded', function () {
        const coverInput = document.getElementById('coverInput');
        const previewImg = document.getElementById('coverPreviewImg');
        const placeholderIcon = document.getElementById('coverPlaceholderIcon');
        const previewLabel = document.getElementById('coverPreviewLabel');

        if (coverInput && previewImg) {
            coverInput.addEventListener('change', function (e) {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();
                    reader.onload = function (ev) {
                        previewImg.src = ev.target.result;
                        previewImg.classList.remove('d-none');
                        if (placeholderIcon) {
                            placeholderIcon.classList.add('d-none');
                        }
                        if (previewLabel) {
                            previewLabel.textContent = 'Pratinjau Sampul Baru: ' + file.name;
                        }
                    };
                    reader.readAsDataURL(file);
                }
            });
        }
    });
</script>
@endpush