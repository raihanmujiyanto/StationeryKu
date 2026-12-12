@extends('layout.user')

<!-- Page Heading -->
@section('title', 'Akses Ditolak - StationeryKu')

<!-- Page Content -->
@section('content')
<!-- section -->
    <section class="py-5">
        <!-- section content -->
        <div class="container text-center my-5">
            <!-- 403 Error Message -->
            <h1 class="display-1 font-weight-bold text-danger">403</h1>
            <!-- Error Description -->
            <h3 class="mb-3">Akses Ditolak</h3>
            <!-- Error Message -->
            <p class="mb-4 text-muted">
                {{ $exception->getMessage() ?: 'Anda tidak memiliki izin untuk mengakses halaman ini.' }}
            </p>
            <a href="{{ route('user.beranda') }}" class="btn btn-primary">
                Kembali ke Beranda
            </a>
        </div>
    </section>
@endsection