

<?php $__env->startSection('title', 'Checkout'); ?>
<?php $__env->startSection('content'); ?>

<div class="checkout-page">

    <h1 class="checkout-page-title">Checkout</h1>

    <?php if(session('error')): ?>
        <div class="cart-alert-error" style="margin-bottom: 20px;">
            <?php echo e(session('error')); ?>

        </div>
    <?php endif; ?>

    <form action="<?php echo e(route('checkout.process')); ?>" method="POST">
        <?php echo csrf_field(); ?>

        <div class="checkout-layout">

            
            <div class="checkout-left">

                
                <div class="checkout-section-card">
                    <h3 class="checkout-section-title">
                        <span class="checkout-section-icon">👤</span>
                        Data Pelanggan
                    </h3>

                    <div class="checkout-grid-2">
                        <div class="checkout-form-group">
                            <label class="checkout-label">Nama Penerima <span style="color:var(--orange);">*</span></label>
                            <input type="text"
                                   name="receiver_name"
                                   class="checkout-input checkout-input-editable"
                                   value="<?php echo e(old('receiver_name', auth()->user()->name)); ?>"
                                   placeholder="Nama penerima"
                                   required>
                        </div>
                        <div class="checkout-form-group">
                            <label class="checkout-label">Nomor Telepon <span style="color:var(--orange);">*</span></label>
                            <input type="text"
                                   name="phone"
                                   class="checkout-input checkout-input-editable"
                                   value="<?php echo e(old('phone', auth()->user()->phone_number)); ?>"
                                   placeholder="08xxxxxxxxxx"
                                   required>
                        </div>
                    </div>

                    <div class="checkout-form-group">
                        <label class="checkout-label">Alamat Lengkap <span style="color:var(--orange);">*</span></label>
                        <textarea name="address"
                                  class="checkout-input checkout-textarea checkout-input-editable"
                                  rows="3"
                                  placeholder="Jl. contoh No. 123, Kota, Provinsi"
                                  required><?php echo e(old('address', auth()->user()->address)); ?></textarea>
                    </div>

                    <p style="font-size:12px; color:var(--gray-dark); margin-top:4px;">
                        💡 Data diisi otomatis dari profil. Kamu bisa mengubahnya sesuai kebutuhan.
                    </p>
                </div>

                
                <div class="checkout-section-card">
                    <h3 class="checkout-section-title">
                        <span class="checkout-section-icon">💳</span>
                        Metode Pembayaran
                    </h3>

                    <div class="midtrans-info-box">
                        <div class="midtrans-info-logo">
                            <span style="font-size: 32px;">🏦</span>
                        </div>
                        <div class="midtrans-info-text">
                            <p class="midtrans-info-title">Semua Metode Tersedia</p>
                            <p class="midtrans-info-desc">
                                Pilih metode pembayaran favoritmu di langkah selanjutnya
                            </p>
                        </div>
                    </div>

                    <div class="midtrans-methods">
                        <div class="midtrans-method-item">
                            <span>🏦</span>
                            <span>Transfer Bank (BCA, BRI, BNI, Mandiri)</span>
                        </div>
                        <div class="midtrans-method-item">
                            <span>📱</span>
                            <span>E-Wallet (GoPay, OVO, Dana, ShopeePay)</span>
                        </div>
                        <div class="midtrans-method-item">
                            <span>📷</span>
                            <span>QRIS</span>
                        </div>
                        <div class="midtrans-method-item">
                            <span>💳</span>
                            <span>Kartu Kredit / Debit</span>
                        </div>
                    </div>

                    <div class="midtrans-powered">
                        <span>Pembayaran aman diproses oleh</span>
                        <strong>Midtrans</strong>
                    </div>
                </div>

            </div>

            
            <div class="checkout-right">
                <div class="checkout-summary-card">
                    <h3 class="checkout-section-title">
                        <span class="checkout-section-icon">🧾</span>
                        Ringkasan Pesanan
                    </h3>

                    <?php $__currentLoopData = $cartItems; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $item): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="checkout-item-row">
                        <?php if($item->product->image): ?>
                            <img src="<?php echo e(asset('storage/' . $item->product->image)); ?>"
                                 alt="<?php echo e($item->product->product_name); ?>"
                                 class="checkout-item-img">
                        <?php else: ?>
                            <div class="checkout-item-img checkout-item-placeholder">📦</div>
                        <?php endif; ?>
                        <div class="checkout-item-info">
                            <p class="checkout-item-name">
                                <?php echo e(Str::limit($item->product->product_name, 25)); ?>

                            </p>
                            <p style="font-size:11px; color:var(--gray-dark);">
                                ×<?php echo e($item->quantity); ?>

                            </p>
                        </div>
                        <span class="checkout-item-price">
                            Rp<?php echo e(number_format($item->product->price * $item->quantity, 0, ',', '.')); ?>

                        </span>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                    <div class="checkout-sum-divider"></div>

                    <div class="checkout-sum-row">
                        <span>Subtotal</span>
                        <span>Rp<?php echo e(number_format($subtotal, 0, ',', '.')); ?></span>
                    </div>
                    <div class="checkout-sum-row">
                        <span>Pengiriman</span>
                        <span style="color:var(--orange); font-weight:600;">Gratis</span>
                    </div>

                    <div class="checkout-sum-divider"></div>

                    <div class="checkout-total-row">
                        <span>Total Harga</span>
                        <span>Rp<?php echo e(number_format($total, 0, ',', '.')); ?></span>
                    </div>

                    <button type="submit" class="btn-buat-pesanan">
                        Lanjut Pembayaran →
                    </button>

                    <p class="checkout-tos-text">
                        Dengan melanjutkan, kamu menyetujui syarat & ketentuan kami.
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/checkout/index.blade.php ENDPATH**/ ?>