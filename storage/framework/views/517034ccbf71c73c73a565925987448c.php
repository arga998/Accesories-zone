
<?php $__env->startSection('title', $product->product_name); ?>
<?php $__env->startSection('content'); ?>

<div class="product-detail-page">
<div class="product-detail-container">

    
    <div class="product-detail-gallery">

        <div class="product-main-image">
            <?php
                $mainSrc   = $product->image ? asset('storage/' . $product->image) : null;
                $extraImgs = $product->images;
            ?>
            <?php if($mainSrc): ?>
                <img id="mainImg" src="<?php echo e($mainSrc); ?>" alt="<?php echo e($product->product_name); ?>"
                     style="width:100%;height:100%;object-fit:contain;transition:opacity 0.2s;">
            <?php else: ?>
                <div class="product-main-placeholder">📦</div>
            <?php endif; ?>
        </div>

        
        <?php
            $allThumbs = [];
            if ($mainSrc) $allThumbs[] = ['src' => $mainSrc, 'fit' => 'contain'];
            foreach ($extraImgs as $img) {
                $allThumbs[] = ['src' => asset('storage/' . $img->image), 'fit' => 'contain'];
            }
            if (count($allThumbs) === 1 && $mainSrc) {
                $allThumbs[] = ['src' => $mainSrc, 'fit' => 'cover'];
                $allThumbs[] = ['src' => $mainSrc, 'fit' => 'contain'];
            }
            $thumbCount = count($allThumbs);
        ?>

        <?php if($thumbCount > 0): ?>
        <div class="product-thumb-wrapper">
            <?php if($thumbCount > 4): ?>
            <button type="button" class="thumb-arrow thumb-arrow-prev" onclick="scrollThumbs(-1)">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M15 18l-6-6 6-6"/>
                </svg>
            </button>
            <?php endif; ?>

            <div class="product-thumbnails" id="thumbsTrack">
                <?php $__currentLoopData = $allThumbs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $thumb): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="thumb-item <?php echo e($i === 0 ? 'active' : ''); ?>"
                     onclick="changeImage(this, '<?php echo e($thumb['src']); ?>', '<?php echo e($thumb['fit']); ?>')">
                    <img src="<?php echo e($thumb['src']); ?>" alt="foto <?php echo e($i+1); ?>"
                         style="object-fit:<?php echo e($thumb['fit']); ?>;">
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            <?php if($thumbCount > 4): ?>
            <button type="button" class="thumb-arrow thumb-arrow-next" onclick="scrollThumbs(1)">
                <svg width="14" height="14" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path d="M9 18l6-6-6-6"/>
                </svg>
            </button>
            <?php endif; ?>
        </div>
        <?php endif; ?>

    </div>

    
    <div class="product-detail-info">

        <p class="product-cat"><?php echo e($product->category->category_name ?? 'Aksesori'); ?></p>
        <h1 class="product-detail-name"><?php echo e($product->product_name); ?></h1>

        <div class="product-detail-price-wrap">
            <span class="product-detail-price">
                Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?>

            </span>
        </div>

        
        <div class="product-detail-stok-section">
            <p class="product-detail-desc-label">STOK</p>
            <?php if($product->stok == 0): ?>
                <span class="stok-badge stok-habis">Stok Habis</span>
            <?php elseif($product->stok <= 5): ?>
                <span class="stok-badge stok-menipis">Sisa <?php echo e($product->stok); ?> — Segera Habis!</span>
            <?php else: ?>
                <span class="stok-badge stok-tersedia"><?php echo e($product->stok); ?> tersedia</span>
            <?php endif; ?>
        </div>

        
        <?php if($product->colors && count($product->colors) > 0): ?>
        <?php
        $colorMap = [
            'hitam'=>'#1a1a1a','putih'=>'#f0f0f0','merah'=>'#ef4444','biru'=>'#3b82f6',
            'hijau'=>'#22c55e','kuning'=>'#eab308','pink'=>'#ec4899','ungu'=>'#a855f7',
            'orange'=>'#f97316','abu'=>'#9ca3af','abu-abu'=>'#9ca3af','silver'=>'#c0c0c0',
            'gold'=>'#d4af37','rose gold'=>'#b76e79','navy'=>'#1e3a8a','tosca'=>'#14b8a6',
            'coklat'=>'#92400e','krem'=>'#fef9c3','maroon'=>'#7f1d1d',
        ];
        ?>
        <div class="product-color-section">
            <p class="product-detail-desc-label">
                WARNA — <span id="selectedColorLabel"
                    style="color:var(--orange);font-weight:700;text-transform:none;letter-spacing:0;font-size:13px;">
                    Belum dipilih
                </span>
            </p>
            <div class="product-color-options" id="colorOptions">
                <?php $__currentLoopData = $product->colors; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $color): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php $hex = $colorMap[strtolower($color)] ?? '#CBD5E1'; ?>
                <button type="button"
                        class="color-btn"
                        data-color="<?php echo e($color); ?>"
                        title="<?php echo e($color); ?>"
                        onclick="selectColor(this, '<?php echo e($color); ?>')"
                        style="background:<?php echo e($hex); ?>;">
                </button>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>
            
            <p id="colorError"
               style="font-size:12px; color:#ef4444; margin-top:4px; display:none;">
                ⚠️ Pilih warna terlebih dahulu!
            </p>
        </div>
        <?php endif; ?>

        
        <?php if($product->description): ?>
        <div class="product-detail-desc-wrap">
            <p class="product-detail-desc-label">DESKRIPSI</p>
            <div class="product-desc-collapse" id="descCollapse">
                <div class="product-detail-desc-text" id="descText">
                    <?php echo nl2br(e($product->description)); ?>

                </div>
                <div class="desc-fade" id="descFade"></div>
            </div>
            <button class="desc-toggle-btn" id="descToggle" onclick="toggleDesc()">
                Lihat selengkapnya ▾
            </button>
        </div>
        <?php endif; ?>

        
        <?php if($product->stok > 0): ?>
            <?php if(auth()->guard()->check()): ?>
            <div class="product-buy-section">
                <div class="product-qty-wrap" style="border-top:none; padding-top:0;">
                    <p class="product-detail-desc-label">KUANTITAS</p>
                    <div class="product-qty-control">
                        <button type="button" onclick="changeQty(-1)">−</button>
                        <input type="number" id="qtyInput" value="1" min="1" max="<?php echo e($product->stok); ?>">
                        <button type="button" onclick="changeQty(1)">+</button>
                    </div>
                </div>

                
                <form action="<?php echo e(route('cart.add')); ?>" method="POST" id="addCartForm" class="add-cart-form">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id"     value="<?php echo e($product->product_id); ?>">
                    <input type="hidden" name="quantity"       id="cartQty" value="1">
                    
                    <input type="hidden" name="selected_color" id="cartColor" value="">
                </form>

                
                <form action="<?php echo e(route('cart.add')); ?>" method="POST" id="buyNowForm">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="product_id"       value="<?php echo e($product->product_id); ?>">
                    <input type="hidden" name="quantity"         id="buyNowQty" value="1">
                    <input type="hidden" name="selected_color"   id="buyNowColor" value="">
                    <input type="hidden" name="redirect_checkout" value="1">
                </form>

                <div class="product-action-btns">
                    <button type="button" class="btn-beli-sekarang" onclick="handleBuyNow()">
                        Beli Sekarang
                    </button>
                    <button type="button" class="btn-masukkan-keranjang" onclick="handleAddCart()">
                        🛒 Keranjang
                    </button>
                </div>
            </div>
            <?php else: ?>
            <div style="margin-top:20px;">
                <a href="<?php echo e(route('login')); ?>" class="btn-beli-sekarang"
                   style="display:block;text-align:center;text-decoration:none;">
                    Login untuk Beli
                </a>
            </div>
            <?php endif; ?>
        <?php else: ?>
            <div style="margin-top:20px;">
                <button class="btn-masukkan-keranjang" disabled
                        style="opacity:0.5;cursor:not-allowed;width:100%;">
                    Stok Habis
                </button>
            </div>
        <?php endif; ?>

    </div>
</div>


<?php if($relatedProducts->count() > 0): ?>
<div class="featured-products-section">
    <div class="section-header">
        <div>
            <h2 class="section-title">Produk Serupa</h2>
            <p class="section-sub">Pilihan produk lain di kategori yang sama.</p>
        </div>
        <a href="<?php echo e(route('products.index')); ?>" class="see-all">
            Lihat Semua <span class="see-all-arrow"></span>
        </a>
    </div>
    <div class="products-grid" id="featuredGrid">
        <?php $__currentLoopData = $relatedProducts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $related): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="product-card <?php echo e($i >= 4 ? 'product-card-hidden extra-product' : ''); ?>">
            <a href="<?php echo e(route('products.show', $related->product_id)); ?>">
                <div class="product-img-wrap">
                    <?php if($related->image): ?>
                        <img src="<?php echo e(asset('storage/' . $related->image)); ?>"
                             alt="<?php echo e($related->product_name); ?>" loading="lazy">
                    <?php else: ?>
                        <div class="product-img-placeholder">📦</div>
                    <?php endif; ?>
                </div>
            </a>
            <div class="product-info">
                <p class="product-cat"><?php echo e($related->category->category_name ?? '-'); ?></p>
                <a href="<?php echo e(route('products.show', $related->product_id)); ?>">
                    <p class="product-name"><?php echo e($related->product_name); ?></p>
                </a>
                <div class="product-footer">
                    <span class="product-price">Rp<?php echo e(number_format($related->price, 0, ',', '.')); ?></span>
                    <?php if(auth()->guard()->check()): ?>
                    <form action="<?php echo e(route('cart.add')); ?>" method="POST" class="add-cart-form">
                        <?php echo csrf_field(); ?>
                        <input type="hidden" name="product_id" value="<?php echo e($related->product_id); ?>">
                        <input type="hidden" name="quantity" value="1">
                        <button type="submit" class="add-cart-btn">
                            <svg width="18" height="18" fill="none" stroke="currentColor"
                                 stroke-width="2" viewBox="0 0 24 24">
                                <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                                <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                            </svg>
                        </button>
                    </form>
                    <?php else: ?>
                    <a href="<?php echo e(route('login')); ?>" class="add-cart-btn">
                        <svg width="18" height="18" fill="none" stroke="currentColor"
                             stroke-width="2" viewBox="0 0 24 24">
                            <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                            <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                        </svg>
                    </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
    </div>
    <?php if($relatedProducts->count() > 4): ?>
    <div style="text-align:center; margin-top:32px;">
        <button class="btn-load-more" id="loadMoreBtn" onclick="loadMore()">
            Tampilkan Lebih Banyak ▾
        </button>
    </div>
    <?php endif; ?>
</div>
<?php endif; ?>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// ─── Apakah produk punya pilihan warna? ───────────────────
const hasColors = <?php echo e($product->colors && count($product->colors) > 0 ? 'true' : 'false'); ?>;
let selectedColor = '';

// ─── Pilih Warna ───────────────────────────────────────────
function selectColor(btn, colorName) {
    document.querySelectorAll('.color-btn').forEach(b => b.classList.remove('selected'));
    btn.classList.add('selected');
    selectedColor = colorName;
    document.getElementById('selectedColorLabel').textContent = colorName;
    // Sembunyikan error
    const err = document.getElementById('colorError');
    if (err) err.style.display = 'none';
}

// ─── Validasi Warna ────────────────────────────────────────
function validateColor() {
    if (hasColors && !selectedColor) {
        const err = document.getElementById('colorError');
        if (err) err.style.display = 'block';
        // Scroll ke pilihan warna
        document.getElementById('colorOptions')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
        return false;
    }
    return true;
}

// ─── Tambah ke Keranjang ───────────────────────────────────
function handleAddCart() {
    if (!validateColor()) return;
    const qty = document.getElementById('qtyInput').value;
    document.getElementById('cartQty').value   = qty;
    document.getElementById('cartColor').value = selectedColor;
    document.getElementById('addCartForm').submit();
}

// ─── Beli Sekarang ─────────────────────────────────────────
function handleBuyNow() {
    if (!validateColor()) return;
    const qty = document.getElementById('qtyInput').value;
    document.getElementById('buyNowQty').value   = qty;
    document.getElementById('buyNowColor').value = selectedColor;
    document.getElementById('buyNowForm').submit();
}

// ─── Qty ───────────────────────────────────────────────────
function changeQty(delta) {
    const input = document.getElementById('qtyInput');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > parseInt(input.max)) val = parseInt(input.max);
    input.value = val;
}

// ─── Ganti Gambar ──────────────────────────────────────────
function changeImage(el, src, fit) {
    const img = document.getElementById('mainImg');
    if (!img) return;
    img.style.opacity = '0';
    setTimeout(() => {
        img.src = src;
        img.style.objectFit = fit || 'contain';
        img.style.opacity   = '1';
    }, 150);
    document.querySelectorAll('.thumb-item').forEach(t => t.classList.remove('active'));
    el.classList.add('active');
}

// ─── Thumbnail Scroll ──────────────────────────────────────
function scrollThumbs(dir) {
    const track = document.getElementById('thumbsTrack');
    if (track) track.scrollBy({ left: dir * 180, behavior: 'smooth' });
}

// ─── Deskripsi Collapse ────────────────────────────────────
let descExpanded = false;
function toggleDesc() {
    const wrap = document.getElementById('descCollapse');
    const fade = document.getElementById('descFade');
    const btn  = document.getElementById('descToggle');
    descExpanded = !descExpanded;
    if (descExpanded) {
        wrap.style.maxHeight = 'none';
        fade.style.display   = 'none';
        btn.textContent      = 'Sembunyikan ▴';
    } else {
        wrap.style.maxHeight = '120px';
        fade.style.display   = 'block';
        btn.textContent      = 'Lihat selengkapnya ▾';
    }
}
window.addEventListener('DOMContentLoaded', () => {
    const text = document.getElementById('descText');
    const wrap = document.getElementById('descCollapse');
    if (wrap && text && text.scrollHeight <= 120) {
        const fade = document.getElementById('descFade');
        const btn  = document.getElementById('descToggle');
        if (fade) fade.style.display = 'none';
        if (btn)  btn.style.display  = 'none';
    }
});

// ─── Load More ─────────────────────────────────────────────
let loaded = false;
function loadMore() {
    const extras = document.querySelectorAll('.extra-product');
    const btn    = document.getElementById('loadMoreBtn');
    if (!loaded) {
        extras.forEach(c => c.classList.remove('product-card-hidden'));
        btn.textContent = 'Sembunyikan ▴';
        loaded = true;
    } else {
        extras.forEach(c => c.classList.add('product-card-hidden'));
        btn.textContent = 'Tampilkan Lebih Banyak ▾';
        loaded = false;
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/products/show.blade.php ENDPATH**/ ?>