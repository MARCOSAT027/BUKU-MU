@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Detail Transaksi</h1>
            <p class="page-sub">Dikirim {{ $transaksi->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('pengguna.transaksi.index') }}" class="btn-soft">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <section class="panel">
        <div class="kv">
            <div class="k">Status</div>
            <div class="v"><span class="badge-status s-{{ $transaksi->status }}">{{ ucfirst($transaksi->status) }}</span></div>
        </div>
        <div class="kv"><div class="k">Transaksi</div><div class="v">{{ $transaksi->transaksi }}</div></div>
        <div class="kv"><div class="k">Kategori</div><div class="v">{{ $transaksi->kategori }}</div></div>
        <div class="kv"><div class="k">Deskripsi</div><div class="v">{{ $transaksi->deskripsi }}</div></div>

        @if ($transaksi->foto)
            <div class="kv">
                <div class="k">Foto</div>
                <img src="{{ asset('uploads/'.$transaksi->foto) }}" alt="Foto transaksi" class="photo">
            </div>
        @endif
    </section>

    <section class="panel">
        <h2>Tanggapan Admin</h2>
        @if ($transaksi->respon)
            <div class="respon-box">{{ $transaksi->respon }}</div>
        @else
            <p class="mb-0" style="color: var(--muted);">Belum ada tanggapan dari admin.</p>
        @endif
    </section>

    @if ($transaksi->status === 'menunggu')
        <form action="{{ route('pengguna.transaksi.destroy', $transaksi->id) }}" method="POST"
              onsubmit="return confirm('Hapus transaksi ini?')">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn-delete"><i class="bi bi-trash-fill"></i> Hapus Transaksi</button>
        </form>
    @endif
@endsection