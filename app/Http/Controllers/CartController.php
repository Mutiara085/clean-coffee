<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);
        $total = collect($cart)->sum(fn ($item) => $item['price'] * $item['qty']);

        return view('cart.index', compact('cart', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        $qty = max(1, (int) $request->input('qty', 1));
        $cart = session('cart', []);

        if (isset($cart[$product->id])) {
            $cart[$product->id]['qty'] += $qty;
        } else {
            $cart[$product->id] = [
                'id' => $product->id,
                'name' => $product->name,
                'price' => (float) $product->price,
                'image' => $product->image_url,
                'qty' => $qty,
            ];
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Produk "'.$product->name.'" ditambahkan ke keranjang 🛍️');
    }

    public function update(Request $request)
    {
        $cart = session('cart', []);

        foreach ($request->input('qty', []) as $productId => $qty) {
            if (isset($cart[$productId])) {
                $qty = (int) $qty;
                if ($qty <= 0) {
                    unset($cart[$productId]);
                } else {
                    $cart[$productId]['qty'] = $qty;
                }
            }
        }

        session(['cart' => $cart]);

        return back()->with('success', 'Keranjang diperbarui.');
    }

    public function remove(int $id)
{
    $cart = session('cart', []);

    unset($cart[$id]);

    session(['cart' => $cart]);

    return back()->with('success', 'Produk dihapus dari keranjang.');
}
}
