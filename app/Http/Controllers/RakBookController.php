<?php

namespace App\Http\Controllers;

use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class RakBookController extends Controller
{
    // Menampilkan daftar rak buku
    public function index(Request $request)
    {
        $search = $request->input('search');
        $raks = RakBook::withCount('exemplars')
            ->when($search, function ($query, $search) {
                $query->where('kode_rak', 'like', "%{$search}%")
                      ->orWhere('nama_rak', 'like', "%{$search}%")
                      ->orWhere('lokasi', 'like', "%{$search}%");
            })
            ->latest()
            ->paginate(10);

        return view('rak_book.index', compact('raks', 'search'));
    }

    // Menyimpan data rak buku baru (atau mengaktifkan ulang jika kode_rak pernah dihapus)
    public function store(Request $request)
    {
        $request->merge([
            'kode_rak' => strtoupper(trim((string) $request->input('kode_rak'))),
        ]);

        $validated = $request->validate([
            'kode_rak' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rak_book', 'kode_rak')->whereNull('deleted_at'),
            ],
            'nama_rak' => 'required|string|max:100',
            'lokasi' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rak.unique' => 'Kode rak sudah digunakan oleh rak aktif lainnya.',
        ]);

        // Cek apakah kode_rak sudah pernah ada dan berstatus soft-deleted
        $trashedRak = RakBook::onlyTrashed()
            ->where('kode_rak', $validated['kode_rak'])
            ->first();

        if ($trashedRak) {
            $trashedRak->restore();
            $trashedRak->update($validated);
        } else {
            RakBook::create($validated);
        }

        return redirect()->route('rak.index')->with('success', 'Data rak buku berhasil ditambahkan.');
    }

    // Memperbarui data rak buku
    public function update(Request $request, RakBook $rak)
    {
        $request->merge([
            'kode_rak' => strtoupper(trim((string) $request->input('kode_rak'))),
        ]);

        $validated = $request->validate([
            'kode_rak' => [
                'required',
                'string',
                'max:50',
                Rule::unique('rak_book', 'kode_rak')->ignore($rak->id)->whereNull('deleted_at'),
            ],
            'nama_rak' => 'required|string|max:100',
            'lokasi' => 'nullable|string|max:100',
            'keterangan' => 'nullable|string',
        ], [
            'kode_rak.unique' => 'Kode rak sudah digunakan oleh rak aktif lainnya.',
        ]);

        // Jika kode baru pernah ada di sampah (soft-deleted) milik record lain, hapus permanen record sampah agar tidak bentrok unique index DB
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