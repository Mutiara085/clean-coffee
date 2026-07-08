@extends('layouts.app')

@section('title', "Keranjang - Clean Coffee")

@section('content')
<div class="container my-5">
    <h2 class="section-title mb-4">Keranjang Pesanan 🛒</h2>

    @if(empty($cart))
        <div class="card-fitsu p-5 text-center">
            <p class="fs-5 mb-3">Keranjang kamu masih kosong nih ☕</p>
            <a href="{{ route('products.index') }}" class="btn btn-fitsu">
                Yuk Pilih Menu
            </a>
        </div>
    @else

        {{-- FORM UPDATE --}}
        <form action="{{ route('cart.update') }}" method="POST">
            @csrf

            <div class="card-fitsu p-3 mb-4">
                <table class="table table-fitsu align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Menu</th>
                            <th>Harga</th>
                            <th width="120">Qty</th>
                            <th>Subtotal</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                    @foreach($cart as $item)
                        <tr>
                            <td class="d-flex align-items-center gap-2">
                                <img src="{{ $item['image'] }}"
                                     width="50"
                                     height="50"
                                     class="rounded"
                                     style="object-fit:cover;">

                                {{ $item['name'] }}
                            </td>

                            <td>
                                Rp{{ number_format($item['price'],0,',','.') }}
                            </td>

                            <td>
                                <input
                                    type="number"
                                    class="form-control"
                                    min="1"
                                    name="qty[{{ $item['id'] }}]"
                                    value="{{ $item['qty'] }}">
                            </td>

                            <td>
                                Rp{{ number_format($item['price'] * $item['qty'],0,',','.') }}
                            </td>

                            <td>
                                <button
                                    type="submit"
                                    form="delete-{{ $item['id'] }}"
                                    class="btn btn-sm btn-outline-danger">
                                    Hapus
                                </button>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>

                </table>
            </div>

            <div class="d-flex justify-content-between align-items-center">
                <button type="submit" class="btn btn-outline-fitsu">
                    Update Keranjang
                </button>

                <div class="text-end">
                    <p class="mb-1">
                        Total :
                        <span class="price-tag">
                            Rp{{ number_format($total,0,',','.') }}
                        </span>
                    </p>

                    <a href="{{ route('checkout.index') }}"
                       class="btn btn-fitsu px-4">
                        Lanjut ke Checkout
                    </a>
                </div>
            </div>

        </form>

        {{-- FORM DELETE (DI LUAR FORM UPDATE) --}}
        @foreach($cart as $item)
            <form id="delete-{{ $item['id'] }}"
                  action="{{ route('cart.remove',$item['id']) }}"
                  method="POST"
                  style="display:none;">
                @csrf
                @method('DELETE')
            </form>
        @endforeach

    @endif
</div>
@endsection