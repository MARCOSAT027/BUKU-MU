@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Selamat Datang</h1>
            <p class="page-sub">Halo, {{ session('user_name') }}. Berikut ringkasan peminjaman Anda.</p>
        </div>
        <a href="{{ route('pengguna.buku.index') }}" class="btn-navy">
            <i class="bi bi-book"></i> Cari Buku
        </a>
    </div>

    @if ($dendaBelumLunas > 0)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Anda memiliki denda belum lunas sebesar
            <strong>{{ \App\Models\Peminjaman::rupiah($dendaBelumLunas) }}</strong>.
            Bayar ke admin agar bisa meminjam buku lagi.
        </div>
    @endif

    <section class="stat-grid">
        <div class="stat"><div class="label">Total Peminjaman</div><div class="value">{{ $ringkas['total'] }}</div></div>
        <div class="stat"><div class="label">Menunggu</div><div class="value">{{ $ringkas['menunggu'] }}</div></div>
        <div class="stat"><div class="label">Sedang Dipinjam</div><div class="value">{{ $ringkas['dipinjam'] }}</div></div>
        <div class="stat"><div class="label">Dikembalikan</div><div class="value">{{ $ringkas['dikembalikan'] }}</div></div>
    </section>

    <section class="panel">
        <div class="panel-head">
            <h2>Peminjaman Terbaru</h2>
            <a href="{{ route('pengguna.peminjaman.index') }}" class="btn-soft btn-sm-pill">Lihat semua</a>
        </div>

        @if ($terbaru->isEmpty())
            <div class="empty">
                <i class="bi bi-inbox"></i>
                Belum ada peminjaman. Klik "Cari Buku" untuk memulai.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($terbaru as $p)
                            <tr>
                                <td><strong>{{ $p->buku->judul }}</strong></td>
                                <td>{{ $p->tanggal_kembali->format('d M Y') }}</td>
                                <td>
                                    <span class="badge-status s-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                                    @if ($p->terlambat())
                                        <span class="badge-status s-terlambat">Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('pengguna.peminjaman.show', $p->id) }}" class="btn-soft btn-sm-pill">Detail</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
