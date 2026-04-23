<?php
// FILE: app/Http/Controllers/CartController.php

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
            if ($request->ajax() || $request->wantsJson()) {
                return response()->json(['success' => false, 'message' => 'Stok tidak mencukupi!'], 422);
            }
            return back()->with('error', 'Stok tidak mencukupi!');
        }

        $existing = Cart::where('user_id', Auth::id())
                        ->where('product_id', $request->product_id)
                        ->where('selected_color', $request->selected_color)
                        ->first();

        if ($existing) {
            $newQty = min($existing->quantity + $request->quantity, $product->stok);
            $existing->update(['quantity' => $newQty]);
        } else {
            Cart::create([
                'user_id'        => Auth::id(),
                'product_id'     => $request->product_id,
                'quantity'       => $request->quantity,
                'selected_color' => $request->selected_color ?: null,
            ]);
        }

        $cartCount = self::count();

        if ($request->has('redirect_checkout')) {
            return redirect()->route('checkout.index');
        }

        // AJAX → return JSON untuk toast
        if ($request->ajax() || $request->wantsJson()) {
            return response()->json([
                'success'    => true,
                'message'    => $product->product_name . ' ditambahkan ke keranjang!',
                'cart_count' => $cartCount,
                'product'    => [
                    'name'  => $product->product_name,
                    'price' => 'Rp' . number_format($product->price, 0, ',', '.'),
                    'image' => $product->image ? asset('storage/' . $product->image) : null,
                    'color' => $request->selected_color,
                ],
            ]);
        }

        return back()->with('cart_success', $product->product_name);
    }

    public function update(Request $request, $id)
    {
        $cart = Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail();
        $request->validate(['quantity' => 'required|integer|min:1']);
        $product = Product::findOrFail($cart->product_id);
        $cart->update(['quantity' => min($request->quantity, $product->stok)]);
        return back()->with('success', 'Keranjang diperbarui!');
    }

    public function remove($id)
    {
        Cart::where('id', $id)->where('user_id', Auth::id())->firstOrFail()->delete();
        return back()->with('success', 'Produk dihapus dari keranjang!');
    }

    public static function count(): int
    {
        if (!Auth::check()) return 0;
        return Cart::where('user_id', Auth::id())->sum('quantity');
    }
}