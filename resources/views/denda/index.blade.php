@extends('layouts.app')

@section('title', 'Manajemen Denda')
@section('page-title', 'Data & Pembayaran Denda')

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
        padding: 1.15rem 1.35rem;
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

    .filter-group .form-select {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .filter-group .form-select:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
    }

    .table-formal thead th {
        background-color: #f8fafc;
        color: #475569;
        font-size: 0.78rem;
        text-transform: uppercase;
        letter-spacing: 0.45px;
        font-weight: 700;
        padding: 0.9rem 1.15rem;
        border-bottom: 1px solid var(--lib-border);
    }
    .table-formal tbody td {
        padding: 0.95rem 1.15rem;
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

    .ref-code-badge {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #eff6ff;
        color: #1d4ed8;
        border: 1px solid #dbeafe;
        padding: 0.18rem 0.5rem;
        border-radius: 0.4rem;
        font-size: 0.74rem;
        font-weight: 700;
        display: inline-block;
    }

    .copy-code-mini {
        font-family: 'SFMono-Regular', Consolas, 'Liberation Mono', Menlo, monospace;
        background-color: #f1f5f9;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.16rem 0.48rem;
        border-radius: 0.38rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-block;
    }

    .fine-type-pill {
        background-color: #f8fafc;
        color: #334155;
        border: 1px solid #cbd5e1;
        padding: 0.26rem 0.6rem;
        border-radius: 0.45rem;
        font-size: 0.73rem;
        font-weight: 700;
        letter-spacing: 0.3px;
        display: inline-block;
    }

    .status-pill {
        padding: 0.34rem 0.75rem;
        border-radius: 2rem;
        font-size: 0.74rem;
        font-weight: 600;
        display: inline-flex;
        align-items: center;
        gap: 0.35rem;
    }
    .status-paid {
        background-color: #dcfce7;
        color: #15803d;
        border: 1px solid #bbf7d0;
    }
    .status-partial {
        background-color: #fef3c7;
        color: #b45309;
        border: 1px solid #fde68a;
    }
    .status-unpaid {
        background-color: #fee2e2;
        color: #b91c1c;
        border: 1px solid #fecaca;
    }
    .status-excess {
        background-color: #e0f2fe;
        color: #0369a1;
        border: 1px solid #bae6fd;
    }

    .currency-cell {
        font-variant-numeric: tabular-nums;
        white-space: nowrap;
    }

    .modal-formal .modal-content {
        border: none;
        border-radius: 1rem;
        box-shadow: 0 20px 25px -5px rgba(15, 23, 42, 0.12);
        overflow: hidden;
    }
    .bill-summary-box {
        background-color: #f8fafc;
        border: 1px solid var(--lib-border);
        border-radius: 0.75rem;
        padding: 0.95rem 1.1rem;
    }
    .form-control {
        border-color: #cbd5e1;
        border-radius: 0.6rem;
        transition: var(--smooth-transition);
    }
    .form-control:focus {
        border-color: var(--lib-secondary);
        box-shadow: 0 0 0 3px rgba(37, 99, 235, 0.12);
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

    @media (max-width: 767.98px) {
        .formal-card-header {
            padding: 1rem !important;
            flex-direction: column !important;
            align-items: stretch !important;
            gap: 0.85rem !important;
        }

        .filter-group {
            width: 100% !important;
            display: flex !important;
            flex-direction: column !important;
            gap: 0.45rem !important;
        }
        .filter-group .form-select {
            width: 100% !important;
            height: 38px !important;
            font-size: 0.875rem !important;
        }
        .filter-action-row {
            display: flex !important;
            width: 100% !important;
            gap: 0.4rem !important;
        }
        .filter-action-row .btn-primary,
        .filter-action-row .btn-outline-primary {
            flex: 1 1 auto !important;
            height: 38px !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }
        .filter-action-row .btn-outline-secondary {
            height: 38px !important;
            padding-left: 0.85rem !important;
            padding-right: 0.85rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
        }

        .table-formal thead th,
        .table-formal tbody td {
            padding: 0.75rem 0.75rem !important;
        }
        .ref-code-badge-sm,
        .copy-code-mini-sm,
        .fine-type-pill-sm {
            padding: 0.15rem 0.42rem;
            font-size: 0.68rem;
            border-radius: 0.35rem;
        }
        .status-pill-sm {
            padding: 0.16rem 0.5rem;
            font-size: 0.68rem;
        }

        .mobile-fine-summary {
            background-color: #f8fafc;
            border: 1px solid #e2e8f0;
            border-radius: 0.55rem;
            padding: 0.45rem 0.6rem;
            margin-top: 0.45rem;
            font-size: 0.74rem;
        }

        .table-formal tbody td:last-child {
            vertical-align: top !important;
            padding-top: 0.8rem !important;
            width: 120px !important;
        }
        .table-formal tbody td:last-child .btn {
            padding: 0.36rem 0.5rem !important;
            font-size: 0.74rem !important;
            border-radius: 0.5rem !important;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            gap: 0.25rem;
        }

        .formal-card > .bg-light.border-top {
            flex-direction: column !important;
            text-align: center !important;
            gap: 0.65rem !important;
        }
        .pagination {
            margin-bottom: 0 !important;
            justify-content: center !important;
            flex-wrap: wrap;
            gap: 0.2rem;
        }
        .page-link {
            padding: 0.35rem 0.65rem !important;
            font-size: 0.8rem !important;
            border-radius: 0.45rem !important;
        }

        .modal-dialog {
            margin: 0.75rem !important;
        }
        .modal-footer {
            display: flex !important;
            flex-wrap: nowrap !important;
            gap: 0.5rem !important;
        }
        .modal-footer .btn {
            flex: 1 1 50% !important;
            height: 40px !important;
        }
    }
</style>
@endpush

@section('content')
@if (session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 d-flex align-items-center justify-content-between flex-wrap gap-2 mb-4 animate-section">
        <div class="d-flex align-items-center gap-2">
            <i class="bi bi-check-circle-fill fs-5"></i>
            <div>{{ session('success') }}</div>
        </div>
        @if (session('wa_url'))
            <a href="{{ session('wa_url') }}" target="_blank" rel="noopener" class="btn btn-success btn-sm fw-semibold rounded-3">
                <i class="bi bi-whatsapp me-1"></i> Kirim Pesan ke WA
            </a>
        @endif
    </div>
@endif

@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 d-flex align-items-center gap-2 mb-4 animate-section">
        <i class="bi bi-exclamation-triangle-fill fs-5"></i>
        <div>{{ session('error') }}</div>
    </div>
@endif

<div class="formal-card animate-section">
    {{-- Header Kartu & Filter --}}
    <div class="formal-card-header d-flex flex-column flex-xl-row justify-content-between align-items-xl-center gap-3">
        <div class="d-flex align-items-center gap-2">
            <span class="icon-box bg-danger bg-opacity-10 text-danger">
                <i class="bi bi-cash-coin"></i>
            </span>
            <div>
                <h6 class="fw-bold text-dark mb-0">Daftar Tagihan &amp; Pembayaran Denda</h6>
                <small class="text-muted">Total tercatat: <strong>{{ $dendaList->total() }}</strong> catatan sanksi denda</small>
            </div>
        </div>

        <form action="{{ route('denda.index') }}" method="GET" class="d-flex flex-wrap align-items-center gap-2 filter-group">
            <select name="jenis_denda" class="form-select form-select-sm" style="width: 185px;">
                <option value="">-- Semua Jenis Denda --</option>
                <option value="keterlambatan" {{ $jenis == 'keterlambatan' ? 'selected' : '' }}>Keterlambatan</option>
                <option value="buku_rusak" {{ $jenis == 'buku_rusak' ? 'selected' : '' }}>Buku Rusak</option>
                <option value="buku_hilang" {{ $jenis == 'buku_hilang' ? 'selected' : '' }}>Buku Hilang</option>
                <option value="lainnya" {{ $jenis == 'lainnya' ? 'selected' : '' }}>Lainnya</option>
            </select>

            <select name="status_pembayaran" class="form-select form-select-sm" style="width: 185px;">
                <option value="">-- Semua Status --</option>
                <option value="belum_dibayar" {{ $status == 'belum_dibayar' ? 'selected' : '' }}>Belum Dibayar</option>
                <option value="sebagian" {{ $status == 'sebagian' ? 'selected' : '' }}>Sebagian</option>
                <option value="lunas" {{ $status == 'lunas' ? 'selected' : '' }}>Lunas</option>
            </select>

            <div class="d-flex align-items-center gap-1 filter-action-row">
                <button type="submit" class="btn btn-outline-primary btn-sm btn-smooth px-3 bg-white fw-semibold">
                    <i class="bi bi-funnel me-1"></i> Filter
                </button>
                @if ($jenis || $status)
                    <a href="{{ route('denda.index') }}" class="btn btn-outline-secondary btn-sm btn-smooth px-2 bg-white" title="Reset Filter">
                        <i class="bi bi-arrow-counterclockwise"></i>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabel Data Denda --}}
    <div class="table-responsive">
        <table class="table table-formal align-middle mb-0">
            <thead>
                <tr>
                    <th>Anggota &amp; Transaksi</th>
                    <th class="d-none d-lg-table-cell">Buku / Eksemplar</th>
                    <th class="d-none d-md-table-cell">Jenis Denda</th>
                    <th class="text-end d-none d-xl-table-cell">Total Denda</th>
                    <th class="text-end d-none d-xl-table-cell">Sudah Dibayar</th>
                    <th class="text-end d-none d-md-table-cell">Sisa / Kelebihan</th>
                    <th class="text-center d-none d-md-table-cell">Status</th>
                    <th class="text-end" style="width: 210px;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($dendaList as $denda)
                    @php
                        $totalDenda = (float) $denda->jumlah_denda;
                        $sudahDibayar = (float) $denda->jumlah_dibayar;
                        $sisa = max(0, $totalDenda - $sudahDibayar);
                        $danaKelebihan = max(0, $sudahDibayar - $totalDenda);
                        if ($danaKelebihan == 0 && $denda->status_dana === 'kelebihan') {
                            $danaKelebihan = abs((float) $denda->selisih_dana);
                        }
                        $isKelebihan = ($denda->status_dana === 'kelebihan' || $danaKelebihan > 0) && !$denda->dana_diselesaikan;
                        $isKekurangan = $denda->status_dana === 'kekurangan' && !$denda->dana_diselesaikan && $sisa > 0;

                        $member = $denda->detailPengembalian->pengembalian->peminjaman->member ?? null;
                        $userMember = $member->user ?? null;
                        $noHp = collect([
                            $member->no_wa ?? null,
                            $member->whatsapp ?? null,
                            $member->no_telepon ?? null,
                            $member->no_telp ?? null,
                            $member->no_hp ?? null,
                            $member->telepon ?? null,
                            $member->phone ?? null,
                            $userMember->no_wa ?? null,
                            $userMember->whatsapp ?? null,
                            $userMember->no_telepon ?? null,
                            $userMember->no_telp ?? null,
                            $userMember->no_hp ?? null,
                            $userMember->telepon ?? null,
                            $userMember->phone ?? null,
                        ])->map(fn ($v) => trim((string) $v))->first(fn ($v) => $v !== '');

                        $memberName = $userMember->nama_lengkap ?? '-';
                        $kodePinjam = $denda->detailPengembalian->pengembalian->peminjaman->kode_peminjaman ?? '-';
                        $bookTitle = $denda->detailPengembalian->exemplar->book->title ?? '-';
                        $copyCode = $denda->detailPengembalian->exemplar->copy_code ?? '';

                        if ($isKelebihan) {
                            $pesanWa = "Halo *{$memberName}*,\n\n"
                                . "Informasi koreksi dari *E-Perpustakaan* untuk transaksi *{$kodePinjam}* ({$bookTitle}):\n"
                                . "- Total Denda Baru: Rp " . number_format($totalDenda, 0, ',', '.') . "\n"
                                . "- Sudah Dibayar: Rp " . number_format($sudahDibayar, 0, ',', '.') . "\n"
                                . "- *Dana Kelebihan (Refund): Rp " . number_format($danaKelebihan, 0, ',', '.') . "*\n\n"
                                . "Silakan datang ke perpustakaan untuk pengambilan pengembalian dana kelebihan tersebut. Terima kasih.";
                        } else {
                            $pesanWa = "Halo *{$memberName}*,\n\n"
                                . "Informasi tagihan denda *E-Perpustakaan*:\n"
                                . "- No. Transaksi: *{$kodePinjam}*\n"
                                . "- Buku: {$bookTitle}\n"
                                . "- Jenis Denda: " . ucwords(str_replace('_', ' ', $denda->jenis_denda)) . "\n"
                                . "- Total Denda: Rp " . number_format($totalDenda, 0, ',', '.') . "\n"
                                . "- Sudah Dibayar: Rp " . number_format($sudahDibayar, 0, ',', '.') . "\n"
                                . "- Sisa Tagihan: Rp " . number_format($sisa, 0, ',', '.') . "\n"
                                . "- Status: *" . ($sisa == 0 ? 'LUNAS' : strtoupper($denda->status_pembayaran)) . "*\n\n"
                                . "Terima kasih.";
                        }

                        $waUrl = \App\Helpers\WhatsAppHelper::buildUrl($noHp, $pesanWa);
                    @endphp
                    <tr>
                        <td>
                            <div class="fw-semibold text-dark mb-1">{{ $memberName }}</div>
                            <div class="d-flex flex-wrap align-items-center gap-1">
                                <span class="ref-code-badge ref-code-badge-sm">Ref: {{ $kodePinjam }}</span>

                                <span class="fine-type-pill fine-type-pill-sm text-uppercase d-md-none">
                                    {{ str_replace('_', ' ', $denda->jenis_denda) }}
                                </span>
                                <span class="d-md-none">
                                    @if ($isKelebihan)
                                        <span class="status-pill status-pill-sm status-excess">
                                            <i class="bi bi-arrow-counterclockwise"></i> Kelebihan Dana
                                        </span>
                                    @elseif ($denda->status_pembayaran === 'lunas')
                                        <span class="status-pill status-pill-sm status-paid">
                                            <i class="bi bi-check-circle-fill"></i> Lunas
                                        </span>
                                    @elseif ($denda->status_pembayaran === 'sebagian')
                                        <span class="status-pill status-pill-sm status-partial">
                                            <i class="bi bi-pie-chart-fill"></i> Sebagian
                                        </span>
                                    @else
                                        <span class="status-pill status-pill-sm status-unpaid">
                                            <i class="bi bi-exclamation-circle-fill"></i> Belum Dibayar
                                        </span>
                                    @endif
                                </span>
                            </div>

                            {{-- Notifikasi Dana Kelebihan / Dana Kekurangan Hasil Koreksi --}}
                            @if ($isKelebihan)
                                <div class="alert alert-info py-1 px-2 small mt-2 mb-0 rounded-3">
                                    <i class="bi bi-info-circle-fill me-1"></i>
                                    <strong>Dana Kelebihan: Rp {{ number_format($danaKelebihan, 0, ',', '.') }}</strong>
                                    <span class="d-block">Hasil koreksi kondisi buku. Kelebihan dana perlu dikembalikan ke anggota.</span>
                                    @if ($denda->catatan_koreksi)
                                        <span class="d-block text-muted">Catatan: {{ $denda->catatan_koreksi }}</span>
                                    @endif
                                </div>
                            @elseif ($isKekurangan)
                                <div class="alert alert-danger py-1 px-2 small mt-2 mb-0 rounded-3">
                                    <i class="bi bi-exclamation-triangle-fill me-1"></i>
                                    <strong>Dana Kekurangan: Rp {{ number_format(abs($denda->selisih_dana), 0, ',', '.') }}</strong>
                                    <span class="d-block">Kekurangan bayar hasil koreksi yang perlu dilunasi anggota.</span>
                                    @if ($denda->catatan_koreksi)
                                        <span class="d-block text-muted">Catatan: {{ $denda->catatan_koreksi }}</span>
                                    @endif
                                </div>
                            @endif

                            <div class="mt-2 d-lg-none small">
                                <span class="text-dark fw-medium"><i class="bi bi-book text-primary me-1"></i>{{ $bookTitle }}</span>
                                @if (!empty($copyCode))
                                    <span class="copy-code-mini copy-code-mini-sm ms-1">{{ $copyCode }}</span>
                                @endif
                            </div>

                            <div class="mobile-fine-summary d-md-none currency-cell">
                                <div class="d-flex justify-content-between text-muted">
                                    <span>Total Denda:</span>
                                    <span class="fw-semibold text-dark">Rp {{ number_format($totalDenda, 0, ',', '.') }}</span>
                                </div>
                                @if ($sudahDibayar > 0)
                                    <div class="d-flex justify-content-between text-muted mt-1">
                                        <span>Sudah Dibayar:</span>
                                        <span class="fw-medium text-success">Rp {{ number_format($sudahDibayar, 0, ',', '.') }}</span>
                                    </div>
                                @endif
                                <div class="d-flex justify-content-between mt-1 pt-1 border-top">
                                    @if ($isKelebihan)
                                        <span class="fw-semibold text-info">Dana Kelebihan:</span>
                                        <span class="fw-bold text-info">Lebih Rp {{ number_format($danaKelebihan, 0, ',', '.') }}</span>
                                    @else
                                        <span class="fw-semibold text-dark">Sisa Tagihan:</span>
                                        <span class="fw-bold {{ $sisa > 0 ? 'text-danger' : 'text-muted' }}">
                                            Rp {{ number_format($sisa, 0, ',', '.') }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </td>
                        <td class="d-none d-lg-table-cell">
                            <div class="small fw-semibold text-dark mb-1">{{ $bookTitle }}</div>
                            @if (!empty($copyCode))
                                <span class="copy-code-mini">{{ $copyCode }}</span>
                            @endif
                        </td>
                        <td class="d-none d-md-table-cell">
                            <span class="fine-type-pill text-uppercase">{{ str_replace('_', ' ', $denda->jenis_denda) }}</span>
                        </td>
                        <td class="text-end fw-semibold currency-cell d-none d-xl-table-cell">
                            Rp {{ number_format($totalDenda, 0, ',', '.') }}
                        </td>
                        <td class="text-end text-success fw-medium currency-cell d-none d-xl-table-cell">
                            Rp {{ number_format($sudahDibayar, 0, ',', '.') }}
                        </td>
                        <td class="text-end fw-bold currency-cell d-none d-md-table-cell">
                            @if ($isKelebihan)
                                <span class="text-info">Lebih Rp {{ number_format($danaKelebihan, 0, ',', '.') }}</span>
                            @elseif ($sisa > 0)
                                <span class="text-danger">Rp {{ number_format($sisa, 0, ',', '.') }}</span>
                            @else
                                <span class="text-muted">Rp 0</span>
                            @endif
                        </td>
                        <td class="text-center d-none d-md-table-cell">
                            @if ($isKelebihan)
                                <span class="status-pill status-excess">
                                    <i class="bi bi-arrow-counterclockwise"></i> Kelebihan Dana
                                </span>
                            @elseif ($denda->status_pembayaran === 'lunas')
                                <span class="status-pill status-paid">
                                    <i class="bi bi-check-circle-fill"></i> Lunas
                                </span>
                            @elseif ($denda->status_pembayaran === 'sebagian')
                                <span class="status-pill status-partial">
                                    <i class="bi bi-pie-chart-fill"></i> Sebagian
                                </span>
                            @else
                                <span class="status-pill status-unpaid">
                                    <i class="bi bi-exclamation-circle-fill"></i> Belum Dibayar
                                </span>
                            @endif
                        </td>
                        <td class="text-end">
                            <div class="d-inline-flex align-items-center justify-content-end gap-1 flex-wrap">
                                @if ($isKelebihan)
                                    @php
                                        $nominalKelebihanFmt = number_format($danaKelebihan, 0, ',', '.');
                                    @endphp
                                    <form action="{{ route('denda.selesaikanKelebihan', $denda->id) }}" method="POST"
                                          onsubmit="return confirm('Tandai dana kelebihan sebesar Rp {{ $nominalKelebihanFmt }} sudah dikembalikan ke anggota?')">
                                        @csrf
                                        <button type="submit" class="btn btn-sm btn-info text-white btn-smooth px-2 fw-semibold shadow-sm">
                                            <i class="bi bi-arrow-counterclockwise me-1"></i> Kembalikan
                                        </button>
                                    </form>
                                @elseif ($denda->status_pembayaran !== 'lunas')
                                    <button type="button" class="btn btn-sm btn-primary btn-smooth px-3 fw-semibold shadow-sm"
                                            data-bs-toggle="modal" data-bs-target="#bayarDendaModal{{ $denda->id }}">
                                        <i class="bi bi-cash me-1"></i> {{ $isKekurangan ? 'Bayar Kurang' : 'Bayar' }}
                                    </button>
                                @else
                                    <span class="text-success small fw-semibold d-inline-flex align-items-center gap-1 me-1">
                                        <i class="bi bi-check-all fs-5"></i> Selesai
                                    </span>
                                @endif

                                @if ($waUrl)
                                    <a href="{{ $waUrl }}" target="_blank" rel="noopener"
                                       class="btn btn-sm btn-success btn-smooth px-2 shadow-sm"
                                       title="Kirim Notifikasi ke WhatsApp">
                                        <i class="bi bi-whatsapp"></i>
                                    </a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center py-5 text-muted">
                            <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                <i class="bi bi-cash-stack text-secondary fs-3"></i>
                            </div>
                            <div class="fw-semibold text-dark">Belum Ada Catatan Denda</div>
                            <small class="d-block mb-3">
                                {{ ($jenis || $status) ? 'Tidak ditemukan data denda yang sesuai dengan filter pilihan.' : 'Seluruh anggota tertib dan tidak memiliki catatan denda.' }}
                            </small>
                            @if ($jenis || $status)
                                <a href="{{ route('denda.index') }}" class="btn btn-outline-primary btn-sm btn-smooth px-3">
                                    Tampilkan Semua
                                </a>
                            @endif
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if ($dendaList->hasPages())
        <div class="p-3 bg-light border-top d-flex flex-wrap justify-content-between align-items-center gap-2">
            <small class="text-muted">
                Menampilkan {{ $dendaList->firstItem() }} - {{ $dendaList->lastItem() }} dari {{ $dendaList->total() }} catatan denda
            </small>
            <div>
                {{ $dendaList->withQueryString()->links('pagination::bootstrap-5') }}
            </div>
        </div>
    @endif
</div>

{{-- Modal Pembayaran Denda --}}
@foreach ($dendaList as $denda)
    @if ($denda->status_pembayaran !== 'lunas')
        @php
            $sisaModal = max(0, $denda->jumlah_denda - $denda->jumlah_dibayar);
            $memberNameModal = $denda->detailPengembalian->pengembalian->peminjaman->member->user->nama_lengkap ?? '-';
            $bookTitleModal = $denda->detailPengembalian->exemplar->book->title ?? '-';
            $isBayarError = old('_modal') === 'bayar_' . $denda->id;
        @endphp
        <div class="modal fade modal-formal auto-open-modal" id="bayarDendaModal{{ $denda->id }}" tabindex="-1" aria-hidden="true"
             data-auto-open="{{ $isBayarError ? '1' : '0' }}">
            <div class="modal-dialog modal-dialog-centered">
                <form action="{{ route('denda.bayar', $denda->id) }}" method="POST" class="modal-content" novalidate>
                    @csrf
                    <div class="modal-header bg-primary text-white py-3">
                        <h5 class="modal-title fs-6 fw-bold">
                            <i class="bi bi-wallet2 me-2"></i>{{ $denda->status_dana === 'kekurangan' ? 'Pelunasan Dana Kekurangan' : 'Proses Pembayaran Denda' }}
                        </h5>
                        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                    </div>
                    <div class="modal-body p-3 p-sm-4 bg-white">
                        <div class="bill-summary-box mb-3 small">
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Nama Anggota:</span>
                                <span class="fw-bold text-dark">{{ $memberNameModal }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Koleksi Buku:</span>
                                <span class="fw-medium text-dark text-end" style="max-width: 65%;">{{ $bookTitleModal }}</span>
                            </div>
                            <div class="d-flex justify-content-between mb-1">
                                <span class="text-muted">Total Denda:</span>
                                <span class="fw-semibold text-dark">Rp {{ number_format($denda->jumlah_denda, 0, ',', '.') }}</span>
                            </div>
                            <hr class="my-2">
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="fw-bold text-dark">Sisa Tagihan:</span>
                                <span class="fs-6 fw-bold text-danger">Rp {{ number_format($sisaModal, 0, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="mb-2">
                            <div class="d-flex justify-content-between align-items-center mb-1">
                                <label for="nominalBayar{{ $denda->id }}" class="form-label small fw-semibold text-dark mb-0">
                                    Nominal Pembayaran (Rp) <span class="text-danger">*</span>
                                </label>
                                <div class="d-flex gap-1">
                                    @if ($sisaModal >= 2000)
                                        <button type="button" class="btn btn-outline-secondary py-0 px-2 btn-preset-pay"
                                                style="font-size: 0.72rem;"
                                                data-target="#nominalBayar{{ $denda->id }}"
                                                data-amount="{{ floor($sisaModal / 2) }}">
                                            50%
                                        </button>
                                    @endif
                                    <button type="button" class="btn btn-outline-primary py-0 px-2 btn-preset-pay"
                                            style="font-size: 0.72rem;"
                                            data-target="#nominalBayar{{ $denda->id }}"
                                            data-amount="{{ $sisaModal }}">
                                        Lunas
                                    </button>
                                </div>
                            </div>
                            <div class="input-group has-validation">
                                <span class="input-group-text bg-light fw-semibold text-muted">Rp</span>
                                <input type="text" id="nominalBayar{{ $denda->id }}" name="nominal_bayar"
                                       class="form-control fw-bold {{ $isBayarError && $errors->has('nominal_bayar') ? 'is-invalid' : '' }}"
                                       value="{{ $isBayarError ? old('nominal_bayar') : $sisaModal }}">
                                @if ($isBayarError && $errors->has('nominal_bayar'))
                                    <div class="invalid-feedback">{{ $errors->first('nominal_bayar') }}</div>
                                @endif
                            </div>
                            <div class="form-text small">Masukkan nominal cicilan sebagian atau biarkan penuh untuk melunasi tagihan.</div>
                        </div>
                    </div>
                    <div class="modal-footer bg-light border-top-0 px-3 px-sm-4 py-3">
                        <button type="button" class="btn btn-outline-secondary btn-smooth px-3" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn btn-success btn-smooth px-4 fw-semibold shadow-sm">
                            <i class="bi bi-check2-circle me-1"></i> Proses Pembayaran
                        </button>
                    </div>
                </form>
            </div>
        </div>
    @endif
@endforeach
@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function () {
        document.querySelectorAll('.btn-preset-pay').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.querySelector(this.getAttribute('data-target'));
                if (input) {
                    input.value = this.getAttribute('data-amount');
                    input.focus();
                }
            });
        });

        document.querySelectorAll('.auto-open-modal').forEach(function (modalEl) {
            if (modalEl.getAttribute('data-auto-open') === '1') {
                new bootstrap.Modal(modalEl).show();
            }
        });
    });
</script>
@endpush