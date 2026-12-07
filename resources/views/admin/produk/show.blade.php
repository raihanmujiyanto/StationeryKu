@extends('layout.admin')

<!-- title -->
@section('title', 'Detail Produk - StationeryKu')

<!-- content -->
@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Detail Produk</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ $produk->nama }}</h6>
        </div>
        <div class="card-body">
            <img src="{{ $produk->gambar_url }}" alt="Gambar {{ $produk->nama }}"
     class="img-thumbnail mb-3" style="max-height: 220px;">
            <table class="table table-borderless" style="max-width: 560px;">
                <tr>
                    <th style="width: 180px;">Kode Produk</th>
                    <td>{{ $produk->kode_produk }}</td>
                </tr>
                <tr>
                    <th>Nama Produk</th>
                    <td>{{ $produk->nama }}</td>
                </tr>
                <tr>
                    <th>Kategori</th>
                    <td>{{ $produk->kategoriProduk->nama_kategori }}</td>
                </tr>
                <tr>
                    <th>Harga</th>
                    <td>Rp {{ number_format($produk->harga, 0, ',', '.') }}</td>
                </tr>
                <tr>
                    <th>Stok</th>
                    <td>{{ $produk->stok }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        @if ($produk->stok > 0)
                            <span class="badge badge-success">Tersedia</span>
                        @else
                            <span class="badge badge-danger">Habis</span>
                        @endif
                    </td>
                </tr>
            </table>

            <div class="mt-3">
                <a href="{{ route('admin.produk.edit', $produk) }}" class="btn btn-warning">
                    <i class="fas fa-edit"></i> Edit
                </a>
                <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
                    Kembali
                </a>
            </div>
        </div>
    </div>
</div>
@endsection