<?php

namespace App\Http\Controllers;

use App\Helpers\WhatsAppHelper;
use App\Models\Book;
use App\Models\Denda;
use App\Models\DetailPeminjaman;
use App\Models\DetailPengembalian;
use App\Models\ExemplarBook;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PengembalianController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $pengembalianList = Pengembalian::with(['peminjaman.member.user', 'petugas', 'details.exemplar.book', 'details.denda'])
            ->when($search !== '', function ($query) use ($search) {
                $keyword = mb_strtolower($search);
                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(kode_pengembalian) LIKE ?', ["%{$keyword}%"])
                      ->orWhereHas('peminjaman', function ($pq) use ($keyword) {
                          $pq->whereRaw('LOWER(kode_peminjaman) LIKE ?', ["%{$keyword}%"])
                             ->orWhereHas('member', function ($mq) use ($keyword) {
                                 $mq->whereRaw('LOWER(no_kartu_anggota) LIKE ?', ["%{$keyword}%"])
                                    ->orWhereHas('user', function ($uq) use ($keyword) {
                                        $uq->whereRaw('LOWER(nama_lengkap) LIKE ?', ["%{$keyword}%"]);
                                    });
                             });
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pengembalian.index', compact('pengembalianList', 'search'));
    }

    public function create(Request $request)
    {
        $prefix = 'RTN-' . date('Ym') . '-';
        $lastReturn = Pengembalian::withTrashed()
            ->where('kode_pengembalian', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastReturn ? ((int) substr($lastReturn->kode_pengembalian, -3)) + 1 : 1;
        $autoKode = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $peminjamanAktif = Peminjaman::with([
                'member.user',
                'details' => function ($q) {
                    $q->where('status', 'dipinjam')->with('exemplar.book');
                },
            ])
            ->where('status', 'aktif')
            ->whereHas('details', function ($q) {
                $q->where('status', 'dipinjam');
            })
            ->latest()
            ->get();

        // Daftar semua buku yang sedang dipinjam (untuk tombol + Tambah Buku Lain)
        $semuaDetailDipinjam = DetailPeminjaman::with(['peminjaman.member.user', 'exemplar.book'])
            ->where('status', 'dipinjam')
            ->whereHas('peminjaman', function ($q) {
                $q->where('status', 'aktif');
            })
            ->get();

        $selectedPeminjaman = null;
        $estimasiTerlambat = 0;

        if ($request->filled('peminjaman_id')) {
            $selectedPeminjaman = Peminjaman::with([
                    'member.user',
                    'details' => function ($q) {
                        $q->where('status', 'dipinjam')->with('exemplar.book');
                    },
                ])
                ->where('status', 'aktif')
                ->find($request->input('peminjaman_id'));

            if ($selectedPeminjaman) {
                $jatuhTempo = Carbon::parse($selectedPeminjaman->tanggal_jatuh_tempo)->startOfDay();
                $hariIni = Carbon::now()->startOfDay();
                $estimasiTerlambat = $hariIni->gt($jatuhTempo) ? $jatuhTempo->diffInDays($hariIni) : 0;
            }
        }

        return view('pengembalian.create', compact(
            'autoKode',
            'peminjamanAktif',
            'semuaDetailDipinjam',
            'selectedPeminjaman',
            'estimasiTerlambat'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pengembalian' => 'required|string|max:50|unique:pengembalian,kode_pengembalian',
            'peminjaman_id' => 'required|exists:peminjaman,id',
            'tanggal_kembali' => 'required|date|before_or_equal:today',
            'catatan' => 'nullable|string',
            'tarif_denda_per_hari' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.detail_peminjaman_id' => 'required|distinct|exists:detail_peminjaman,id',
            'items.*.kondisi_kembali' => 'required|in:dikembalikan baik,dikembalikan rusak,dinyatakan hilang',
            'items.*.persen_denda' => 'nullable|numeric|min:0|max:100',
            'items.*.notes' => 'nullable|string',
            'items.*.denda_tambahan' => 'nullable|numeric|min:0',
        ], [
            'items.required' => 'Pilih minimal satu buku/eksemplar yang akan dikembalikan.',
            'items.min' => 'Pilih minimal satu buku/eksemplar yang akan dikembalikan.',
            'items.*.detail_peminjaman_id.distinct' => 'Terdapat eksemplar buku yang dipilih lebih dari satu kali.',
            'tanggal_kembali.required' => 'Tanggal buku dikembalikan wajib diisi.',
            'tanggal_kembali.before_or_equal' => 'Tanggal buku dikembalikan tidak boleh melebihi hari ini.',
        ]);

        $tanggalKembali = Carbon::parse($validated['tanggal_kembali'])->startOfDay();
        $tarifPerHari = (float) ($validated['tarif_denda_per_hari'] ?? 1000);

        $detailIds = collect($validated['items'])->pluck('detail_peminjaman_id')->all();
        $detailRecords = DetailPeminjaman::with(['peminjaman', 'exemplar.book'])
            ->whereIn('id', $detailIds)
            ->get()
            ->keyBy('id');

        foreach ($validated['items'] as $item) {
            $det = $detailRecords->get($item['detail_peminjaman_id']);
            if (!$det || $det->status !== 'dipinjam' || !$det->peminjaman || $det->peminjaman->status !== 'aktif') {
                return back()->withInput()->with('error', 'Terdapat eksemplar yang tidak valid atau sudah dikembalikan.');
            }

            $tglPinjam = Carbon::parse($det->peminjaman->tanggal_pinjam)->startOfDay();
            if ($tanggalKembali->lt($tglPinjam)) {
                return back()->withInput()->with(
                    'error',
                    'Tanggal kembali tidak boleh lebih awal dari tanggal pinjam (' . $tglPinjam->format('d/m/Y') . ') pada ' . $det->peminjaman->kode_peminjaman . '.'
                );
            }
        }

        try {
            DB::transaction(function () use ($validated, $detailRecords, $tanggalKembali, $tarifPerHari) {
                $groupedByPeminjaman = collect($validated['items'])->groupBy(function ($item) use ($detailRecords) {
                    return $detailRecords->get($item['detail_peminjaman_id'])->peminjaman_id;
                });

                $affectedBookIds = [];

                foreach ($groupedByPeminjaman as $peminjamanId => $itemsGroup) {
                    $peminjaman = Peminjaman::lockForUpdate()->findOrFail($peminjamanId);
                    $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();

                    $terlambatHari = $tanggalKembali->gt($jatuhTempo)
                        ? $jatuhTempo->diffInDays($tanggalKembali)
                        : 0;

                    $prefix = 'RTN-' . date('Ym') . '-';
                    $lastReturn = Pengembalian::withTrashed()
                        ->where('kode_pengembalian', 'like', $prefix . '%')
                        ->orderByDesc('id')
                        ->lockForUpdate()
                        ->first();
                    $nextNumber = $lastReturn ? ((int) substr($lastReturn->kode_pengembalian, -3)) + 1 : 1;
                    $kodePengembalian = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

                    $waktuKembali = $tanggalKembali->copy()->setTimeFrom(Carbon::now())->format('Y-m-d H:i:s');

                    $pengembalian = Pengembalian::create([
                        'kode_pengembalian' => $kodePengembalian,
                        'peminjaman_id' => $peminjaman->id,
                        'user_id' => Auth::id(),
                        'waktu_kembali' => $waktuKembali,
                        'terlambat_hari' => $terlambatHari,
                        'catatan' => $validated['catatan'] ?? null,
                    ]);

                    foreach ($itemsGroup as $item) {
                        $detailPinjam = $detailRecords->get($item['detail_peminjaman_id']);
                        $exemplar = $detailPinjam->exemplar;
                        $bookModel = $exemplar->book ?? null;
                        $hargaBuku = (float) ($bookModel->harga ?? $bookModel->price ?? $exemplar->harga ?? 0);
                        $kondisi = $item['kondisi_kembali'];

                        $detailKembali = DetailPengembalian::create([
                            'pengembalian_id' => $pengembalian->id,
                            'detail_peminjaman_id' => $detailPinjam->id,
                            'exemplar_id' => $exemplar->id,
                            'kondisi_kembali' => $kondisi,
                            'notes' => $item['notes'] ?? null,
                        ]);

                        if ($kondisi === 'dikembalikan baik') {
                            $detailPinjam->update(['status' => 'dikembalikan']);
                            $exemplar->update([
                                'status' => 'available',
                                'book_condition' => 'Baik',
                            ]);
                        } elseif ($kondisi === 'dikembalikan rusak') {
                            $detailPinjam->update(['status' => 'rusak']);
                            $exemplar->update([
                                'status' => 'maintenance',
                                'book_condition' => 'Rusak',
                            ]);
                        } else {
                            $detailPinjam->update(['status' => 'hilang']);
                            $exemplar->update([
                                'status' => 'lost',
                                'book_condition' => 'Hilang',
                            ]);
                        }

                        if ($terlambatHari > 0 && $tarifPerHari > 0) {
                            Denda::create([
                                'detail_pengembalian_id' => $detailKembali->id,
                                'jenis_denda' => 'keterlambatan',
                                'jumlah_denda' => $terlambatHari * $tarifPerHari,
                                'jumlah_dibayar' => 0,
                                'status_pembayaran' => 'belum_dibayar',
                            ]);
                        }

                        $dendaTambahan = 0;
                        if ($kondisi === 'dinyatakan hilang') {
                            $dendaTambahan = $hargaBuku > 0
                                ? $hargaBuku
                                : (float) ($item['denda_tambahan'] ?? 0);
                        } elseif ($kondisi === 'dikembalikan rusak') {
                            $persen = (float) ($item['persen_denda'] ?? 0);
                            if ($hargaBuku > 0 && $persen > 0) {
                                $dendaTambahan = round(($hargaBuku * $persen) / 100);
                            } else {
                                $dendaTambahan = (float) ($item['denda_tambahan'] ?? 0);
                            }
                        }

                        if ($dendaTambahan > 0 && in_array($kondisi, ['dikembalikan rusak', 'dinyatakan hilang'], true)) {
                            Denda::create([
                                'detail_pengembalian_id' => $detailKembali->id,
                                'jenis_denda' => $kondisi === 'dikembalikan rusak' ? 'buku_rusak' : 'buku_hilang',
                                'jumlah_denda' => $dendaTambahan,
                                'jumlah_dibayar' => 0,
                                'status_pembayaran' => 'belum_dibayar',
                            ]);
                        }

                        $affectedBookIds[] = $exemplar->book_id;
                    }

                    $sisaDipinjam = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)
                        ->where('status', 'dipinjam')
                        ->count();

                    if ($sisaDipinjam === 0) {
                        $peminjaman->update([
                            'status' => 'selesai',
                        ]);
                    }
                }

                foreach (array_unique($affectedBookIds) as $bookId) {
                    $this->syncBookStock($bookId);
                }
            });

            // Kirim notifikasi otomatis WhatsApp saat pengembalian berhasil
            $lastReturnPeminjaman = Peminjaman::with('member.user')->find($validated['peminjaman_id']);
            $member = $lastReturnPeminjaman->member ?? null;
            $userMember = $member->user ?? null;
            $noHp = $this->resolveMemberPhone($member, $userMember);
            $namaAnggota = $userMember->nama_lengkap ?? 'Anggota';
            $kodePinjam = $lastReturnPeminjaman->kode_peminjaman ?? '-';
            $jumlahBuku = count($validated['items']);

            $pesanWa = "Halo *{$namaAnggota}*,\n\n"
                . "Pengembalian buku di *E-Perpustakaan* telah dicatat:\n"
                . "- No. Peminjaman: *{$kodePinjam}*\n"
                . "- Jumlah Eksemplar: {$jumlahBuku} buku\n"
                . "- Tanggal Kembali: " . $tanggalKembali->format('d/m/Y') . "\n"
                . "- Waktu Proses: " . now()->format('d/m/Y H:i') . " WIB\n\n"
                . "Jika terdapat denda keterlambatan/kerusakan, silakan cek di aplikasi atau hubungi petugas. Terima kasih.";

            WhatsAppHelper::sendViaFonnte($noHp, $pesanWa);
            $waUrl = WhatsAppHelper::buildUrl($noHp, $pesanWa);

            return redirect()->route('pengembalian.index')
                ->with('success', 'Proses pengembalian buku berhasil disimpan.')
                ->with('wa_url', $waUrl);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    public function show(Pengembalian $pengembalian)
    {
        $pengembalian->load([
            'peminjaman.member.user',
            'petugas',
            'details.exemplar.book',
            'details.denda',
        ]);

        return view('pengembalian.show', compact('pengembalian'));
    }

    // Menampilkan form koreksi pengembalian & penyesuaian denda
    public function koreksi(Pengembalian $pengembalian)
    {
        $pengembalian->load([
            'peminjaman.member.user',
            'petugas',
            'details.detailPeminjaman',
            'details.exemplar.book',
            'details.denda',
        ]);

        return view('pengembalian.koreksi', compact('pengembalian'));
    }

    // Menyimpan hasil koreksi pengembalian beserta skenario dana kelebihan/kekurangan
    public function updateKoreksi(Request $request, Pengembalian $pengembalian)
    {
        $validated = $request->validate([
            'catatan_koreksi' => 'nullable|string|max:500',
            'items' => 'required|array|min:1',
            'items.*.detail_pengembalian_id' => 'required|exists:detail_pengembalian,id',
            'items.*.kondisi_kembali' => 'required|in:dikembalikan baik,dikembalikan rusak,dinyatakan hilang',
            'items.*.denda_kondisi_baru' => 'nullable|numeric|min:0',
            'items.*.notes' => 'nullable|string',
        ]);

        $catatanKoreksi = trim((string) ($validated['catatan_koreksi'] ?? ''));

        try {
            DB::transaction(function () use ($validated, $pengembalian, $catatanKoreksi) {
                $pengembalian->load(['details.detailPeminjaman', 'details.exemplar.book', 'details.denda']);
                $affectedBookIds = [];

                foreach ($validated['items'] as $itemInput) {
                    $detailKembali = $pengembalian->details->firstWhere('id', (int) $itemInput['detail_pengembalian_id']);
                    if (!$detailKembali) {
                        continue;
                    }

                    $kondisiBaru = $itemInput['kondisi_kembali'];
                    $dendaBaru = $kondisiBaru === 'dikembalikan baik'
                        ? 0
                        : (float) ($itemInput['denda_kondisi_baru'] ?? 0);

                    // 1. Update detail pengembalian, detail peminjaman, & kondisi eksemplar
                    $detailKembali->update([
                        'kondisi_kembali' => $kondisiBaru,
                        'notes' => $itemInput['notes'] ?? $detailKembali->notes,
                    ]);

                    $exemplar = $detailKembali->exemplar;
                    $detailPinjam = $detailKembali->detailPeminjaman;

                    if ($kondisiBaru === 'dikembalikan baik') {
                        $detailPinjam?->update(['status' => 'dikembalikan']);
                        $exemplar?->update(['status' => 'available', 'book_condition' => 'Baik']);
                    } elseif ($kondisiBaru === 'dikembalikan rusak') {
                        $detailPinjam?->update(['status' => 'rusak']);
                        $exemplar?->update(['status' => 'maintenance', 'book_condition' => 'Rusak']);
                    } else {
                        $detailPinjam?->update(['status' => 'hilang']);
                        $exemplar?->update(['status' => 'lost', 'book_condition' => 'Hilang']);
                    }

                    if ($exemplar) {
                        $affectedBookIds[] = $exemplar->book_id;
                    }

                    // 2. Cari denda kondisi yang ada (buku_rusak / buku_hilang)
                    $dendaKondisi = $detailKembali->denda
                        ->whereIn('jenis_denda', ['buku_rusak', 'buku_hilang'])
                        ->first();

                    $jenisBaru = $kondisiBaru === 'dinyatakan hilang' ? 'buku_hilang' : 'buku_rusak';

                    if ($dendaKondisi) {
                        $totalDibayar = (float) $dendaKondisi->jumlah_dibayar;
                        $selisih = $totalDibayar - $dendaBaru; // > 0 kelebihan, < 0 kekurangan

                        if ($selisih > 0) {
                            $statusDana = 'kelebihan';
                            $danaDiselesaikan = false;
                            $statusPembayaran = 'lunas';
                        } elseif ($selisih < 0) {
                            $statusDana = 'kekurangan';
                            $danaDiselesaikan = false;
                            $statusPembayaran = $totalDibayar > 0 ? 'sebagian' : 'belum_dibayar';
                        } else {
                            $statusDana = 'normal';
                            $danaDiselesaikan = true;
                            $statusPembayaran = ($dendaBaru === 0 || $totalDibayar >= $dendaBaru) ? 'lunas' : 'belum_dibayar';
                        }

                        $dendaKondisi->update([
                            'jenis_denda' => $kondisiBaru === 'dikembalikan baik' ? $dendaKondisi->jenis_denda : $jenisBaru,
                            'jumlah_denda' => $dendaBaru,
                            'selisih_dana' => $selisih,
                            'status_dana' => $statusDana,
                            'dana_diselesaikan' => $danaDiselesaikan,
                            'status_pembayaran' => $statusPembayaran,
                            'catatan_koreksi' => $catatanKoreksi !== '' ? $catatanKoreksi : $dendaKondisi->catatan_koreksi,
                            'dikoreksi_oleh' => Auth::id(),
                            'dikoreksi_at' => now(),
                        ]);
                    } elseif ($dendaBaru > 0 && in_array($kondisiBaru, ['dikembalikan rusak', 'dinyatakan hilang'], true)) {
                        Denda::create([
                            'detail_pengembalian_id' => $detailKembali->id,
                            'jenis_denda' => $jenisBaru,
                            'jumlah_denda' => $dendaBaru,
                            'jumlah_dibayar' => 0,
                            'selisih_dana' => -$dendaBaru,
                            'status_dana' => 'kekurangan',
                            'dana_diselesaikan' => false,
                            'status_pembayaran' => 'belum_dibayar',
                            'catatan_koreksi' => $catatanKoreksi !== '' ? $catatanKoreksi : null,
                            'dikoreksi_oleh' => Auth::id(),
                            'dikoreksi_at' => now(),
                        ]);
                    }
                }

                if ($catatanKoreksi !== '') {
                    $pengembalian->update([
                        'catatan' => trim(($pengembalian->catatan ? $pengembalian->catatan . ' | ' : '') . 'Koreksi: ' . $catatanKoreksi),
                    ]);
                }

                foreach (array_unique($affectedBookIds) as $bookId) {
                    $this->syncBookStock($bookId);
                }
            });

            // Kirim notifikasi otomatis WhatsApp hasil koreksi
            $pengembalian->load(['peminjaman.member.user', 'details.denda']);
            $member = $pengembalian->peminjaman->member ?? null;
            $userMember = $member->user ?? null;
            $noHp = $this->resolveMemberPhone($member, $userMember);
            $namaAnggota = $userMember->nama_lengkap ?? 'Anggota';
            $kodeReturn = $pengembalian->kode_pengembalian;

            $totalKelebihan = 0;
            $totalKekurangan = 0;
            foreach ($pengembalian->details as $det) {
                foreach ($det->denda as $d) {
                    if ($d->status_dana === 'kelebihan' && !$d->dana_diselesaikan) {
                        $totalKelebihan += abs((float) $d->selisih_dana);
                    } elseif ($d->status_dana === 'kekurangan' && !$d->dana_diselesaikan) {
                        $totalKekurangan += abs((float) $d->selisih_dana);
                    }
                }
            }

            $barisSelisih = '';
            if ($totalKelebihan > 0) {
                $barisSelisih .= "- *Dana Kelebihan (Refund): Rp " . number_format($totalKelebihan, 0, ',', '.') . "*\n";
            }
            if ($totalKekurangan > 0) {
                $barisSelisih .= "- *Dana Kekurangan: Rp " . number_format($totalKekurangan, 0, ',', '.') . "*\n";
            }

            $pesanWa = "Halo *{$namaAnggota}*,\n\n"
                . "Transaksi pengembalian *{$kodeReturn}* di *E-Perpustakaan* telah dikoreksi:\n"
                . $barisSelisih
                . ($catatanKoreksi !== '' ? "- Catatan: {$catatanKoreksi}\n" : '')
                . "- Waktu Koreksi: " . now()->format('d/m/Y H:i') . " WIB\n\n"
                . "Silakan hubungi petugas perpustakaan untuk informasi lebih lanjut. Terima kasih.";

            WhatsAppHelper::sendViaFonnte($noHp, $pesanWa);
            $waUrl = WhatsAppHelper::buildUrl($noHp, $pesanWa);

            return redirect()->route('pengembalian.show', $pengembalian->id)
                ->with('success', 'Data pengembalian berhasil dikoreksi dan selisih denda telah diperbarui.')
                ->with('wa_url', $waUrl);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal mengoreksi pengembalian: ' . $e->getMessage());
        }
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

    private function syncBookStock(int $bookId): void
    {
        $book = Book::find($bookId);
        if ($book) {
            $tersedia = ExemplarBook::where('book_id', $bookId)
                ->where('status', 'available')
                ->count();

            $total = ExemplarBook::where('book_id', $bookId)
                ->where('status', '!=', 'lost')
                ->count();

            $book->update([
                'stok_tersedia' => $tersedia,
                'total_stok' => $total,
            ]);
        }
    }
}