<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ExemplarBook;
use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ExemplarBookController extends Controller
{
    /**
     * Helper: Membuat awalan kode otomatis dari inisial kapital judul buku + 3 angka akhir ISBN
     * Contoh: "Laskar Pelangi" (ISBN 978-602-291-662-8) -> "LP-662"
     */
    private function buildBookCodePrefix(Book $book): string
    {
        $cleanTitle = preg_replace('/[^a-zA-Z0-9\s]/', ' ', (string) $book->title);
        $words = preg_split('/\s+/', trim($cleanTitle), -1, PREG_SPLIT_NO_EMPTY);

        $initials = '';
        if (count($words) > 1) {
            foreach ($words as $word) {
                $initials .= strtoupper(mb_substr($word, 0, 1));
            }
        } elseif (count($words) === 1) {
            $initials = strtoupper(mb_substr($words[0], 0, 2));
        } else {
            $initials = 'BK';
        }

        $isbnDigits = preg_replace('/\D/', '', (string) $book->isbn);
        if (strlen($isbnDigits) >= 3) {
            $suffix = substr($isbnDigits, -3);
        } elseif (strlen($isbnDigits) > 0) {
            $suffix = str_pad($isbnDigits, 3, '0', STR_PAD_LEFT);
        } else {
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
        return redirect()->route('books.index');
    }

    // Bulk Insert Unit Eksemplar Fisik (Kunci Prefix Otomatis & Lanjut dari Nomor Terakhir)
    public function store(Request $request)
    {
        if (!$request->has('jumlah_eksemplar') && $request->has('jumlah_unit')) {
            $request->merge(['jumlah_eksemplar' => $request->input('jumlah_unit')]);
        }

        $validator = Validator::make($request->all(), [
            'book_id'          => ['required', Rule::exists('books', 'id')->whereNull('deleted_at')],
            'rak_id'           => ['nullable', Rule::exists('rak_book', 'id')->whereNull('deleted_at')],
            'jumlah_eksemplar' => ['required', 'integer', 'min:1', 'max:100'],
            'book_condition'   => ['required', Rule::in(ExemplarBook::CONDITIONS)],
            'status'           => ['nullable', Rule::in(ExemplarBook::STATUSES)],
        ], [
            'book_id.required'          => 'Judul buku wajib dipilih.',
            'book_id.exists'            => 'Judul buku yang dipilih tidak valid atau sudah dihapus.',
            'rak_id.exists'             => 'Lokasi rak buku tidak valid atau sudah dihapus.',
            'jumlah_eksemplar.required' => 'Jumlah eksemplar wajib diisi.',
            'jumlah_eksemplar.integer'  => 'Jumlah eksemplar harus berupa angka bulat.',
            'jumlah_eksemplar.min'      => 'Jumlah eksemplar minimal 1 unit.',
            'jumlah_eksemplar.max'      => 'Jumlah eksemplar maksimal 100 unit dalam sekali input.',
            'book_condition.required'   => 'Kondisi fisik buku wajib dipilih.',
            'book_condition.in'         => 'Kondisi fisik buku harus berupa Baik, Rusak, atau Hilang.',
            'status.in'                 => 'Status ketersediaan eksemplar tidak valid.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'add']));
        }

        $validated = $validator->validated();
        $book = Book::findOrFail($validated['book_id']);

        $defaultStatus = $validated['status'] ?? 'available';
        $statusFinal = ($validated['book_condition'] === 'Hilang') ? 'lost' : $defaultStatus;

        $prefix = $this->buildBookCodePrefix($book);
        $jumlah = (int) $validated['jumlah_eksemplar'];
        $start = $this->getMaxSequenceForPrefix($prefix) + 1;

        $codesToInsert = [];
        for ($i = 0; $i < $jumlah; $i++) {
            $num = $start + $i;
            $codesToInsert[] = $prefix . '-' . str_pad((string) $num, 3, '0', STR_PAD_LEFT);
        }

        try {
            DB::transaction(function () use ($validated, $codesToInsert, $statusFinal) {
                $now = now();
                $rows = [];

                foreach ($codesToInsert as $code) {
                    $rows[] = [
                        'book_id'        => $validated['book_id'],
                        'rak_id'         => $validated['rak_id'] ?: null,
                        'copy_code'      => $code,
                        'book_condition' => $validated['book_condition'],
                        'status'         => $statusFinal,
                        'created_at'     => $now,
                        'updated_at'     => $now,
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

            return redirect(route('books.exemplars', $book->id) . '#section-eksemplar')
                ->with('success', $pesan);
        } catch (\Exception $e) {
            return back()
                ->withInput(array_merge($request->all(), ['_modal' => 'add']))
                ->with('error', 'Gagal menambahkan unit eksemplar: ' . $e->getMessage());
        }
    }

    public function update(Request $request, ExemplarBook $exemplar)
    {
        $validator = Validator::make($request->all(), [
            'book_id'        => ['required', Rule::exists('books', 'id')->whereNull('deleted_at')],
            'copy_code'      => [
                'required',
                'string',
                'max:50',
                Rule::unique('exemplar_book', 'copy_code')->ignore($exemplar->id),
            ],
            'rak_id'         => ['nullable', Rule::exists('rak_book', 'id')->whereNull('deleted_at')],
            'book_condition' => ['required', Rule::in(ExemplarBook::CONDITIONS)],
            'status'         => ['required', Rule::in(ExemplarBook::STATUSES)],
        ], [
            'book_id.required'        => 'Judul buku wajib dipilih.',
            'book_id.exists'          => 'Judul buku yang dipilih tidak valid atau sudah dihapus.',
            'copy_code.required'      => 'Kode eksemplar wajib diisi.',
            'copy_code.max'           => 'Kode eksemplar maksimal 50 karakter.',
            'copy_code.unique'        => 'Kode eksemplar sudah digunakan oleh unit lain.',
            'rak_id.exists'           => 'Lokasi rak buku tidak valid atau sudah dihapus.',
            'book_condition.required' => 'Kondisi fisik buku wajib dipilih.',
            'book_condition.in'       => 'Kondisi fisik buku harus berupa Baik, Rusak, atau Hilang.',
            'status.required'         => 'Status ketersediaan eksemplar wajib dipilih.',
            'status.in'               => 'Status ketersediaan eksemplar tidak valid.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'edit_' . $exemplar->id]));
        }

        $validated = $validator->validated();
        $oldBookId = $exemplar->book_id;

        $validated['copy_code'] = strtoupper(trim($validated['copy_code']));

        if ($validated['book_condition'] === 'Hilang') {
            $validated['status'] = 'lost';
        }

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

        return redirect(route('books.exemplars', $exemplar->book_id) . '#section-eksemplar')
            ->with('success', 'Data unit eksemplar berhasil diperbarui.');
    }

    public function destroy(ExemplarBook $exemplar)
    {
        $bookId = $exemplar->book_id;
        $exemplar->delete();
        $this->syncBookStock($bookId);

        return redirect(route('books.exemplars', $bookId) . '#section-eksemplar')
            ->with('success', 'Unit eksemplar buku berhasil dihapus.');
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
                'total_stok'    => $total,
                'stok_tersedia' => $tersedia,
            ]);
        }
    }
}