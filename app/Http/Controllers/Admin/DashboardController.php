<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProduk = Product::count();
        $totalOrder = Order::count();
        $orderPending = Order::where('status', 'pending')->count();
        $pendapatan = Order::whereIn('status', ['selesai'])->sum('total');
        $orderTerbaru = Order::latest()->take(5)->get();

        return view('admin.dashboard', compact('totalProduk', 'totalOrder', 'orderPending', 'pendapatan', 'orderTerbaru'));
    }
}
