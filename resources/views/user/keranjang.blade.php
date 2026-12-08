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

            <div class="card shadow-sm">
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
        </div>
    </section>
@endsection