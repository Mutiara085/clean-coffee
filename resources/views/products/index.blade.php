@extends('layouts.app')

@section('title', "Menu - Clean Coffee")

@section('content')
<div class="hero-fitsu text-center py-5">
    <div class="container">
        <h1>Menu Kami ☕</h1>
    </div>
</div>

<div class="container my-5">
    <form method="GET" class="row g-2 mb-4 justify-content-center">
        <div class="col-md-5">
            <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded" placeholder="Cari nama menu...">
        </div>
        <div class="col-md-3">
            <select name="category" class="form-select rounded">
                <option value="">Semua Kategori</option>
                @foreach($categories as $cat)
                    <option value="{{ $cat->slug }}" @selected(request('category') == $cat->slug)>{{ $cat->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <button class="btn btn-fitsu w-100">Cari</button>
        </div>
    </form>

    <div class="row g-4">
        @forelse($products as $product)
            <div class="col-6 col-md-4 col-lg-3">
                <div class="card card-fitsu h-100">
                    <img src="{{ $product->image_url }}" class="product-img w-100" alt="{{ $product->name }}">
                    <div class="card-body">
                        @if($product->category)
                            <span class="badge-pink mb-2 d-inline-block">{{ $product->category->name }}</span>
                        @endif
                        <h6 class="mb-1">{{ $product->name }}</h6>
                        <p class="price-tag mb-2">Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                        <a href="{{ route('products.show', $product->slug) }}" class="btn btn-fitsu btn-sm w-100">Lihat Detail</a>
                    </div>
                </div>
            </div>
        @empty
            <p class="text-center">Menu tidak ditemukan.</p>
        @endforelse
    </div>

    <div class="mt-4">
        {{ $products->links() }}
    </div>
</div>
@endsection
