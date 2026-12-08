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
        --smooth-transition: all 0.35s cubic-bezier(0.25, 0.8, 0.25, 1);
    }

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
        padding: 1.1rem 1.35rem;
    }

    .step-badge {
        width: 30px;
        height: 30px;
        border-radius: 0.55rem;
        background: linear-gradient(135deg, #0f172a, #1e3a8a);
        color: #ffffff;
        font-weight: 700;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        flex-shrink: 0;
    }

    .borrower-summary-box {
        background: linear-gradient(135deg, #f8fafc 0%, #eff6ff 100%);
        border: 1px solid #dbeafe;
        border-radius: 0.85rem;
        padding: 1rem 1.25rem;
    }

    .meta-label {
        font-size: 0.72rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        color: #64748b;
        font-weight: 700;
        margin-bottom: 0.15rem;
    }

    .copy-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #f1f5f9;
        color: #0f172a;
        border: 1px solid #cbd5e1;
        padding: 0.25rem 0.6rem;
        border-radius: 0.45rem;
        font-size: 0.82rem;
        font-weight: 600;
        display: inline-block;
    }

    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.76rem;
        text-transform: uppercase;
        letter-spacing: 0.4px;
        font-weight: 700;
        padding: 0.85rem 0.85rem;
        border-bottom: 1px solid var(--lib-border);
    }

    .table-formal tbody td {
        padding: 0.85rem 0.85rem;
        border-bottom: 1px solid #f1f5f9;
        color: #1e293b;
        font-size: 0.88rem;
    }

    .fine-summary-card {
        background-color: #f8fafc;
        border: 1px solid var(--lib-border);
        border-radius: 0.85rem;
        padding: 1.15rem 1.35rem;
    }

    .btn-smooth {
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
        font-weight: 500;
    }

    .btn-smooth:hover {
        transform: translateY(-1px);
    }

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
{{-- Notifikasi Validasi Error --}}
@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4 animate-section">
        <div class="fw-bold mb-1"><i class="bi bi-exclamation-triangle-fill me-1"></i> Gagal Memproses Pengembalian:</div>
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

{{-- Langkah 1: Pilih Transaksi Peminjaman Aktif --}}
<div class="formal-card mb-4 animate-section">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="step-badge">1</span>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Pilih Transaksi Peminjaman Aktif</h6>
                <small class="text-muted">Pilih kode peminjaman buku yang akan diproses pengembaliannya</small>
            </div>
        </div>
        <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-3">
            <i class="bi bi-arrow-left me-1"></i> Kembali ke Riwayat
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('pengembalian.create') }}" method="GET" class="row g-3 align-items-end">
            <div class="col-md-9">
                <label for="peminjaman_id" class="form-label small fw-semibold text-dark">
                    Transaksi Peminjaman Aktif <span class="text-danger">*</span>
                </label>
                <select id="peminjaman_id" name="peminjaman_id" class="form-select" onchange="this.form.submit()">
                    <option value="">-- Pilih Kode Peminjaman yang Akan Dikembalikan --</option>
                    @foreach ($peminjamanAktif as $trx)
                        <option value="{{ $trx->id }}" {{ ($selectedPeminjaman && $selectedPeminjaman->id == $trx->id) ? 'selected' : '' }}>
                            {{ $trx->kode_peminjaman }} — {{ $trx->member->user->nama_lengkap ?? '-' }} (Jatuh Tempo: {{ \Carbon\Carbon::parse($trx->tanggal_jatuh_tempo)->format('d/m/Y') }})
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary btn-smooth w-100 py-2 fw-semibold">
                    <i class="bi bi-arrow-repeat me-1"></i> Muat Data Pinjaman
                </button>
            </div>
        </form>
    </div>
</div>

{{-- Langkah 2: Pemeriksaan Buku & Perhitungan Denda --}}
@if ($selectedPeminjaman)
<div class="formal-card animate-section" style="animation-delay: 0.08s;">
    <div class="formal-card-header d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div class="d-flex align-items-center gap-2">
            <span class="step-badge">2</span>
            <div>
                <h6 class="mb-0 fw-bold text-dark">Pemeriksaan Fisik Buku & Perhitungan Denda</h6>
                <small class="text-muted">Periksa kondisi setiap eksemplar buku sebelum menyelesaikan pengembalian</small>
            </div>
        </div>
        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle px-3 py-2 rounded-pill">
            {{ $selectedPeminjaman->details->count() }} Buku Dipinjam
        </span>
    </div>

    <div class="card-body p-4">
        {{-- Ringkasan Peminjam --}}
        <div class="borrower-summary-box mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-sm-6 col-lg-3">
                    <div class="meta-label">Kode Peminjaman</div>
                    <div class="fw-bold text-primary">{{ $selectedPeminjaman->kode_peminjaman }}</div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="meta-label">Nama Anggota</div>
                    <div class="fw-bold text-dark">{{ $selectedPeminjaman->member->user->nama_lengkap ?? '-' }}</div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="meta-label">Tanggal Pinjam</div>
                    <div class="fw-semibold text-secondary">
                        {{ $selectedPeminjaman->tanggal_pinjam ? \Carbon\Carbon::parse($selectedPeminjaman->tanggal_pinjam)->format('d M Y') : '-' }}
                    </div>
                </div>
                <div class="col-sm-6 col-lg-3">
                    <div class="meta-label">Batas Jatuh Tempo</div>
                    <div id="jatuh_tempo_display" class="fw-bold {{ $estimasiTerlambat > 0 ? 'text-danger' : 'text-success' }}">
                        {{ \Carbon\Carbon::parse($selectedPeminjaman->tanggal_jatuh_tempo)->format('d M Y') }}
                        <span id="status_tempo_badge" class="badge {{ $estimasiTerlambat > 0 ? 'bg-danger' : 'bg-success' }} ms-1">
                            {{ $estimasiTerlambat > 0 ? 'Telat ' . $estimasiTerlambat . ' Hari' : 'Tepat Waktu' }}
                        </span>
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('pengembalian.store') }}" method="POST" id="formPengembalian">
            @csrf
            <input type="hidden" name="peminjaman_id" value="{{ $selectedPeminjaman->id }}">
            <input type="hidden" id="jatuh_tempo_raw" value="{{ \Carbon\Carbon::parse($selectedPeminjaman->tanggal_jatuh_tempo)->format('Y-m-d') }}">

            <div class="row g-3 mb-4">
                <div class="col-md-4">
                    <label for="kode_pengembalian" class="form-label small fw-semibold text-dark">
                        Kode Pengembalian <span class="text-danger">*</span>
                    </label>
                    <input type="text" id="kode_pengembalian" name="kode_pengembalian"
                           class="form-control bg-light fw-bold text-primary" value="{{ $autoKode }}" readonly required>
                </div>

                <div class="col-md-4">
                    <label for="tanggal_kembali" class="form-label small fw-semibold text-dark">
                        Tanggal Buku Dikembalikan <span class="text-danger">*</span>
                    </label>
                    <input type="date" id="tanggal_kembali" name="tanggal_kembali"
                           class="form-control @error('tanggal_kembali') is-invalid @enderror"
                           value="{{ old('tanggal_kembali', date('Y-m-d')) }}"
                           @if($selectedPeminjaman->tanggal_pinjam) min="{{ \Carbon\Carbon::parse($selectedPeminjaman->tanggal_pinjam)->format('Y-m-d') }}" @endif
                           max="{{ date('Y-m-d') }}"
                           required>
                    <div class="form-text text-muted small">
                        Ubah jika buku dikembalikan pada hari sebelumnya namun baru diinput hari ini.
                    </div>
                </div>

                <div class="col-md-4">
                    <label for="tarif_denda_per_hari" class="form-label small fw-semibold text-dark">
                        Tarif Denda Keterlambatan / Hari (Rp)
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light text-muted">Rp</span>
                        <input type="number" id="tarif_denda_per_hari" name="tarif_denda_per_hari"
                               class="form-control" value="{{ old('tarif_denda_per_hari', 1000) }}" min="0" step="500">
                    </div>
                    <div id="info_terlambat" class="form-text fw-semibold {{ $estimasiTerlambat > 0 ? 'text-danger' : 'text-success' }}">
                        Estimasi Keterlambatan: <span id="hari_terlambat_text">{{ $estimasiTerlambat }}</span> Hari
                    </div>
                </div>

                <div class="col-12">
                    <label for="catatan" class="form-label small fw-semibold text-dark">Catatan Umum Pengembalian</label>
                    <input type="text" id="catatan" name="catatan" class="form-control"
                           value="{{ old('catatan') }}"
                           placeholder="Catatan tambahan transaksi pengembalian (opsional)...">
                </div>
            </div>

            <div class="d-flex justify-content-between align-items-center mb-2">
                <h6 class="fw-bold text-dark mb-0">
                    <i class="bi bi-journal-check text-primary me-1"></i> Daftar Eksemplar yang Dikembalikan
                </h6>
                <small class="text-muted">Hilang = <strong>100%</strong> harga buku &bull; Rusak = <strong>persentase (%)</strong> dari harga buku</small>
            </div>

            <div class="table-responsive border rounded-3 mb-4">
                <table class="table table-formal align-middle mb-0">
                    <thead>
                        <tr>
                            <th width="130">Eksemplar</th>
                            <th>Judul & Harga Patokan</th>
                            <th width="205">Kondisi Kembali <span class="text-danger">*</span></th>
                            <th width="135">Persen Denda</th>
                            <th width="185">Nominal Denda (Rp)</th>
                            <th>Catatan Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($selectedPeminjaman->details as $i => $det)
                            @php
                                $hargaBuku = (float) ($det->exemplar->book->harga ?? 0);
                            @endphp
                            <tr>
                                <td>
                                    <input type="hidden" name="items[{{ $i }}][detail_peminjaman_id]" value="{{ $det->id }}">
                                    <input type="hidden" id="harga_buku_{{ $i }}" value="{{ $hargaBuku }}">
                                    <span class="copy-code-badge">{{ $det->exemplar->copy_code ?? '-' }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $det->exemplar->book->title ?? '-' }}</div>
                                    <small class="text-primary fw-medium">
                                        Harga Patokan: Rp {{ number_format($hargaBuku, 0, ',', '.') }}
                                    </small>
                                </td>
                                <td>
                                    <select name="items[{{ $i }}][kondisi_kembali]"
                                            class="form-select form-select-sm kondisi-select"
                                            data-index="{{ $i }}" required>
                                        <option value="dikembalikan baik">Dikembalikan Baik</option>
                                        <option value="dikembalikan rusak">Dikembalikan Rusak</option>
                                        <option value="dinyatakan hilang">Dinyatakan Hilang</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number" name="items[{{ $i }}][persen_denda]"
                                               id="persen_denda_{{ $i }}"
                                               class="form-control persen-denda-input bg-light text-end"
                                               data-index="{{ $i }}"
                                               value="0" min="0" max="100" step="5" readonly>
                                        <span class="input-group-text bg-light text-muted">%</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <span class="input-group-text bg-light text-muted">Rp</span>
                                        <input type="number" name="items[{{ $i }}][denda_tambahan]"
                                               id="denda_tambahan_{{ $i }}"
                                               class="form-control denda-tambahan-input bg-light fw-semibold"
                                               value="0" min="0" step="500" readonly>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="items[{{ $i }}][notes]"
                                           class="form-control form-control-sm"
                                           placeholder="Keterangan kondisi...">
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Ringkasan Estimasi Total Denda --}}
            <div class="fine-summary-card mb-4">
                <div class="row g-3 align-items-center">
                    <div class="col-md-4">
                        <div class="small text-muted">Subtotal Denda Keterlambatan</div>
                        <div class="fw-bold text-dark fs-6" id="display_denda_telat">Rp 0</div>
                    </div>
                    <div class="col-md-4">
                        <div class="small text-muted">Subtotal Denda Rusak / Hilang</div>
                        <div class="fw-bold text-dark fs-6" id="display_denda_kondisi">Rp 0</div>
                    </div>
                    <div class="col-md-4 text-md-end">
                        <div class="small text-muted">Estimasi Total Tagihan Denda</div>
                        <div class="fw-bold text-danger fs-5" id="display_total_denda">Rp 0</div>
                    </div>
                </div>
            </div>

            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success btn-smooth px-4 py-2 fw-semibold shadow-sm"
                        onclick="return confirm('Pastikan tanggal dikembalikan, kondisi buku, dan rincian denda sudah sesuai. Selesaikan pengembalian sekarang?')">
                    <i class="bi bi-check2-circle me-1"></i> Selesaikan Pengembalian
                </button>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-smooth px-4 py-2">Batal</a>
            </div>
        </form>
    </div>
</div>
@endif
@endsection

@push('scripts')
<script>
    const formatRupiah = (angka) => 'Rp ' + Number(angka || 0).toLocaleString('id-ID');

    function hitungDendaItem(idx) {
        const hargaBuku = parseFloat(document.getElementById('harga_buku_' + idx)?.value) || 0;
        const persenEl = document.getElementById('persen_denda_' + idx);
        const inputDenda = document.getElementById('denda_tambahan_' + idx);
        if (!persenEl || !inputDenda) return;

        let persen = parseFloat(persenEl.value) || 0;
        if (persen < 0) persen = 0;
        if (persen > 100) persen = 100;

        const nominalDenda = Math.round((hargaBuku * persen) / 100);
        inputDenda.value = nominalDenda;
        hitungTotalDenda();
    }

    function hitungTotalDenda() {
        const tanggalKembaliEl = document.getElementById('tanggal_kembali');
        const jatuhTempoEl = document.getElementById('jatuh_tempo_raw');
        const tarifEl = document.getElementById('tarif_denda_per_hari');
        if (!tanggalKembaliEl || !jatuhTempoEl || !tarifEl || !tanggalKembaliEl.value) return;

        const tglKembali = new Date(tanggalKembaliEl.value + 'T00:00:00');
        const tglJatuhTempo = new Date(jatuhTempoEl.value + 'T00:00:00');
        const diffMs = tglKembali - tglJatuhTempo;
        const hariTerlambat = diffMs > 0 ? Math.round(diffMs / (1000 * 60 * 60 * 24)) : 0;

        const hariTextEl = document.getElementById('hari_terlambat_text');
        const infoEl = document.getElementById('info_terlambat');
        const jatuhTempoDisplayEl = document.getElementById('jatuh_tempo_display');
        const statusTempoBadgeEl = document.getElementById('status_tempo_badge');

        if (hariTextEl && infoEl) {
            hariTextEl.textContent = hariTerlambat;
            infoEl.className = 'form-text fw-semibold ' + (hariTerlambat > 0 ? 'text-danger' : 'text-success');
        }

        if (jatuhTempoDisplayEl && statusTempoBadgeEl) {
            jatuhTempoDisplayEl.className = 'fw-bold ' + (hariTerlambat > 0 ? 'text-danger' : 'text-success');
            statusTempoBadgeEl.className = 'badge ms-1 ' + (hariTerlambat > 0 ? 'bg-danger' : 'bg-success');
            statusTempoBadgeEl.textContent = hariTerlambat > 0 ? `Telat ${hariTerlambat} Hari` : 'Tepat Waktu';
        }

        const tarif = parseFloat(tarifEl.value) || 0;
        const dendaTelat = hariTerlambat * tarif;

        let dendaKondisi = 0;
        document.querySelectorAll('.denda-tambahan-input').forEach(function (inp) {
            dendaKondisi += parseFloat(inp.value) || 0;
        });

        const totalDenda = dendaTelat + dendaKondisi;

        const elTelat = document.getElementById('display_denda_telat');
        const elKondisi = document.getElementById('display_denda_kondisi');
        const elTotal = document.getElementById('display_total_denda');

        if (elTelat) elTelat.textContent = formatRupiah(dendaTelat);
        if (elKondisi) elKondisi.textContent = formatRupiah(dendaKondisi);
        if (elTotal) elTotal.textContent = formatRupiah(totalDenda);
    }

    // Atur persentase otomatis berdasarkan kondisi buku
    document.querySelectorAll('.kondisi-select').forEach(function (select) {
        select.addEventListener('change', function () {
            const idx = this.getAttribute('data-index');
            const persenEl = document.getElementById('persen_denda_' + idx);
            const inputDenda = document.getElementById('denda_tambahan_' + idx);
            if (!persenEl || !inputDenda) return;

            if (this.value === 'dikembalikan rusak') {
                // Default 50% saat rusak, petugas bebas mengubah persentase kerusakan (1-100%)
                persenEl.value = 50;
                persenEl.readOnly = false;
                persenEl.classList.remove('bg-light');
                inputDenda.readOnly = false;
                inputDenda.classList.remove('bg-light');
                persenEl.focus();
            } else if (this.value === 'dinyatakan hilang') {
                // Otomatis 100% harga patokan buku saat hilang
                persenEl.value = 100;
                persenEl.readOnly = true;
                persenEl.classList.add('bg-light');
                inputDenda.readOnly = true;
                inputDenda.classList.add('bg-light');
            } else {
                // Dikembalikan baik = 0%
                persenEl.value = 0;
                persenEl.readOnly = true;
                persenEl.classList.add('bg-light');
                inputDenda.value = 0;
                inputDenda.readOnly = true;
                inputDenda.classList.add('bg-light');
            }

            hitungDendaItem(idx);
        });
    });

    // Hitung ulang nominal denda item setiap kali persentase diubah petugas
    document.querySelectorAll('.persen-denda-input').forEach(function (inp) {
        inp.addEventListener('input', function () {
            const idx = this.getAttribute('data-index');
            hitungDendaItem(idx);
        });
    });

    document.getElementById('tanggal_kembali')?.addEventListener('change', hitungTotalDenda);
    document.getElementById('tanggal_kembali')?.addEventListener('input', hitungTotalDenda);
    document.getElementById('tarif_denda_per_hari')?.addEventListener('input', hitungTotalDenda);
    document.querySelectorAll('.denda-tambahan-input').forEach(function (inp) {
        inp.addEventListener('input', hitungTotalDenda);
    });

    document.addEventListener('DOMContentLoaded', hitungTotalDenda);
</script>
@endpush