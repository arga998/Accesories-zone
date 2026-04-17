

<?php $__env->startSection('title', 'FAQ – Accecories Zone'); ?>
<?php $__env->startSection('content'); ?>

<div class="static-page">

    <div class="static-page-hero">
        <h1>❓ FAQ</h1>
        <p>Pertanyaan yang paling sering ditanyakan pelanggan kami</p>
    </div>

    <div class="faq-list">

        <?php
        $faqs = [
            ['q' => 'Berapa lama estimasi pengiriman?',
             'a' => 'Pengiriman reguler membutuhkan 2–5 hari kerja. Pengiriman express 1–2 hari kerja. Estimasi bisa berbeda tergantung lokasi tujuan dan kurir yang dipilih.'],
            ['q' => 'Apa saja metode pembayaran yang tersedia?',
             'a' => 'Kami mendukung Transfer Bank (BCA, BRI, BNI, Mandiri), E-Wallet (GoPay, OVO, Dana, ShopeePay), QRIS, Kartu Kredit/Debit, dan pembayaran di minimarket (Indomaret, Alfamart) melalui Midtrans.'],
            ['q' => 'Apakah produk bergaransi?',
             'a' => 'Ya! Semua produk memiliki garansi minimal 1 tahun dari tanggal pembelian. Garansi mencakup kerusakan produksi, bukan kerusakan akibat kelalaian pengguna.'],
            ['q' => 'Bagaimana cara melacak pesanan saya?',
             'a' => 'Setelah pesanan dikirim, nomor resi akan tersedia di halaman Pesanan Saya. Kamu juga bisa menggunakan fitur Cek Resi di halaman profil untuk melacak status pengiriman secara real-time.'],
            ['q' => 'Apakah bisa COD (bayar di tempat)?',
             'a' => 'Saat ini kami belum menyediakan layanan COD. Semua transaksi dilakukan secara online melalui Midtrans untuk keamanan dan kemudahan bersama.'],
            ['q' => 'Produk yang diterima tidak sesuai, bagaimana?',
             'a' => 'Hubungi kami dalam 7 hari setelah barang diterima dengan melampirkan foto produk dan nomor pesanan. Kami akan segera menindaklanjuti sesuai kebijakan pengembalian kami.'],
            ['q' => 'Bisakah saya mengubah atau membatalkan pesanan?',
             'a' => 'Pesanan hanya bisa dibatalkan sebelum diproses oleh admin. Hubungi kami segera via WhatsApp jika ingin membatalkan. Setelah diproses, pesanan tidak bisa dibatalkan.'],
            ['q' => 'Apakah ada ongkos kirim?',
             'a' => 'Ongkos kirim dihitung berdasarkan berat produk dan lokasi tujuan. Gratis ongkir untuk pembelian minimum Rp100.000 ke area tertentu.'],
        ];
        ?>

        <?php $__currentLoopData = $faqs; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="faq-item" id="faq-<?php echo e($i); ?>">
            <button class="faq-question" onclick="toggleFaq(<?php echo e($i); ?>)">
                <span><?php echo e($faq['q']); ?></span>
                <span class="faq-chevron">+</span>
            </button>
            <div class="faq-answer"><?php echo e($faq['a']); ?></div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

    </div>

    <div style="background:var(--white); border:1px solid var(--gray-border); border-radius:var(--radius-sm); padding:24px; margin-top:40px; text-align:center;">
        <p style="font-size:15px; color:var(--gray-dark); margin-bottom:16px;">
            Tidak menemukan jawaban yang kamu cari?
        </p>
        <a href="https://wa.me/6285600373861?text=Halo+Accecories+Zone,+saya+ingin+bertanya"
           target="_blank"
           style="display:inline-flex; align-items:center; gap:8px; padding:12px 28px; background:#25D366; color:#fff; border-radius:10px; font-size:14px; font-weight:700; text-decoration:none;">
            💬 Chat WhatsApp
        </a>
    </div>

</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleFaq(i) {
    const item = document.getElementById('faq-' + i);
    item.classList.toggle('open');
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/pages/faq.blade.php ENDPATH**/ ?>