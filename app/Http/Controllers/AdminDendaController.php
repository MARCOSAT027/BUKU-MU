<?php

namespace App\Http\Controllers;

use App\Models\Peminjaman;
use App\Models\User;

class AdminDendaController extends Controller
{
    public function index()
    {
        $pinjamanDenda = Peminjaman::with('user')
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->where('status', 'dikembalikan')
                        ->where('denda', '>', 0)
                        ->where('denda_lunas', false);
                })->orWhere(function ($query) {
                    $query->where('status', 'dipinjam')
                        ->whereDate('tanggal_kembali', '<', today());
                });
            })
            ->get();

        $anggota = $pinjamanDenda
            ->groupBy('user_id')
            ->map(function ($pinjaman) {
                $user = $pinjaman->first()->user;

                return (object) [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'jumlah' => $pinjaman->count(),
                    'total' => $pinjaman->sum(fn ($item) => $item->status === 'dipinjam'
                        ? $item->dendaBerjalan()
                        : $item->denda),
                ];
            })
            ->sortByDesc('total')
            ->values();

        $totalBelum = (int) $pinjamanDenda->sum(fn ($item) => $item->status === 'dipinjam'
            ? $item->dendaBerjalan()
            : $item->denda);

        $totalLunas = (int) Peminjaman::where('status', 'dikembalikan')
            ->where('denda_lunas', true)
            ->sum('denda');

        return view('admin.denda.index', compact('anggota', 'totalBelum', 'totalLunas'));
    }

    public function show($userId)
    {
        $user = User::findOrFail($userId);

        $data = Peminjaman::with('buku')
            ->where('user_id', $user->id)
            ->where(function ($query) {
                $query->where(function ($query) {
                    $query->where('status', 'dikembalikan')
                        ->where('denda', '>', 0);
                })->orWhere(function ($query) {
                    $query->where('status', 'dipinjam')
                        ->whereDate('tanggal_kembali', '<', today());
                });
            })
            ->latest()
            ->get();

        $totalBelum = (int) $data
            ->filter(fn ($item) => $item->status === 'dipinjam' || ! $item->denda_lunas)
            ->sum(fn ($item) => $item->status === 'dipinjam'
                ? $item->dendaBerjalan()
                : $item->denda);
        $adaDendaBelumLunas = $data->contains(
            fn ($item) => $item->status === 'dikembalikan' && ! $item->denda_lunas
        );

        return view('admin.denda.show', compact('user', 'data', 'totalBelum', 'adaDendaBelumLunas'));
    }

    public function lunas($id)
    {
        $peminjaman = Peminjaman::where('status', 'dikembalikan')
            ->where('denda', '>', 0)
            ->findOrFail($id);

        $peminjaman->update(['denda_lunas' => true]);

        return back()->with('success', 'Denda ditandai lunas.');
    }

    public function lunasSemua($userId)
    {
        Peminjaman::where('user_id', $userId)
            ->where('status', 'dikembalikan')
            ->where('denda', '>', 0)
            ->where('denda_lunas', false)
            ->update(['denda_lunas' => true]);

        return back()->with('success', 'Semua denda anggota ditandai lunas.');
    }

    public function bebaskan($id)
    {
        $peminjaman = Peminjaman::where('status', 'dikembalikan')
            ->where('denda', '>', 0)
            ->where('denda_lunas', false)
            ->findOrFail($id);

        $peminjaman->update(['denda' => 0]);

        return back()->with('success', 'Denda dibebaskan.');
    }
}
