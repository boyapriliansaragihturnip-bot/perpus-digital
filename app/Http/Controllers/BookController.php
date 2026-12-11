<?php

namespace App\Http\Controllers;

use App\Models\Author;
use App\Models\Book;
use App\Models\Category;
use App\Models\ExemplarBook;
use App\Models\Publisher;
use App\Models\RakBook;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BookController extends Controller
{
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

    private function buildAutoPrefix(Book $book): string
    {
        $words = preg_split('/\s+/', trim((string) $book->title)) ?: [];
        $initials = '';

        foreach ($words as $word) {
            $cleanWord = preg_replace('/[^A-Za-z0-9]/', '', $word);
            if ($cleanWord !== '') {
                $initials .= strtoupper(substr($cleanWord, 0, 1));
            }
            if (strlen($initials) >= 4) {
                break;
            }
        }

        if ($initials === '') {
            $initials = 'BK';
        }

        $isbnDigits = preg_replace('/\D/', '', (string) $book->isbn);
        if (strlen($isbnDigits) >= 3) {
            $suffix = substr($isbnDigits, -3);
        } elseif ($isbnDigits !== '') {
            $suffix = str_pad($isbnDigits, 3, '0', STR_PAD_LEFT);
        } else {
            $suffix = str_pad((string) $book->id, 3, '0', STR_PAD_LEFT);
        }

        return $initials . '-' . $suffix;
    }

    private function getLastSequenceForPrefix(string $prefix): int
    {
        $pattern = '/^' . preg_quote($prefix, '/') . '-(\d+)$/i';
        $maxSequence = 0;

        $existingCodes = ExemplarBook::withTrashed()
            ->where('copy_code', 'like', $prefix . '-%')
            ->pluck('copy_code');

        foreach ($existingCodes as $code) {
            if (preg_match($pattern, $code, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxSequence) {
                    $maxSequence = $num;
                }
            }
        }

        return $maxSequence;
    }

    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $categoryId = $request->input('category_id');

        $books = Book::with(['publisher', 'authors', 'categories', 'berkasDigital'])
            ->when($search !== '', function ($query) use ($search) {
                $keyword = mb_strtolower($search);
                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(title) LIKE ?', ["%{$keyword}%"])
                      ->orWhereRaw('LOWER(COALESCE(isbn, "")) LIKE ?', ["%{$keyword}%"])
                      ->orWhereHas('authors', function ($aq) use ($keyword) {
                          $aq->whereRaw('LOWER(nama_penulis) LIKE ?', ["%{$keyword}%"]);
                      })
                      ->orWhereHas('publisher', function ($pq) use ($keyword) {
                          $pq->whereRaw('LOWER(nama_penerbit) LIKE ?', ["%{$keyword}%"]);
                      });
                });
            })
            ->when($categoryId, function ($query, $categoryId) {
                $query->whereHas('categories', function ($q) use ($categoryId) {
                    $q->where('categories.id', $categoryId);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.index', compact('books', 'categories', 'search', 'categoryId'));
    }

    public function create()
    {
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();

        return view('books.create', compact('publishers', 'authors', 'categories'));
    }

    public function store(Request $request)
    {
        // Bersihkan format titik/koma jika ada sebelum validasi
        if ($request->has('harga')) {
            $request->merge([
                'harga' => preg_replace('/\D/', '', (string) $request->input('harga')),
            ]);
        }

        $currentYear = (int) date('Y');

        $validated = $request->validate([
            'publisher_id'     => ['required', Rule::exists('publisher', 'id')->whereNull('deleted_at')],
            'title'            => ['required', 'string', 'max:200'],
            'isbn'             => ['nullable', 'string', 'max:20'],
            'publication_year' => ['nullable', 'digits:4', 'integer', 'min:1900', 'max:' . $currentYear],
            'description'      => ['nullable', 'string'],
            'jumlah_halaman'   => ['required', 'integer', 'min:1'],
            'cover_image'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'bahasa'           => ['required', Rule::in(['Indonesia', 'Inggris', 'Lainnya'])],
            'edisi'            => ['nullable', 'string', 'max:50'],
            'harga'            => ['required', 'numeric', 'min:0'],
            'author_ids'       => ['required', 'array', 'min:1'],
            'author_ids.*'     => [Rule::exists('authors', 'id')->whereNull('deleted_at')],
            'category_ids'     => ['required', 'array', 'min:1'],
            'category_ids.*'   => [Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ], [
            'publisher_id.required'   => 'Penerbit buku wajib dipilih.',
            'publisher_id.exists'     => 'Penerbit yang dipilih tidak valid.',
            'title.required'          => 'Judul buku wajib diisi.',
            'title.max'               => 'Judul buku maksimal 200 karakter.',
            'isbn.max'                => 'ISBN maksimal 20 karakter.',
            'publication_year.digits' => 'Tahun terbit harus 4 digit angka.',
            'publication_year.min'    => 'Tahun terbit minimal 1900.',
            'publication_year.max'    => "Tahun terbit tidak boleh melebihi tahun sekarang ({$currentYear}).",
            'jumlah_halaman.required' => 'Jumlah halaman wajib diisi.',
            'jumlah_halaman.integer'  => 'Jumlah halaman harus berupa angka.',
            'jumlah_halaman.min'      => 'Jumlah halaman minimal 1 halaman.',
            'cover_image.image'       => 'File sampul harus berupa gambar.',
            'cover_image.mimes'       => 'Format sampul harus jpeg, png, jpg, atau webp.',
            'cover_image.max'         => 'Ukuran gambar sampul maksimal 2 MB.',
            'bahasa.required'         => 'Bahasa buku wajib dipilih.',
            'bahasa.in'               => 'Pilihan bahasa tidak valid.',
            'harga.required'          => 'Harga buku wajib diisi.',
            'harga.numeric'           => 'Harga buku harus berupa angka.',
            'harga.min'               => 'Harga buku minimal 0.',
            'author_ids.required'     => 'Minimal pilih 1 penulis buku.',
            'category_ids.required'   => 'Minimal pilih 1 kategori buku.',
        ]);

        try {
            $createdBook = DB::transaction(function () use ($request, $validated) {
                $coverPath = null;
                if ($request->hasFile('cover_image') && $request->file('cover_image')->isValid()) {
                    $coverPath = $this->uploadCoverFile($request->file('cover_image'));
                }

                $book = Book::create([
                    'publisher_id'     => $validated['publisher_id'],
                    'title'            => trim($validated['title']),
                    'isbn'             => $validated['isbn'] ?? null,
                    'publication_year' => $validated['publication_year'] ?? null,
                    'description'      => $validated['description'] ?? null,
                    'jumlah_halaman'   => $validated['jumlah_halaman'],
                    'cover_image'      => $coverPath,
                    'bahasa'           => $validated['bahasa'],
                    'edisi'            => $validated['edisi'] ?? null,
                    'harga'            => $validated['harga'],
                    'total_stok'       => 0,
                    'stok_tersedia'    => 0,
                ]);

                $book->authors()->sync($validated['author_ids']);
                $book->categories()->sync($validated['category_ids']);

                return $book;
            });

            return redirect()
                ->route('books.exemplars', $createdBook->id)
                ->with('success', 'Data buku berhasil ditambahkan. Silakan tambahkan unit eksemplar fisik buku di bawah ini.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan data buku: ' . $e->getMessage());
        }
    }

    // Halaman Detail Buku Murni (Read-Only untuk Staf maupun Anggota)
    public function show(Request $request, Book $book)
    {
        $book->load(['publisher', 'authors', 'categories', 'berkasDigital']);

        $searchExemplar = trim((string) $request->input('search', ''));
        $statusExemplar = $request->input('status');

        $exemplars = ExemplarBook::with('rak')
            ->where('book_id', $book->id)
            ->when($searchExemplar !== '', function ($query) use ($searchExemplar) {
                $keyword = mb_strtolower($searchExemplar);
                $query->whereRaw('LOWER(copy_code) LIKE ?', ["%{$keyword}%"]);
            })
            ->when($statusExemplar, function ($query, $statusExemplar) {
                $query->where('status', $statusExemplar);
            })
            ->orderBy('copy_code')
            ->paginate(10)
            ->withQueryString();

        return view('books.show', compact(
            'book',
            'exemplars',
            'searchExemplar',
            'statusExemplar'
        ));
    }

    // Halaman Khusus Admin & Petugas: Detail Buku + Manajemen Penuh Unit Eksemplar
    public function exemplars(Request $request, Book $book)
    {
        $book->load(['publisher', 'authors', 'categories', 'berkasDigital']);

        $searchExemplar = trim((string) $request->input('search', ''));
        $statusExemplar = $request->input('status');

        $exemplars = ExemplarBook::with('rak')
            ->where('book_id', $book->id)
            ->when($searchExemplar !== '', function ($query) use ($searchExemplar) {
                $keyword = mb_strtolower($searchExemplar);
                $query->whereRaw('LOWER(copy_code) LIKE ?', ["%{$keyword}%"]);
            })
            ->when($statusExemplar, function ($query, $statusExemplar) {
                $query->where('status', $statusExemplar);
            })
            ->orderBy('copy_code')
            ->paginate(10)
            ->withQueryString();

        $raks = RakBook::orderBy('kode_rak')->get();
        $autoPrefix = $this->buildAutoPrefix($book);
        $lastNumber = $this->getLastSequenceForPrefix($autoPrefix);

        $bookCodeMeta = [
            'prefix'      => $autoPrefix,
            'last_number' => $lastNumber,
        ];

        return view('books.exemplars', compact(
            'book',
            'exemplars',
            'raks',
            'searchExemplar',
            'statusExemplar',
            'bookCodeMeta'
        ));
    }

    public function edit(Book $book)
    {
        $publishers = Publisher::orderBy('nama_penerbit')->get();
        $authors = Author::orderBy('nama_penulis')->get();
        $categories = Category::orderBy('nama_kategori')->get();
        $book->load(['authors', 'categories']);

        return view('books.edit', compact('book', 'publishers', 'authors', 'categories'));
    }

    public function update(Request $request, Book $book)
    {
        // Bersihkan format titik/koma jika ada sebelum validasi
        if ($request->has('harga')) {
            $request->merge([
                'harga' => preg_replace('/\D/', '', (string) $request->input('harga')),
            ]);
        }

        $currentYear = (int) date('Y');

        $validated = $request->validate([
            'publisher_id'     => ['required', Rule::exists('publisher', 'id')->whereNull('deleted_at')],
            'title'            => ['required', 'string', 'max:200'],
            'isbn'             => ['nullable', 'string', 'max:20'],
            'publication_year' => ['nullable', 'digits:4', 'integer', 'min:1900', 'max:' . $currentYear],
            'description'      => ['nullable', 'string'],
            'jumlah_halaman'   => ['required', 'integer', 'min:1'],
            'cover_image'      => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
            'bahasa'           => ['required', Rule::in(['Indonesia', 'Inggris', 'Lainnya'])],
            'edisi'            => ['nullable', 'string', 'max:50'],
            'harga'            => ['required', 'numeric', 'min:0'],
            'author_ids'       => ['required', 'array', 'min:1'],
            'author_ids.*'     => [Rule::exists('authors', 'id')->whereNull('deleted_at')],
            'category_ids'     => ['required', 'array', 'min:1'],
            'category_ids.*'   => [Rule::exists('categories', 'id')->whereNull('deleted_at')],
        ], [
            'publisher_id.required'   => 'Penerbit buku wajib dipilih.',
            'publisher_id.exists'     => 'Penerbit yang dipilih tidak valid.',
            'title.required'          => 'Judul buku wajib diisi.',
            'title.max'               => 'Judul buku maksimal 200 karakter.',
            'isbn.max'                => 'ISBN maksimal 20 karakter.',
            'publication_year.digits' => 'Tahun terbit harus 4 digit angka.',
            'publication_year.min'    => 'Tahun terbit minimal 1900.',
            'publication_year.max'    => "Tahun terbit tidak boleh melebihi tahun sekarang ({$currentYear}).",
            'jumlah_halaman.required' => 'Jumlah halaman wajib diisi.',
            'jumlah_halaman.integer'  => 'Jumlah halaman harus berupa angka.',
            'jumlah_halaman.min'      => 'Jumlah halaman minimal 1 halaman.',
            'cover_image.image'       => 'File sampul harus berupa gambar.',
            'cover_image.mimes'       => 'Format sampul harus jpeg, png, jpg, atau webp.',
            'cover_image.max'         => 'Ukuran gambar sampul maksimal 2 MB.',
            'bahasa.required'         => 'Bahasa buku wajib dipilih.',
            'bahasa.in'               => 'Pilihan bahasa tidak valid.',
            'harga.required'          => 'Harga buku wajib diisi.',
            'harga.numeric'           => 'Harga buku harus berupa angka.',
            'harga.min'               => 'Harga buku minimal 0.',
            'author_ids.required'     => 'Minimal pilih 1 penulis buku.',
            'category_ids.required'   => 'Minimal pilih 1 kategori buku.',
        ]);

        try {
            DB::transaction(function () use ($request, $validated, $book) {
                $coverPath = $book->cover_image;
                if ($request->hasFile('cover_image') && $request->file('cover_image')->isValid()) {
                    $this->deleteCoverFile($book->cover_image);
                    $coverPath = $this->uploadCoverFile($request->file('cover_image'));
                }

                $book->update([
                    'publisher_id'     => $validated['publisher_id'],
                    'title'            => trim($validated['title']),
                    'isbn'             => $validated['isbn'] ?? null,
                    'publication_year' => $validated['publication_year'] ?? null,
                    'description'      => $validated['description'] ?? null,
                    'jumlah_halaman'   => $validated['jumlah_halaman'],
                    'cover_image'      => $coverPath,
                    'bahasa'           => $validated['bahasa'],
                    'edisi'            => $validated['edisi'] ?? null,
                    'harga'            => $validated['harga'],
                ]);

                $book->authors()->sync($validated['author_ids']);
                $book->categories()->sync($validated['category_ids']);
            });

            return redirect()->route('books.show', $book->id)->with('success', 'Data buku berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui data buku: ' . $e->getMessage());
        }
    }

    public function destroy(Book $book)
    {
        $book->delete();
        return redirect()->route('books.index')->with('success', 'Data buku berhasil dihapus.');
    }
}