<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\Peminjaman;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PeminjamanController extends Controller
{
    public function index()
    {
        $data = Peminjaman::with('buku')
            ->where('user_id', session('user_id'))
            ->latest()
            ->get();

        $dendaBelumLunas = $data
            ->filter(fn ($peminjaman) => $peminjaman->punyaDendaBelumLunas())
            ->sum('denda');

        return view('pengguna.peminjaman.index', compact('data', 'dendaBelumLunas'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'buku_id'        => 'required|exists:buku,id',
            'tanggal_pinjam' => 'required|date|after_or_equal:today',
            'lama_pinjam'    => ['required', Rule::in(Peminjaman::LAMA_PINJAM)],
            'catatan'        => 'nullable|string|max:500',
        ]);

        $buku = Buku::findOrFail($data['buku_id']);

        if ($buku->stok < 1) {
            return back()->with('error', 'Maaf, stok buku "'.$buku->judul.'" sedang habis.');
        }

        $punyaDenda = Peminjaman::where('user_id', session('user_id'))
            ->where('status', 'dikembalikan')
            ->where('denda', '>', 0)
            ->where('denda_lunas', false)
            ->exists();

        if ($punyaDenda) {
            return back()->with('error', 'Anda masih memiliki denda yang belum dilunasi. Silakan bayar denda ke admin sebelum meminjam buku lagi.');
        }

        // Satu pengguna tidak boleh mengajukan buku yang sama jika masih aktif
        $masihAktif = Peminjaman::where('user_id', session('user_id'))
            ->where('buku_id', $buku->id)
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->exists();

        if ($masihAktif) {
            return back()->with('error', 'Anda masih memiliki peminjaman aktif untuk buku "'.$buku->judul.'".');
        }

        $mulai = Carbon::parse($data['tanggal_pinjam']);

        Peminjaman::create([
            'user_id'         => session('user_id'),
            'buku_id'         => $buku->id,
            'tanggal_pinjam'  => $mulai,
            'tanggal_kembali' => $mulai->copy()->addDays((int) $data['lama_pinjam']),
            'catatan'         => $data['catatan'] ?? null,
            'status'          => 'menunggu',
        ]);

        return redirect()->route('pengguna.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman berhasil dikirim! Tunggu persetujuan admin.');
    }

    public function show($id)
    {
        // hanya boleh melihat peminjaman milik sendiri
        $peminjaman = Peminjaman::with('buku')
            ->where('user_id', session('user_id'))
            ->findOrFail($id);

        return view('pengguna.peminjaman.show', compact('peminjaman'));
    }

    // Membatalkan pengajuan (hanya selama masih menunggu)
    public function destroy($id)
    {
        $peminjaman = Peminjaman::where('user_id', session('user_id'))->findOrFail($id);

        if ($peminjaman->status !== 'menunggu') {
            return back()->with('error', 'Pengajuan yang sudah diproses tidak bisa dibatalkan.');
        }

        $peminjaman->delete();

        return redirect()->route('pengguna.peminjaman.index')
            ->with('success', 'Pengajuan peminjaman dibatalkan.');
    }
}
