<?php

namespace App\Http\Controllers;

use App\Models\BerkasDigital;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class BerkasDigitalController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $columns = Schema::getColumnListing('berkas_digital');

        $berkasList = BerkasDigital::with('book')
            ->when($search !== '', function ($query) use ($search, $columns) {
                $keyword = mb_strtolower($search);
                $query->where(function ($q) use ($keyword, $columns) {
                    $q->whereHas('book', function ($bq) use ($keyword) {
                        $bq->whereRaw('LOWER(title) LIKE ?', ["%{$keyword}%"])
                           ->orWhereRaw('LOWER(COALESCE(isbn, "")) LIKE ?', ["%{$keyword}%"]);
                    });

                    if (in_array('file_format', $columns)) {
                        $q->orWhereRaw('LOWER(COALESCE(file_format, "")) LIKE ?', ["%{$keyword}%"]);
                    }
                    if (in_array('format_file', $columns)) {
                        $q->orWhereRaw('LOWER(COALESCE(format_file, "")) LIKE ?', ["%{$keyword}%"]);
                    }
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $books = Book::orderBy('title')->get();

        return view('berkas-digital.index', compact('berkasList', 'books', 'search'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'book_id'     => ['required', 'integer', 'exists:books,id'],
            'file_berkas' => ['required', 'file', 'mimes:pdf,epub,mobi,txt', 'max:20480'],
            'file_format' => ['required', 'string', Rule::in(['PDF', 'EPUB', 'MOBI', 'TXT'])],
        ], [
            'book_id.required'     => 'Koleksi buku wajib dipilih.',
            'book_id.exists'       => 'Koleksi buku yang dipilih tidak ditemukan.',
            'file_berkas.required' => 'Berkas e-book wajib dipilih untuk diunggah.',
            'file_berkas.file'     => 'Berkas yang diunggah tidak valid.',
            'file_berkas.mimes'    => 'Format berkas harus berupa PDF, EPUB, MOBI, atau TXT.',
            'file_berkas.max'      => 'Ukuran berkas maksimal adalah 20 MB.',
            'file_format.required' => 'Format file wajib dipilih.',
            'file_format.in'       => 'Format file yang dipilih tidak valid (harus PDF, EPUB, MOBI, atau TXT).',
        ]);

        $file = $request->file('file_berkas');
        $ukuranByte = $file->getSize();
        $ekstensi = strtoupper($validated['file_format']);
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

        return redirect()
            ->route('berkas-digital.index')
            ->with('success', 'Berkas digital berhasil diunggah.');
    }

    public function download(BerkasDigital $berkas)
    {
        $fullPath = self::resolvePhysicalPath($berkas);

        if (!$fullPath || !is_file($fullPath)) {
            abort(404, 'File fisik berkas digital tidak ditemukan di server.');
        }

        $judul = $berkas->book
            ? preg_replace('/[^A-Za-z0-9\-_]/', '_', $berkas->book->title)
            : 'Ebook_' . $berkas->id;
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

        return redirect()
            ->route('berkas-digital.index')
            ->with('success', 'Berkas digital berhasil dihapus.');
    }
}