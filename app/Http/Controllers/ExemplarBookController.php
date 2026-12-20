<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\ExemplarBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ExemplarBookController extends Controller
{
    /**
     * Ekstrak inisial judul buku (memisahkan spasi, titik, strip agar "Komik Conan Vol.1" -> "KCV1")
     */
    public static function extractTitleInitials(string $title): string
    {
        $cleanTitle = preg_replace('/[^a-zA-Z0-9\s\.\-\_\/]/', ' ', $title);
        $parts = preg_split('/[\s\.\-\_\/]+/', trim((string) $cleanTitle), -1, PREG_SPLIT_NO_EMPTY) ?: [];

        $initials = '';
        if (count($parts) > 1) {
            foreach ($parts as $part) {
                $initials .= strtoupper(mb_substr($part, 0, 1));
                if (strlen($initials) >= 6) {
                    break;
                }
            }
        } elseif (count($parts) === 1) {
            $initials = strtoupper(mb_substr($parts[0], 0, 2));
        } else {
            $initials = 'BK';
        }

        return $initials !== '' ? $initials : 'BK';
    }

    /**
     * Mengambil 3 angka terakhir ISBN jika ada; jika kosong, menghasilkan 3 digit acak unik
     * yang belum dipakai buku lain (atau memakai kembali 3 digit dari eksemplar buku ini jika sudah ada).
     */
    public static function resolveBookSuffix3(Book $book): string
    {
        $isbnDigits = preg_replace('/\D/', '', (string) ($book->isbn ?? ''));
        if ($isbnDigits !== '') {
            return strlen($isbnDigits) >= 3
                ? substr($isbnDigits, -3)
                : str_pad($isbnDigits, 3, '0', STR_PAD_LEFT);
        }

        // Cek apakah buku ini sudah pernah memiliki eksemplar sebelumnya
        $existingCopyCode = ExemplarBook::withTrashed()
            ->where('book_id', $book->id)
            ->orderBy('id')
            ->value('copy_code');

        if ($existingCopyCode && preg_match('/^[A-Z0-9]+-(\d{3})-\d+$/i', trim((string) $existingCopyCode), $m)) {
            return $m[1];
        }

        // Cek apakah sudah disimpan di session untuk buku ini agar pratinjau & submit selalu sama
        $sessionKey = 'book_random_suffix_' . $book->id;
        if (session()->has($sessionKey)) {
            return (string) session()->get($sessionKey);
        }

        // Kumpulkan semua 3 digit yang sudah terpakai (ISBN buku lain & copy_code yang ada)
        $usedFromIsbn = Book::withTrashed()
            ->whereNotNull('isbn')
            ->pluck('isbn')
            ->map(function ($isbn) {
                $d = preg_replace('/\D/', '', (string) $isbn);
                return $d !== '' ? substr(str_pad($d, 3, '0', STR_PAD_LEFT), -3) : null;
            })
            ->filter()
            ->all();

        $usedFromCopies = ExemplarBook::withTrashed()
            ->pluck('copy_code')
            ->map(function ($code) {
                return preg_match('/^[A-Z0-9]+-(\d{3})-\d+$/i', trim((string) $code), $m) ? $m[1] : null;
            })
            ->filter()
            ->all();

        $forbidden = array_unique(array_merge($usedFromIsbn, $usedFromCopies));

        for ($i = 0; $i < 300; $i++) {
            $candidate = str_pad((string) random_int(100, 999), 3, '0', STR_PAD_LEFT);
            if (!in_array($candidate, $forbidden, true)) {
                session()->put($sessionKey, $candidate);
                return $candidate;
            }
        }

        $fallback = str_pad((string) (($book->id * 73) % 900 + 100), 3, '0', STR_PAD_LEFT);
        session()->put($sessionKey, $fallback);

        return $fallback;
    }

    /**
     * Helper: Membuat awalan kode otomatis: {INISIAL_JUDUL}-{3_DIGIT_ISBN_ATAU_ACAK}
     */
    public static function buildBookCodePrefix(Book $book, ?string $customSuffix3 = null): string
    {
        $initials = self::extractTitleInitials((string) $book->title);
        $suffix = ($customSuffix3 !== null && preg_match('/^\d{3}$/', $customSuffix3))
            ? $customSuffix3
            : self::resolveBookSuffix3($book);

        return $initials . '-' . $suffix;
    }

    /**
     * Helper: Mengambil nomor urut tertinggi yang sudah ada untuk prefix tertentu (termasuk soft-deleted)
     */
    public static function getMaxSequenceForPrefix(string $prefix, ?int $ignoreExemplarId = null): int
    {
        $query = ExemplarBook::withTrashed()
            ->where('copy_code', 'like', $prefix . '-%');

        if ($ignoreExemplarId !== null) {
            $query->where('id', '!=', $ignoreExemplarId);
        }

        $existingPrefixCodes = $query->pluck('copy_code');

        $maxNumber = 0;
        foreach ($existingPrefixCodes as $code) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/i', trim((string) $code), $matches)) {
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
            'preview_suffix'   => ['nullable', 'digits:3'],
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

        $prefix = self::buildBookCodePrefix($book, $validated['preview_suffix'] ?? null);
        $jumlah = (int) $validated['jumlah_eksemplar'];
        $start = self::getMaxSequenceForPrefix($prefix) + 1;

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
            $newPrefix = self::buildBookCodePrefix($newBook);
            $nextNum = self::getMaxSequenceForPrefix($newPrefix, $exemplar->id) + 1;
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

    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'     => ['required', 'array', 'min:1'],
            'ids.*'   => ['integer', Rule::exists('exemplar_book', 'id')->whereNull('deleted_at')],
            'book_id' => ['nullable', 'integer'],
        ], [
            'ids.required' => 'Pilih minimal 1 unit eksemplar untuk dihapus.',
            'ids.min'      => 'Pilih minimal 1 unit eksemplar untuk dihapus.',
        ]);

        try {
            $result = DB::transaction(function () use ($validated) {
                $exemplars = ExemplarBook::whereIn('id', $validated['ids'])->get();

                $deletedCount = 0;
                $skippedCount = 0;
                $affectedBookIds = [];

                foreach ($exemplars as $exemplar) {
                    if ($exemplar->status === 'borrowed') {
                        $skippedCount++;
                        continue;
                    }

                    $affectedBookIds[] = $exemplar->book_id;
                    $exemplar->delete();
                    $deletedCount++;
                }

                foreach (array_unique($affectedBookIds) as $bookId) {
                    $this->syncBookStock($bookId);
                }

                $redirectBookId = $validated['book_id'] ?? ($affectedBookIds[0] ?? null);

                return compact('deletedCount', 'skippedCount', 'redirectBookId');
            });

            $redirectUrl = $result['redirectBookId']
                ? route('books.exemplars', $result['redirectBookId']) . '#section-eksemplar'
                : url()->previous();

            if ($result['deletedCount'] === 0 && $result['skippedCount'] > 0) {
                return redirect($redirectUrl)
                    ->with('error', 'Unit yang dipilih sedang dipinjam dan tidak dapat dihapus.');
            }

            $message = "{$result['deletedCount']} unit eksemplar berhasil dihapus.";
            if ($result['skippedCount'] > 0) {
                $message .= " ({$result['skippedCount']} unit dilewati karena sedang dipinjam.)";
            }

            return redirect($redirectUrl)->with('success', $message);
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus eksemplar terpilih: ' . $e->getMessage());
        }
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