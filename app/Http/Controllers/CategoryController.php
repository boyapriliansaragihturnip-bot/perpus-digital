<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class CategoryController extends Controller
{
    // Menampilkan daftar kategori buku
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $categories = Category::query()
            ->when($search !== '', function ($query) use ($search) {
                $keyword = mb_strtolower($search);
                $query->whereRaw('LOWER(nama_kategori) LIKE ?', ["%{$keyword}%"]);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('categories.index', compact('categories', 'search'));
    }

    // Menyimpan data kategori baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'nama_kategori')->whereNull('deleted_at'),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.string'   => 'Nama kategori harus berupa teks.',
            'nama_kategori.max'      => 'Nama kategori maksimal 50 karakter.',
            'nama_kategori.unique'   => 'Nama kategori ini sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'add']));
        }

        Category::create($validator->validated());

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    // Memperbarui data kategori
    public function update(Request $request, Category $category)
    {
        $validator = Validator::make($request->all(), [
            'nama_kategori' => [
                'required',
                'string',
                'max:50',
                Rule::unique('categories', 'nama_kategori')
                    ->ignore($category->id)
                    ->whereNull('deleted_at'),
            ],
        ], [
            'nama_kategori.required' => 'Nama kategori wajib diisi.',
            'nama_kategori.string'   => 'Nama kategori harus berupa teks.',
            'nama_kategori.max'      => 'Nama kategori maksimal 50 karakter.',
            'nama_kategori.unique'   => 'Nama kategori ini sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'edit_' . $category->id]));
        }

        $category->update($validator->validated());

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    // Menghapus data kategori (Soft Delete)
    public function destroy(Category $category)
    {
        $category->delete();

        return redirect()->route('categories.index')->with('success', 'Kategori berhasil dihapus.');
    }

    // Menghapus banyak data kategori sekaligus (Bulk Soft Delete)
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ], [
            'ids.required' => 'Pilih minimal 1 kategori untuk dihapus.',
            'ids.min'      => 'Pilih minimal 1 kategori untuk dihapus.',
        ]);

        try {
            $deletedCount = DB::transaction(function () use ($validated) {
                return Category::whereIn('id', $validated['ids'])->delete();
            });

            return redirect()
                ->route('categories.index')
                ->with('success', "{$deletedCount} data kategori berhasil dihapus.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus kategori terpilih: ' . $e->getMessage());
        }
    }
}