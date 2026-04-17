

<?php $__env->startSection('title', 'Users'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1 class="admin-page-title">Users</h1>
    <div style="display:flex; gap:10px;">
        <span class="role-badge-admin">Admin: <?php echo e($adminCount); ?></span>
        <span class="role-badge-customer">Customer: <?php echo e($customerCount); ?></span>
    </div>
</div>


<div class="filter-tabs">
    <a href="<?php echo e(route('admin.users.index')); ?>"
       class="filter-tab <?php echo e(!request('role') ? 'active' : ''); ?>">
        Semua (<?php echo e($totalUsers); ?>)
    </a>
    <a href="<?php echo e(route('admin.users.index')); ?>?role=admin"
       class="filter-tab <?php echo e(request('role') === 'admin' ? 'active' : ''); ?>">
        Admin (<?php echo e($adminCount); ?>)
    </a>
    <a href="<?php echo e(route('admin.users.index')); ?>?role=customer"
       class="filter-tab <?php echo e(request('role') === 'customer' ? 'active' : ''); ?>">
        Customer (<?php echo e($customerCount); ?>)
    </a>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>NO</th>
                <th>NAMA</th>
                <th>EMAIL</th>
                <th>TELEPON</th>
                <th>ROLE</th>
                <th>BERGABUNG</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
            <tr>
                <td><?php echo e($users->firstItem() + $i); ?></td>
                <td><strong><?php echo e($user->name); ?></strong></td>
                <td><?php echo e($user->email); ?></td>
                <td><?php echo e($user->phone_number ?? '-'); ?></td>
                <td>
                    <?php if($user->role === 'admin'): ?>
                        <span class="role-badge-admin">Admin</span>
                    <?php else: ?>
                        <span class="role-badge-customer">Customer</span>
                    <?php endif; ?>
                </td>
                <td><?php echo e($user->created_at->format('d M Y')); ?></td>
                <td>
                    <div class="action-btns">
                        <?php if($user->role !== 'admin'): ?>
                        <form action="<?php echo e(route('admin.users.destroy', $user->id)); ?>"
                              method="POST"
                              onsubmit="return confirm('Yakin hapus user <?php echo e($user->name); ?>?')">
                            <?php echo csrf_field(); ?>
                            <?php echo method_field('DELETE'); ?>
                            <button type="submit" class="btn-delete">Hapus</button>
                        </form>
                        <?php else: ?>
                        <span style="font-size:12px; color:var(--gray-mid);">—</span>
                        <?php endif; ?>
                    </div>
                </td>
            </tr>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
            <tr>
                <td colspan="7" class="table-empty">Belum ada user</td>
            </tr>
            <?php endif; ?>
        </tbody>
    </table>
    <div class="table-pagination"><?php echo e($users->appends(request()->query())->links()); ?></div>
</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/users/index.blade.php ENDPATH**/ ?>