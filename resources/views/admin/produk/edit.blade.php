@extends('layout.admin')

@section('title', 'Edit Produk - StationeryKu')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Edit Produk</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Perbarui Data Produk</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.produk.update', $produk) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                @include('admin.produk._form')

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan Perubahan
                    </button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
    </div>
</div>
@endsection