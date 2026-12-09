<?php

namespace App\Http\Controllers;

use App\Models\Member;
use App\Models\Role;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Validation\Rule;

class MemberController extends Controller
{
    public function index(Request $request)
    {
        $search = trim((string) $request->input('search', ''));

        $members = Member::with('user')
            ->when($search !== '', function ($query) use ($search) {
                $keyword = mb_strtolower($search);
                $query->where(function ($q) use ($keyword) {
                    $q->whereRaw('LOWER(no_kartu_anggota) LIKE ?', ["%{$keyword}%"])
                      ->orWhereRaw('LOWER(COALESCE(no_telepon, "")) LIKE ?', ["%{$keyword}%"])
                      ->orWhereHas('user', function ($uq) use ($keyword) {
                          $uq->whereRaw('LOWER(nama_lengkap) LIKE ?', ["%{$keyword}%"])
                             ->orWhereRaw('LOWER(email) LIKE ?', ["%{$keyword}%"]);
                      });
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('members.index', compact('members', 'search'));
    }

    public function create()
    {
        $autoCardNumber = $this->generateCardNumber();

        return view('members.create', compact('autoCardNumber'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'        => ['required', 'string', 'max:100'],
            'no_telepon'          => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'alamat'              => ['required', 'string', 'max:500'],
            'email'               => ['required', 'string', 'email', 'max:100', Rule::unique('users', 'email')],
            'password'            => ['required', 'string', 'min:6'],
            'maksimal_peminjaman' => ['required', 'integer', 'min:1', 'max:20'],
            'status'              => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ], [
            'nama_lengkap.required'        => 'Nama lengkap anggota wajib diisi.',
            'nama_lengkap.max'             => 'Nama lengkap maksimal 100 karakter.',
            'no_telepon.required'          => 'No. telepon / WhatsApp wajib diisi.',
            'no_telepon.max'               => 'No. telepon maksimal 20 karakter.',
            'no_telepon.regex'             => 'Format no. telepon hanya boleh berisi angka.',
            'alamat.required'              => 'Alamat lengkap wajib diisi.',
            'alamat.max'                   => 'Alamat lengkap maksimal 500 karakter.',
            'email.required'               => 'Alamat email wajib diisi.',
            'email.email'                  => 'Format alamat email tidak valid.',
            'email.max'                    => 'Alamat email maksimal 100 karakter.',
            'email.unique'                 => 'Alamat email ini sudah terdaftar pada akun lain.',
            'password.required'            => 'Password awal wajib diisi.',
            'password.min'                 => 'Password minimal harus terdiri dari 6 karakter.',
            'maksimal_peminjaman.required' => 'Maksimal peminjaman wajib diisi.',
            'maksimal_peminjaman.integer'  => 'Maksimal peminjaman harus berupa angka.',
            'maksimal_peminjaman.min'      => 'Maksimal peminjaman minimal 1 buku.',
            'maksimal_peminjaman.max'      => 'Maksimal peminjaman maksimal 20 buku.',
            'status.required'              => 'Status akun wajib dipilih.',
            'status.in'                    => 'Status akun yang dipilih tidak valid.',
        ]);

        $roleAnggota = Role::where('name_role', 'anggota')->firstOrFail();

        try {
            DB::transaction(function () use ($validated, $roleAnggota) {
                $noKartuOtomatis = $this->generateCardNumber();

                $userData = [
                    'role_id'      => $roleAnggota->id,
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email'        => strtolower($validated['email']),
                    'password'     => Hash::make($validated['password']),
                ];

                if (Schema::hasColumn('users', 'status')) {
                    $userData['status'] = $validated['status'];
                }

                $user = User::create($userData);

                $memberData = [
                    'user_id'             => $user->id,
                    'no_kartu_anggota'    => $noKartuOtomatis,
                    'no_telepon'          => $validated['no_telepon'],
                    'alamat'              => $validated['alamat'],
                    'maksimal_peminjaman' => $validated['maksimal_peminjaman'],
                ];

                if (Schema::hasColumn('members', 'tanggal_daftar')) {
                    $memberData['tanggal_daftar'] = now()->toDateString();
                }

                if (Schema::hasColumn('members', 'status')) {
                    $memberData['status'] = $validated['status'];
                }

                Member::create($memberData);
            });

            return redirect()
                ->route('members.index')
                ->with('success', 'Data anggota baru berhasil ditambahkan.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal menambahkan anggota: ' . $e->getMessage());
        }
    }

    public function show(Member $member)
    {
        $member->load(['user', 'peminjaman.details.exemplar.book']);

        return view('members.show', compact('member'));
    }

    public function edit(Member $member)
    {
        $member->load('user');

        return view('members.edit', compact('member'));
    }

    public function update(Request $request, Member $member)
    {
        $member->load('user');
        $user = $member->user;

        $validated = $request->validate([
            'nama_lengkap'        => ['required', 'string', 'max:100'],
            'no_telepon'          => ['required', 'string', 'max:20', 'regex:/^[0-9+\-\s()]+$/'],
            'alamat'              => ['required', 'string', 'max:500'],
            'email'               => [
                'required',
                'string',
                'email',
                'max:100',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password'            => ['nullable', 'string', 'min:6'],
            'maksimal_peminjaman' => ['required', 'integer', 'min:1', 'max:20'],
            'status'              => ['required', Rule::in(['active', 'inactive', 'suspended'])],
        ], [
            'nama_lengkap.required'        => 'Nama lengkap anggota wajib diisi.',
            'nama_lengkap.max'             => 'Nama lengkap maksimal 100 karakter.',
            'no_telepon.required'          => 'No. telepon / WhatsApp wajib diisi.',
            'no_telepon.max'               => 'No. telepon maksimal 20 karakter.',
            'no_telepon.regex'             => 'Format no. telepon hanya boleh berisi angka.',
            'alamat.required'              => 'Alamat lengkap wajib diisi.',
            'alamat.max'                   => 'Alamat lengkap maksimal 500 karakter.',
            'email.required'               => 'Alamat email wajib diisi.',
            'email.email'                  => 'Format alamat email tidak valid.',
            'email.max'                    => 'Alamat email maksimal 100 karakter.',
            'email.unique'                 => 'Alamat email ini sudah terdaftar pada akun lain.',
            'password.min'                 => 'Password baru minimal harus terdiri dari 6 karakter.',
            'maksimal_peminjaman.required' => 'Maksimal peminjaman wajib diisi.',
            'maksimal_peminjaman.integer'  => 'Maksimal peminjaman harus berupa angka.',
            'maksimal_peminjaman.min'      => 'Maksimal peminjaman minimal 1 buku.',
            'maksimal_peminjaman.max'      => 'Maksimal peminjaman maksimal 20 buku.',
            'status.required'              => 'Status akun wajib dipilih.',
            'status.in'                    => 'Status akun yang dipilih tidak valid.',
        ]);

        try {
            DB::transaction(function () use ($validated, $user, $member) {
                $userData = [
                    'nama_lengkap' => $validated['nama_lengkap'],
                    'email'        => strtolower($validated['email']),
                ];

                if (!empty($validated['password'])) {
                    $userData['password'] = Hash::make($validated['password']);
                }

                if (Schema::hasColumn('users', 'status')) {
                    $userData['status'] = $validated['status'];
                }

                $user->update($userData);

                $memberData = [
                    'no_telepon'          => $validated['no_telepon'],
                    'alamat'              => $validated['alamat'],
                    'maksimal_peminjaman' => $validated['maksimal_peminjaman'],
                ];

                if (Schema::hasColumn('members', 'status')) {
                    $memberData['status'] = $validated['status'];
                }

                $member->update($memberData);
            });

            return redirect()
                ->route('members.index')
                ->with('success', 'Data anggota berhasil diperbarui.');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Gagal memperbarui data anggota: ' . $e->getMessage());
        }
    }

    public function destroy(Member $member)
    {
        try {
            DB::transaction(function () use ($member) {
                if ($member->user) {
                    $member->user->delete();
                }
                $member->delete();
            });

            return redirect()
                ->route('members.index')
                ->with('success', 'Data anggota berhasil dihapus.');
        } catch (\Exception $e) {
            return back()->with('error', 'Gagal menghapus anggota: ' . $e->getMessage());
        }
    }

    private function generateCardNumber(): string
    {
        $prefix = 'KRT-' . date('Ym') . '-';

        $lastMember = Member::withTrashed()
            ->where('no_kartu_anggota', 'like', $prefix . '%')
            ->orderByDesc('id')
            ->first();

        $nextNumber = $lastMember
            ? ((int) substr($lastMember->no_kartu_anggota, -3)) + 1
            : 1;

        return $prefix . str_pad($nextNumber, 3, '0', STR_PAD_LEFT);
    }
}