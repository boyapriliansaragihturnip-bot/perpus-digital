<?php

namespace App\Http\Controllers;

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
    // Menampilkan daftar seluruh transaksi pengembalian
    public function index(Request $request)
    {
        $search = $request->input('search');

        $pengembalianList = Pengembalian::with(['peminjaman.member.user', 'petugas', 'details.exemplar.book', 'details.denda'])
            ->when($search, function ($query, $search) {
                $query->where('kode_pengembalian', 'like', "%{$search}%")
                      ->orWhereHas('peminjaman', function ($q) use ($search) {
                          $q->where('kode_peminjaman', 'like', "%{$search}%")
                            ->orWhereHas('member.user', function ($u) use ($search) {
                                $u->where('nama_lengkap', 'like', "%{$search}%");
                            });
                      });
            })
            ->latest()
            ->paginate(10);

        return view('pengembalian.index', compact('pengembalianList', 'search'));
    }

    // Menampilkan form proses pengembalian berdasarkan peminjaman aktif
    public function create(Request $request)
    {
        $prefix = 'RTN-' . date('Ym') . '-';
        $lastReturn = Pengembalian::withTrashed()
            ->where('kode_pengembalian', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastReturn ? ((int) substr($lastReturn->kode_pengembalian, -3)) + 1 : 1;
        $autoKode = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        $peminjamanAktif = Peminjaman::with(['member.user', 'details.exemplar.book'])
            ->where('status', 'aktif')
            ->latest()
            ->get();

        $selectedPeminjaman = null;
        $estimasiTerlambat = 0;

        if ($request->filled('peminjaman_id')) {
            $selectedPeminjaman = Peminjaman::with(['member.user', 'details.exemplar.book'])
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
            'selectedPeminjaman',
            'estimasiTerlambat'
        ));
    }

    // Menyimpan transaksi pengembalian, denda otomatis, dan pembaruan status eksemplar & stok buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_pengembalian' => 'required|string|max:50|unique:pengembalian,kode_pengembalian',
            'peminjaman_id' => 'required|exists:peminjaman,id|unique:pengembalian,peminjaman_id',
            'waktu_kembali' => 'required|date',
            'catatan' => 'nullable|string',
            'tarif_denda_per_hari' => 'nullable|numeric|min:0',
            'items' => 'required|array|min:1',
            'items.*.detail_peminjaman_id' => 'required|exists:detail_peminjaman,id',
            'items.*.kondisi_kembali' => 'required|in:dikembalikan baik,dikembalikan rusak,dinyatakan hilang',
            'items.*.notes' => 'nullable|string',
            'items.*.denda_tambahan' => 'nullable|numeric|min:0',
        ]);

        $peminjaman = Peminjaman::with('details.exemplar')->findOrFail($validated['peminjaman_id']);

        if ($peminjaman->status !== 'aktif') {
            return back()->with('error', 'Transaksi peminjaman ini sudah selesai diproses.');
        }

        try {
            DB::transaction(function () use ($validated, $peminjaman) {
                $waktuKembali = Carbon::parse($validated['waktu_kembali']);
                $jatuhTempo = Carbon::parse($peminjaman->tanggal_jatuh_tempo)->startOfDay();
                $tanggalKembali = $waktuKembali->copy()->startOfDay();

                $terlambatHari = $tanggalKembali->gt($jatuhTempo)
                    ? $jatuhTempo->diffInDays($tanggalKembali)
                    : 0;

                $tarifPerHari = (float) ($validated['tarif_denda_per_hari'] ?? 1000);

                $pengembalian = Pengembalian::create([
                    'kode_pengembalian' => $validated['kode_pengembalian'],
                    'peminjaman_id' => $peminjaman->id,
                    'user_id' => Auth::id(),
                    'waktu_kembali' => $waktuKembali->format('Y-m-d H:i:s'),
                    'terlambat_hari' => $terlambatHari,
                    'catatan' => $validated['catatan'] ?? null,
                ]);

                $affectedBookIds = [];

                foreach ($validated['items'] as $item) {
                    $detailPinjam = DetailPeminjaman::with('exemplar')->findOrFail($item['detail_peminjaman_id']);
                    $exemplar = $detailPinjam->exemplar;
                    $kondisi = $item['kondisi_kembali'];

                    $detailKembali = DetailPengembalian::create([
                        'pengembalian_id' => $pengembalian->id,
                        'detail_peminjaman_id' => $detailPinjam->id,
                        'exemplar_id' => $exemplar->id,
                        'kondisi_kembali' => $kondisi,
                        'notes' => $item['notes'] ?? null,
                    ]);

                    // Perbarui status unit eksemplar fisik (1 baris = 1 unit buku)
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
                    } else { // dinyatakan hilang
                        $detailPinjam->update(['status' => 'hilang']);
                        $exemplar->update([
                            'status' => 'lost',
                            'book_condition' => 'Hilang',
                        ]);
                    }

                    // 1. Denda keterlambatan
                    if ($terlambatHari > 0 && $tarifPerHari > 0) {
                        Denda::create([
                            'detail_pengembalian_id' => $detailKembali->id,
                            'jenis_denda' => 'keterlambatan',
                            'jumlah_denda' => $terlambatHari * $tarifPerHari,
                            'jumlah_dibayar' => 0,
                            'status_pembayaran' => 'belum_dibayar',
                        ]);
                    }

                    // 2. Denda buku rusak / hilang
                    $dendaTambahan = (float) ($item['denda_tambahan'] ?? 0);
                    if ($dendaTambahan > 0 && in_array($kondisi, ['dikembalikan rusak', 'dinyatakan hilang'])) {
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

                $peminjaman->update(['status' => 'selesai']);

                foreach (array_unique($affectedBookIds) as $bookId) {
                    $this->syncBookStock($bookId);
                }
            });

            return redirect()->route('pengembalian.index')->with('success', 'Proses pengembalian buku berhasil disimpan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memproses pengembalian: ' . $e->getMessage());
        }
    }

    // Menampilkan detail transaksi pengembalian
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