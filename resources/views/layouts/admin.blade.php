<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin - Clean Coffee')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="{{ asset('css/style.css') }}" rel="stylesheet">
    @stack('styles')
</head>
<body style="background:#f7f2e9;">
<div class="d-flex">
    <div class="admin-sidebar" style="width:250px;">
        <div class="text-center py-4">
            <h4 class="brand-font">☕ Clean Admin</h4>
        </div>
        <a href="{{ route('admin.dashboard') }}" class="{{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">📊 Dashboard</a>
        <a href="{{ route('admin.categories.index') }}" class="{{ request()->routeIs('admin.categories.*') ? 'active' : '' }}">🏷️ Kategori</a>
        <a href="{{ route('admin.products.index') }}" class="{{ request()->routeIs('admin.products.*') ? 'active' : '' }}">☕ Menu</a>
        <a href="{{ route('admin.orders.index') }}" class="{{ request()->routeIs('admin.orders.*') ? 'active' : '' }}">📦 Pesanan</a>
        <a href="{{ route('home') }}" target="_blank">🏪 Lihat Toko</a>
        <form action="{{ route('admin.logout') }}" method="POST" class="px-3 mt-3">
            @csrf
            <button class="btn btn-light btn-sm w-100 rounded fw-semibold">🚪 Logout</button>
        </form>
    </div>

    <div class="flex-fill admin-content">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h3 class="brand-font mb-0">@yield('page-title', 'Dashboard')</h3>
            <span class="badge-pink">👤 {{ auth()->user()->name ?? 'Admin' }}</span>
        </div>

        @if(session('success'))
            <div class="alert alert-success rounded">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger rounded">{{ session('error') }}</div>
        @endif

        @yield('content')
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
@stack('scripts')
</body>
</html>
