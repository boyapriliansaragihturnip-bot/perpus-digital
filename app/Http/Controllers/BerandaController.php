<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\Member;

class BerandaController extends Controller
{
    public function index()
    {
        $totalBuku = Book::count();
        $totalKategori = Category::count();
        $totalAnggota = Member::count();

        $featuredBooks = Book::with(['categories', 'authors'])
            ->latest()
            ->take(6)
            ->get();

        return view('home', compact(
            'totalBuku',
            'totalKategori',
            'totalAnggota',
            'featuredBooks'
        ));
    }
}