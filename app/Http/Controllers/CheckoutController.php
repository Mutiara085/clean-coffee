<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Http\Request;

class CheckoutController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('checkout.index', compact('cart', 'total'));
    }

    public function store(Request $request)
    {
        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang belanja masih kosong.');
        }

        $data = $request->validate([
            'customer_name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'order_type' => 'required|in:delivery,pickup',
            'address' => 'required_if:order_type,delivery|nullable|string|max:500',
            'notes' => 'nullable|string|max:500',
        ], [
            'address.required_if' => 'Alamat wajib diisi jika memilih pengiriman.',
        ]);

        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        $order = Order::create([
            'order_number' => Order::generateOrderNumber(),
            'customer_name' => $data['customer_name'],
            'email' => $data['email'] ?? null,
            'phone' => $data['phone'],
            'order_type' => $data['order_type'],
            'address' => $data['order_type'] === 'delivery' ? $data['address'] : null,
            'notes' => $data['notes'] ?? null,
            'total' => $total,
            'status' => 'pending',
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['id'],
                'product_name' => $item['name'],
                'price' => $item['price'],
                'qty' => $item['qty'],
                'subtotal' => $item['price'] * $item['qty'],
            ]);
        }

        session()->forget('cart');

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success($orderNumber)
    {
        $order = Order::where('order_number', $orderNumber)->with('items')->firstOrFail();

        return view('checkout.success', compact('order'));
    }
}
