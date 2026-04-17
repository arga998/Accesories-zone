

<?php $__env->startSection('title', 'Informasi Pengiriman – Accecories Zone'); ?>
<?php $__env->startSection('content'); ?>

<div class="static-page">

    <div class="static-page-hero">
        <h1>🚚 Informasi Pengiriman</h1>
        <p>Semua yang perlu kamu tahu tentang pengiriman produk kami</p>
    </div>

    <div class="static-section">
        <h2>Kurir Tersedia</h2>
        <div class="info-table">
            <?php $__currentLoopData = [
                ['JNE', 'Regular (REG), YES, OKE'],
                ['J&T Express', 'Regular, Express'],
                ['SiCepat', 'HALU, BUNGKUS, BEST'],
                ['Anteraja', 'Regular, Same Day'],
                ['POS Indonesia', 'Pos Reguler, Pos Kilat Khusus'],
                ['SPX (Shopee Express)', 'Standard, Express'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="info-table-row">
                <span class="info-table-label"><?php echo e($k[0]); ?></span>
                <span class="info-table-value"><?php echo e($k[1]); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="static-section">
        <h2>Estimasi Pengiriman</h2>
        <div class="info-table">
            <?php $__currentLoopData = [
                ['Reguler', '2–5 hari kerja', 'Sesuai tarif kurir'],
                ['Express', '1–2 hari kerja', 'Lebih mahal dari reguler'],
                ['Same Day', 'Hari yang sama', 'Area tertentu saja'],
            ]; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $k): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="info-table-row">
                <span class="info-table-label"><?php echo e($k[0]); ?></span>
                <span class="info-table-value"><?php echo e($k[1]); ?> — <?php echo e($k[2]); ?></span>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>

    <div class="static-section">
        <h2>Biaya Pengiriman</h2>
        <p>Biaya pengiriman dihitung otomatis berdasarkan berat produk dan lokasi tujuan saat checkout. <strong>Gratis ongkir</strong> untuk pembelian minimum <strong>Rp100.000</strong> ke area tertentu.</p>
    </div>

    <div class="static-section">
        <h2>Area Pengiriman</h2>
        <p>Kami melayani pengiriman ke seluruh wilayah Indonesia. Untuk daerah terpencil, estimasi pengiriman bisa lebih lama dari perkiraan.</p>
    </div>

    <div class="static-section">
        <h2>Cara Melacak Pesanan</h2>
        <div class="steps-list">
            <div class="step-item">
                <span class="step-num">1</span>
                <p class="step-text">Login ke akun kamu dan buka halaman <strong>Pesanan Saya</strong></p>
            </div>
            <div class="step-item">
                <span class="step-num">2</span>
                <p class="step-text">Temukan pesanan yang ingin dilacak dan catat nomor resi</p>
            </div>
            <div class="step-item">
                <span class="step-num">3</span>
                <p class="step-text">Buka halaman <a href="<?php echo e(route('cek-resi')); ?>" style="color:var(--orange); font-weight:600;">Cek Resi</a> di menu profil dan masukkan nomor resi</p>
            </div>
        </div>
    </div>

    <div class="static-section">
        <h2>Butuh Bantuan?</h2>
        <div class="contact-grid">
            <a href="https://wa.me/6285600373861" target="_blank" class="contact-card">
                <div class="contact-card-icon">💬</div>
                <div>
                    <p class="contact-card-label">WhatsApp</p>
                    <p class="contact-card-value">+62 856 0037 3861</p>
                </div>
            </a>
            <a href="mailto:support@acceszone.com" class="contact-card">
                <div class="contact-card-icon">✉️</div>
                <div>
                    <p class="contact-card-label">Email</p>
                    <p class="contact-card-value">support@acceszone.com</p>
                </div>
            </a>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/pages/pengiriman.blade.php ENDPATH**/ ?>