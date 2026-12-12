@extends('layout.user')

<!-- Title -->
@section('title', 'Home - StationeryKu')

<!-- Page Content -->
@section('content')
        <!-- Header -->
        <header class="bg-dark py-5">
            <div class="container px-4 px-lg-5 my-5">
                <div class="text-center text-white">
                    <h1 class="display-4 fw-bolder">StationeryKu - Semua Alat Tulis ada di sini</h1>
                    <p class="lead fw-normal text-white-50 mb-0">Butuh alat tulis? StationeryKu Ajah</p>
                </div>
            </div>
        </header>

        <!-- Section -->
        <section class="py-5">
            <div class="container px-4 px-lg-5 mt-5">
                <div class="row gx-4 gx-lg-5 row-cols-2 row-cols-md-3 row-cols-xl-4 justify-content-center">
                    @foreach ($produk as $product)
                    <!-- Product -->
                        <div class="col mb-5">
                            <!-- card product -->
                            <div class="card h-100">
                                <!-- Product image-->
                                <img class="card-img-top" 
                                src="{{ asset('storage/' . $product->gambar) }}" 
                                alt="{{ $product->nama }}"
                                style="height: 180px; object-fit: cover;" />
                                <!-- Product details-->
                                <div class="card-body p-4">
                                    <div class="text-center">
                                        <!-- Product name-->
                                        <h5 class="fw-bolder">{{ $product->nama }}</h5>
                                        <!-- Product price-->
                                        Rp {{ number_format($product->harga, 0, ',', '.') }}
                                    </div>
                                </div>
                                <!-- Product actions-->
                                <div class="card-footer p-4 pt-0 border-top-0 bg-transparent">
                                <div class="d-grid gap-2">
                                    <!-- Add to Cart Button -->
                                    <button type="button"
                                            class="btn btn-dark btn-sm"
                                            @click="$store.cart.add({
                                                id: {{ $product->id }},
                                                nama: @js($product->nama),
                                                harga: {{ (int) $product->harga }},
                                                gambar: @js($product->gambar ? asset('storage/' . $product->gambar) : 'https://dummyimage.com/450x300/dee2e6/6c757d.jpg&text=StationeryKu')
                                            })">
                                        <i class="bi bi-cart-plus me-1"></i> Tambah ke Keranjang
                                    </button>
                                </div>
                            </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

@endsection