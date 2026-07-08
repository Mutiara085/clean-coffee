@extends('layouts.app')

@section('title', "Checkout - Clean Coffee")

@section('content')
<div class="container my-5">
    <h2 class="section-title mb-4">Checkout ☕</h2>

    <div class="row g-4">
        <div class="col-md-7">
            <div class="card-fitsu p-4">
                <form action="{{ route('checkout.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Nama Lengkap</label>
                        <input type="text" name="customer_name" value="{{ old('customer_name') }}" class="form-control rounded @error('customer_name') is-invalid @enderror" required>
                        @error('customer_name') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">No. HP / WhatsApp</label>
                        <input type="text" name="phone" value="{{ old('phone') }}" class="form-control rounded @error('phone') is-invalid @enderror" required>
                        @error('phone') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold">Email (opsional)</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control rounded">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold d-block">Metode Pesanan</label>
                        <div class="d-flex gap-3">
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="order_type" id="pickup" value="pickup" {{ old('order_type', 'pickup') == 'pickup' ? 'checked' : '' }} onclick="toggleAddress(false)">
                                <label class="form-check-label" for="pickup">☕ Ambil di Kedai</label>
                            </div>
                            <div class="form-check">
                                <input class="form-check-input" type="radio" name="order_type" id="delivery" value="delivery" {{ old('order_type') == 'delivery' ? 'checked' : '' }} onclick="toggleAddress(true)">
                                <label class="form-check-label" for="delivery">🛵 Dikirim ke Alamat</label>
                            </div>
                        </div>
                        @error('order_type') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3" id="address-field" style="{{ old('order_type') == 'delivery' ? '' : 'display:none;' }}">
                        <label class="form-label fw-semibold">Alamat Pengiriman</label>
                        <textarea name="address" class="form-control rounded @error('address') is-invalid @enderror" rows="3">{{ old('address') }}</textarea>
                        @error('address') <div class="text-danger small">{{ $message }}</div> @enderror
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-semibold">Catatan (opsional)</label>
                        <textarea name="notes" class="form-control rounded" rows="2">{{ old('notes') }}</textarea>
                    </div>

                    <button class="btn btn-fitsu w-100 py-2 fw-bold">Buat Pesanan</button>
                </form>
            </div>
        </div>

        <div class="col-md-5">
            <div class="card-fitsu p-4">
                <h5 class="brand-font mb-3">Ringkasan Pesanan</h5>
                @foreach($cart as $item)
                    <div class="d-flex justify-content-between mb-2">
                        <span>{{ $item['name'] }} x{{ $item['qty'] }}</span>
                        <span>Rp{{ number_format($item['price'] * $item['qty'], 0, ',', '.') }}</span>
                    </div>
                @endforeach
                <hr>
                <div class="d-flex justify-content-between fw-bold">
                    <span>Total</span>
                    <span class="price-tag">Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <p class="small text-muted mt-3 mb-0">*Ambil di kedai: tanpa biaya kirim. Pilih dikirim jika ingin diantar ke lokasi kamu.</p>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
    function toggleAddress(show) {
        document.getElementById('address-field').style.display = show ? 'block' : 'none';
    }
</script>
@endpush
@endsection
