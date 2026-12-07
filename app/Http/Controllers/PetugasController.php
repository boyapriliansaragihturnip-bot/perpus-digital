<?php

namespace App\Http\Controllers;

use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class PetugasController extends Controller
{
    // Daftar seluruh akun Petugas (Khusus Admin)
    public function index(Request $request)
    {
        $search = $request->input('search');

        $petugasList = User::with('role')
            ->whereHas('role', fn($q) => $q->where('name_role', 'petugas'))
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->where('nama_lengkap', 'like', "%{$search}%")
                      ->orWhere('email', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10);

        return view('petugas.index', compact('petugasList', 'search'));
    }

    // Admin mendaftarkan akun Petugas baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:6'],
            'status' => ['required', 'in:active,inactive,suspended'],
        ]);

        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);

        User::create([
            'role_id' => $rolePetugas->id,
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'status' => $validated['status'],
        ]);

        return redirect()->route('petugas.index')->with('success', 'Akun Petugas berhasil didaftarkan oleh Admin.');
    }

    // Admin memperbarui akun Petugas
    public function update(Request $request, User $petugas)
    {
        $validated = $request->validate([
            'nama_lengkap' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:100', 'unique:users,email,' . $petugas->id],
            'password' => ['nullable', 'string', 'min:6'],
            'status' => ['required', 'in:active,inactive,suspended'],
        ]);

        $data = [
            'nama_lengkap' => $validated['nama_lengkap'],
            'email' => $validated['email'],
            'status' => $validated['status'],
        ];

        if (!empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $petugas->update($data);

        return redirect()->route('petugas.index')->with('success', 'Data Petugas berhasil diperbarui.');
    }

    // Admin menghapus akun Petugas
    public function destroy(User $petugas)
    {
        $petugas->delete();
        return redirect()->route('petugas.index')->with('success', 'Akun Petugas berhasil dihapus.');
    }
}