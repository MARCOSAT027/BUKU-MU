@extends('layouts.app')

@section('title', 'Denda '.$user->name)

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Denda {{ $user->name }}</h1>
            <p class="page-sub">{{ $user->email }}</p>
        </div>
        <a href="{{ route('admin.denda.index') }}" class="btn-soft">
            <i class="bi bi-arrow-left"></i> Kembali
        </a>
    </div>

    <section class="panel">
        <div class="kv">
            <div class="k">Total belum lunas</div>
            <div class="v"><strong>{{ \App\Models\Peminjaman::rupiah($totalBelum) }}</strong></div>
        </div>

        @if ($adaDendaBelumLunas)
            <form action="{{ route('admin.denda.lunas-semua', $user->id) }}" method="POST"
                  onsubmit="return confirm('Tandai semua denda anggota ini sebagai lunas?')">
                @csrf
                @method('PUT')
                <button type="submit" class="btn-navy"><i class="bi bi-check2-all"></i> Lunaskan Semua</button>
            </form>
        @endif
    </section>

    <section class="panel">
        <h2>Rincian Denda</h2>

        @if ($data->isEmpty())
            <div class="empty">
                <i class="bi bi-inbox"></i>
                Anggota ini tidak memiliki denda.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Buku</th>
                            <th>Batas Kembali</th>
                            <th>Dikembalikan</th>
                            <th>Terlambat</th>
                            <th>Denda</th>
                            <th>Status</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $p)
                            <tr>
                                <td><strong>{{ $p->buku->judul }}</strong></td>
                                <td>{{ $p->tanggal_kembali->format('d M Y') }}</td>
                                <td>{{ $p->tanggal_dikembalikan?->format('d M Y') ?? '-' }}</td>
                                <td>{{ $p->hariTerlambat() }} hari</td>
                                <td>
                                    {{ \App\Models\Peminjaman::rupiah($p->status === 'dipinjam' ? $p->dendaBerjalan() : $p->denda) }}
                                    @if ($p->status === 'dipinjam')
                                        <small class="d-block">Perkiraan</small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge-status {{ $p->denda_lunas ? 's-dikembalikan' : 's-terlambat' }}">
                                        {{ $p->status === 'dipinjam' ? 'Berjalan' : ($p->denda_lunas ? 'Lunas' : 'Belum lunas') }}
                                    </span>
                                </td>
                                <td class="text-end">
                                    @if ($p->status === 'dikembalikan' && ! $p->denda_lunas)
                                        <div class="d-flex gap-2 justify-content-end">
                                            <form action="{{ route('admin.denda.lunas', $p->id) }}" method="POST"
                                                  onsubmit="return confirm('Tandai denda ini sebagai lunas?')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-navy btn-sm-pill">Lunas</button>
                                            </form>
                                            <form action="{{ route('admin.denda.bebaskan', $p->id) }}" method="POST"
                                                  onsubmit="return confirm('Bebaskan denda ini? Denda akan menjadi Rp 0.')">
                                                @csrf
                                                @method('PUT')
                                                <button type="submit" class="btn-soft btn-sm-pill">Bebaskan</button>
                                            </form>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </section>
@endsection
