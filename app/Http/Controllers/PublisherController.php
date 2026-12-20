<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PublisherController extends Controller
{
    // Menampilkan daftar penerbit
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $publishers = Publisher::query()
            ->when($search !== '', function ($query) use ($search) {
                $keyword = mb_strtolower($search);
                $query->whereRaw('LOWER(nama_penerbit) LIKE ?', ["%{$keyword}%"]);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('publishers.index', compact('publishers', 'search'));
    }

    // Menyimpan data penerbit baru
    public function store(Request $request)
    {
        $request->merge([
            'nama_penerbit' => trim((string) $request->input('nama_penerbit')),
        ]);

        $validator = Validator::make($request->all(), [
            'nama_penerbit' => [
                'required',
                'string',
                'max:100',
                Rule::unique('publisher', 'nama_penerbit')->whereNull('deleted_at'),
            ],
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string'   => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max'      => 'Nama penerbit maksimal 100 karakter.',
            'nama_penerbit.unique'   => 'Nama penerbit ini sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'add']));
        }

        Publisher::create($validator->validated());

        return redirect()->route('publishers.index')->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    // Memperbarui data penerbit
    public function update(Request $request, Publisher $publisher)
    {
        $request->merge([
            'nama_penerbit' => trim((string) $request->input('nama_penerbit')),
        ]);

        $validator = Validator::make($request->all(), [
            'nama_penerbit' => [
                'required',
                'string',
                'max:100',
                Rule::unique('publisher', 'nama_penerbit')
                    ->ignore($publisher->id)
                    ->whereNull('deleted_at'),
            ],
        ], [
            'nama_penerbit.required' => 'Nama penerbit wajib diisi.',
            'nama_penerbit.string'   => 'Nama penerbit harus berupa teks.',
            'nama_penerbit.max'      => 'Nama penerbit maksimal 100 karakter.',
            'nama_penerbit.unique'   => 'Nama penerbit ini sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'edit_' . $publisher->id]));
        }

        $publisher->update($validator->validated());

        return redirect()->route('publishers.index')->with('success', 'Data penerbit berhasil diperbarui.');
    }

    // Menghapus data penerbit (Soft Delete)
    public function destroy(Publisher $publisher)
    {
        $publisher->delete();

        return redirect()->route('publishers.index')->with('success', 'Data penerbit berhasil dihapus.');
    }

    // Menghapus banyak data penerbit sekaligus (Bulk Soft Delete)
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', Rule::exists('publisher', 'id')->whereNull('deleted_at')],
        ], [
            'ids.required' => 'Pilih minimal 1 penerbit untuk dihapus.',
            'ids.min'      => 'Pilih minimal 1 penerbit untuk dihapus.',
        ]);

        try {
            $deletedCount = DB::transaction(function () use ($validated) {
                return Publisher::whereIn('id', $validated['ids'])->delete();
            });

            return redirect()
                ->route('publishers.index')
                ->with('success', "{$deletedCount} data penerbit berhasil dihapus.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus penerbit terpilih: ' . $e->getMessage());
        }
    }
}