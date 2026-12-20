<?php

namespace App\Http\Controllers;

use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class AuthorController extends Controller
{
    // Daftar kode negara beserta nama dan batas digit maksimal (tanpa kode negara & tanpa angka 0 di depan)
    private const COUNTRY_PHONE_RULES = [
        '+62'  => ['name' => 'Indonesia',         'max' => 13],
        '+60'  => ['name' => 'Malaysia',          'max' => 10],
        '+65'  => ['name' => 'Singapura',         'max' => 8],
        '+673' => ['name' => 'Brunei Darussalam', 'max' => 7],
        '+66'  => ['name' => 'Thailand',          'max' => 9],
        '+63'  => ['name' => 'Filipina',          'max' => 10],
        '+81'  => ['name' => 'Jepang',            'max' => 10],
        '+82'  => ['name' => 'Korea Selatan',     'max' => 10],
        '+86'  => ['name' => 'Tiongkok',          'max' => 11],
        '+91'  => ['name' => 'India',             'max' => 10],
        '+1'   => ['name' => 'Amerika Serikat',   'max' => 10],
        '+44'  => ['name' => 'Inggris',           'max' => 10],
        '+61'  => ['name' => 'Australia',         'max' => 9],
        '+49'  => ['name' => 'Jerman',            'max' => 11],
        '+33'  => ['name' => 'Prancis',           'max' => 9],
        '+966' => ['name' => 'Arab Saudi',        'max' => 9],
    ];

    // Helper membersihkan nomor lokal (tanpa angka 0 di depan)
    private function cleanLocalPhone(?string $rawPhone): string
    {
        $cleaned = preg_replace('/[^0-9-]/', '', (string) $rawPhone);
        return ltrim($cleaned, '0');
    }

    // Helper menggabungkan kode negara dan nomor telepon
    private function formatInternationalPhone(?string $countryCode, ?string $rawPhone): ?string
    {
        $cleanDigits = $this->cleanLocalPhone($rawPhone);
        $onlyNumbers = preg_replace('/[^0-9]/', '', $cleanDigits);

        if ($onlyNumbers === '') {
            return null;
        }

        $code = array_key_exists($countryCode, self::COUNTRY_PHONE_RULES) ? $countryCode : '+62';

        return $code . ' ' . $cleanDigits;
    }

    // Helper validasi batas digit maksimal sesuai kode negara
    private function validatePhoneMaxDigits($validator, ?string $countryCode, ?string $rawPhone): void
    {
        if (in_array($rawPhone, [null, ''], true)) {
            return;
        }

        $code = array_key_exists($countryCode, self::COUNTRY_PHONE_RULES) ? $countryCode : '+62';
        $rule = self::COUNTRY_PHONE_RULES[$code];

        $onlyNumbers = preg_replace('/[^0-9]/', '', $this->cleanLocalPhone($rawPhone));

        if ($onlyNumbers !== '' && strlen($onlyNumbers) > $rule['max']) {
            $validator->errors()->add(
                'no_telepon',
                "Nomor telepon untuk {$rule['name']} ({$code}) maksimal {$rule['max']} digit angka (tanpa angka 0 di depan)."
            );
        }
    }

    // Menampilkan daftar penulis
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search'));

        $authors = Author::when($search !== '', function ($query) use ($search) {
            return $query->where(function ($q) use ($search) {
                $q->where('nama_penulis', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('no_telepon', 'like', "%{$search}%");
            });
        })->latest()->paginate(10);

        return view('authors.index', compact('authors', 'search'));
    }

    // Menyimpan data penulis baru
    public function store(Request $request)
    {
        $nama = trim((string) $request->input('nama_penulis'));
        $email = $request->filled('email') ? strtolower(trim((string) $request->input('email'))) : null;
        $rawPhone = $request->filled('no_telepon') ? trim((string) $request->input('no_telepon')) : null;
        $countryCode = $request->input('country_code', '+62');

        $request->merge([
            'nama_penulis' => $nama,
            'email'        => $email,
            'no_telepon'   => $rawPhone,
        ]);

        $validator = Validator::make($request->all(), [
            'nama_penulis' => ['required', 'string', 'max:100'],
            'email'        => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('authors', 'email')->whereNull('deleted_at'),
            ],
            'country_code' => ['nullable', Rule::in(array_keys(self::COUNTRY_PHONE_RULES))],
            'no_telepon'   => ['nullable', 'string', 'max:25', 'regex:/^[0-9-]+$/'],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.string'   => 'Nama penulis harus berupa teks.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.max'             => 'Alamat email maksimal 100 karakter.',
            'email.unique'          => 'Email ini sudah digunakan oleh penulis lain.',
            'no_telepon.max'        => 'Nomor telepon maksimal 25 karakter.',
            'no_telepon.regex'      => 'Nomor telepon hanya boleh berisi angka dan tanda strip (-).',
        ]);

        $formattedPhone = $this->formatInternationalPhone($countryCode, $rawPhone);

        // Cek digit maksimal sesuai negara & cegah duplikat persis tanpa kontak
        $validator->after(function ($validator) use ($nama, $email, $countryCode, $rawPhone, $formattedPhone) {
            $this->validatePhoneMaxDigits($validator, $countryCode, $rawPhone);

            if (!$validator->errors()->any() && $email === null && $formattedPhone === null) {
                $existsWithoutContact = Author::whereNull('deleted_at')
                    ->whereRaw('LOWER(nama_penulis) = ?', [mb_strtolower($nama)])
                    ->whereNull('email')
                    ->whereNull('no_telepon')
                    ->exists();

                if ($existsWithoutContact) {
                    $validator->errors()->add(
                        'email',
                        'Penulis dengan nama ini sudah ada. Isi Email atau No. Telepon sebagai pembeda.'
                    );
                }
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'add']));
        }

        Author::create([
            'nama_penulis' => $nama,
            'email'        => $email,
            'no_telepon'   => $formattedPhone,
        ]);

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil ditambahkan.');
    }

    // Memperbarui data penulis
    public function update(Request $request, Author $author)
    {
        $nama = trim((string) $request->input('nama_penulis'));
        $email = $request->filled('email') ? strtolower(trim((string) $request->input('email'))) : null;
        $rawPhone = $request->filled('no_telepon') ? trim((string) $request->input('no_telepon')) : null;
        $countryCode = $request->input('country_code', '+62');

        $request->merge([
            'nama_penulis' => $nama,
            'email'        => $email,
            'no_telepon'   => $rawPhone,
        ]);

        $validator = Validator::make($request->all(), [
            'nama_penulis' => ['required', 'string', 'max:100'],
            'email'        => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('authors', 'email')
                    ->ignore($author->id)
                    ->whereNull('deleted_at'),
            ],
            'country_code' => ['nullable', Rule::in(array_keys(self::COUNTRY_PHONE_RULES))],
            'no_telepon'   => ['nullable', 'string', 'max:25', 'regex:/^[0-9-]+$/'],
        ], [
            'nama_penulis.required' => 'Nama penulis wajib diisi.',
            'nama_penulis.string'   => 'Nama penulis harus berupa teks.',
            'nama_penulis.max'      => 'Nama penulis maksimal 100 karakter.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.max'             => 'Alamat email maksimal 100 karakter.',
            'email.unique'          => 'Email ini sudah digunakan oleh penulis lain.',
            'no_telepon.max'        => 'Nomor telepon maksimal 25 karakter.',
            'no_telepon.regex'      => 'Nomor telepon hanya boleh berisi angka dan tanda strip (-).',
        ]);

        $formattedPhone = $this->formatInternationalPhone($countryCode, $rawPhone);

        $validator->after(function ($validator) use ($author, $nama, $email, $countryCode, $rawPhone, $formattedPhone) {
            $this->validatePhoneMaxDigits($validator, $countryCode, $rawPhone);

            if (!$validator->errors()->any() && $email === null && $formattedPhone === null) {
                $existsWithoutContact = Author::whereNull('deleted_at')
                    ->where('id', '!=', $author->id)
                    ->whereRaw('LOWER(nama_penulis) = ?', [mb_strtolower($nama)])
                    ->whereNull('email')
                    ->whereNull('no_telepon')
                    ->exists();

                if ($existsWithoutContact) {
                    $validator->errors()->add(
                        'email',
                        'Penulis lain dengan nama ini sudah ada. Isi Email atau No. Telepon sebagai pembeda.'
                    );
                }
            }
        });

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->all(), ['_modal' => 'edit_' . $author->id]));
        }

        $author->update([
            'nama_penulis' => $nama,
            'email'        => $email,
            'no_telepon'   => $formattedPhone,
        ]);

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil diperbarui.');
    }

    // Menghapus data penulis (Soft Delete)
    public function destroy(Author $author)
    {
        $author->delete();

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil dihapus.');
    }

    // Menghapus banyak data penulis sekaligus (Bulk Soft Delete)
    public function bulkDestroy(Request $request)
    {
        $validated = $request->validate([
            'ids'   => ['required', 'array', 'min:1'],
            'ids.*' => ['integer', Rule::exists('authors', 'id')->whereNull('deleted_at')],
        ], [
            'ids.required' => 'Pilih minimal 1 penulis untuk dihapus.',
            'ids.min'      => 'Pilih minimal 1 penulis untuk dihapus.',
        ]);

        try {
            $deletedCount = DB::transaction(function () use ($validated) {
                return Author::whereIn('id', $validated['ids'])->delete();
            });

            return redirect()
                ->route('authors.index')
                ->with('success', "{$deletedCount} data penulis berhasil dihapus.");
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus penulis terpilih: ' . $e->getMessage());
        }
    }
}