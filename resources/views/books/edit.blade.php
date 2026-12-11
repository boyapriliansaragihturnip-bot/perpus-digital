@extends('layouts.app')

@section('title', 'Edit Informasi Buku - ' . $book->title)
@section('page-title', 'Edit Informasi Buku')
@section('page-icon', 'bi-pencil-square')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --smooth-transition: all 0.3s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .form-card {
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.15rem;
        background: var(--lib-surface);
        box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .form-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.15rem 1.4rem;
    }

    .icon-box {
        width: 40px;
        height: 40px;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.15rem;
        flex-shrink: 0;
    }

    .form-control,
    .form-select {
        border-color: #cbd5e1;
        border-radius: 0.65rem;
        padding: 0.58rem 0.85rem;
        font-size: 0.92rem;
        transition: var(--smooth-transition);
    }

    .form-control:focus,
    .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    /* Interactive Dropzone */
    .cover-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 1rem;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1.5rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: var(--smooth-transition);
        position: relative;
        overflow: hidden;
    }

    .cover-dropzone:hover,
    .cover-dropzone.dragover {
        border-color: var(--lib-secondary);
        background: #eff6ff;
    }

    .cover-preview-img {
        max-height: 245px;
        width: auto;
        max-width: 100%;
        margin: 0 auto;
        border-radius: 0.65rem;
        box-shadow: 0 8px 20px rgba(15, 23, 42, 0.16);
        object-fit: cover;
    }

    /* Pill Multi-Select Penulis & Kategori */
    .pill-select-box {
        border: 1px solid #cbd5e1;
        border-radius: 0.75rem;
        background: #ffffff;
        overflow: hidden;
    }

    .pill-select-box.is-invalid {
        border-color: #dc3545;
    }

    .pill-search-input {
        border: none !important;
        border-bottom: 1px solid #e2e8f0 !important;
        border-radius: 0 !important;
        background: #f8fafc;
        font-size: 0.85rem;
        padding: 0.55rem 0.85rem;
        box-shadow: none !important;
    }

    .pill-list-scroll {
        max-height: 185px;
        overflow-y: auto;
        padding: 0.65rem;
        display: flex;
        flex-wrap: wrap;
        gap: 0.45rem;
        align-content: flex-start;
    }

    .pill-item {
        display: inline-block;
        margin: 0;
        cursor: pointer;
        user-select: none;
    }

    .pill-item input[type="checkbox"] {
        display: none;
    }

    .pill-label {
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
        padding: 0.32rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.82rem;
        font-weight: 500;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        transition: all 0.18s ease;
    }

    .pill-item:hover .pill-label {
        background-color: #e0e7ff;
        border-color: #93c5fd;
        color: #1e3a8a;
    }

    .pill-item input[type="checkbox"]:checked + .pill-label {
        background-color: #2563eb;
        border-color: #1d4ed8;
        color: #ffffff;
        box-shadow: 0 2px 6px rgba(37, 99, 235, 0.25);
    }

    .btn-smooth {
        border-radius: 0.65rem;
        transition: var(--smooth-transition);
        font-weight: 600;
    }

    .btn-smooth:hover:not(:disabled) {
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
@php
    $currentYear = (int) date('Y');

    $rawCover = $book->cover_image ?? null;
    $existingCoverUrl = null;
    if ($rawCover) {
        if (preg_match('#^https?://#i', $rawCover)) {
            $existingCoverUrl = $rawCover;
        } elseif (str_starts_with(ltrim($rawCover, '/\\'), 'uploads/')) {
            $existingCoverUrl = asset(ltrim($rawCover, '/\\'));
        } else {
            $existingCoverUrl = asset('storage/' . preg_replace('#^(public/|storage/)#', '', ltrim($rawCover, '/\\')));
        }
    }

    $selectedAuthors = collect(old('author_ids', $book->authors->pluck('id')->all()))
        ->map(fn ($id) => (string) $id)
        ->all();

    $selectedCategories = collect(old('category_ids', $book->categories->pluck('id')->all()))
        ->map(fn ($id) => (string) $id)
        ->all();
@endphp

{{-- Bar Navigasi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
    <div class="d-flex flex-wrap align-items-center gap-2">
        <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-secondary btn-sm btn-smooth px-3 py-2 bg-white shadow-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Detail Buku
        </a>
        <a href="{{ route('books.exemplars', $book->id) }}" class="btn btn-outline-primary btn-sm btn-smooth px-3 py-2 bg-white shadow-sm">
            <i class="bi bi-upc-scan me-1"></i> Kelola Eksemplar
        </a>
    </div>
</div>

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
    </div>
@endif

<form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" id="editBookForm" novalidate>
    @csrf
    @method('PUT')

    <div class="row g-4">
        {{-- Kolom Kiri: Sampul Buku & Spesifikasi Fisik --}}
        <div class="col-lg-4">
            <div class="form-card mb-4">
                <div class="form-card-header d-flex align-items-center gap-3">
                    <span class="icon-box bg-warning bg-opacity-10 text-warning">
                        <i class="bi bi-image"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Sampul Koleksi Buku</h6>
                        <small class="text-muted">Opsional (JPG, PNG, WEBP, Maks 2MB)</small>
                    </div>
                </div>
                <div class="p-4">
                    <input type="file" name="cover_image" id="coverInput"
                           class="d-none" accept="image/jpeg,image/png,image/jpg,image/webp">

                    <div class="cover-dropzone" id="dropzone">
                        <div id="uploadPlaceholder" class="{{ $existingCoverUrl ? 'd-none' : '' }}">
                            <div class="bg-primary bg-opacity-10 text-primary d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-cloud-arrow-up-fill fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark small mb-1">Klik atau seret gambar sampul baru ke sini</div>
                            <small class="text-muted d-block" style="font-size: 0.76rem;">Rasio vertikal 2:3 disarankan</small>
                        </div>

                        <img src="{{ $existingCoverUrl ?? '' }}" alt="Sampul {{ $book->title }}"
                             id="coverPreview"
                             class="cover-preview-img {{ $existingCoverUrl ? 'd-block' : 'd-none' }}"
                             onerror="this.classList.add('d-none'); document.getElementById('uploadPlaceholder').classList.remove('d-none');">
                    </div>

                    <div class="text-center mt-2">
                        <button type="button" class="btn btn-sm btn-outline-primary {{ $existingCoverUrl ? '' : 'd-none' }} px-3" id="changeCoverBtn">
                            <i class="bi bi-arrow-repeat me-1"></i> Ganti Sampul
                        </button>
                    </div>

                    <div id="coverSizeError" class="text-danger small mt-2 d-none"></div>

                    @error('cover_image')
                        <div class="text-danger small mt-2">{{ $message }}</div>
                    @enderror
                </div>
            </div>

            <div class="form-card">
                <div class="form-card-header d-flex align-items-center gap-3">
                    <span class="icon-box bg-success bg-opacity-10 text-success">
                        <i class="bi bi-sliders"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Spesifikasi &amp; Nilai Buku</h6>
                        <small class="text-muted">Detail fisik untuk inventaris &amp; denda</small>
                    </div>
                </div>
                <div class="p-4">
                    <div class="mb-3">
                        <label for="jumlah_halaman" class="form-label small fw-semibold text-dark">
                            Jumlah Halaman <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <input type="number" name="jumlah_halaman" id="jumlah_halaman"
                                   class="form-control @error('jumlah_halaman') is-invalid @enderror"
                                   value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}" min="1" required>
                            <span class="input-group-text bg-light text-muted small">Halaman</span>
                            @error('jumlah_halaman')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="bahasa" class="form-label small fw-semibold text-dark">
                            Bahasa <span class="text-danger">*</span>
                        </label>
                        @php $selectedBahasa = old('bahasa', $book->bahasa ?: 'Indonesia'); @endphp
                        <select name="bahasa" id="bahasa" class="form-select @error('bahasa') is-invalid @enderror" required>
                            <option value="Indonesia" {{ $selectedBahasa === 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                            <option value="Inggris" {{ $selectedBahasa === 'Inggris' ? 'selected' : '' }}>Inggris</option>
                            <option value="Lainnya" {{ $selectedBahasa === 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                        </select>
                        @error('bahasa')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="edisi" class="form-label small fw-semibold text-dark">Edisi / Cetakan</label>
                        <input type="text" name="edisi" id="edisi"
                               class="form-control @error('edisi') is-invalid @enderror"
                               value="{{ old('edisi', $book->edisi) }}" maxlength="50"
                               placeholder="Contoh: Cetakan ke-1 / Edisi Revisi">
                        @error('edisi')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-0">
                        <label for="hargaDisplay" class="form-label small fw-semibold text-dark">
                            Harga Buku (Acuan Ganti Rugi) <span class="text-danger">*</span>
                        </label>
                        <div class="input-group">
                            <span class="input-group-text bg-light fw-semibold text-dark">Rp</span>
                            <input type="text" id="hargaDisplay" inputmode="numeric"
                                   class="form-control @error('harga') is-invalid @enderror"
                                   value="{{ old('harga', $book->harga) }}" placeholder="Contoh: 85.000" required>
                            <input type="hidden" name="harga" id="hargaInput" value="{{ old('harga', $book->harga) }}">
                            @error('harga')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Data Bibliografi Utama --}}
        <div class="col-lg-8">
            <div class="form-card">
                <div class="form-card-header d-flex align-items-center gap-3">
                    <span class="icon-box bg-primary bg-opacity-10 text-primary">
                        <i class="bi bi-journal-bookmark-fill"></i>
                    </span>
                    <div>
                        <h6 class="fw-bold text-dark mb-0">Perbarui Informasi Bibliografi Buku</h6>
                        <small class="text-muted">Sesuaikan judul, ISBN, penerbit, tahun terbit (maksimal {{ $currentYear }}), penulis, dan kategori</small>
                    </div>
                </div>

                <div class="p-4">
                    <div class="mb-3">
                        <div class="d-flex justify-content-between align-items-center mb-1">
                            <label for="titleInput" class="form-label small fw-semibold text-dark mb-0">
                                Judul Lengkap Buku <span class="text-danger">*</span>
                            </label>
                            <small class="text-muted" id="titleCounter">0 / 200</small>
                        </div>
                        <input type="text" name="title" id="titleInput"
                               class="form-control @error('title') is-invalid @enderror"
                               value="{{ old('title', $book->title) }}" maxlength="200"
                               placeholder="Masukkan judul koleksi buku..." required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="row g-3 mb-3">
                        <div class="col-md-4">
                            <label for="isbn" class="form-label small fw-semibold text-dark">Nomor ISBN</label>
                            <input type="text" name="isbn" id="isbn"
                                   class="form-control @error('isbn') is-invalid @enderror"
                                   value="{{ old('isbn', $book->isbn) }}" maxlength="20"
                                   placeholder="Contoh: 978-602-03-1234-5">
                            @error('isbn')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-5">
                            <label for="publisher_id" class="form-label small fw-semibold text-dark">
                                Penerbit <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="searchPublisher" class="form-control form-control-sm mb-1 bg-light"
                                   placeholder="Ketik untuk mencari penerbit..." autocomplete="off">
                            @php $selectedPublisher = old('publisher_id', $book->publisher_id); @endphp
                            <select name="publisher_id" id="publisher_id"
                                    class="form-select @error('publisher_id') is-invalid @enderror" required>
                                <option value="">-- Pilih Penerbit --</option>
                                @foreach ($publishers as $publisher)
                                    <option value="{{ $publisher->id }}"
                                        {{ (string) $selectedPublisher === (string) $publisher->id ? 'selected' : '' }}>
                                        {{ $publisher->nama_penerbit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('publisher_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-3">
                            <label for="publication_year" class="form-label small fw-semibold text-dark">
                                Tahun Terbit
                            </label>
                            <input type="number" name="publication_year" id="publication_year"
                                   class="form-control @error('publication_year') is-invalid @enderror"
                                   value="{{ old('publication_year', $book->publication_year) }}"
                                   min="1900" max="{{ $currentYear }}"
                                   placeholder="{{ $currentYear }}">
                            @error('publication_year')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Penulis & Kategori dengan Pill Filter --}}
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-semibold text-dark mb-0">
                                    Penulis Buku <span class="text-danger">*</span>
                                </label>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" id="authorCountBadge">
                                    {{ count($selectedAuthors) }} dipilih
                                </span>
                            </div>
                            <div class="pill-select-box @error('author_ids') is-invalid @enderror">
                                <input type="text" class="form-control pill-search-input" id="searchAuthor"
                                       placeholder="Cari nama penulis..." autocomplete="off">
                                <div class="pill-list-scroll" id="authorContainer">
                                    @forelse ($authors as $author)
                                        <label class="pill-item d-inline-block" data-search="{{ mb_strtolower($author->nama_penulis) }}">
                                            <input type="checkbox" class="author-check" name="author_ids[]" value="{{ $author->id }}"
                                                   {{ in_array((string) $author->id, $selectedAuthors, true) ? 'checked' : '' }}>
                                            <span class="pill-label">{{ $author->nama_penulis }}</span>
                                        </label>
                                    @empty
                                        <div class="text-muted small w-100 text-center py-2">Belum ada data penulis.</div>
                                    @endforelse
                                    <div class="empty-search-msg text-muted small w-100 text-center py-2 d-none">
                                        Penulis tidak ditemukan.
                                    </div>
                                </div>
                            </div>
                            @error('author_ids')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label class="form-label small fw-semibold text-dark mb-0">
                                    Kategori Buku <span class="text-danger">*</span>
                                </label>
                                <span class="badge bg-primary bg-opacity-10 text-primary rounded-pill" id="categoryCountBadge">
                                    {{ count($selectedCategories) }} dipilih
                                </span>
                            </div>
                            <div class="pill-select-box @error('category_ids') is-invalid @enderror">
                                <input type="text" class="form-control pill-search-input" id="searchCategory"
                                       placeholder="Cari kategori buku..." autocomplete="off">
                                <div class="pill-list-scroll" id="categoryContainer">
                                    @forelse ($categories as $category)
                                        <label class="pill-item d-inline-block" data-search="{{ mb_strtolower($category->nama_kategori) }}">
                                            <input type="checkbox" class="category-check" name="category_ids[]" value="{{ $category->id }}"
                                                   {{ in_array((string) $category->id, $selectedCategories, true) ? 'checked' : '' }}>
                                            <span class="pill-label">{{ $category->nama_kategori }}</span>
                                        </label>
                                    @empty
                                        <div class="text-muted small w-100 text-center py-2">Belum ada data kategori.</div>
                                    @endforelse
                                    <div class="empty-search-msg text-muted small w-100 text-center py-2 d-none">
                                        Kategori tidak ditemukan.
                                    </div>
                                </div>
                            </div>
                            @error('category_ids')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    <div class="mb-4">
                        <label for="description" class="form-label small fw-semibold text-dark">Sinopsis / Ringkasan Buku</label>
                        <textarea name="description" id="description" rows="4"
                                  class="form-control @error('description') is-invalid @enderror"
                                  placeholder="Tuliskan sinopsis atau ringkasan isi buku (opsional)...">{{ old('description', $book->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="d-flex flex-wrap justify-content-end gap-2 pt-3 border-top">
                        <a href="{{ route('books.show', $book->id) }}" class="btn btn-outline-secondary btn-smooth px-4">Batal</a>
                        <button type="submit" class="btn btn-primary btn-smooth px-4 shadow-sm" id="submitBtn">
                            <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan Buku
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</form>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // 1. Live Character Counter untuk Judul
    const titleInput = document.getElementById('titleInput');
    const titleCounter = document.getElementById('titleCounter');
    const updateCounter = () => {
        titleCounter.textContent = `${titleInput.value.length} / 200`;
    };
    titleInput.addEventListener('input', updateCounter);
    updateCounter();

    // 2. Format Ribuan Otomatis untuk Input Harga Buku
    const hargaDisplay = document.getElementById('hargaDisplay');
    const hargaInput = document.getElementById('hargaInput');

    function syncHarga() {
        const rawDigits = hargaDisplay.value.replace(/\D/g, '');
        hargaInput.value = rawDigits;
        hargaDisplay.value = rawDigits ? parseInt(rawDigits, 10).toLocaleString('id-ID') : '';
    }

    if (hargaDisplay && hargaInput) {
        hargaDisplay.addEventListener('input', syncHarga);
        syncHarga();
    }

    // 3. Live Search Otomatis untuk Penerbit (langsung tersaring saat diketik)
    const searchPublisher = document.getElementById('searchPublisher');
    const publisherSelect = document.getElementById('publisher_id');
    if (searchPublisher && publisherSelect) {
        const allPublisherOptions = Array.from(publisherSelect.options);
        searchPublisher.addEventListener('input', function () {
            const keyword = this.value.trim().toLowerCase();
            const currentVal = publisherSelect.value;

            publisherSelect.innerHTML = '';
            allPublisherOptions.forEach(opt => {
                if (opt.value === '' || opt.value === currentVal || opt.text.toLowerCase().includes(keyword)) {
                    publisherSelect.appendChild(opt);
                }
            });
        });
    }

    // 4. Live Search Otomatis untuk Penulis & Kategori
    function setupPillFilter(searchInputId, containerId) {
        const searchInput = document.getElementById(searchInputId);
        const container = document.getElementById(containerId);
        if (!searchInput || !container) return;

        const items = container.querySelectorAll('.pill-item');
        const emptyMsg = container.querySelector('.empty-search-msg');

        const filterFn = function () {
            const keyword = searchInput.value.trim().toLowerCase();
            let visibleCount = 0;

            items.forEach(item => {
                const text = (item.getAttribute('data-search') || item.textContent).toLowerCase();
                const isMatch = text.includes(keyword);
                item.classList.toggle('d-none', !isMatch);
                item.classList.toggle('d-inline-block', isMatch);
                if (isMatch) visibleCount++;
            });

            if (emptyMsg) {
                emptyMsg.classList.toggle('d-none', visibleCount > 0);
            }
        };

        searchInput.addEventListener('input', filterFn);
        searchInput.addEventListener('keyup', filterFn);
    }

    setupPillFilter('searchAuthor', 'authorContainer');
    setupPillFilter('searchCategory', 'categoryContainer');

    // 5. Hitung Otomatis Jumlah Penulis & Kategori yang Dipilih
    function updateSelectionBadges() {
        const authorCount = document.querySelectorAll('.author-check:checked').length;
        const categoryCount = document.querySelectorAll('.category-check:checked').length;

        const authorBadge = document.getElementById('authorCountBadge');
        const categoryBadge = document.getElementById('categoryCountBadge');

        if (authorBadge) authorBadge.textContent = `${authorCount} dipilih`;
        if (categoryBadge) categoryBadge.textContent = `${categoryCount} dipilih`;
    }

    document.querySelectorAll('.author-check, .category-check').forEach(cb => {
        cb.addEventListener('change', updateSelectionBadges);
    });
    updateSelectionBadges();

    // 6. Interactive Drag & Drop Cover Preview
    const dropzone = document.getElementById('dropzone');
    const coverInput = document.getElementById('coverInput');
    const coverPreview = document.getElementById('coverPreview');
    const uploadPlaceholder = document.getElementById('uploadPlaceholder');
    const changeCoverBtn = document.getElementById('changeCoverBtn');
    const coverSizeError = document.getElementById('coverSizeError');

    dropzone.addEventListener('click', () => coverInput.click());
    if (changeCoverBtn) {
        changeCoverBtn.addEventListener('click', () => coverInput.click());
    }

    ['dragenter', 'dragover'].forEach(evt => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.add('dragover');
        });
    });

    ['dragleave', 'drop'].forEach(evt => {
        dropzone.addEventListener(evt, (e) => {
            e.preventDefault();
            dropzone.classList.remove('dragover');
        });
    });

    dropzone.addEventListener('drop', (e) => {
        if (e.dataTransfer.files && e.dataTransfer.files.length) {
            const file = e.dataTransfer.files[0];
            try {
                const dt = new DataTransfer();
                dt.items.add(file);
                coverInput.files = dt.files;
            } catch (err) {
                coverInput.files = e.dataTransfer.files;
            }
            previewImage(file);
        }
    });

    coverInput.addEventListener('change', function () {
        if (this.files && this.files[0]) {
            previewImage(this.files[0]);
        }
    });

    function previewImage(file) {
        coverSizeError.classList.add('d-none');
        if (!file.type.startsWith('image/')) {
            coverSizeError.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> File harus berupa gambar (JPG, PNG, atau WEBP).';
            coverSizeError.classList.remove('d-none');
            coverInput.value = '';
            return;
        }
        if (file.size > 2 * 1024 * 1024) {
            coverSizeError.innerHTML = '<i class="bi bi-exclamation-circle-fill me-1"></i> Ukuran file gambar melebihi batas maksimal 2MB.';
            coverSizeError.classList.remove('d-none');
            coverInput.value = '';
            return;
        }
        const reader = new FileReader();
        reader.onload = function (e) {
            coverPreview.src = e.target.result;
            coverPreview.classList.remove('d-none');
            uploadPlaceholder.classList.add('d-none');
            if (changeCoverBtn) changeCoverBtn.classList.remove('d-none');
        };
        reader.readAsDataURL(file);
    }

    // 7. Validasi Pilihan Penulis/Kategori & Loading State
    const editBookForm = document.getElementById('editBookForm');
    const submitBtn = document.getElementById('submitBtn');
    editBookForm.addEventListener('submit', function (e) {
        syncHarga();
        const checkedAuthors = document.querySelectorAll('input[name="author_ids[]"]:checked').length;
        const checkedCategories = document.querySelectorAll('input[name="category_ids[]"]:checked').length;

        if (checkedAuthors === 0 || checkedCategories === 0) {
            e.preventDefault();
            alert('Harap pilih minimal satu Penulis dan satu Kategori buku sebelum menyimpan.');
            return;
        }

        submitBtn.disabled = true;
        submitBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan Perubahan...';
    });
});
</script>
@endpush