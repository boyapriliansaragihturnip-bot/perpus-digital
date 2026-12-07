@extends('layouts.app')

@section('title', 'Manajemen Rak Buku')
@section('page-title', 'Manajemen Rak Penyimpanan Buku')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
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

    /* Toolbar Kanan Header (Desktop Sejajar 1 Baris, HP Stack Rapi) */
    .header-actions-toolbar {
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }

    .rak-search-form {
        display: flex;
        align-items: center;
        gap: 0.45rem;
    }

    .rak-search-input-group {
        width: 250px;
    }

    .search-group .form-control {
        border-color: #cbd5e1;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .search-group .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
        z-index: 2;
    }

    .header-divider {
        width: 1px;
        height: 24px;
        background-color: #cbd5e1;
        margin: 0 0.15rem;
    }

    .btn-add-rak {
        white-space: nowrap;
        padding: 0.45rem 1rem;
    }

    @media (max-width: 991.98px) {
        .header-actions-toolbar {
            width: 100%;
            flex-wrap: wrap;
        }
        .rak-search-form {
            flex: 1 1 260px;
        }
        .rak-search-input-group {
            width: auto;
            flex: 1;
        }
        .header-divider {
            display: none;
        }
    }

    @media (max-width: 575.98px) {
        .rak-search-form,
        .btn-add-rak {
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
        transition: background-color 0.18s ease;
    }
    .table-formal tbody tr:hover {
        background-color: #f8fafc;
    }
    .table-formal tbody tr:last-child td {
        border-bottom: none;
    }

    /* Badge Kode Rak & Eksemplar */
    .rak-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #0f172a;
        color: #ffffff;
        padding: 0.32rem 0.65rem;
        border-radius: 0.45rem;
        font-size: 0.8rem;
        font-weight: 600;
        letter-spacing: 0.4px;
        display: inline-block;
    }

    .exemplar-pill {
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.3rem 0.7rem;
        border-radius: 2rem;
        font-size: 0.78rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }

    /* Tombol Smooth */
    .btn-smooth {
        border-radius: 0.6rem;
        transition: background-color 0.2s ease, border-color 0.2s ease, color 0.2s ease, transform 0.2s ease;
        font-weight: 500;
    }
    .btn-smooth:hover {
        transform: translateY(-1px);
    }

    /* Modal Formal */
    .modal-content-formal {
        border-radius: 1rem;
        overflow: hidden;
    }
    .modal-header-formal {
        background: linear-gradient(135deg, #0f172a 0%, #1e3a8a 100%);
    }
    .modal-content-formal .form-control {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: border-color 0.2s ease, box-shadow 0.2s ease;
    }
    .modal-content-formal .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Animasi Masuk Ringan (Fade-in saja tanpa pergeseran fisik) */
    @keyframes fadeInSoft {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    .animate-section {
        animation: fadeInSoft 0.25s ease forwards;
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
        .rak-code-badge-sm {
            padding: 0.16rem 0.45rem;
            font-size: 0.72rem;
            border-radius: 0.35rem;
        }
        .exemplar-pill-sm {
            padding: 0.16rem 0.5rem;
            font-size: 0.72rem;
        }
    }
</style>
@endpush

@section('content')
<div class="formal-card animate-section">
    {{-- Header Kartu --}}
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-bookshelf"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Rak Penyimpanan Buku</h6>
                <small class="text-muted">Total terdaftar: <strong>{{ $raks->total() }}</strong> unit rak</small>
            </div>
        </div>

        <div class="header-actions-toolbar">
            <form action="{{ route('rak.index') }}" method="GET" class="rak-search-form search-group">
                <div class="input-group input-group-sm rak-search-input-group">
                    <span class="input-group-text bg-white border-end-0 text-muted" style="border-radius: 0.6rem 0 0 0.6rem;">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" name="search" class="form-control border-start-0 ps-1"
                           placeholder="Cari kode, nama rak, lokasi..." value="{{ $search }}"
                           style="border-radius: 0 0.6rem 0.6rem 0;">
                </div>

                <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white">Cari</button>
                @if ($search)
                    <a href="{{ route('rak.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Pencarian">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </form>

            <span class="header-divider"></span>

            <button type="button" class="btn btn-primary btn-sm btn-smooth btn-add-rak fw-semibold shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#addRakModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Rak Buku
            </button>
        </div>
    </div>

    {{-- Tabel Data Rak --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th class="d-none d-sm-table-cell" style="width: 65px;">No</th>
                    <th class="d-none d-md-table-cell" style="width: 140px;">Kode Rak</th>
                    <th>Nama Rak</th>
                    <th class="d-none d-md-table-cell">Lokasi Fisik</th>
                    <th class="d-none d-lg-table-cell">Kapasitas Terisi</th>
                    <th class="d-none d-xl-table-cell">Keterangan</th>
                    <th class="text-end" style="width: 110px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($raks as $index => $rak)
                    <tr>
                        <td class="text-muted fw-medium d-none d-sm-table-cell">{{ $raks->firstItem() + $index }}</td>
                        <td class="d-none d-md-table-cell"><span class="rak-code-badge">{{ $rak->kode_rak }}</span></td>
                        <td>
                            <div class="fw-semibold text-dark">{{ $rak->nama_rak }}</div>

                            {{-- Ringkasan Kode Rak, Lokasi & Eksemplar khusus tampilan HP (< 768px) --}}
                            <div class="d-flex flex-wrap align-items-center gap-2 mt-1 d-md-none">
                                <span class="rak-code-badge rak-code-badge-sm">{{ $rak->kode_rak }}</span>
                                <span class="exemplar-pill exemplar-pill-sm">
                                    <i class="bi bi-book-half"></i> {{ $rak->exemplars_count }} Eksemplar
                                </span>
                                @if ($rak->lokasi)
                                    <small class="text-secondary d-block w-100 mt-1" style="font-size: 0.75rem;">
                                        <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $rak->lokasi }}
                                    </small>
                                @endif
                            </div>
                        </td>
                        <td class="d-none d-md-table-cell">
                            @if ($rak->lokasi)
                                <span class="text-secondary">
                                    <i class="bi bi-geo-alt-fill text-primary me-1"></i>{{ $rak->lokasi }}
                                </span>
                            @else
                                <span class="text-muted fst-italic">-</span>
                            @endif
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <span class="exemplar-pill">
                                <i class="bi bi-book-half"></i> {{ $rak->exemplars_count }} Eksemplar
                            </span>
                        </td>
                        <td class="small text-muted d-none d-xl-table-cell" style="max-width: 240px;">
                            {{ \Illuminate\Support\Str::limit($rak->keterangan ?: '-', 65) }}
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex flex-column flex-md-row gap-1">
                                <button type="button" class="btn btn-sm btn-outline-warning text-dark btn-smooth d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Edit Rak"
                                        data-bs-toggle="modal" data-bs-target="#editRakModal{{ $rak->id }}">
                                    <i class="bi bi-pencil-square"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Edit</span>
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-danger btn-smooth btn-delete d-inline-flex align-items-center justify-content-center gap-1"
                                        title="Hapus Rak"
                                        data-bs-toggle="modal" data-bs-target="#globalDeleteModal"
                                        data-action="{{ route('rak.destroy', $rak->id) }}"
                                        data-message="Hapus rak '{{ $rak->kode_rak }} - {{ $rak->nama_rak }}'?">
                                    <i class="bi bi-trash"></i>
                                    <span class="d-md-none" style="font-size: 0.75rem;">Hapus</span>
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-bookshelf text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Data Rak Buku</div>
                            <small class="d-block mb-3">
                                {{ $search ? 'Tidak ditemukan rak dengan kata kunci "' . $search . '".' : 'Silakan tambahkan rak penyimpanan untuk mengelompokkan posisi fisik buku.' }}
                            </small>
                            @if ($search)
                                <a href="{{ route('rak.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
                            @else
                                <button type="button" class="btn btn-primary btn-sm btn-smooth px-3"
                                        data-bs-toggle="modal" data-bs-target="#addRakModal">
                                    <i class="bi bi-plus-lg me-1"></i> Tambah Rak Buku
                                </button>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{-- Pagination --}}
    @if ($raks->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $raks->firstItem() }} - {{ $raks->lastItem() }} dari {{ $raks->total() }} data
            </small>
            <div>
                {{ $raks->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

{{-- Modal Edit Rak (Di luar tabel agar struktur HTML valid) --}}
@foreach ($raks as $rak)
    <div class="modal fade auto-focus-modal" id="editRakModal{{ $rak->id }}" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <form action="{{ route('rak.update', $rak->id) }}" method="POST" class="modal-content modal-content-formal border-0 shadow-lg">
                @csrf
                @method('PUT')
                <div class="modal-header modal-header-formal text-white py-3">
                    <h5 class="modal-title fs-6 fw-bold">
                        <i class="bi bi-pencil-square me-2"></i>Edit Rak Penyimpanan
                    </h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label for="edit_kode_rak_{{ $rak->id }}" class="form-label small fw-semibold text-dark">
                                Kode Rak <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="edit_kode_rak_{{ $rak->id }}" name="kode_rak"
                                   class="form-control uppercase-input" value="{{ $rak->kode_rak }}"
                                   maxlength="50" required>
                        </div>
                        <div class="col-md-7">
                            <label for="edit_nama_rak_{{ $rak->id }}" class="form-label small fw-semibold text-dark">
                                Nama Rak <span class="text-danger">*</span>
                            </label>
                            <input type="text" id="edit_nama_rak_{{ $rak->id }}" name="nama_rak"
                                   class="form-control" value="{{ $rak->nama_rak }}"
                                   maxlength="100" required>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="edit_lokasi_{{ $rak->id }}" class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                        <input type="text" id="edit_lokasi_{{ $rak->id }}" name="lokasi"
                               class="form-control" value="{{ $rak->lokasi }}"
                               placeholder="Contoh: Lantai 1 - Sayap Timur" maxlength="100">
                    </div>

                    <div class="mb-0">
                        <label for="edit_keterangan_{{ $rak->id }}" class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                        <textarea id="edit_keterangan_{{ $rak->id }}" name="keterangan" rows="2"
                                  class="form-control" placeholder="Catatan isi koleksi atau kapasitas rak...">{{ $rak->keterangan }}</textarea>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top-0 px-4 py-3">
                    <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold">
                        <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endforeach

{{-- Modal Tambah Rak --}}
<div class="modal fade auto-focus-modal" id="addRakModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <form action="{{ route('rak.store') }}" method="POST" class="modal-content modal-content-formal border-0 shadow-lg">
            @csrf
            <div class="modal-header modal-header-formal text-white py-3">
                <h5 class="modal-title fs-6 fw-bold">
                    <i class="bi bi-plus-square-fill me-2"></i>Tambah Rak Buku Baru
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-3">
                    <div class="col-md-5">
                        <label for="add_kode_rak" class="form-label small fw-semibold text-dark">
                            Kode Rak <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="add_kode_rak" name="kode_rak" class="form-control uppercase-input"
                               value="{{ old('kode_rak') }}" placeholder="RAK-A01" maxlength="50" required>
                    </div>
                    <div class="col-md-7">
                        <label for="add_nama_rak" class="form-label small fw-semibold text-dark">
                            Nama Rak <span class="text-danger">*</span>
                        </label>
                        <input type="text" id="add_nama_rak" name="nama_rak" class="form-control"
                               value="{{ old('nama_rak') }}" placeholder="Rak Komputer & Teknologi" maxlength="100" required>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="add_lokasi" class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                    <input type="text" id="add_lokasi" name="lokasi" class="form-control"
                           value="{{ old('lokasi') }}" placeholder="Contoh: Lantai 1 - Ruang Utama" maxlength="100">
                </div>

                <div class="mb-0">
                    <label for="add_keterangan" class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                    <textarea id="add_keterangan" name="keterangan" rows="2" class="form-control"
                              placeholder="Catatan jenis buku yang ditempatkan di rak ini...">{{ old('keterangan') }}</textarea>
                </div>
            </div>
            <div class="modal-footer bg-light border-top-0 px-4 py-3">
                <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                <button type="submit" class="btn btn-primary btn-smooth px-4 fw-semibold">
                    <i class="bi bi-save me-1"></i> Simpan Rak
                </button>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
    // Otomatis fokus ke kolom pertama saat modal terbuka
    document.querySelectorAll('.auto-focus-modal').forEach(function (modalEl) {
        modalEl.addEventListener('shown.bs.modal', function () {
            const input = modalEl.querySelector('input[type="text"]');
            if (input) {
                input.focus();
                const val = input.value;
                input.value = '';
                input.value = val;
            }
        });
    });

    // Otomatis format Kode Rak menjadi huruf kapital saat diketik
    document.querySelectorAll('.uppercase-input').forEach(function (el) {
        el.addEventListener('input', function () {
            this.value = this.value.toUpperCase();
        });
    });
</script>
@endpush