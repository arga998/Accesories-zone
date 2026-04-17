
<?php $__env->startSection('title', 'Cek Resi Pengiriman'); ?>
<?php $__env->startSection('content'); ?>

<div class="cek-resi-page">

    <div class="cek-resi-header">
        <h1 class="cek-resi-title">📦 Cek Resi Pengiriman</h1>
        <p class="cek-resi-sub">Lacak status pengiriman paket kamu secara real-time</p>
    </div>

    <div class="cek-resi-layout">

        
        <div class="cek-resi-card">

            <?php if($errors->any()): ?>
                <div class="cek-resi-alert-error">
                    <?php echo e($errors->first()); ?>

                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('cek-resi.post')); ?>">
                <?php echo csrf_field(); ?>

                <div class="cek-resi-form-group">
                    <label class="cek-resi-label">Pilih Kurir</label>
                    <select name="kurir" class="cek-resi-select" required>
                        <option value="">-- Pilih Kurir --</option>
                        <option value="jne"      <?php echo e(old('kurir', $kurir ?? '') == 'jne'      ? 'selected' : ''); ?>>JNE</option>
                        <option value="jnt"      <?php echo e(old('kurir', $kurir ?? '') == 'jnt'      ? 'selected' : ''); ?>>J&T Express</option>
                        <option value="sicepat"  <?php echo e(old('kurir', $kurir ?? '') == 'sicepat'  ? 'selected' : ''); ?>>SiCepat</option>
                        <option value="spx"      <?php echo e(old('kurir', $kurir ?? '') == 'spx'      ? 'selected' : ''); ?>>SPX (Shopee Express)</option>
                        <option value="anteraja" <?php echo e(old('kurir', $kurir ?? '') == 'anteraja' ? 'selected' : ''); ?>>Anteraja</option>
                        <option value="pos"      <?php echo e(old('kurir', $kurir ?? '') == 'pos'      ? 'selected' : ''); ?>>POS Indonesia</option>
                        <option value="tiki"     <?php echo e(old('kurir', $kurir ?? '') == 'tiki'     ? 'selected' : ''); ?>>TIKI</option>
                        <option value="wahana"   <?php echo e(old('kurir', $kurir ?? '') == 'wahana'   ? 'selected' : ''); ?>>Wahana</option>
                        <option value="ninja"    <?php echo e(old('kurir', $kurir ?? '') == 'ninja'    ? 'selected' : ''); ?>>Ninja Express</option>
                    </select>
                </div>

                <div class="cek-resi-form-group">
                    <label class="cek-resi-label">Nomor Resi (AWB)</label>
                    <input type="text" name="resi" class="cek-resi-input"
                           placeholder="Masukkan nomor resi..."
                           value="<?php echo e(old('resi', $resi ?? '')); ?>" required>
                </div>

                <div class="cek-resi-form-group">
                    <label class="cek-resi-label">
                        5 Digit Terakhir No. HP
                        <span style="font-weight:400; color:var(--gray-mid);">(Opsional)</span>
                    </label>
                    <input type="text" name="phone" class="cek-resi-input"
                           placeholder="Contoh: 12345"
                           value="<?php echo e(old('phone')); ?>"
                           maxlength="5">
                    <small style="color:var(--gray-mid); font-size:12px;">
                        *Wajib untuk beberapa kurir seperti J&T
                    </small>
                </div>

                <button type="submit" class="btn-lacak-paket">
                    🔍 Lacak Paket
                </button>
            </form>
        </div>

        
        <?php if(isset($data)): ?>
            <?php if(isset($data['data'])): ?>
                <?php $info = $data['data']; ?>

                    
                    <div class="resi-history-card">
                        <div class="resi-info-header">📋 Riwayat Pengiriman</div>
                        <div class="resi-history-list">
                            <?php $__empty_1 = true; $__currentLoopData = $info['history'] ?? []; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $i => $h): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                                <div class="resi-history-item <?php echo e($i === 0 ? 'latest' : ''); ?>">
                                    <div class="resi-history-dot <?php echo e($i === 0 ? 'active' : ''); ?>"></div>
                                    <div class="resi-history-content">
                                        <p class="resi-history-time">
                                            <?php echo e($h['date'] ?? ''); ?> <?php echo e($h['time'] ?? ''); ?>

                                        </p>
                                        <p class="resi-history-city"><?php echo e($h['city'] ?? '-'); ?></p>
                                        <p class="resi-history-desc"><?php echo e($h['desc'] ?? '-'); ?></p>
                                    </div>
                                </div>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                                <div style="padding:24px; text-align:center; color:var(--gray-mid);">
                                    Belum ada riwayat pengiriman.
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

            <?php else: ?>
                <div class="cek-resi-alert-warning">
                    ⚠️ Resi tidak ditemukan atau kurir tidak sesuai. Pastikan nomor resi dan kurir yang dipilih sudah benar.
                </div>
            <?php endif; ?>
        <?php endif; ?>

    </div>

</div>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/cek-resi.blade.php ENDPATH**/ ?>