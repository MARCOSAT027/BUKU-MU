<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class AdminPeminjamanController extends Controller
{
    public function index(Request $request)
    {
        $query = Peminjaman::with(['user', 'buku'])->latest();

        // Filter berdasarkan status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $data = $query->get();

        $ringkas = [
            'total'        => Peminjaman::count(),
            'menunggu'     => Peminjaman::where('status', 'menunggu')->count(),
            'dipinjam'     => Peminjaman::where('status', 'dipinjam')->count(),
            'dikembalikan' => Peminjaman::where('status', 'dikembalikan')->count(),
        ];

        return view('admin.peminjaman.index', compact('data', 'ringkas'));
    }

    public function show($id)
    {
        $peminjaman = Peminjaman::with(['user', 'buku'])->findOrFail($id);

        return view('admin.peminjaman.show', compact('peminjaman'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(Peminjaman::STATUS)],
            'respon' => 'nullable|string|max:1000',
        ]);

        $stokTersedia = DB::transaction(function () use ($id, $request) {
            $peminjaman = Peminjaman::whereKey($id)->lockForUpdate()->firstOrFail();
            $buku = Buku::whereKey($peminjaman->buku_id)->lockForUpdate()->firstOrFail();

            // Hanya status "dipinjam" yang menahan 1 stok buku
            $menahanLama = $peminjaman->status === 'dipinjam';
            $menahanBaru = $request->status === 'dipinjam';

            if (! $menahanLama && $menahanBaru) {
                $stokDikurangi = Buku::whereKey($buku->id)
                    ->where('stok', '>', 0)
                    ->decrement('stok');

                if ($stokDikurangi !== 1) {
                    return false;
                }
            } elseif ($menahanLama && ! $menahanBaru) {
                $buku->increment('stok');
            }

            $simpan = [
                'status' => $request->status,
                'respon' => $request->respon,
            ];

            if ($request->status === 'dikembalikan' && $peminjaman->status !== 'dikembalikan') {
                $hari = $peminjaman->tanggal_kembali->lt(today())
                    ? (int) $peminjaman->tanggal_kembali->diffInDays(today())
                    : 0;

                $simpan['tanggal_dikembalikan'] = today();
                $simpan['denda'] = $hari * Peminjaman::TARIF_DENDA;
                $simpan['denda_lunas'] = false;
            }

            if ($request->status !== 'dikembalikan' && $peminjaman->status === 'dikembalikan') {
                $simpan['tanggal_dikembalikan'] = null;
                $simpan['denda'] = 0;
                $simpan['denda_lunas'] = false;
            }

            $peminjaman->update($simpan);

            return true;
        });

        if (! $stokTersedia) {
            return back()->withInput()
                ->with('error', 'Stok buku habis, peminjaman tidak bisa disetujui.');
        }

        return redirect()->route('admin.peminjaman.show', $id)
            ->with('success', 'Peminjaman berhasil diperbarui');
    }

    public function destroy($id)
    {
        $peminjaman = Peminjaman::with('buku')->findOrFail($id);

        DB::transaction(function () use ($peminjaman) {
            // Jika masih dipinjam, kembalikan stok sebelum dihapus
            if ($peminjaman->status === 'dipinjam') {
                $peminjaman->buku->increment('stok');
            }

            $peminjaman->delete();
        });

        return redirect()->route('admin.peminjaman.index')
            ->with('success', 'Data peminjaman berhasil dihapus');
    }
}
