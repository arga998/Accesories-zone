{{-- FILE: resources/views/welcome.blade.php --}}
@extends('layouts.app')
@section('title', 'Accecories Zone – One for All')
@section('content')

{{-- ═══ HERO SLIDER — dari database banner ═══ --}}
@php
    $banners = \App\Models\Banner::active()->get();
    $totalSlides = $banners->count();
@endphp
@if($banners->isEmpty())
    {{-- Fallback ke gambar statis jika belum ada banner --}}
    @php $banners = collect([
        (object)['image' => null, 'title' => 'Slide 1', 'id' => 1],
        (object)['image' => null, 'title' => 'Slide 2', 'id' => 2],
    ]); $totalSlides = 2;
    @endphp
@endif
<section class="hero-slider">
    <div class="slider-track" id="sliderTrack">
        @foreach($banners as $banner)
        <div class="slide">
            @if($banner->image)
                <img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title ?? 'Banner' }}">
            @else
                <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F172A,#1E293B);display:flex;align-items:center;justify-content:center;">
                    <p style="color:rgba(255,255,255,0.3);font-size:18px;">Upload banner di Admin Panel</p>
                </div>
            @endif
        </div>
        @endforeach
    </div>
    <button class="slider-arrow slider-arrow--prev" onclick="prevSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="slider-arrow slider-arrow--next" onclick="nextSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
    </button>
    <div class="slider-dots" id="sliderDots">
        @foreach($banners as $i => $banner)
        <button class="dot {{ $i === 0 ? 'active' : '' }}" onclick="goToSlide({{ $i }})"></button>
        @endforeach
    </div>
</section>

<div class="main-content">

    {{-- KATEGORI --}}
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
                @forelse($categories as $category)
                <a href="{{ route('products.index', ['category' => $category->category_id]) }}" class="category-card" data-aos="zoom-in" data-aos-delay="50">
                    <div class="category-img-wrap">
                        @if($category->image)
                            <img src="{{ asset('storage/' . $category->image) }}" alt="{{ $category->category_name }}">
                        @else
                            <div style="width:100%;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;font-size:44px;background:var(--gray-light);">📱</div>
                        @endif
                    </div>
                    <span class="category-name">{{ $category->category_name }}</span>
                </a>
                @empty
                @foreach([['icon'=>'🔌','name'=>'Chargers'],['icon'=>'🔋','name'=>'Power Banks'],['icon'=>'🔗','name'=>'Cables'],['icon'=>'📱','name'=>'Casing']] as $dummy)
                <a href="#" class="category-card" data-aos="zoom-in" data-aos-delay="50">
                    <div class="category-img-wrap">
                        <div style="width:100%;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;font-size:44px;background:var(--gray-light);">{{ $dummy['icon'] }}</div>
                    </div>
                    <span class="category-name">{{ $dummy['name'] }}</span>
                </a>
                @endforeach
                @endforelse
            </div>
        </div>
    </section>

    {{-- PRODUK TERBARU — 3 produk, grid 3 kolom --}}
    <section data-aos="fade-up" style="margin-top: 48px;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-sub">Produk produk yang akan memmbuat hari mu lebih berwarna.</p>
            </div>
            <a href="{{ route('products.index') }}" class="see-all">Lihat Semua <span class="see-all-arrow"></span></a>
        </div>

        {{-- 4 kolom di desktop --}}
        <div class="products-grid">
            @forelse($latestProducts as $product)
            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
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
                    <div class="product-footer">
                        <span class="product-price">Rp{{ number_format($product->price, 0, ',', '.') }}</span>
                        @auth
                        <form action="{{ route('cart.add') }}" method="POST" class="add-cart-form">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->product_id }}">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="add-cart-btn" title="Tambah ke keranjang">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            </button>
                        </form>
                        @else
                        <a href="{{ route('login') }}" class="add-cart-btn">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        </a>
                        @endauth
                    </div>
                </div>
            </div>
            @empty
            {{-- Dummy products --}}
            @foreach([
                ['cat'=>'Charger','name'=>'Charger Fast Charging 33W','price'=>'40.000','icon'=>'🔌'],
                ['cat'=>'Casing','name'=>'Case iPhone 15 Pro Transparan','price'=>'45.000','icon'=>'📱'],
                ['cat'=>'Power Bank','name'=>'PowerBank 20000mAh USB-C','price'=>'120.000','icon'=>'🔋'],
            ] as $dummy)
            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                <div class="product-img-wrap"><div class="product-img-placeholder">{{ $dummy['icon'] }}</div></div>
                <div class="product-info">
                    <p class="product-cat">{{ $dummy['cat'] }}</p>
                    <p class="product-name">{{ $dummy['name'] }}</p>
                    <div class="product-footer">
                        <span class="product-price">Rp{{ $dummy['price'] }}</span>
                        <a href="{{ route('login') }}" class="add-cart-btn">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
            @endforelse
        </div>
    </section>

</div>

@endsection

@push('scripts')
<script>
let current = 0, total = {{ $totalSlides }};
const track = document.getElementById('sliderTrack');
const dots  = document.querySelectorAll('#sliderDots .dot');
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