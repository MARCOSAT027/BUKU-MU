@extends('layouts.app')

@section('title', 'Transaksi Saya')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Transaksi Saya</h1>
            <p class="page-sub">Pantau status dan tanggapan admin untuk setiap transaksi.</p>
        </div>
        <a href="{{ route('pengguna.transaksi.create') }}" class="btn-navy">
            <i class="bi bi-plus-lg"></i> Buat Transaksi
        </a>
    </div>

    <section class="panel">
        @if ($data->isEmpty())
            <div class="empty">
                <i class="bi bi-inbox"></i>
                Belum ada transaksi. Klik "Buat Transaksi" untuk memulai.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Transaksi</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Tanggapan</th>
                            <th>Dikirim</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $t)
                            <tr>
                                <td><strong>{{ $t->transaksi }}</strong></td>
                                <td>{{ $t->kategori }}</td>
                                <td><span class="badge-status s-{{ $t->status }}">{{ ucfirst($t->status) }}</span></td>
                                <td>{{ $t->respon ? 'Sudah ada' : 'Belum ada' }}</td>
                                <td>{{ $t->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-end">
                                    <a href="{{ route('pengguna.transaksi.show', $t->id) }}" class="btn-soft btn-sm-pill">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection