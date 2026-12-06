@extends('layouts.app')

@section('title', 'Tambah Transaksi')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Tambah Transaksi</h1>
            <p class="page-sub">Isi data transaksi, lalu kirim ke admin.</p>
        </div>
    </div>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0 ps-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('pengguna.transaksi.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
        @csrf

        <div class="form-grid">
            <div class="field">
                <label for="transaksi">Transaksi</label>
                <input type="text" id="transaksi" name="transaksi" class="input"
                       value="{{ old('transaksi') }}" placeholder="Contoh: Pembelian buku" required>
            </div>

            <div class="field">
                <label for="kategori">Kategori</label>
                <select id="kategori" name="kategori" class="select" required>
                    <option value="">Pilih kategori</option>
                    @foreach (\App\Models\Transaksi::KATEGORI as $k)
                        <option value="{{ $k }}" @selected(old('kategori') === $k)>{{ $k }}</option>
                    @endforeach
                </select>
            </div>

            <div class="field full">
                <label for="deskripsi">Deskripsi</label>
                <textarea id="deskripsi" name="deskripsi" class="textarea"
                          placeholder="Jelaskan transaksi Anda" required>{{ old('deskripsi') }}</textarea>
            </div>

            <div class="field full">
                <label for="foto">Foto (opsional, JPG/PNG maks. 2 MB)</label>
                <input type="file" id="foto" name="foto" class="input" accept=".jpg,.jpeg,.png">
            </div>
        </div>

        <div class="form-actions">
            <a href="{{ route('pengguna.transaksi.index') }}" class="btn-soft">Batal</a>
            <button type="submit" class="btn-navy">Simpan</button>
        </div>
    </form>
@endsection