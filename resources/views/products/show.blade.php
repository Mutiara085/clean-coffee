@extends('layouts.app')

@section('title', $product->name." - Clean Coffee")

@section('content')
<div class="container my-5">
    <div class="row g-5 align-items-start">
        <div class="col-md-6">
            <div class="card-fitsu p-3">
                <img src="{{ $product->image_url }}" class="w-100 rounded" style="max-height:480px;object-fit:cover;" alt="{{ $product->name }}">
            </div>
        </div>
        <div class="col-md-6">
            @if($product->category)
                <span class="badge-pink mb-2 d-inline-block">{{ $product->category->name }}</span>
            @endif
            <h2 class="brand-font">{{ $product->name }}</h2>
            <p class="price-tag fs-3">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
            <p>{{ $product->description }}</p>
            <p class="small text-muted">Stok tersedia: {{ $product->stock }}</p>

            @if($product->stock > 0)
            <form action="{{ route('cart.add', $product->id) }}" method="POST" class="d-flex gap-2 align-items-center mt-4">
                @csrf
                <input type="number" name="qty" value="1" min="1" max="{{ $product->stock }}" class="form-control rounded" style="width:100px;">
                <button class="btn btn-fitsu px-4">🛒 Tambah ke Keranjang</button>
            </form>
            @else
                <div class="alert alert-danger rounded mt-3">Stok habis</div>
            @endif
        </div>
    </div>

    @if($related->count())
    <div class="mt-5">
        <h4 class="section-title mb-4">Menu Terkait</h4>
        <div class="row g-4">
            @foreach($related as $r)
                <div class="col-6 col-md-3">
                    <div class="card card-fitsu h-100">
                        <img src="{{ $r->image_url }}" class="product-img w-100" alt="{{ $r->name }}">
                        <div class="card-body">
                            <h6 class="mb-1">{{ $r->name }}</h6>
                            <p class="price-tag mb-2">Rp{{ number_format($r->price, 0, ',', '.') }}</p>
                            <a href="{{ route('products.show', $r->slug) }}" class="btn btn-fitsu btn-sm w-100">Lihat</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
    @endif
</div>
@endsection
