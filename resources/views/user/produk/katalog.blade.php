@extends('layout.user')

<!-- Title -->
@section('title', 'Katalog Produk - StationeryKu')

<!-- Page Content -->
@section ('content')
<!-- Section -->
    <section class="py-5">
            <div class="container px-4 px-lg-5 mt-5">
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                
                <!-- Product Cards -->
                @forelse ($produk as $item)
                        <div class="col mb-5">
                            <!-- Product Image -->
                            <div class="card h-100">
                                <img class="card-img-top"
                                src="{{ $item->gambar_url }}"
                                alt="{{ $item->nama }}" />
                                <!-- Product Info -->
                                <div class="card-body p-4">
                                    <div class="text-center">
                                        <!-- Category Badge -->
                                        <span class="badge bg-secondary mb-2">{{ $item->kategoriProduk->nama_kategori }}</span>
                                        <h5 class="fw-bolder">{{ $item->nama }}</h5>
                                        Rp {{ number_format($item->harga, 0, ',', '.') }}
                                        <div class="mt-2">
                                            <!-- Stock Status -->
                                            @if ($item->stok > 0)
                                                <span class="badge bg-success">Tersedia ({{ $item->stok }})</span>
                                            @else
                                                <span class="badge bg-danger">Habis</span>
                                            @endif
                                        </div>
                                    </div>

                                    <!-- Add to Cart Button -->
                                    <div class="text-center mt-3">
                                        @if ($item->stok > 0)
                                        <button class="btn btn-dark" @click="$store.cart.add({
                                            id: {{ $item->id }},
                                            nama: @js($item->nama),
                                            harga: {{ (int) $item->harga }},
                                            gambar: @js($item->gambar_url)
                                        })">
                                            <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                                        </button>
                                        @else
                                        <button class="btn btn-secondary" disabled>
                                            <i class="bi bi-cart-x"></i> Habis
                                        </button>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                    <!-- empty state -->
                    @empty
                        <div class="col-12 text-center">
                            <p>Belum ada produk pada katalog.</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </section>

@endsection