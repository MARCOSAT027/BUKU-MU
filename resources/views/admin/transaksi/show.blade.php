@extends('layouts.app')

@section('title', 'Detail Transaksi')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Detail Transaksi</h1>
            <p class="page-sub">Dikirim {{ $transaksi->created_at->format('d M Y, H:i') }}</p>
        </div>
        <a href="{{ route('admin.transaksi.index') }}" class="btn-soft">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <section class="panel">
        <div class="kv"><div class="k">Pengguna</div><div class="v">{{ $transaksi->user->name }} ({{ $transaksi->user->email }})</div></div>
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

        <form action="{{ route('admin.transaksi.update', $transaksi->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="field">
                <label for="status">Status</label>
                <select id="status" name="status" class="select" required>
                    @foreach (\App\Models\Transaksi::STATUS as $s)
                        <option value="{{ $s }}" @selected(old('status', $transaksi->status) === $s)>{{ ucfirst($s) }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field">
                <label for="respon">Tanggapan untuk pengguna</label>
                <textarea id="respon" name="respon" class="textarea"
                          placeholder="Tulis tanggapan (opsional)">{{ old('respon', $transaksi->respon) }}</textarea>
            </div>

            <button type="submit" class="btn-navy"><i class="bi bi-check-lg"></i> Simpan</button>
        </form>
    </section>

    <form action="{{ route('admin.transaksi.destroy', $transaksi->id) }}" method="POST"
          onsubmit="return confirm('Hapus transaksi ini?')">
        @csrf
        @method('DELETE')
        <button type="submit" class="btn-delete"><i class="bi bi-trash-fill"></i> Hapus Transaksi</button>
    </form>
@endsection