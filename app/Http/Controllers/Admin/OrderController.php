<?php
// ============================================================
// FILE: app/Http/Controllers/Admin/OrderController.php
// ============================================================

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Daftar semua pesanan
    public function index()
    {
        $orders = Order::with('user')
                        ->latest('order_date')
                        ->paginate(15);
        return view('admin.orders.index', compact('orders'));
    }

    // Detail pesanan
    public function show($id)
    {
        $order = Order::with(['user', 'details.product'])->findOrFail($id);
        return view('admin.orders.show', compact('order'));
    }

    // Update status pesanan
    public function updateStatus(Request $request, $id)
    {
        $order = Order::findOrFail($id);

        $request->validate([
            'payment_status' => 'required|in:pending,processing,completed,cancelled',
        ]);

        $order->update([
            'payment_status' => $request->payment_status,
            'payment_date'   => $request->payment_status === 'completed' ? now() : $order->payment_date,
        ]);

        return redirect()->back()->with('success', 'Status pesanan berhasil diupdate!');
    }
}