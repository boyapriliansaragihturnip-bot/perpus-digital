<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\DetailPeminjaman;
use App\Models\ExemplarBook;
use App\Models\Member;
use App\Models\Peminjaman;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class AnggotaPortalController extends Controller
{
    // Halaman Utama Setelah Login Anggota: Etalase Katalog Peminjaman Buku
    public function katalog(Request $request)
    {
        $search = trim((string)$request->input('search'));
        $categoryId =$request->input('category_id');

        $books = Book::with(['publisher', 'authors', 'categories', 'berkasDigital', 'exemplars' => function ($q) {$q->where('status', 'available')->with('rak');
            }])
            ->when($search !== '', function ($query) use ($search) {$query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "\%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%")
                      ->orWhereHas('authors', fn($aq) => $aq->where('nama_penulis', 'like', "\%{$search}%"));
                });
            })
            ->when(!empty($categoryId), function ($query) use ($categoryId) {$query->whereHas('categories', function ($q) use ($categoryId) {
                    $q->where('categories.id',$categoryId);
                });
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $categories = Category::orderBy('nama_kategori')->get();$member = Member::where('user_id', Auth::id())->first();

        $sedangDipinjam = 0;
        if ($member) {$sedangDipinjam = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member) {
                $q->where('member_id',$member->id)->where('status', 'aktif');
            })->where('status', 'dipinjam')->count();
        }

        return view('anggota.katalog', compact('books', 'categories', 'search', 'categoryId', 'member', 'sedangDipinjam'));
    }

    // Halaman Pinjaman Saya (Khusus Daftar & Riwayat Peminjaman Anggota)
    public function dashboard(Request $request)
    {
        $user = Auth::user();
        $member = Member::where('user_id',$user->id)->first();
        $search = trim((string)$request->input('search', ''));
        $statusFilter = trim((string)$request->input('status', ''));

        $riwayatPeminjaman =$member
            ? Peminjaman::with(['details.exemplar.book', 'pengembalian.details.denda'])
                ->where('member_id', $member->id)
                ->when($search !== '', function ($q) use ($search) {$q->where(function ($sub) use ($search) {
                        $sub->where('kode_peminjaman', 'like', "\%{$search}%")
                            ->orWhereHas('details.exemplar.book', function ($bq) use ($search) {
                                $bq->where('title', 'like', "\%{$search}%");
                            })
                            ->orWhereHas('details.exemplar', function ($eq) use ($search) {
                                $eq->where('copy_code', 'like', "\%{$search}%");
                            });
                    });
                })
                ->when($statusFilter !== '', function ($q) use ($statusFilter) {
                    $q->where('status',$statusFilter);
                })
                ->latest()
                ->paginate(10)
                ->withQueryString()
            : collect();

        $sedangDipinjam =$member
            ? DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member) {
                $q->where('member_id',$member->id)->where('status', 'aktif');
            })->where('status', 'dipinjam')->count()
            : 0;

        $totalTransaksi =$member
            ? Peminjaman::where('member_id', $member->id)->count()
            : 0;

        return view('anggota.dashboard', compact(
            'user',
            'member',
            'riwayatPeminjaman',
            'sedangDipinjam',
            'totalTransaksi',
            'search',
            'statusFilter'
        ));
    }

    // Proses Anggota Ganti Password (kompatibilitas jika dipanggil dari route lama)
    public function updatePassword(Request $request)
    {
        $request->validate([
            'current_password' => ['required'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'current_password.required' => 'Password saat ini wajib diisi.',
            'password.required' => 'Password baru wajib diisi.',
            'password.min' => 'Password baru minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password baru tidak cocok.',
        ]);

        /** @var \App\Models\User $user */$user = User::findOrFail(Auth::id());

        if (!Hash::check($request->current_password,$user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini yang Anda masukkan salah.']);
        }

        $user->password = Hash::make($request->password);$user->save();

        return back()->with('success', 'Password akun Anda berhasil diperbarui!');
    }

    // Proses Anggota Meminjam Buku dari Kartu Katalog
    public function pinjam(Request $request, Book$book)
    {
        $validated =$request->validate([
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_jatuh_tempo' => ['required', 'date', 'after:tanggal_pinjam'],
            'exemplar_id' => ['nullable', 'exists:exemplar_book,id'],
        ], [
            'tanggal_pinjam.required' => 'Tanggal mulai pinjam wajib dipilih.',
            'tanggal_pinjam.after_or_equal' => 'Tanggal pinjam tidak boleh sebelum hari ini.',
            'tanggal_jatuh_tempo.required' => 'Tanggal pengembalian wajib dipilih.',
            'tanggal_jatuh_tempo.after' => 'Tanggal kembali harus setelah tanggal pinjam.',
        ]);

        $tglPinjam = Carbon::parse($validated['tanggal_pinjam']);
        $tglKembali = Carbon::parse($validated['tanggal_jatuh_tempo']);
        if ($tglPinjam->diffInDays($tglKembali) > 14) {
            return back()->with('error', 'Durasi peminjaman maksimal adalah 14 hari.');
        }

        $member = Member::where('user_id', Auth::id())->first();
        if (!$member) {
            return back()->with('error', 'Profil kartu anggota Anda tidak ditemukan.');
        }

        $sedangDipinjam = DetailPeminjaman::whereHas('peminjaman', function ($q) use ($member) {
            $q->where('member_id',$member->id)->where('status', 'aktif');
        })->where('status', 'dipinjam')->count();

        if ($sedangDipinjam >=$member->maksimal_peminjaman) {
            return back()->with('error', "Kuota pinjam Anda penuh ({$sedangDipinjam}/{$member->maksimal_peminjaman} buku). Kembalikan buku sebelumnya terlebih dahulu.");
        }

        $exemplarQuery = ExemplarBook::where('book_id',$book->id)
            ->where('status', 'available');

        if (!empty($validated['exemplar_id'])) {
            $exemplarQuery->where('id',$validated['exemplar_id']);
        }
        $exemplar =$exemplarQuery->first();

        if (!$exemplar) {
            return back()->with('error', 'Maaf, unit eksemplar buku ini sudah tidak tersedia (sedang dipinjam).');
        }

        try {
            DB::transaction(function () use ($member, $book,$exemplar, $validated) {$prefix = 'TRX-' . date('Ym') . '-';
                $lastTrx = Peminjaman::withTrashed()
                    ->where('kode_peminjaman', 'like', $prefix . '%')
                    ->orderByDesc('id')
                    ->first();
                $nextNum = $lastTrx ? ((int) substr($lastTrx->kode_peminjaman, -3)) + 1 : 1;
                $kodePeminjaman = $prefix . str_pad($nextNum, 3, '0', STR_PAD_LEFT);

                $petugasSistemId = User::whereHas('role', function ($q) {$q->whereIn('name_role', ['admin', 'petugas']);
                })->value('id') ?? Auth::id();

                $peminjaman = Peminjaman::create([
                    'kode_peminjaman' => $kodePeminjaman,
                    'member_id' => $member->id,
                    'tanggal_pinjam' => $validated['tanggal_pinjam'],
                    'tanggal_jatuh_tempo' => $validated['tanggal_jatuh_tempo'],
                    'status' => 'aktif',
                    'petugas_id' => $petugasSistemId,
                ]);

                DetailPeminjaman::create([
                    'peminjaman_id' => $peminjaman->id,
                    'exemplar_id' => $exemplar->id,
                    'status' => 'dipinjam',
                ]);

                $exemplar->update(['status' => 'borrowed']);

                $this->syncBookStock($book->id);
            });

            return redirect()->route('anggota.dashboard')
                ->with('success', "Berhasil meminjam buku \"{$book->title}\" (Kode: {$exemplar->copy_code})! Harap kembalikan sebelum " . $tglKembali->format('d/m/Y') . " agar tidak terkena denda.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal memproses peminjaman: ' . $e->getMessage());
        }
    }

    private function syncBookStock(int $bookId): void
    {
        $book = Book::find($bookId);
        if ($book) {
            $total = ExemplarBook::where('book_id',$bookId)
                ->where('status', '!=', 'lost')
                ->count();

            $tersedia = ExemplarBook::where('book_id',$bookId)
                ->where('status', 'available')
                ->count();

            $book->update([
                'total_stok' => $total,
                'stok_tersedia' => $tersedia,
            ]);
        }
    }
}