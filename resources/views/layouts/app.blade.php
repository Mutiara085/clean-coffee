<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', "Clean Coffee - Kopi Bersih, Rasa Berkelas")</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body>

<nav class="navbar navbar-expand-lg navbar-fitsu sticky-top">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">☕ Clean Coffee</a>
        <button class="navbar-toggler bg-light" type="button" data-bs-toggle="collapse" data-bs-target="#navMenu">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navMenu">
            <ul class="navbar-nav me-auto ms-lg-4">
                <li class="nav-item"><a class="nav-link" href="{{ route('home') }}">Beranda</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('products.index') }}">Menu</a></li>
                <li class="nav-item"><a class="nav-link" href="{{ route('about') }}">Tentang Kami</a></li>
            </ul>
            <a href="{{ route('cart.index') }}" class="btn btn-light btn-sm rounded fw-semibold">
                🛒 Keranjang
                @php $cartCount = collect(session('cart', []))->sum('qty'); @endphp
                @if($cartCount > 0)
                    <span class="cart-badge ms-1">{{ $cartCount }}</span>
                @endif
            </a>
        </div>
    </div>
</nav>

@if(session('success'))
    <div class="container mt-3">
        <div class="alert alert-success rounded shadow-sm">{{ session('success') }}</div>
    </div>
@endif
@if(session('error'))
    <div class="container mt-3">
        <div class="alert alert-danger rounded shadow-sm">{{ session('error') }}</div>
    </div>
@endif

<main>
    @yield('content')
</main>

<footer class="footer-fitsu">
    <div class="container">
        <div class="row">
            <div class="col-md-4 mb-3">
                <h4 class="brand-font">☕ Clean Coffee</h4>
                <p class="small">Kedai kopi dengan cita rasa berkelas, hadir sejak 2025 untuk menemani harimu.</p>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="brand-font">Menu</h5>
                <p><a href="{{ route('home') }}">Beranda</a></p>
                <p><a href="{{ route('products.index') }}">Menu Kopi</a></p>
                <p><a href="{{ route('about') }}">Tentang Kami</a></p>
            </div>
            <div class="col-md-4 mb-3">
                <h5 class="brand-font">Kontak</h5>
                <p class="small mb-1">📍 Bandung, Jawa Barat</p>
                <p class="small mb-1">📞 0812-3456-7890</p>
                <p class="small">📧 hello@cleancoffee.test</p>
            </div>
        </div>
        <hr class="opacity-25">
        <p class="text-center small mb-0">&copy; {{ date('Y') }} Clean Coffee. Berdiri sejak 2025.</p>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
