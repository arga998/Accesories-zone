

<?php $__env->startSection('title', 'Kategori'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1 class="admin-page-title">Kategori</h1>
    <a href="<?php echo e(route('admin.categories.create')); ?>" class="btn-primary">+ Tambah Kategori</a>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>GAMBAR</th>
                <th>NAMA KATEGORI</th>
                <th>JUMLAH PRODUK</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $category): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($categories->firstItem() + $i); ?></td>
                <td>
                    <?php if($category->image): ?>
                        <img src="<?php echo e(asset('storage/' . $category->image)); ?>"
                             alt="<?php echo e($category->category_name); ?>"
                             class="product-thumb">
                    <?php else: ?>
                        <div class="product-thumb-placeholder">📁</div>
                    <?php endif; ?>
                </td>
                <td><strong><?php echo e($category->category_name); ?></strong></td>
                <td><?php echo e($category->products_count); ?> produk</td>
                <td>
                    <div class="action-btns">
                        <a href="<?php echo e(route('admin.categories.edit', $category->category_id)); ?>"
                           class="btn-edit">Edit</a>
                        <form action="<?php echo e(route('admin.categories.destroy', $category->category_id)); ?>"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus kategori ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="5" class="table-empty">Belum ada kategori</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="table-pagination"><?php echo e($categories->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/categories/index.blade.php ENDPATH**/ ?>