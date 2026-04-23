

<?php $__env->startSection('title', 'Kelola Voucher'); ?>
<?php $__env->startSection('content'); ?>

<div style="max-width:1100px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
        <div>
            <h1 class="admin-page-title">🎟️ Kelola Voucher</h1>
            <p style="font-size:14px;color:#9CA3AF;margin-top:4px;">Buat dan kelola kode voucher diskon</p>
        </div>
        <a href="<?php echo e(route('admin.vouchers.create')); ?>" class="btn-primary"
           style="padding:10px 20px;text-decoration:none;">
            + Buat Voucher
        </a>
    </div>

    <?php if(session('success')): ?>
        <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    <div class="admin-table-card" style="padding:0;overflow:hidden;">
        <table class="admin-table" style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Kode</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Tipe & Nilai</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Min. Beli</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Pemakaian</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Berlaku</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Status</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php $__empty_1 = true; $__currentLoopData = $vouchers; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $voucher): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <?php
                    $isExpired  = $voucher->expired_at && $voucher->expired_at->isPast();
                    $isFull     = $voucher->max_uses && $voucher->used_count >= $voucher->max_uses;
                    $statusOk   = $voucher->is_active && !$isExpired && !$isFull;
                ?>
                <tr style="border-bottom:1px solid #DDD6FE;">
                    <td style="padding:16px 20px;">
                        <span style="font-size:15px;font-weight:800;color:#2D1B69;letter-spacing:1px;"><?php echo e($voucher->code); ?></span>
                        <?php if($voucher->description): ?>
                        <p style="font-size:12px;color:#7C3AED;margin-top:2px;"><?php echo e($voucher->description); ?></p>
                        <?php endif; ?>
                    </td>
                    <td style="padding:16px 20px;font-size:14px;font-weight:700;color:#06B6D4;">
                        <?php if($voucher->type === 'fixed'): ?>
                            Rp<?php echo e(number_format($voucher->value, 0, ',', '.')); ?>

                        <?php else: ?>
                            <?php echo e($voucher->value); ?>%
                            <?php if($voucher->max_discount): ?>
                            <span style="font-size:11px;color:#9CA3AF;font-weight:400;display:block;">max Rp<?php echo e(number_format($voucher->max_discount, 0, ',', '.')); ?></span>
                            <?php endif; ?>
                        <?php endif; ?>
                    </td>
                    <td style="padding:16px 20px;font-size:14px;color:#64748B;">
                        Rp<?php echo e(number_format($voucher->min_purchase, 0, ',', '.')); ?>

                    </td>
                    <td style="padding:16px 20px;font-size:14px;color:#64748B;">
                        <?php echo e($voucher->used_count); ?> / <?php echo e($voucher->max_uses ?? '∞'); ?>

                    </td>
                    <td style="padding:16px 20px;font-size:12px;color:#64748B;">
                        <?php if($voucher->started_at): ?>
                            <?php echo e($voucher->started_at->format('d M Y')); ?><br>
                        <?php endif; ?>
                        <?php if($voucher->expired_at): ?>
                            s/d <?php echo e($voucher->expired_at->format('d M Y')); ?>

                        <?php else: ?>
                            Tidak ada batas
                        <?php endif; ?>
                    </td>
                    <td style="padding:16px 20px;">
                        <?php if(!$voucher->is_active): ?>
                            <span style="background:#F1F5F9;color:#64748B;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Nonaktif</span>
                        <?php elseif($isExpired): ?>
                            <span style="background:#FEE2E2;color:#991B1B;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Kadaluarsa</span>
                        <?php elseif($isFull): ?>
                            <span style="background:#FEF3C7;color:#92400E;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Kuota Habis</span>
                        <?php else: ?>
                            <span style="background:#DCFCE7;color:#166534;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">✅ Aktif</span>
                        <?php endif; ?>
                    </td>
                    <td style="padding:16px 20px;">
                        <div style="display:flex;gap:8px;">
                            <a href="<?php echo e(route('admin.vouchers.edit', $voucher)); ?>" class="btn-edit"
                               style="padding:6px 14px;font-size:13px;text-decoration:none;">Edit</a>
                            <form action="<?php echo e(route('admin.vouchers.destroy', $voucher)); ?>" method="POST"
                                  onsubmit="return confirm('Hapus voucher <?php echo e($voucher->code); ?>?')">
                                <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn-delete"
                                        style="padding:6px 14px;font-size:13px;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="7" style="padding:60px;text-align:center;color:#64748B;">
                        Belum ada voucher. <a href="<?php echo e(route('admin.vouchers.create')); ?>" style="color:#f97316;">Buat sekarang →</a>
                    </td>
                </tr>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/vouchers/index.blade.php ENDPATH**/ ?>