<?php

namespace App\Http\Controllers;

use App\Models\Denda;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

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

        $validator = Validator::make($request->all(), [
            'nominal_bayar' => ['required', 'numeric', 'min:1', 'max:' . $sisaTagihan],
        ], [
            'nominal_bayar.required' => 'Nominal pembayaran denda wajib diisi.',
            'nominal_bayar.numeric'  => 'Nominal pembayaran harus berupa angka.',
            'nominal_bayar.min'      => 'Nominal pembayaran minimal Rp 1.',
            'nominal_bayar.max'      => 'Nominal pembayaran tidak boleh melebihi sisa denda (Rp ' . number_format($sisaTagihan, 0, ',', '.') . ').',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'bayar_' . $denda->id]));
        }

        $validated = $validator->validated();
        $totalDibayarBaru = $denda->jumlah_dibayar + $validated['nominal_bayar'];

        if ($totalDibayarBaru >= $denda->jumlah_denda) {
            $statusBaru = 'lunas';
            $totalDibayarBaru = $denda->jumlah_denda;
            $selisihBaru = 0;
            $statusDanaBaru = 'normal';
            $danaDiselesaikan = true;
        } else {
            $statusBaru = 'sebagian';
            $selisihBaru = $denda->status_dana === 'kekurangan'
                ? -($denda->jumlah_denda - $totalDibayarBaru)
                : 0;
            $statusDanaBaru = $denda->status_dana === 'kekurangan' ? 'kekurangan' : 'normal';
            $danaDiselesaikan = $statusDanaBaru === 'normal';
        }

        $denda->update([
            'jumlah_dibayar'    => $totalDibayarBaru,
            'status_pembayaran' => $statusBaru,
            'selisih_dana'      => $selisihBaru,
            'status_dana'       => $statusDanaBaru,
            'dana_diselesaikan' => $danaDiselesaikan,
        ]);

        return back()->with('success', 'Pembayaran denda berhasil dicatat.');
    }

    // Menandai dana kelebihan hasil koreksi sudah dikembalikan (refund) ke anggota
    public function selesaikanKelebihan(Denda $denda)
    {
        if ($denda->status_dana !== 'kelebihan' || $denda->dana_diselesaikan) {
            return back()->with('error', 'Tidak ada dana kelebihan yang perlu dikembalikan.');
        }

        $denda->update([
            'jumlah_dibayar'    => $denda->jumlah_denda,
            'selisih_dana'      => 0,
            'status_dana'       => 'normal',
            'dana_diselesaikan' => true,
        ]);

        return back()->with('success', 'Pengembalian dana kelebihan ke anggota telah ditandai selesai.');
    }
}