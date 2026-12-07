<!-- untuk script -->
@extends('layout.admin')

<!-- Title -->
@section('title', 'Data Produk - Admin StationeryKu')


<!-- Content -->
@section('content')
    <!-- Page Heading -->
    <h1 class="h3 mb-2 text-gray-800">Data Produk</h1>
    <!-- Alert Messages -->
    @include('admin._alert')

    <!-- Card -->
    <div class="d-flex justify-content-end mb-3">
            <a href="{{ route('admin.produk.create') }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> Tambah Produk
            </a>
        </div>
    </div>

    <!-- Card Body -->
    <div class="card-body">
        <!-- Search Form -->
        <form action="{{ route('admin.produk.index') }}" method="GET" class="form-inline mb-3">
            <!-- input search -->
            <input type="text" name="q" value="{{ request('q') }}"
                class="form-control form-control-sm mr-2"
                placeholder="Cari nama produk...">
                <!-- button search -->
            <button type="submit" class="btn btn-primary btn-sm">
                <i class="fas fa-search"></i> Cari
            </button>
            <!-- reset button -->
            @if (request('q'))

            <!-- button reset -->
            <a href="{{ route('admin.produk.index') }}" class="btn btn-secondary btn-sm ml-1">
            Reset
            </a>
            @endif
        </form>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-bordered" width="100%" cellspacing="0">
                    <thead>
                        <!-- Header Tabel -->
                        <tr>
                            <th>No</th>
                            <th>Kode</th>
                            <th>Nama Produk</th>
                            <th>Kategori</th>
                            <th>Harga</th>
                            <th>Stok</th>
                            <th>Status</th>
                            <th class="text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        <!-- Data Produk -->
                        @forelse ($produk as $item)
                            <tr>
                                <td>{{ $produk->firstItem() + $loop->index }}</td>
                                <td>{{ $item->kode_produk }}</td>
                                <td>{{ $item->nama }}</td>
                                <td>{{ $item->kategoriProduk->nama_kategori }}</td>
                                <td>Rp {{ number_format($item->harga, 0, ',', '.') }}</td>
                                <td>{{ $item->stok }}</td>
                                <td>
                                    @if ($item->stok > 0)
                                        <span class="badge badge-success">Tersedia</span>
                                    @else
                                        <span class="badge badge-danger">Habis</span>
                                    @endif
                                </td>
                                <!-- Buttons -->
                                <td class="text-center">
                                    <a href="{{ route('admin.produk.show', $item) }}" class="btn btn-info btn-sm mr-1">
                                        <i class="fas fa-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('admin.produk.edit', $item) }}" class="btn btn-warning btn-sm mr-1">
                                        <i class="fas fa-edit"></i> Edit
                                    </a>
                                    <form action="{{ route('admin.produk.destroy', $item) }}" method="POST"
                                        class="d-inline"
                                        onsubmit="return confirm('Hapus produk {{ $item->nama }}?')">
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
                                <td colspan="8" class="text-center">Belum ada data produk.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            <!-- Pagination -->
             <div class="mt-3">
                {{ $produk->links() }}
            </div>
        </div>
    </div>
@endsection