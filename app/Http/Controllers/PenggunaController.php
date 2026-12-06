<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PenggunaController extends Controller
{
    public function dashboard()
    {
        $id = session('user_id');

        $hitung = fn (?string $status = null) => Peminjaman::where('user_id', $id)
            ->when($status, fn ($q) => $q->where('status', $status))
            ->count();

        $ringkas = [
            'total'        => $hitung(),
            'menunggu'     => $hitung('menunggu'),
            'dipinjam'     => $hitung('dipinjam'),
            'dikembalikan' => $hitung('dikembalikan'),
        ];

        $terbaru = Peminjaman::with('buku')
            ->where('user_id', $id)
            ->latest()
            ->take(5)
            ->get();

        $dendaBelumLunas = Peminjaman::where('user_id', $id)
            ->where('status', 'dikembalikan')
            ->where('denda', '>', 0)
            ->where('denda_lunas', false)
            ->sum('denda');

        return view('dashboard', compact('ringkas', 'terbaru', 'dendaBelumLunas'));
    }

    public function index()
    {
        $data = Transaksi::where('user_id', session('user_id'))->latest()->get();

        return view('pengguna.transaksi.index', compact('data'));
    }

    public function create()
    {
        return view('pengguna.transaksi.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'transaksi' => 'required|string|max:255',
            'kategori'  => ['required', Rule::in(Transaksi::KATEGORI)],
            'deskripsi' => 'required|string',
            'foto'      => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $fotoName = null;

        if ($request->hasFile('foto')) {
            $file = $request->file('foto');
            $fotoName = time().'_'.Str::random(6).'.'.$file->extension();
            $file->move(public_path('uploads'), $fotoName);
        }

        Transaksi::create([
            'user_id'   => session('user_id'),
            'transaksi' => $request->transaksi,
            'kategori'  => $request->kategori,
            'deskripsi' => $request->deskripsi,
            'foto'      => $fotoName,
            'status'    => 'menunggu',
        ]);

        return redirect()->route('pengguna.transaksi.index')
            ->with('success', 'Transaksi berhasil dikirim!');
    }

    public function show($id)
    {
        $transaksi = Transaksi::where('user_id', session('user_id'))->findOrFail($id);

        return view('pengguna.transaksi.show', compact('transaksi'));
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::where('user_id', session('user_id'))->findOrFail($id);

        if ($transaksi->status !== 'menunggu') {
            return back()->with('error', 'Transaksi yang sudah diproses tidak bisa dihapus.');
        }

        $transaksi->hapusFoto();
        $transaksi->delete();

        return redirect()->route('pengguna.transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}
