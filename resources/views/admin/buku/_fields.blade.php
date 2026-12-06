<div class="form-grid">
    <div class="field">
        <label for="judul">Judul</label>
        <input type="text" id="judul" name="judul" class="input"
               value="{{ old('judul', $buku?->judul) }}" placeholder="Contoh: Laskar Pelangi" required>
    </div>

    <div class="field">
        <label for="penulis">Penulis</label>
        <input type="text" id="penulis" name="penulis" class="input"
               value="{{ old('penulis', $buku?->penulis) }}" placeholder="Nama penulis" required>
    </div>

    <div class="field">
        <label for="penerbit">Penerbit (opsional)</label>
        <input type="text" id="penerbit" name="penerbit" class="input"
               value="{{ old('penerbit', $buku?->penerbit) }}" placeholder="Nama penerbit">
    </div>

    <div class="field">
        <label for="tahun_terbit">Tahun terbit (opsional)</label>
        <input type="number" id="tahun_terbit" name="tahun_terbit" class="input"
               value="{{ old('tahun_terbit', $buku?->tahun_terbit) }}" min="1000" max="{{ date('Y') }}" placeholder="Contoh: 2005">
    </div>

    <div class="field">
        <label for="kategori">Kategori</label>
        <select id="kategori" name="kategori" class="select" required>
            <option value="">Pilih kategori</option>
            @foreach (\App\Models\Buku::KATEGORI as $k)
                <option value="{{ $k }}" @selected(old('kategori', $buku?->kategori) === $k)>{{ $k }}</option>
            @endforeach
        </select>
    </div>

    <div class="field">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" class="input"
               value="{{ old('stok', $buku?->stok ?? 1) }}" min="0" required>
    </div>

    <div class="field full">
        <label for="deskripsi">Deskripsi (opsional)</label>
        <textarea id="deskripsi" name="deskripsi" class="textarea"
                  placeholder="Ringkasan isi buku">{{ old('deskripsi', $buku?->deskripsi) }}</textarea>
    </div>

    <div class="field full">
        <label for="sampul">Sampul (opsional, JPG/PNG maks. 2 MB)</label>
        @if ($buku?->sampul)
            <div class="mb-2">
                <img src="{{ asset('uploads/'.$buku->sampul) }}" alt="Sampul saat ini" class="thumb" style="width: 80px; height: 106px;">
                <small style="color: var(--muted);"> Sampul saat ini. Pilih file baru untuk menggantinya.</small>
            </div>
        @endif
        <input type="file" id="sampul" name="sampul" class="input" accept=".jpg,.jpeg,.png">
    </div>
</div>
