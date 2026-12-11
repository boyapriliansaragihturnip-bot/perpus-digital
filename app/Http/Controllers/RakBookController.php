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
     * Contoh: "Buku Sastra" -> "BS", "Novel" -> "NO"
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
     * Menghasilkan kode rak otomatis berurut: RAK-{INISIAL}{01..}
     * Hanya menghitung kode rak aktif (tidak terhapus) agar jika rak dihapus bisa dipakai ulang / direstore.
     */
    private function generateAutoRakCode(string $namaRak): string
    {
        $initials = $this->extractInitials($namaRak);
        $prefix = 'RAK-' . $initials;
        $pattern = '/^' . preg_quote($prefix, '/') . '(\d+)$/i';

        $activeCodes = RakBook::where('kode_rak', 'like', $prefix . '%')
            ->pluck('kode_rak');

        $maxSequence = 0;
        foreach ($activeCodes as $code) {
            if (preg_match($pattern, $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxSequence) {
                    $maxSequence = $num;
                }
            }
        }

        $nextNumber = str_pad((string) ($maxSequence + 1), 2, '0', STR_PAD_LEFT);

        return $prefix . $nextNumber;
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

        // Daftar seluruh kode rak aktif untuk kalkulasi pratinjau otomatis di modal Tambah Rak
        $existingRakCodes = RakBook::pluck('kode_rak')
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

    // Menyimpan data rak buku baru dengan Kode Rak otomatis dari inisial Nama Rak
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

    // Memperbarui data rak buku
    public function update(Request $request, RakBook $rak)
    {
        $rawKode = strtoupper(trim((string) $request->input('kode_rak', '')));
        if ($rawKode !== '' && !str_starts_with($rawKode, 'RAK-')) {
            $rawKode = 'RAK-' . preg_replace('/^RAK-?/i', '', $rawKode);
        }

        $request->merge([
            'kode_rak' => $rawKode,
        ]);

        $validator = Validator::make($request->all(), [
            'kode_rak' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rak_book', 'kode_rak')->ignore($rak->id)->whereNull('deleted_at'),
            ],
            'nama_rak'   => 'required|string|max:100',
            'lokasi'     => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rak.required' => 'Kode rak wajib diisi.',
            'kode_rak.unique'   => 'Kode rak sudah digunakan oleh rak aktif lainnya.',
            'nama_rak.required' => 'Nama rak wajib diisi.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'edit_' . $rak->id]));
        }

        $validated = $validator->validated();

        RakBook::onlyTrashed()
            ->where('kode_rak', $validated['kode_rak'])
            ->where('id', '!=', $rak->id)
            ->forceDelete();

        $rak->update($validated);

        return redirect()->route('rak.index')->with('success', 'Data rak buku berhasil diperbarui.');
    }

    // Menghapus rak buku (Soft Delete)
    public function destroy(RakBook $rak)
    {
        if ($rak->exemplars()->exists()) {
            return back()->with('error', "Rak '{$rak->kode_rak}' tidak dapat dihapus karena masih memiliki eksemplar buku di dalamnya.");
        }

        $rak->delete();

        return redirect()->route('rak.index')->with('success', 'Data rak buku berhasil dihapus.');
    }
}