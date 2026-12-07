@extends('layout.admin')

@section('title', 'Tambah Produk - StationeryKu')

@section('content')
<div class="container-fluid">
    <h1 class="h3 mb-4 text-gray-800">Tambah Produk</h1>

    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Formulir Tambah Produk Baru</h6>
        </div>
        <div class="card-body">
            <form action="{{ route('admin.produk.store') }}" method="POST" enctype="multipart/form-data">
                @csrf

                @include('admin.produk._form')

                <div class="mt-3">
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Simpan
                    </button>
                    <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary">
                        Batal
                    </a>
                </div>
            </form>
                </div>
        </div>
    </div>
</div>
@endsection