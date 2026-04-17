

<?php $__env->startSection('title', 'Tambah Produk'); ?>
<?php $__env->startSection('content'); ?>

<div class="page-header">
    <h1 class="admin-page-title">Tambah Produk</h1>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="btn-secondary">← Kembali</a>
</div>

<form action="<?php echo e(route('admin.products.store')); ?>" method="POST" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
<div class="form-card">

    <div class="form-grid-2">
        <div class="form-group">
            <label class="form-label">Nama Produk <span class="required">*</span></label>
            <input type="text" name="product_name"
                   class="form-input <?php $__errorArgs = ['product_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> input-error <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>"
                   value="<?php echo e(old('product_name')); ?>" placeholder="cth: Case iPhone 15 Pro" required>
            <?php $__errorArgs = ['product_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?><span class="form-error"><?php echo e($message); ?></span><?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
        </div>
        <div class="form-group">
            <label class="form-label">Kategori <span class="required">*</span></label>
            <select name="category_id" class="form-input" required>
                <option value="">-- Pilih Kategori --</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->category_id); ?>"
                            <?php echo e(old('category_id') == $cat->category_id ? 'selected' : ''); ?>>
                        <?php echo e($cat->category_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Harga <span class="required">*</span></label>
            <input type="number" name="price" class="form-input"
                   value="<?php echo e(old('price')); ?>" min="0" placeholder="cth: 50000" required>
        </div>
        <div class="form-group">
            <label class="form-label">Stok <span class="required">*</span></label>
            <input type="number" name="stok" class="form-input"
                   value="<?php echo e(old('stok', 0)); ?>" min="0" required>
        </div>
    </div>

    <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="4" class="form-input"
                  placeholder="Deskripsi lengkap produk..."><?php echo e(old('description')); ?></textarea>
    </div>

    
    <div class="form-group">
        <label class="form-label">Pilihan Warna</label>
        <small style="color:#94A3B8; display:block; margin-bottom:8px;">
            Pisahkan dengan koma. cth: <strong>Hitam, Putih, Biru, Merah</strong> — kosongkan jika tidak ada pilihan warna.
        </small>
        <input type="text" name="colors" class="form-input"
               value="<?php echo e(old('colors')); ?>"
               placeholder="Hitam, Putih, Biru, Merah">
        
        <div id="colorPreview" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:10px;"></div>
    </div>

</div>


<div class="form-card" style="margin-top:0;">

    
    <div class="form-group">
        <label class="form-label">Gambar Utama <span class="required">*</span></label>
        <input type="file" name="image" accept="image/*" class="form-input"
               onchange="previewMain(this)" required>
        <div id="mainPreview" style="margin-top:10px; display:none;">
            <img id="mainPreviewImg" src=""
                 style="width:130px; height:130px; object-fit:contain; border-radius:10px; border:1px solid #E2E8F0;">
        </div>
        <small style="color:#94A3B8; margin-top:4px; display:block;">
            Format JPG/PNG/WEBP, max 2MB. Gambar ini menjadi thumbnail utama.
        </small>
    </div>

    
    <div class="form-group" style="margin-bottom:0;">
        <label class="form-label">Gambar Tambahan (Maks. 5)</label>
        <small style="color:#94A3B8; display:block; margin-bottom:10px;">
            Upload gambar-gambar berbeda produk (tampak samping, detail, warna berbeda, dll).
            Akan ditampilkan sebagai thumbnail di halaman detail produk.
        </small>
        <div id="extraImagesWrap" style="display:flex; flex-direction:column; gap:8px;">
            <div style="display:flex; gap:10px; align-items:center;">
                <input type="file" name="extra_images[]" accept="image/*" class="form-input"
                       style="flex:1;" onchange="previewExtra(this)">
                <button type="button" onclick="addExtraImage()" class="btn-secondary" style="white-space:nowrap; flex-shrink:0;">
                    + Baris
                </button>
            </div>
        </div>
        <div id="extraPreviewWrap" style="display:flex; gap:8px; flex-wrap:wrap; margin-top:12px;"></div>
    </div>

</div>

<div style="display:flex; gap:12px; margin-top:16px;">
    <button type="submit" class="btn-primary">💾 Simpan Produk</button>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="btn-secondary">Batal</a>
</div>

</form>

<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
// Preview gambar utama
function previewMain(input) {
    if (input.files?.[0]) {
        const r = new FileReader();
        r.onload = e => {
            document.getElementById('mainPreviewImg').src = e.target.result;
            document.getElementById('mainPreview').style.display = 'block';
        };
        r.readAsDataURL(input.files[0]);
    }
}

// Preview gambar tambahan
function previewExtra(input) {
    if (input.files?.[0]) {
        const r = new FileReader();
        r.onload = e => {
            const img = document.createElement('img');
            img.src = e.target.result;
            img.style.cssText = 'width:80px;height:80px;object-fit:contain;border-radius:8px;border:1px solid #E2E8F0;background:#F8FAFC;';
            document.getElementById('extraPreviewWrap').appendChild(img);
        };
        r.readAsDataURL(input.files[0]);
    }
}

// Tambah baris upload gambar
let extraCount = 1;
function addExtraImage() {
    if (extraCount >= 5) { alert('Maksimal 5 gambar tambahan!'); return; }
    const wrap = document.getElementById('extraImagesWrap');
    const row  = document.createElement('div');
    row.style.cssText = 'display:flex; gap:10px; align-items:center;';
    row.innerHTML = `
        <input type="file" name="extra_images[]" accept="image/*"
               class="form-input" style="flex:1;" onchange="previewExtra(this)">
        <button type="button" onclick="this.parentElement.remove()" class="btn-delete" style="flex-shrink:0;">✕</button>
    `;
    wrap.appendChild(row);
    extraCount++;
}

// Preview warna
document.querySelector('input[name="colors"]').addEventListener('input', function() {
    const preview = document.getElementById('colorPreview');
    const colors  = this.value.split(',').map(c => c.trim()).filter(Boolean);
    const colorMap = {
        'hitam':'#1a1a1a','putih':'#f5f5f5','merah':'#ef4444','biru':'#3b82f6',
        'hijau':'#22c55e','kuning':'#eab308','pink':'#ec4899','ungu':'#a855f7',
        'orange':'#f97316','abu':'#9ca3af','abu-abu':'#9ca3af','silver':'#c0c0c0',
        'gold':'#d4af37','rose gold':'#b76e79','navy':'#1e3a8a','tosca':'#14b8a6',
    };
    preview.innerHTML = colors.map(c =>
        `<span style="display:inline-flex;align-items:center;gap:6px;padding:4px 10px;background:#F1F5F9;border-radius:20px;font-size:12px;font-weight:600;">
            <span style="width:14px;height:14px;border-radius:50%;background:${colorMap[c.toLowerCase()]||'#CBD5E1'};border:1px solid rgba(0,0,0,0.1);display:inline-block;"></span>
            ${c}
        </span>`
    ).join('');
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/products/create.blade.php ENDPATH**/ ?>