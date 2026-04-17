

<?php $__env->startSection('title', 'Pembayaran'); ?>
<?php $__env->startSection('content'); ?>

<div class="success-page">

    <div style="font-size:48px; margin-bottom:16px;">💳</div>
    <h1 class="success-page-title">Selesaikan Pembayaran</h1>
    <p class="success-page-sub">
        Order #ORD-<?php echo e(str_pad($order->order_id, 3, '0', STR_PAD_LEFT)); ?>

    </p>

    <div class="success-detail-card">
        <div class="success-detail-row">
            <span class="success-detail-label">TOTAL PEMBAYARAN</span>
            <span class="success-detail-value"
                  style="font-size:20px; color:var(--orange); font-weight:900;">
                Rp<?php echo e(number_format($order->total_price, 0, ',', '.')); ?>

            </span>
        </div>
        <div class="success-detail-divider"></div>
        <div class="success-detail-row">
            <span class="success-detail-label">ID PESANAN</span>
            <span class="success-detail-value">
                #ORD-<?php echo e(str_pad($order->order_id, 3, '0', STR_PAD_LEFT)); ?>

            </span>
        </div>
        <div class="success-detail-divider"></div>
        <div class="success-detail-row">
            <span class="success-detail-label">STATUS</span>
            <span class="status-badge status-<?php echo e($order->payment_status); ?>">
                <?php echo e(ucfirst($order->payment_status)); ?>

            </span>
        </div>
        <div class="success-detail-divider"></div>
        <div class="success-detail-row">
            <span class="success-detail-label">METODE</span>
            <span class="success-detail-value" style="color:var(--gray-dark); font-size:13px;">
                Transfer Bank · E-Wallet · Kartu Kredit · QRIS
            </span>
        </div>
    </div>

    <?php if($order->snap_token): ?>
        <button id="pay-button" class="btn-buat-pesanan"
                style="width:100%; max-width:400px; font-size:16px; padding:16px; margin-bottom:12px;">
            💳 Bayar Sekarang
        </button>
        <p style="font-size:12px; color:var(--gray-mid); margin-bottom:20px;">
            Didukung oleh Midtrans · Transfer Bank · E-Wallet · Kartu Kredit · QRIS
        </p>
    <?php else: ?>
        <div style="background:#fef3c7; border:1px solid #fde68a; border-radius:10px; padding:16px; margin-bottom:20px; max-width:400px; text-align:left;">
            <p style="font-size:13px; color:#92400e; font-weight:600; margin-bottom:4px;">⚠️ Pembayaran belum tersedia</p>
            <p style="font-size:12px; color:#92400e;">
                Snap token belum berhasil dibuat. Kemungkinan karena koneksi ke Midtrans gagal
                (localhost tidak bisa akses sandbox). Coba deploy ke server atau gunakan hotspot HP.
            </p>
        </div>
    <?php endif; ?>

    <a href="<?php echo e(route('orders.index')); ?>"
       style="font-size:13px; color:var(--gray-dark); text-decoration:none;">
        → Lihat semua pesanan
    </a>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<?php if($order->snap_token): ?>
<script src="https://app.sandbox.midtrans.com/snap/snap.js"
        data-client-key="<?php echo e(config('midtrans.client_key')); ?>"></script>
<script>
const snapToken  = '<?php echo e($order->snap_token); ?>';
const successUrl = '<?php echo e(route('checkout.success', $order->order_id)); ?>';

function openSnap() {
    snap.pay(snapToken, {
        onSuccess: function(result) {
            // Midtrans sukses → ke halaman success
            // Controller success() akan cek status ke Midtrans dan simpan payment_method
            window.location.href = successUrl;
        },
        onPending: function(result) {
            // Pending (user pilih bank transfer tapi belum bayar)
            window.location.href = successUrl;
        },
        onError: function(result) {
            alert('Pembayaran gagal! Silakan coba lagi.');
            console.error(result);
        },
        onClose: function() {
            // User tutup popup — tidak redirect, biarkan user di halaman ini
            console.log('Popup ditutup oleh user');
        }
    });
}

// Auto buka saat halaman load
document.addEventListener('DOMContentLoaded', function() {
    setTimeout(openSnap, 500); // delay sedikit agar Snap JS fully loaded
});

// Tombol manual
document.getElementById('pay-button').addEventListener('click', openSnap);
</script>
<?php endif; ?>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/checkout/payment.blade.php ENDPATH**/ ?>