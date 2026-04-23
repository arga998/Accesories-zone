@extends('layouts.app')
@section('title', 'Semua Produk')
@section('content')

<div class="products-page">

    {{-- ── Filter Sidebar ── --}}
    <div class="mobile-filter-toggle" style="margin-bottom: 16px;">
        <button type="button" onclick="toggleMobileFilter()" style="width:100%; padding: 12px; background: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; font-size: 14px; font-weight: 600; font-family: var(--font-main); cursor: pointer; text-align: left; display: flex; align-items: center; gap: 8px; color: var(--text);">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
            Filter & Urutkan
        </button>
    </div>

    <aside class="filter-sidebar" id="mobileFilterPanel">
        <form action="{{ route('products.index') }}" method="GET" id="filterForm">

            <div class="filter-accordion-item open">
                <div class="filter-accordion-header" onclick="toggleFilterSection(this)">
                    <span>Kategori</span>
                    <span class="chevron">▾</span>
                </div>
                <div class="filter-accordion-body">
                    <label class="filter-option">
                        <input type="radio" name="category" value=""
                               {{ !request('category') ? 'checked' : '' }}
                               onchange="document.getElementById('filterForm').submit()">
                        <span>Semua Kategori</span>
                    </label>
                    @foreach($categories as $category)
                    <label class="filter-option {{ request('category') == $category->category_id ? 'active' : '' }}">
                        <input type="radio" name="category" value="{{ $category->category_id }}"
                               {{ request('category') == $category->category_id ? 'checked' : '' }}
                               onchange="document.getElementById('filterForm').submit()">
                        <span>{{ $category->category_name }}</span>
                        <span class="filter-count">{{ $category->products_count }}</span>
                    </label>
                    @endforeach
                </div>
            </div>

            <div class="filter-accordion-item open">
                <div class="filter-accordion-header" onclick="toggleFilterSection(this)">
                    <span>Harga</span>
                    <span class="chevron">▾</span>
                </div>
                <div class="filter-accordion-body">
                    <div class="filter-price-inputs">
                        <div class="filter-price-input-wrap">
                            <span class="filter-price-prefix">Rp</span>
                            <input type="number" name="min_price" placeholder="Min"
                                   value="{{ request('min_price') }}" class="price-input">
                        </div>
                        <span class="filter-price-dash">—</span>
                        <div class="filter-price-input-wrap">
                            <span class="filter-price-prefix">Rp</span>
                            <input type="number" name="max_price" placeholder="Max"
                                   value="{{ request('max_price') }}" class="price-input">
                        </div>
                    </div>
                    <div class="filter-price-ranges">
                        <button type="button" class="price-range-btn" onclick="setPriceRange(0,50000)">&lt; 50rb</button>
                        <button type="button" class="price-range-btn" onclick="setPriceRange(50000,100000)">50–100rb</button>
                        <button type="button" class="price-range-btn" onclick="setPriceRange(100000,300000)">100–300rb</button>
                        <button type="button" class="price-range-btn" onclick="setPriceRange(300000,'')"> &gt; 300rb</button>
                    </div>
                </div>
            </div>

            <div class="filter-accordion-item open">
                <div class="filter-accordion-header" onclick="toggleFilterSection(this)">
                    <span>Urutkan</span>
                    <span class="chevron">▾</span>
                </div>
                <div class="filter-accordion-body">
                    <select name="sort" class="sort-select" style="margin-bottom:12px;"
                            onchange="document.getElementById('filterForm').submit()">
                        <option value="latest"     {{ request('sort','latest')==='latest'    ? 'selected' : '' }}>Terbaru</option>
                        <option value="price_asc"  {{ request('sort')==='price_asc'          ? 'selected' : '' }}>Harga Terendah</option>
                        <option value="price_desc" {{ request('sort')==='price_desc'         ? 'selected' : '' }}>Harga Tertinggi</option>
                    </select>
                </div>
            </div>

            <div style="padding: 16px;">
                <button type="submit" class="filter-apply-btn">Terapkan Filter</button>
                @if(request('min_price') || request('max_price') || request('category') || request('sort'))
                    <a href="{{ route('products.index') }}" class="filter-reset-all">× Reset Filter</a>
                @endif
            </div>

        </form>
    </aside>

    {{-- ── Products Main ── --}}
    <div class="products-main">
        <div class="products-page-header">
            <h1 class="section-title">
                @if(request('category'))
                    {{ $categories->firstWhere('category_id', request('category'))->category_name ?? 'Produk' }}
                @else
                    Semua Produk
                @endif
            </h1>
            <p class="section-sub">{{ $products->total() }} produk ditemukan</p>
        </div>

        @if($products->isEmpty())
            <div class="products-empty">
                <p style="font-size:48px; margin-bottom:16px;">🔍</p>
                <p style="font-size:16px; font-weight:600; margin-bottom:8px;">Produk tidak ditemukan</p>
                <p style="color:var(--gray-dark); margin-bottom:20px;">Coba ubah filter atau kata kunci</p>
                <a href="{{ route('products.index') }}" style="color:var(--orange); font-weight:600;">Reset Filter</a>
            </div>
        @else
            {{-- 3 kolom di halaman semua produk --}}
            <div class="products-grid products-grid-catalog">
                @foreach($products as $product)
                <div class="product-card">
                    <a href="{{ route('products.show', $product->product_id) }}">
                        <div class="product-img-wrap">
                            @if($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->product_name }}" loading="lazy">
                            @else
                                <div class="product-img-placeholder">📦</div>
                            @endif
                        </div>
                    </a>
                    <div class="product-info">
                        <p class="product-cat">{{ $product->category->category_name ?? '-' }}</p>
                        <a href="{{ route('products.show', $product->product_id) }}">
                            <p class="product-name">{{ $product->product_name }}</p>
                        </a>
                        {{-- Warna DIHILANGKAN dari card, hanya di detail --}}
                        <div class="product-footer">
                            <span class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            @auth
                            <form action="{{ route('cart.add') }}" method="POST" class="add-cart-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->product_id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-cart-btn" title="Tambah ke keranjang">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                    </svg>
                                </button>
                            </form>
                            @else
                            <a href="{{ route('login') }}" class="add-cart-btn">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                                    <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                </svg>
                            </a>
                            @endauth
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
            <div class="products-pagination">{{ $products->links() }}</div>
        @endif
    </div>

</div>
@endsection

@push('scripts')
<script>
function setPriceRange(min, max) {
    document.querySelector('input[name="min_price"]').value = min;
    document.querySelector('input[name="max_price"]').value = max;
    document.getElementById('filterForm').submit();
}

// Toggle filter panel mobile
function toggleMobileFilter() {
    const panel = document.getElementById('mobileFilterPanel');
    panel.classList.toggle('open');
}

// Toggle accordion section
function toggleFilterSection(el) {
    el.parentElement.classList.toggle('open');
}
</script>
@endpush