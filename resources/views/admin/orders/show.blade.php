@extends('layouts.admin')

@section('page-title', 'Detail Pesanan')

@section('content')
<div class="row g-4">
    <div class="col-md-7">
        <div class="card-fitsu p-4">
            <h5 class="brand-font mb-3">Item Pesanan</h5>
            <table class="table table-fitsu">
                <thead>
                    <tr><th>Menu</th><th>Harga</th><th>Qty</th><th>Subtotal</th></tr>
                </thead>
                <tbody>
                    @foreach($order->items as $item)
                        <tr>
                            <td>{{ $item->product_name }}</td>
                            <td>Rp{{ number_format($item->price, 0, ',', '.') }}</td>
                            <td>{{ $item->qty }}</td>
                            <td>Rp{{ number_format($item->subtotal, 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <th colspan="3" class="text-end">Total</th>
                        <th>Rp{{ number_format($order->total, 0, ',', '.') }}</th>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>

    <div class="col-md-5">
        <div class="card-fitsu p-4 mb-4">
            <h5 class="brand-font mb-3">Info Pelanggan</h5>
            <p class="mb-1"><strong>No. Pesanan:</strong> {{ $order->order_number }}</p>
            <p class="mb-1"><strong>Nama:</strong> {{ $order->customer_name }}</p>
            <p class="mb-1"><strong>HP:</strong> {{ $order->phone }}</p>
            <p class="mb-1"><strong>Email:</strong> {{ $order->email ?? '-' }}</p>
            <p class="mb-1"><strong>Tipe:</strong> {{ $order->order_type == 'pickup' ? '☕ Ambil di Kedai' : '🛵 Dikirim ke Alamat' }}</p>
            @if($order->order_type == 'delivery')
                <p class="mb-1"><strong>Alamat:</strong> {{ $order->address }}</p>
            @endif
            <p class="mb-1"><strong>Catatan:</strong> {{ $order->notes ?? '-' }}</p>
            <p class="mb-0"><strong>Tanggal:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
        </div>

        <div class="card-fitsu p-4 mb-4">
            <h5 class="brand-font mb-3">Update Status</h5>
            <form action="{{ route('admin.orders.updateStatus', $order) }}" method="POST" class="d-flex gap-2">
                @csrf @method('PUT')
                <select name="status" class="form-select rounded">
                    @foreach(['pending','diproses','siap_diambil','dikirim','selesai','dibatalkan'] as $st)
                        <option value="{{ $st }}" @selected($order->status == $st)>{{ ucfirst(str_replace('_',' ',$st)) }}</option>
                    @endforeach
                </select>
                <button class="btn btn-fitsu">Update</button>
            </form>
        </div>

        <form action="{{ route('admin.orders.destroy', $order) }}" method="POST" onsubmit="return confirm('Yakin hapus pesanan ini?');">
            @csrf @method('DELETE')
            <button class="btn btn-outline-danger w-100">Hapus Pesanan</button>
        </form>
    </div>
</div>
@endsection
