


<?php $__env->startSection('title', isset($voucher) ? 'Edit Voucher' : 'Buat Voucher'); ?>
<?php $__env->startSection('content'); ?>

<div style="max-width:700px;">
    <div style="margin-bottom:24px;">
        <a href="<?php echo e(route('admin.vouchers.index')); ?>" style="font-size:14px;color:#64748B;text-decoration:none;">← Kembali</a>
        <h1 style="font-size:22px;font-weight:700;color:#0F172A;margin-top:8px;">
            <?php echo e(isset($voucher) ? 'Edit Voucher: ' . $voucher->code : '🎟️ Buat Voucher Baru'); ?>

        </h1>
    </div>

    <?php if($errors->any()): ?>
        <div style="background:#fef2f2;border:1px solid #fca5a5;color:#991b1b;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;">
            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $e): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?> <p>• <?php echo e($e); ?></p> <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    <?php endif; ?>

    <div class="form-card">
        <form method="POST"
              action="<?php echo e(isset($voucher) ? route('admin.vouchers.update', $voucher) : route('admin.vouchers.store')); ?>">
            <?php echo csrf_field(); ?>
            <?php if(isset($voucher)): ?> <?php echo method_field('PUT'); ?> <?php endif; ?>

            
            <div style="margin-bottom:20px;">
                <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                    Kode Voucher <span style="color:#f97316;">*</span>
                </label>
                <input type="text" name="code"
                       value="<?php echo e(old('code', $voucher->code ?? '')); ?>"
                       placeholder="Contoh: HEMAT10, LEBARAN50"
                       style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;font-weight:700;letter-spacing:1px;text-transform:uppercase;outline:none;font-family:inherit;"
                       oninput="this.value=this.value.toUpperCase()" required>
            </div>

            
            <div style="margin-bottom:20px;">
                <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                    Deskripsi
                </label>
                <input type="text" name="description"
                       value="<?php echo e(old('description', $voucher->description ?? '')); ?>"
                       placeholder="Contoh: Diskon spesial lebaran 10%"
                       style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
            </div>

            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                        Tipe Diskon <span style="color:#f97316;">*</span>
                    </label>
                    <select name="type" id="voucherType" onchange="toggleMaxDiscount()"
                            style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;background:#fff;font-family:inherit;">
                        <option value="fixed"   <?php echo e(old('type', $voucher->type ?? '') === 'fixed'   ? 'selected' : ''); ?>>Nominal Tetap (Rp)</option>
                        <option value="percent" <?php echo e(old('type', $voucher->type ?? '') === 'percent' ? 'selected' : ''); ?>>Persentase (%)</option>
                    </select>
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                        Nilai Diskon <span style="color:#f97316;">*</span>
                    </label>
                    <input type="number" name="value" min="1"
                           value="<?php echo e(old('value', $voucher->value ?? '')); ?>"
                           placeholder="Contoh: 10000 atau 10"
                           style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;" required>
                </div>
            </div>

            
            <div id="maxDiscountWrap" style="margin-bottom:20px;<?php echo e(old('type', $voucher->type ?? 'fixed') !== 'percent' ? 'display:none;' : ''); ?>">
                <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                    Maksimum Diskon (Rp) — opsional
                </label>
                <input type="number" name="max_discount" min="0"
                       value="<?php echo e(old('max_discount', $voucher->max_discount ?? '')); ?>"
                       placeholder="Contoh: 50000 (batas atas diskon persen)"
                       style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
            </div>

            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:20px;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                        Minimum Pembelian (Rp)
                    </label>
                    <input type="number" name="min_purchase" min="0"
                           value="<?php echo e(old('min_purchase', $voucher->min_purchase ?? 0)); ?>"
                           placeholder="0 = tidak ada minimum"
                           style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                        Max Pemakaian Total
                    </label>
                    <input type="number" name="max_uses" min="1"
                           value="<?php echo e(old('max_uses', $voucher->max_uses ?? '')); ?>"
                           placeholder="Kosong = tidak terbatas"
                           style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                </div>
            </div>

            <div style="margin-bottom:20px;">
                <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                    Max Pemakaian per User <span style="color:#f97316;">*</span>
                </label>
                <input type="number" name="max_uses_per_user" min="1"
                       value="<?php echo e(old('max_uses_per_user', $voucher->max_uses_per_user ?? 1)); ?>"
                       style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;" required>
            </div>

            
            <div style="display:grid;grid-template-columns:1fr 1fr;gap:16px;margin-bottom:24px;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                        Mulai Berlaku
                    </label>
                    <input type="datetime-local" name="started_at"
                           value="<?php echo e(old('started_at', isset($voucher->started_at) ? $voucher->started_at->format('Y-m-d\TH:i') : '')); ?>"
                           style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#0F172A;display:block;margin-bottom:6px;">
                        Kadaluarsa
                    </label>
                    <input type="datetime-local" name="expired_at"
                           value="<?php echo e(old('expired_at', isset($voucher->expired_at) ? $voucher->expired_at->format('Y-m-d\TH:i') : '')); ?>"
                           style="width:100%;padding:10px 14px;border:1px solid #CBD5E1;border-radius:8px;font-size:14px;outline:none;font-family:inherit;">
                </div>
            </div>

            <?php if(isset($voucher)): ?>
            <div style="margin-bottom:24px;display:flex;align-items:center;gap:10px;">
                <input type="checkbox" name="is_active" value="1" id="isActive"
                       <?php echo e(old('is_active', $voucher->is_active) ? 'checked' : ''); ?>

                       style="width:16px;height:16px;accent-color:#0F172A;">
                <label for="isActive" style="font-size:14px;font-weight:600;color:#0F172A;">Voucher Aktif</label>
            </div>
            <?php endif; ?>

            <button type="submit"
                    style="padding:12px 32px;background:#0F172A;color:#fff;border:none;border-radius:8px;font-size:15px;font-weight:700;cursor:pointer;">
                <?php echo e(isset($voucher) ? 'Simpan Perubahan' : 'Buat Voucher'); ?>

            </button>
        </form>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
function toggleMaxDiscount() {
    const type = document.getElementById('voucherType').value;
    document.getElementById('maxDiscountWrap').style.display = type === 'percent' ? 'block' : 'none';
}
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/vouchers/create.blade.php ENDPATH**/ ?>