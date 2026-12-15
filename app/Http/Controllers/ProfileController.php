<?php

namespace App\Http\Controllers;

use App\Models\Member;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    /**
     * Menampilkan halaman profil (Admin, Petugas, maupun Anggota)
     */
    public function edit(Request $request)
    {
        $user = $request->user();
        $member = ($user->role->name_role ?? '') === 'anggota'
            ? Member::where('user_id', $user->id)->first()
            : null;

        return view('profile.edit', [
            'user' => $user,
            'member' => $member,
        ]);
    }

    /**
     * Memperbarui informasi profil akun (dan biodata anggota jika role anggota)
     */
    public function update(Request $request)
    {
        $user = $request->user();
        $isAnggota = ($user->role->name_role ?? '') === 'anggota';

        $rules = [
            'nama_lengkap' => ['required', 'string', 'max:255'],
            'email' => [
                'required',
                'string',
                'lowercase',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
        ];

        if ($isAnggota) {
            $rules['no_telepon'] = ['nullable', 'string', 'max:20'];
            $rules['alamat'] = ['nullable', 'string', 'max:500'];
        }

        $validated = $request->validate($rules, [
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email ini sudah digunakan oleh akun lain.',
        ]);

        if ($user->email !== $validated['email'] && array_key_exists('email_verified_at', $user->getAttributes())) {
            $user->email_verified_at = null;
        }

        $user->nama_lengkap = $validated['nama_lengkap'];
        if (Schema::hasColumn('users', 'name')) {
            $user->name = $validated['nama_lengkap'];
        }
        $user->email = $validated['email'];
        $user->save();

        if ($isAnggota) {
            Member::where('user_id', $user->id)->update([
                'no_telepon' => $validated['no_telepon'] ?? null,
                'alamat' => $validated['alamat'] ?? null,
            ]);
        }

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Informasi profil berhasil diperbarui.');
    }

    /**
     * Memperbarui kata sandi (password) akun
     */
    public function updatePassword(Request $request)
    {
        $validated = $request->validateWithBag('updatePassword', [
            'current_password' => ['required', 'current_password'],
            'password' => ['required', Password::defaults(), 'confirmed'],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'current_password.current_password' => 'Kata sandi saat ini tidak sesuai.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return redirect()
            ->route('profile.edit')
            ->with('success', 'Kata sandi akun berhasil diperbarui.');
    }
}