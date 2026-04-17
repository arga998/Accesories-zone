<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        // Pastikan hanya admin yang bisa akses
        if (auth()->user()->role !== 'admin') {
            return redirect('/')->with('error', 'Akses ditolak!');
        }

        $totalProducts = Product::count();
        $totalOrders   = Order::count();
        $totalUsers    = User::where('role', 'customer')->count();
        $totalRevenue  = Order::where('payment_status', 'completed')->sum('total_price');
        $recentOrders  = Order::with('user')->latest('order_date')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalOrders',
            'totalUsers',
            'totalRevenue',
            'recentOrders'
        ));
    }
}