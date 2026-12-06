@extends('layouts.app')

@section('title', 'Semua Transaksi')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Semua Transaksi</h1>
            <p class="page-sub">Transaksi masuk dari seluruh pengguna.</p>
        </div>
    </div>

    <section class="stat-grid">
        <div class="stat"><div class="label">Total</div><div class="value">{{ $ringkas['total'] }}</div></div>
        <div class="stat"><div class="label">Menunggu</div><div class="value">{{ $ringkas['menunggu'] }}</div></div>
        <div class="stat"><div class="label">Diproses</div><div class="value">{{ $ringkas['diproses'] }}</div></div>
        <div class="stat"><div class="label">Selesai</div><div class="value">{{ $ringkas['selesai'] }}</div></div>
    </section>

    <form method="GET" action="{{ route('admin.transaksi.index') }}" class="filter-form">
        <select name="status" class="select">
            <option value="">Semua status</option>
            @foreach (\App\Models\Transaksi::STATUS as $s)
                <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
            @endforeach
        </select>

        <select name="kategori" class="select">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Transaksi::KATEGORI as $k)
                <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-navy"><i class="bi bi-funnel-fill"></i> Filter</button>
        <a href="{{ route('admin.transaksi.index') }}" class="btn-soft">Reset</a>
    </form>

    <section class="panel">
        @if ($data->isEmpty())
            <div class="empty">
                <i class="bi bi-inbox"></i>
                Tidak ada transaksi yang cocok.
            </div>
        @else
            <div class="table-responsive">
                <table class="table align-middle">
                    <thead>
                        <tr>
                            <th>Pengguna</th>
                            <th>Transaksi</th>
                            <th>Kategori</th>
                            <th>Status</th>
                            <th>Dikirim</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($data as $t)
                            <tr>
                                <td>{{ $t->user->name }}</td>
                                <td><strong>{{ $t->transaksi }}</strong></td>
                                <td>{{ $t->kategori }}</td>
                                <td><span class="badge-status s-{{ $t->status }}">{{ ucfirst($t->status) }}</span></td>
                                <td>{{ $t->created_at->format('d M Y, H:i') }}</td>
                                <td class="text-end">
                                    <div class="d-flex gap-2 justify-content-end">
                                        <a href="{{ route('admin.transaksi.show', $t->id) }}" class="btn-soft btn-sm-pill">Detail</a>
                                        <form action="{{ route('admin.transaksi.destroy', $t->id) }}" method="POST"
                                              onsubmit="return confirm('Hapus transaksi ini?')">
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