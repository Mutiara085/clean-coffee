@extends('layouts.admin')

@section('page-title', 'Dashboard')

@section('content')
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-card pink1">
            <div class="fs-2">☕</div>
            <h3 class="mb-0">{{ $totalProduk }}</h3>
            <p class="mb-0">Total Menu</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card pink2">
            <div class="fs-2">📦</div>
            <h3 class="mb-0">{{ $totalOrder }}</h3>
            <p class="mb-0">Total Pesanan</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card pink3">
            <div class="fs-2">⏳</div>
            <h3 class="mb-0">{{ $orderPending }}</h3>
            <p class="mb-0">Pesanan Pending</p>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-card pink4">
            <div class="fs-2">💰</div>
            <h3 class="mb-0">Rp{{ number_format($pendapatan, 0, ',', '.') }}</h3>
            <p class="mb-0">Pendapatan (Selesai)</p>
        </div>
    </div>
</div>

<div class="card-fitsu p-4">
    <h5 class="brand-font mb-3">Pesanan Terbaru</h5>
    <table class="table table-fitsu align-middle">
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Total</th>
                <th>Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($orderTerbaru as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->order_type == 'pickup' ? '☕ Ambil di Kedai' : '🛵 Dikirim' }}</td>
                    <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                    <td><span class="badge-pink">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span></td>
                    <td><a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-fitsu">Detail</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
