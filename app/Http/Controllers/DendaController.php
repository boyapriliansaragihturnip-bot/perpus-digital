<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use Illuminate\Http\Request;

class DendaController extends Controller
{
    // Menampilkan daftar seluruh catatan denda
    public function index(Request $request)
    {
        $status = $request->input('status_pembayaran');
        $jenis = $request->input('jenis_denda');

        $dendaList = Denda::with([
            'detailPengembalian.pengembalian.peminjaman.member.user',
            'detailPengembalian.exemplar.book',
        ])
            ->when($status, function ($query, $status) {
                $query->where('status_pembayaran', $status);
            })
            ->when($jenis, function ($query, $jenis) {
                $query->where('jenis_denda', $jenis);
            })
            ->latest()
            ->paginate(10);

        return view('denda.index', compact('dendaList', 'status', 'jenis'));
    }

    // Memproses pembayaran denda (sebagian atau lunas)
    public function bayar(Request $request, Denda $denda)
    {
        $sisaTagihan = $denda->jumlah_denda - $denda->jumlah_dibayar;

        if ($sisaTagihan <= 0) {
            return back()->with('error', 'Denda ini sudah lunas.');
        }

        $validated = $request->validate([
            'nominal_bayar' => ['required', 'numeric', 'min:1', 'max:' . $sisaTagihan],
        ], [
            'nominal_bayar.max' => 'Nominal pembayaran tidak boleh melebihi sisa denda (Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
        ]);

        $totalDibayarBaru = $denda->jumlah_dibayar + $validated['nominal_bayar'];

        if ($totalDibayarBaru >= $denda->jumlah_denda) {
            $statusBaru = 'lunas';
            $totalDibayarBaru = $denda->jumlah_denda;
        } else {
            $statusBaru = 'sebagian';
        }

        $denda->update([
            'jumlah_dibayar' => $totalDibayarBaru,
            'status_pembayaran' => $statusBaru,
        ]);

        return back()->with('success', 'Pembayaran denda berhasil dicatat.');
    }
}   