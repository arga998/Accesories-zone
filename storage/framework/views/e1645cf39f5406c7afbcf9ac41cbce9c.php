<?php $__env->startSection('title', 'Profil Saya'); ?>
<?php $__env->startSection('content'); ?>

<div class="profile-page">

    
    <div class="profile-header">
        <div class="profile-avatar-wrap">
            <div class="profile-avatar-lg">
                <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

            </div>
            <div>
                <p class="profile-name"><?php echo e($user->name); ?></p>
                <p class="profile-email"><?php echo e($user->email); ?></p>
            </div>
        </div>
    </div>

    <div class="profile-layout">

        
        <div class="profile-sidebar">
            <a href="<?php echo e(route('profile.edit')); ?>" class="profile-nav-item active">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
                Profil Saya
            </a>
            <a href="<?php echo e(route('orders.index')); ?>" class="profile-nav-item">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                Pesanan Saya
            </a>
            <a href="<?php echo e(route('cek-resi')); ?>" class="profile-nav-item">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                    <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                </svg>
                Cek Resi
            </a>
            <div class="profile-nav-divider"></div>
            <form method="POST" action="<?php echo e(route('logout')); ?>">
                <?php echo csrf_field(); ?>
                <button type="submit" class="profile-nav-item profile-nav-logout">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>

        
        <div class="profile-content">

            
            <?php if(session('success')): ?>
                <div class="profile-alert-success">✅ <?php echo e(session('success')); ?></div>
            <?php endif; ?>
            <?php if(session('error')): ?>
                <div class="profile-alert-error">❌ <?php echo e(session('error')); ?></div>
            <?php endif; ?>

            
            <div class="profile-card">
                <h3 class="profile-card-title">Data Profil</h3>

                <form method="POST" action="<?php echo e(route('profile.update')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>

                    
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">Nama Lengkap <span style="color:var(--orange);">*</span></label>
                        <input type="text" name="name"
                               class="profile-input <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               value="<?php echo e(old('name', $user->name)); ?>"
                               placeholder="Nama lengkap" required>
                        <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="profile-error"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">
                            Email
                            <span style="font-size:11px; font-weight:400; color:var(--gray-mid); margin-left:6px;">
                                (tidak dapat diubah)
                            </span>
                        </label>
                        <input type="email"
                               class="profile-input"
                               value="<?php echo e($user->email); ?>"
                               disabled
                               style="background:#F8FAFC; color:var(--gray-mid); cursor:not-allowed;">
                    </div>

                    
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">
                            Nomor Telepon
                            <span style="font-size:11px; font-weight:400; color:var(--gray-mid); margin-left:6px;">
                                (tidak dapat diubah)
                            </span>
                        </label>
                        <input type="tel"
                               class="profile-input"
                               value="<?php echo e($user->phone_number ?? '-'); ?>"
                               disabled
                               style="background:#F8FAFC; color:var(--gray-mid); cursor:not-allowed;">
                    </div>

                    
                    <div class="profile-form-group" style="margin-bottom:20px;">
                        <label class="profile-label">Alamat</label>
                        <textarea name="address"
                                  class="profile-input profile-textarea <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                  rows="3"
                                  placeholder="Alamat lengkap kamu"><?php echo e(old('address', $user->address)); ?></textarea>
                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="profile-error"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        <p style="font-size:12px; color:var(--gray-mid); margin-top:4px;">
                            💡 Alamat ini akan dipakai sebagai default saat checkout.
                        </p>
                    </div>

                    <div class="profile-form-actions">
                        <button type="submit" class="profile-btn-save">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

            
            <div class="profile-card">
                <h3 class="profile-card-title">Ubah Password</h3>

                <form method="POST" action="<?php echo e(route('profile.password')); ?>">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>

                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">Password Lama <span style="color:var(--orange);">*</span></label>
                        <input type="password" name="current_password"
                               class="profile-input <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="Masukkan password lama">
                        <?php $__errorArgs = ['current_password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="profile-error"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <div class="profile-form-grid">
                        <div class="profile-form-group">
                            <label class="profile-label">Password Baru <span style="color:var(--orange);">*</span></label>
                            <input type="password" name="password"
                                   class="profile-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                                   placeholder="Min. 8 karakter">
                            <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                <span class="profile-error"><?php echo e($message); ?></span>
                            <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                        </div>
                        <div class="profile-form-group">
                            <label class="profile-label">Konfirmasi Password Baru</label>
                            <input type="password" name="password_confirmation"
                                   class="profile-input"
                                   placeholder="Ulangi password baru">
                        </div>
                    </div>

                    <div class="profile-form-actions" style="margin-top:20px;">
                        <button type="submit" class="profile-btn-save">Ubah Password</button>
                    </div>
                </form>
            </div>

            
            <div class="profile-card profile-card-danger">
                <h3 class="profile-card-title" style="color:#dc2626;">Hapus Akun</h3>
                <p style="font-size:14px; color:var(--gray-dark); margin-bottom:20px; line-height:1.6;">
                    Setelah akun dihapus, semua data akan dihapus permanen dan tidak dapat dipulihkan.
                </p>
                <form method="POST" action="<?php echo e(route('profile.destroy')); ?>"
                      onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">Konfirmasi dengan Password</label>
                        <input type="password" name="password"
                               class="profile-input <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                               placeholder="Masukkan password kamu">
                        <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                            <span class="profile-error"><?php echo e($message); ?></span>
                        <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <button type="submit" class="profile-btn-danger">Hapus Akun Saya</button>
                </form>
            </div>

        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/profile/edit.blade.php ENDPATH**/ ?>