
<?php $__env->startSection('title', 'Dashboard – ' . auth()->user()->name); ?>
<?php $__env->startSection('content'); ?>


<?php $banners = \App\Models\Banner::active()->get(); $totalSlides = max(1, $banners->count()); ?>
<section class="hero-slider">
    <div class="slider-track" id="sliderTrack">
        <?php $__empty_1 = true; $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
        <div class="slide">
            <img src="<?php echo e(asset('storage/' . $banner->image)); ?>" alt="<?php echo e($banner->title ?? 'Banner'); ?>">
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
        <div class="slide">
            <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F172A,#1E293B);display:flex;align-items:center;justify-content:center;">
                <p style="color:rgba(255,255,255,0.3);">Belum ada banner</p>
            </div>
        </div>
        <?php endif; ?>
    </div>
    <button class="slider-arrow slider-arrow--prev" onclick="prevSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="slider-arrow slider-arrow--next" onclick="nextSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
    </button>
    <div class="slider-dots" id="sliderDots">
        <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $b): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button class="dot <?php echo e($i===0?'active':''); ?>" onclick="goToSlide(<?php echo e($i); ?>)"></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<div class="main-content">

    
    <?php $categories = \App\Models\Category::withCount('products')->get(); ?>
    <?php if($categories->count() > 0): ?>
    <section class="categories-section" data-aos="fade-up">
        <div class="section-header centered">
            <h2 class="section-title">Produk berdasarkan kategori</h2>
        </div>
        <div class="categories-slider-wrap">
            <?php if($categories->count() > 4): ?>
            <button class="cat-arrow cat-arrow-prev" onclick="scrollCat(-1)">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
            </button>
            <button class="cat-arrow cat-arrow-next" onclick="scrollCat(1)">
                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
            </button>
            <div class="categories-slider" id="catSlider">
            <?php else: ?>
            <div class="categories-grid">
            <?php endif; ?>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('products.index', ['category' => $category->category_id])); ?>" class="category-card" data-aos="zoom-in" data-aos-delay="50">
                    <div class="category-img-wrap">
                        <?php if($category->image): ?>
                            <img src="<?php echo e(asset('storage/' . $category->image)); ?>" alt="<?php echo e($category->category_name); ?>">
                        <?php else: ?>
                            <div class="product-img-placeholder" style="height:160px;">📱</div>
                        <?php endif; ?>
                    </div>
                    <span class="category-name"><?php echo e($category->category_name); ?></span>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        </div>
    </section>
    <?php endif; ?>

    
    <?php $latestProducts = \App\Models\Product::with('category')->latest()->take(4)->get(); ?>
    <?php if($latestProducts->count() > 0): ?>
    <section data-aos="fade-up" style="margin-top: 48px;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-sub">Produk produk yang akan memmbuat hari mu lebih berwarna.</p>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="see-all">Lihat Semua <span class="see-all-arrow"></span></a>
        </div>
        <div class="products-grid">
            <?php $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                <a href="<?php echo e(route('products.show', $product->product_id)); ?>">
                    <div class="product-img-wrap">
                        <?php if($product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $product->image)); ?>" alt="<?php echo e($product->product_name); ?>" loading="lazy">
                        <?php else: ?>
                            <div class="product-img-placeholder">📦</div>
                        <?php endif; ?>
                    </div>
                </a>
                <div class="product-info">
                    <p class="product-cat"><?php echo e($product->category->category_name ?? '-'); ?></p>
                    <a href="<?php echo e(route('products.show', $product->product_id)); ?>">
                        <p class="product-name"><?php echo e($product->product_name); ?></p>
                    </a>
                    <div class="product-footer">
                        <span class="product-price">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                        <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="add-cart-form">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->product_id); ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="add-cart-btn" title="Tambah ke keranjang">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </section>
    <?php endif; ?>

    
    <?php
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
    ?>

    <section>
        <div class="section-header">
            <div>
                <h2 class="section-title">Baru Aja Kamu Beli</h2>
                <p class="section-sub">Produk dari pesanan terbarumu.</p>
            </div>
            <a href="<?php echo e(route('orders.index')); ?>" class="see-all">Lihat Semua Pesanan <span class="see-all-arrow"></span></a>
        </div>

        <?php if($recentItems->isEmpty()): ?>
            <div class="dash-empty-orders">
                <span style="font-size:48px;">🛍️</span>
                <p style="font-size:16px; font-weight:600; color:var(--text); margin-top:8px;">Belum ada pembelian</p>
                <p style="font-size:14px; color:var(--gray-dark);">Yuk mulai belanja aksesori favoritmu!</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn-masukkan-keranjang"
                   style="display:inline-flex;width:auto;padding:12px 28px;margin-top:16px;text-decoration:none;">
                    Mulai Belanja
                </a>
            </div>
        <?php else: ?>
            <div class="products-grid">
                <?php $__currentLoopData = $recentItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $product = $item['product']; ?>
                <div class="product-card" data-aos="fade-up" data-aos-delay="100" style="position:relative;">

                    
                    <div style="position:absolute;top:12px;left:12px;z-index:5;">
                        <span class="status-badge status-<?php echo e($item['status']); ?>" style="font-size:11px;padding:3px 10px;">
                            <?php echo e(ucfirst($item['status'])); ?>

                        </span>
                    </div>

                    <a href="<?php echo e(route('products.show', $product->product_id)); ?>">
                        <div class="product-img-wrap">
                            <?php if($product->image): ?>
                                <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                                     alt="<?php echo e($product->product_name); ?>" loading="lazy">
                            <?php else: ?>
                                <div class="product-img-placeholder">📦</div>
                            <?php endif; ?>
                        </div>
                    </a>

                    <div class="product-info">
                        <p class="product-cat"><?php echo e($product->category->category_name ?? 'Aksesori'); ?></p>
                        <a href="<?php echo e(route('products.show', $product->product_id)); ?>">
                            <p class="product-name"><?php echo e($product->product_name); ?></p>
                        </a>
                        <p style="font-size:12px;color:var(--gray-dark);margin-top:2px;">
                            Dibeli: <?php echo e($item['jumlah']); ?> pcs · <?php echo e(\Carbon\Carbon::parse($item['date'])->format('d M Y')); ?>

                        </p>
                        <div class="product-footer">
                            <span class="product-price">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                            
                            <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="add-cart-form">
                                <?php echo csrf_field(); ?>
                                <input type="hidden" name="product_id" value="<?php echo e($product->product_id); ?>">
                                <input type="hidden" name="quantity" value="1">
                                <button type="submit" class="add-cart-btn" title="Beli lagi">
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
        <?php endif; ?>
    </section>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let current = 0, total = <?php echo e($totalSlides); ?>;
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/customer/dashboard.blade.php ENDPATH**/ ?>