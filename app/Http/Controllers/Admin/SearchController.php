<?php
// FILE: app/Http/Controllers/Admin/SearchController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Http\Request;

class SearchController extends Controller
{
    public function __invoke(Request $request)
    {
        $q       = trim($request->get('q', ''));
        $results = [];

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        // ─── Produk ───────────────────────────────────────
        Product::where('product_name', 'like', "%$q%")
               ->take(4)->get()
               ->each(function ($p) use (&$results) {
                   $results[] = [
                       'type'  => 'Produk',
                       'label' => $p->product_name . ' — Rp' . number_format($p->price, 0, ',', '.'),
                       'url'   => route('admin.products.edit', $p->product_id),
                   ];
               });

        // ─── Kategori ─────────────────────────────────────
        Category::where('category_name', 'like', "%$q%")
                ->take(3)->get()
                ->each(function ($c) use (&$results) {
                    $results[] = [
                        'type'  => 'Kategori',
                        'label' => $c->category_name,
                        'url'   => route('admin.categories.edit', $c->category_id),
                    ];
                });

        // ─── Users ────────────────────────────────────────
        User::where('name', 'like', "%$q%")
            ->orWhere('email', 'like', "%$q%")
            ->take(3)->get()
            ->each(function ($u) use (&$results) {
                $results[] = [
                    'type'  => 'User',
                    'label' => $u->name . ' (' . $u->email . ')',
                    'url'   => route('admin.users.show', $u->user_id),
                ];
            });

        // ─── Pesanan by Order ID (numerik) ────────────────
        if (is_numeric($q)) {
            $order = Order::with('user')->find((int) $q);
            if ($order) {
                $results[] = [
                    'type'  => 'Pesanan',
                    'label' => '#ORD-' . str_pad($order->order_id, 3, '0', STR_PAD_LEFT)
                               . ' — ' . ($order->user->name ?? '-')
                               . ' — Rp' . number_format($order->total_price, 0, ',', '.'),
                    'url'   => route('admin.orders.show', $order->order_id),
                ];
            }
        }

        // ─── Pesanan by nama customer ─────────────────────
        Order::whereHas('user', function ($q2) use ($q) {
            $q2->where('name', 'like', "%$q%");
        })->with('user')->take(3)->get()
          ->each(function ($o) use (&$results) {
              $results[] = [
                  'type'  => 'Pesanan',
                  'label' => '#ORD-' . str_pad($o->order_id, 3, '0', STR_PAD_LEFT)
                             . ' — ' . ($o->user->name ?? '-')
                             . ' (' . ucfirst($o->payment_status) . ')',
                  'url'   => route('admin.orders.show', $o->order_id),
              ];
          });

        return response()->json(array_values(array_unique($results, SORT_REGULAR)));
    }
}