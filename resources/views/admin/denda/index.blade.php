@extends('layouts.app')

@section('title', 'Denda Anggota')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Denda Anggota</h1>
            <p class="page-sub">Anggota yang terlambat mengembalikan buku dan masih memiliki denda.</p>
        </div>
    </div>

    <section class="stat-grid">
        <div class="stat"><div class="label">Anggota Berdenda</div><div class="value">{{ $anggota->count() }}</div></div>
        <div class="stat"><div class="label">Belum Lunas</div><div class="value">{{ \App\Models\Peminjaman::rupiah($totalBelum) }}</div></div>
        <div class="stat"><div class="label">Sudah Lunas</div><div class="value">{{ \App\Models\Peminjaman::rupiah($totalLunas) }}</div></div>
        <div class="stat"><div class="label">Tarif per Hari</div><div class="value">{{ \App\Models\Peminjaman::rupiah(\App\Models\Peminjaman::TARIF_DENDA) }}</div></div>
    </section>

    <section class="panel">
        @if ($anggota->isEmpty())
            <div class="empty">
                <i class="bi bi-emoji-smile"></i>
                Tidak ada anggota yang memiliki denda belum lunas.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Anggota</th>
                            <th>Email</th>
                            <th>Jumlah Denda</th>
                            <th>Total Belum Lunas</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($anggota as $a)
                            <tr>
                                <td><strong>{{ $a->name }}</strong></td>
                                <td>{{ $a->email }}</td>
                                <td>{{ $a->jumlah }}</td>
                                <td>{{ \App\Models\Peminjaman::rupiah($a->total) }}</td>
                                <td class="text-end">
                                    <a href="{{ route('admin.denda.show', $a->id) }}" class="btn-soft btn-sm-pill">Kelola</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
