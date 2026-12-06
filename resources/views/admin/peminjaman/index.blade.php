@extends('layouts.app')

@section('title', 'Semua Peminjaman')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Semua Peminjaman</h1>
            <p class="page-sub">Pengajuan peminjaman masuk dari seluruh pengguna.</p>
        </div>
    </div>

    <section class="stat-grid">
        <div class="stat"><div class="label">Total</div><div class="value">{{ $ringkas['total'] }}</div></div>
        <div class="stat"><div class="label">Menunggu</div><div class="value">{{ $ringkas['menunggu'] }}</div></div>
        <div class="stat"><div class="label">Dipinjam</div><div class="value">{{ $ringkas['dipinjam'] }}</div></div>
        <div class="stat"><div class="label">Dikembalikan</div><div class="value">{{ $ringkas['dikembalikan'] }}</div></div>
    </section>

    <form method="GET" action="{{ route('admin.peminjaman.index') }}" class="filter-form">
        <select name="status" class="select">
            <option value="">Semua status</option>
            @foreach (\App\Models\Peminjaman::STATUS as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-navy"><i class="bi bi-funnel-fill"></i> Filter</button>
        <a href="{{ route('admin.peminjaman.index') }}" class="btn-soft">Reset</a>
    </form>

    <section class="panel">
        @if ($data->isEmpty())
            <div class="empty">
                <i class="bi bi-inbox"></i>
                Tidak ada peminjaman yang cocok.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Peminjam</th>
                            <th>Buku</th>
                            <th>Tanggal Pinjam</th>
                            <th>Batas Kembali</th>
                            <th>Status</th>
                            <th>Denda</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $p)
                            <tr>
                                <td>{{ $p->user->name }}</td>
                                <td><strong>{{ $p->buku->judul }}</strong></td>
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
                                <td class="text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('admin.peminjaman.show', $p->id) }}" class="btn-soft btn-sm-pill">Detail</a>
                                        <form action="{{ route('admin.peminjaman.destroy', $p->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus data peminjaman ini?')">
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
