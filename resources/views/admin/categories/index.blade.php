{{-- FILE: resources/views/admin/categories/index.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Kategori')
@section('content')

<div class="page-header">
    <h1 class="admin-page-title">Kategori</h1>
    <a href="{{ route('admin.categories.create') }}" class="btn-primary">+ Tambah Kategori</a>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>GAMBAR</th>
                <th>NAMA KATEGORI</th>
                <th>JUMLAH PRODUK</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($categories as $i => $category)
            <tr>
                <td>{{ $categories->firstItem() + $i }}</td>
                <td>
                    @if($category->image)
                        <img src="{{ asset('storage/' . $category->image) }}"
                             alt="{{ $category->category_name }}"
                             class="product-thumb">
                    @else
                        <div class="product-thumb-placeholder">📁</div>
                    @endif
                </td>
                <td><strong>{{ $category->category_name }}</strong></td>
                <td>{{ $category->products_count }} produk</td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('admin.categories.edit', $category->category_id) }}"
                           class="btn-edit">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $category->category_id) }}"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus kategori ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="table-empty">Belum ada kategori</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    <div class="table-pagination">{{ $categories->links() }}</div>
</div>

@endsection