@extends('layout.admin')

<!-- Page Heading -->
@section('title', 'Data Kategori - StationeryKu')

<!-- Page Content -->
@section('content')
<div class="container-fluid">
    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">Data Kategori</h1>
        <a href="{{ route('admin.kategori.create') }}" class="btn btn-primary btn-sm shadow-sm">
            <i class="fas fa-plus fa-sm text-white-50"></i> Tambah Kategori
        </a>
    </div>

    <!-- Alert Messages -->
    @include('admin._alert')

    <!-- Table -->
    <div class="card shadow mb-4">
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">Daftar Kategori Produk</h6>
        </div>
        <!-- Table Body -->
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered" width="100%" cellspacing="0">
                    <!-- Table Header -->
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Nama Kategori</th>
                            <th>Jumlah Produk</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <!-- Table Body -->
                    <tbody>
                        @forelse ($kategori as $item)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>{{ $item->nama_kategori }}</td>
                                <td>{{ $item->produk_count }}</td>
                                <td class="text-center text-nowrap">
                                    <a href="{{ route('admin.kategori.edit', $item) }}" class="btn btn-warning btn-sm mr-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <!-- Delete Form -->
                                    <form action="{{ route('admin.kategori.destroy', $item) }}" method="POST"
                                          class="d-inline"
                                          onsubmit="return confirm('Kategori ini punya {{ $item->produk_count }} produk. Semua produknya ikut terhapus. Lanjutkan?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm">
                                            <i class="fas fa-trash"></i> Hapus
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        <!-- Empty State -->
                        @empty
                            <tr>
                                <td colspan="4" class="text-center">Belum ada data kategori.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection