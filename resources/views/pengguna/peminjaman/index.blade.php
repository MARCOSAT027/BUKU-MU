@extends('layouts.app')

@section('title', 'Peminjaman Saya')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Peminjaman Saya</h1>
            <p class="page-sub">Pantau status dan tanggapan admin untuk setiap peminjaman.</p>
        </div>
        <a href="{{ route('pengguna.buku.index') }}" class="btn-navy">
            <i class="bi bi-book"></i> Cari Buku
        </a>
    </div>

    @if ($dendaBelumLunas > 0)
        <div class="alert alert-warning">
            <i class="bi bi-exclamation-triangle-fill"></i>
            Anda memiliki denda keterlambatan yang belum lunas sebesar
            <strong>{{ \App\Models\Peminjaman::rupiah($dendaBelumLunas) }}</strong>.
            Silakan bayar ke admin sebelum meminjam buku lagi.
        </div>
    @endif

    <section class="panel">
        @if ($data->isEmpty())
            <div class="empty">
                <i class="bi bi-inbox"></i>
                Belum ada peminjaman. Buka halaman Buku-buku lalu klik "Pinjam".
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th>Tanggapan</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $p)
                            <tr>
                                <td>
                                    <strong>{{ $p->buku->judul }}</strong><br>
                                    <small>{{ $p->buku->penulis }}</small>
                                </td>
                                <td>{{ $p->tanggal_pinjam->format('d M Y') }}</td>
                                <td>{{ $p->tanggal_kembali->format('d M Y') }}</td>
                                <td>
                                    <span class="badge-status s-{{ $p->status }}">{{ ucfirst($p->status) }}</span>
                                    @if ($p->terlambat())
                                        <span class="badge-status s-terlambat">Terlambat</span>
                                    @endif
                                </td>
                                <td>
                                    @if ($p->status === 'dikembalikan' && $p->denda > 0)
                                        {{ \App\Models\Peminjaman::rupiah($p->denda) }}
                                        <span class="badge-status {{ $p->denda_lunas ? 's-dikembalikan' : 's-terlambat' }}">
                                            {{ $p->denda_lunas ? 'Lunas' : 'Belum lunas' }}
                                        </span>
                                    @elseif ($p->terlambat())
                                        <small>Perkiraan {{ \App\Models\Peminjaman::rupiah($p->dendaBerjalan()) }}</small>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $p->respon ? 'Sudah ada' : 'Belum ada' }}</td>
                                <td class="text-end">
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
