@extends('layouts.app')

@section('title', 'Manajemen Berkas Digital')
@section('page-title', 'Manajemen Berkas Digital (E-Book)')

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
        padding: 1.15rem 1.35rem;
    }

    .icon-box {
        width: 40px;
        height: 40px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
        flex-shrink: 0;
    }

    /* Toolbar Kanan Header */
    .header-actions-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .berkas-search-form {
        display: flex;
        align-items: center;
    }

    /* Kotak Live Search Modern & Menyatu Utuh */
    .live-search-box {
        display: flex;
        align-items: center;
        width: 260px;
        height: 36px;
        background-color: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        padding: 0 0.65rem;
        gap: 0.45rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }

    .live-search-box:hover {
        border-color: #94a3b8;
    }

    .live-search-box:focus-within {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14);
    }

    .live-search-box .search-prefix {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        color: #64748b;
        font-size: 0.88rem;
        flex-shrink: 0;
        transition: color 0.2s ease;
    }

    .live-search-box:focus-within .search-prefix {
        color: var(--lib-secondary);
    }

    .live-search-box .search-field {
        flex: 1;
        min-width: 0;
        border: none !important;
        outline: none !important;
        box-shadow: none !important;
        background: transparent;
        font-size: 0.86rem;
        color: #1e293b;
        padding: 0;
    }

    .live-search-box .search-field::placeholder {
        color: #94a3b8;
    }

    .live-search-box .btn-clear-search {
        width: 22px;
        height: 22px;
        border: none;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.7rem;
        padding: 0;
        flex-shrink: 0;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .live-search-box .btn-clear-search:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }

    .header-divider {
        width: 1px;
        height: 24px;
        background-color: #cbd5e1;
        margin: 0 0.15rem;
    }

    .btn-upload-berkas {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    /* Indikator Loading Live Search */
    #berkasTableWrapper {
        transition: opacity 0.2s ease;
    }
    #berkasTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .berkas-search-form {
            flex: 1 1 260px;
        }
        .live-search-box {
            width: 100%;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .berkas-search-form,
        .btn-upload-berkas {
            width: 100%;
        }
    }

    /* Tabel Formal */
    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        font-weight: 700;
        padding: 0.9rem 1.25rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.95rem 1.25rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.9rem;
    }
    .table-formal tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    /* Pill Format File */
    .format-pill {
        padding: 0.3rem 0.7rem;
        border-radius: 0.5rem;
        font-size: 0.75rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .format-pdf {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .format-epub {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }
    .format-url {
        background-color: #ecfeff;
        color: #0e7490;
        border: 1px solid #a5f3fc;
    }
    .format-other {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
    }

    /* Switcher Mode Upload File vs Tautan URL */
    .source-switcher {
        display: grid;
        grid-template-columns: 1fr 1fr;
        gap: 0.45rem;
        background-color: #f1f5f9;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.35rem;
    }
    .source-switcher .btn-check + .btn {
        border: none;
        border-radius: 0.55rem;
        font-size: 0.84rem;
        font-weight: 600;
        color: #475569;
        padding: 0.48rem 0.75rem;
        transition: all 0.2s ease;
    }
    .source-switcher .btn-check:checked + .btn {
        background-color: #ffffff;
        color: var(--lib-secondary);
        box-shadow: 0 2px 6px rgba(15, 23, 42, 0.08);
    }

    /* Modal & Form */
    .modal-formal .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .modal-formal .form-control, .modal-formal .form-select {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .modal-formal .form-control:focus, .modal-formal .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .file-info-box {
        background-color: #f8fafc;
        border: 1px dashed #cbd5e1;
        border-radius: 0.65rem;
        padding: 0.65rem 0.9rem;
        font-size: 0.82rem;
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

    /* Penyesuaian khusus layar HP (< 768px) */
    @media (max-width: 767.98px) {
        .formal-card-header {
            padding: 1rem;
        }
        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem;
        }
        .format-pill-sm {
            padding: 0.15rem 0.45rem;
            font-size: 0.68rem;
            border-radius: 0.35rem;
        }
    }
</style>
@endpush

@section('content')
<div class="formal-card animate-section">
    {{-- Header Kartu & Live Search --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-danger bg-opacity-10 text-danger">
                <i class="bi bi-file-earmark-pdf-fill"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Berkas Digital (E-Book)</h6>
                <small class="text-muted" id="berkasTotalInfo">
                    Total tercatat: <strong>{{ $berkasList->total() }}</strong> salinan digital koleksi
                </small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('berkas-digital.index') }}" method="GET" id="berkasSearchForm" class="berkas-search-form">
                <div class="live-search-box">
                    <span class="search-prefix">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner" role="status"></span>
                    </span>
                    <input type="text" name="search" id="berkasSearchInput"
                           class="search-field"
                           placeholder="Ketik judul buku..."
                           value="{{ $search }}"
                           autocomplete="off">
                    <button type="button" id="btnClearSearch"
                            class="btn-clear-search {{ $search ? '' : 'd-none' }}"
                            title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </form>

            <span class="header-divider"></span>

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-upload-berkas fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#uploadBerkasModal">
                <i class="bi bi-cloud-upload-fill me-1"></i> Unggah Berkas Digital
            </button>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination (Diperbarui Otomatis Saat Pencarian) --}}
    <div id="berkasTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                        <th>Judul Buku</th>
                        <th class="d-none d-md-table-cell" style="width: 135px;">Jenis / Format</th>
                        <th class="d-none d-md-table-cell" style="width: 155px;">Ukuran / Sumber</th>
                        <th class="d-none d-lg-table-cell" style="width: 180px;">Tanggal Unggah</th>
                        <th class="text-end" style="width: 125px;">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($berkasList as $index => $berkas)
                        @php
                            $rawPath = \App\Http\Controllers\BerkasDigitalController::getRawPath($berkas);
                            $isUrl = \App\Http\Controllers\BerkasDigitalController::isExternalUrl($rawPath);
                            $cleanPath = (!$isUrl && $rawPath) ? preg_replace('#^(public/|storage/)#', '', ltrim($rawPath, '/\\')) : null;
                            $fileExists = $cleanPath && \Illuminate\Support\Facades\Storage::disk('public')->exists($cleanPath);
                            $accessUrl = $isUrl ? $rawPath : ($fileExists ? route('berkas-digital.download', $berkas->id) : '#');

                            $sizeBytes = (int) ($berkas->file_size ?? $berkas->ukuran_file ?? 0);
                            $formattedSize = $isUrl
                                ? 'Tautan URL'
                                : ($sizeBytes >= 1048576
                                    ? number_format($sizeBytes / 1048576, 2) . ' MB'
                                    : ($sizeBytes > 0 ? number_format($sizeBytes / 1024, 1) . ' KB' : '-'));

                            $fmt = strtoupper($berkas->file_format ?? $berkas->format_file ?? ($isUrl ? 'URL' : 'FILE'));
                            $fmtClass = $isUrl
                                ? 'format-url'
                                : ($fmt === 'PDF' ? 'format-pdf' : ($fmt === 'EPUB' ? 'format-epub' : 'format-other'));
                            $fmtIcon = $isUrl
                                ? 'bi-link-45deg'
                                : ($fmt === 'PDF' ? 'bi-file-earmark-pdf-fill' : 'bi-file-earmark-text-fill');
                        @endphp
                        <tr>
                            <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $berkasList->firstItem() + $index }}</td>
                            <td>
                                @if ($berkas->book)
                                    <a href="{{ route('books.show', $berkas->book->id) }}" class="fw-semibold text-dark text-decoration-none d-block">
                                        {{ $berkas->book->title }}
                                    </a>
                                @else
                                    <span class="fw-semibold text-muted d-block">-</span>
                                @endif

                                @if ($isUrl)
                                    <a href="{{ $rawPath }}" target="_blank" rel="noopener noreferrer"
                                       class="small text-primary text-decoration-none d-inline-block text-truncate mt-1" style="max-width: 300px;">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>{{ $rawPath }}
                                    </a>
                                @endif

                                {{-- Ringkasan Format, Ukuran & Tanggal khusus tampilan HP (< 768px) --}}
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                    <span class="format-pill format-pill-sm {{ $fmtClass }}">
                                        <i class="bi {{ $fmtIcon }}"></i> {{ $fmt }}
                                    </span>
                                    @if ($formattedSize !== '-')
                                        <small class="text-secondary fw-medium" style="font-size: 0.75rem;">{{ $formattedSize }}</small>
                                    @endif
                                    <small class="text-muted" style="font-size: 0.72rem;">
                                        &bull; {{ $berkas->created_at ? $berkas->created_at->format('d M Y') : '-' }}
                                    </small>
                                </div>
                            </td>
                            <td class="d-none d-md-table-cell">
                                <span class="format-pill {{ $fmtClass }}">
                                    <i class="bi {{ $fmtIcon }}"></i> {{ $fmt }}
                                </span>
                            </td>
                            <td class="small text-secondary fw-medium d-none d-md-table-cell">
                                {{ $formattedSize }}
                            </td>
                            <td class="text-muted small d-none d-lg-table-cell">
                                <i class="bi bi-calendar3 me-1"></i>
                                {{ $berkas->created_at ? $berkas->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                            <td class="text-end">
                                <div class="d-inline-flex flex-column flex-md-row gap-1">
                                    @if ($isUrl || $fileExists)
                                        <a href="{{ $accessUrl }}"
                                           @if ($isUrl) target="_blank" rel="noopener noreferrer" @endif
                                           class="btn btn-sm btn-outline-primary btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                           title="{{ $isUrl ? 'Buka Tautan URL E-Book' : 'Unduh E-Book' }}">
                                            <i class="bi {{ $isUrl ? 'bi-box-arrow-up-right' : 'bi-download' }}"></i>
                                            <span class="d-md-none" style="font-size: 0.75rem;">{{ $isUrl ? 'Buka' : 'Unduh' }}</span>
                                        </a>
                                    @else
                                        <button type="button" class="btn btn-sm btn-outline-secondary btn-smooth d-inline-flex align-items-center justify-content-center gap-1" disabled title="Berkas fisik tidak ditemukan di penyimpanan">
                                            <i class="bi bi-exclamation-circle"></i>
                                            <span class="d-md-none" style="font-size: 0.75rem;">Hilang</span>
                                        </button>
                                    @endif

                                    <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-trigger-delete d-inline-flex align-items-center justify-content-center gap-1"
                                            title="Hapus Berkas Digital"
                                            data-bs-toggle="modal" data-bs-target="#deleteBerkasModal"
                                            data-action="{{ route('berkas-digital.destroy', $berkas->id) }}"
                                            data-title="{{ $berkas->book->title ?? $fmt }}">
                                        <i class="bi bi-trash"></i>
                                        <span class="d-md-none" style="font-size: 0.75rem;">Hapus</span>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-file-earmark-x text-secondary fs-3"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Berkas Digital</div>
                                <small class="d-block mb-3">
                                    {{ $search ? 'Tidak ditemukan berkas digital untuk judul "' . $search . '".' : 'Belum ada file atau tautan E-Book yang ditambahkan ke sistem perpustakaan.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth px-3 btn-reset-live">
                                        Tampilkan Semua
                                    </button>
                                @else
                                    <button type="button" class="btn btn-primary btn-sm btn-smooth px-3"
                                            data-bs-toggle="modal" data-bs-target="#uploadBerkasModal">
                                        <i class="bi bi-cloud-upload-fill me-1"></i> Unggah Berkas Digital
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($berkasList->hasPages())
            <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
                <small class="text-muted">
                    Menampilkan {{ $berkasList->firstItem() }} - {{ $berkasList->lastItem() }} dari {{ $berkasList->total() }} berkas digital
                </small>
                <div>
                    {{ $berkasList->withQueryString()->links('pagination::bootstrap-5') }}
                </div>
            </div>
        @endif
    </div>
</div>

{{-- Modal Upload Berkas Digital (Tanpa Dropdown Format + Opsi File Bebas atau URL Eksternal) --}}
<div class="modal fade modal-formal" id="uploadBerkasModal" tabindex="-1" aria-hidden="true"
     data-has-error="{{ $errors->hasAny(['book_id', 'sumber_type', 'file_berkas', 'url_berkas']) ? '1' : '0' }}"
     data-open-book="{{ request()->filled('book_id') ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('berkas-digital.store') }}" method="POST" enctype="multipart/form-data" class="modal-content" id="uploadBerkasForm" novalidate>
            @csrf
            <div class="modal-header bg-primary text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-cloud-upload-fill me-2"></i>Unggah Berkas Digital (E-Book)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 bg-white">
                {{-- Pilih Koleksi Buku --}}
                <div class="mb-3">
                    <label for="uploadBookId" class="form-label small fw-semibold text-dark">
                        Pilih Koleksi Buku <span class="text-danger">*</span>
                    </label>
                    <select id="uploadBookId" name="book_id" class="form-select @error('book_id') is-invalid @enderror">
                        <option value="">-- Pilih Judul Buku --</option>
                        @foreach ($books as $b)
                            <option value="{{ $b->id }}" {{ (string) old('book_id', $selectedBookId ?? '') === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->title }}
                            </option>
                        @endforeach
                    </select>
                    @error('book_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                {{-- Pilih Metode: Unggah File atau Tautan URL --}}
                <div class="mb-3">
                    <label class="form-label small fw-semibold text-dark d-block">
                        Metode Unggah <span class="text-danger">*</span>
                    </label>
                    <div class="source-switcher">
                        <div>
                            <input type="radio" class="btn-check" name="sumber_type" id="sumberFileRadio" value="file"
                                   {{ old('sumber_type', 'file') === 'file' ? 'checked' : '' }}>
                            <label class="btn w-100" for="sumberFileRadio">
                                <i class="bi bi-file-earmark-arrow-up me-1"></i> Unggah File
                            </label>
                        </div>
                        <div>
                            <input type="radio" class="btn-check" name="sumber_type" id="sumberUrlRadio" value="url"
                                   {{ old('sumber_type') === 'url' ? 'checked' : '' }}>
                            <label class="btn w-100" for="sumberUrlRadio">
                                <i class="bi bi-link-45deg me-1"></i> Tautan URL
                            </label>
                        </div>
                    </div>
                </div>

                {{-- Panel Upload File (Semua Jenis File Diterima, Format Terdeteksi Otomatis) --}}
                <div id="panelUploadFile">
                    <div class="mb-2">
                        <label for="fileBerkasInput" class="form-label small fw-semibold text-dark">
                            Pilih Berkas E-Book <span class="text-danger">*</span>
                        </label>
                        <input type="file" id="fileBerkasInput" name="file_berkas" class="form-control @error('file_berkas') is-invalid @enderror">
                        <div class="form-text small">
                            Bebas jenis file apa saja (format otomatis terdeteksi). Jika ukuran file besar melebihi batas server, silakan pilih tab <strong>Tautan URL</strong>.
                        </div>
                        @error('file_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div id="selectedFilePreview" class="file-info-box d-none mt-2">
                        <div class="d-flex justify-content-between align-items-center">
                            <span class="text-dark fw-semibold text-truncate" style="max-width: 72%;" id="selectedFileName">-</span>
                            <span class="badge bg-primary" id="selectedFileSize">-</span>
                        </div>
                    </div>
                </div>

                {{-- Panel Tautan URL Eksternal --}}
                <div id="panelUploadUrl" class="d-none">
                    <label for="urlBerkasInput" class="form-label small fw-semibold text-dark">
                        Tautan URL Berkas Digital <span class="text-danger">*</span>
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-primary"><i class="bi bi-globe2"></i></span>
                        <input type="url" id="urlBerkasInput" name="url_berkas"
                               class="form-control @error('url_berkas') is-invalid @enderror"
                               value="{{ old('url_berkas') }}"
                               placeholder="https://drive.google.com/file/d/...">
                        @error('url_berkas')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                    <div class="form-text small">
                        Masukkan tautan publik (Google Drive, OneDrive, Dropbox, atau URL dokumen langsung) untuk file berukuran besar.
                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold shadow-sm" id="uploadSubmitBtn">
                    <i class="bi bi-upload me-1"></i> Simpan Berkas
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Modal Konfirmasi Hapus Mandiri (Anti-404 dengan Method DELETE) --}}
<div class="modal fade modal-formal" id="deleteBerkasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form id="deleteBerkasForm" method="POST" class="modal-content">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center bg-white">
                <div class="bg-danger bg-opacity-10 text-danger rounded-circle d-inline-flex p-3 mb-3">
                    <i class="bi bi-trash3-fill fs-3"></i>
                </div>
                <p class="mb-1 fw-semibold text-dark">Hapus berkas digital ini?</p>
                <p class="small text-muted mb-0" id="deleteBerkasTargetName">-</p>
            </div>
            <div class="modal-footer bg-light border-top-0 justify-content-center gap-2 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger btn-smooth px-3 fw-semibold" id="confirmDeleteBtn">
                    Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        const sumberFileRadio = document.getElementById('sumberFileRadio');
        const sumberUrlRadio = document.getElementById('sumberUrlRadio');
        const panelUploadFile = document.getElementById('panelUploadFile');
        const panelUploadUrl = document.getElementById('panelUploadUrl');
        const fileInput = document.getElementById('fileBerkasInput');
        const previewBox = document.getElementById('selectedFilePreview');
        const previewName = document.getElementById('selectedFileName');
        const previewSize = document.getElementById('selectedFileSize');
        const uploadForm = document.getElementById('uploadBerkasForm');
        const uploadBtn = document.getElementById('uploadSubmitBtn');

        // 1. Toggle Panel Unggah File vs Tautan URL
        function toggleSourcePanels() {
            const isUrl = sumberUrlRadio && sumberUrlRadio.checked;
            if (panelUploadFile && panelUploadUrl) {
                panelUploadFile.classList.toggle('d-none', isUrl);
                panelUploadUrl.classList.toggle('d-none', !isUrl);
            }
        }

        if (sumberFileRadio && sumberUrlRadio) {
            sumberFileRadio.addEventListener('change', toggleSourcePanels);
            sumberUrlRadio.addEventListener('change', toggleSourcePanels);
            toggleSourcePanels();
        }

        // 2. Pratinjau Nama & Ukuran File
        if (fileInput) {
            fileInput.addEventListener('change', function () {
                const file = this.files[0];
                if (!file) {
                    previewBox.classList.add('d-none');
                    return;
                }

                previewName.textContent = file.name;
                const sizeMB = file.size / (1024 * 1024);
                const ext = file.name.includes('.') ? file.name.split('.').pop().toUpperCase() : 'FILE';
                const sizeText = sizeMB >= 1
                    ? sizeMB.toFixed(2) + ' MB'
                    : (file.size / 1024).toFixed(1) + ' KB';

                previewSize.textContent = ext + ' • ' + sizeText;
                previewBox.classList.remove('d-none');
            });
        }

        // 3. Loading State saat Menyimpan
        if (uploadForm && uploadBtn) {
            uploadForm.addEventListener('submit', function () {
                uploadBtn.disabled = true;
                uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
            });
        }

        // 4. Buka kembali modal jika terdapat error validasi atau datang dari tombol detail buku (?book_id=...)
        const uploadModalEl = document.getElementById('uploadBerkasModal');
        if (uploadModalEl && (uploadModalEl.getAttribute('data-has-error') === '1' || uploadModalEl.getAttribute('data-open-book') === '1')) {
            new bootstrap.Modal(uploadModalEl).show();
        }

        // 5. Handler Modal Hapus Mandiri (Event Delegation agar tetap aktif setelah Live Search)
        const deleteForm = document.getElementById('deleteBerkasForm');
        const deleteTargetName = document.getElementById('deleteBerkasTargetName');
        const confirmDeleteBtn = document.getElementById('confirmDeleteBtn');

        document.addEventListener('click', function (e) {
            const triggerBtn = e.target.closest('.btn-trigger-delete');
            if (triggerBtn) {
                const actionUrl = triggerBtn.getAttribute('data-action');
                const title = triggerBtn.getAttribute('data-title');
                if (deleteForm && actionUrl) {
                    deleteForm.setAttribute('action', actionUrl);
                }
                if (deleteTargetName) {
                    deleteTargetName.textContent = '"' + title + '" akan dihapus permanen.';
                }
            }
        });

        if (deleteForm && confirmDeleteBtn) {
            deleteForm.addEventListener('submit', function () {
                confirmDeleteBtn.disabled = true;
                confirmDeleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menghapus...';
            });
        }

        // 6. Live Search & AJAX Pagination
        const searchForm = document.getElementById('berkasSearchForm');
        const searchInput = document.getElementById('berkasSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const tableWrapper = document.getElementById('berkasTableWrapper');
        const totalInfo = document.getElementById('berkasTotalInfo');
        const searchIcon = document.getElementById('searchIcon');
        const searchSpinner = document.getElementById('searchSpinner');

        let debounceTimer = null;
        let currentController = null;

        function setLoading(loading) {
            if (loading) {
                tableWrapper.classList.add('is-loading');
                searchIcon.classList.add('d-none');
                searchSpinner.classList.remove('d-none');
            } else {
                tableWrapper.classList.remove('is-loading');
                searchIcon.classList.remove('d-none');
                searchSpinner.classList.add('d-none');
            }
        }

        function fetchBerkas(url) {
            if (currentController) {
                currentController.abort();
            }
            currentController = new AbortController();
            setLoading(true);

            fetch(url, {
                signal: currentController.signal,
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(function (response) {
                return response.text();
            })
            .then(function (html) {
                const parser = new DOMParser();
                const doc = parser.parseFromString(html, 'text/html');

                const newTableWrapper = doc.getElementById('berkasTableWrapper');
                const newTotalInfo = doc.getElementById('berkasTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                window.history.replaceState({}, '', url);
            })
            .catch(function (err) {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat hasil pencarian berkas digital:', err);
                }
            })
            .finally(function () {
                setLoading(false);
            });
        }

        function triggerLiveSearch() {
            const keyword = searchInput ? searchInput.value.trim() : '';
            if (btnClear) {
                btnClear.classList.toggle('d-none', keyword === '');
            }

            const baseUrl = searchForm.getAttribute('action');
            const url = new URL(baseUrl, window.location.origin);
            if (keyword !== '') {
                url.searchParams.set('search', keyword);
            }
            fetchBerkas(url.toString());
        }

        if (searchInput && searchForm) {
            searchInput.addEventListener('input', function () {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(triggerLiveSearch, 350);
            });

            searchForm.addEventListener('submit', function (e) {
                e.preventDefault();
                clearTimeout(debounceTimer);
                triggerLiveSearch();
            });
        }

        if (btnClear) {
            btnClear.addEventListener('click', function () {
                searchInput.value = '';
                searchInput.focus();
                triggerLiveSearch();
            });
        }

        document.addEventListener('click', function (e) {
            const pageLink = e.target.closest('#berkasTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchBerkas(pageLink.getAttribute('href'));
                return;
            }

            if (e.target.closest('.btn-reset-live')) {
                searchInput.value = '';
                searchInput.focus();
                triggerLiveSearch();
            }
        });
    });
</script>
@endpush