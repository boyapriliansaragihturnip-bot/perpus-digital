<?php

namespace App\Http\Controllers;

use App\Models\BerkasDigital;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;

class BerkasDigitalController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');

        $berkasList = BerkasDigital::with('book')
            ->when($search, function ($query, $search) {
                $query->whereHas('book', fn($q) => $q->where('title', 'like', "%{$search}%"));
            })
            ->orderByDesc('id')
            ->paginate(10);

        $books = Book::orderBy('title')->get();

        return view('berkas-digital.index', compact('berkasList', 'books', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id' => ['required', 'exists:books,id'],
            'file_format' => ['nullable', 'string', 'max:20'],
            'file_berkas' => ['required', 'file', 'mimes:pdf,epub,mobi,doc,docx,txt', 'max:20480'],
        ], [
            'file_berkas.required' => 'File e-book wajib dipilih.',
            'file_berkas.mimes' => 'Format berkas harus PDF, EPUB, MOBI, DOC, DOCX, atau TXT.',
            'file_berkas.max' => 'Ukuran berkas maksimal 20 MB.',
        ]);

        $file = $request->file('file_berkas');
        $ukuranByte = $file->getSize();
        $ekstensi = strtoupper($validated['file_format'] ?? $file->getClientOriginalExtension());
        $path = $file->store('berkas-digital', 'public');

        $columns = Schema::getColumnListing('berkas_digital');
        $data = ['book_id' => $validated['book_id']];

        if (in_array('lokasi_berkas', $columns)) {
            $data['lokasi_berkas'] = $path;
        }
        if (in_array('file_path', $columns)) {
            $data['file_path'] = $path;
        }
        if (in_array('path_file', $columns)) {
            $data['path_file'] = $path;
        }
        if (in_array('file_format', $columns)) {
            $data['file_format'] = $ekstensi;
        }
        if (in_array('format_file', $columns)) {
            $data['format_file'] = $ekstensi;
        }
        if (in_array('file_size', $columns)) {
            $data['file_size'] = $ukuranByte;
        }
        if (in_array('ukuran_file', $columns)) {
            $data['ukuran_file'] = $ukuranByte;
        }
        if (in_array('created_at', $columns)) {
            $data['created_at'] = now();
        }
        if (in_array('updated_at', $columns)) {
            $data['updated_at'] = now();
        }

        BerkasDigital::create($data);

        return redirect()->route('berkas-digital.index')->with('success', 'Berkas digital berhasil diunggah.');
    }

    public function download(BerkasDigital $berkas)
    {
        $fullPath = self::resolvePhysicalPath($berkas);

        if (!$fullPath || !is_file($fullPath)) {
            abort(404, 'File fisik berkas digital tidak ditemukan di server.');
        }

        $judul = $berkas->book ? preg_replace('/[^A-Za-z0-9\-_]/', '_', $berkas->book->title) : 'Ebook_' . $berkas->id;
        $ext = pathinfo($fullPath, PATHINFO_EXTENSION) ?: 'pdf';

        return response()->download($fullPath, "{$judul}.{$ext}");
    }

    public static function resolvePhysicalPath(BerkasDigital $berkas): ?string
    {
        $attrs = $berkas->getAttributes();
        $rawPath = $attrs['lokasi_berkas']
            ?? $attrs['file_path']
            ?? $attrs['path_file']
            ?? $attrs['file']
            ?? $attrs['berkas']
            ?? $attrs['nama_file']
            ?? null;

        if (!$rawPath) {
            foreach ($attrs as $val) {
                if (is_string($val) && preg_match('/\.(pdf|epub|mobi|docx?|txt)$/i', $val)) {
                    $rawPath = $val;
                    break;
                }
            }
        }

        if (!$rawPath) {
            return null;
        }

        $clean = preg_replace('#^(public/|storage/|app/public/|app/)#', '', ltrim($rawPath, '/\\'));

        $candidates = [
            storage_path('app/public/' . $clean),
            storage_path('app/private/' . $clean),
            storage_path('app/' . $clean),
            storage_path('app/' . ltrim($rawPath, '/\\')),
            public_path('storage/' . $clean),
            public_path(ltrim($rawPath, '/\\')),
        ];

        foreach ($candidates as $path) {
            if (is_file($path)) {
                return $path;
            }
        }

        return null;
    }

    public function destroy(BerkasDigital $berkasDigital)
    {
        $fullPath = self::resolvePhysicalPath($berkasDigital);
        if ($fullPath && is_file($fullPath)) {
            @unlink($fullPath);
        }

        $berkasDigital->delete();

        return redirect()->route('berkas-digital.index')->with('success', 'Berkas digital berhasil dihapus.');
    }
}