<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CartController extends Controller
{
    public function index()
    {
        $carts = Cart::with('product')
                     ->where('user_id', Auth::id())
                     ->get();

        $total = $carts->sum(fn($c) => ($c->product->price ?? 0) * $c->quantity);

        return view('cart.index', compact('carts', 'total'));
    }

    public function add(Request $request)
    {
        $request->validate([
            'product_id'     => 'required|exists:products,product_id',
            'quantity'       => 'required|integer|min:1',
            'selected_color' => 'nullable|string|max:50',
        ]);

        $product = Product::findOrFail($request->product_id);

        if ($product->stok < $request->quantity) {
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $existing = Cart::where('user_id', Auth::id())
                        ->where('product_id', $request->product_id)
                        ->where('selected_color', $request->selected_color)
                        ->first();

        if ($existing) {
            $newQty = $existing->quantity + $request->quantity;
            if ($newQty > $product->stok) {
                $newQty = $product->stok;
            }
            $existing->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id'        => Auth::id(),
                'product_id'     => $request->product_id,
                'quantity'       => $request->quantity,
                'selected_color' => $request->selected_color ?: null,
            ]);
        }

        // Redirect ke checkout kalau dari tombol Beli Sekarang
        if ($request->has('redirect_checkout')) {
            return redirect()->route('checkout.index');
        }

        return back()->with('success', 'Produk ditambahkan ke keranjang!');
    }

    public function update(Request $request, $id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $request->validate(['quantity' => 'required|integer|min:1']);

        $product = Product::findOrFail($cart->product_id);
        $qty     = min($request->quantity, $product->stok);
        $cart->update(['quantity' => $qty]);

        return back()->with('success', 'Keranjang diperbarui!');
    }

    public function remove($id)
    {
        Cart::where('id', $id)->where('user_id', Auth::id())->delete();
        return back()->with('success', 'Produk dihapus dari keranjang!');
    }

    public static function count(): int
    {
        if (!Auth::check()) return 0;
        return Cart::where('user_id', Auth::id())->sum('quantity');
    }
}