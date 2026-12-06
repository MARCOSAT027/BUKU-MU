@extends('layouts.app')

@section('title', 'Kelola Buku')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Kelola Buku</h1>
            <p class="page-sub">Tambah, ubah, dan hapus data buku perpustakaan.</p>
        </div>
        <a href="{{ route('admin.buku.create') }}" class="btn-navy">
            <i class="bi bi-plus-lg"></i> Tambah Buku
        </a>
    </div>

    <form method="GET" action="{{ route('admin.buku.index') }}" class="filter-form">
        <input type="search" name="q" class="input" style="width: auto; min-width: 260px;"
               value="{{ request('q') }}" placeholder="Cari judul atau penulis">

        <select name="kategori" class="select">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Buku::KATEGORI as $k)
                <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-navy"><i class="bi bi-funnel-fill"></i> Filter</button>
        <a href="{{ route('admin.buku.index') }}" class="btn-soft">Reset</a>
    </form>

    <section class="panel">
        @if ($data->isEmpty())
            <div class="empty">
                <i class="bi bi-book"></i>
                Belum ada buku. Klik "Tambah Buku" untuk memulai.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Sampul</th>
                            <th>Judul</th>
                            <th>Penulis</th>
                            <th>Kategori</th>
                            <th>Stok</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $b)
                            <tr>
                                <td>
                                    @if ($b->sampul)
                                        <img src="{{ asset('uploads/'.$b->sampul) }}" alt="Sampul" class="thumb">
                                    @else
                                        <i class="bi bi-book" style="font-size: 1.6rem;"></i>
                                    @endif
                                </td>
                                <td><strong>{{ $b->judul }}</strong></td>
                                <td>{{ $b->penulis }}</td>
                                <td>{{ $b->kategori }}</td>
                                <td>{{ $b->stok }}</td>
                                <td class="text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('admin.buku.edit', $b->id) }}" class="btn-soft btn-sm-pill">Edit</a>
                                        <form action="{{ route('admin.buku.destroy', $b->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn-delete btn-sm-pill" title="Hapus">
                                                <i class="bi bi-trash-fill"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
