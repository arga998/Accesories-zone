<?php
// ============================================================
// FILE: app/Http/Controllers/ProductController.php
// ============================================================

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    // Semua produk + filter kategori
    public function index(Request $request)
    {
        $categories = Category::withCount('products')->get();

        $query = Product::with('category');

        // Filter by search
        if ($request->filled('q')) {
            $search = $request->q;
            $query->where(function ($q) use ($search) {
                $q->where('product_name', 'like', '%' . $search . '%')
                  ->orWhere('description', 'like', '%' . $search . '%');
            });
        }

        // Filter by kategori
        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        // Filter by harga
        if ($request->filled('min_price')) {
            $query->where('price', '>=', $request->min_price);
        }
        if ($request->filled('max_price')) {
            $query->where('price', '<=', $request->max_price);
        }

        // Sort
        if ($request->sort === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($request->sort === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($request->sort === 'popular') {
            $query->latest();
        } else {
            $query->latest();
        }

        $products = $query->paginate(12)->withQueryString();

        return view('products.index', compact('products', 'categories'));
    }

    // Detail produk
    public function show($id)
    {
        $product         = Product::with('category')->findOrFail($id);
        $relatedProducts = Product::with('category')
                            ->where('category_id', $product->category_id)
                            ->where('product_id', '!=', $product->product_id)
                            ->take(8)
                            ->get();

        return view('products.show', compact('product', 'relatedProducts'));
    }
}