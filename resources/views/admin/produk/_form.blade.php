<!-- Form Input -->
<div class="row">
    <!-- Kode Produk -->
    <div class="col-md-6 mb-3">
        <label for="kode_produk">Kode Produk</label>
        <input type="text" id="kode_produk" name="kode_produk"
               value="{{ old('kode_produk', $produk->kode_produk) }}"
               class="form-control @error('kode_produk') is-invalid @enderror"
               placeholder="Contoh: ATK-020">
        <!-- fungsi untuk menampilkan pesan error -->
        @error('kode_produk')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Kategori Produk -->
    <div class="col-md-6 mb-3">
        <!-- fungsi untuk menampilkan pesan error -->
        <label for="kategori_produk_id">Kategori</label>
        <select id="kategori_produk_id" name="kategori_produk_id"
                class="form-control @error('kategori_produk_id') is-invalid @enderror">
            <option value="">-- Pilih Kategori --</option>
            <!-- fungsi untuk menampilkan pesan error -->
            @foreach ($kategori as $item)
                <option value="{{ $item->id }}"
                    @selected(old('kategori_produk_id', $produk->kategori_produk_id) == $item->id)>
                    {{ $item->nama_kategori }}
                </option>
            @endforeach
        </select>
        @error('kategori_produk_id')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-12 mb-3">
        <label for="nama">Nama Produk</label>
        <input type="text" id="nama" name="nama"
               value="{{ old('nama', $produk->nama) }}"
               class="form-control @error('nama') is-invalid @enderror"
               placeholder="Contoh: Pulpen Gel Hitam 0.5mm">
        @error('nama')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="harga">Harga (Rp)</label>
        <input type="number" id="harga" name="harga" min="0"
               value="{{ old('harga', $produk->harga) }}"
               class="form-control @error('harga') is-invalid @enderror"
               placeholder="Contoh: 15000">
        @error('harga')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <div class="col-md-6 mb-3">
        <label for="stok">Stok</label>
        <input type="number" id="stok" name="stok" min="0"
               value="{{ old('stok', $produk->stok) }}"
               class="form-control @error('stok') is-invalid @enderror"
               placeholder="Contoh: 10">
        @error('stok')
            <div class="invalid-feedback">{{ $message }}</div>
        @enderror
    </div>

    <!-- Gambar Produk -->
    <div class="col-md-12 mb-3">
        <label for="gambar">Gambar Produk (opsional, JPG/PNG maks 2 MB)</label>
        <input type="file" id="gambar" name="gambar" accept="image/png,image/jpeg"
               class="form-control-file @error('gambar') is-invalid @enderror">
        @error('gambar')
            <div class="invalid-feedback d-block">{{ $message }}</div>
        @enderror

        @if ($produk->exists)
            <div class="mt-2">
                <img src="{{ $produk->gambar_url }}" alt="Gambar {{ $produk->nama }}"
                     class="img-thumbnail" style="max-height: 120px;">
            </div>
        @endif
    </div>
</div>