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
        $noTelepon = $request->filled('no_telepon') ? trim((string) $request->input('no_telepon')) : null;

        $request->merge([
            'nama_penulis' => $nama,
            'email'        => $email,
            'no_telepon'   => $noTelepon,
        ]);

        $validator = Validator::make($request->all(), [
            'nama_penulis' => ['required', 'string', 'max:100'],
            'email'        => [
                'nullable',
                'email',
                'max:100',
                Rule::unique('authors', 'email')->whereNull('deleted_at'),
            ],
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

        // Cegah duplikat persis jika nama sama dan keduanya tidak mengisi email & nomor telepon
        $validator->after(function ($validator) use ($nama, $email, $noTelepon) {
            if (!$validator->errors()->any() && $email === null && $noTelepon === null) {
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

        Author::create($validator->validated());

        return redirect()->route('authors.index')->with('success', 'Data penulis berhasil ditambahkan.');
    }

    // Memperbarui data penulis
    public function update(Request $request, Author $author)
    {
        $nama = trim((string) $request->input('nama_penulis'));
        $email = $request->filled('email') ? strtolower(trim((string) $request->input('email'))) : null;
        $noTelepon = $request->filled('no_telepon') ? trim((string) $request->input('no_telepon')) : null;

        $request->merge([
            'nama_penulis' => $nama,
            'email'        => $email,
            'no_telepon'   => $noTelepon,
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

        $validator->after(function ($validator) use ($author, $nama, $email, $noTelepon) {
            if (!$validator->errors()->any() && $email === null && $noTelepon === null) {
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