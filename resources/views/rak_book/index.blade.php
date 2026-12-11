@extends('layouts.app')

@section('title', 'Manajemen Rak Penyimpanan Buku')
@section('page-title', 'Manajemen Rak Penyimpanan Buku')
@section('page-icon', 'bi-bookshelf')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-border: #e2e8f0;
        --smooth-transition: all 0.25s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

    .main-card {
        border: 1px solid rgba(226, 232, 240, 0.95);
        border-radius: 1.15rem;
        background: var(--lib-surface);
        box-shadow: 0 6px 24px -6px rgba(15, 23, 42, 0.06);
        overflow: hidden;
    }

    .card-top-bar {
        background: linear-gradient(180deg, #ffffff 0%, #f8fafc 100%);
        border-bottom: 1px solid var(--lib-border);
        padding: 1.15rem 1.4rem;
    }

    .icon-box {
        width: 42px;
        height: 42px;
        border-radius: 0.75rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.2rem;
        flex-shrink: 0;
    }

    .rak-badge {
        background-color: #1e293b;
        color: #ffffff;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 700;
        letter-spacing: 0.4px;
        padding: 0.38rem 0.7rem;
        border-radius: 0.45rem;
        display: inline-block;
    }

    .table-wrapper {
        transition: opacity 0.2s ease;
    }

    .table-wrapper.is-loading {
        opacity: 0.55;
        pointer-events: none;
    }

    .table thead th {
        background-color: #f8fafc;
        color: #64748b;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        border-bottom: 1px solid var(--lib-border);
        padding: 0.9rem 1rem;
    }

    .table tbody td {
        padding: 0.95rem 1rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.9rem;
    }

    .modal-header-navy {
        background: linear-gradient(135deg, #1e3a8a 0%, #1d4ed8 100%);
        color: #ffffff;
        border-bottom: none;
        padding: 1.1rem 1.4rem;
    }

    .prefix-addon {
        background-color: #0f172a;
        color: #ffffff;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        font-size: 0.85rem;
        border-color: #0f172a;
    }

    /* Kotak Kode Rak Otomatis Terkunci Total (Non-Clickable & Tanpa Kursor) */
    .locked-rak-wrapper {
        cursor: not-allowed;
    }
    .locked-rak-group {
        pointer-events: none;
        user-select: none;
        -webkit-user-select: none;
    }
    .locked-rak-display {
        background-color: #f1f5f9;
        border: 1px solid #cbd5e1;
        border-left: none;
        border-radius: 0 0.5rem 0.5rem 0;
        padding: 0.42rem 0.75rem;
        min-height: 38px;
        flex: 1 1 auto;
        display: flex;
        align-items: center;
        justify-content: space-between;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-weight: 700;
        font-size: 0.92rem;
        color: var(--lib-secondary);
    }

    .btn-smooth {
        border-radius: 0.65rem;
        transition: var(--smooth-transition);
        font-weight: 600;
    }
</style>
@endpush

@section('content')
@if (session('success'))
    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
@endif

<div class="main-card">
    {{-- Header Kartu & Live Search --}}
    <div class="card-top-bar d-flex flex-wrap justify-content-between align-items-center gap-3">
        <div class="d-flex align-items-center gap-3">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-bookshelf"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Rak Penyimpanan Buku</h6>
                <small class="text-muted" id="rakTotalInfo">
                    Total terdaftar: <strong>{{ $raks->total() }}</strong> unit rak
                </small>
            </div>
        </div>

        <div class="d-flex flex-wrap align-items-center gap-2">
            <form action="{{ route('rak.index') }}" method="GET" id="rakSearchForm" class="position-relative">
                <div class="input-group input-group-sm" style="min-width: 260px;">
                    <span class="input-group-text bg-white border-end-0 text-muted">
                        <i class="bi bi-search" id="searchIcon"></i>
                        <span class="spinner-border spinner-border-sm text-primary d-none" id="searchSpinner"></span>
                    </span>
                    <input type="text" name="search" id="rakSearchInput"
                           class="form-control border-start-0 ps-0"
                           value="{{ $search ?? '' }}"
                           placeholder="Ketik kode, nama rak, lokasi..." autocomplete="off">
                    <button type="button" id="btnClearSearch"
                            class="btn btn-outline-secondary border-start-0 {{ empty($search) ? 'd-none' : '' }}"
                            title="Bersihkan pencarian">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
            </form>

            <button type="button" class="btn btn-primary btn-sm btn-smooth px-3 py-2 shadow-sm"
                    data-bs-toggle="modal" data-bs-target="#createRakModal">
                <i class="bi bi-plus-lg me-1"></i> Tambah Rak Buku
            </button>
        </div>
    </div>

    {{-- Tabel Daftar Rak --}}
    <div class="table-wrapper" id="rakTableWrapper" data-existing-codes='@json($existingRakCodes ?? [])'>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th style="width: 60px;">NO</th>
                        <th style="width: 150px;">KODE RAK</th>
                        <th>NAMA RAK</th>
                        <th>LOKASI FISIK</th>
                        <th style="width: 170px;">KAPASITAS TERISI</th>
                        <th>KETERANGAN</th>
                        <th class="text-end" style="width: 120px;">AKSI</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($raks as $index => $rak)
                        <tr>
                            <td class="text-muted fw-semibold">{{ $raks->firstItem() + $index }}</td>
                            <td>
                                <span class="rak-badge">{{ $rak->kode_rak }}</span>
                            </td>
                            <td class="fw-semibold text-dark">{{ $rak->nama_rak }}</td>
                            <td class="text-muted">{{ $rak->lokasi ?? $rak->lokasi_fisik ?? '-' }}</td>
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-3 py-2">
                                    <i class="bi bi-book me-1"></i> {{ $rak->exemplars_count ?? 0 }} Eksemplar
                                </span>
                            </td>
                            <td class="text-muted">{{ $rak->keterangan ?: '-' }}</td>
                            <td class="text-end">
                                <div class="d-inline-flex gap-1">
                                    <button type="button" class="btn btn-sm btn-outline-warning"
                                            data-bs-toggle="modal"
                                            data-bs-target="#editRakModal{{ $rak->id }}"
                                            title="Edit Rak">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>

                                    <form action="{{ route('rak.destroy', $rak->id) }}" method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus rak {{ $rak->kode_rak }}?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus Rak">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                <div class="fw-semibold mb-1">Data rak buku tidak ditemukan</div>
                                @if (!empty($search))
                                    <button type="button" class="btn btn-sm btn-outline-primary mt-2 btn-reset-live">
                                        Tampilkan Semua Rak
                                    </button>
                                @endif
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($raks->hasPages())
            <div class="p-3 border-top bg-light d-flex justify-content-end">
                {{ $raks->links() }}
            </div>
        @endif
    </div>
</div>

{{-- Modal Tambah Rak Buku Baru (Full Otomatis & Tidak Bisa Diklik) --}}
@php
    $isCreateError = old('_modal') === 'add' && $errors->any();
@endphp
<div class="modal fade auto-open-modal auto-focus-modal" id="createRakModal" tabindex="-1"
     data-auto-open="{{ $isCreateError ? '1' : '0' }}" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
            <div class="modal-header modal-header-navy">
                <h6 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2">
                    <i class="bi bi-plus-square-fill"></i>
                    <span>Tambah Rak Buku Baru</span>
                </h6>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <form action="{{ route('rak.store') }}" method="POST" class="rak-auto-code-form" novalidate>
                @csrf

                <div class="modal-body p-4">
                    <div class="row g-3 mb-3">
                        <div class="col-md-5">
                            <label class="form-label small fw-semibold text-dark">
                                Kode Rak <span class="text-danger">*</span>
                            </label>
                            <div class="locked-rak-wrapper">
                                <div class="input-group locked-rak-group">
                                    <span class="input-group-text prefix-addon">RAK-</span>
                                    <div class="locked-rak-display" aria-disabled="true">
                                        <span id="createRakSuffixPreview" class="text-muted fw-normal">OTOMATIS</span>
                                        <i class="bi bi-lock-fill text-secondary small"></i>
                                    </div>
                                </div>
                            </div>
                            <input type="hidden" name="kode_rak" id="createRakFullCode" value="{{ $isCreateError ? old('kode_rak') : '' }}">
                            <small class="text-muted d-block mt-1" style="font-size: 0.74rem;">
                                Otomatis dari inisial Nama Rak (mis. Buku Sastra &rarr; <strong>RAK-BS01</strong>).
                            </small>
                        </div>

                        <div class="col-md-7">
                            <label for="createNamaRak" class="form-label small fw-semibold text-dark">
                                Nama Rak <span class="text-danger">*</span>
                            </label>
                            <input type="text" name="nama_rak" id="createNamaRak"
                                   class="form-control rak-name-source @if($isCreateError) @error('nama_rak') is-invalid @enderror @endif"
                                   value="{{ $isCreateError ? old('nama_rak') : '' }}"
                                   placeholder="Contoh: Buku Sastra" required>
                            @if ($isCreateError)
                                @error('nama_rak')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            @endif
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="createLokasiFisik" class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                        <input type="text" name="lokasi" id="createLokasiFisik"
                               class="form-control @if($isCreateError) @error('lokasi') is-invalid @enderror @endif"
                               value="{{ $isCreateError ? old('lokasi') : '' }}"
                               placeholder="Contoh: Lantai 2, Lorong Timur">
                        @if ($isCreateError)
                            @error('lokasi')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>

                    <div class="mb-0">
                        <label for="createKeterangan" class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                        <textarea name="keterangan" id="createKeterangan" rows="2"
                                  class="form-control @if($isCreateError) @error('keterangan') is-invalid @enderror @endif"
                                  placeholder="Catatan tambahan rak (opsional)...">{{ $isCreateError ? old('keterangan') : '' }}</textarea>
                        @if ($isCreateError)
                            @error('keterangan')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        @endif
                    </div>
                </div>

                <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                    <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary btn-smooth px-4 shadow-sm">
                        <i class="bi bi-save me-1"></i> Simpan Rak
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Container Modal Edit Rak (Juga di-refresh saat AJAX Live Search) --}}
<div id="rakEditModalsContainer">
    @foreach ($raks as $rak)
        @php
            $isThisEditError = old('_modal') === 'edit_' . $rak->id && $errors->any();
            $displayCode = $isThisEditError ? old('kode_rak', $rak->kode_rak) : $rak->kode_rak;
            $suffixOnly = preg_replace('/^RAK-?/i', '', (string) $displayCode);
            $currentLokasi = $rak->lokasi ?? $rak->lokasi_fisik;
        @endphp
        <div class="modal fade auto-open-modal" id="editRakModal{{ $rak->id }}" tabindex="-1"
             data-auto-open="{{ $isThisEditError ? '1' : '0' }}" aria-hidden="true">
            <div class="modal-dialog modal-dialog-centered">
                <div class="modal-content border-0 shadow-lg rounded-4 overflow-hidden">
                    <div class="modal-header modal-header-navy">
                        <h6 class="modal-title fw-bold mb-0 d-flex align-items-center gap-2">
                            <i class="bi bi-pencil-square"></i>
                            <span>Edit Rak: {{ $rak->kode_rak }}</span>
                        </h6>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>

                    <form action="{{ route('rak.update', $rak->id) }}" method="POST" class="rak-prefix-form" novalidate>
                        @csrf
                        @method('PUT')

                        <div class="modal-body p-4">
                            <div class="row g-3 mb-3">
                                <div class="col-md-5">
                                    <label class="form-label small fw-semibold text-dark">
                                        Kode Rak <span class="text-danger">*</span>
                                    </label>
                                    <div class="input-group">
                                        <span class="input-group-text prefix-addon">RAK-</span>
                                        <input type="text" class="form-control rak-suffix-input font-monospace fw-bold @if($isThisEditError) @error('kode_rak') is-invalid @enderror @endif"
                                               value="{{ $suffixOnly }}" placeholder="BS01" required>
                                    </div>
                                    <input type="hidden" name="kode_rak" class="rak-full-code" value="RAK-{{ $suffixOnly }}">
                                    @if ($isThisEditError)
                                        @error('kode_rak')
                                            <div class="text-danger small mt-1">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>

                                <div class="col-md-7">
                                    <label class="form-label small fw-semibold text-dark">
                                        Nama Rak <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" name="nama_rak"
                                           class="form-control @if($isThisEditError) @error('nama_rak') is-invalid @enderror @endif"
                                           value="{{ $isThisEditError ? old('nama_rak', $rak->nama_rak) : $rak->nama_rak }}" required>
                                    @if ($isThisEditError)
                                        @error('nama_rak')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    @endif
                                </div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label small fw-semibold text-dark">Lokasi Fisik</label>
                                <input type="text" name="lokasi" class="form-control"
                                       value="{{ $isThisEditError ? old('lokasi', $currentLokasi) : $currentLokasi }}">
                            </div>

                            <div class="mb-0">
                                <label class="form-label small fw-semibold text-dark">Keterangan Tambahan</label>
                                <textarea name="keterangan" rows="2" class="form-control">{{ $isThisEditError ? old('keterangan', $rak->keterangan) : $rak->keterangan }}</textarea>
                            </div>
                        </div>

                        <div class="modal-footer border-top-0 pt-0 px-4 pb-4">
                            <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                            <button type="submit" class="btn btn-primary btn-smooth px-4 shadow-sm">
                                <i class="bi bi-check2-circle me-1"></i> Simpan Perubahan
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    @endforeach
</div>
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        // 1. Buka kembali modal secara otomatis jika terjadi error validasi
        document.querySelectorAll('.auto-open-modal').forEach(function (modalEl) {
            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });

        // 2A. Generator Kode Rak Otomatis Berurut dari Nama Rak (Modal Tambah Rak)
        const tableWrapper = document.getElementById('rakTableWrapper');
        let existingCodes = [];
        try {
            existingCodes = JSON.parse(tableWrapper.getAttribute('data-existing-codes') || '[]');
        } catch (e) {
            existingCodes = [];
        }

        function extractInitialsFromName(namaRak) {
            const words = namaRak.trim().split(/\s+/).filter(Boolean);
            let initials = '';

            for (const word of words) {
                const clean = word.replace(/[^A-Za-z0-9]/g, '');
                if (clean !== '') {
                    initials += clean.charAt(0).toUpperCase();
                }
                if (initials.length >= 4) break;
            }

            if (initials.length === 1 && words.length > 0) {
                const firstClean = words[0].replace(/[^A-Za-z0-9]/g, '');
                if (firstClean.length >= 2) {
                    initials = firstClean.substring(0, 2).toUpperCase();
                }
            }

            return initials !== '' ? initials : '';
        }

        function getNextSequenceSuffix(initials) {
            if (!initials) return '';
            const prefix = 'RAK-' + initials;
            const regex = new RegExp('^' + prefix.replace(/[.*+?^${}()|[\]\\]/g, '\\$&') + '(\\d+)$', 'i');
            let maxSeq = 0;

            existingCodes.forEach(function (code) {
                const match = String(code).match(regex);
                if (match) {
                    const num = parseInt(match[1], 10);
                    if (!isNaN(num) && num > maxSeq) {
                        maxSeq = num;
                    }
                }
            });

            const nextNum = String(maxSeq + 1).padStart(2, '0');
            return initials + nextNum;
        }

        const createNamaRakInput = document.getElementById('createNamaRak');
        const createSuffixPreview = document.getElementById('createRakSuffixPreview');
        const createFullCodeInput = document.getElementById('createRakFullCode');

        function syncAutoRakCode() {
            if (!createNamaRakInput || !createSuffixPreview || !createFullCodeInput) return;
            const initials = extractInitialsFromName(createNamaRakInput.value);
            const suffix = getNextSequenceSuffix(initials);

            if (suffix !== '') {
                createSuffixPreview.textContent = suffix;
                createSuffixPreview.classList.remove('text-muted', 'fw-normal');
                createSuffixPreview.classList.add('text-primary', 'fw-bold');
                createFullCodeInput.value = 'RAK-' + suffix;
            } else {
                createSuffixPreview.textContent = 'OTOMATIS';
                createSuffixPreview.classList.remove('text-primary', 'fw-bold');
                createSuffixPreview.classList.add('text-muted', 'fw-normal');
                createFullCodeInput.value = '';
            }
        }

        if (createNamaRakInput) {
            createNamaRakInput.addEventListener('input', syncAutoRakCode);
            syncAutoRakCode();
        }

        // 2B. Helper inisialisasi sinkronisasi prefix RAK- pada Modal Edit (juga dipanggil ulang setelah AJAX live search)
        function initRakPrefixForms(scope) {
            (scope || document).querySelectorAll('.rak-prefix-form').forEach(function (formEl) {
                const suffixInput = formEl.querySelector('.rak-suffix-input');
                const fullCodeInput = formEl.querySelector('.rak-full-code');

                function syncRakCode() {
                    if (!suffixInput || !fullCodeInput) return;
                    let cleaned = suffixInput.value.toUpperCase().replace(/^RAK-?/i, '').replace(/\s+/g, '');
                    suffixInput.value = cleaned;
                    fullCodeInput.value = cleaned !== '' ? 'RAK-' + cleaned : '';
                }

                if (suffixInput && !suffixInput.dataset.bound) {
                    suffixInput.dataset.bound = '1';
                    suffixInput.addEventListener('input', syncRakCode);
                    formEl.addEventListener('submit', syncRakCode);
                    syncRakCode();
                }
            });
        }

        initRakPrefixForms(document);

        // Otomatis fokus ke kolom Nama Rak saat modal Tambah Rak terbuka
        document.addEventListener('shown.bs.modal', function (e) {
            const modalEl = e.target;
            if (modalEl && modalEl.classList.contains('auto-focus-modal')) {
                const input = modalEl.querySelector('.rak-name-source');
                if (input) {
                    input.focus();
                    const val = input.value;
                    input.value = '';
                    input.value = val;
                }
            }
        });

        // 3. Live Search & AJAX Pagination
        const searchForm = document.getElementById('rakSearchForm');
        const searchInput = document.getElementById('rakSearchInput');
        const btnClear = document.getElementById('btnClearSearch');
        const modalsContainer = document.getElementById('rakEditModalsContainer');
        const totalInfo = document.getElementById('rakTotalInfo');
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

        function fetchRaks(url) {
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

                const newTableWrapper = doc.getElementById('rakTableWrapper');
                const newModalsContainer = doc.getElementById('rakEditModalsContainer');
                const newTotalInfo = doc.getElementById('rakTotalInfo');

                if (newTableWrapper && tableWrapper) {
                    tableWrapper.innerHTML = newTableWrapper.innerHTML;
                    const updatedCodesAttr = newTableWrapper.getAttribute('data-existing-codes');
                    if (updatedCodesAttr) {
                        tableWrapper.setAttribute('data-existing-codes', updatedCodesAttr);
                        try {
                            existingCodes = JSON.parse(updatedCodesAttr);
                            syncAutoRakCode();
                        } catch (e) {}
                    }
                }
                if (newModalsContainer && modalsContainer) {
                    modalsContainer.innerHTML = newModalsContainer.innerHTML;
                    initRakPrefixForms(modalsContainer);
                }
                if (newTotalInfo && totalInfo) {
                    totalInfo.innerHTML = newTotalInfo.innerHTML;
                }

                window.history.replaceState({}, '', url);
            })
            .catch(function (err) {
                if (err.name !== 'AbortError') {
                    console.error('Gagal memuat hasil pencarian rak:', err);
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
            fetchRaks(url.toString());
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
            const pageLink = e.target.closest('#rakTableWrapper .pagination a');
            if (pageLink) {
                e.preventDefault();
                fetchRaks(pageLink.getAttribute('href'));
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