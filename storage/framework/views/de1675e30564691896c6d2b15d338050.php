

<?php $__env->startSection('title', 'Dashboard'); ?>
<?php $__env->startSection('content'); ?>

<h1 class="admin-page-title">Dashboard</h1>

<div class="stat-cards">
    <div class="stat-card" data-aos="fade-up" data-aos-delay="0">
        <p class="stat-label">Total Produk</p>
        <p class="stat-value"><?php echo e($totalProducts); ?></p>
    </div>
    <div class="stat-card" data-aos="fade-up" data-aos-delay="50">
        <p class="stat-label">Total Pesanan</p>
        <p class="stat-value"><?php echo e($totalOrders); ?></p>
    </div>
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <p class="stat-label">Total Pengguna</p>
        <p class="stat-value"><?php echo e($totalUsers); ?></p>
    </div>
    <div class="stat-card" data-aos="fade-up" data-aos-delay="150">
        <p class="stat-label">Total Pendapatan</p>
        <p class="stat-value stat-value--revenue">
            Rp<?php echo e(number_format($totalRevenue, 0, ',', '.')); ?>

        </p>
    </div>
</div>

<div class="admin-table-card" data-aos="fade-up" data-aos-delay="200">
    <div class="admin-table-header">
        <h2 class="admin-table-title">Order Terbaru</h2>
        <a href="<?php echo e(route('admin.orders.index')); ?>" class="admin-table-link">Lihat Semua</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ORDER ID</th>
                <th>CUSTOMER</th>
                <th>TOTAL</th>
                <th>STATUS</th>
                <th>TANGGAL</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $recentOrders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="order-id">#ORD-<?php echo e(str_pad($order->order_id, 3, '0', STR_PAD_LEFT)); ?></td>
                <td><?php echo e($order->user->name ?? '-'); ?></td>
                <td>Rp<?php echo e(number_format($order->total_price, 0, ',', '.')); ?></td>
                <td>
                    <span class="status-badge status-<?php echo e($order->payment_status); ?>">
                        <?php echo e(ucfirst($order->payment_status)); ?>

                    </span>
                </td>
                <td><?php echo e(\Carbon\Carbon::parse($order->order_date)->format('d M Y')); ?></td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="table-empty">Belum ada pesanan</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>