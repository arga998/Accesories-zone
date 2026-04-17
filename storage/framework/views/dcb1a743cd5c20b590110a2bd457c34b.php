

<?php $__env->startSection('title', 'Edit Kategori'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1 class="admin-page-title">Edit Kategori</h1>
    <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn-secondary">← Kembali</a>
</div>

<div class="form-card">
    <form action="<?php echo e(route('admin.categories.update', $category->category_id)); ?>"
          method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="form-group">
            <label class="form-label">Nama Kategori <span class="required">*</span></label>
            <input type="text" name="category_name"
                   class="form-input <?php $__errorArgs = ['category_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   value="<?php echo e(old('category_name', $category->category_name)); ?>" required>
            <?php $__errorArgs = ['category_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                <span class="form-error"><?php echo e($message); ?></span>
            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>

        <div class="form-group">
            <label class="form-label">Gambar Kategori</label>

            
            <?php if($category->image): ?>
                <div style="margin-bottom:12px;">
                    <img src="<?php echo e(asset('storage/' . $category->image)); ?>"
                         alt="<?php echo e($category->category_name); ?>"
                         style="width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #E2E8F0;">
                    <p style="font-size:12px; color:#94A3B8; margin-top:4px;">Gambar saat ini</p>
                    <label style="display:flex; align-items:center; gap:8px; margin-top:8px; font-size:13px; cursor:pointer;">
                        <input type="checkbox" name="remove_image" value="1"> Hapus gambar ini
                    </label>
                </div>
            <?php endif; ?>

            <input type="file" name="image" accept="image/*"
                   class="form-input"
                   onchange="previewImage(this)">
            <div id="imagePreview" style="margin-top:12px; display:none;">
                <img id="previewImg" src=""
                     style="width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #E2E8F0;">
            </div>
            <small style="color:#94A3B8; margin-top:4px; display:block;">
                Kosongkan jika tidak ingin mengganti gambar.
            </small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Update Kategori</button>
            <a href="<?php echo e(route('admin.categories.index')); ?>" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function previewImage(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = e => {
            document.getElementById('previewImg').src = e.target.result;
            document.getElementById('imagePreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/categories/edit.blade.php ENDPATH**/ ?>