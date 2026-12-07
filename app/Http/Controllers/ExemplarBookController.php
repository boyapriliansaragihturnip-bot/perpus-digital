<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ExemplarBookController extends Controller
{
    /**
     * Helper: Membuat awalan kode otomatis dari inisial kapital judul buku + 3 angka akhir ISBN
     * Contoh: "Laskar Pelangi" (ISBN 978-602-291-662-8) -> "LP-662"
     */
    private function buildBookCodePrefix(Book $book): string
    {
        // 1. Ambil inisial huruf kapital dari setiap kata pada judul buku
        $cleanTitle = preg_replace('/[^a-zA-Z0-9\s]/', ' ', (string) $book->title);
        $words = preg_split('/\s+/', trim($cleanTitle), -1, PREG_SPLIT_NO_EMPTY);

        $initials = '';
        if (count($words) > 1) {
            foreach ($words as $word) {
                $initials .= strtoupper(mb_substr($word, 0, 1));
            }
        } elseif (count($words) === 1) {
            // Jika judul hanya 1 kata (misal "Sapiens"), ambil 2 huruf pertama
            $initials = strtoupper(mb_substr($words[0], 0, 2));
        } else {
            $initials = 'BK';
        }

        // 2. Ambil 3 angka terakhir dari nomor ISBN buku
        $isbnDigits = preg_replace('/\D/', '', (string) $book->isbn);
        if (strlen($isbnDigits) >= 3) {
            $suffix = substr($isbnDigits, -3);
        } elseif (strlen($isbnDigits) > 0) {
            $suffix = str_pad($isbnDigits, 3, '0', STR_PAD_LEFT);
        } else {
            // Fallback jika buku belum memiliki ISBN
            $suffix = str_pad((string) $book->id, 3, '0', STR_PAD_LEFT);
        }

        return $initials . '-' . $suffix;
    }

    /**
     * Helper: Mengambil nomor urut tertinggi yang sudah ada untuk prefix tertentu (termasuk soft-deleted)
     */
    private function getMaxSequenceForPrefix(string $prefix, ?int $ignoreExemplarId = null): int
    {
        $query = ExemplarBook::withTrashed()
            ->where('copy_code', 'like', $prefix . '-%');

        if ($ignoreExemplarId !== null) {
            $query->where('id', '!=', $ignoreExemplarId);
        }

        $existingPrefixCodes = $query->pluck('copy_code');

        $maxNumber = 0;
        foreach ($existingPrefixCodes as $code) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/i', trim($code), $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNumber) {
                    $maxNumber = $num;
                }
            }
        }

        return $maxNumber;
    }

    public function index(Request $request)
    {
        $search = $request->input('search');
        $status = $request->input('status');

        $exemplars = ExemplarBook::with(['book', 'rak'])
            ->when($search, function ($query, $search) {
                $query->where('copy_code', 'like', "%{$search}%")
                    ->orWhereHas('book', fn($q) => $q->where('title', 'like', "%{$search}%"));
            })
            ->when($status, fn($query, $status) => $query->where('status', $status))
            ->latest()
            ->paginate(10);

        $books = Book::orderBy('title')->get();
        $raks = RakBook::orderBy('kode_rak')->get();

        // Ambil seluruh kode (termasuk soft-deleted) untuk mendeteksi nomor urut terakhir tiap prefix
        $allCopies = ExemplarBook::withTrashed()->select('book_id', 'copy_code')->get();

        // Petakan prefix baru (Inisial Judul + 3 Digit Akhir ISBN) & nomor urut terakhir per buku
        $bookCodeMeta = [];
        foreach ($books as $b) {
            $prefix = $this->buildBookCodePrefix($b);
            $maxNumber = 0;

            foreach ($allCopies as $c) {
                $code = strtoupper(trim($c->copy_code));
                if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/', $code, $matches)) {
                    $num = (int) $matches[1];
                    if ($num > $maxNumber) {
                        $maxNumber = $num;
                    }
                }
            }

            $bookCodeMeta[$b->id] = [
                'prefix' => $prefix,
                'last_number' => $maxNumber,
            ];
        }

        return view('exemplars.index', compact(
            'exemplars',
            'books',
            'raks',
            'search',
            'status',
            'bookCodeMeta'
        ));
    }

    // Bulk Insert Unit Eksemplar Fisik (Kunci Prefix Otomatis & Lanjut dari Nomor Terakhir)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'rak_id' => ['nullable', 'exists:rak_book,id'],
            'jumlah_unit' => ['required', 'integer', 'min:1', 'max:200'],
            'book_condition' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:available,borrowed,maintenance,lost'],
        ]);

        $book = Book::findOrFail($validated['book_id']);

        // Kunci awalan kode agar selalu otomatis dari Inisial Judul + 3 Digit Akhir ISBN
        $prefix = $this->buildBookCodePrefix($book);
        $jumlah = (int) $validated['jumlah_unit'];

        $start = $this->getMaxSequenceForPrefix($prefix) + 1;

        // Generate semua kode lanjutan secara berurutan
        $codesToInsert = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $num = $start + $i;
            $codesToInsert[] = $prefix . '-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
        }

        try {
            DB::transaction(function () use ($validated, $codesToInsert) {
                $now = now();
                $rows = [];

                foreach ($codesToInsert as $code) {
                    $rows[] = [
                        'book_id' => $validated['book_id'],
                        'rak_id' => $validated['rak_id'] ?: null,
                        'copy_code' => $code,
                        'book_condition' => $validated['book_condition'] ?: 'Baik',
                        'status' => $validated['status'],
                        'created_at' => $now,
                        'updated_at' => $now,
                    ];
                }

                ExemplarBook::insert($rows);
                $this->syncBookStock($validated['book_id']);
            });

            $kodeAwal = reset($codesToInsert);
            $kodeAkhir = end($codesToInsert);
            $pesan = $jumlah === 1
                ? "1 unit eksemplar ({$kodeAwal}) berhasil ditambahkan."
                : "{$jumlah} unit eksemplar ({$kodeAwal} s/d {$kodeAkhir}) berhasil ditambahkan sekaligus.";

            return redirect()->route('exemplars.index')->with('success', $pesan);
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memproses bulk insert eksemplar: ' . $e->getMessage());
        }
    }

    public function update(Request $request, ExemplarBook $exemplar)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'rak_id' => ['nullable', 'exists:rak_book,id'],
            'book_condition' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:available,borrowed,maintenance,lost'],
        ]);

        $oldBookId = $exemplar->book_id;

        // Jika judul buku diubah pada saat edit, generate ulang copy_code otomatis sesuai buku baru
        if ((int) $oldBookId !== (int) $validated['book_id']) {
            $newBook = Book::findOrFail($validated['book_id']);
            $newPrefix = $this->buildBookCodePrefix($newBook);
            $nextNum = $this->getMaxSequenceForPrefix($newPrefix, $exemplar->id) + 1;
            $validated['copy_code'] = $newPrefix . '-' . str_pad((string) $nextNum, 3, '0', STR_PAD_LEFT);
        }

        $exemplar->update($validated);

        $this->syncBookStock($oldBookId);
        if ((int) $oldBookId !== (int) $exemplar->book_id) {
            $this->syncBookStock($exemplar->book_id);
        }

        return redirect()->route('exemplars.index')->with('success', 'Data unit eksemplar berhasil diperbarui.');
    }

    public function destroy(ExemplarBook $exemplar)
    {
        $bookId = $exemplar->book_id;
        $exemplar->delete();
        $this->syncBookStock($bookId);

        return redirect()->route('exemplars.index')->with('success', 'Unit eksemplar buku berhasil dihapus.');
    }

    private function syncBookStock($bookId)
    {
        $book = Book::find($bookId);
        if ($book) {
            $total = ExemplarBook::where('book_id', $bookId)
                ->where('status', '!=', 'lost')
                ->count();

            $tersedia = ExemplarBook::where('book_id', $bookId)
                ->where('status', 'available')
                ->count();

            $book->update([
                'total_stok' => $total,
                'stok_tersedia' => $tersedia,
            ]);
        }
    }
}