

<?php $__env->startSection('title', 'Keranjang Belanja'); ?>
<?php $__env->startSection('content'); ?>

<div class="cart-page">
    <h1 class="cart-page-title">🛒 Keranjang Belanja</h1>

    <?php if(session('success')): ?>
        <div class="cart-alert-success"><?php echo e(session('success')); ?></div>
    <?php endif; ?>
    <?php if(session('error')): ?>
        <div class="cart-alert-error"><?php echo e(session('error')); ?></div>
    <?php endif; ?>

    <?php if($carts->isEmpty()): ?>
        <div class="cart-empty-state">
            <p style="font-size:56px; margin-bottom:16px;">🛒</p>
            <p style="font-size:18px; font-weight:700; margin-bottom:8px;">Keranjang masih kosong</p>
            <p style="color:var(--gray-dark); margin-bottom:24px;">Yuk belanja aksesori HP favoritmu!</p>
            <a href="<?php echo e(route('products.index')); ?>" class="btn-beli-sekarang"
               style="display:inline-flex; width:auto; padding:12px 28px; text-decoration:none;">
                Mulai Belanja
            </a>
        </div>
    <?php else: ?>
    <div class="cart-layout">
        
        <div>
            <div class="cart-table-card">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>PRODUK</th>
                            <th>HARGA</th>
                            <th>QTY</th>
                            <th>SUBTOTAL</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            
                            <td>
                                <div class="cart-product-cell">
                                    <?php if($cart->product && $cart->product->image): ?>
                                        <img src="<?php echo e(asset('storage/' . $cart->product->image)); ?>"
                                             class="cart-product-thumb" alt="<?php echo e($cart->product->product_name); ?>">
                                    <?php else: ?>
                                        <div class="cart-product-thumb cart-thumb-placeholder">📦</div>
                                    <?php endif; ?>
                                    <div>
                                        <p class="cart-product-name">
                                            <?php echo e($cart->product->product_name ?? 'Produk dihapus'); ?>

                                        </p>
                                        <p class="cart-product-cat">
                                            <?php echo e($cart->product->category->category_name ?? ''); ?>

                                        </p>
                                        
                                        <?php if($cart->selected_color): ?>
                                        <div style="display:flex; align-items:center; gap:6px; margin-top:4px;">
                                            <?php
                                            $colorMap = [
                                                'hitam'=>'#1a1a1a','putih'=>'#f0f0f0','merah'=>'#ef4444',
                                                'biru'=>'#3b82f6','hijau'=>'#22c55e','kuning'=>'#eab308',
                                                'pink'=>'#ec4899','ungu'=>'#a855f7','orange'=>'#f97316',
                                                'abu'=>'#9ca3af','silver'=>'#c0c0c0','gold'=>'#d4af37',
                                                'navy'=>'#1e3a8a','tosca'=>'#14b8a6',
                                            ];
                                            $hex = $colorMap[strtolower($cart->selected_color)] ?? '#CBD5E1';
                                            ?>
                                            <span style="width:12px;height:12px;border-radius:50%;background:<?php echo e($hex); ?>;border:1.5px solid rgba(0,0,0,0.15);display:inline-block;"></span>
                                            <span style="font-size:12px; color:var(--gray-dark);"><?php echo e($cart->selected_color); ?></span>
                                        </div>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>

                            
                            <td class="cart-td-price">
                                Rp<?php echo e(number_format($cart->product->price ?? 0, 0, ',', '.')); ?>

                            </td>

                            
                            <td>
                                <form action="<?php echo e(route('cart.update', $cart->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                    <div class="cart-qty-control">
                                        <button type="button"
                                                onclick="updateQty(this, -1, <?php echo e($cart->product->stok ?? 99); ?>)">−</button>
                                        <input type="number" name="quantity"
                                               class="cart-qty-input"
                                               value="<?php echo e($cart->quantity); ?>"
                                               min="1" max="<?php echo e($cart->product->stok ?? 99); ?>"
                                               onchange="this.form.submit()">
                                        <button type="button"
                                                onclick="updateQty(this, 1, <?php echo e($cart->product->stok ?? 99); ?>)">+</button>
                                    </div>
                                </form>
                            </td>

                            
                            <td class="cart-td-subtotal">
                                Rp<?php echo e(number_format(($cart->product->price ?? 0) * $cart->quantity, 0, ',', '.')); ?>

                            </td>

                            
                            <td>
                                <form action="<?php echo e(route('cart.remove', $cart->id)); ?>" method="POST">
                                    <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                    <button type="submit" class="cart-remove-btn" title="Hapus">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
                <div class="cart-back-wrap">
                    <a href="<?php echo e(route('products.index')); ?>" class="cart-back-link">← Lanjut Belanja</a>
                </div>
            </div>

            
            <div class="cart-mobile-cards">
                <?php $__currentLoopData = $carts; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cart): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $colorMap = [
                        'hitam'=>'#1a1a1a','putih'=>'#f0f0f0','merah'=>'#ef4444',
                        'biru'=>'#3b82f6','hijau'=>'#22c55e','kuning'=>'#eab308',
                        'pink'=>'#ec4899','ungu'=>'#a855f7','orange'=>'#f97316',
                        'abu'=>'#9ca3af','silver'=>'#c0c0c0','gold'=>'#d4af37',
                        'navy'=>'#1e3a8a','tosca'=>'#14b8a6',
                    ];
                ?>
                <div class="cart-mobile-card">
                    <?php if($cart->product && $cart->product->image): ?>
                        <img src="<?php echo e(asset('storage/' . $cart->product->image)); ?>"
                             class="cart-mobile-card-img" alt="<?php echo e($cart->product->product_name); ?>">
                    <?php else: ?>
                        <div class="cart-mobile-card-img-placeholder">📦</div>
                    <?php endif; ?>
                    <div class="cart-mobile-card-info">
                        <p class="cart-mobile-card-name"><?php echo e($cart->product->product_name ?? 'Produk dihapus'); ?></p>
                        <p class="cart-mobile-card-cat"><?php echo e($cart->product->category->category_name ?? ''); ?></p>
                        <?php if($cart->selected_color): ?>
                            <div style="display:flex;align-items:center;gap:5px;margin-bottom:4px;">
                                <span style="width:10px;height:10px;border-radius:50%;background:<?php echo e($colorMap[strtolower($cart->selected_color)] ?? '#CBD5E1'); ?>;border:1px solid rgba(0,0,0,0.1);display:inline-block;"></span>
                                <span style="font-size:11px;color:var(--gray-dark);"><?php echo e($cart->selected_color); ?></span>
                            </div>
                        <?php endif; ?>
                        <p class="cart-mobile-card-price">Rp<?php echo e(number_format(($cart->product->price ?? 0) * $cart->quantity, 0, ',', '.')); ?></p>
                        <div class="cart-mobile-card-bottom">
                            <form action="<?php echo e(route('cart.update', $cart->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                                <div class="cart-qty-control">
                                    <button type="button"
                                            onclick="updateQty(this, -1, <?php echo e($cart->product->stok ?? 99); ?>)">−</button>
                                    <input type="number" name="quantity"
                                           class="cart-qty-input"
                                           value="<?php echo e($cart->quantity); ?>"
                                           min="1" max="<?php echo e($cart->product->stok ?? 99); ?>"
                                           onchange="this.form.submit()">
                                    <button type="button"
                                            onclick="updateQty(this, 1, <?php echo e($cart->product->stok ?? 99); ?>)">+</button>
                                </div>
                            </form>
                            <form action="<?php echo e(route('cart.remove', $cart->id)); ?>" method="POST">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="cart-mobile-card-remove" title="Hapus">🗑️</button>
                            </form>
                        </div>
                    </div>
                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <a href="<?php echo e(route('products.index')); ?>" class="cart-back-link" style="margin-top:8px;">← Lanjut Belanja</a>
            </div>
        </div>

        
        <div class="cart-summary-card">
            <h3 class="cart-summary-title">Ringkasan Pesanan</h3>
            <div class="cart-summary-rows">
                <div class="cart-summary-row">
                    <span>Subtotal (<?php echo e($carts->sum('quantity')); ?> item)</span>
                    <span>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></span>
                </div>
                <div class="cart-summary-row">
                    <span>Ongkos Kirim</span>
                    <span style="color:var(--orange); font-weight:600;">Dihitung saat checkout</span>
                </div>
            </div>
            <div class="cart-summary-divider"></div>
            <div class="cart-summary-total">
                <span>Total</span>
                <span>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></span>
            </div>
            <a href="<?php echo e(route('checkout.index')); ?>" class="btn-checkout-cart">
                Lanjut ke Checkout →
            </a>
            <p style="font-size:12px; color:var(--gray-mid); text-align:center; margin-top:12px;">
                🔒 Pembayaran aman via Midtrans
            </p>
        </div>
    </div>
    <?php endif; ?>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function updateQty(btn, delta, maxStock) {
    const form  = btn.closest('form');
    const input = form.querySelector('input[name="quantity"]');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > maxStock) val = maxStock;
    input.value = val;
    form.submit();
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/cart/index.blade.php ENDPATH**/ ?>