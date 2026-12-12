@extends('layout.user')

@section('title', 'Keranjang Saya - StationeryKu')

@section('content')
    <section class="py-5">
        <div class="container px-4 px-lg-5 my-5">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="fw-bolder mb-0">Keranjang Saya</h2>
                <a href="{{ route('user.katalog') }}" class="btn btn-outline-dark btn-sm">
                    Lanjut Belanja
                </a>
            </div>

            <!-- Cart Content -->
            <div class="card shadow-sm"
            x-show="$store.cart.items.length === 0"
            style="display: none;">
                <!-- Cart Empty State -->
                <div class="card-body text-center py-5">
                    <i class="bi bi-cart3 display-4 text-muted"></i>
                    <h5 class="mt-3">Halo, {{ Auth::user()->name }}!</h5>
                    <p class="text-muted mb-4">
                        Keranjang belanja Anda masih kosong. Pilih alat tulis favorit Anda di katalog StationeryKu.
                    </p>
                    <a href="{{ route('user.katalog') }}" class="btn btn-dark">
                        Lihat Katalog Produk
                    </a>
                </div>
            </div>

            <!-- cart items -->
             <div class="card shadow-sm mt-4" 
             x-show="$store.cart.items.length > 0" 
             style="display: none;">
                <div class="card-body">
                    <h5 class="card-title">Daftar Produk di Keranjang</h5>
                    <ul class="list-group list-group-flush">
                        <template x-for="item in $store.cart.items" :key="item.id">
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div class="d-flex align-items-center">
                                    <img :src="item.gambar" alt="" class="img-thumbnail me-3" style="width: 60px; height: 60px; object-fit: cover;">
                                    <div>
                                        <h6 x-text="item.nama"></h6>
                                        <small class="text-muted">Rp <span x-text="item.harga.toLocaleString('id-ID')"></span></small>
                                    </div>
                                </div>
                                <button type="button" class="btn btn-danger btn-sm" @click="$store.cart.remove(item.id)">
                                    Hapus
                                </button>
                            </li>
                        </template>
                    </ul>
                </div>
        </div>
    </section>
@endsection