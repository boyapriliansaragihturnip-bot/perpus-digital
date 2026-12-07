<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MemberController extends Controller
{
    // Menampilkan daftar anggota perpustakaan
    public function index(Request $request)
    {
        $search = $request->input('search');

        $members = Member::with('user')
            ->when($search, function ($query, $search) {
                $query->where('no_kartu_anggota', 'like', "%{$search}%")
                      ->orWhere('no_telepon', 'like', "%{$search}%")
                      ->orWhereHas('user', function ($q) use ($search) {
                          $q->where('nama_lengkap', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                      });
            })
            ->latest()
            ->paginate(10);

        return view('members.index', compact('members', 'search'));
    }

    // Menampilkan form tambah anggota baru
    public function create()
    {
        // Generate nomor kartu anggota otomatis: KRT-YYYYMMDD-XXX
        $prefix = 'KRT-' . date('Ym') . '-';
        $lastMember = Member::withTrashed()
            ->where('no_kartu_anggota', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastMember ? ((int) substr($lastMember->no_kartu_anggota, -3)) + 1 : 1;
        $autoCardNumber = $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);

        return view('members.create', compact('autoCardNumber'));
    }

    // Menyimpan akun user + profil anggota sekaligus
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap' => 'required|string|max:100',
            'email' => 'required|email|max:100|unique:users,email',
            'password' => 'required|string|min:6',
            'status' => 'required|in:active,inactive,suspended',
            'no_kartu_anggota' => 'required|string|max:30|unique:members,no_kartu_anggota',
            'no_telepon' => 'nullable|string|max:20',
            'alamat' => 'nullable|string',
            'maksimal_peminjaman' => 'required|integer|min:1|max:20',
        ]);

        try {
            DB::transaction(function () use ($validated) {
                $roleAnggota = Role::where('name_role', 'anggota')->firstOrFail();

                $user = User::create([
                    'role_id' => $roleAnggota->id,
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email' => $validated['email'],
                    'password' => Hash::make($validated['password']),
                    'status' => $validated['status'],
                ]);

                Member::create([
                    'user_id' => $user->id,
                    'no_kartu_anggota' => $validated['no_kartu_anggota'],
                    'no_telepon' => $validated['no_telepon'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'maksimal_peminjaman' => $validated['maksimal_peminjaman'],
                ]);
            });

            return redirect()->route('members.index')->with('success', 'Data anggota berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal menyimpan data anggota: ' . $e->getMessage());
        }
    }

    // Menampilkan detail anggota beserta riwayat peminjamannya
    public function show(Member $member)
    {
        $member->load(['user', 'peminjaman.details.exemplar.book', 'peminjaman.pengembalian']);
        return view('members.show', compact('member'));
    }

    // Menampilkan form edit anggota
    public function edit(Member $member)
    {
        $member->load('user');
        return view('members.edit', compact('member'));
    }

    // Memperbarui data user dan profil anggota
    public function update(Request $request, Member $member)
    {
        $user = $member->user;

        $validated = $request->validate([
            'no_kartu_anggota' => ['required', 'string', 'max:50', 'unique:members,no_kartu_anggota,' . $member->id],
            'nama_lengkap' => ['required', 'string', 'max:150'],
            'email' => ['required', 'email', 'max:150', 'unique:users,email,' . ($user ? $user->id : 'NULL')],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'alamat' => ['nullable', 'string'],
            'maksimal_peminjaman' => ['required', 'integer', 'min:1', 'max:20'],
            'status' => ['required', 'in:active,inactive,suspended'],
        ]);

        try {
            DB::transaction(function () use ($validated, $member, $user) {
                if ($user) {
                    $user->update([
                        'nama_lengkap' => $validated['nama_lengkap'],
                        'email' => $validated['email'],
                        'status' => $validated['status'],
                    ]);
                }

                $member->update([
                    'no_kartu_anggota' => $validated['no_kartu_anggota'],
                    'no_telepon' => $validated['no_telepon'] ?? null,
                    'alamat' => $validated['alamat'] ?? null,
                    'maksimal_peminjaman' => $validated['maksimal_peminjaman'],
                ]);
            });

            return redirect()->route('members.index')->with('success', 'Data anggota berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()->withInput()->with('error', 'Gagal memperbarui data anggota: ' . $e->getMessage());
        }
    }

    // Menghapus data anggota dan menonaktifkan/soft delete akun user
    public function destroy(Member $member)
    {
        $hasActiveLoan = $member->peminjaman()->where('status', 'aktif')->exists();
        if ($hasActiveLoan) {
            return back()->with('error', 'Anggota masih memiliki peminjaman aktif dan tidak dapat dihapus.');
        }

        try {
            DB::transaction(function () use ($member) {
                $user = $member->user;
                $member->delete();
                if ($user) {
                    $user->delete();
                }
            });

            return redirect()->route('members.index')->with('success', 'Data anggota berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus data anggota: ' . $e->getMessage());
        }
    }
}