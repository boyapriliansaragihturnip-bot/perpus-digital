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
    .section-divider {
        display: flex;
        align-items: center;
        font-size: 0.78rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        color: var(--lib-primary);
        margin: 1.65rem 0 1.15rem;
    }
    .section-divider::after {
        content: "";
        flex: 1;
        height: 1px;
        background: #f1f5f9;
        margin-left: 0.85rem;
    }

    /* Input Focus & Hover Effects */
    .form-label {
        font-size: 0.86rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.4rem;
    }
    .form-control, .form-select {
        border-radius: 0.6rem;
        border: 1px solid #cbd5e1;
        padding: 0.55rem 0.85rem;
        font-size: 0.92rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .input-group-text {
        border-radius: 0.6rem 0 0 0.6rem;
        background-color: #f8fafc;
        border-color: #cbd5e1;
        color: #64748b;
    }
    .input-group .form-control, .input-group .form-select {
        border-radius: 0 0.6rem 0.6rem 0;
    }

    /* Interactive Cover Dropzone */
    .cover-upload-box {
        border: 2px dashed #cbd5e1;
        border-radius: 0.85rem;
        background: var(--lib-bg-subtle);
        min-height: 280px;
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        position: relative;
        overflow: hidden;
        transition: var(--smooth-transition);
    }
    .cover-upload-box:hover, .cover-upload-box.dragover {
        border-color: var(--lib-secondary);
        background: #eff6ff;
        transform: translateY(-2px);
    }

    .cover-preview-img {
        width: 100%;
        height: 280px;
        object-fit: cover;
        animation: fadeInScale 0.35s ease forwards;
    }

    @keyframes fadeInScale {
        from { opacity: 0; transform: scale(0.96); }
        to { opacity: 1; transform: scale(1); }
    }

    /* Interactive Pill Multi-Select */
    .pill-selector-container {
        max-height: 175px;
        overflow-y: auto;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        padding: 0.65rem;
        background: var(--lib-surface);
    }

    .pill-checkbox {
        display: none;
    }

    .pill-label {
        display: inline-flex;
        align-items: center;
        padding: 0.34rem 0.75rem;
        margin: 0.2rem;
        font-size: 0.82rem;
        font-weight: 500;
        border-radius: 2rem;
        border: 1px solid var(--lib-border);
        background-color: var(--lib-bg-subtle);
        color: #334155;
        cursor: pointer;
        user-select: none;
        transition: var(--smooth-transition);
    }
    .pill-label:hover {
        background-color: #eff6ff;
        border-color: #bfdbfe;
        color: var(--lib-primary);
        transform: translateY(-1px);
    }

    .pill-checkbox:checked + .pill-label {
        background-color: var(--lib-secondary);
        border-color: var(--lib-secondary);
        color: #ffffff;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(37, 99, 235, 0.25);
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
    $initialHarga = old('harga', $book->harga);

    // Resolusi URL Sampul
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

<form action="{{ route('books.update', $book->id) }}" method="POST" enctype="multipart/form-data" id="editBookForm">
    @csrf
    @method('PUT')
    <div class="row g-4">
        {{-- Kolom Kiri: Form Metadata & Klasifikasi Buku --}}
        <div class="col-lg-8 animate-section" style="animation-delay: 0.05s;">
            <div class="formal-card">
                <div class="formal-card-header d-flex align-items-center gap-3">
                    <span class="icon-box bg-warning bg-opacity-15 text-dark">
                        <i class="bi bi-pencil-square"></i>
                    </span>
                    <div>
                        <h6 class="mb-0 fw-bold text-dark">Edit Data Koleksi: {{ $book->title }}</h6>
                        <small class="text-muted">Perbarui metadata bibliografi, harga buku, klasifikasi kategori, penulis, atau sampul buku</small>
                    </div>
                </div>

                <div class="card-body p-4">
                    {{-- Bagian 1: Identitas Utama --}}
                    <div class="section-divider mt-0">
                        <i class="bi bi-book me-2"></i> Identitas Utama
                    </div>

                    <div class="row g-3">
                        <div class="col-12">
                            <div class="d-flex justify-content-between align-items-center">
                                <label for="titleInput" class="form-label">Judul Buku <span class="text-danger">*</span></label>
                                <small class="text-muted fw-medium" id="titleCounter">0 / 200</small>
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-type-h1"></i></span>
                                <input type="text" name="title" id="titleInput"
                                       class="form-control @error('title') is-invalid @enderror"
                                       value="{{ old('title', $book->title) }}" maxlength="200"
                                       placeholder="Masukkan judul lengkap buku..." required>
                            </div>
                            @error('title')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="publisher_id" class="form-label mb-0">Penerbit <span class="text-danger">*</span></label>
                                <input type="text" class="form-control form-control-sm py-0 px-2"
                                       style="width: 145px; height: 26px; font-size: 0.78rem;"
                                       id="searchPublisher" placeholder="Cari penerbit..." autocomplete="off">
                            </div>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-building"></i></span>
                                <select id="publisher_id" name="publisher_id"
                                        class="form-select @error('publisher_id') is-invalid @enderror" required>
                                    <option value="">-- Pilih Penerbit --</option>
                                    @foreach ($publishers as $pub)
                                        <option value="{{ $pub->id }}" {{ (string) old('publisher_id', $book->publisher_id) === (string) $pub->id ? 'selected' : '' }}>
                                            {{ $pub->nama_penerbit }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            @error('publisher_id')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="isbn" class="form-label">Nomor ISBN</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-upc-scan"></i></span>
                                <input type="text" id="isbn" name="isbn"
                                       class="form-control @error('isbn') is-invalid @enderror"
                                       value="{{ old('isbn', $book->isbn) }}" maxlength="20" placeholder="978-602-XXXX-XX-X">
                            </div>
                            @error('isbn')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Bagian 2: Spesifikasi Bibliografi & Harga --}}
                    <div class="section-divider">
                        <i class="bi bi-sliders me-2"></i> Spesifikasi Bibliografi &amp; Harga
                    </div>

                    <div class="row g-3">
                        <div class="col-md-6">
                            <label for="publication_year" class="form-label">Tahun Terbit</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-calendar-event"></i></span>
                                <input type="number" id="publication_year" name="publication_year"
                                       class="form-control @error('publication_year') is-invalid @enderror"
                                       value="{{ old('publication_year', $book->publication_year) }}" min="1900" max="{{ date('Y') + 1 }}">
                            </div>
                            @error('publication_year')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="jumlah_halaman" class="form-label">Jumlah Halaman <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-file-earmark-text"></i></span>
                                <input type="number" id="jumlah_halaman" name="jumlah_halaman"
                                       class="form-control @error('jumlah_halaman') is-invalid @enderror"
                                       value="{{ old('jumlah_halaman', $book->jumlah_halaman) }}" min="1" required>
                            </div>
                            @error('jumlah_halaman')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="bahasa" class="form-label">Bahasa <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-translate"></i></span>
                                <select id="bahasa" name="bahasa"
                                        class="form-select @error('bahasa') is-invalid @enderror" required>
                                    <option value="Indonesia" {{ old('bahasa', $book->bahasa) == 'Indonesia' ? 'selected' : '' }}>Indonesia</option>
                                    <option value="Inggris" {{ old('bahasa', $book->bahasa) == 'Inggris' ? 'selected' : '' }}>Inggris</option>
                                    <option value="Lainnya" {{ old('bahasa', $book->bahasa) == 'Lainnya' ? 'selected' : '' }}>Lainnya</option>
                                </select>
                            </div>
                            @error('bahasa')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-md-6">
                            <label for="edisi" class="form-label">Edisi / Cetakan</label>
                            <div class="input-group">
                                <span class="input-group-text"><i class="bi bi-bookmark-star"></i></span>
                                <input type="text" id="edisi" name="edisi"
                                       class="form-control @error('edisi') is-invalid @enderror"
                                       value="{{ old('edisi', $book->edisi) }}" maxlength="50" placeholder="Cetakan ke-1">
                            </div>
                            @error('edisi')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Input Harga Buku --}}
                        <div class="col-12">
                            <label for="hargaDisplay" class="form-label">
                                Harga Buku (Acuan Denda Hilang / Rusak) <span class="text-danger">*</span>
                            </label>
                            <div class="input-group">
                                <span class="input-group-text fw-semibold">Rp</span>
                                <input type="text" id="hargaDisplay" inputmode="numeric"
                                       class="form-control @error('harga') is-invalid @enderror"
                                       value="{{ $initialHarga !== null && $initialHarga !== '' ? number_format((float) $initialHarga, 0, ',', '.') : '' }}"
                                       placeholder="Contoh: 85.000" required>
                                <input type="hidden" name="harga" id="hargaInput" value="{{ $initialHarga }}">
                            </div>
                            <small class="text-muted d-block mt-1" style="font-size: 0.78rem;">
                                <i class="bi bi-cash-coin me-1 text-primary"></i>Digunakan otomatis untuk menghitung denda ganti rugi apabila buku hilang atau rusak saat pengembalian.
                            </small>
                            @error('harga')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>

                    {{-- Bagian 3: Penulis, Kategori & Sinopsis --}}
                    <div class="section-divider">
                        <i class="bi bi-tags me-2"></i> Klasifikasi &amp; Sinopsis
                    </div>

                    <div class="row g-3">
                        {{-- Interactive Pill Selector untuk Penulis --}}
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">
                                    Penulis <span class="text-danger">*</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary ms-1" id="authorCountBadge">0 dipilih</span>
                                </label>
                                <input type="text" class="form-control form-control-sm py-1" style="width: 150px;"
                                       id="searchAuthor" placeholder="Cari penulis..." autocomplete="off">
                            </div>
                            <div class="pill-selector-container" id="authorContainer">
                                @foreach ($authors as $author)
                                    <div class="d-inline-block pill-item" data-search="{{ mb_strtolower($author->nama_penulis) }}">
                                        <input type="checkbox" name="author_ids[]" value="{{ $author->id }}"
                                               id="author_{{ $author->id }}" class="pill-checkbox author-check"
                                               {{ in_array($author->id, $selectedAuthors) ? 'checked' : '' }}>
                                        <label for="author_{{ $author->id }}" class="pill-label">
                                            <i class="bi bi-person me-1"></i> {{ $author->nama_penulis }}
                                        </label>
                                    </div>
                                @endforeach
                                <div class="text-muted small text-center py-2 d-none empty-search-msg">Penulis tidak ditemukan.</div>
                            </div>
                            @error('author_ids')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        {{-- Interactive Pill Selector untuk Kategori --}}
                        <div class="col-md-6">
                            <div class="d-flex justify-content-between align-items-center mb-2">
                                <label class="form-label mb-0">
                                    Kategori <span class="text-danger">*</span>
                                    <span class="badge bg-primary bg-opacity-10 text-primary ms-1" id="categoryCountBadge">0 dipilih</span>
                                </label>
                                <input type="text" class="form-control form-control-sm py-1" style="width: 150px;"
                                       id="searchCategory" placeholder="Cari kategori..." autocomplete="off">
                            </div>
                            <div class="pill-selector-container" id="categoryContainer">
                                @foreach ($categories as $category)
                                    <div class="d-inline-block pill-item" data-search="{{ mb_strtolower($category->nama_kategori) }}">
                                        <input type="checkbox" name="category_ids[]" value="{{ $category->id }}"
                                               id="cat_{{ $category->id }}" class="pill-checkbox category-check"
                                               {{ in_array($category->id, $selectedCategories) ? 'checked' : '' }}>
                                        <label for="cat_{{ $category->id }}" class="pill-label">
                                            <i class="bi bi-bookmark me-1"></i> {{ $category->nama_kategori }}
                                        </label>
                                    </div>
                                @endforeach
                                <div class="text-muted small text-center py-2 d-none empty-search-msg">Kategori tidak ditemukan.</div>
                            </div>
                            @error('category_ids')
                                <div class="text-danger small mt-1">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="col-12">
                            <label for="description" class="form-label">Deskripsi / Sinopsis</label>
                            <textarea id="description" name="description" rows="4" class="form-control"
                                      placeholder="Tuliskan ringkasan singkat isi buku...">{{ old('description', $book->description) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        {{-- Kolom Kanan: Upload Cover & Tombol Simpan --}}
        <div class="col-lg-4 animate-section" style="animation-delay: 0.1s;">
            <div class="sticky-top" style="top: 5.25rem; z-index: 10;">
                <div class="formal-card mb-3">
                    <div class="formal-card-header d-flex align-items-center gap-2">
                        <span class="icon-box bg-info bg-opacity-10 text-info">
                            <i class="bi bi-image"></i>
                        </span>
                        <div>
                            <h6 class="mb-0 fw-bold text-dark">Sampul Buku (Cover)</h6>
                            <small class="text-muted">Opsional &bull; Maksimal 2MB</small>
                        </div>
                    </div>

                    <div class="card-body p-4">
                        <div class="cover-upload-box" id="dropzone">
                            <img id="coverPreview" class="cover-preview-img {{ $coverUrl ? '' : 'd-none' }}"
                                 src="{{ $coverUrl ?? '' }}"
                                 alt="Preview Cover"
                                 onerror="this.classList.add('d-none'); document.getElementById('uploadPlaceholder').classList.remove('d-none');">

                            <div class="text-center p-3 {{ $coverUrl ? 'd-none' : '' }}" id="uploadPlaceholder">
                                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-inline-flex p-3 mb-2">
                                    <i class="bi bi-cloud-arrow-up fs-3"></i>
                                </div>
                                <p class="fw-semibold mb-1 text-dark small">Klik atau tarik gambar ke sini</p>
                                <p class="text-muted small mb-0" style="font-size: 0.76rem;">Format JPG, PNG, atau WEBP (Maks. 2MB)</p>
                            </div>
                        </div>

                        <input type="file" name="cover_image" id="coverInput" class="d-none" accept="image/jpeg,image/png,image/webp">

                        <div id="coverSizeError" class="text-danger small mt-2 d-none">
                            <i class="bi bi-exclamation-circle-fill me-1"></i> Ukuran file gambar melebihi batas maksimal 2MB.
                        </div>

                        <button type="button" id="changeCoverBtn" class="btn btn-sm btn-outline-primary btn-smooth w-100 mt-2 {{ $coverUrl ? '' : 'd-none' }}">
                            <i class="bi bi-arrow-repeat me-1"></i> Ganti Gambar Sampul
                        </button>
                        @error('cover_image')
                            <div class="text-danger small mt-2">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                {{-- Card Aksi Simpan --}}
                <div class="formal-card">
                    <div class="card-body p-4">
                        <div class="d-grid gap-2">
                            <button type="submit" class="btn btn-primary btn-smooth py-2 fw-semibold shadow-sm" id="submitBtn">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                            </button>
                            <a href="{{ route('books.index') }}" class="btn btn-outline-secondary btn-smooth py-2">
                                Batal
                            </a>
                        </div>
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