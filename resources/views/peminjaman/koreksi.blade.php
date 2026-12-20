@extends('layouts.app')

@section('title', 'Koreksi Peminjaman - ' . $peminjaman->kode_peminjaman)
@section('page-title', 'Koreksi Transaksi Peminjaman')

@section('content')
@if (session('error'))
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <i class="bi bi-exclamation-triangle-fill me-1"></i> {{ session('error') }}
    </div>
@endif

@if ($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <ul class="mb-0 small">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif

<div class="card border shadow-sm rounded-4 overflow-hidden">
    <div class="card-header bg-light d-flex justify-content-between align-items-center py-3">
        <div>
            <h6 class="fw-bold mb-0">Koreksi Peminjaman: <span class="text-primary">{{ $peminjaman->kode_peminjaman }}</span></h6>
            <small class="text-muted">Perbaiki jika terjadi salah input anggota, tanggal, atau eksemplar buku</small>
        </div>
        <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary btn-sm">
            <i class="bi bi-arrow-left me-1"></i> Kembali
        </a>
    </div>
    <div class="card-body p-4">
        <form action="{{ route('peminjaman.updateKoreksi', $peminjaman->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <label class="form-label fw-semibold small">Anggota Peminjam <span class="text-danger">*</span></label>
                    <select name="member_id" class="form-select" required>
                        @foreach ($members as $member)
                            <option value="{{ $member->id }}" {{ old('member_id', $peminjaman->member_id) == $member->id ? 'selected' : '' }}>
                                {{ $member->no_kartu_anggota }} — {{ $member->user->nama_lengkap ?? '-' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Tanggal Pinjam <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_pinjam" class="form-control"
                           value="{{ old('tanggal_pinjam', \Carbon\Carbon::parse($peminjaman->tanggal_pinjam)->format('Y-m-d')) }}" required>
                </div>
                <div class="col-md-3">
                    <label class="form-label fw-semibold small">Jatuh Tempo <span class="text-danger">*</span></label>
                    <input type="date" name="tanggal_jatuh_tempo" class="form-control"
                           value="{{ old('tanggal_jatuh_tempo', \Carbon\Carbon::parse($peminjaman->tanggal_jatuh_tempo)->format('Y-m-d')) }}" required>
                </div>
            </div>

            <div class="mb-4">
                <label class="form-label fw-semibold small">Eksemplar Buku <span class="text-danger">*</span></label>
                @php
                    $selectedIds = old('exemplar_ids', $currentExemplarIds);
                @endphp
                @foreach ($selectedIds as $exId)
                    <div class="mb-2">
                        <select name="exemplar_ids[]" class="form-select" required>
                            @foreach ($availableExemplars as $ex)
                                <option value="{{ $ex->id }}" {{ (int) $exId === (int) $ex->id ? 'selected' : '' }}>
                                    [{{ $ex->copy_code }}] {{ $ex->book->title ?? '-' }} {{ $ex->rak ? '(Rak: ' . $ex->rak->kode_rak . ')' : '' }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                @endforeach
                <small class="text-muted">Jika eksemplar diganti, stok buku lama otomatis kembali menjadi <strong>Available</strong>.</small>
            </div>

            <div class="d-flex gap-2">
                <button type="submit" class="btn btn-warning fw-semibold px-4">
                    <i class="bi bi-check2-circle me-1"></i> Simpan Koreksi
                </button>
                <a href="{{ route('peminjaman.index') }}" class="btn btn-outline-secondary px-4">Batal</a>
            </div>
        </form>
    </div>
</div>
@endsection