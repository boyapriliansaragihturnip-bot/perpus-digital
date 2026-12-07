<?php

namespace Database\Seeders;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserRoleSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Buat 3 Role sesuai enum tabel roles ('admin', 'petugas', 'anggota')
        $roleAdmin = Role::firstOrCreate(['name_role' => 'admin']);
        $rolePetugas = Role::firstOrCreate(['name_role' => 'petugas']);
        $roleAnggota = Role::firstOrCreate(['name_role' => 'anggota']);

        // 2. Buat Akun Default Admin
        User::firstOrCreate(
            ['email' => 'admin@perpustakaan.test'],
            [
                'role_id' => $roleAdmin->id,
                'nama_lengkap' => 'Administrator Perpustakaan',
                'password' => Hash::make('password123'),
                'status' => 'active',
            ]
        );

        // 3. Buat Akun Default Petugas
        User::firstOrCreate(
            ['email' => 'petugas@perpustakaan.test'],
            [
                'role_id' => $rolePetugas->id,
                'nama_lengkap' => 'Budi Santoso (Petugas)',
                'password' => Hash::make('password123'),
                'status' => 'active',
            ]
        );

        // 4. Buat Akun Default Anggota + Profil di tabel members
        $userAnggota = User::firstOrCreate(
            ['email' => 'anggota@perpustakaan.test'],
            [
                'role_id' => $roleAnggota->id,
                'nama_lengkap' => 'Siti Aminah (Anggota)',
                'password' => Hash::make('password123'),
                'status' => 'active',
            ]
        );

        Member::firstOrCreate(
            ['user_id' => $userAnggota->id],
            [
                'no_kartu_anggota' => 'KRT-' . date('Ym') . '-001',
                'no_telepon' => '081234567890',
                'alamat' => 'Jl. Pendidikan No. 10, Metro, Lampung',
                'maksimal_peminjaman' => 3,
            ]
        );
    }
}