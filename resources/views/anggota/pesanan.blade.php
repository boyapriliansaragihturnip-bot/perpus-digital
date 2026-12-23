@extends('layouts.app')

@section('title', 'Pesanan Saya')
@section('page-title', 'Riwayat Pesanan & Pembelian')

@section('content')
<div class="card border-0 shadow-sm rounded-4 overflow-hidden mb-4">
    <div class="card-header bg-white border-bottom py-3 px-4 d-flex flex-wrap justify-content-between align-items-center gap-2">
        <div>
            <h5 class="fw-bold text-dark mb-0">
                <i class="bi bi-bag-check-fill text-primary me-2"></i>Pesanan Saya
            </h5>
            <small class="text-muted">Riwayat pembelian buku fisik dan paket Bundle Membership Anda.</small>
        </div>
        <a href="{{ route('anggota.katalog') }}" class="btn btn-outline-primary btn-sm rounded-3 fw-semibold px-3">
            <i class="bi bi-shop me-1"></i> Kembali ke Katalog
        </a>
    </div>

    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light small text-uppercase text-muted">
                    <tr>
                        <th class="ps-4 py-3">Kode Transaksi</th>
                        <th class="py-3">Produk</th>
                        <th class="py-3">Jenis</th>
                        <th class="py-3">No. WhatsApp</th>
                        <th class="py-3">Total</th>
                        <th class="py-3">Status</th>
                        <th class="pe-4 py-3 text-end">Tanggal</th>
                    </tr>
                </thead>
                <tbody class="small">
                    @forelse ($orders as $order)
                        <tr>
                            <td class="ps-4 fw-semibold text-dark font-monospace">
                                {{ $order->order_code }}
                            </td>
                            <td>
                                @if ($order->order_type === 'bundle_membership')
                                    <div class="fw-semibold text-dark">
                                        <i class="bi bi-stars text-warning me-1"></i>Bundle Plus Membership (1 Bulan)
                                    </div>
                                    <span class="text-muted" style="font-size: 0.72rem;">Akses Diskon 15% + Kuota Pinjam 5 Buku</span>
                                @else
                                    <div class="fw-semibold text-dark">
                                        {{ $order->book->title ?? 'Buku Telah Dihapus' }}
                                    </div>
                                    @if ($order->book && $order->book->isbn)
                                        <span class="text-muted" style="font-size: 0.72rem;">ISBN: {{ $order->book->isbn }}</span>
                                    @endif
                                @endif
                            </td>
                            <td>
                                @if ($order->order_type === 'bundle_membership')
                                    <span class="badge bg-warning bg-opacity-25 text-dark border border-warning-subtle rounded-pill px-2 py-1">
                                        Membership
                                    </span>
                                @elseif ($order->order_type === 'print')
                                    <span class="badge bg-primary bg-opacity-10 text-primary border border-primary-subtle rounded-pill px-2 py-1">
                                        Buku Fisik
                                    </span>
                                @else
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info-subtle rounded-pill px-2 py-1">
                                        E-book
                                    </span>
                                @endif
                            </td>
                            <td class="text-muted">{{ $order->customer_phone ?: '-' }}</td>
                            <td class="fw-bold text-dark">
                                Rp {{ number_format($order->amount, 0, ',', '.') }}
                            </td>
                            <td>
                                @if ($order->status === 'paid')
                                    <span class="badge bg-success text-white rounded-pill px-3 py-1">
                                        <i class="bi bi-check-circle-fill me-1"></i> Lunas
                                    </span>
                                @elseif ($order->status === 'pending')
                                    <span class="badge bg-warning text-dark rounded-pill px-3 py-1">
                                        <i class="bi bi-clock-fill me-1"></i> Menunggu
                                    </span>
                                @else
                                    <span class="badge bg-danger text-white rounded-pill px-3 py-1">
                                        <i class="bi bi-x-circle-fill me-1"></i> Gagal / Batal
                                    </span>
                                @endif
                            </td>
                            <td class="pe-4 text-end text-muted">
                                {{ $order->created_at ? $order->created_at->format('d M Y, H:i') : '-' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-5 text-muted">
                                <div class="bg-light d-inline-flex p-3 rounded-circle mb-2">
                                    <i class="bi bi-bag-x fs-3 text-secondary"></i>
                                </div>
                                <div class="fw-semibold text-dark">Belum Ada Pesanan</div>
                                <div class="small mb-3">Riwayat pembelian buku fisik atau membership Anda akan muncul di sini.</div>
                                <a href="{{ route('anggota.katalog') }}" class="btn btn-primary btn-sm rounded-3 px-4">
                                    Mulai Belanja di Katalog
                                </a>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($orders->hasPages())
        <div class="card-footer bg-white border-top py-3 d-flex justify-content-center">
            {{ $orders->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>
@endsection