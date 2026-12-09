<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class PetugasController extends Controller
{
    // Daftar seluruh akun Petugas (Khusus Admin)
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $petugasList = User::with('role')
            ->whereHas('role', fn ($q) => $q->where('name_role', 'petugas'))
            ->when($search !== '', function ($query) use ($search) {
                $keyword = mb_strtolower($search);
                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(nama_lengkap) LIKE ?', ["%{$keyword}%"])
                      ->orWhereRaw('LOWER(email) LIKE ?', ["%{$keyword}%"]);
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('petugas.index', compact('petugasList', 'search'));
    }

    // Admin mendaftarkan akun Petugas baru
    public function store(Request $request)
    {
        $request->merge([
            'nama_lengkap' => trim((string) $request->input('nama_lengkap')),
            'email'        => strtolower(trim((string) $request->input('email'))),
        ]);

        $validator = Validator::make($request->all(), [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')->whereNull('deleted_at'),
            ],
            'password'     => ['required', 'string', 'min:6'],
            'status'       => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ], [
            'nama_lengkap.required' => 'Nama lengkap petugas wajib diisi.',
            'nama_lengkap.max'      => 'Nama lengkap maksimal 100 karakter.',
            'email.required'        => 'Email login petugas wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.max'             => 'Email maksimal 100 karakter.',
            'email.unique'          => 'Email ini sudah terdaftar pada akun lain.',
            'password.required'     => 'Password wajib diisi.',
            'password.min'          => 'Password minimal 6 karakter.',
            'status.required'       => 'Status akun wajib dipilih.',
            'status.in'             => 'Status akun tidak valid.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->except('password'), ['_modal' => 'add']));
        }

        $validated = $validator->validated();
        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);

        User::create([
            'role_id'      => $rolePetugas->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'email'        => $validated['email'],
            'password'     => Hash::make($validated['password']),
            'status'       => $validated['status'],
        ]);

        return redirect()->route('petugas.index')->with('success', 'Akun Petugas berhasil didaftarkan oleh Admin.');
    }

    // Admin memperbarui akun Petugas
    public function update(Request $request, User $petugas)
    {
        $request->merge([
            'nama_lengkap' => trim((string) $request->input('nama_lengkap')),
            'email'        => strtolower(trim((string) $request->input('email'))),
        ]);

        $validator = Validator::make($request->all(), [
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email'        => [
                'required',
                'email',
                'max:100',
                Rule::unique('users', 'email')
                    ->ignore($petugas->id)
                    ->whereNull('deleted_at'),
            ],
            'password'     => ['nullable', 'string', 'min:6'],
            'status'       => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ], [
            'nama_lengkap.required' => 'Nama lengkap petugas wajib diisi.',
            'nama_lengkap.max'      => 'Nama lengkap maksimal 100 karakter.',
            'email.required'        => 'Email login petugas wajib diisi.',
            'email.email'           => 'Format alamat email tidak valid.',
            'email.max'             => 'Email maksimal 100 karakter.',
            'email.unique'          => 'Email ini sudah terdaftar pada akun lain.',
            'password.min'          => 'Password baru minimal 6 karakter.',
            'status.required'       => 'Status akun wajib dipilih.',
            'status.in'             => 'Status akun tidak valid.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput(array_merge($request->except('password'), ['_modal' => 'edit_' . $petugas->id]));
        }

        $validated = $validator->validated();

        $data = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'email'        => $validated['email'],
            'status'       => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $petugas->update($data);

        return redirect()->route('petugas.index')->with('success', 'Data Petugas berhasil diperbarui.');
    }

    // Admin menghapus akun Petugas (Soft Delete)
    public function destroy(User $petugas)
    {
        $petugas->delete();
        return redirect()->route('petugas.index')->with('success', 'Akun Petugas berhasil dihapus.');
    }
}