<?php

namespace App\Http\Controllers;

use App\Helpers\WhatsAppHelper;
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
        $sisaTagihan = max(0, $denda->jumlah_denda - $denda->jumlah_dibayar);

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
        $nominalBayar = (float) $validated['nominal_bayar'];
        $totalDibayarBaru = $denda->jumlah_dibayar + $nominalBayar;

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

        // Kirim notifikasi otomatis WhatsApp
        $denda->load(['detailPengembalian.pengembalian.peminjaman.member.user', 'detailPengembalian.exemplar.book']);
        $member = $denda->detailPengembalian->pengembalian->peminjaman->member ?? null;
        $userMember = $member->user ?? null;
        $noHp = $this->resolveMemberPhone($member, $userMember);
        $namaAnggota = $userMember->nama_lengkap ?? 'Anggota';
        $kodePinjam = $denda->detailPengembalian->pengembalian->peminjaman->kode_peminjaman ?? '-';
        $judulBuku = $denda->detailPengembalian->exemplar->book->title ?? '-';
        $sisaAkhir = max(0, $denda->jumlah_denda - $totalDibayarBaru);
        $labelJenis = ucwords(str_replace('_', ' ', $denda->jenis_denda));
        $labelStatus = $statusBaru === 'lunas' ? 'LUNAS' : 'SEBAGIAN';

        $pesanWa = "Halo *{$namaAnggota}*,\n\n"
            . "Pembayaran denda di *E-Perpustakaan* telah diterima:\n"
            . "- No. Transaksi: *{$kodePinjam}*\n"
            . "- Buku: {$judulBuku}\n"
            . "- Jenis Denda: {$labelJenis}\n"
            . "- Nominal Bayar: *Rp " . number_format($nominalBayar, 0, ',', '.') . "*\n"
            . "- Total Sudah Dibayar: Rp " . number_format($totalDibayarBaru, 0, ',', '.') . "\n"
            . "- Sisa Tagihan: Rp " . number_format($sisaAkhir, 0, ',', '.') . "\n"
            . "- Status: *{$labelStatus}*\n"
            . "- Waktu: " . now()->format('d/m/Y H:i') . " WIB\n\n"
            . "Terima kasih.";

        WhatsAppHelper::sendViaFonnte($noHp, $pesanWa);
        $waUrl = WhatsAppHelper::buildUrl($noHp, $pesanWa);

        return back()
            ->with('success', 'Pembayaran denda berhasil dicatat.')
            ->with('wa_url', $waUrl);
    }

    // Menandai dana kelebihan hasil koreksi sudah dikembalikan (refund) ke anggota
    public function selesaikanKelebihan(Denda $denda)
    {
        $kelebihanHitung = max(0, (float) $denda->jumlah_dibayar - (float) $denda->jumlah_denda);
        $isKelebihan = ($denda->status_dana === 'kelebihan' || $kelebihanHitung > 0) && !$denda->dana_diselesaikan;

        if (!$isKelebihan) {
            return back()->with('error', 'Tidak ada dana kelebihan yang perlu dikembalikan.');
        }

        $nominalRefund = $kelebihanHitung > 0 ? $kelebihanHitung : abs((float) $denda->selisih_dana);

        $denda->load(['detailPengembalian.pengembalian.peminjaman.member.user', 'detailPengembalian.exemplar.book']);
        $member = $denda->detailPengembalian->pengembalian->peminjaman->member ?? null;
        $userMember = $member->user ?? null;
        $noHp = $this->resolveMemberPhone($member, $userMember);
        $namaAnggota = $userMember->nama_lengkap ?? 'Anggota';
        $kodePinjam = $denda->detailPengembalian->pengembalian->peminjaman->kode_peminjaman ?? '-';
        $judulBuku = $denda->detailPengembalian->exemplar->book->title ?? '-';

        $denda->update([
            'jumlah_dibayar'    => $denda->jumlah_denda,
            'selisih_dana'      => 0,
            'status_dana'       => 'normal',
            'dana_diselesaikan' => true,
        ]);

        $pesanWa = "Halo *{$namaAnggota}*,\n\n"
            . "Pengembalian *Dana Kelebihan (Refund)* dari *E-Perpustakaan* telah selesai diproses:\n"
            . "- No. Transaksi: *{$kodePinjam}*\n"
            . "- Buku: {$judulBuku}\n"
            . "- Total Denda Akhir: Rp " . number_format($denda->jumlah_denda, 0, ',', '.') . "\n"
            . "- *Dana Kelebihan Dikembalikan: Rp " . number_format($nominalRefund, 0, ',', '.') . "*\n"
            . "- Waktu: " . now()->format('d/m/Y H:i') . " WIB\n\n"
            . "Terima kasih.";

        WhatsAppHelper::sendViaFonnte($noHp, $pesanWa);
        $waUrl = WhatsAppHelper::buildUrl($noHp, $pesanWa);

        return back()
            ->with('success', 'Pengembalian dana kelebihan sebesar Rp ' . number_format($nominalRefund, 0, ',', '.') . ' telah ditandai selesai.')
            ->with('wa_url', $waUrl);
    }

    private function resolveMemberPhone($member, $userMember): ?string
    {
        $candidates = [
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
        ];

        foreach ($candidates as $value) {
            $trimmed = trim((string) $value);
            if ($trimmed !== '') {
                return $trimmed;
            }
        }

        return null;
    }
}