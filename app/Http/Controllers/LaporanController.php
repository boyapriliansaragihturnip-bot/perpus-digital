<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\Member;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    // Laporan Data Buku
    public function buku()
    {
        $books = Book::with(['publisher', 'authors', 'categories'])
            ->withCount('exemplars')
            ->orderBy('title')
            ->get();

        return view('laporan.buku', compact('books'));
    }

    // Laporan Data Anggota
    public function anggota()
    {
        $members = Member::with('user')
            ->withCount('peminjaman')
            ->latest()
            ->get();

        return view('laporan.anggota', compact('members'));
    }

    // Laporan Peminjaman (dengan filter tanggal)
    public function peminjaman(Request $request)
    {
        $dari = $request->input('dari_tanggal');
        $sampai = $request->input('sampai_tanggal');
        $status = $request->input('status');

        $peminjaman = Peminjaman::with(['member.user', 'petugas', 'details.exemplar.book'])
            ->when($dari, fn($q) => $q->whereDate('tanggal_pinjam', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('tanggal_pinjam', '<=', $sampai))
            ->when($status, fn($q) => $q->where('status', $status))
            ->latest('tanggal_pinjam')
            ->get();

        return view('laporan.peminjaman', compact('peminjaman', 'dari', 'sampai', 'status'));
    }

    // Laporan Pengembalian (dengan filter tanggal)
    public function pengembalian(Request $request)
    {
        $dari = $request->input('dari_tanggal');
        $sampai = $request->input('sampai_tanggal');

        $pengembalian = Pengembalian::with(['peminjaman.member.user', 'petugas', 'details.exemplar.book'])
            ->when($dari, fn($q) => $q->whereDate('waktu_kembali', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('waktu_kembali', '<=', $sampai))
            ->latest('waktu_kembali')
            ->get();

        return view('laporan.pengembalian', compact('pengembalian', 'dari', 'sampai'));
    }

    // Laporan Denda (dengan filter status pembayaran & tanggal)
    public function denda(Request $request)
    {
        $dari = $request->input('dari_tanggal');
        $sampai = $request->input('sampai_tanggal');
        $status = $request->input('status_pembayaran');

        $denda = Denda::with(['detailPengembalian.pengembalian.peminjaman.member.user', 'detailPengembalian.exemplar.book'])
            ->when($dari, fn($q) => $q->whereDate('created_at', '>=', $dari))
            ->when($sampai, fn($q) => $q->whereDate('created_at', '<=', $sampai))
            ->when($status, fn($q) => $q->where('status_pembayaran', $status))
            ->latest()
            ->get();

        $totalDenda = $denda->sum('jumlah_denda');
        $totalDibayar = $denda->sum('jumlah_dibayar');
        $totalSisa = $totalDenda - $totalDibayar;

        return view('laporan.denda', compact('denda', 'dari', 'sampai', 'status', 'totalDenda', 'totalDibayar', 'totalSisa'));
    }
}   