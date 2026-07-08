@extends('layouts.app')

@section('title', "Clean Coffee - Kopi Bersih, Rasa Berkelas")

@section('content')

<section class="hero-fitsu text-center">
    <div class="container">
        <h1>Nikmati Kopi Berkualitas Setiap Hari ☕</h1>
        <p class="lead">Pesan online, mau diantar atau ambil langsung di kedai — semua bisa tanpa ribet.</p>
        <a href="{{ route('products.index') }}" class="btn btn-light btn-lg rounded fw-bold mt-2">Lihat Menu</a>
    </div>
</section>

<div class="container my-5">
    <div class="text-center mb-5">
        <h2 class="section-title">Kategori Menu</h2>
    </div>
    <div class="d-flex flex-wrap gap-2 justify-content-center mb-5">
        @foreach($categories as $cat)
            <a href="{{ route('products.index', ['category' => $cat->slug]) }}" class="category-pill">{{ $cat->name }}</a>
        @endforeach
    </div>

    <div class="text-center mb-4">
        <h2 class="section-title">Menu Terbaru</h2>
    </div>
    <div class="row g-4">
        @forelse($featured as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-fitsu h-100">
                    <img src="{{ $product->image_url }}" class="product-img w-100" alt="{{ $product->name }}">
                    <div class="card-body">
                        <h6 class="mb-1">{{ $product->name }}</h6>
                        <p class="price-tag mb-2">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-fitsu btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Belum ada menu. Yuk tambahkan lewat halaman admin!</p>
        @endforelse
    </div>
</div>

<div class="container mb-5">
    <div class="row g-4 text-center">
        <div class="col-md-4">
            <div class="card-fitsu p-4 h-100">
                <div class="fs-1">🛵</div>
                <h5 class="brand-font mt-2">Pesan Antar</h5>
                <p class="small">Pilih dikirim ke lokasi kamu, tinggal duduk manis nunggu kopi datang.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-fitsu p-4 h-100">
                <div class="fs-1">☕</div>
                <h5 class="brand-font mt-2">Ambil di Kedai</h5>
                <p class="small">Pesan online lalu ambil langsung di kedai tanpa perlu ongkir.</p>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card-fitsu p-4 h-100">
                <div class="fs-1">🌱</div>
                <h5 class="brand-font mt-2">Biji Kopi Pilihan</h5>
                <p class="small">Diseduh dari biji kopi berkualitas dengan proses yang bersih dan konsisten.</p>
            </div>
        </div>
    </div>
</div>

@endsection
