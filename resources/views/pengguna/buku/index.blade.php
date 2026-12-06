@extends('layouts.app')

@section('title', 'Buku-buku')

@section('content')
    <div class="head-row">
        <div>
            <h1 class="page-title">Buku-buku</h1>
            <p class="page-sub">Cari buku yang ingin Anda baca, lalu klik Pinjam.</p>
        </div>
    </div>

    <form method="GET" action="{{ route('pengguna.buku.index') }}" class="filter-form">
        <input type="search" name="q" class="input" style="width: auto; min-width: 260px;"
               value="{{ request('q') }}" placeholder="Cari judul atau penulis">

        <select name="kategori" class="select">
            <option value="">Semua kategori</option>
            @foreach (\App\Models\Buku::KATEGORI as $k)
                <option value="{{ $k }}" @selected(request('kategori') === $k)>{{ $k }}</option>
            @endforeach
        </select>

        <button type="submit" class="btn-navy"><i class="bi bi-search"></i> Cari</button>
        <a href="{{ route('pengguna.buku.index') }}" class="btn-soft">Reset</a>
    </form>

    @if ($buku->isEmpty())
        <section class="panel">
            <div class="empty">
                <i class="bi bi-book"></i>
                Buku tidak ditemukan.
            </div>
        </section>
    @else
        <div class="book-grid">
            @foreach ($buku as $b)
                <article class="book-card">
                    <div class="book-cover">
                        @if ($b->sampul)
                            <img src="{{ asset('uploads/'.$b->sampul) }}" alt="Sampul {{ $b->judul }}">
                        @else
                            <i class="bi bi-book"></i>
                        @endif
                    </div>

                    <div class="book-body">
                        <h3 class="book-title">{{ $b->judul }}</h3>
                        <p class="book-author">{{ $b->penulis }}</p>

                        <div class="book-meta">
                            <span class="badge-kategori">{{ $b->kategori }}</span>
                            @if ($b->stok > 0)
                                <span>Stok: {{ $b->stok }}</span>
                            @else
                                <span class="stok-habis">Stok habis</span>
                            @endif
                        </div>

                        @if ($b->stok > 0)
                            <button type="button" class="btn-navy"
                                    data-bs-toggle="modal" data-bs-target="#pinjamModal"
                                    data-id="{{ $b->id }}"
                                    data-judul="{{ $b->judul }}"
                                    data-penulis="{{ $b->penulis }}"
                                    data-stok="{{ $b->stok }}">
                                <i class="bi bi-bookmark-plus"></i> Pinjam
                            </button>
                        @else
                            <button type="button" class="btn-navy" disabled>Tidak tersedia</button>
                        @endif
                    </div>
                </article>
            @endforeach
        </div>

        {{ $buku->links('pagination::bootstrap-5') }}
    @endif

    {{-- Form peminjaman (muncul saat tombol Pinjam diklik) --}}
    <div class="modal fade" id="pinjamModal" tabindex="-1" aria-labelledby="pinjamModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content">
                <form action="{{ route('pengguna.peminjaman.store') }}" method="POST">
                    @csrf
                    <input type="hidden" name="buku_id" id="buku_id" value="{{ old('buku_id') }}">

                    <div class="modal-header">
                        <h5 class="modal-title" id="pinjamModalLabel">Form Peminjaman Buku</h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Tutup"></button>
                    </div>

                    <div class="modal-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0 ps-3">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <div class="book-info">
                            <strong id="modalJudul">-</strong>
                            <span id="modalPenulis">-</span> &middot; Stok: <span id="modalStok">-</span>
                        </div>

                        <div class="field">
                            <label for="tanggal_pinjam">Tanggal pinjam</label>
                            <input type="date" id="tanggal_pinjam" name="tanggal_pinjam" class="input"
                                   value="{{ old('tanggal_pinjam', now()->toDateString()) }}"
                                   min="{{ now()->toDateString() }}" required>
                        </div>

                        <div class="field">
                            <label for="lama_pinjam">Lama peminjaman</label>
                            <select id="lama_pinjam" name="lama_pinjam" class="select" required>
                                @foreach (\App\Models\Peminjaman::LAMA_PINJAM as $hari)
                                    <option value="{{ $hari }}" @selected((int) old('lama_pinjam', 7) === $hari)>{{ $hari }} hari</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="field mb-0">
                            <label for="catatan">Catatan (opsional)</label>
                            <textarea id="catatan" name="catatan" class="textarea" style="min-height: 80px;"
                                      placeholder="Contoh: untuk tugas sekolah">{{ old('catatan') }}</textarea>
                        </div>
                    </div>

                    <div class="modal-footer form-actions">
                        <button type="button" class="btn-soft" data-bs-dismiss="modal">Batal</button>
                        <button type="submit" class="btn-navy">Ajukan Peminjaman</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        (function () {
            const modalEl = document.getElementById('pinjamModal');
            if (!modalEl) return;

            // Isi form dengan data buku dari tombol Pinjam yang diklik
            function isi(tombol) {
                document.getElementById('buku_id').value = tombol.dataset.id;
                document.getElementById('modalJudul').textContent = tombol.dataset.judul;
                document.getElementById('modalPenulis').textContent = tombol.dataset.penulis;
                document.getElementById('modalStok').textContent = tombol.dataset.stok;
            }

            modalEl.addEventListener('show.bs.modal', function (event) {
                if (event.relatedTarget) isi(event.relatedTarget);
            });

            // Jika validasi gagal, buka kembali form agar pesan error terlihat
            @if ($errors->any() && old('buku_id'))
                const tombol = document.querySelector('[data-id="{{ (int) old('buku_id') }}"]');
                if (tombol) isi(tombol);
                new bootstrap.Modal(modalEl).show();
            @endif
        })();
    </script>
@endpush
