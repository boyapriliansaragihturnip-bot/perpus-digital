@extends('layouts.app')

@section('title', 'Peminjaman Baru')
@section('page-title', 'Transaksi Peminjaman Buku Baru')

@push('styles')
<style>
    :root {
        --lib-primary: #1e3a8a;
        --lib-secondary: #2563eb;
        --lib-surface: #ffffff;
        --lib-bg-subtle: #f8fafc;
        --lib-border: #e2e8f0;
    }

    .formal-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 12px -2px rgba(15, 23, 42, 0.04);
        overflow: visible;
    }

    .formal-card-header {
        background-color: #f8fafc;
        border-bottom: 1px solid var(--lib-border);
        padding: 1.15rem 1.35rem;
        border-radius: 1rem 1rem 0 0;
    }

    .icon-box {
        width: 38px;
        height: 38px;
        border-radius: 0.65rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 1.1rem;
    }

    /* Transisi ringan hanya pada warna border & shadow agar tidak membesar/melar saat diklik */
    .form-control, .form-select {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 2px rgba(37, 99, 235, 0.15);
    }

    /* Rapikan border-radius khusus input-group agar ikon & input menyatu */
    .input-group > .input-group-text {
        border-color: #cbd5e1;
        border-top-left-radius: 0.6rem;
        border-bottom-left-radius: 0.6rem;
    }
    .input-group > .form-control:not(:first-child) {
        border-top-left-radius: 0;
        border-bottom-left-radius: 0;
    }
    .input-group > .form-control:not(:last-child) {
        border-top-right-radius: 0;
        border-bottom-right-radius: 0;
    }
    .input-group > .btn:last-child {
        border-top-right-radius: 0.6rem;
        border-bottom-right-radius: 0.6rem;
    }
    .book-picker-wrapper .input-group .form-control {
        border-radius: 0 0.6rem 0.6rem 0;
    }
    .book-picker-wrapper .input-group.has-clear-btn .form-control {
        border-radius: 0;
    }

    .locked-code-wrapper {
        cursor: not-allowed;
        user-select: none;
        -webkit-user-select: none;
    }
    .locked-code-input {
        pointer-events: none !important;
        user-select: none !important;
        -webkit-user-select: none !important;
        background-color: #eef2ff !important;
        border-color: #c7d2fe !important;
        color: #1e3a8a !important;
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        letter-spacing: 0.4px;
    }

    .exemplar-panel {
        background-color: var(--lib-bg-subtle);
        border: 1px solid var(--lib-border);
        border-radius: 0.85rem;
        padding: 1.25rem;
    }

    .exemplar-row {
        background-color: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.7rem;
        padding: 0.65rem 0.75rem;
        position: relative;
        z-index: 1;
        transition: border-color 0.15s ease, box-shadow 0.15s ease;
    }
    .exemplar-row:focus-within {
        z-index: 100;
        border-color: #93c5fd;
        box-shadow: 0 2px 8px rgba(37, 99, 235, 0.08);
    }
    .exemplar-row:hover {
        border-color: #bfdbfe;
    }

    .row-number-badge {
        width: 28px;
        height: 28px;
        border-radius: 0.5rem;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        font-weight: 700;
        font-size: 0.8rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    /* Ukuran kolom tetap agar tidak bergeser/melebar saat buku dipilih */
    .book-picker-wrapper {
        position: relative;
        flex: 1 1 0;
        min-width: 0;
    }
    .exemplar-select-wrapper {
        width: 230px;
        flex: 0 0 230px;
    }
    .exemplar-select-wrapper .form-select {
        width: 100%;
        text-overflow: ellipsis;
    }

    @media (max-width: 767.98px) {
        .book-picker-wrapper {
            flex: 1 1 calc(100% - 40px);
            width: 100%;
        }
        .exemplar-select-wrapper {
            width: calc(100% - 42px);
            flex: 1 1 auto;
        }
    }

    /* Dropdown Pencarian Buku Grup */
    .book-search-dropdown {
        position: absolute;
        top: calc(100% + 4px);
        left: 0;
        right: 0;
        width: 100%;
        box-sizing: border-box;
        z-index: 1050;
        background: #ffffff;
        border: 1px solid #cbd5e1;
        border-radius: 0.65rem;
        box-shadow: 0 12px 28px -4px rgba(15, 23, 42, 0.14);
        max-height: 240px;
        overflow-y: auto;
        display: none;
    }
    .book-search-dropdown.show {
        display: block;
    }
    .book-dropdown-item {
        padding: 0.55rem 0.85rem;
        cursor: pointer;
        border-bottom: 1px solid #f1f5f9;
        display: flex;
        justify-content: space-between;
        align-items: center;
        gap: 0.5rem;
        font-size: 0.85rem;
        transition: background-color 0.12s ease;
    }
    .book-dropdown-item:last-child {
        border-bottom: none;
    }
    .book-dropdown-item:hover:not(.disabled) {
        background-color: #eff6ff;
    }
    .book-dropdown-item.disabled {
        opacity: 0.55;
        cursor: not-allowed;
        background-color: #f8fafc;
    }

    .btn-smooth {
        border-radius: 0.6rem;
        font-weight: 500;
        transition: background-color 0.15s ease, border-color 0.15s ease, color 0.15s ease;
    }

    @keyframes fadeSlideIn {
        from { opacity: 0; transform: translateY(6px); }
        to { opacity: 1; transform: translateY(0); }
    }
    .animate-section {
        animation: fadeSlideIn 0.3s ease;
    }
</style>
@endpush

@section('content')
@php
    // Kelompokkan eksemplar tersedia berdasarkan judul buku
    $bookGroups = $availableExemplars->groupBy('book_id')->map(function ($items, $bookId) {
        $first = $items->first();
        return [
            'book_id' => (int) $bookId,
            'title' => $first->book->title ?? 'Tanpa Judul',
            'exemplars' => $items->map(function ($ex) {
                return [
                    'id' => (int) $ex->id,
                    'copy_code' => (string) $ex->copy_code,
                    'rak' => $ex->rak->kode_rak ?? null,
                ];
            })->values()->all(),
        ];
    })->sortBy('title', SORT_NATURAL | SORT_FLAG_CASE)->values()->all();

    $oldExemplars = old('exemplar_ids', ['']);
    if (empty($oldExemplars)) {
        $oldExemplars = [''];
    }
@endphp

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 animate-section">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 animate-section">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal Menyimpan Transaksi Peminjaman:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="formal-card animate-section">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-primary bg-opacity-10 text-primary">
                <i class="bi bi-journal-plus"></i>
            </span>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Formulir Transaksi Peminjaman Buku</h6>
                <small class="text-muted">Lengkapi data anggota peminjam, jadwal jatuh tempo, dan daftar eksemplar fisik</small>
            </div>
        </div>

        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-3 bg-white">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Daftar
        </a>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('peminjaman.store') }}" method="POST" id="formPeminjaman">
            @csrf

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label small fw-semibold text-dark">
                        Kode Peminjaman <span class="text-danger">*</span>
                    </label>
                    <div class="input-group locked-code-wrapper" title="Kode peminjaman dibuat otomatis oleh sistem">
                        <span class="input-group-text bg-light text-primary border-end-0">
                            <i class="bi bi-lock-fill"></i>
                        </span>
                        <input type="text" id="kode_peminjaman" name="kode_peminjaman"
                               class="form-control fw-bold locked-code-input border-start-0"
                               value="{{ old('kode_peminjaman', $autoKode) }}"
                               readonly tabindex="-1" aria-readonly="true"
                               onfocus="this.blur();" onmousedown="return false;" required>
                    </div>
                    <div class="form-text text-muted small">
                        Kode otomatis dari sistem (tidak dapat diubah).
                    </div>
                </div>

                <div class="col-md-8">
                    <label for="member_id" class="form-label small fw-semibold text-dark">
                        Pilih Anggota Peminjam <span class="text-danger">*</span>
                    </label>
                    <select id="member_id" name="member_id" class="form-select" required>
                        <option value="" data-max="0" data-borrowed="0" data-remaining="0">-- Cari / Pilih Anggota Perpustakaan --</option>
                        @foreach ($members as $member)
                            @php
                                $maxPinjam = (int) ($member->maksimal_peminjaman ?? 3);
                                $sedangPinjam = (int) ($member->sedang_dipinjam_count ?? 0);
                                $sisaKuota = max(0, $maxPinjam - $sedangPinjam);
                            @endphp
                            <option value="{{ $member->id }}"
                                    data-max="{{ $maxPinjam }}"
                                    data-borrowed="{{ $sedangPinjam }}"
                                    data-remaining="{{ $sisaKuota }}"
                                    {{ old('member_id') == $member->id ? 'selected' : '' }}>
                                {{ $member->no_kartu_anggota }} — {{ $member->user->nama_lengkap ?? '-' }} (Dipinjam: {{ $sedangPinjam }}/{{ $maxPinjam }} | Sisa Kuota: {{ $sisaKuota }} Buku)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-6">
                    <label for="tanggal_pinjam" class="form-label small fw-semibold text-dark">
                        Tanggal Pinjam <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="tanggal_pinjam" id="tanggal_pinjam" class="form-control"
                           value="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                </div>

                <div class="col-md-6">
                    <label for="tanggal_jatuh_tempo" class="form-label small fw-semibold text-dark">
                        Tanggal Jatuh Tempo <span class="text-danger">*</span>
                    </label>
                    <input type="date" name="tanggal_jatuh_tempo" id="tanggal_jatuh_tempo" class="form-control"
                           value="{{ old('tanggal_jatuh_tempo', date('Y-m-d', strtotime('+7 days'))) }}"
                           min="{{ old('tanggal_pinjam', date('Y-m-d')) }}" required>
                    <div class="form-text small" id="durasiInfo">Durasi peminjaman: 7 hari kalender</div>
                </div>
            </div>

            <div class="exemplar-panel mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-upc-scan me-1 text-primary"></i> Daftar Eksemplar Buku yang Dipinjam
                        </h6>
                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle px-2 py-1" id="quotaIndicator">
                            Pilih Anggota Terlebih Dahulu
                        </span>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth bg-white fw-semibold" id="btnAddBookRow" disabled>
                        <i class="bi bi-plus-circle me-1"></i> Tambah Baris Buku
                    </button>
                </div>

                <div id="memberNoticeBox" class="alert alert-info border-0 bg-primary bg-opacity-10 text-primary small py-2 px-3 mb-3 rounded-3">
                    <i class="bi bi-info-circle-fill me-1"></i>
                    Silakan pilih <strong>Anggota Peminjam</strong> terlebih dahulu untuk mengaktifkan pilihan buku.
                </div>

                <div id="exemplarContainer"
                     class="d-flex flex-column gap-2"
                     data-has-books="{{ count($bookGroups) > 0 ? 'true' : 'false' }}"
                     data-book-groups="{{ json_encode($bookGroups) }}">
                    @foreach ($oldExemplars as $idx => $oldExId)
                        <div class="exemplar-row d-flex flex-wrap flex-md-nowrap align-items-center gap-2" data-initial-exemplar="{{ $oldExId }}">
                            <span class="row-number-badge">{{ $idx + 1 }}</span>

                            {{-- Cari Judul Buku (Dikelompokkan per Judul) --}}
                            <div class="book-picker-wrapper">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white text-muted border-end-0">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control border-start-0 book-search-input"
                                           placeholder="Pilih anggota terlebih dahulu..."
                                           autocomplete="off"
                                           disabled>
                                    <button type="button" class="btn btn-outline-secondary btn-clear-book d-none" title="Ganti Buku">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </div>
                                <div class="book-search-dropdown"></div>
                            </div>

                            {{-- Pilih Kode Eksemplar dari Judul yang Dipilih --}}
                            <div class="exemplar-select-wrapper">
                                <select name="exemplar_ids[]" class="form-select form-select-sm exemplar-select" required disabled>
                                    <option value="">-- Kode Eksemplar --</option>
                                </select>
                            </div>

                            <div class="flex-shrink-0">
                                <button type="button" class="btn btn-outline-danger btn-sm btn-smooth btn-remove-row" title="Hapus Baris" disabled>
                                    <i class="bi bi-trash"></i>
                                </button>
                            </div>
                        </div>
                    @endforeach
                </div>

                @if (count($bookGroups) === 0)
                    <div class="alert alert-warning border-0 bg-warning bg-opacity-15 text-dark small mt-3 mb-0 rounded-3">
                        <i class="bi bi-exclamation-triangle-fill text-warning me-1"></i>
                        Saat ini tidak ada eksemplar buku dengan status <strong>Available</strong>. Silakan tambahkan stok eksemplar terlebih dahulu.
                    </div>
                @endif
            </div>

            <div class="d-flex flex-wrap gap-2 pt-2 border-top">
                <button type="submit" id="btnSubmitPeminjaman" class="btn btn-primary btn-smooth px-4 py-2 fw-semibold shadow-sm" disabled>
                    <i class="bi bi-check2-circle me-1"></i> Simpan Transaksi Peminjaman
                </button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-smooth px-4 py-2">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('exemplarContainer');
    const bookGroups = JSON.parse(container.getAttribute('data-book-groups') || '[]');
    const form = document.getElementById('formPeminjaman');
    const btnAddRow = document.getElementById('btnAddBookRow');
    const btnSubmit = document.getElementById('btnSubmitPeminjaman');
    const memberSelect = document.getElementById('member_id');
    const quotaIndicator = document.getElementById('quotaIndicator');
    const memberNoticeBox = document.getElementById('memberNoticeBox');
    const tglPinjamInput = document.getElementById('tanggal_pinjam');
    const tglJatuhTempoInput = document.getElementById('tanggal_jatuh_tempo');
    const durasiInfo = document.getElementById('durasiInfo');
    const hasAvailableBooks = container.getAttribute('data-has-books') === 'true';

    function findGroupByExemplarId(exId) {
        const target = String(exId);
        return bookGroups.find(g => g.exemplars.some(e => String(e.id) === target)) || null;
    }

    function getSelectedExemplarIds(excludeSelect = null) {
        return Array.from(container.querySelectorAll('.exemplar-select'))
            .filter(s => s !== excludeSelect && s.value !== '')
            .map(s => String(s.value));
    }

    function getMemberQuotaInfo() {
        const selectedOpt = memberSelect.options[memberSelect.selectedIndex];
        return {
            hasMember: memberSelect.value !== '',
            max: parseInt(selectedOpt?.getAttribute('data-max') || '0', 10),
            borrowed: parseInt(selectedOpt?.getAttribute('data-borrowed') || '0', 10),
            remaining: parseInt(selectedOpt?.getAttribute('data-remaining') || '0', 10),
        };
    }

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

    function toggleClearButton(row, show) {
        const clearBtn = row.querySelector('.btn-clear-book');
        const inputGroup = row.querySelector('.input-group');
        if (clearBtn) clearBtn.classList.toggle('d-none', !show);
        if (inputGroup) inputGroup.classList.toggle('has-clear-btn', show);
    }

    function populateExemplarSelect(row, group, chosenId = '') {
        const select = row.querySelector('.exemplar-select');
        const usedIds = getSelectedExemplarIds(select);
        select.innerHTML = '';

        if (!group) {
            select.innerHTML = '<option value="">-- Kode Eksemplar --</option>';
            select.value = '';
            return;
        }

        const placeholder = document.createElement('option');
        placeholder.value = '';
        placeholder.textContent = '-- Pilih Kode Eksemplar --';
        select.appendChild(placeholder);

        let firstFreeId = '';
        group.exemplars.forEach(ex => {
            const isUsed = usedIds.includes(String(ex.id));
            const opt = document.createElement('option');
            opt.value = ex.id;
            opt.textContent = `[${ex.copy_code}]${ex.rak ? ' Rak: ' + ex.rak : ''}${isUsed ? ' (dipilih)' : ''}`;
            opt.disabled = isUsed && String(ex.id) !== String(chosenId);
            if (!isUsed && firstFreeId === '') {
                firstFreeId = String(ex.id);
            }
            select.appendChild(opt);
        });

        select.value = chosenId ? String(chosenId) : firstFreeId;
    }

    function renderBookDropdown(row, keyword = '') {
        const dropdown = row.querySelector('.book-search-dropdown');
        const select = row.querySelector('.exemplar-select');
        const usedIds = getSelectedExemplarIds(select);
        const q = keyword.trim().toLowerCase();

        const filtered = bookGroups.filter(g => {
            if (!q) return true;
            if (g.title.toLowerCase().includes(q)) return true;
            return g.exemplars.some(ex => ex.copy_code.toLowerCase().includes(q));
        });

        if (filtered.length === 0) {
            dropdown.innerHTML = '<div class="p-3 text-center text-muted small">Buku tidak ditemukan.</div>';
            dropdown.classList.add('show');
            return;
        }

        dropdown.innerHTML = filtered.map(g => {
            const totalCount = g.exemplars.length;
            const availableCount = g.exemplars.filter(ex => !usedIds.includes(String(ex.id))).length;
            const isDisabled = availableCount === 0;
            const badgeClass = isDisabled ? 'bg-secondary-subtle text-secondary' : 'bg-success-subtle text-success';
            const badgeText = isDisabled ? 'Semua dipilih' : `${availableCount} / ${totalCount} tersedia`;

            return `<div class="book-dropdown-item ${isDisabled ? 'disabled' : ''}" data-book-id="${g.book_id}">
                        <span class="fw-medium text-dark text-truncate">${escapeHtml(g.title)}</span>
                        <span class="badge ${badgeClass} rounded-pill flex-shrink-0">${badgeText}</span>
                    </div>`;
        }).join('');

        dropdown.classList.add('show');
    }

    function syncExemplarRows() {
        const quota = getMemberQuotaInfo();
        let rows = Array.from(container.querySelectorAll('.exemplar-row'));

        if (quota.hasMember && quota.remaining > 0 && rows.length > quota.remaining) {
            rows.slice(quota.remaining).forEach(r => r.remove());
            rows = Array.from(container.querySelectorAll('.exemplar-row'));
        }

        const canSelectBooks = quota.hasMember && quota.remaining > 0 && hasAvailableBooks;

        rows.forEach((row, idx) => {
            const badge = row.querySelector('.row-number-badge');
            const searchInput = row.querySelector('.book-search-input');
            const select = row.querySelector('.exemplar-select');
            const removeBtn = row.querySelector('.btn-remove-row');

            if (badge) badge.textContent = idx + 1;

            searchInput.disabled = !canSelectBooks;
            select.disabled = !canSelectBooks || !row.dataset.bookId;

            if (!quota.hasMember) {
                searchInput.placeholder = 'Pilih anggota terlebih dahulu...';
                searchInput.value = '';
                toggleClearButton(row, false);
                delete row.dataset.bookId;
                populateExemplarSelect(row, null);
            } else if (quota.remaining <= 0) {
                searchInput.placeholder = 'Kuota peminjaman anggota penuh...';
                searchInput.value = '';
                toggleClearButton(row, false);
                delete row.dataset.bookId;
                populateExemplarSelect(row, null);
            } else {
                searchInput.placeholder = 'Cari judul buku / kode eksemplar...';
                if (row.dataset.bookId) {
                    const group = bookGroups.find(g => String(g.book_id) === String(row.dataset.bookId));
                    populateExemplarSelect(row, group, select.value);
                    toggleClearButton(row, true);
                } else {
                    toggleClearButton(row, false);
                }
            }

            removeBtn.disabled = !canSelectBooks || rows.length === 1;
        });

        if (!quota.hasMember) {
            quotaIndicator.className = 'badge bg-secondary bg-opacity-10 text-secondary border border-secondary-subtle px-2 py-1';
            quotaIndicator.textContent = 'Pilih Anggota Terlebih Dahulu';
            memberNoticeBox.className = 'alert alert-info border-0 bg-primary bg-opacity-10 text-primary small py-2 px-3 mb-3 rounded-3';
            memberNoticeBox.innerHTML = '<i class="bi bi-info-circle-fill me-1"></i> Silakan pilih <strong>Anggota Peminjam</strong> terlebih dahulu sebelum memilih buku.';
            btnAddRow.disabled = true;
            btnSubmit.disabled = true;
        } else if (quota.remaining <= 0) {
            quotaIndicator.className = 'badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1';
            quotaIndicator.textContent = `Kuota Penuh (${quota.borrowed} / ${quota.max} Buku Aktif)`;
            memberNoticeBox.className = 'alert alert-danger border-0 bg-danger bg-opacity-10 text-danger small py-2 px-3 mb-3 rounded-3';
            memberNoticeBox.innerHTML = `<i class="bi bi-exclamation-octagon-fill me-1"></i> Anggota ini sedang meminjam <strong>${quota.borrowed} buku</strong> (maksimal ${quota.max} buku). Sisa kuota <strong>0 buku</strong>.`;
            btnAddRow.disabled = true;
            btnSubmit.disabled = true;
        } else {
            quotaIndicator.className = 'badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1';
            quotaIndicator.textContent = `${rows.length} / ${quota.remaining} Sisa Kuota (Total Aktif: ${quota.borrowed}/${quota.max})`;
            memberNoticeBox.className = 'alert alert-success border-0 bg-success bg-opacity-10 text-success small py-2 px-3 mb-3 rounded-3';
            memberNoticeBox.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i> Sedang meminjam <strong>${quota.borrowed} buku</strong> dari batas maksimal <strong>${quota.max} buku</strong>. Dapat meminjam maksimal <strong>${quota.remaining} buku lagi</strong>.`;
            btnAddRow.disabled = !hasAvailableBooks || rows.length >= quota.remaining;
            btnSubmit.disabled = !hasAvailableBooks;
        }
    }

    function createRowElement() {
        const div = document.createElement('div');
        div.className = 'exemplar-row d-flex flex-wrap flex-md-nowrap align-items-center gap-2';
        div.innerHTML = `
            <span class="row-number-badge">1</span>
            <div class="book-picker-wrapper">
                <div class="input-group input-group-sm">
                    <span class="input-group-text bg-white text-muted border-end-0">
                        <i class="bi bi-search"></i>
                    </span>
                    <input type="text" class="form-control border-start-0 book-search-input"
                           placeholder="Cari judul buku / kode eksemplar..." autocomplete="off">
                    <button type="button" class="btn btn-outline-secondary btn-clear-book d-none" title="Ganti Buku">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </div>
                <div class="book-search-dropdown"></div>
            </div>
            <div class="exemplar-select-wrapper">
                <select name="exemplar_ids[]" class="form-select form-select-sm exemplar-select" required disabled>
                    <option value="">-- Kode Eksemplar --</option>
                </select>
            </div>
            <div class="flex-shrink-0">
                <button type="button" class="btn btn-outline-danger btn-sm btn-smooth btn-remove-row" title="Hapus Baris">
                    <i class="bi bi-trash"></i>
                </button>
            </div>
        `;
        return div;
    }

    container.querySelectorAll('.exemplar-row').forEach(row => {
        const initId = row.dataset.initialExemplar;
        if (initId) {
            const group = findGroupByExemplarId(initId);
            if (group) {
                row.dataset.bookId = group.book_id;
                row.querySelector('.book-search-input').value = group.title;
                populateExemplarSelect(row, group, initId);
            }
        }
    });

    btnAddRow.addEventListener('click', function () {
        const quota = getMemberQuotaInfo();
        const rows = container.querySelectorAll('.exemplar-row');
        if (!quota.hasMember) return;
        if (rows.length >= quota.remaining) {
            alert(`Sisa kuota peminjaman anggota ini hanya ${quota.remaining} buku.`);
            return;
        }
        container.appendChild(createRowElement());
        syncExemplarRows();
    });

    container.addEventListener('focusin', function (e) {
        if (e.target.classList.contains('book-search-input') && !e.target.disabled) {
            const row = e.target.closest('.exemplar-row');
            document.querySelectorAll('.book-search-dropdown.show').forEach(d => d.classList.remove('show'));
            renderBookDropdown(row, e.target.value);
        }
    });

    container.addEventListener('input', function (e) {
        if (e.target.classList.contains('book-search-input') && !e.target.disabled) {
            const row = e.target.closest('.exemplar-row');
            if (row.dataset.bookId) {
                const group = bookGroups.find(g => String(g.book_id) === String(row.dataset.bookId));
                if (!group || e.target.value !== group.title) {
                    delete row.dataset.bookId;
                    populateExemplarSelect(row, null);
                    row.querySelector('.exemplar-select').disabled = true;
                    toggleClearButton(row, false);
                }
            }
            renderBookDropdown(row, e.target.value);
        }
    });

    container.addEventListener('click', function (e) {
        const item = e.target.closest('.book-dropdown-item');
        if (item && !item.classList.contains('disabled')) {
            const row = item.closest('.exemplar-row');
            const bookId = item.getAttribute('data-book-id');
            const group = bookGroups.find(g => String(g.book_id) === String(bookId));
            if (group) {
                row.dataset.bookId = group.book_id;
                row.querySelector('.book-search-input').value = group.title;
                row.querySelector('.book-search-dropdown').classList.remove('show');
                populateExemplarSelect(row, group);
                syncExemplarRows();
            }
            return;
        }

        const clearBtn = e.target.closest('.btn-clear-book');
        if (clearBtn) {
            const row = clearBtn.closest('.exemplar-row');
            delete row.dataset.bookId;
            const input = row.querySelector('.book-search-input');
            input.value = '';
            populateExemplarSelect(row, null);
            syncExemplarRows();
            input.focus();
            return;
        }

        const removeBtn = e.target.closest('.btn-remove-row');
        if (removeBtn && !removeBtn.disabled) {
            removeBtn.closest('.exemplar-row').remove();
            syncExemplarRows();
        }
    });

    container.addEventListener('change', function (e) {
        if (e.target.classList.contains('exemplar-select')) {
            syncExemplarRows();
        }
    });

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.book-picker-wrapper')) {
            document.querySelectorAll('.book-search-dropdown.show').forEach(d => d.classList.remove('show'));
        }
    });

    memberSelect.addEventListener('change', syncExemplarRows);

    function updateDurasi() {
        if (!tglPinjamInput.value) return;
        tglJatuhTempoInput.min = tglPinjamInput.value;

        if (!tglJatuhTempoInput.value) return;
        const d1 = new Date(tglPinjamInput.value + 'T00:00:00');
        const d2 = new Date(tglJatuhTempoInput.value + 'T00:00:00');
        const diffDays = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));

        if (diffDays >= 0) {
            durasiInfo.textContent = `Durasi peminjaman: ${diffDays} hari kalender`;
            durasiInfo.className = 'form-text small text-muted';
        } else {
            durasiInfo.textContent = 'Tanggal jatuh tempo tidak boleh lebih awal dari tanggal pinjam!';
            durasiInfo.className = 'form-text small text-danger fw-semibold';
        }
    }

    tglPinjamInput.addEventListener('change', function () {
        if (this.value) {
            tglJatuhTempoInput.min = this.value;
            if (!tglJatuhTempoInput.value || tglJatuhTempoInput.value < this.value) {
                const nextWeek = new Date(this.value + 'T00:00:00');
                nextWeek.setDate(nextWeek.getDate() + 7);
                tglJatuhTempoInput.value = nextWeek.toISOString().split('T')[0];
            }
        }
        updateDurasi();
    });

    tglJatuhTempoInput.addEventListener('change', updateDurasi);
    tglJatuhTempoInput.addEventListener('input', updateDurasi);

    form.addEventListener('submit', function (e) {
        if (tglJatuhTempoInput.value < tglPinjamInput.value) {
            e.preventDefault();
            updateDurasi();
            tglJatuhTempoInput.focus();
            alert('Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam!');
            return;
        }

        const selects = Array.from(container.querySelectorAll('.exemplar-select'));
        const hasEmpty = selects.some(s => !s.value);
        if (hasEmpty) {
            e.preventDefault();
            alert('Pastikan setiap baris sudah memilih judul buku dan kode eksemplar!');
        }
    });

    syncExemplarRows();
    updateDurasi();
});
</script>
@endpush