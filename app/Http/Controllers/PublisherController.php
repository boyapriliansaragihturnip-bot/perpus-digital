<?php

namespace App\Http\Controllers;

use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    // Menampilkan daftar penerbit
    public function index(Request $request)
    {
        $search = $request->input('search');
        $publishers = Publisher::when($search, function ($query, $search) {
            return $query->where('nama_penerbit', 'like', "%{$search}%");
        })->latest()->paginate(10);

        return view('publishers.index', compact('publishers', 'search'));
    }

    // Menyimpan data penerbit baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:100',
        ]);

        Publisher::create($validated);

        return redirect()->route('publishers.index')->with('success', 'Data penerbit berhasil ditambahkan.');
    }

    // Memperbarui data penerbit
    public function update(Request $request, Publisher $publisher)
    {
        $validated = $request->validate([
            'nama_penerbit' => 'required|string|max:100',
        ]);

        $publisher->update($validated);

        return redirect()->route('publishers.index')->with('success', 'Data penerbit berhasil diperbarui.');
    }

    // Menghapus data penerbit (Soft Delete)
    public function destroy(Publisher $publisher)
    {
        $publisher->delete();

        return redirect()->route('publishers.index')->with('success', 'Data penerbit berhasil dihapus.');
    }
}