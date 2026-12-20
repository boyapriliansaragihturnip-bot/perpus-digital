@extends('layouts.app')

@section('title', 'Koreksi Pengembalian')
@section('page-title', 'Koreksi Transaksi Pengembalian')

@section('content')
@php
    $peminjaman = $pengembalian->peminjaman;
    $namaAnggota = $peminjaman->member->user->nama_lengkap ?? '-';
    $tglPinjam = $peminjaman->tanggal_pinjam ? \Carbon\Carbon::parse($peminjaman->tanggal_pinjam) : null;
    $tglJatuhTempo = $peminjaman->tanggal_jatuh_tempo ? \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo) : null;
    $terlambatHari = (int) ($pengembalian->terlambat_hari ?? 0);
    $tarifPerHari = (int) ($tarifDenda ?? 1000);
    $totalDendaTelat = $terlambatHari * $tarifPerHari;
@endphp

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
        <div class="fw-semibold mb-1"><i class="bi bi-exclamation-circle-fill me-1"></i> Periksa kembali input Anda:</div>
        <ul class="mb-0 ps-3 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border-0 shadow-sm rounded-4">
    <div class="card-body p-4">
        {{-- Header --}}
        <div class="d-flex flex-wrap justify-content-between align-items-start gap-2 mb-4">
            <div>
                <h6 class="fw-bold mb-1">
                    Koreksi Pengembalian: <span class="text-success">{{ $pengembalian->kode_pengembalian }}</span>
                </h6>
                <small class="text-muted">
                    Perubahan kondisi &amp; persentase denda otomatis menghitung <strong>Dana Kelebihan</strong> atau <strong>Dana Kekurangan</strong>.
                </small>
            </div>
            <div class="d-flex align-items-center gap-2">
                <span class="badge bg-info-subtle text-info border border-info-subtle rounded-pill px-3 py-2">
                    <i class="bi bi-book me-1"></i> {{ $pengembalian->details->count() }} Buku Dikembalikan
                </span>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary btn-sm rounded-3">
                    &larr; Kembali
                </a>
            </div>
        </div>

        {{-- Info Ringkas Transaksi --}}
        <div class="bg-light border rounded-3 p-3 mb-4">
            <div class="row g-3 small">
                <div class="col-md-3">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Kode Peminjaman</div>
                    <div class="fw-bold text-primary">{{ $peminjaman->kode_peminjaman ?? '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Nama Anggota</div>
                    <div class="fw-bold text-dark">{{ $namaAnggota }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Tanggal Pinjam</div>
                    <div class="fw-semibold text-dark">{{ $tglPinjam ? $tglPinjam->format('d M Y') : '-' }}</div>
                </div>
                <div class="col-md-3">
                    <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Batas Jatuh Tempo</div>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-semibold {{ $terlambatHari > 0 ? 'text-danger' : 'text-dark' }}">
                            {{ $tglJatuhTempo ? $tglJatuhTempo->format('d M Y') : '-' }}
                        </span>
                        @if ($terlambatHari > 0)
                            <span class="badge bg-danger-subtle text-danger rounded-pill">Telat {{ $terlambatHari }} Hari</span>
                        @else
                            <span class="badge bg-success-subtle text-success rounded-pill">Tepat Waktu</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <form action="{{ route('pengembalian.updateKoreksi', $pengembalian->id) }}" method="POST" id="formKoreksiPengembalian">
            @csrf
            @method('PUT')

            {{-- Header Tabel + Rumus --}}
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-2">
                <div class="fw-semibold text-primary small">
                    <i class="bi bi-check2-square me-1"></i> Daftar Eksemplar yang Dikoreksi
                </div>
                <div class="text-muted" style="font-size: 0.75rem;">
                    Telat = Hari Telat &times; Tarif/Hari &bull; Rusak = % &times; Harga Buku &bull; Hilang = 100% Harga Buku
                </div>
            </div>

            <div class="table-responsive border rounded-3 mb-4">
                <table class="table align-middle mb-0" style="font-size: 0.875rem;">
                    <thead class="table-light text-secondary text-uppercase" style="font-size: 0.72rem;">
                        <tr>
                            <th>Eksemplar &amp; Transaksi</th>
                            <th>Judul &amp; Harga Patokan</th>
                            <th>Jatuh Tempo &amp; Telat</th>
                            <th style="min-width: 190px;">Kondisi Kembali *</th>
                            <th style="width: 120px;">Persen Denda</th>
                            <th style="min-width: 170px;">Rincian Denda Item</th>
                            <th style="min-width: 170px;">Catatan Kondisi</th>
                            <th class="text-end" style="min-width: 125px;">Sudah Dibayar</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($pengembalian->details as $index => $detail)
                            @php
                                $exemplar = $detail->detailPeminjaman->exemplar ?? $detail->exemplar ?? null;
                                $book = $exemplar->book ?? null;
                                $kodeEksemplar = $exemplar->copy_code ?? $exemplar->kode_eksemplar ?? '-';
                                $judulBuku = $book->title ?? $book->judul ?? '-';

                                $hargaPatokan = (int) ($book->harga_buku ?? $book->harga ?? 0);

                                // Tangani relasi $detail->denda baik berupa Collection (hasMany) maupun single model (hasOne)
                                $dendaCollection = $detail->denda instanceof \Illuminate\Support\Collection
                                    ? $detail->denda
                                    : collect($detail->denda ? [$detail->denda] : []);

                                $denda = $dendaCollection->first(fn ($item) => in_array($item->jenis_denda ?? '', ['buku_rusak', 'buku_hilang', 'rusak', 'hilang'], true))
                                    ?? $dendaCollection->first();

                                $kondisiAwal = old("items.{$detail->id}.kondisi_kembali", $detail->kondisi_kembali ?? 'dikembalikan baik');

                                $dendaKondisiAwal = (int) old(
                                    "items.{$detail->id}.denda_kondisi",
                                    $denda?->denda_kondisi ?? $denda?->jumlah_denda ?? $denda?->nominal_denda ?? 0
                                );

                                $sudahDibayarItem = (int) ($denda
                                    ? ($denda->nominal_dibayar ?? $denda->jumlah_dibayar ?? ($denda->status_pembayaran === 'lunas' ? $dendaKondisiAwal : 0))
                                    : 0);

                                $isRusakAwal = $kondisiAwal === 'dikembalikan rusak';
                                $isHilangAwal = $kondisiAwal === 'hilang';

                                $persenDefault = 0;
                                if ($isHilangAwal) {
                                    $persenDefault = 100;
                                } elseif ($isRusakAwal && $hargaPatokan > 0) {
                                    $persenDefault = round(($dendaKondisiAwal / $hargaPatokan) * 100);
                                }
                                $persenAwal = old("items.{$detail->id}.persen_denda", $detail->persen_denda ?? $persenDefault);

                                $dendaTelatItem = $index === 0 ? $totalDendaTelat : 0;
                            @endphp
                            <tr class="koreksi-row"
                                data-harga="{{ $hargaPatokan }}"
                                data-telat="{{ $dendaTelatItem }}"
                                data-dibayar="{{ $sudahDibayarItem }}">
                                <td>
                                    {{-- Hidden ID wajib untuk validasi items.*.detail_pengembalian_id --}}
                                    <input type="hidden"
                                           name="items[{{ $detail->id }}][detail_pengembalian_id]"
                                           value="{{ $detail->id }}">
                                    <div class="fw-semibold text-dark">{{ $kodeEksemplar }}</div>
                                    <div class="text-primary small fw-semibold">{{ $peminjaman->kode_peminjaman ?? '-' }}</div>
                                    <div class="text-muted" style="font-size: 0.72rem;">{{ $namaAnggota }}</div>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $judulBuku }}</div>
                                    <div class="text-muted small">
                                        Harga Patokan: <strong class="text-dark">Rp {{ number_format($hargaPatokan, 0, ',', '.') }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <div class="small fw-semibold text-dark">{{ $tglJatuhTempo ? $tglJatuhTempo->format('d M Y') : '-' }}</div>
                                    @if ($terlambatHari > 0)
                                        <span class="badge bg-danger-subtle text-danger rounded-pill my-1">Telat {{ $terlambatHari }} Hari</span>
                                    @else
                                        <span class="badge bg-success-subtle text-success rounded-pill my-1">Tepat Waktu</span>
                                    @endif
                                    <div class="small text-muted">
                                        Telat: <span class="text-danger fw-semibold">Rp {{ number_format($dendaTelatItem, 0, ',', '.') }}</span>
                                    </div>
                                </td>
                                <td>
                                    <select name="items[{{ $detail->id }}][kondisi_kembali]"
                                            class="form-select form-select-sm kondisi-select"
                                            required>
                                        <option value="dikembalikan baik" {{ $kondisiAwal === 'dikembalikan baik' ? 'selected' : '' }}>Dikembalikan Baik</option>
                                        <option value="dikembalikan rusak" {{ $kondisiAwal === 'dikembalikan rusak' ? 'selected' : '' }}>Dikembalikan Rusak</option>
                                        <option value="hilang" {{ $kondisiAwal === 'hilang' ? 'selected' : '' }}>Hilang</option>
                                    </select>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm">
                                        <input type="number"
                                               name="items[{{ $detail->id }}][persen_denda]"
                                               class="form-control text-center persen-input"
                                               min="0" max="100" step="1"
                                               value="{{ $persenAwal }}"
                                               {{ $isRusakAwal ? '' : 'readonly' }}>
                                        <span class="input-group-text">%</span>
                                    </div>
                                </td>
                                <td>
                                    <div class="input-group input-group-sm mb-1">
                                        <span class="input-group-text">Rp</span>
                                        <input type="number"
                                               name="items[{{ $detail->id }}][denda_kondisi]"
                                               class="form-control denda-kondisi-input"
                                               min="0"
                                               value="{{ $dendaKondisiAwal }}"
                                               {{ $kondisiAwal === 'dikembalikan baik' ? 'readonly' : '' }}>
                                    </div>
                                    <div class="text-muted" style="font-size: 0.75rem;">
                                        Total Item: <strong class="text-dark total-item-text">Rp {{ number_format($dendaKondisiAwal + $dendaTelatItem, 0, ',', '.') }}</strong>
                                    </div>
                                </td>
                                <td>
                                    <input type="text"
                                           name="items[{{ $detail->id }}][notes]"
                                           class="form-control form-control-sm"
                                           placeholder="Keterangan kondisi..."
                                           value="{{ old("items.{$detail->id}.notes", $detail->notes ?? '') }}">
                                </td>
                                <td class="text-end">
                                    <div class="fw-bold text-success">Rp {{ number_format($sudahDibayarItem, 0, ',', '.') }}</div>
                                    <div class="small selisih-item-text mt-1"></div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            {{-- Kartu Ringkasan --}}
            <div class="row g-3 mb-4">
                <div class="col-md-3">
                    <div class="border rounded-3 p-3 h-100 bg-white">
                        <div class="text-muted small mb-1">Subtotal Denda Keterlambatan</div>
                        <div class="fs-5 fw-bold text-dark" id="summaryTelat">Rp {{ number_format($totalDendaTelat, 0, ',', '.') }}</div>
                        <div class="text-muted" style="font-size: 0.74rem;">
                            {{ $terlambatHari > 0 ? "Telat {$terlambatHari} hari" : 'Tidak ada buku yang terlambat' }}
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded-3 p-3 h-100 bg-white">
                        <div class="text-muted small mb-1">Subtotal Denda Rusak / Hilang</div>
                        <div class="fs-5 fw-bold text-dark" id="summaryKondisi">Rp 0</div>
                        <div class="text-muted" style="font-size: 0.74rem;">Ganti rugi kerusakan / kehilangan</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border border-danger-subtle rounded-3 p-3 h-100 bg-danger-subtle bg-opacity-25">
                        <div class="text-danger text-uppercase fw-semibold" style="font-size: 0.7rem;">Estimasi Total Tagihan Denda</div>
                        <div class="fs-5 fw-bold text-danger" id="summaryTotal">Rp 0</div>
                        <div class="text-muted" style="font-size: 0.74rem;">Total denda baru setelah koreksi</div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="border rounded-3 p-3 h-100 bg-light" id="summarySelisihCard">
                        <div class="text-muted text-uppercase fw-semibold" style="font-size: 0.7rem;">Selisih vs Sudah Dibayar</div>
                        <div class="fs-5 fw-bold text-dark" id="summarySelisih">Rp 0</div>
                        <div class="small" id="summarySelisihLabel">Sudah dibayar: <span id="summaryDibayar">Rp 0</span></div>
                    </div>
                </div>
            </div>

            {{-- Alasan Koreksi (name disesuaikan ke catatan_koreksi) --}}
            <div class="mb-4">
                <label class="form-label fw-semibold small">Alasan / Catatan Koreksi <span class="text-danger">*</span></label>
                <textarea name="catatan_koreksi"
                          rows="3"
                          class="form-control rounded-3 @error('catatan_koreksi') is-invalid @enderror"
                          placeholder="Contoh: Setelah dicek ulang, buku tidak hilang melainkan hanya rusak ringan..."
                          required>{{ old('catatan_koreksi') }}</textarea>
                @error('catatan_koreksi')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-semibold px-4 rounded-3">
                    <i class="bi bi-check-circle me-1"></i> Simpan Koreksi &amp; Hitung Selisih
                </button>
                <a href="{{ route('pengembalian.index') }}" class="btn btn-outline-secondary px-4 rounded-3">
                    Batal
                </a>
            </div>
        </form>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const formatRp = (num) => 'Rp ' + Number(num || 0).toLocaleString('id-ID');
    const rows = document.querySelectorAll('.koreksi-row');

    function recalculateRow(row, source) {
        const harga = parseFloat(row.dataset.harga) || 0;
        const telat = parseFloat(row.dataset.telat) || 0;
        const dibayar = parseFloat(row.dataset.dibayar) || 0;

        const kondisiEl = row.querySelector('.kondisi-select');
        const persenEl = row.querySelector('.persen-input');
        const dendaEl = row.querySelector('.denda-kondisi-input');
        const totalItemEl = row.querySelector('.total-item-text');
        const selisihItemEl = row.querySelector('.selisih-item-text');

        const kondisi = kondisiEl.value;

        if (source === 'kondisi') {
            if (kondisi === 'dikembalikan baik') {
                persenEl.value = 0;
                persenEl.readOnly = true;
                dendaEl.value = 0;
                dendaEl.readOnly = true;
            } else if (kondisi === 'hilang') {
                persenEl.value = 100;
                persenEl.readOnly = true;
                dendaEl.readOnly = false;
                if (harga > 0) dendaEl.value = Math.round(harga);
            } else {
                // dikembalikan rusak
                persenEl.readOnly = false;
                dendaEl.readOnly = false;
                const p = Math.min(100, Math.max(0, parseFloat(persenEl.value) || 0));
                if (harga > 0) dendaEl.value = Math.round((p / 100) * harga);
            }
        } else if (source === 'persen' && kondisi === 'dikembalikan rusak') {
            const p = Math.min(100, Math.max(0, parseFloat(persenEl.value) || 0));
            if (harga > 0) {
                dendaEl.value = Math.round((p / 100) * harga);
            }
        } else if (source === 'nominal' && kondisi === 'dikembalikan rusak' && harga > 0) {
            const nominal = Math.max(0, parseFloat(dendaEl.value) || 0);
            persenEl.value = Math.min(100, Math.round((nominal / harga) * 100));
        }

        const dendaKondisi = Math.max(0, parseFloat(dendaEl.value) || 0);
        const totalItem = telat + dendaKondisi;
        totalItemEl.textContent = formatRp(totalItem);

        const selisih = totalItem - dibayar;
        if (selisih > 0) {
            selisihItemEl.innerHTML = `<span class="badge bg-danger-subtle text-danger">Kurang ${formatRp(selisih)}</span>`;
        } else if (selisih < 0) {
            selisihItemEl.innerHTML = `<span class="badge bg-info-subtle text-info">Lebih ${formatRp(Math.abs(selisih))}</span>`;
        } else {
            selisihItemEl.innerHTML = `<span class="badge bg-secondary-subtle text-secondary">Pas</span>`;
        }
    }

    function recalculateSummary() {
        let sumTelat = 0;
        let sumKondisi = 0;
        let sumDibayar = 0;

        rows.forEach((row) => {
            sumTelat += parseFloat(row.dataset.telat) || 0;
            sumKondisi += Math.max(0, parseFloat(row.querySelector('.denda-kondisi-input').value) || 0);
            sumDibayar += parseFloat(row.dataset.dibayar) || 0;
        });

        const sumTotal = sumTelat + sumKondisi;
        const selisih = sumTotal - sumDibayar;

        document.getElementById('summaryTelat').textContent = formatRp(sumTelat);
        document.getElementById('summaryKondisi').textContent = formatRp(sumKondisi);
        document.getElementById('summaryTotal').textContent = formatRp(sumTotal);

        const selisihEl = document.getElementById('summarySelisih');
        const labelEl = document.getElementById('summarySelisihLabel');

        if (selisih > 0) {
            selisihEl.className = 'fs-5 fw-bold text-danger';
            selisihEl.textContent = formatRp(selisih);
            labelEl.innerHTML = `Dana Kekurangan (Dibayar: ${formatRp(sumDibayar)})`;
        } else if (selisih < 0) {
            selisihEl.className = 'fs-5 fw-bold text-info';
            selisihEl.textContent = formatRp(Math.abs(selisih));
            labelEl.innerHTML = `Dana Kelebihan (Dibayar: ${formatRp(sumDibayar)})`;
        } else {
            selisihEl.className = 'fs-5 fw-bold text-success';
            selisihEl.textContent = 'Rp 0';
            labelEl.innerHTML = `Sesuai / Pas (Dibayar: ${formatRp(sumDibayar)})`;
        }
    }

    rows.forEach((row) => {
        row.querySelector('.kondisi-select').addEventListener('change', () => {
            recalculateRow(row, 'kondisi');
            recalculateSummary();
        });
        row.querySelector('.persen-input').addEventListener('input', () => {
            recalculateRow(row, 'persen');
            recalculateSummary();
        });
        row.querySelector('.denda-kondisi-input').addEventListener('input', () => {
            recalculateRow(row, 'nominal');
            recalculateSummary();
        });

        recalculateRow(row, 'init');
    });

    recalculateSummary();
});
</script>
@endpush