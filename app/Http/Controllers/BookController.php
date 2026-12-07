<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\Publisher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;

class BookController extends Controller
{
    // Helper: Menyimpan file sampul langsung ke folder publik web root (/htdocs/uploads/covers)
    private function uploadCoverFile($file): string
    {
        $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?? public_path(), '/\\');
        $targetDir = $docRoot . '/uploads/covers';

        if (!File::isDirectory($targetDir)) {
            File::makeDirectory($targetDir, 0755, true, true);
        }

        $extension = strtolower($file->getClientOriginalExtension() ?: 'jpg');
        $filename = 'cover_' . time() . '_' . Str::random(8) . '.' . $extension;
        $file->move($targetDir, $filename);

        return 'uploads/covers/' . $filename;
    }

    // Helper: Menghapus file sampul lama jika ada
    private function deleteCoverFile(?string $coverPath): void
    {
        if (!$coverPath || preg_match('#^https?://#i', $coverPath)) {
            return;
        }

        $docRoot = rtrim($_SERVER['DOCUMENT_ROOT'] ?? public_path(), '/\\');
        $cleanPath = ltrim($coverPath, '/\\');

        $candidates = [
            $docRoot . '/' . $cleanPath,
            $docRoot . '/storage/' . preg_replace('#^storage/#', '', $cleanPath),
            storage_path('app/public/' . preg_replace('#^storage/#', '', $cleanPath)),
        ];

        foreach ($candidates as $path) {
            if (File::exists($path) && File::isFile($path)) {
                File::delete($path);
            }
        }
    }

    // Menampilkan daftar buku beserta relasi penerbit, penulis, kategori
    public function index(Request $request)
    {
        $search = $request->input('search');
        $categoryId = $request->input('category_id');

        $books = Book::with(['publisher', 'authors', 'categories', 'berkasDigital'])
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('title', 'like', "%{$search}%")
                      ->orWhere('isbn', 'like', "%{$search}%");
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->whereHas('categories', function ($q) use ($categoryId) {
                    $q->where('categories.id', $categoryId);
                });
            })
            ->latest()
            ->paginate(10);

        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.index', compact('books', 'categories', 'search', 'categoryId'));
    }

    // Menampilkan form tambah buku
    public function create()
    {
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.create', compact('publishers', 'authors', 'categories'));
    }

    // Menyimpan data buku baru ke database (tanpa membuat stok eksemplar otomatis)
    public function store(Request $request)
    {
        $validated = $request->validate([
            'publisher_id' => 'required|exists:publisher,id',
            'title' => 'required|string|max:200',
            'isbn' => 'nullable|string|max:20',
            'publication_year' => 'nullable|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'description' => 'nullable|string',
            'jumlah_halaman' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'bahasa' => 'required|in:Indonesia,Inggris,Lainnya',
            'edisi' => 'nullable|string|max:50',
            'author_ids' => 'required|array|min:1',
            'author_ids.*' => 'exists:authors,id',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',
        ]);

        try {
            DB::transaction(function () use ($request, $validated) {
                $coverPath = null;
                if ($request->hasFile('cover_image') && $request->file('cover_image')->isValid()) {
                    $coverPath = $this->uploadCoverFile($request->file('cover_image'));
                }

                $book = Book::create([
                    'publisher_id' => $validated['publisher_id'],
                    'title' => $validated['title'],
                    'isbn' => $validated['isbn'] ?? null,
                    'publication_year' => $validated['publication_year'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'jumlah_halaman' => $validated['jumlah_halaman'],
                    'cover_image' => $coverPath,
                    'bahasa' => $validated['bahasa'],
                    'edisi' => $validated['edisi'] ?? null,
                    'total_stok' => 0,
                    'stok_tersedia' => 0,
                ]);

                $book->authors()->sync($validated['author_ids']);
                $book->categories()->sync($validated['category_ids']);
            });

            return redirect()->route('books.index')->with('success', 'Data buku berhasil ditambahkan. Silakan tambahkan unit fisik pada menu Eksemplar Buku.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan data buku: ' . $e->getMessage());
        }
    }

    // Menampilkan detail buku lengkap dengan eksemplar & berkas digital
    public function show(Book $book)
    {
        $book->load(['publisher', 'authors', 'categories', 'exemplars.rak', 'berkasDigital']);
        return view('books.show', compact('book'));
    }

    // Menampilkan form edit buku
    public function edit(Book $book)
    {
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();
        $book->load(['authors', 'categories']);

        return view('books.edit', compact('book', 'publishers', 'authors', 'categories'));
    }

    // Memperbarui data buku
    public function update(Request $request, Book $book)
    {
        $validated = $request->validate([
            'publisher_id' => 'required|exists:publisher,id',
            'title' => 'required|string|max:200',
            'isbn' => 'nullable|string|max:20',
            'publication_year' => 'nullable|digits:4|integer|min:1900|max:' . (date('Y') + 1),
            'description' => 'nullable|string',
            'jumlah_halaman' => 'required|integer|min:1',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'bahasa' => 'required|in:Indonesia,Inggris,Lainnya',
            'edisi' => 'nullable|string|max:50',
            'author_ids' => 'required|array|min:1',
            'author_ids.*' => 'exists:authors,id',
            'category_ids' => 'required|array|min:1',
            'category_ids.*' => 'exists:categories,id',
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $book) {
                $coverPath = $book->cover_image;
                if ($request->hasFile('cover_image') && $request->file('cover_image')->isValid()) {
                    $this->deleteCoverFile($book->cover_image);
                    $coverPath = $this->uploadCoverFile($request->file('cover_image'));
                }

                $book->update([
                    'publisher_id' => $validated['publisher_id'],
                    'title' => $validated['title'],
                    'isbn' => $validated['isbn'] ?? null,
                    'publication_year' => $validated['publication_year'] ?? null,
                    'description' => $validated['description'] ?? null,
                    'jumlah_halaman' => $validated['jumlah_halaman'],
                    'cover_image' => $coverPath,
                    'bahasa' => $validated['bahasa'],
                    'edisi' => $validated['edisi'] ?? null,
                ]);

                $book->authors()->sync($validated['author_ids']);
                $book->categories()->sync($validated['category_ids']);
            });

            return redirect()->route('books.index')->with('success', 'Data buku berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui data buku: ' . $e->getMessage());
        }
    }

    // Menghapus data buku (Soft Delete)
    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Data buku berhasil dihapus.');
    }
}