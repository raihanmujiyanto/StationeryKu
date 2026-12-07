<!-- Form Input Nama Kategori -->
<div class="form-group mb-4">
    <!-- label -->
    <label for="nama_kategori">Nama Kategori</label>
    <!-- input -->
    <input type="text" id="nama_kategori" name="nama_kategori"
           value="{{ old('nama_kategori', $kategori->nama_kategori) }}"
           class="form-control @error('nama_kategori') is-invalid @enderror"
           placeholder="Contoh: Alat Tulis">
    <!-- error message -->
    @error('nama_kategori')
        <!-- invalid feedback -->
        <div class="invalid-feedback">{{ $message }}</div>
    @enderror
</div>