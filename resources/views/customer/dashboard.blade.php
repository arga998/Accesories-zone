@extends('layouts.app')
@section('title', 'Dashboard – ' . auth()->user()->name)
@section('content')

{{-- ═══ HERO SLIDER — dari database ═══ --}}
@php $banners = \App\Models\Banner::active()->get(); $totalSlides = max(1, $banners->count()); @endphp
<section class="hero-slider">
    <div class="slider-track" id="sliderTrack">
        @forelse($banners as $banner)
        <div class="slide">
            <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title ?? 'Banner' }}">
        </div>
        @empty
        <div class="slide">
            <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F172A,#1E293B);display:flex;align-items:center;justify-content:center;">
                <p style="color:rgba(255,255,255,0.3);">Belum ada banner</p>
            </div>
        </div>
        @endforelse
    </div>
    <button class="slider-arrow slider-arrow--prev" onclick="prevSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="slider-arrow slider-arrow--next" onclick="nextSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
    </button>
    <div class="slider-dots" id="sliderDots">
        @foreach($banners as $i => $b)
        <button class="dot {{ $i===0?'active':'' }}" onclick="goToSlide({{ $i }})"></button>
        @endforeach
    </div>
</section>

<div class="main-content">

    {{-- ══ KATEGORI ══ --}}
    @php $categories = \App\Models\Category::withCount('products')->get(); @endphp
    @if($categories->count() > 0)
    <section class="categories-section" data-aos="fade-up">
        <div class="section-header centered">
            <h2 class="section-title">Produk berdasarkan kategori</h2>
        </div>
        <div class="categories-slider-wrap">
            @if($categories->count() > 4)
            <button class="cat-arrow cat-arrow-prev" onclick="scrollCat(-1)">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button class="cat-arrow cat-arrow-next" onclick="scrollCat(1)">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="categories-slider" id="catSlider">
            @else
            <div class="categories-grid">
            @endif
                @foreach($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->category_id]) }}" class="category-card" data-aos="zoom-in" data-aos-delay="50">
                    <div class="category-img-wrap">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->category_name }}">
                        @else
                            <div class="product-img-placeholder" style="height:160px;">📱</div>
                        @endif
                    </div>
                    <span class="category-name">{{ $category->category_name }}</span>
                </a>
                @endforeach
            </div>
        </div>
    </section>
    @endif

    {{-- ══ PRODUK TERBARU ══ --}}
    @php $latestProducts = \App\Models\Product::with('category')->latest()->take(4)->get(); @endphp
    @if($latestProducts->count() > 0)
    <section data-aos="fade-up" style="margin-top: 48px;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-sub">Produk produk yang akan memmbuat hari mu lebih berwarna.</p>
            </div>
            <a href="{{ route('products.index') }}" class="see-all">Lihat Semua <span class="see-all-arrow"></span></a>
        </div>
        <div class="products-grid">
            @foreach($latestProducts as $product)
            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                <a href="{{ route('products.show', $product->product_id) }}">
                    <div class="product-img-wrap">
                        @if($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->product_name }}" loading="lazy">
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
                    <div class="product-footer">
                        <span class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        <form action="{{ route('cart.add') }}" method="POST" class="add-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->product_id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="add-cart-btn" title="Tambah ke keranjang">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </section>
    @endif

    {{-- ══ PRODUK YANG BARU DIBELI ══ --}}
    @php
        $recentOrders = auth()->user()
            ->orders()
            ->with('details.product.category')
            ->latest('order_date')
            ->take(3)
            ->get();

        // Kumpulkan semua detail order (produk yang dibeli)
        $recentItems = collect();
        foreach ($recentOrders as $order) {
            foreach ($order->details as $detail) {
                if ($detail->product) {
                    $recentItems->push([
                        'product'  => $detail->product,
                        'order_id' => $order->order_id,
                        'status'   => $order->payment_status,
                        'jumlah'   => $detail->jumlah,
                        'date'     => $order->order_date,
                    ]);
                }
            }
        }
        $recentItems = $recentItems->take(4);
    @endphp

    <section>
        <div class="section-header">
            <div>
                <h2 class="section-title">Baru Aja Kamu Beli</h2>
                <p class="section-sub">Produk dari pesanan terbarumu.</p>
            </div>
            <a href="{{ route('orders.index') }}" class="see-all">Lihat Semua Pesanan <span class="see-all-arrow"></span></a>
        </div>

        @if($recentItems->isEmpty())
            <div class="dash-empty-orders">
                <span style="font-size:48px;">🛍️</span>
                <p style="font-size:16px; font-weight:600; color:var(--text); margin-top:8px;">Belum ada pembelian</p>
                <p style="font-size:14px; color:var(--gray-dark);">Yuk mulai belanja aksesori favoritmu!</p>
                <a href="{{ route('products.index') }}" class="btn-masukkan-keranjang"
                   style="display:inline-flex;width:auto;padding:12px 28px;margin-top:16px;text-decoration:none;">
                    Mulai Belanja
                </a>
            </div>
        @else
            <div class="products-grid">
                @foreach($recentItems as $item)
                @php $product = $item['product']; @endphp
                <div class="product-card" data-aos="fade-up" data-aos-delay="100" style="position:relative;">

                    {{-- Status badge overlay --}}
                    <div style="position:absolute;top:12px;left:12px;z-index:5;">
                        <span class="status-badge status-{{ $item['status'] }}" style="font-size:11px;padding:3px 10px;">
                            {{ ucfirst($item['status']) }}
                        </span>
                    </div>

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
                        <p class="product-cat">{{ $product->category->category_name ?? 'Aksesori' }}</p>
                        <a href="{{ route('products.show', $product->product_id) }}">
                            <p class="product-name">{{ $product->product_name }}</p>
                        </a>
                        <p style="font-size:12px;color:var(--gray-dark);margin-top:2px;">
                            Dibeli: {{ $item['jumlah'] }} pcs · {{ \Carbon\Carbon::parse($item['date'])->format('d M Y') }}
                        </p>
                        <div class="product-footer">
                            <span class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                            {{-- Beli lagi --}}
                            <form action="{{ route('cart.add') }}" method="POST" class="add-cart-form">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->product_id }}">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-cart-btn" title="Beli lagi">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        @endif
    </section>

</div>

@endsection

@push('scripts')
<script>
let current = 0, total = {{ $totalSlides }};
const track = document.getElementById('sliderTrack');
const dots  = document.querySelectorAll('.dot');
let timer;
function goToSlide(i) {
    current = (i + total) % total;
    track.style.transform = `translateX(-${current * 100}%)`;
    dots.forEach((d, j) => d.classList.toggle('active', j === current));
}
function nextSlide() { goToSlide(current + 1); resetTimer(); }
function prevSlide() { goToSlide(current - 1); resetTimer(); }
function resetTimer() { clearInterval(timer); startTimer(); }
function startTimer() { timer = setInterval(() => goToSlide(current + 1), 4000); }
startTimer();

function scrollCat(dir) {
    const slider = document.getElementById('catSlider');
    if (slider) slider.scrollBy({ left: dir * 260, behavior: 'smooth' });
}
</script>
@endpush