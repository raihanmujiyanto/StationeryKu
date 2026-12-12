<!-- Navigation-->
        <nav class="navbar navbar-expand-lg navbar-light bg-light">
            <div class="container px-4 px-lg-5">
                <a class="navbar-brand" href="{{ route('user.beranda') }}">StationeryKu</a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">   
                <span class="navbar-toggler-icon"></span>
            </button>

                <div class="collapse navbar-collapse" id="navbarSupportedContent">
                
                    <ul class="navbar-nav me-auto mb-2 mb-lg-0 ms-lg-4">
                        <!-- Home button -->
                        <li class="nav-item"><a class="nav-link active" aria-current="page" href="{{ route('user.beranda') }}">Home</a></li>
                        <!-- Katalog button -->
                        <li class="nav-item"><a class="nav-link" href="{{ route('user.katalog') }}">Katalog</a></li>
                    </ul>

                    <div class="d-flex align-items-center">
                    <!-- unregistered users -->
                    @guest
                        <a href="{{ route('login') }}" class="btn btn-outline-dark btn-sm me-2">Sign In</a>
                        <a href="{{ route('register') }}" class="btn btn-dark btn-sm me-2">Sign Up</a>
                    @endguest

                    <!-- registered users -->
                    @auth
                    <!-- user -->
                        @if (Auth::user()->isAdmin())
                            <!-- admin -->
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-outline-dark btn-sm me-2">Admin</a>
                        @else
                            <!-- cart user -->
                            <a href="{{ route('user.keranjang') }}" class="btn btn-outline-dark btn-sm me-2">
                                <i class="bi bi-cart-fill me-1"></i> Keranjang Saya
                                <span class="badge bg-danger rounded-pill" 
                                x-text="$store.cart.quantity"
                                x-show="$store.cart.quantity > 0"
                                </span>
                            </a>
                            <!-- message -->
                            <span class="me-3 fw-semibold">
                                Halo, {{ Str::before(Auth::user()->name, ' ') }}
                            </span>
                        @endif

                        <!-- logout -->
                        <form action="{{ route('logout') }}" method="POST" class="d-inline">
                            @csrf
                            <button type="submit" class="btn btn-danger btn-sm me-2">Logout</button>
                        </form>
                    @endauth
                </div>
                </div>
            </div>
        </nav>