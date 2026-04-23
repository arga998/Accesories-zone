<?php $__env->startSection('title', 'Accecories Zone – One for All'); ?>
<?php $__env->startSection('content'); ?>


<?php
    $banners = \App\Models\Banner::active()->get();
    $totalSlides = $banners->count();
?>
<?php if($banners->isEmpty()): ?>
    
    <?php $banners = collect([
        (object)['image' => null, 'title' => 'Slide 1', 'id' => 1],
        (object)['image' => null, 'title' => 'Slide 2', 'id' => 2],
    ]); $totalSlides = 2;
    ?>
<?php endif; ?>
<section class="hero-slider">
    <div class="slider-track" id="sliderTrack">
        <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="slide">
            <?php if($banner->image): ?>
                <img src="<?php echo e(asset('storage/' . $banner->image)); ?>" alt="<?php echo e($banner->title ?? 'Banner'); ?>">
            <?php else: ?>
                <div style="width:100%;height:100%;background:linear-gradient(135deg,#0F172A,#1E293B);display:flex;align-items:center;justify-content:center;">
                    <p style="color:rgba(255,255,255,0.3);font-size:18px;">Upload banner di Admin Panel</p>
                </div>
            <?php endif; ?>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <button class="slider-arrow slider-arrow--prev" onclick="prevSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M15 18l-6-6 6-6"/></svg>
    </button>
    <button class="slider-arrow slider-arrow--next" onclick="nextSlide()">
        <svg width="20" height="20" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path d="M9 18l6-6-6-6"/></svg>
    </button>
    <div class="slider-dots" id="sliderDots">
        <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <button class="dot <?php echo e($i === 0 ? 'active' : ''); ?>" onclick="goToSlide(<?php echo e($i); ?>)"></button>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
</section>

<div class="main-content">

    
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
                <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <a href="<?php echo e(route('products.index', ['category' => $category->category_id])); ?>" class="category-card" data-aos="zoom-in" data-aos-delay="50">
                    <div class="category-img-wrap">
                        <?php if($category->image): ?>
                            <img src="<?php echo e(asset('storage/' . $category->image)); ?>" alt="<?php echo e($category->category_name); ?>">
                        <?php else: ?>
                            <div style="width:100%;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;font-size:44px;background:var(--gray-light);">📱</div>
                        <?php endif; ?>
                    </div>
                    <span class="category-name"><?php echo e($category->category_name); ?></span>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <?php $__currentLoopData = [['icon'=>'🔌','name'=>'Chargers'],['icon'=>'🔋','name'=>'Power Banks'],['icon'=>'🔗','name'=>'Cables'],['icon'=>'📱','name'=>'Casing']]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dummy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <a href="#" class="category-card" data-aos="zoom-in" data-aos-delay="50">
                    <div class="category-img-wrap">
                        <div style="width:100%;aspect-ratio:1/1;display:flex;align-items:center;justify-content:center;font-size:44px;background:var(--gray-light);"><?php echo e($dummy['icon']); ?></div>
                    </div>
                    <span class="category-name"><?php echo e($dummy['name']); ?></span>
                </a>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php endif; ?>
            </div>
        </div>
    </section>

    
    <section data-aos="fade-up" style="margin-top: 48px;">
        <div class="section-header">
            <div>
                <h2 class="section-title">Produk Terbaru</h2>
                <p class="section-sub">Produk produk yang akan memmbuat hari mu lebih berwarna.</p>
            </div>
            <a href="<?php echo e(route('products.index')); ?>" class="see-all">Lihat Semua <span class="see-all-arrow"></span></a>
        </div>

        
        <div class="products-grid">
            <?php $__empty_1 = true; $__currentLoopData = $latestProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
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
                    <div class="product-footer">
                        <span class="product-price">Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></span>
                        <?php if(auth()->guard()->check()): ?>
                        <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="add-cart-form">
                            <?php echo csrf_field(); ?>
                            <input type="hidden" name="product_id" value="<?php echo e($product->product_id); ?>">
                            <input type="hidden" name="quantity" value="1">
                            <button type="submit" class="add-cart-btn" title="Tambah ke keranjang">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                            </button>
                        </form>
                        <?php else: ?>
                        <a href="<?php echo e(route('login')); ?>" class="add-cart-btn">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            
            <?php $__currentLoopData = [
                ['cat'=>'Charger','name'=>'Charger Fast Charging 33W','price'=>'40.000','icon'=>'🔌'],
                ['cat'=>'Casing','name'=>'Case iPhone 15 Pro Transparan','price'=>'45.000','icon'=>'📱'],
                ['cat'=>'Power Bank','name'=>'PowerBank 20000mAh USB-C','price'=>'120.000','icon'=>'🔋'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $dummy): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="product-card" data-aos="fade-up" data-aos-delay="100">
                <div class="product-img-wrap"><div class="product-img-placeholder"><?php echo e($dummy['icon']); ?></div></div>
                <div class="product-info">
                    <p class="product-cat"><?php echo e($dummy['cat']); ?></p>
                    <p class="product-name"><?php echo e($dummy['name']); ?></p>
                    <div class="product-footer">
                        <span class="product-price">Rp<?php echo e($dummy['price']); ?></span>
                        <a href="<?php echo e(route('login')); ?>" class="add-cart-btn">
                            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/><path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/></svg>
                        </a>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            <?php endif; ?>
        </div>
    </section>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
let current = 0, total = <?php echo e($totalSlides); ?>;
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/welcome.blade.php ENDPATH**/ ?>