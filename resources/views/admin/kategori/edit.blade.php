@extends('layout.admin')

<!-- Page Heading -->
@section('title', 'Edit Kategori - StationeryKu')

<!-- Page Content -->
@section('content')
<!-- Container -->
<div class="container-fluid">
    <!-- Page Heading -->
    <h1 class="h3 mb-4 text-gray-800">Edit Kategori</h1>

    <!-- Form -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Perbarui Nama Kategori</h6>
        </div>
        <!-- Form Body -->
        <div class="card-body">
            <!-- Form -->
            <form action="{{ route('admin.kategori.update', $kategori) }}" method="POST">
                @csrf
                @method('PUT')

                @include('admin.kategori._form')

                <!-- Submit Button -->
                <button type="submit" class="btn btn-primary">
                    <i class="fas fa-save"></i> Simpan Perubahan
                </button>
                <!-- Cancel Button -->
                <a href="{{ route('admin.kategori.index') }}" class="btn btn-secondary">
                    Batal
                </a>
            </form>
        </div>
    </div>
</div>
@endsection