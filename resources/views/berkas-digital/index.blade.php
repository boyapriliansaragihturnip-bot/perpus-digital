@extends('layouts.app')

@section('title', 'Manajemen Berkas Digital')
@section('page-title', 'Manajemen Berkas Digital (E-Book)')
@section('page-icon', 'bi-file-earmark-pdf-fill')

@push('styles')
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<link href="https://cdn.jsdelivr.net/npm/select2-bootstrap-5-theme@1.3.0/dist/select2-bootstrap-5-theme.min.css" rel="stylesheet" />
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
        --smooth-transition: all 0.22s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .berkas-card {
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.15rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 20px -4px rgba(15, 23, 42, 0.05);
        overflow: hidden;
    }

    .berkas-card-header {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.15rem 1.35rem;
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

    .header-actions-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .berkas-search-form {
        display: flex;
        align-items: center;
    }

    .live-search-box {
        display: flex;
        align-items: center;
        width: 265px;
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
        font-size: 0.86rem;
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
        font-size: 0.84rem;
        color: #1e293b;
        padding: 0;
    }

    .live-search-box .search-field::placeholder {
        color: #94a3b8;
    }

    .live-search-box .btn-clear-search {
        width: 20px;
        height: 20px;
        border: none;
        border-radius: 50%;
        background-color: #f1f5f9;
        color: #64748b;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0.68rem;
        padding: 0;
        flex-shrink: 0;
        cursor: pointer;
        transition: background-color 0.2s ease, color 0.2s ease;
    }

    .live-search-box .btn-clear-search:hover {
        background-color: #e2e8f0;
        color: #0f172a;
    }

    .btn-ui {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 0.45rem;
        height: 36px;
        padding: 0 1rem;
        border-radius: 0.65rem;
        font-size: 0.83rem;
        font-weight: 600;
        transition: var(--smooth-transition);
        text-decoration: none;
        border: 1px solid transparent;
        cursor: pointer;
        white-space: nowrap;
    }

    .btn-ui:hover:not(:disabled) {
        transform: translateY(-1px);
    }

    .btn-ui-back {
        background-color: #ffffff;
        color: #334155;
        border-color: #cbd5e1;
    }
    .btn-ui-back:hover {
        background-color: #f8fafc;
        color: #0f172a;
        border-color: #94a3b8;
    }

    .btn-ui-primary {
        background: linear-gradient(135deg, #2563eb 0%, #1d4ed8 100%);
        color: #ffffff;
        border-color: #1d4ed8;
        box-shadow: 0 4px 12px -2px rgba(37, 99, 235, 0.32);
    }
    .btn-ui-primary:hover:not(:disabled) {
        background: linear-gradient(135deg, #1d4ed8 0%, #1e40af 100%);
        color: #ffffff;
    }

    .btn-ui-soft {
        background-color: #eff6ff;
        color: #1d4ed8;
        border-color: #bfdbfe;
    }
    .btn-ui-soft:hover {
        background-color: #2563eb;
        color: #ffffff;
    }

    #berkasTableWrapper {
        transition: opacity 0.2s ease;
    }
    #berkasTableWrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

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
    .table-formal tbody tr {
        transition: background-color 0.2s ease;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    .isbn-tail-badge {
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.72rem;
        font-weight: 700;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.14rem 0.5rem;
        border-radius: 0.45rem;
        display: inline-flex;
        align-items: center;
        gap: 0.25rem;
    }

    .format-pill {
        padding: 0.28rem 0.68rem;
        border-radius: 0.5rem;
        font-size: 0.74rem;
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

    .table-action-dock {
        display: inline-flex;
        align-items: center;
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.6rem;
        padding: 2px;
        gap: 2px;
    }

    .table-action-dock .tbl-btn {
        width: 32px;
        height: 32px;
        border-radius: 0.45rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        border: none;
        background: transparent;
        font-size: 0.9rem;
        transition: var(--smooth-transition);
        cursor: pointer;
        text-decoration: none;
    }

    .table-action-dock .tbl-btn-open {
        color: #2563eb;
    }
    .table-action-dock .tbl-btn-open:hover {
        background-color: #dbeafe;
        color: #1d4ed8;
    }

    .table-action-dock .tbl-btn-delete {
        color: #dc2626;
    }
    .table-action-dock .tbl-btn-delete:hover {
        background-color: #fee2e2;
        color: #b91c1c;
    }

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

    .file-dropzone {
        border: 2px dashed #cbd5e1;
        border-radius: 0.85rem;
        background: linear-gradient(180deg, #f8fafc 0%, #f1f5f9 100%);
        padding: 1.25rem 1rem;
        text-align: center;
        cursor: pointer;
        transition: var(--smooth-transition);
    }
    .file-dropzone:hover,
    .file-dropzone.dragover {
        border-color: var(--lib-secondary);
        background: #eff6ff;
    }

    .file-info-box {
        background-color: #f8fafc;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        padding: 0.65rem 0.9rem;
        font-size: 0.82rem;
    }

    .select2-container--bootstrap-5 .select2-selection {
        border-color: #cbd5e1 !important;
        border-radius: 0.65rem !important;
        min-height: 40px !important;
        padding: 0.38rem 0.8rem !important;
        font-size: 0.88rem !important;
        display: flex !important;
        align-items: center !important;
    }
    .select2-container--bootstrap-5.select2-container--focus .select2-selection,
    .select2-container--bootstrap-5.select2-container--open .select2-selection {
        border-color: var(--lib-secondary) !important;
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.14) !important;
    }
    .select2-container--bootstrap-5 .select2-dropdown {
        border-color: #cbd5e1 !important;
        border-radius: 0.75rem !important;
        box-shadow: 0 12px 28px -6px rgba(15, 23, 42, 0.16) !important;
        z-index: 1065;
    }
    .is-invalid + .select2-container--bootstrap-5 .select2-selection {
        border-color: #dc3545 !important;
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
    }

    @media (max-width: 575.98px) {
        .berkas-search-form,
        .btn-upload-berkas {
            width: 100%;
        }
    }
</style>
@endpush

@section('content')
@php
    // Helper fallback jika $bookIdentifierMap belum dikirim dari controller
    $resolveBookTag = function ($book) use ($bookIdentifierMap) {
        if (!$book) {
            return null;
        }
        if (isset($bookIdentifierMap[$book->id])) {
            return $bookIdentifierMap[$book->id];
        }
        $isbnDigits = preg_replace('/\D/', '', (string) ($book->isbn ?? ''));
        $suffix3 = \App\Http\Controllers\ExemplarBookController::resolveBookSuffix3($book);

        return $isbnDigits !== '' ? 'ISBN ...' . $suffix3 : 'KODE #' . $suffix3;
    };
@endphp

<div class="berkas-card">
    {{-- Header Kartu & Live Search --}}
    <div class="berkas-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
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
                           placeholder="Cari judul buku / ISBN..."
                           value="{{ $search }}"
                           autocomplete="off">
                    <button type="button" id="btnClearSearch"
                            class="btn-clear-search {{ $search ? '' : 'd-none' }}"
                            title="Hapus Pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </form>

            <button type="button" class="btn-ui btn-ui-primary btn-upload-berkas"
                    data-bs-toggle="modal" data-bs-target="#uploadBerkasModal">
                <i class="bi bi-cloud-upload-fill"></i>
                <span>Unggah Berkas Digital</span>
            </button>
        </div>
    </div>

    {{-- Kontainer Tabel & Pagination --}}
    <div id="berkasTableWrapper">
        <div class="table-responsive">
            <table class="table table-formal align-middle mb-0">
                <thead>
                    <tr>
                        <th class="d-none d-sm-table-cell" style="width: 60px;">No</th>
                        <th>Judul Buku &amp; Kode Identitas</th>
                        <th class="d-none d-md-table-cell" style="width: 135px;">Jenis / Format</th>
                        <th class="d-none d-md-table-cell" style="width: 145px;">Ukuran / Sumber</th>
                        <th class="d-none d-lg-table-cell" style="width: 175px;">Tanggal Unggah</th>
                        <th class="text-end" style="width: 110px;">Aksi</th>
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

                            $bookTagLabel = $resolveBookTag($berkas->book);
                        @endphp
                        <tr>
                            <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $berkasList->firstItem() + $index }}</td>
                            <td>
                                @if ($berkas->book)
                                    <div class="d-flex flex-wrap align-items-center gap-2">
                                        <a href="{{ route('books.show', $berkas->book->id) }}" class="fw-semibold text-dark text-decoration-none">
                                            {{ $berkas->book->title }}
                                        </a>
                                        <span class="isbn-tail-badge" title="{{ $berkas->book->isbn ? '3 Angka Terakhir ISBN: ' . $berkas->book->isbn : 'Kode Acak Unik Buku' }}">
                                            <i class="bi bi-upc-scan text-primary"></i>
                                            {{ $bookTagLabel }}
                                        </span>
                                    </div>
                                @else
                                    <span class="fw-semibold text-muted d-block">-</span>
                                @endif

                                @if ($isUrl)
                                    <a href="{{ $rawPath }}" target="_blank" rel="noopener noreferrer"
                                       class="small text-primary text-decoration-none d-inline-block text-truncate mt-1" style="max-width: 340px;">
                                        <i class="bi bi-box-arrow-up-right me-1"></i>{{ $rawPath }}
                                    </a>
                                @endif

                                {{-- Ringkasan Mobile --}}
                                <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                    <span class="format-pill {{ $fmtClass }}">
                                        <i class="bi {{ $fmtIcon }}"></i> {{ $fmt }}
                                    </span>
                                    @if ($formattedSize !== '-')
                                        <small class="text-secondary fw-medium" style="font-size: 0.75rem;">{{ $formattedSize }}</small>
                                    @endif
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
                                <div class="table-action-dock">
                                    @if ($isUrl || $fileExists)
                                        <a href="{{ $accessUrl }}"
                                           @if ($isUrl) target="_blank" rel="noopener noreferrer" @endif
                                           class="tbl-btn tbl-btn-open"
                                           title="{{ $isUrl ? 'Buka Tautan URL E-Book' : 'Unduh E-Book' }}">
                                            <i class="bi {{ $isUrl ? 'bi-box-arrow-up-right' : 'bi-download' }}"></i>
                                        </a>
                                    @else
                                        <button type="button" class="tbl-btn text-muted" disabled title="Berkas fisik tidak ditemukan di penyimpanan">
                                            <i class="bi bi-exclamation-circle"></i>
                                        </button>
                                    @endif

                                    <button type="button" class="tbl-btn tbl-btn-delete btn-trigger-delete"
                                            title="Hapus Berkas Digital"
                                            data-bs-toggle="modal" data-bs-target="#deleteBerkasModal"
                                            data-action="{{ route('berkas-digital.destroy', $berkas->id) }}"
                                            data-title="{{ $berkas->book ? ($berkas->book->title . ' (' . $bookTagLabel . ')') : $fmt }}">
                                        <i class="bi bi-trash"></i>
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
                                    {{ $search ? 'Tidak ditemukan berkas digital untuk pencarian "' . $search . '".' : 'Belum ada file atau tautan E-Book yang ditambahkan ke sistem perpustakaan.' }}
                                </small>
                                @if ($search)
                                    <button type="button" class="btn-ui btn-ui-soft btn-reset-live">
                                        <i class="bi bi-arrow-counterclockwise"></i>
                                        <span>Tampilkan Semua</span>
                                    </button>
                                @else
                                    <button type="button" class="btn-ui btn-ui-primary"
                                            data-bs-toggle="modal" data-bs-target="#uploadBerkasModal">
                                        <i class="bi bi-cloud-upload-fill"></i>
                                        <span>Unggah Berkas Digital</span>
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

{{-- =========================================================================
     MODAL UNGGAH BERKAS DIGITAL
     ========================================================================= --}}
<div class="modal fade" id="uploadBerkasModal" tabindex="-1" aria-hidden="true"
     data-has-error="{{ $errors->hasAny(['book_id', 'sumber_type', 'file_berkas', 'url_berkas']) ? '1' : '0' }}"
     data-open-book="{{ request()->filled('book_id') ? '1' : '0' }}">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('berkas-digital.store') }}" method="POST" enctype="multipart/form-data"
              class="modal-content border-0 shadow-lg rounded-4 overflow-hidden" id="uploadBerkasForm" novalidate>
            @csrf
            <div class="modal-header text-white py-3" style="background: linear-gradient(135deg, #1d4ed8 0%, #2563eb 100%);">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-cloud-upload-fill me-2"></i>Unggah Berkas Digital (E-Book)
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <div class="modal-body p-4 bg-white">
                <div class="mb-3">
                    <label for="uploadBookId" class="form-label small fw-semibold text-dark">
                        Pilih Koleksi Buku <span class="text-danger">*</span>
                    </label>
                    <select id="uploadBookId" name="book_id"
                            class="form-select select2-book-isbn @error('book_id') is-invalid @enderror">
                        <option value="">-- Pilih Judul Buku --</option>
                        @foreach ($books as $b)
                            @php
                                $tagLabel = $resolveBookTag($b);
                            @endphp
                            <option value="{{ $b->id }}"
                                    data-isbn-tail="{{ $tagLabel }}"
                                    {{ (string) old('book_id', $selectedBookId ?? '') === (string) $b->id ? 'selected' : '' }}>
                                {{ $b->title }} ({{ $tagLabel }})
                            </option>
                        @endforeach
                    </select>
                    <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                        Buku dibedakan dengan <strong>3 angka terakhir ISBN</strong> (atau <strong>3 digit kode acak unik</strong> jika tanpa ISBN).
                    </small>
                    @error('book_id')
                        <div class="invalid-feedback d-block">{{ $message }}</div>
                    @enderror
                </div>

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

                <div id="panelUploadFile">
                    <label for="fileBerkasInput" class="form-label small fw-semibold text-dark">
                        Pilih Berkas E-Book <span class="text-danger">*</span>
                    </label>

                    <input type="file" id="fileBerkasInput" name="file_berkas"
                           class="d-none @error('file_berkas') is-invalid @enderror">

                    <div class="file-dropzone" id="berkasDropzone">
                        <div class="bg-primary bg-opacity-10 text-primary d-inline-flex p-2 rounded-circle mb-2">
                            <i class="bi bi-cloud-arrow-up-fill fs-4"></i>
                        </div>
                        <div class="fw-semibold text-dark small mb-1">Klik atau seret berkas E-Book ke sini</div>
                        <small class="text-muted d-block" style="font-size: 0.75rem;">
                            Mendukung PDF, EPUB, atau format dokumen lainnya (format terdeteksi otomatis)
                        </small>
                    </div>

                    @error('file_berkas')
                        <div class="text-danger small mt-1">{{ $message }}</div>
                    @enderror

                    <div id="selectedFilePreview" class="file-info-box d-none mt-2">
                        <div class="d-flex justify-content-between align-items-center gap-2">
                            <div class="d-flex align-items-center gap-2 min-w-0">
                                <i class="bi bi-file-earmark-check-fill text-primary fs-5"></i>
                                <span class="text-dark fw-semibold text-truncate" id="selectedFileName">-</span>
                            </div>
                            <span class="badge bg-primary flex-shrink-0" id="selectedFileSize">-</span>
                        </div>
                    </div>
                </div>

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

            <div class="modal-footer bg-light border-top-0 px-4 py-3 gap-2">
                <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn-ui btn-ui-primary" id="uploadSubmitBtn">
                    <i class="bi bi-upload"></i>
                    <span>Simpan Berkas</span>
                </button>
            </div>
        </form>
    </div>
</div>

{{-- =========================================================================
     MODAL KONFIRMASI HAPUS BERKAS DIGITAL
     ========================================================================= --}}
<div class="modal fade" id="deleteBerkasModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-sm">
        <form id="deleteBerkasForm" method="POST" class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            @csrf
            @method('DELETE')
            <div class="modal-header bg-danger text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i>Konfirmasi Hapus
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4 text-center bg-white">
                <p class="text-muted small mb-2">Apakah Anda yakin ingin menghapus berkas digital berikut?</p>
                <div class="p-2 bg-light rounded-3 border fw-bold text-dark small" id="deleteBerkasTargetName">-</div>
            </div>
            <div class="modal-footer bg-light border-top-0 justify-content-center gap-2 py-3">
                <button type="button" class="btn-ui btn-ui-back" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-danger px-3 fw-semibold"
                        style="height: 36px; border-radius: 0.65rem; font-size: 0.83rem;" id="confirmDeleteBtn">
                    <i class="bi bi-trash me-1"></i> Ya, Hapus
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    document.addEventListener('DOMContentLoaded', function () {
        if (window.jQuery && $.fn.select2) {
            function formatBookOption(state) {
                if (!state.id) {
                    return state.text;
                }
                const $el = $(state.element);
                const isbnTail = $el.data('isbn-tail') || 'KODE #000';
                const rawTitle = state.text.replace(/\s*\((ISBN \.\.\.\d+|KODE #\d+|Tanpa ISBN)\)\s*$/i, '');

                return $(
                    '<div class="d-flex justify-content-between align-items-center gap-2 py-1">' +
                        '<span class="text-truncate fw-medium">' + $('<div>').text(rawTitle).html() + '</span>' +
                        '<span class="badge bg-light text-dark border font-monospace flex-shrink-0" style="font-size: 0.72rem;">' +
                            $('<div>').text(isbnTail).html() +
                        '</span>' +
                    '</div>'
                );
            }

            $('#uploadBookId').select2({
                theme: 'bootstrap-5',
                width: '100%',
                dropdownParent: $('#uploadBerkasModal'),
                placeholder: '-- Pilih atau cari judul buku / kode --',
                allowClear: true,
                templateResult: formatBookOption,
                templateSelection: formatBookOption,
                language: {
                    noResults: function () {
                        return 'Judul buku atau kode tidak ditemukan';
                    }
                }
            });

            $('#uploadBookId').on('select2:open', function () {
                setTimeout(function () {
                    const searchField = document.querySelector('.select2-container--open .select2-search__field');
                    if (searchField) searchField.focus();
                }, 10);
            });
        }

        const sumberFileRadio = document.getElementById('sumberFileRadio');
        const sumberUrlRadio = document.getElementById('sumberUrlRadio');
        const panelUploadFile = document.getElementById('panelUploadFile');
        const panelUploadUrl = document.getElementById('panelUploadUrl');
        const fileInput = document.getElementById('fileBerkasInput');
        const berkasDropzone = document.getElementById('berkasDropzone');
        const previewBox = document.getElementById('selectedFilePreview');
        const previewName = document.getElementById('selectedFileName');
        const previewSize = document.getElementById('selectedFileSize');
        const uploadForm = document.getElementById('uploadBerkasForm');
        const uploadBtn = document.getElementById('uploadSubmitBtn');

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

        function updateFilePreview(file) {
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
        }

        if (berkasDropzone && fileInput) {
            berkasDropzone.addEventListener('click', () => fileInput.click());

            ['dragenter', 'dragover'].forEach(evt => {
                berkasDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    berkasDropzone.classList.add('dragover');
                });
            });

            ['dragleave', 'drop'].forEach(evt => {
                berkasDropzone.addEventListener(evt, (e) => {
                    e.preventDefault();
                    berkasDropzone.classList.remove('dragover');
                });
            });

            berkasDropzone.addEventListener('drop', (e) => {
                if (e.dataTransfer.files && e.dataTransfer.files.length) {
                    const file = e.dataTransfer.files[0];
                    try {
                        const dt = new DataTransfer();
                        dt.items.add(file);
                        fileInput.files = dt.files;
                    } catch (err) {
                        fileInput.files = e.dataTransfer.files;
                    }
                    updateFilePreview(file);
                }
            });

            fileInput.addEventListener('change', function () {
                updateFilePreview(this.files[0]);
            });
        }

        if (uploadForm && uploadBtn) {
            uploadForm.addEventListener('submit', function () {
                uploadBtn.disabled = true;
                uploadBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Menyimpan...';
            });
        }

        const uploadModalEl = document.getElementById('uploadBerkasModal');
        if (uploadModalEl && (uploadModalEl.getAttribute('data-has-error') === '1' || uploadModalEl.getAttribute('data-open-book') === '1')) {
            new bootstrap.Modal(uploadModalEl).show();
        }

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
                    deleteTargetName.textContent = title || '-';
                }
            }
        });

        if (deleteForm && confirmDeleteBtn) {
            deleteForm.addEventListener('submit', function () {
                confirmDeleteBtn.disabled = true;
                confirmDeleteBtn.innerHTML = '<span class="spinner-border spinner-border-sm me-1"></span> Menghapus...';
            });
        }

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