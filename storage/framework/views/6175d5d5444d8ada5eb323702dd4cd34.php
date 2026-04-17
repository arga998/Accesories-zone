

<?php $__env->startSection('title', 'Pesanan'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1 class="admin-page-title">Pesanan</h1>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ORDER ID</th>
                <th>CUSTOMER</th>
                <th>TOTAL</th>
                <th>METODE</th>
                <th>STATUS</th>
                <th>TANGGAL</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $orders; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $order): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td class="order-id">#ORD-<?php echo e(str_pad($order->order_id, 3, '0', STR_PAD_LEFT)); ?></td>
                <td><?php echo e($order->user->name ?? '-'); ?></td>
                <td>Rp<?php echo e(number_format($order->total_price, 0, ',', '.')); ?></td>
                <td><?php echo e($order->payment_method ?? '-'); ?></td>
                <td>
                    <span class="status-badge status-<?php echo e($order->payment_status); ?>">
                        <?php echo e(ucfirst($order->payment_status)); ?>

                    </span>
                </td>
                <td><?php echo e(\Carbon\Carbon::parse($order->order_date)->format('d M Y')); ?></td>
                <td>
                    <div class="action-btns">
                        <a href="<?php echo e(route('admin.orders.show', $order->order_id)); ?>" class="btn-edit">Detail</a>
                        <form action="<?php echo e(route('admin.orders.updateStatus', $order->order_id)); ?>"
                              method="POST">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('PATCH'); ?>
                            <select name="payment_status" class="select-status"
                                    onchange="this.form.submit()">
                                <option value="pending"    <?php echo e($order->payment_status==='pending'    ?'selected':''); ?>>Pending</option>
                                <option value="processing" <?php echo e($order->payment_status==='processing' ?'selected':''); ?>>Processing</option>
                                <option value="completed"  <?php echo e($order->payment_status==='completed'  ?'selected':''); ?>>Completed</option>
                                <option value="cancelled"  <?php echo e($order->payment_status==='cancelled'  ?'selected':''); ?>>Cancelled</option>
                            </select>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr><td colspan="7" class="table-empty">Belum ada pesanan</td></tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="table-pagination"><?php echo e($orders->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/orders/index.blade.php ENDPATH**/ ?>