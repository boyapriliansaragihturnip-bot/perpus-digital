<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\DetailPeminjaman;
use App\Models\ExemplarBook;
use App\Models\Member;
use App\Models\Peminjaman;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class PeminjamanController extends Controller
{
    // Menampilkan daftar seluruh transaksi peminjaman
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $status = trim((string) $request->input('status', ''));
        $user = Auth::user();

        $query = Peminjaman::with(['member.user', 'petugas', 'details.exemplar.book', 'pengembalian']);

        if ($user->role->name_role === 'anggota') {
            $memberId = $user->member ? $user->member->id : 0;
            $query->where('member_id', $memberId);
        }

        $peminjamanList = $query
            ->when($search !== '', function ($q) use ($search) {
                $keyword = mb_strtolower($search);
                $q->where(function ($subQuery) use ($keyword) {
                    $subQuery->whereRaw('LOWER(kode_peminjaman) LIKE ?', ["%{$keyword}%"])
                        ->orWhereHas('member', function ($mq) use ($keyword) {
                            $mq->whereRaw('LOWER(no_kartu_anggota) LIKE ?', ["%{$keyword}%"])
                               ->orWhereHas('user', function ($uq) use ($keyword) {
                                   $uq->whereRaw('LOWER(nama_lengkap) LIKE ?', ["%{$keyword}%"]);
                               });
                        });
                });
            })
            ->when($status !== '', function ($q) use ($status) {
                $q->where('status', $status);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('peminjaman.index', compact('peminjamanList', 'search', 'status'));
    }

    // Menampilkan form transaksi peminjaman baru
    public function create()
    {
        $prefix = 'TRX-' . date('Ym') . '-';
        $lastTrx = Peminjaman::withTrashed()
            ->where('kode_peminjaman', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastTrx ? ((int) substr($lastTrx->kode_peminjaman, -3)) + 1 : 1;
        $autoKode = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        // Ambil anggota aktif beserta jumlah eksemplar yang sedang dipinjam saat ini
        $members = Member::with('user')
            ->whereHas('user', function ($q) {
                $q->where('status', 'active');
            })
            ->get()
            ->map(function ($member) {
                $member->sedang_dipinjam_count = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member) {
                    $q->where('member_id', $member->id)->where('status', 'aktif');
                })->where('status', 'dipinjam')->count();

                return $member;
            });

        // Ambil eksemplar buku yang statusnya available
        $availableExemplars = ExemplarBook::with(['book', 'rak'])
            ->where('status', 'available')
            ->get();

        return view('peminjaman.create', compact('autoKode', 'members', 'availableExemplars'));
    }

    // Menyimpan transaksi peminjaman dan memperbarui status eksemplar & stok buku
    public function store(Request $request)
    {
        $validated = $request->validate([
            'kode_peminjaman' => 'required|string|max:50|unique:peminjaman,kode_peminjaman',
            'member_id' => 'required|exists:members,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'exemplar_ids' => 'required|array|min:1',
            'exemplar_ids.*' => 'required|distinct|exists:exemplar_book,id',
        ], [
            'member_id.required' => 'Pilih anggota peminjam terlebih dahulu.',
            'exemplar_ids.required' => 'Pilih minimal satu buku untuk dipinjam.',
            'exemplar_ids.*.distinct' => 'Entri buku yang sama tidak boleh dipilih lebih dari satu kali.',
        ]);

        $member = Member::findOrFail($validated['member_id']);

        $sedangDipinjam = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member) {
            $q->where('member_id', $member->id)->where('status', 'aktif');
        })->where('status', 'dipinjam')->count();

        $jumlahAkanDipinjam = count($validated['exemplar_ids']);

        if (($sedangDipinjam + $jumlahAkanDipinjam) > $member->maksimal_peminjaman) {
            $sisaKuota = max(0, $member->maksimal_peminjaman - $sedangDipinjam);
            return back()->withInput()->with('error', "Melebihi batas maksimal peminjaman anggota ({$member->maksimal_peminjaman} buku). Saat ini anggota sedang meminjam {$sedangDipinjam} buku (sisa kuota: {$sisaKuota} buku).");
        }

        try {
            DB::transaction(function () use ($validated) {
                $exemplars = ExemplarBook::whereIn('id', $validated['exemplar_ids'])
                    ->where('status', 'available')
                    ->lockForUpdate()
                    ->get();

                if ($exemplars->count() !== count($validated['exemplar_ids'])) {
                    throw new \Exception('Salah satu eksemplar buku sudah tidak tersedia.');
                }

                $peminjaman = Peminjaman::create([
                    'kode_peminjaman' => $validated['kode_peminjaman'],
                    'member_id' => $validated['member_id'],
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                    'status' => 'aktif',
                    'petugas_id' => Auth::id(),
                ]);

                $affectedBookIds = [];

                foreach ($exemplars as $exemplar) {
                    DetailPeminjaman::create([
                        'peminjaman_id' => $peminjaman->id,
                        'exemplar_id' => $exemplar->id,
                        'status' => 'dipinjam',
                    ]);

                    $exemplar->update(['status' => 'borrowed']);

                    $affectedBookIds[] = $exemplar->book_id;
                }

                foreach (array_unique($affectedBookIds) as $bookId) {
                    $this->syncBookStock($bookId);
                }
            });

            return redirect()->route('peminjaman.index')->with('success', 'Transaksi peminjaman berhasil disimpan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memproses peminjaman: ' . $e->getMessage());
        }
    }

    // Menampilkan detail transaksi peminjaman
    public function show(Peminjaman $peminjaman)
    {
        $user = Auth::user();
        if ($user->role->name_role === 'anggota' && (!$user->member || $peminjaman->member_id !== $user->member->id)) {
            abort(403, 'Anda tidak memiliki akses ke transaksi ini.');
        }

        $peminjaman->load([
            'member.user',
            'petugas',
            'details.exemplar.book',
            'details.exemplar.rak',
            'pengembalian.petugas',
            'pengembalian.details.denda',
        ]);

        return view('peminjaman.show', compact('peminjaman'));
    }

    // Menampilkan form koreksi transaksi peminjaman (khusus status aktif)
    public function koreksi(Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'aktif') {
            return redirect()->route('peminjaman.show', $peminjaman->id)
                ->with('error', 'Transaksi yang sudah selesai tidak dapat dikoreksi di sini. Gunakan fitur Koreksi Pengembalian.');
        }

        $peminjaman->load(['member.user', 'details.exemplar.book', 'details.exemplar.rak']);

        $currentExemplarIds = $peminjaman->details
            ->where('status', 'dipinjam')
            ->pluck('exemplar_id')
            ->all();

        $members = Member::with('user')
            ->whereHas('user', function ($q) {
                $q->where('status', 'active');
            })
            ->get()
            ->map(function ($member) use ($peminjaman) {
                $member->sedang_dipinjam_count = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member, $peminjaman) {
                    $q->where('member_id', $member->id)
                      ->where('status', 'aktif')
                      ->where('id', '!=', $peminjaman->id);
                })->where('status', 'dipinjam')->count();

                return $member;
            });

        // Tampilkan eksemplar available + eksemplar yang sedang dipakai transaksi ini
        $availableExemplars = ExemplarBook::with(['book', 'rak'])
            ->where(function ($q) use ($currentExemplarIds) {
                $q->where('status', 'available')
                  ->orWhereIn('id', $currentExemplarIds);
            })
            ->get();

        return view('peminjaman.koreksi', compact('peminjaman', 'members', 'availableExemplars', 'currentExemplarIds'));
    }

    // Menyimpan hasil koreksi transaksi peminjaman
    public function updateKoreksi(Request $request, Peminjaman $peminjaman)
    {
        if ($peminjaman->status !== 'aktif') {
            return redirect()->route('peminjaman.show', $peminjaman->id)
                ->with('error', 'Transaksi yang sudah selesai tidak dapat dikoreksi.');
        }

        $validated = $request->validate([
            'member_id' => 'required|exists:members,id',
            'tanggal_pinjam' => 'required|date',
            'tanggal_jatuh_tempo' => 'required|date|after_or_equal:tanggal_pinjam',
            'exemplar_ids' => 'required|array|min:1',
            'exemplar_ids.*' => 'required|distinct|exists:exemplar_book,id',
        ], [
            'member_id.required' => 'Pilih anggota peminjam terlebih dahulu.',
            'exemplar_ids.required' => 'Pilih minimal satu buku untuk dipinjam.',
            'exemplar_ids.*.distinct' => 'Entri buku yang sama tidak boleh dipilih lebih dari satu kali.',
        ]);

        $member = Member::findOrFail($validated['member_id']);
        $sedangDipinjamLain = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member, $peminjaman) {
            $q->where('member_id', $member->id)
              ->where('status', 'aktif')
              ->where('id', '!=', $peminjaman->id);
        })->where('status', 'dipinjam')->count();

        $jumlahBaru = count($validated['exemplar_ids']);
        if (($sedangDipinjamLain + $jumlahBaru) > $member->maksimal_peminjaman) {
            $sisaKuota = max(0, $member->maksimal_peminjaman - $sedangDipinjamLain);
            return back()->withInput()->with('error', "Melebihi batas maksimal peminjaman anggota ({$member->maksimal_peminjaman} buku). Sisa kuota tersedia: {$sisaKuota} buku.");
        }

        try {
            DB::transaction(function () use ($validated, $peminjaman) {
                $peminjaman = Peminjaman::lockForUpdate()->findOrFail($peminjaman->id);
                $oldDetails = DetailPeminjaman::where('peminjaman_id', $peminjaman->id)->get();
                $oldExemplarIds = $oldDetails->pluck('exemplar_id')->map(fn ($id) => (int) $id)->all();
                $newExemplarIds = collect($validated['exemplar_ids'])->map(fn ($id) => (int) $id)->all();

                $removedIds = array_diff($oldExemplarIds, $newExemplarIds);
                $addedIds = array_diff($newExemplarIds, $oldExemplarIds);
                $affectedBookIds = [];

                // Pastikan eksemplar baru yang ditambahkan benar-benar available
                if (!empty($addedIds)) {
                    $addedExemplars = ExemplarBook::whereIn('id', $addedIds)
                        ->where('status', 'available')
                        ->lockForUpdate()
                        ->get();

                    if ($addedExemplars->count() !== count($addedIds)) {
                        throw new \Exception('Salah satu eksemplar buku pengganti sudah tidak tersedia.');
                    }

                    foreach ($addedExemplars as $ex) {
                        DetailPeminjaman::create([
                            'peminjaman_id' => $peminjaman->id,
                            'exemplar_id' => $ex->id,
                            'status' => 'dipinjam',
                        ]);
                        $ex->update(['status' => 'borrowed']);
                        $affectedBookIds[] = $ex->book_id;
                    }
                }

                // Kembalikan eksemplar yang dilepas menjadi available
                if (!empty($removedIds)) {
                    $removedExemplars = ExemplarBook::whereIn('id', $removedIds)->lockForUpdate()->get();
                    DetailPeminjaman::where('peminjaman_id', $peminjaman->id)
                        ->whereIn('exemplar_id', $removedIds)
                        ->delete();

                    foreach ($removedExemplars as $ex) {
                        $ex->update(['status' => 'available']);
                        $affectedBookIds[] = $ex->book_id;
                    }
                }

                $peminjaman->update([
                    'member_id' => $validated['member_id'],
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                ]);

                foreach (array_unique($affectedBookIds) as $bookId) {
                    $this->syncBookStock($bookId);
                }
            });

            return redirect()->route('peminjaman.index')->with('success', 'Data peminjaman berhasil dikoreksi.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal mengoreksi peminjaman: ' . $e->getMessage());
        }
    }

    private function syncBookStock(int $bookId): void
    {
        $book = Book::find($bookId);
        if ($book) {
            $tersedia = ExemplarBook::where('book_id', $bookId)
                ->where('status', 'available')
                ->count();

            $totalSemua = ExemplarBook::where('book_id', $bookId)
                ->count();

            $book->update([
                'stok_tersedia' => $tersedia,
                'total_stok' => $totalSemua,
            ]);
        }
    }
}