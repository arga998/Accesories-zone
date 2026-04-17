<?php
// FILE: app/Http/Controllers/Admin/ProductController.php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductImage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::with('category')->latest()->paginate(15);
        return view('admin.products.index', compact('products'));
    }

    public function create()
    {
        $categories = Category::all();
        return view('admin.products.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'product_name'   => 'required|string|max:150',
            'category_id'    => 'required|exists:categories,category_id',
            'price'          => 'required|numeric|min:0',
            'stok'           => 'required|integer|min:0',
            'description'    => 'nullable|string',
            'image'          => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            'extra_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $imagePath = $request->file('image')->store('products', 'public');

        // Parse warna dari input teks "Hitam, Putih, Biru"
        $colors = $this->parseColors($request->input('colors', ''));

        $product = Product::create([
            'category_id'  => $request->category_id,
            'product_name' => $request->product_name,
            'description'  => $request->description,
            'price'        => $request->price,
            'stok'         => $request->stok,
            'image'        => $imagePath,
            'colors'       => $colors ?: null,
        ]);

        // Simpan gambar tambahan
        if ($request->hasFile('extra_images')) {
            $urutan = 0;
            foreach ($request->file('extra_images') as $img) {
                if ($img && $img->isValid()) {
                    $path = $img->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->product_id,
                        'image'      => $path,
                        'urutan'     => $urutan++,
                    ]);
                }
            }
        }

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $product    = Product::with('images')->findOrFail($id);
        $categories = Category::all();
        return view('admin.products.edit', compact('product', 'categories'));
    }

    public function update(Request $request, $id)
    {
        $product = Product::with('images')->findOrFail($id);

        $request->validate([
            'product_name'   => 'required|string|max:150',
            'category_id'    => 'required|exists:categories,category_id',
            'price'          => 'required|numeric|min:0',
            'stok'           => 'required|integer|min:0',
            'description'    => 'nullable|string',
            'image'          => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'extra_images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        // Gambar utama
        $imagePath = $product->image;
        if ($request->hasFile('image')) {
            if ($product->image) Storage::disk('public')->delete($product->image);
            $imagePath = $request->file('image')->store('products', 'public');
        }

        // Hapus gambar tambahan yang dipilih
        if ($request->has('delete_images')) {
            foreach ($request->delete_images as $imgId) {
                $img = ProductImage::find($imgId);
                if ($img && $img->product_id == $product->product_id) {
                    Storage::disk('public')->delete($img->image);
                    $img->delete();
                }
            }
            // Refresh
            $product->load('images');
        }

        // Upload gambar tambahan baru
        if ($request->hasFile('extra_images')) {
            $currentCount = $product->images()->count();
            $slot         = 0;
            foreach ($request->file('extra_images') as $img) {
                if ($img && $img->isValid() && ($currentCount + $slot) < 10) {
                    $path = $img->store('products', 'public');
                    ProductImage::create([
                        'product_id' => $product->product_id,
                        'image'      => $path,
                        'urutan'     => $currentCount + $slot,
                    ]);
                    $slot++;
                }
            }
        }

        // Parse warna
        $colors = $this->parseColors($request->input('colors', ''));

        $product->update([
            'category_id'  => $request->category_id,
            'product_name' => $request->product_name,
            'description'  => $request->description,
            'price'        => $request->price,
            'stok'         => $request->stok,
            'image'        => $imagePath,
            'colors'       => $colors ?: null,
        ]);

        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil diupdate!');
    }

    public function destroy($id)
    {
        $product = Product::with('images')->findOrFail($id);
        if ($product->image) Storage::disk('public')->delete($product->image);
        foreach ($product->images as $img) {
            Storage::disk('public')->delete($img->image);
            $img->delete();
        }
        $product->delete();
        return redirect()->route('admin.products.index')
                         ->with('success', 'Produk berhasil dihapus!');
    }

    // ─── Helper: parse string warna jadi array bersih ─────
    private function parseColors(string $input): array
    {
        if (trim($input) === '') return [];

        return array_values(
            array_filter(
                array_map('trim', explode(',', $input)),
                fn($c) => $c !== ''
            )
        );
    }
}