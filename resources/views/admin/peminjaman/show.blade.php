@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Detail Peminjaman</h1>
            <p class="page-sub">Diajukan {{ $peminjaman->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('admin.peminjaman.index') }}" class="btn-soft">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <section class="panel">
        <div class="kv"><div class="k">Peminjam</div><div class="v">{{ $peminjaman->user->name }} ({{ $peminjaman->user->email }})</div></div>
        <div class="kv"><div class="k">Judul buku</div><div class="v">{{ $peminjaman->buku->judul }}</div></div>
        <div class="kv"><div class="k">Penulis</div><div class="v">{{ $peminjaman->buku->penulis }}</div></div>
        <div class="kv"><div class="k">Stok tersedia</div><div class="v">{{ $peminjaman->buku->stok }}</div></div>
        <div class="kv"><div class="k">Tanggal pinjam</div><div class="v">{{ $peminjaman->tanggal_pinjam->format('d M Y') }}</div></div>
        <div class="kv"><div class="k">Batas kembali</div><div class="v">{{ $peminjaman->tanggal_kembali->format('d M Y') }}</div></div>
        <div class="kv"><div class="k">Catatan</div><div class="v">{{ $peminjaman->catatan ?: '-' }}</div></div>
        <div class="kv"><div class="k">Tanggal dikembalikan</div><div class="v">{{ $peminjaman->tanggal_dikembalikan?->format('d M Y') ?? '-' }}</div></div>
        <div class="kv">
            <div class="k">Denda</div>
            <div class="v">
                @if ($peminjaman->status === 'dikembalikan')
                    @if ($peminjaman->denda > 0)
                        {{ \App\Models\Peminjaman::rupiah($peminjaman->denda) }}
                        ({{ $peminjaman->hariTerlambat() }} hari terlambat)
                        <span class="badge-status {{ $peminjaman->denda_lunas ? 's-dikembalikan' : 's-terlambat' }}">
                            {{ $peminjaman->denda_lunas ? 'Lunas' : 'Belum lunas' }}
                        </span>
                        <a href="{{ route('admin.denda.show', $peminjaman->user_id) }}" class="btn-soft btn-sm-pill">Kelola denda anggota</a>
                    @else
                        Tidak ada denda
                    @endif
                @elseif ($peminjaman->terlambat())
                    Perkiraan {{ \App\Models\Peminjaman::rupiah($peminjaman->dendaBerjalan()) }}
                    ({{ $peminjaman->hariTerlambat() }} hari terlambat)
                @else
                    -
                @endif
            </div>
        </div>
        <div class="kv">
            <div class="k">Status saat ini</div>
            <div class="v">
                <span class="badge-status s-{{ $peminjaman->status }}">{{ ucfirst($peminjaman->status) }}</span>
                @if ($peminjaman->terlambat())
                    <span class="badge-status s-terlambat">Terlambat</span>
                @endif
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Update Status dan Tanggapan</h2>

        @if ($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0 ps-3">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('admin.peminjaman.update', $peminjaman->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" class="select" required>
                    @foreach (\App\Models\Peminjaman::STATUS as $s)
                        <option value="{{ $s }}" @selected(old('status', $peminjaman->status) === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
                <small style="color: var(--muted);">
                    Status Dipinjam mengurangi stok buku 1. Dikembalikan atau Ditolak mengembalikan stoknya.
                    Saat status diubah ke Dikembalikan, denda dihitung otomatis
                    ({{ \App\Models\Peminjaman::rupiah(\App\Models\Peminjaman::TARIF_DENDA) }} per hari terlambat).
                </small>
            </div>

            <div class="field">
                <label for="respon">Tanggapan untuk pengguna</label>
                <textarea id="respon" name="respon" class="textarea"
                          placeholder="Tulis tanggapan (opsional)">{{ old('respon', $peminjaman->respon) }}</textarea>
            </div>

            <button type="submit" class="btn-navy"><i class="bi bi-check-lg"></i> Simpan</button>
        </form>
    </section>

    <form action="{{ route('admin.peminjaman.destroy', $peminjaman->id) }}" method="POST"
          onsubmit="return confirm('Hapus data peminjaman ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-delete"><i class="bi bi-trash-fill"></i> Hapus Peminjaman</button>
    </form>
@endsection
