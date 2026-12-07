<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;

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
        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:100',
        ]);

        Author::create($validated);

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil ditambahkan.');
    }

    // Memperbarui data penulis
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'nama_penulis' => 'required|string|max:100',
        ]);

        $author->update($validated);

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil diperbarui.');
    }

    // Menghapus data penulis (Soft Delete)
    public function destroy(Author $author)
    {
        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil dihapus.');
    }
}   