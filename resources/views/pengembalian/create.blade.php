@extends('layouts.app')

@section('title', 'Proses Pengembalian')
@section('page-title', 'Form Pengembalian Buku')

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

    .formal-card {
        border: 1px solid var(--lib-border);
        border-radius: 1rem;
        background: var(--lib-surface);
        box-shadow: 0 4px 14px -2px rgba(15, 23, 42, 0.04);
        overflow: hidden;
    }

    .formal-card-header {
        background-color: #f8fafc;
        border-bottom: 1px solid var(--lib-border);
        padding: 1.1rem 1.4rem;
    }

    .step-badge {
        width: 28px;
        height: 28px;
        border-radius: 0.55rem;
        background: var(--lib-primary);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.82rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .form-label {
        font-size: 0.84rem;
        font-weight: 600;
        color: #1e293b;
        margin-bottom: 0.35rem;
    }

    .form-control, .form-select {
        border-radius: 0.6rem;
        border: 1px solid #cbd5e1;
        padding: 0.52rem 0.85rem;
        font-size: 0.9rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus, .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    /* Field Terkunci Total (Tidak Bisa Diklik) */
    .locked-field-group {
        pointer-events: none;
        user-select: none;
        cursor: not-allowed;
    }
    .locked-field-group .form-control:disabled {
        background-color: #f1f5f9;
        color: var(--lib-primary);
        opacity: 1;
    }

    /* Info Strip Transaksi Utama */
    .trx-summary-strip {
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 0.85rem;
        padding: 1rem 1.25rem;
    }
    .trx-meta-label {
        font-size: 0.72rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        color: #64748b;
        margin-bottom: 0.2rem;
    }
    .trx-meta-value {
        font-size: 0.96rem;
        font-weight: 700;
        color: #0f172a;
    }

    /* Panel Tambah Buku Lain */
    .add-extra-panel {
        background-color: #f8fafc;
        border: 1px dashed #93c5fd;
        border-radius: 0.85rem;
        padding: 1rem 1.15rem;
    }

    /* Tabel Eksemplar Dikembalikan */
    .return-table thead th {
        background-color: #f1f5f9;
        color: #475569;
        font-size: 0.74rem;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        border-bottom: 1px solid #cbd5e1;
        padding: 0.75rem 0.8rem;
        white-space: nowrap;
    }
    .return-table tbody td {
        padding: 0.85rem 0.8rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f5f9;
        font-size: 0.88rem;
    }
    .return-table tbody tr:hover {
        background-color: #fafcff;
    }

    .code-pill {
        display: inline-block;
        font-family: ui-monospace, SFMono-Regular, Menlo, Monaco, Consolas, monospace;
        font-size: 0.78rem;
        font-weight: 700;
        color: var(--lib-primary);
        background: #eff6ff;
        border: 1px solid #bfdbfe;
        padding: 0.2rem 0.55rem;
        border-radius: 0.45rem;
    }

    /* Ringkasan Tagihan Denda */
    .billing-summary-box {
        background: #f8fafc;
        border: 1px solid #e2e8f0;
        border-radius: 0.9rem;
        padding: 1.15rem 1.35rem;
    }
    .billing-card-mini {
        background: #ffffff;
        border: 1px solid #e2e8f0;
        border-radius: 0.75rem;
        padding: 0.8rem 1rem;
        height: 100%;
    }
    .billing-card-total {
        background: linear-gradient(135deg, #fff1f2 0%, #ffe4e6 100%);
        border: 1px solid #fecdd3;
        border-radius: 0.75rem;
        padding: 0.8rem 1.1rem;
        height: 100%;
    }

    .btn-smooth {
        border-radius: 0.65rem;
        transition: var(--smooth-transition);
        font-weight: 600;
    }
    .btn-smooth:hover {
        transform: translateY(-1px);
    }
</style>
@endpush

@section('content')
{{-- Bar Navigasi Atas --}}
<div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-4">
    <a href="{{ route('pengembalian.index') }}" class="btn btn-back-formal btn-sm px-3 py-2 shadow-sm">
        <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat Pengembalian
    </a>
    <span class="small text-muted">
        <i class="bi bi-info-circle me-1"></i> Denda keterlambatan &amp; kerusakan dihitung otomatis per eksemplar buku
    </span>
</div>

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Periksa kembali input berikut:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $err)
                <li>{{ $err }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- STEP 1: Pilih Transaksi Peminjaman Utama --}}
<div class="formal-card mb-4">
    <div class="formal-card-header d-flex align-items-center gap-3">
        <span class="step-badge">1</span>
        <div>
            <h6 class="mb-0 fw-bold text-dark">Pilih Transaksi Peminjaman Aktif</h6>
            <small class="text-muted">Pilih kode peminjaman utama yang akan diproses pengembaliannya</small>
        </div>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('pengembalian.create') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-lg-9">
                <label for="peminjamanSelect" class="form-label">Transaksi Peminjaman Aktif <span class="text-danger">*</span></label>
                <select name="peminjaman_id" id="peminjamanSelect" class="form-select" required>
                    <option value="">-- Pilih Kode Peminjaman / Nama Anggota --</option>
                    @foreach ($peminjamanAktif as $pinjam)
                        @php
                            $jt = \Carbon\Carbon::parse($pinjam->tanggal_jatuh_tempo)->startOfDay();
                            $today = \Carbon\Carbon::now()->startOfDay();
                            $telat = $today->gt($jt) ? $jt->diffInDays($today) : 0;
                            $jmlBuku = $pinjam->details->count();
                        @endphp
                        <option value="{{ $pinjam->id }}" {{ (string) request('peminjaman_id') === (string) $pinjam->id ? 'selected' : '' }}>
                            {{ $pinjam->kode_peminjaman }} — {{ $pinjam->member->user->nama_lengkap ?? 'Anggota' }}
                            ({{ $jmlBuku }} Buku &bull; Jatuh Tempo: {{ $jt->format('d M Y') }}{{ $telat > 0 ? " • Telat {$telat} Hari" : ' • Tepat Waktu' }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-lg-3 d-grid">
                <button type="submit" class="btn btn-primary btn-smooth py-2 shadow-sm">
                    <i class="bi bi-arrow-down-circle me-1"></i> Muat Data Pinjaman
                </button>
            </div>
        </form>
    </div>
</div>

{{-- STEP 2: Pemeriksaan Fisik Buku & Perhitungan Denda --}}
@if ($selectedPeminjaman)
<form action="{{ route('pengembalian.store') }}" method="POST" id="returnForm">
    @csrf
    <input type="hidden" name="peminjaman_id" value="{{ $selectedPeminjaman->id }}">

    <div class="formal-card mb-4">
        <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
            <div class="d-flex align-items-center gap-3">
                <span class="step-badge">2</span>
                <div>
                    <h6 class="mb-0 fw-bold text-dark">Pemeriksaan Fisik Buku &amp; Perhitungan Denda</h6>
                    <small class="text-muted">Bisa mengembalikan lebih dari 1 buku sekaligus (baik dari transaksi sama maupun transaksi aktif lain)</small>
                </div>
            </div>
            <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 px-3 py-2 rounded-pill fw-semibold" id="badgeTotalBuku">
                <i class="bi bi-journal-check me-1"></i> {{ $selectedPeminjaman->details->count() }} Buku Dikembalikan
            </span>
        </div>

        <div class="card-body p-4">
            {{-- Info Strip Transaksi Utama --}}
            @php
                $utamaPinjam = \Carbon\Carbon::parse($selectedPeminjaman->tanggal_pinjam);
                $utamaTempo = \Carbon\Carbon::parse($selectedPeminjaman->tanggal_jatuh_tempo);
            @endphp
            <div class="trx-summary-strip mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-6 col-md-3">
                        <div class="trx-meta-label">Kode Peminjaman Utama</div>
                        <div class="trx-meta-value text-primary">{{ $selectedPeminjaman->kode_peminjaman }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="trx-meta-label">Nama Anggota</div>
                        <div class="trx-meta-value">{{ $selectedPeminjaman->member->user->nama_lengkap ?? '-' }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="trx-meta-label">Tanggal Pinjam</div>
                        <div class="trx-meta-value">{{ $utamaPinjam->format('d M Y') }}</div>
                    </div>
                    <div class="col-6 col-md-3">
                        <div class="trx-meta-label">Batas Jatuh Tempo Utama</div>
                        <div class="trx-meta-value d-flex align-items-center gap-2 flex-wrap">
                            <span class="text-danger">{{ $utamaTempo->format('d M Y') }}</span>
                            <span id="badgeStatusUtama" class="badge {{ $estimasiTerlambat > 0 ? 'bg-danger' : 'bg-success' }}">
                                {{ $estimasiTerlambat > 0 ? "Telat {$estimasiTerlambat} Hari" : 'Tepat Waktu' }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Metadata Pengembalian --}}
            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label class="form-label">Kode Pengembalian <span class="text-danger">*</span></label>
                    <input type="hidden" name="kode_pengembalian" value="{{ old('kode_pengembalian', $autoKode) }}">
                    <div style="cursor: not-allowed;">
                        <div class="input-group locked-field-group">
                            <span class="input-group-text bg-light text-muted"><i class="bi bi-lock-fill"></i></span>
                            <input type="text"
                                   class="form-control fw-bold"
                                   value="{{ old('kode_pengembalian', $autoKode) }}"
                                   disabled tabindex="-1" aria-disabled="true">
                        </div>
                    </div>
                    <small class="text-muted" style="font-size: 0.75rem;">Kode otomatis dari sistem (terkunci &amp; tidak dapat diklik)</small>
                </div>

                <div class="col-md-4">
                    <label for="tanggal_kembali" class="form-label">Tanggal Buku Dikembalikan <span class="text-danger">*</span></label>
                    <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                           class="form-control"
                           value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                           max="{{ date('Y-m-d') }}" required>
                    <small class="text-muted" style="font-size: 0.75rem;">Menghitung otomatis keterlambatan tiap buku di tabel</small>
                </div>

                <div class="col-md-4">
                    <label for="tarif_denda_per_hari" class="form-label">Tarif Denda Keterlambatan / Hari (Rp)</label>
                    <div class="input-group">
                        <span class="input-group-text fw-semibold">Rp</span>
                        <input type="number" id="tarif_denda_per_hari" name="tarif_denda_per_hari"
                               class="form-control fw-semibold"
                               value="{{ old('tarif_denda_per_hari', 1000) }}" min="0" step="500">
                    </div>
                    <small class="text-danger fw-medium" id="infoTelatUtama" style="font-size: 0.76rem;">
                        {{ $estimasiTerlambat > 0 ? "Transaksi utama telat {$estimasiTerlambat} hari" : 'Transaksi utama tidak terlambat' }}
                    </small>
                </div>

                <div class="col-12">
                    <label for="catatan" class="form-label">Catatan Umum Pengembalian</label>
                    <input type="text" id="catatan" name="catatan" class="form-control"
                           value="{{ old('catatan') }}"
                           placeholder="Catatan tambahan transaksi pengembalian (opsional)...">
                </div>
            </div>

            {{-- Panel Tambah Buku Lain ke Daftar Pengembalian --}}
            <div class="add-extra-panel mb-4">
                <label for="extraBookSelect" class="form-label text-primary mb-2">
                    <i class="bi bi-plus-circle-fill me-1"></i> Tambah Buku / Eksemplar Lain ke Daftar Pengembalian (Opsional)
                </label>
                <div class="row g-2 align-items-center">
                    <div class="col-md-9">
                        <select id="extraBookSelect" class="form-select bg-white">
                            <option value="">-- Pilih buku/eksemplar lain yang sedang dipinjam untuk digabung --</option>
                            @foreach ($semuaDetailDipinjam as $det)
                                @php
                                    $p = $det->peminjaman;
                                    $jtDet = \Carbon\Carbon::parse($p->tanggal_jatuh_tempo)->startOfDay();
                                    $todayDet = \Carbon\Carbon::now()->startOfDay();
                                    $telatDet = $todayDet->gt($jtDet) ? $jtDet->diffInDays($todayDet) : 0;
                                    $hargaDet = (float) ($det->exemplar->book->harga ?? 0);
                                    $memberName = $p->member->user->nama_lengkap ?? 'Anggota';
                                    $isSameMember = (int) $p->member_id === (int) $selectedPeminjaman->member_id;
                                @endphp
                                <option value="{{ $det->id }}"
                                        data-kode-eksemplar="{{ $det->exemplar->kode_eksemplar ?? '-' }}"
                                        data-kode-trx="{{ $p->kode_peminjaman }}"
                                        data-member-name="{{ $memberName }}"
                                        data-same-member="{{ $isSameMember ? '1' : '0' }}"
                                        data-judul="{{ $det->exemplar->book->title ?? '-' }}"
                                        data-harga="{{ $hargaDet }}"
                                        data-tgl-pinjam="{{ \Carbon\Carbon::parse($p->tanggal_pinjam)->format('Y-m-d') }}"
                                        data-jatuh-tempo="{{ $jtDet->format('Y-m-d') }}"
                                        data-jatuh-tempo-label="{{ $jtDet->format('d M Y') }}">
                                    [{{ $p->kode_peminjaman }}] {{ $det->exemplar->kode_eksemplar ?? '-' }} — {{ $det->exemplar->book->title ?? '-' }}
                                    ({{ $memberName }} • Tempo: {{ $jtDet->format('d M Y') }}{{ $telatDet > 0 ? " • Telat {$telatDet} Hr" : '' }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3 d-grid">
                        <button type="button" id="btnAddExtraBook" class="btn btn-primary btn-smooth py-2">
                            <i class="bi bi-plus-lg me-1"></i> Tambah ke Daftar
                        </button>
                    </div>
                </div>
                <small class="text-muted d-block mt-1" style="font-size: 0.75rem;">
                    Sistem otomatis memisahkan kode bukti pengembalian per transaksi (`TRX`) dan menghitung keterlambatan sesuai jatuh tempo masing-masing buku.
                </small>
            </div>

            {{-- Header Tabel Daftar Eksemplar --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <h6 class="mb-0 fw-bold text-dark">
                    <i class="bi bi-check2-square text-primary me-1"></i> Daftar Eksemplar yang Dikembalikan
                </h6>
                <small class="text-muted">
                    <strong>Telat</strong> = Hari Telat &times; Tarif/Hari &bull;
                    <strong>Rusak</strong> = % &times; Harga Buku &bull;
                    <strong>Hilang</strong> = 100% Harga Buku
                </small>
            </div>

            {{-- Tabel Eksemplar --}}
            <div class="table-responsive border rounded-3 mb-4">
                <table class="table return-table mb-0" id="returnItemsTable">
                    <thead>
                        <tr>
                            <th>Eksemplar &amp; Transaksi</th>
                            <th>Judul &amp; Harga Patokan</th>
                            <th>Jatuh Tempo &amp; Telat</th>
                            <th style="min-width: 175px;">Kondisi Kembali <span class="text-danger">*</span></th>
                            <th style="width: 105px;">Persen Denda</th>
                            <th style="min-width: 155px;">Rincian Denda Item</th>
                            <th style="min-width: 170px;">Catatan Kondisi</th>
                            <th class="text-center" style="width: 55px;">Hapus</th>
                        </tr>
                    </thead>
                    <tbody id="returnItemsBody">
                        @foreach ($selectedPeminjaman->details as $idx => $detail)
                            @php
                                $hargaBuku = (float) ($detail->exemplar->book->harga ?? 0);
                                $jtItem = \Carbon\Carbon::parse($selectedPeminjaman->tanggal_jatuh_tempo)->startOfDay();
                                $tpItem = \Carbon\Carbon::parse($selectedPeminjaman->tanggal_pinjam)->startOfDay();
                            @endphp
                            <tr class="return-item-row"
                                data-detail-id="{{ $detail->id }}"
                                data-harga="{{ $hargaBuku }}"
                                data-tgl-pinjam="{{ $tpItem->format('Y-m-d') }}"
                                data-jatuh-tempo="{{ $jtItem->format('Y-m-d') }}">
                                <td>
                                    <input type="hidden" name="items[{{ $idx }}][detail_peminjaman_id]" value="{{ $detail->id }}" class="input-detail-id">
                                    <span class="code-pill">{{ $detail->exemplar->kode_eksemplar ?? '-' }}</span>
                                    <div class="small fw-semibold text-dark mt-1">{{ $selectedPeminjaman->kode_peminjaman }}</div>
                                    <div class="text-muted" style="font-size: 0.74rem;">
                                        <i class="bi bi-person me-1"></i>{{ $selectedPeminjaman->member->user->nama_lengkap ?? '-' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $detail->exemplar->book->title ?? '-' }}</div>
                                    <div class="small text-primary fw-medium">
                                        Harga Patokan: Rp {{ number_format($hargaBuku, 0, ',', '.') }}
                                    </div>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark">{{ $jtItem->format('d M Y') }}</div>
                                    <div class="mt-1">
                                        <span class="badge bg-secondary-subtle text-secondary item-late-badge">0 Hari</span>
                                    </div>
                                    <div class="small text-danger fw-semibold mt-1 item-late-fee-text">Telat: Rp 0</div>
                                </td>
                                <td>
                                    <select name="items[{{ $idx }}][kondisi_kembali]" class="form-select form-select-sm select-kondisi" required>
                                        <option value="dikembalikan baik" selected>Dikembalikan Baik</option>
                                        <option value="dikembalikan rusak">Dikembalikan Rusak</option>
                                        <option value="dinyatakan hilang">Dinyatakan Hilang</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="items[{{ $idx }}][persen_denda]"
                                               class="form-control text-center input-persen bg-light"
                                               value="0" min="0" max="100" readonly>
                                        <span class="input-group-text">%</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number" name="items[{{ $idx }}][denda_tambahan]"
                                               class="form-control fw-semibold input-denda-tambahan bg-light"
                                               value="0" min="0" readonly>
                                    </div>
                                    <div class="small text-muted mt-1 item-subtotal-label" style="font-size: 0.74rem;">
                                        Total Item: <strong class="text-dark">Rp 0</strong>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="items[{{ $idx }}][notes]"
                                           class="form-control form-control-sm input-notes"
                                           placeholder="Keterangan kondisi...">
                                </td>
                                <td class="text-center">
                                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Hapus baris">
                                        <i class="bi bi-x-lg"></i>
                                    </button>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Ringkasan Tagihan Denda --}}
            <div class="billing-summary-box mb-4">
                <div class="row g-3 align-items-stretch">
                    <div class="col-md-4">
                        <div class="billing-card-mini">
                            <div class="small text-muted fw-semibold">Subtotal Denda Keterlambatan</div>
                            <div class="fs-5 fw-bold text-dark mt-1" id="subtotalTelatDisplay">Rp 0</div>
                            <div class="text-muted" style="font-size: 0.75rem;" id="detailTelatSummary">Akumulasi telat seluruh buku</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="billing-card-mini">
                            <div class="small text-muted fw-semibold">Subtotal Denda Rusak / Hilang</div>
                            <div class="fs-5 fw-bold text-dark mt-1" id="subtotalKondisiDisplay">Rp 0</div>
                            <div class="text-muted" style="font-size: 0.75rem;">Ganti rugi kerusakan / kehilangan</div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="billing-card-total d-flex flex-column justify-content-center">
                            <div class="small text-danger fw-bold text-uppercase" style="letter-spacing: 0.3px;">Estimasi Total Tagihan Denda</div>
                            <div class="fs-4 fw-bold text-danger mt-1" id="grandTotalDendaDisplay">Rp 0</div>
                            <div class="text-danger text-opacity-75" style="font-size: 0.75rem;">Otomatis tercatat di menu Data Denda</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Tombol Aksi --}}
            <div class="d-flex flex-wrap align-items-center gap-2">
                <button type="submit" class="btn btn-success btn-smooth px-4 py-2 shadow-sm" id="btnSubmitReturn">
                    <i class="bi bi-check-circle me-1"></i> Selesaikan Pengembalian
                </button>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-smooth px-4 py-2">
                    Batal
                </a>
            </div>
        </div>
    </div>
</form>
@endif
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const returnForm = document.getElementById('returnForm');
    if (!returnForm) return;

    const tanggalKembaliInput = document.getElementById('tanggal_kembali');
    const tarifPerHariInput = document.getElementById('tarif_denda_per_hari');
    const tbody = document.getElementById('returnItemsBody');
    const extraBookSelect = document.getElementById('extraBookSelect');
    const btnAddExtraBook = document.getElementById('btnAddExtraBook');
    const badgeTotalBuku = document.getElementById('badgeTotalBuku');

    const utamaJatuhTempo = "{{ $selectedPeminjaman ? \Carbon\Carbon::parse($selectedPeminjaman->tanggal_jatuh_tempo)->format('Y-m-d') : '' }}";
    const badgeStatusUtama = document.getElementById('badgeStatusUtama');
    const infoTelatUtama = document.getElementById('infoTelatUtama');

    function formatRupiah(angka) {
        return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
    }

    function parseYmdToUtc(ymd) {
        if (!ymd) return null;
        const parts = ymd.split('-').map(Number);
        if (parts.length !== 3) return null;
        return Date.UTC(parts[0], parts[1] - 1, parts[2]);
    }

    function hitungHariTelat(tglKembaliYmd, jatuhTempoYmd) {
        const kembaliUtc = parseYmdToUtc(tglKembaliYmd);
        const tempoUtc = parseYmdToUtc(jatuhTempoYmd);
        if (!kembaliUtc || !tempoUtc || kembaliUtc <= tempoUtc) return 0;
        return Math.floor((kembaliUtc - tempoUtc) / (1000 * 60 * 60 * 24));
    }

    function reindexRows() {
        const rows = tbody.querySelectorAll('tr.return-item-row');
        rows.forEach((row, index) => {
            row.querySelector('.input-detail-id').name = `items[${index}][detail_peminjaman_id]`;
            row.querySelector('.select-kondisi').name = `items[${index}][kondisi_kembali]`;
            row.querySelector('.input-persen').name = `items[${index}][persen_denda]`;
            row.querySelector('.input-denda-tambahan').name = `items[${index}][denda_tambahan]`;
            row.querySelector('.input-notes').name = `items[${index}][notes]`;
        });
        if (badgeTotalBuku) {
            badgeTotalBuku.innerHTML = `<i class="bi bi-journal-check me-1"></i> ${rows.length} Buku Dikembalikan`;
        }
        syncExtraDropdownDisabled();
    }

    function syncExtraDropdownDisabled() {
        if (!extraBookSelect) return;
        const activeIds = new Set(
            Array.from(tbody.querySelectorAll('tr.return-item-row')).map(r => r.dataset.detailId)
        );
        Array.from(extraBookSelect.options).forEach(opt => {
            if (!opt.value) return;
            opt.disabled = activeIds.has(opt.value);
        });
    }

    function recalculateAll() {
        const tglKembali = tanggalKembaliInput.value;
        const tarifPerHari = Math.max(0, parseFloat(tarifPerHariInput.value) || 0);

        const telatUtama = hitungHariTelat(tglKembali, utamaJatuhTempo);
        if (badgeStatusUtama) {
            badgeStatusUtama.className = telatUtama > 0 ? 'badge bg-danger' : 'badge bg-success';
            badgeStatusUtama.textContent = telatUtama > 0 ? `Telat ${telatUtama} Hari` : 'Tepat Waktu';
        }
        if (infoTelatUtama) {
            infoTelatUtama.className = telatUtama > 0 ? 'text-danger fw-medium' : 'text-success fw-medium';
            infoTelatUtama.textContent = telatUtama > 0
                ? `Transaksi utama telat ${telatUtama} hari`
                : 'Transaksi utama tidak terlambat';
        }

        let totalDendaTelat = 0;
        let totalDendaKondisi = 0;
        let jumlahBukuTelat = 0;

        const rows = tbody.querySelectorAll('tr.return-item-row');
        rows.forEach(row => {
            const harga = parseFloat(row.dataset.harga) || 0;
            const jatuhTempo = row.dataset.jatuhTempo;
            const kondisi = row.querySelector('.select-kondisi').value;
            const persenInput = row.querySelector('.input-persen');
            const dendaTambahanInput = row.querySelector('.input-denda-tambahan');
            const lateBadge = row.querySelector('.item-late-badge');
            const lateFeeText = row.querySelector('.item-late-fee-text');
            const subtotalLabel = row.querySelector('.item-subtotal-label');

            const hariTelat = hitungHariTelat(tglKembali, jatuhTempo);
            const dendaTelatItem = hariTelat * tarifPerHari;
            totalDendaTelat += dendaTelatItem;
            if (hariTelat > 0) jumlahBukuTelat++;

            if (hariTelat > 0) {
                lateBadge.className = 'badge bg-danger item-late-badge';
                lateBadge.textContent = `Telat ${hariTelat} Hari`;
            } else {
                lateBadge.className = 'badge bg-success bg-opacity-10 text-success item-late-badge';
                lateBadge.textContent = 'Tepat Waktu';
            }
            lateFeeText.textContent = `Telat: ${formatRupiah(dendaTelatItem)}`;

            let dendaKondisiItem = 0;
            if (kondisi === 'dikembalikan baik') {
                persenInput.value = 0;
                persenInput.readOnly = true;
                persenInput.classList.add('bg-light');
                dendaTambahanInput.value = 0;
                dendaTambahanInput.readOnly = true;
                dendaTambahanInput.classList.add('bg-light');
            } else if (kondisi === 'dikembalikan rusak') {
                persenInput.readOnly = false;
                persenInput.classList.remove('bg-light');
                if (parseFloat(persenInput.value) === 0 || parseFloat(persenInput.value) === 100) {
                    persenInput.value = 50;
                }
                const persen = Math.min(100, Math.max(0, parseFloat(persenInput.value) || 0));
                if (harga > 0) {
                    dendaKondisiItem = Math.round((harga * persen) / 100);
                    dendaTambahanInput.value = dendaKondisiItem;
                    dendaTambahanInput.readOnly = true;
                    dendaTambahanInput.classList.add('bg-light');
                } else {
                    dendaTambahanInput.readOnly = false;
                    dendaTambahanInput.classList.remove('bg-light');
                    dendaKondisiItem = Math.max(0, parseFloat(dendaTambahanInput.value) || 0);
                }
            } else if (kondisi === 'dinyatakan hilang') {
                persenInput.value = 100;
                persenInput.readOnly = true;
                persenInput.classList.add('bg-light');
                if (harga > 0) {
                    dendaKondisiItem = Math.round(harga);
                    dendaTambahanInput.value = dendaKondisiItem;
                    dendaTambahanInput.readOnly = true;
                    dendaTambahanInput.classList.add('bg-light');
                } else {
                    dendaTambahanInput.readOnly = false;
                    dendaTambahanInput.classList.remove('bg-light');
                    dendaKondisiItem = Math.max(0, parseFloat(dendaTambahanInput.value) || 0);
                }
            }

            totalDendaKondisi += dendaKondisiItem;
            const totalItem = dendaTelatItem + dendaKondisiItem;
            subtotalLabel.innerHTML = `Total Item: <strong class="text-dark">${formatRupiah(totalItem)}</strong>`;
        });

        document.getElementById('subtotalTelatDisplay').textContent = formatRupiah(totalDendaTelat);
        document.getElementById('detailTelatSummary').textContent = jumlahBukuTelat > 0
            ? `${jumlahBukuTelat} buku terlambat × ${formatRupiah(tarifPerHari)}/hari`
            : 'Tidak ada buku yang terlambat';
        document.getElementById('subtotalKondisiDisplay').textContent = formatRupiah(totalDendaKondisi);
        document.getElementById('grandTotalDendaDisplay').textContent = formatRupiah(totalDendaTelat + totalDendaKondisi);
    }

    tbody.addEventListener('change', function (e) {
        if (e.target.classList.contains('select-kondisi')) {
            recalculateAll();
        }
    });

    tbody.addEventListener('input', function (e) {
        if (e.target.classList.contains('input-persen') || e.target.classList.contains('input-denda-tambahan')) {
            recalculateAll();
        }
    });

    tbody.addEventListener('click', function (e) {
        const removeBtn = e.target.closest('.btn-remove-row');
        if (!removeBtn) return;

        const rows = tbody.querySelectorAll('tr.return-item-row');
        if (rows.length <= 1) {
            alert('Minimal harus terdapat 1 buku dalam daftar pengembalian.');
            return;
        }
        removeBtn.closest('tr').remove();
        reindexRows();
        recalculateAll();
    });

    if (btnAddExtraBook && extraBookSelect) {
        btnAddExtraBook.addEventListener('click', function () {
            const selectedOpt = extraBookSelect.options[extraBookSelect.selectedIndex];
            if (!selectedOpt || !selectedOpt.value) {
                alert('Silakan pilih buku/eksemplar lain terlebih dahulu.');
                return;
            }

            const detailId = selectedOpt.value;
            if (tbody.querySelector(`tr.return-item-row[data-detail-id="${detailId}"]`)) {
                alert('Eksemplar buku tersebut sudah ada di dalam daftar.');
                return;
            }

            if (selectedOpt.dataset.sameMember === '0') {
                const lanjut = confirm(
                    `Perhatian: Buku ini dipinjam oleh anggota berbeda (${selectedOpt.dataset.memberName}). Tetap gabungkan pengembaliannya?`
                );
                if (!lanjut) return;
            }

            const harga = parseFloat(selectedOpt.dataset.harga) || 0;
            const tr = document.createElement('tr');
            tr.className = 'return-item-row';
            tr.dataset.detailId = detailId;
            tr.dataset.harga = harga;
            tr.dataset.tglPinjam = selectedOpt.dataset.tglPinjam;
            tr.dataset.jatuhTempo = selectedOpt.dataset.jatuhTempo;

            tr.innerHTML = `
                <td>
                    <input type="hidden" name="items[0][detail_peminjaman_id]" value="${detailId}" class="input-detail-id">
                    <span class="code-pill">${selectedOpt.dataset.kodeEksemplar}</span>
                    <div class="small fw-semibold text-dark mt-1">${selectedOpt.dataset.kodeTrx}</div>
                    <div class="text-muted" style="font-size: 0.74rem;">
                        <i class="bi bi-person me-1"></i>${selectedOpt.dataset.memberName}
                    </div>
                </td>
                <td>
                    <div class="fw-bold text-dark">${selectedOpt.dataset.judul}</div>
                    <div class="small text-primary fw-medium">
                        Harga Patokan: ${formatRupiah(harga)}
                    </div>
                </td>
                <td>
                    <div class="small fw-semibold text-dark">${selectedOpt.dataset.jatuhTempoLabel}</div>
                    <div class="mt-1">
                        <span class="badge bg-secondary-subtle text-secondary item-late-badge">0 Hari</span>
                    </div>
                    <div class="small text-danger fw-semibold mt-1 item-late-fee-text">Telat: Rp 0</div>
                </td>
                <td>
                    <select name="items[0][kondisi_kembali]" class="form-select form-select-sm select-kondisi" required>
                        <option value="dikembalikan baik" selected>Dikembalikan Baik</option>
                        <option value="dikembalikan rusak">Dikembalikan Rusak</option>
                        <option value="dinyatakan hilang">Dinyatakan Hilang</option>
                    </select>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <input type="number" name="items[0][persen_denda]"
                               class="form-control text-center input-persen bg-light"
                               value="0" min="0" max="100" readonly>
                        <span class="input-group-text">%</span>
                    </div>
                </td>
                <td>
                    <div class="input-group input-group-sm">
                        <span class="input-group-text">Rp</span>
                        <input type="number" name="items[0][denda_tambahan]"
                               class="form-control fw-semibold input-denda-tambahan bg-light"
                               value="0" min="0" readonly>
                    </div>
                    <div class="small text-muted mt-1 item-subtotal-label" style="font-size: 0.74rem;">
                        Total Item: <strong class="text-dark">Rp 0</strong>
                    </div>
                </td>
                <td>
                    <input type="text" name="items[0][notes]"
                           class="form-control form-control-sm input-notes"
                           placeholder="Keterangan kondisi...">
                </td>
                <td class="text-center">
                    <button type="button" class="btn btn-sm btn-outline-danger btn-remove-row" title="Hapus baris">
                        <i class="bi bi-x-lg"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
            extraBookSelect.value = '';
            reindexRows();
            recalculateAll();
        });
    }

    tanggalKembaliInput.addEventListener('change', recalculateAll);
    tarifPerHariInput.addEventListener('input', recalculateAll);

    const btnSubmitReturn = document.getElementById('btnSubmitReturn');
    returnForm.addEventListener('submit', function () {
        btnSubmitReturn.disabled = true;
        btnSubmitReturn.innerHTML = '<span class="spinner-border spinner-border-sm me-2"></span> Memproses Pengembalian...';
    });

    reindexRows();
    recalculateAll();
});
</script>
@endpush