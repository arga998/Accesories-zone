
<?php $__env->startSection('title', 'Semua Produk'); ?>
<?php $__env->startSection('content'); ?>

<div class="products-page">

    
    <div class="mobile-filter-toggle" style="margin-bottom: 16px;">
        <button type="button" onclick="toggleMobileFilter()" style="width:100%; padding: 12px; background: var(--white); border: 1px solid var(--gray-border); border-radius: 8px; font-size: 14px; font-weight: 600; font-family: var(--font-main); cursor: pointer; text-align: left; display: flex; align-items: center; gap: 8px; color: var(--text);">
            <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><polygon points="22 3 2 3 10 12.46 10 19 14 21 14 12.46 22 3"></polygon></svg>
            Filter & Urutkan
        </button>
    </div>

    <aside class="filter-sidebar" id="mobileFilterPanel">
        <form action="<?php echo e(route('products.index')); ?>" method="GET" id="filterForm">

            <div class="filter-accordion-item open">
                <div class="filter-accordion-header" onclick="toggleFilterSection(this)">
                    <span>Kategori</span>
                    <span class="chevron">▾</span>
                </div>
                <div class="filter-accordion-body">
                    <label class="filter-option">
                        <input type="radio" name="category" value=""
                               <?php echo e(!request('category') ? 'checked' : ''); ?>

                               onchange="document.getElementById('filterForm').submit()">
                        <span>Semua Kategori</span>
                    </label>
                    <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <label class="filter-option <?php echo e(request('category') == $category->category_id ? 'active' : ''); ?>">
                        <input type="radio" name="category" value="<?php echo e($category->category_id); ?>"
                               <?php echo e(request('category') == $category->category_id ? 'checked' : ''); ?>

                               onchange="document.getElementById('filterForm').submit()">
                        <span><?php echo e($category->category_name); ?></span>
                        <span class="filter-count"><?php echo e($category->products_count); ?></span>
                    </label>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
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
                                   value="<?php echo e(request('min_price')); ?>" class="price-input">
                        </div>
                        <span class="filter-price-dash">—</span>
                        <div class="filter-price-input-wrap">
                            <span class="filter-price-prefix">Rp</span>
                            <input type="number" name="max_price" placeholder="Max"
                                   value="<?php echo e(request('max_price')); ?>" class="price-input">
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
                        <option value="latest"     <?php echo e(request('sort','latest')==='latest'    ? 'selected' : ''); ?>>Terbaru</option>
                        <option value="price_asc"  <?php echo e(request('sort')==='price_asc'          ? 'selected' : ''); ?>>Harga Terendah</option>
                        <option value="price_desc" <?php echo e(request('sort')==='price_desc'         ? 'selected' : ''); ?>>Harga Tertinggi</option>
                    </select>
                </div>
            </div>

            <div style="padding: 16px;">
                <button type="submit" class="filter-apply-btn">Terapkan Filter</button>
                <?php if(request('min_price') || request('max_price') || request('category') || request('sort')): ?>
                    <a href="<?php echo e(route('products.index')); ?>" class="filter-reset-all">× Reset Filter</a>
                <?php endif; ?>
            </div>

        </form>
    </aside>

    
    <div class="products-main">
        <div class="products-page-header">
            <h1 class="section-title">
                <?php if(request('category')): ?>
                    <?php echo e($categories->firstWhere('category_id', request('category'))->category_name ?? 'Produk'); ?>

                <?php else: ?>
                    Semua Produk
                <?php endif; ?>
            </h1>
            <p class="section-sub"><?php echo e($products->total()); ?> produk ditemukan</p>
        </div>

        <?php if($products->isEmpty()): ?>
            <div class="products-empty">
                <p style="font-size:48px; margin-bottom:16px;">🔍</p>
                <p style="font-size:16px; font-weight:600; margin-bottom:8px;">Produk tidak ditemukan</p>
                <p style="color:var(--gray-dark); margin-bottom:20px;">Coba ubah filter atau kata kunci</p>
                <a href="<?php echo e(route('products.index')); ?>" style="color:var(--orange); font-weight:600;">Reset Filter</a>
            </div>
        <?php else: ?>
            
            <div class="products-grid products-grid-catalog">
                <?php $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="product-card">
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
                        <p class="product-cat"><?php echo e($product->category->category_name ?? '-'); ?></p>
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
                                    <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <circle cx="9" cy="21" r="1"/><circle cx="20" cy="21" r="1"/>
                                        <path d="M1 1h4l2.68 13.39a2 2 0 0 0 2 1.61h9.72a2 2 0 0 0 2-1.61L23 6H6"/>
                                    </svg>
                                </button>
                            </form>
                            <?php else: ?>
                            <a href="<?php echo e(route('login')); ?>" class="add-cart-btn">
                                <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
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
            <div class="products-pagination"><?php echo e($products->links()); ?></div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/products/index.blade.php ENDPATH**/ ?>