@extends('layouts.app')

@section('title', 'Edit Buku')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Edit Buku</h1>
            <p class="page-sub">Ubah data buku, lalu simpan.</p>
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

    <form action="{{ route('admin.buku.update', $buku->id) }}" method="POST" enctype="multipart/form-data" class="form-card">
        @csrf
        @method('PUT')

        @include('admin.buku._fields', ['buku' => $buku])

        <div class="form-actions">
            <a href="{{ route('admin.buku.index') }}" class="btn-soft">Batal</a>
            <button type="submit" class="btn-navy">Simpan Perubahan</button>
        </div>
    </form>
@endsection
