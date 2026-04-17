@extends('admin.layouts.sidebar')

@section('title', 'Produk')

@section('content')

<div class="page-header">
    <h1 class="admin-page-title">Produk</h1>
    <a href="{{ route('admin.products.create') }}" class="btn-primary">
        + Tambah Produk
    </a>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>GAMBAR</th>
                <th>NAMA PRODUK</th>
                <th>KATEGORI</th>
                <th>HARGA</th>
                <th>STOK</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($products as $i => $product)
            <tr>
                <td>{{ $products->firstItem() + $i }}</td>
                <td>
                    @if($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}"
                             alt="{{ $product->product_name }}"
                             class="product-thumb">
                    @else
                        <div class="product-thumb-placeholder">📦</div>
                    @endif
                </td>
                <td>
                    <strong>{{ Str::limit($product->product_name, 40) }}</strong>
                </td>
                <td>
                    <span class="category-badge">
                        {{ $product->category->category_name ?? '-' }}
                    </span>
                </td>
                <td>Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                <td>
                    <span class="{{ $product->stok <= 5 ? 'stok-low' : 'stok-ok' }}">
                        {{ $product->stok }}
                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('admin.products.edit', $product->product_id) }}"
                           class="btn-edit">Edit</a>
                        <form action="{{ route('admin.products.destroy', $product->product_id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus produk ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="table-empty">Belum ada produk</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="table-pagination">
        {{ $products->links() }}
    </div>
</div>

@endsection