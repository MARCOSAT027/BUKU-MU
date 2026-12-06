<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AdminController extends Controller
{
    public function index(Request $request)
    {
        $query = Transaksi::with('user')->latest();

        // Filter berdasarkan status / kategori
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('kategori')) {
            $query->where('kategori', $request->kategori);
        }

        $data = $query->get();

        $ringkas = [
            'total'    => Transaksi::count(),
            'menunggu' => Transaksi::where('status', 'menunggu')->count(),
            'diproses' => Transaksi::where('status', 'diproses')->count(),
            'selesai'  => Transaksi::where('status', 'selesai')->count(),
        ];

        return view('admin.transaksi.index', compact('data', 'ringkas'));
    }

    public function show($id)
    {
        $transaksi = Transaksi::with('user')->findOrFail($id);

        return view('admin.transaksi.show', compact('transaksi'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => ['required', Rule::in(Transaksi::STATUS)],
            'respon' => 'nullable|string|max:1000',
        ]);

        $transaksi = Transaksi::findOrFail($id);
        $transaksi->update([
            'status' => $request->status,
            'respon' => $request->respon,
        ]);

        return redirect()->route('admin.transaksi.show', $id)
            ->with('success', 'Transaksi berhasil diperbarui');
    }

    public function destroy($id)
    {
        $transaksi = Transaksi::findOrFail($id);
        $transaksi->hapusFoto();
        $transaksi->delete();

        return redirect()->route('admin.transaksi.index')
            ->with('success', 'Transaksi berhasil dihapus');
    }
}