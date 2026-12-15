<?php

namespace App\Http\Controllers;

use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class RakBookController extends Controller
{
    /**
     * Mengambil inisial dari Nama Rak.
     * Contoh: "dapat ze" -> "DZ", "Buku Sastra" -> "BS", "Novel" -> "NO"
     */
    private function extractInitials(string $namaRak): string
    {
        $words = preg_split('/\s+/', trim($namaRak)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            $clean = preg_replace('/[^A-Za-z0-9]/', '', $word);
            if ($clean !== '') {
                $initials .= strtoupper(substr($clean, 0, 1));
            }
            if (strlen($initials) >= 4) {
                break;
            }
        }

        if (strlen($initials) === 1 && !empty($words)) {
            $firstClean = preg_replace('/[^A-Za-z0-9]/', '', $words[0]);
            if (strlen($firstClean) >= 2) {
                $initials = strtoupper(substr($firstClean, 0, 2));
            }
        }

        return $initials !== '' ? $initials : 'RK';
    }

    /**
     * Menghasilkan kode rak otomatis berurut: RAK-{INISIAL}-{01..}
     * Contoh: RAK-DZ-01, RAK-DZ-02
     */
    private function generateAutoRakCode(string $namaRak, ?int $ignoreId = null): string
    {
        $initials = $this->extractInitials($namaRak);
        $prefix = 'RAK-' . $initials . '-';
        $pattern = '/^' . preg_quote($prefix, '/') . '(\d+)$/i';

        $existingCodes = RakBook::withTrashed()
            ->when($ignoreId !== null, fn ($q) => $q->where('id', '!=', $ignoreId))
            ->where('kode_rak', 'like', $prefix . '%')
            ->pluck('kode_rak');

        $maxSequence = 0;
        foreach ($existingCodes as $code) {
            if (preg_match($pattern, (string) $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxSequence) {
                    $maxSequence = $num;
                }
            }
        }

        $nextNumber = str_pad((string) ($maxSequence + 1), 2, '0', STR_PAD_LEFT);

        return $prefix . $nextNumber;
    }

    /**
     * Mengambil instance RakBook secara aman baik dari route ber-prefix {role}
     * maupun tanpa prefix {role}.
     */
    private function resolveRakModel(RakBook|string $first, RakBook|string|null $second = null): RakBook
    {
        $target = $second ?? $first;

        if ($target instanceof RakBook) {
            return $target;
        }

        return RakBook::findOrFail($target);
    }

    // Menampilkan daftar rak buku
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $raks = RakBook::withCount('exemplars')
            ->when($search !== '', function ($query) use ($search) {
                $keyword = mb_strtolower($search);
                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(kode_rak) LIKE ?', ["%{$keyword}%"])
                      ->orWhereRaw('LOWER(nama_rak) LIKE ?', ["%{$keyword}%"])
                      ->orWhereRaw('LOWER(COALESCE(lokasi, "")) LIKE ?', ["%{$keyword}%"]);
                });
            })
            ->orderBy('kode_rak')
            ->paginate(10)
            ->withQueryString();

        // Daftar seluruh kode rak untuk kalkulasi pratinjau otomatis di modal
        $existingRakCodes = RakBook::withTrashed()
            ->pluck('kode_rak')
            ->map(fn ($code) => strtoupper((string) $code))
            ->values()
            ->all();

        return View::first([
            'rak_book.index',
            'rak-book.index',
            'rak_books.index',
            'rak-books.index',
            'rak.index',
        ], compact('raks', 'search', 'existingRakCodes'));
    }

    // Menyimpan data rak buku baru dengan Kode Rak otomatis (RAK-{INISIAL}-{01})
    public function store(Request $request)
    {
        $namaRakInput = trim((string) $request->input('nama_rak', ''));
        $autoKodeRak = $namaRakInput !== '' ? $this->generateAutoRakCode($namaRakInput) : '';

        $request->merge([
            'kode_rak' => $autoKodeRak,
            'nama_rak' => $namaRakInput,
        ]);

        $validator = Validator::make($request->all(), [
            'kode_rak' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rak_book', 'kode_rak')->whereNull('deleted_at'),
            ],
            'nama_rak'   => 'required|string|max:100',
            'lokasi'     => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rak.required' => 'Kode rak gagal dibuat otomatis.',
            'kode_rak.unique'   => 'Kode rak sudah digunakan oleh rak aktif lainnya.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'add']));
        }

        $validated = $validator->validated();

        $trashedRak = RakBook::onlyTrashed()
            ->where('kode_rak', $validated['kode_rak'])
            ->first();

        if ($trashedRak) {
            $trashedRak->restore();
            $trashedRak->update($validated);
        } else {
            RakBook::create($validated);
        }

        return redirect()
            ->route('rak.index')
            ->with('success', "Data rak buku berhasil ditambahkan dengan kode otomatis '{$validated['kode_rak']}'.");
    }

    // Memperbarui data rak buku & menyesuaikan kode_rak otomatis jika inisial nama rak berubah
    public function update(Request $request, RakBook|string $roleOrRak, RakBook|string|null $rak = null)
    {
        $rakModel = $this->resolveRakModel($roleOrRak, $rak);

        $validator = Validator::make($request->all(), [
            'nama_rak'   => 'required|string|max:100',
            'lokasi'     => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ], [
            'nama_rak.required' => 'Nama rak wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'edit_' . $rakModel->id]));
        }

        $validated = $validator->validated();
        $validated['nama_rak'] = trim($validated['nama_rak']);

        // Cek apakah inisial prefix berubah (misal RAK-DG- -> RAK-DZ-)
        $newPrefix = 'RAK-' . $this->extractInitials($validated['nama_rak']) . '-';
        $currentCode = strtoupper((string) $rakModel->kode_rak);

        if (!str_starts_with($currentCode, $newPrefix)) {
            $validated['kode_rak'] = $this->generateAutoRakCode($validated['nama_rak'], $rakModel->id);
        }

        $rakModel->update($validated);

        return redirect()
            ->route('rak.index')
            ->with('success', "Data rak buku berhasil diperbarui ({$rakModel->kode_rak}).");
    }

    // Menghapus rak buku (Soft Delete)
    public function destroy(RakBook|string $roleOrRak, RakBook|string|null $rak = null)
    {
        $rakModel = $this->resolveRakModel($roleOrRak, $rak);

        if ($rakModel->exemplars()->exists()) {
            return back()->with('error', "Rak '{$rakModel->kode_rak}' tidak dapat dihapus karena masih memiliki eksemplar buku di dalamnya.");
        }

        $rakModel->delete();

        return redirect()->route('rak.index')->with('success', 'Data rak buku berhasil dihapus.');
    }
}