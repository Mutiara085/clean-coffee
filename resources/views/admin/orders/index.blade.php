@extends('layouts.admin')

@section('page-title', 'Kelola Pesanan')

@section('content')
<form method="GET" class="d-flex gap-2 mb-3">
    <input type="text" name="q" value="{{ request('q') }}" class="form-control rounded" placeholder="Cari no. pesanan / nama...">
    <select name="status" class="form-select rounded" style="max-width:200px;">
        <option value="">Semua Status</option>
        @foreach(['pending','diproses','siap_diambil','dikirim','selesai','dibatalkan'] as $st)
            <option value="{{ $st }}" @selected(request('status') == $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
        @endforeach
    </select>
    <button class="btn btn-outline-fitsu">Filter</button>
</form>

<div class="card-fitsu p-4">
    <table class="table table-fitsu align-middle">
        <thead>
            <tr>
                <th>No. Pesanan</th>
                <th>Nama</th>
                <th>Tipe</th>
                <th>Total</th>
                <th>Status</th>
                <th>Tanggal</th>
                <th style="width:150px;">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
                <tr>
                    <td>{{ $order->order_number }}</td>
                    <td>{{ $order->customer_name }}</td>
                    <td>{{ $order->order_type == 'pickup' ? '☕ Ambil di Kedai' : '🛵 Dikirim' }}</td>
                    <td>Rp{{ number_format($order->total, 0, ',', '.') }}</td>
                    <td><span class="badge-pink">{{ ucfirst(str_replace('_',' ',$order->status)) }}</span></td>
                    <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-outline-fitsu">Detail</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
    {{ $orders->links() }}
</div>
@endsection
