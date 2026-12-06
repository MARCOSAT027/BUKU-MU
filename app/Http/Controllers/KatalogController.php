<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;

class KatalogController extends Controller
{
    // Halaman buku-buku untuk pengguna: cari + filter kategori
    public function index(Request $request)
    {
        $buku = Buku::query()
            ->cari($request->q)
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori', $request->kategori))
            ->orderBy('judul')
            ->paginate(12)
            ->withQueryString();

        return view('pengguna.buku.index', compact('buku'));
    }
}
