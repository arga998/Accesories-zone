

<?php $__env->startSection('title', 'Pesanan Saya'); ?>
<?php $__env->startSection('content'); ?>

<div class="customer-orders-page">

    
    <div class="customer-orders-header">
        <div class="customer-orders-header-inner">
            <h1 class="customer-orders-title">📦 Pesanan Saya</h1>
            <p class="customer-orders-sub">Lacak semua pesanan dan status pembayaranmu</p>
        </div>
    </div>

    <div class="customer-orders-content">

        <?php if(session('success')): ?>
            <div class="cart-alert-success" style="margin-bottom:20px;"><?php echo e(session('success')); ?></div>
        <?php endif; ?>

        <?php if($orders->isEmpty()): ?>
            
            <div class="orders-empty-state">
                <div class="orders-empty-icon">🛍️</div>
                <h3>Belum ada pesanan</h3>
                <p>Yuk mulai belanja aksesori handphone favoritmu!</p>
                <a href="<?php echo e(route('products.index')); ?>" class="btn-beli-sekarang"
                   style="display:inline-flex; width:auto; padding:14px 32px; text-decoration:none; margin-top:8px;">
                    Mulai Belanja
                </a>
            </div>
        <?php else: ?>
            
            <div class="orders-list">
                <?php $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="order-card">

                    
                    <div class="order-card-header">
                        <div class="order-card-id-wrap">
                            <span class="order-card-id">
                                #ORD-<?php echo e(str_pad($order->order_id, 3, '0', STR_PAD_LEFT)); ?>

                            </span>
                            <span class="order-card-date">
                                <?php echo e(\Carbon\Carbon::parse($order->order_date)->format('d M Y')); ?>

                            </span>
                        </div>
                        <div class="order-card-status-wrap">
                            <span class="status-badge status-<?php echo e($order->payment_status); ?>">
                                <?php if($order->payment_status === 'pending'): ?> ⏳
                                <?php elseif($order->payment_status === 'completed'): ?> ✅
                                <?php elseif($order->payment_status === 'cancelled'): ?> ❌
                                <?php else: ?> 🔄
                                <?php endif; ?>
                                <?php echo e(ucfirst($order->payment_status)); ?>

                            </span>
                        </div>
                    </div>

                    
                    <div class="order-card-items">
                        <?php $__empty_1 = true; $__currentLoopData = $order->details; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $detail): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <div class="order-item-row">
                            
                            <div class="order-item-img-wrap">
                                <?php if($detail->product && $detail->product->image): ?>
                                    <img src="<?php echo e(asset('storage/' . $detail->product->image)); ?>"
                                         alt="<?php echo e($detail->product->product_name); ?>"
                                         class="order-item-img">
                                <?php else: ?>
                                    <div class="order-item-img-placeholder">📦</div>
                                <?php endif; ?>
                            </div>

                            
                            <div class="order-item-info">
                                <p class="order-item-name">
                                    <?php echo e($detail->product->product_name ?? 'Produk telah dihapus'); ?>

                                </p>
                                <p class="order-item-qty">
                                    <?php echo e($detail->jumlah); ?> × Rp<?php echo e(number_format($detail->price, 0, ',', '.')); ?>

                                </p>
                            </div>

                            
                            <div class="order-item-subtotal">
                                Rp<?php echo e(number_format($detail->sub_total, 0, ',', '.')); ?>

                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <p style="color:var(--gray-mid); font-size:13px; padding:12px 0;">
                            Detail pesanan tidak tersedia
                        </p>
                        <?php endif; ?>
                    </div>

                    
                    <div class="order-card-footer">
                        <div class="order-card-meta">
                            <?php if($order->payment_method && $order->payment_method !== 'Pending'): ?>
                            <span class="order-meta-item">
                                💳 <?php echo e($order->payment_method); ?>

                            </span>
                            <?php endif; ?>
                            <?php if($order->payment_date): ?>
                            <span class="order-meta-item">
                                📅 Dibayar: <?php echo e(\Carbon\Carbon::parse($order->payment_date)->format('d M Y')); ?>

                            </span>
                            <?php endif; ?>
                        </div>
                        <div class="order-card-total">
                            <span class="order-total-label">Total</span>
                            <span class="order-total-amount">
                                Rp<?php echo e(number_format($order->total_price, 0, ',', '.')); ?>

                            </span>
                        </div>
                    </div>

                    
                    <?php if($order->shipping_address): ?>
                    <div style="padding:12px 20px; background:#F8FAFC; border-top:1px solid var(--gray-border);">
                        <p style="font-size:11px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">ALAMAT PENGIRIMAN</p>
                        <p style="font-size:13px; color:var(--text);">
                            <?php echo e($order->receiver_name ?? ''); ?>

                            <?php if($order->receiver_phone): ?> · <?php echo e($order->receiver_phone); ?><?php endif; ?>
                        </p>
                        <p style="font-size:13px; color:var(--gray-dark);"><?php echo e($order->shipping_address); ?></p>
                    </div>
                    <?php endif; ?>


                </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

            
            <div class="orders-pagination">
                <?php echo e($orders->links()); ?>

            </div>
        <?php endif; ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/orders/index.blade.php ENDPATH**/ ?>