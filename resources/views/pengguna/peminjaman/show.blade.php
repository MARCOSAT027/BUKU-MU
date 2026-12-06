@extends('layouts.app')

@section('title', 'Detail Peminjaman')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Detail Peminjaman</h1>
            <p class="page-sub">Diajukan {{ $peminjaman->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('pengguna.peminjaman.index') }}" class="btn-soft">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <section class="panel">
        <div class="kv">
            <div class="k">Status</div>
            <div class="v">
                <span class="badge-status s-{{ $peminjaman->status }}">{{ ucfirst($peminjaman->status) }}</span>
                @if ($peminjaman->terlambat())
                    <span class="badge-status s-terlambat">Terlambat</span>
                @endif
            </div>
        </div>
        <div class="kv"><div class="k">Judul buku</div><div class="v">{{ $peminjaman->buku->judul }}</div></div>
        <div class="kv"><div class="k">Penulis</div><div class="v">{{ $peminjaman->buku->penulis }}</div></div>
        <div class="kv"><div class="k">Kategori</div><div class="v">{{ $peminjaman->buku->kategori }}</div></div>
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
                    @else
                        Tidak ada denda
                    @endif
                @elseif ($peminjaman->terlambat())
                    Perkiraan {{ \App\Models\Peminjaman::rupiah($peminjaman->dendaBerjalan()) }}
                    ({{ $peminjaman->hariTerlambat() }} hari terlambat, dan terus bertambah)
                @else
                    -
                @endif
                <br><small style="color: var(--muted);">
                    Tarif denda {{ \App\Models\Peminjaman::rupiah(\App\Models\Peminjaman::TARIF_DENDA) }} per hari keterlambatan.
                </small>
            </div>
        </div>
    </section>

    <section class="panel">
        <h2>Tanggapan Admin</h2>
        @if ($peminjaman->respon)
            <div class="respon-box">{{ $peminjaman->respon }}</div>
        @else
            <p class="mb-0" style="color: var(--muted);">Belum ada tanggapan dari admin.</p>
        @endif
    </section>

    @if ($peminjaman->status === 'menunggu')
        <form action="{{ route('pengguna.peminjaman.destroy', $peminjaman->id) }}" method="POST"
              onsubmit="return confirm('Batalkan pengajuan ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete"><i class="bi bi-trash-fill"></i> Batalkan Pengajuan</button>
        </form>
    @endif
@endsection
