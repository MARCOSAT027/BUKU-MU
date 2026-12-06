@extends('layouts.app')

@section('title', 'Tambah Buku')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Tambah Buku</h1>
            <p class="page-sub">Isi data buku yang akan ditampilkan di halaman pengguna.</p>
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

    <form action="{{ route('admin.buku.store') }}" method="POST" enctype="multipart/form-data" class="form-card">
        @csrf

        @include('admin.buku._fields', ['buku' => null])

        <div class="form-actions">
            <a href="{{ route('admin.buku.index') }}" class="btn-soft">Batal</a>
            <button type="submit" class="btn-navy">Simpan</button>
        </div>
    </form>
@endsection
