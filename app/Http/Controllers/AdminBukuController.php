<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AdminBukuController extends Controller
{
    public function index(Request $request)
    {
        $data = Buku::query()
            ->cari($request->q)
            ->when($request->filled('kategori'), fn ($q) => $q->where('kategori', $request->kategori))
            ->orderBy('judul')
            ->get();

        return view('admin.buku.index', compact('data'));
    }

    public function create()
    {
        return view('admin.buku.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate($this->aturan());

        $data['sampul'] = $this->simpanSampul($request);

        Buku::create($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil ditambahkan');
    }

    public function edit($id)
    {
        $buku = Buku::findOrFail($id);

        return view('admin.buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $buku = Buku::findOrFail($id);
        $data = $request->validate($this->aturan());

        if ($request->hasFile('sampul')) {
            $buku->hapusSampul();
            $data['sampul'] = $this->simpanSampul($request);
        } else {
            unset($data['sampul']); // sampul lama tetap dipakai
        }

        $buku->update($data);

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil diperbarui');
    }

    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);

        // Buku yang masih diajukan atau sedang dipinjam tidak boleh dihapus
        $masihAktif = $buku->peminjaman()
            ->whereIn('status', ['menunggu', 'dipinjam'])
            ->exists();

        if ($masihAktif) {
            return back()->with('error', 'Buku tidak bisa dihapus karena masih ada peminjaman yang menunggu atau sedang berjalan.');
        }

        $buku->hapusSampul();
        $buku->delete();

        return redirect()->route('admin.buku.index')
            ->with('success', 'Buku berhasil dihapus');
    }

    private function aturan(): array
    {
        return [
            'judul'        => 'required|string|max:255',
            'penulis'      => 'required|string|max:255',
            'penerbit'     => 'nullable|string|max:255',
            'tahun_terbit' => 'nullable|integer|min:1000|max:'.date('Y'),
            'kategori'     => ['required', Rule::in(Buku::KATEGORI)],
            'stok'         => 'required|integer|min:0',
            'deskripsi'    => 'nullable|string',
            'sampul'       => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    // Simpan file sampul ke public/uploads, kembalikan nama filenya
    private function simpanSampul(Request $request): ?string
    {
        if (! $request->hasFile('sampul')) {
            return null;
        }

        $file = $request->file('sampul');
        $nama = time().'_'.Str::random(6).'.'.$file->extension();
        $file->move(public_path('uploads'), $nama);

        return $nama;
    }
}
