<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Denda;
use App\Models\ExemplarBook;
use App\Models\Member;
use App\Models\Peminjaman;
use App\Models\Pengembalian;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    // Menampilkan halaman utama dashboard sesuai role
    public function index()
    {
        $user = Auth::user();
        $role = $user->role->name_role ?? '';

        // Jika role adalah anggota, arahkan ke portal anggota
        if ($role === 'anggota') {
            return redirect()->route('anggota.dashboard');
        }

        // Dashboard khusus Admin & Petugas
        $totalBuku = Book::count();
        $totalEksemplar = ExemplarBook::count();
        $totalAnggota = Member::count();
        $peminjamanAktif = Peminjaman::where('status', 'aktif')->count();
        $totalPengembalian = Pengembalian::count();

        $dendaBelumLunas = Denda::where('status_pembayaran', '!=', 'lunas')
            ->select(DB::raw('SUM(jumlah_denda - jumlah_dibayar) as sisa'))
            ->value('sisa') ?? 0;

        $recentPeminjaman = Peminjaman::with(['member.user', 'details'])
            ->latest()
            ->limit(8)
            ->get();

        return view('dashboard.index', compact(
            'totalBuku',
            'totalEksemplar',
            'totalAnggota',
            'peminjamanAktif',
            'totalPengembalian',
            'dendaBelumLunas',
            'recentPeminjaman'
        ));
    }
}