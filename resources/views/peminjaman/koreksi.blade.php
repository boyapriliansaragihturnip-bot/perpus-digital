@extends('layouts.app')

@section('title', 'Koreksi Peminjaman - ' . $peminjaman->kode_peminjaman)
@section('page-title', 'Koreksi Transaksi Peminjaman')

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
</style>
@endpush

@section('content')
@php
    $tglPinjamVal = old('tanggal_pinjam', \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d'));
    $tglTempoVal = old('tanggal_jatuh_tempo', \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('Y-m-d'));

    $currentCount = is_countable($currentExemplarIds) ? count($currentExemplarIds) : 0;

    // Kelompokkan eksemplar berdasarkan judul buku (termasuk eksemplar yang sedang dipinjam transaksi ini)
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

    $selectedIds = old('exemplar_ids', $currentExemplarIds);
    if (empty($selectedIds)) {
        $selectedIds = [''];
    }
@endphp

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal Menyimpan Koreksi:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="formal-card">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h6 class="fw-bold mb-0">Koreksi Peminjaman: <span class="text-primary">{{ $peminjaman->kode_peminjaman }}</span></h6>
            <small class="text-muted">Perbaiki jika terjadi salah input anggota, tanggal, atau tambah/ganti eksemplar buku</small>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth bg-white">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>

    <div class="card-body p-4">
        <form action="{{ route('peminjaman.updateKoreksi', $peminjaman->id) }}" method="POST" id="formKoreksiPeminjaman">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label for="koreksi_member_id" class="form-label fw-semibold small">
                        Anggota Peminjam <span class="text-danger">*</span>
                    </label>
                    <select id="koreksi_member_id" name="member_id" class="form-select" required>
                        @foreach ($members as $member)
                            @php
                                $maxPinjam = (int) ($member->maksimal_peminjaman ?? 3);
                                $sedangPinjamTotal = (int) ($member->sedang_dipinjam_count ?? 0);
                                $isCurrentMember = ((int) $member->id === (int) $peminjaman->member_id);
                                // Kurangi buku transaksi ini agar tidak terhitung ganda
                                $dipinjamLain = $isCurrentMember
                                    ? max(0, $sedangPinjamTotal - $currentCount)
                                    : $sedangPinjamTotal;
                                $sisaKuotaTransaksi = max(0, $maxPinjam - $dipinjamLain);
                            @endphp
                            <option value="{{ $member->id }}"
                                    data-max="{{ $maxPinjam }}"
                                    data-other-borrowed="{{ $dipinjamLain }}"
                                    data-remaining="{{ $sisaKuotaTransaksi }}"
                                    {{ (int) old('member_id', $peminjaman->member_id) === (int) $member->id ? 'selected' : '' }}>
                                {{ $member->no_kartu_anggota }} — {{ $member->user->nama_lengkap ?? '-' }} (Pinjaman lain: {{ $dipinjamLain }}/{{ $maxPinjam }} | Maks transaksi ini: {{ $sisaKuotaTransaksi }} Buku)
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="col-md-3">
                    <label for="koreksi_tanggal_pinjam" class="form-label fw-semibold small">
                        Tanggal Pinjam <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="koreksi_tanggal_pinjam" name="tanggal_pinjam" class="form-control"
                           value="{{ $tglPinjamVal }}" required>
                </div>

                <div class="col-md-3">
                    <label for="koreksi_tanggal_jatuh_tempo" class="form-label fw-semibold small">
                        Jatuh Tempo <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="koreksi_tanggal_jatuh_tempo" name="tanggal_jatuh_tempo" class="form-control"
                           value="{{ $tglTempoVal }}" min="{{ $tglPinjamVal }}" required>
                    <div class="form-text small" id="koreksiDurasiInfo"></div>
                </div>
            </div>

            <div class="exemplar-panel mb-4">
                <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3">
                    <div class="d-flex flex-wrap align-items-center gap-2">
                        <label class="form-label fw-bold small mb-0">
                            <i class="bi bi-book me-1 text-primary"></i> Eksemplar Buku <span class="text-danger">*</span>
                        </label>
                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1" id="koreksiQuotaIndicator">
                            Memuat kuota...
                        </span>
                    </div>

                    <button type="button" class="btn btn-outline-primary btn-sm btn-smooth bg-white fw-semibold" id="btnAddKoreksiRow">
                        <i class="bi bi-plus-circle me-1"></i> Tambah Baris Buku
                    </button>
                </div>

                <div id="koreksiMemberNoticeBox" class="alert alert-info border-0 bg-primary bg-opacity-10 text-primary small py-2 px-3 mb-3 rounded-3">
                    Memuat informasi kuota anggota...
                </div>

                <div id="koreksiExemplarContainer"
                     class="d-flex flex-column gap-2"
                     data-has-books="{{ count($bookGroups) > 0 ? 'true' : 'false' }}"
                     data-book-groups="{{ json_encode($bookGroups) }}">
                    @foreach ($selectedIds as $idx => $exId)
                        <div class="exemplar-row d-flex flex-wrap flex-md-nowrap align-items-center gap-2" data-initial-exemplar="{{ $exId }}">
                            <span class="row-number-badge">{{ $idx + 1 }}</span>

                            <div class="book-picker-wrapper">
                                <div class="input-group input-group-sm">
                                    <span class="input-group-text bg-white text-muted border-end-0">
                                        <i class="bi bi-search"></i>
                                    </span>
                                    <input type="text"
                                           class="form-control border-start-0 book-search-input"
                                           placeholder="Cari judul buku / kode eksemplar..."
                                           autocomplete="off">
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
                        </div>
                    @endforeach
                </div>

                <small class="text-muted d-block mt-2">
                    Jika eksemplar diganti atau dihapus, stok buku lama otomatis kembali menjadi <strong>Available</strong>.
                </small>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" id="btnSubmitKoreksi" class="btn btn-warning btn-smooth fw-semibold px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Koreksi
                </button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-smooth px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const container = document.getElementById('koreksiExemplarContainer');
    const bookGroups = JSON.parse(container.getAttribute('data-book-groups') || '[]');
    const hasAvailableBooks = container.getAttribute('data-has-books') === 'true';
    const form = document.getElementById('formKoreksiPeminjaman');
    const memberSelect = document.getElementById('koreksi_member_id');
    const quotaIndicator = document.getElementById('koreksiQuotaIndicator');
    const memberNoticeBox = document.getElementById('koreksiMemberNoticeBox');
    const btnAddRow = document.getElementById('btnAddKoreksiRow');
    const btnSubmit = document.getElementById('btnSubmitKoreksi');
    const tglPinjamInput = document.getElementById('koreksi_tanggal_pinjam');
    const tglTempoInput = document.getElementById('koreksi_tanggal_jatuh_tempo');
    const durasiInfo = document.getElementById('koreksiDurasiInfo');

    function escapeHtml(str) {
        return String(str).replace(/[&<>"']/g, m => ({
            '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;'
        }[m]));
    }

    function getMemberQuotaInfo() {
        const opt = memberSelect.options[memberSelect.selectedIndex];
        return {
            hasMember: memberSelect.value !== '',
            max: parseInt(opt?.getAttribute('data-max') || '0', 10),
            otherBorrowed: parseInt(opt?.getAttribute('data-other-borrowed') || '0', 10),
            remaining: parseInt(opt?.getAttribute('data-remaining') || '0', 10),
        };
    }

    function toggleClearButton(row, show) {
        const clearBtn = row.querySelector('.btn-clear-book');
        const inputGroup = row.querySelector('.input-group');
        if (clearBtn) clearBtn.classList.toggle('d-none', !show);
        if (inputGroup) inputGroup.classList.toggle('has-clear-btn', show);
    }

    function findGroupByExemplarId(exId) {
        const target = String(exId);
        return bookGroups.find(g => g.exemplars.some(e => String(e.id) === target)) || null;
    }

    function getSelectedExemplarIds(excludeSelect = null) {
        return Array.from(container.querySelectorAll('.exemplar-select'))
            .filter(s => s !== excludeSelect && s.value !== '')
            .map(s => String(s.value));
    }

    function populateExemplarSelect(row, group, chosenId = '') {
        const select = row.querySelector('.exemplar-select');
        const usedIds = getSelectedExemplarIds(select);
        select.innerHTML = '';

        if (!group) {
            select.innerHTML = '<option value="">-- Kode Eksemplar --</option>';
            select.value = '';
            select.disabled = true;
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
        select.disabled = false;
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

    function syncRows() {
        const quota = getMemberQuotaInfo();
        let rows = Array.from(container.querySelectorAll('.exemplar-row'));

        // Pangkas baris berlebih jika melebihi sisa kuota anggota yang dipilih
        if (quota.hasMember && quota.remaining > 0 && rows.length > quota.remaining) {
            rows.slice(quota.remaining).forEach(r => r.remove());
            rows = Array.from(container.querySelectorAll('.exemplar-row'));
        }

        const canSelectBooks = quota.hasMember && quota.remaining > 0 && hasAvailableBooks;

        rows.forEach((row, idx) => {
            row.querySelector('.row-number-badge').textContent = idx + 1;
            const searchInput = row.querySelector('.book-search-input');
            const select = row.querySelector('.exemplar-select');
            const removeBtn = row.querySelector('.btn-remove-row');

            searchInput.disabled = !canSelectBooks;

            if (!canSelectBooks) {
                toggleClearButton(row, false);
                select.disabled = true;
            } else if (row.dataset.bookId) {
                const group = bookGroups.find(g => String(g.book_id) === String(row.dataset.bookId));
                populateExemplarSelect(row, group, select.value);
                toggleClearButton(row, true);
            } else {
                populateExemplarSelect(row, null);
                toggleClearButton(row, false);
            }

            removeBtn.disabled = !canSelectBooks || rows.length <= 1;
        });

        if (quota.remaining <= 0) {
            quotaIndicator.className = 'badge bg-danger bg-opacity-10 text-danger border border-danger-subtle px-2 py-1';
            quotaIndicator.textContent = `Kuota Penuh (${quota.otherBorrowed} / ${quota.max} di transaksi lain)`;
            memberNoticeBox.className = 'alert alert-danger border-0 bg-danger bg-opacity-10 text-danger small py-2 px-3 mb-3 rounded-3';
            memberNoticeBox.innerHTML = `<i class="bi bi-exclamation-octagon-fill me-1"></i> Anggota ini sudah meminjam <strong>${quota.otherBorrowed} buku</strong> di transaksi lain (maksimal ${quota.max} buku). Sisa kuota untuk transaksi ini <strong>0 buku</strong>.`;
            btnAddRow.disabled = true;
            btnSubmit.disabled = true;
        } else {
            quotaIndicator.className = 'badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-2 py-1';
            quotaIndicator.textContent = `${rows.length} / ${quota.remaining} Maks Buku (Pinjaman lain: ${quota.otherBorrowed}/${quota.max})`;
            memberNoticeBox.className = 'alert alert-success border-0 bg-success bg-opacity-10 text-success small py-2 px-3 mb-3 rounded-3';
            memberNoticeBox.innerHTML = `<i class="bi bi-check-circle-fill me-1"></i> Pinjaman lain anggota: <strong>${quota.otherBorrowed} buku</strong> dari batas maksimal <strong>${quota.max} buku</strong>. Maksimal pada transaksi koreksi ini: <strong>${quota.remaining} buku</strong>.`;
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

    // Inisialisasi pilihan buku saat halaman dibuka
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
        if (rows.length >= quota.remaining) {
            alert(`Maksimal buku untuk transaksi koreksi ini adalah ${quota.remaining} buku (sisa kuota anggota).`);
            return;
        }
        container.appendChild(createRowElement());
        syncRows();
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
                syncRows();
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
            syncRows();
            input.focus();
            return;
        }

        const removeBtn = e.target.closest('.btn-remove-row');
        if (removeBtn && !removeBtn.disabled) {
            removeBtn.closest('.exemplar-row').remove();
            syncRows();
        }
    });

    container.addEventListener('change', function (e) {
        if (e.target.classList.contains('exemplar-select')) {
            syncRows();
        }
    });

    memberSelect.addEventListener('change', syncRows);

    document.addEventListener('click', function (e) {
        if (!e.target.closest('.book-picker-wrapper')) {
            document.querySelectorAll('.book-search-dropdown.show').forEach(d => d.classList.remove('show'));
        }
    });

    function updateDurasi() {
        if (!tglPinjamInput.value) return;
        tglTempoInput.min = tglPinjamInput.value;
        if (!tglTempoInput.value) return;

        const d1 = new Date(tglPinjamInput.value + 'T00:00:00');
        const d2 = new Date(tglTempoInput.value + 'T00:00:00');
        const diffDays = Math.round((d2 - d1) / (1000 * 60 * 60 * 24));

        if (diffDays >= 0) {
            durasiInfo.textContent = `Durasi: ${diffDays} hari`;
            durasiInfo.className = 'form-text small text-muted';
        } else {
            durasiInfo.textContent = 'Tidak boleh sebelum tanggal pinjam!';
            durasiInfo.className = 'form-text small text-danger fw-semibold';
        }
    }

    tglPinjamInput.addEventListener('change', function () {
        if (this.value) {
            tglTempoInput.min = this.value;
            if (!tglTempoInput.value || tglTempoInput.value < this.value) {
                const nextWeek = new Date(this.value + 'T00:00:00');
                nextWeek.setDate(nextWeek.getDate() + 7);
                tglTempoInput.value = nextWeek.toISOString().split('T')[0];
            }
        }
        updateDurasi();
    });

    tglTempoInput.addEventListener('change', updateDurasi);
    tglTempoInput.addEventListener('input', updateDurasi);

    form.addEventListener('submit', function (e) {
        if (tglTempoInput.value < tglPinjamInput.value) {
            e.preventDefault();
            updateDurasi();
            tglTempoInput.focus();
            alert('Tanggal jatuh tempo tidak boleh sebelum tanggal pinjam!');
            return;
        }

        const quota = getMemberQuotaInfo();
        const selects = Array.from(container.querySelectorAll('.exemplar-select'));
        if (selects.length > quota.remaining) {
            e.preventDefault();
            alert(`Jumlah buku melebihi sisa kuota anggota (${quota.remaining} buku)!`);
            return;
        }

        if (selects.some(s => !s.value)) {
            e.preventDefault();
            alert('Pastikan setiap baris sudah memilih judul buku dan kode eksemplar!');
        }
    });

    syncRows();
    updateDurasi();
});
</script>
@endpush