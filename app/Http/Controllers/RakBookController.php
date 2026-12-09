<?php

namespace App\Http\Controllers;

use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\View;
use Illuminate\Validation\Rule;

class RakBookController extends Controller
{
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

        return View::first([
            'rak_book.index',
            'rak-book.index',
            'rak_books.index',
            'rak-books.index',
            'rak.index',
        ], compact('raks', 'search'));
    }

    // Menyimpan data rak buku baru (atau mengaktifkan ulang jika kode_rak pernah dihapus)
    public function store(Request $request)
    {
        $request->merge([
            'kode_rak' => strtoupper(trim((string) $request->input('kode_rak'))),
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
            'kode_rak.required' => 'Kode rak wajib diisi.',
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

        return redirect()->route('rak.index')->with('success', 'Data rak buku berhasil ditambahkan.');
    }

    // Memperbarui data rak buku
    public function update(Request $request, RakBook $rak)
    {
        $request->merge([
            'kode_rak' => strtoupper(trim((string) $request->input('kode_rak'))),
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