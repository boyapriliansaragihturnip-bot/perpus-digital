<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    // Menampilkan daftar penulis
    public function index(Request $request)
    {
        $search = $request->input('search');
        $authors = Author::when($search, function ($query, $search) {
            return $query->where('nama_penulis', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('authors.index', compact('authors', 'search'));
    }

    // Menyimpan data penulis baru
    public function store(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama_penulis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('authors', 'nama_penulis')->whereNull('deleted_at'),
            ],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.string'   => 'Nama penulis harus berupa teks.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'nama_penulis.unique'   => 'Nama penulis ini sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'add']));
        }

        Author::create($validator->validated());

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil ditambahkan.');
    }

    // Memperbarui data penulis
    public function update(Request $request, Author $author)
    {
        $validator = Validator::make($request->all(), [
            'nama_penulis' => [
                'required',
                'string',
                'max:100',
                Rule::unique('authors', 'nama_penulis')
                    ->ignore($author->id)
                    ->whereNull('deleted_at'),
            ],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.string'   => 'Nama penulis harus berupa teks.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'nama_penulis.unique'   => 'Nama penulis ini sudah terdaftar.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'edit_' . $author->id]));
        }

        $author->update($validator->validated());

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil diperbarui.');
    }

    // Menghapus data penulis (Soft Delete)
    public function destroy(Author $author)
    {
        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil dihapus.');
    }
}