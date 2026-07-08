@extends('layouts.app')

@section('title', "Pesanan Berhasil - Clean Coffee")

@section('content')
<div class="container my-5">
    <div class="card-fitsu p-5 text-center mx-auto" style="max-width:650px;">
        <div class="fs-1 mb-2">☕✅</div>
        <h3 class="brand-font">Pesanan Berhasil Dibuat!</h3>
        <p>Terima kasih, <strong>{{ $order->customer_name }}</strong>! Nomor pesanan kamu:</p>
        <p class="fs-4 fw-bold price-tag">{{ $order->order_number }}</p>
        <p class="badge-pink d-inline-block mb-3">
            {{ $order->order_type == 'pickup' ? '☕ Ambil di Kedai' : '🛵 Dikirim ke Alamat' }}
        </p>

        <div class="text-start mt-3">
            @foreach($order->items as $item)
                <div class="d-flex justify-content-between mb-1">
                    <span>{{ $item->product_name }} x{{ $item->qty }}</span>
                    <span>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <hr>
            <div class="d-flex justify-content-between fw-bold">
                <span>Total</span>
                <span>Rp{{ number_format($order->total, 0, ',', '.') }}</span>
            </div>
        </div>

        <a href="{{ route('products.index') }}" class="btn btn-fitsu mt-4">Pesan Lagi</a>
    </div>
</div>
@endsection
