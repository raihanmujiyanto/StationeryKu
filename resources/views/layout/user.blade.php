<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8" />
        <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
        <meta name="description" content="" />
        <meta name="author" content="" />
        <!-- Title -->
        <title>@yield('title', 'StationeryKu')</title>
        <!-- Favicon-->
        <link rel="icon" type="image/x-icon" href="{{ asset('assetsUser/assets/favicon.ico') }}" />
        <!-- Bootstrap icons-->
        <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.5.0/font/bootstrap-icons.css" rel="stylesheet" />
        <!-- Core theme CSS (includes Bootstrap)-->
        <link href="{{ asset('assetsUser/css/styles.css') }}" rel="stylesheet" />

        <!-- Custom styles -->
        @stack('styles')
    </head>

    <body>
        <!-- Navigation -->
        @include('layout.navbar')

        <!-- Page Content -->
        @yield('content')

        <!-- Footer-->
        <footer class="py-5 bg-dark">
            <div class="container"><p class="m-0 text-center text-white">Copyright &copy; StationeryKu 2026</p></div>
        </footer>
        <!-- Bootstrap core JS-->
        <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
        <!-- Core theme JS-->
        <script src="{{ asset ('assetsUser/js/scripts.js') }}"></script>

        <!-- Custom scripts -->
        @stack('scripts')
    </body>
</html>
