

<?php $__env->startSection('title', 'Produk'); ?>

<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1 class="admin-page-title">Produk</h1>
    <a href="<?php echo e(route('admin.products.create')); ?>" class="btn-primary">
        + Tambah Produk
    </a>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>GAMBAR</th>
                <th>NAMA PRODUK</th>
                <th>KATEGORI</th>
                <th>HARGA</th>
                <th>STOK</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $products; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $product): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($products->firstItem() + $i); ?></td>
                <td>
                    <?php if($product->image): ?>
                        <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                             alt="<?php echo e($product->product_name); ?>"
                             class="product-thumb">
                    <?php else: ?>
                        <div class="product-thumb-placeholder">📦</div>
                    <?php endif; ?>
                </td>
                <td>
                    <strong><?php echo e(Str::limit($product->product_name, 40)); ?></strong>
                </td>
                <td>
                    <span class="category-badge">
                        <?php echo e($product->category->category_name ?? '-'); ?>

                    </span>
                </td>
                <td>Rp<?php echo e(number_format($product->price, 0, ',', '.')); ?></td>
                <td>
                    <span class="<?php echo e($product->stok <= 5 ? 'stok-low' : 'stok-ok'); ?>">
                        <?php echo e($product->stok); ?>

                    </span>
                </td>
                <td>
                    <div class="action-btns">
                        <a href="<?php echo e(route('admin.products.edit', $product->product_id)); ?>"
                           class="btn-edit">Edit</a>
                        <form action="<?php echo e(route('admin.products.destroy', $product->product_id)); ?>"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus produk ini?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="table-empty">Belum ada produk</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>

    <div class="table-pagination">
        <?php echo e($products->links()); ?>

    </div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/products/index.blade.php ENDPATH**/ ?>