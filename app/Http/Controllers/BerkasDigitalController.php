<?php

namespace App\Http\Controllers;

use App\Models\BerkasDigital;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

class BerkasDigitalController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));
        $selectedBookId = $request->input('book_id');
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
                    if (in_array('lokasi_berkas', $columns)) {
                        $q->orWhereRaw('LOWER(COALESCE(lokasi_berkas, "")) LIKE ?', ["%{$keyword}%"]);
                    }
                    if (in_array('file_path', $columns)) {
                        $q->orWhereRaw('LOWER(COALESCE(file_path, "")) LIKE ?', ["%{$keyword}%"]);
                    }
                });
            })
            ->orderByDesc('id')
            ->paginate(10)
            ->withQueryString();

        $books = Book::orderBy('title')->get();

        // Peta identitas unik 3 digit per buku (ISBN 3 angka terakhir, atau 3 digit acak unik jika tanpa ISBN)
        $bookIdentifierMap = [];
        foreach ($books as $itemBook) {
            $isbnDigits = preg_replace('/\D/', '', (string) ($itemBook->isbn ?? ''));
            $suffix3 = ExemplarBookController::resolveBookSuffix3($itemBook);
            $bookIdentifierMap[$itemBook->id] = $isbnDigits !== ''
                ? 'ISBN ...' . $suffix3
                : 'KODE #' . $suffix3;
        }

        return view('berkas-digital.index', compact(
            'berkasList',
            'books',
            'search',
            'selectedBookId',
            'bookIdentifierMap'
        ));
    }

    public function store(Request $request)
    {
        $sumberType = $request->input('sumber_type', 'file');

        $rules = [
            'book_id'     => ['required', 'integer', 'exists:books,id'],
            'sumber_type' => ['required', 'in:file,url'],
        ];

        if ($sumberType === 'url') {
            $rules['url_berkas'] = ['required', 'url', 'max:2048'];
        } else {
            // Terima file jenis apa saja tanpa pembatasan format ekstensi
            $rules['file_berkas'] = ['required', 'file', 'max:51200'];
        }

        $validated = $request->validate($rules, [
            'book_id.required'     => 'Koleksi buku wajib dipilih.',
            'book_id.exists'       => 'Koleksi buku yang dipilih tidak ditemukan.',
            'file_berkas.required' => 'Berkas digital wajib dipilih untuk diunggah.',
            'file_berkas.file'     => 'Berkas yang diunggah tidak valid.',
            'file_berkas.max'      => 'Ukuran file melebihi batas maksimal server (50 MB). Gunakan opsi Tautan URL untuk file berukuran besar.',
            'url_berkas.required'  => 'Tautan URL berkas digital wajib diisi.',
            'url_berkas.url'       => 'Format tautan URL tidak valid (pastikan diawali http:// atau https://).',
        ]);

        if ($sumberType === 'url') {
            $path = trim($validated['url_berkas']);
            $ukuranByte = 0;

            $urlPath = parse_url($path, PHP_URL_PATH) ?: '';
            $detectedExt = strtoupper(pathinfo($urlPath, PATHINFO_EXTENSION));
            if ($detectedExt === '' && preg_match('/-(pdf|epub|mobi|txt)(?:$|[\/?#])/i', $path, $m)) {
                $detectedExt = strtoupper($m[1]);
            }
            $rawFormat = $detectedExt !== '' ? substr($detectedExt, 0, 15) : 'URL';
        } else {
            $file = $request->file('file_berkas');
            $ukuranByte = $file->getSize();
            $detectedExt = strtoupper($file->getClientOriginalExtension());
            $rawFormat = $detectedExt !== '' ? substr($detectedExt, 0, 15) : 'FILE';
            $path = $file->store('berkas-digital', 'public');
        }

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
            $data['file_format'] = self::resolveSafeFormatValue('file_format', $rawFormat);
        }
        if (in_array('format_file', $columns)) {
            $data['format_file'] = self::resolveSafeFormatValue('format_file', $rawFormat);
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
            ->with('success', $sumberType === 'url'
                ? 'Tautan URL berkas digital berhasil ditambahkan.'
                : 'Berkas digital berhasil diunggah.');
    }

    private static function resolveSafeFormatValue(string $columnName, string $desiredFormat): string
    {
        try {
            $colInfo = DB::selectOne(
                "SELECT COLUMN_TYPE, DATA_TYPE, CHARACTER_MAXIMUM_LENGTH
                 FROM information_schema.COLUMNS
                 WHERE TABLE_SCHEMA = DATABASE() AND TABLE_NAME = 'berkas_digital' AND COLUMN_NAME = ?",
                [$columnName]
            );

            if ($colInfo) {
                $dataType = strtolower((string) ($colInfo->DATA_TYPE ?? ''));
                $columnType = (string) ($colInfo->COLUMN_TYPE ?? '');

                if ($dataType === 'enum' && preg_match_all("/'([^']+)'/", $columnType, $matches)) {
                    $allowed = $matches[1];
                    foreach ($allowed as $opt) {
                        if (strcasecmp($opt, $desiredFormat) === 0) {
                            return $opt;
                        }
                    }
                    return $allowed[0] ?? 'PDF';
                }

                $maxLen = (int) ($colInfo->CHARACTER_MAXIMUM_LENGTH ?? 0);
                if ($maxLen > 0) {
                    return substr($desiredFormat, 0, $maxLen);
                }
            }
        } catch (\Throwable $e) {
            // Fallback jika query metadata gagal
        }

        return in_array(strtoupper($desiredFormat), ['PDF', 'EPUB', 'MOBI', 'TXT'], true)
            ? strtoupper($desiredFormat)
            : 'PDF';
    }

    public function download(BerkasDigital $berkas)
    {
        $rawPath = self::getRawPath($berkas);

        if ($rawPath && self::isExternalUrl($rawPath)) {
            return redirect()->away($rawPath);
        }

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

    public static function getRawPath(BerkasDigital $berkas): ?string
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
                if (is_string($val) && (self::isExternalUrl($val) || str_contains($val, 'berkas-digital/'))) {
                    $rawPath = $val;
                    break;
                }
            }
        }

        return $rawPath ?: null;
    }

    public static function isExternalUrl(?string $path): bool
    {
        return is_string($path) && (bool) preg_match('#^https?://#i', trim($path));
    }

    public static function resolvePhysicalPath(BerkasDigital $berkas): ?string
    {
        $rawPath = self::getRawPath($berkas);

        if (!$rawPath || self::isExternalUrl($rawPath)) {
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