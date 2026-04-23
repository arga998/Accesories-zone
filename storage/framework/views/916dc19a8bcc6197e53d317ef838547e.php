

<?php $__env->startSection('title', 'Kelola Banner / Slider'); ?>
<?php $__env->startSection('content'); ?>

<div style="max-width:900px;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
        <div>
            <h1 class="admin-page-title">🖼️ Kelola Banner Slider</h1>
            <p style="font-size:14px;color:#9CA3AF;margin-top:4px;">Kelola gambar slider di landing page & dashboard</p>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;">
            ✅ <?php echo e(session('success')); ?>

        </div>
    <?php endif; ?>

    
    <div class="form-card" style="margin-bottom:28px; padding: 24px;">
        <h3 style="font-size:15px;font-weight:700;color:#2D1B69;margin-bottom:16px;">➕ Tambah Banner Baru</h3>
        <form action="<?php echo e(route('admin.banners.store')); ?>" method="POST" enctype="multipart/form-data">
            <?php echo csrf_field(); ?>
            <div style="display:grid;grid-template-columns:1fr 2fr auto;gap:16px;align-items:flex-end;">
                <div>
                    <label style="font-size:13px;font-weight:600;color:#2D1B69;display:block;margin-bottom:6px;">
                        Judul / Keterangan
                    </label>
                    <input type="text" name="title" placeholder="Promo Spesial (opsional)" class="form-input"
                           style="width:100%;padding:10px 14px;border:1px solid #DDD6FE;border-radius:8px;font-size:14px;">
                </div>
                <div>
                    <label style="font-size:13px;font-weight:600;color:#2D1B69;display:block;margin-bottom:6px;">
                        Gambar Banner <span style="color:#06B6D4;">*</span>
                        <span style="font-weight:400;color:#9CA3AF;"> — Rekomendasi: 1440×600px, max 4MB</span>
                    </label>
                    <input type="file" name="image" accept="image/jpg,image/jpeg,image/png,image/webp" required class="form-input"
                           style="width:100%;padding:8px 14px;border:1px solid #DDD6FE;border-radius:8px;font-size:14px;background:#fff;">
                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span style="font-size:12px;color:#ef4444;"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div>
                    <button type="submit" class="btn-primary"
                            style="padding:10px 24px;">
                        Upload Banner
                    </button>
                </div>
            </div>
        </form>
    </div>

    
    <div class="form-card" style="padding: 24px;">
        <h3 style="font-size:15px;font-weight:700;color:#2D1B69;margin-bottom:16px;">
            Daftar Banner (<?php echo e($banners->count()); ?> slide)
        </h3>

        <?php if($banners->isEmpty()): ?>
            <div style="text-align:center;padding:48px 24px;color:#9CA3AF;">
                <p style="font-size:40px;margin-bottom:12px;">🖼️</p>
                <p>Belum ada banner. Upload gambar pertama!</p>
            </div>
        <?php else: ?>
        <div style="display:flex;flex-direction:column;gap:14px;">
            <?php $__currentLoopData = $banners; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $banner): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div style="display:flex;align-items:center;gap:16px;padding:14px;border:1px solid #DDD6FE;border-radius:10px;background:#F5F3FF;">

                
                <img src="<?php echo e(asset('storage/' . $banner->image)); ?>"
                     style="width:160px;height:64px;object-fit:cover;border-radius:6px;flex-shrink:0;border:1px solid #DDD6FE;">

                
                <div style="flex:1;">
                    <p style="font-size:14px;font-weight:600;color:#2D1B69;">
                        <?php echo e($banner->title ?: 'Banner #' . $banner->id); ?>

                    </p>
                    <p style="font-size:12px;color:#7C3AED;margin-top:2px;">
                        Urutan: <?php echo e($banner->urutan); ?> ·
                        <span style="color:<?php echo e($banner->is_active ? '#06B6D4' : '#9CA3AF'); ?>;font-weight:600;">
                            <?php echo e($banner->is_active ? '✅ Aktif' : '⛔ Nonaktif'); ?>

                        </span>
                    </p>
                </div>

                
                <div style="display:flex;gap:8px;align-items:center;flex-shrink:0;">

                    
                    <form action="<?php echo e(route('admin.banners.moveUp', $banner)); ?>" method="POST">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button type="submit" title="Geser ke atas" class="btn-secondary"
                                style="width:36px;height:36px;padding:0;font-size:16px;">↑</button>
                    </form>

                    
                    <form action="<?php echo e(route('admin.banners.moveDown', $banner)); ?>" method="POST">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button type="submit" title="Geser ke bawah" class="btn-secondary"
                                style="width:36px;height:36px;padding:0;font-size:16px;">↓</button>
                    </form>

                    
                    <form action="<?php echo e(route('admin.banners.toggle', $banner)); ?>" method="POST">
                        <?php echo csrf_field(); ?> <?php echo method_field('PATCH'); ?>
                        <button type="submit" class="btn-secondary"
                                style="padding:6px 14px;font-size:13px;background:<?php echo e($banner->is_active ? '#EDE9FE' : '#F5F3FF'); ?>;border-color:<?php echo e($banner->is_active ? '#7C3AED' : '#DDD6FE'); ?>;">
                            <?php echo e($banner->is_active ? 'Nonaktifkan' : 'Aktifkan'); ?>

                        </button> 
                    </form>

                    
                    <form action="<?php echo e(route('admin.banners.destroy', $banner)); ?>" method="POST"
                          onsubmit="return confirm('Hapus banner ini?')">
                        <?php echo csrf_field(); ?> <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn-delete"
                                style="padding:6px 14px;font-size:13px;">
                            Hapus
                        </button>
                    </form>
                </div> 
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/banners/index.blade.php ENDPATH**/ ?>