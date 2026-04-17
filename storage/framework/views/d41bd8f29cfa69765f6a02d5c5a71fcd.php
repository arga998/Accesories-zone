

<?php $__env->startSection('title', 'Edit Produk'); ?>
<?php $__env->startSection('content'); ?>

<?php
    $colorsString = '';
    if ($product->colors && is_array($product->colors) && count($product->colors) > 0) {
        $colorsString = implode(', ', $product->colors);
    }
?>

<div class="page-header">
    <h1 class="admin-page-title">Edit Produk</h1>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="btn-secondary">← Kembali</a>
</div>

<form action="<?php echo e(route('admin.products.update', $product->product_id)); ?>"
      method="POST" enctype="multipart/form-data">
<?php echo csrf_field(); ?>
<?php echo method_field('PUT'); ?>

<div class="form-card">
    <div class="form-grid-2">
        <div class="form-group">
            <label class="form-label">Nama Produk <span class="required">*</span></label>
            <input type="text" name="product_name" class="form-input"
                   value="<?php echo e(old('product_name', $product->product_name)); ?>" required>
        </div>
        <div class="form-group">
            <label class="form-label">Kategori <span class="required">*</span></label>
            <select name="category_id" class="form-input" required>
                <option value="">-- Pilih --</option>
                <?php $__currentLoopData = $categories; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $cat): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <option value="<?php echo e($cat->category_id); ?>"
                            <?php echo e(old('category_id', $product->category_id) == $cat->category_id ? 'selected' : ''); ?>>
                        <?php echo e($cat->category_name); ?>

                    </option>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </select>
        </div>
        <div class="form-group">
            <label class="form-label">Harga (Rp) <span class="required">*</span></label>
            <input type="number" name="price" class="form-input"
                   value="<?php echo e(old('price', $product->price)); ?>" min="0" required>
        </div>
        <div class="form-group">
            <label class="form-label">Stok <span class="required">*</span></label>
            <input type="number" name="stok" class="form-input"
                   value="<?php echo e(old('stok', $product->stok)); ?>" min="0" required>
        </div>
    </div>
    <div class="form-group">
        <label class="form-label">Deskripsi</label>
        <textarea name="description" rows="4" class="form-input"><?php echo e(old('description', $product->description)); ?></textarea>
    </div>
    <div class="form-group" style="margin-bottom:0;">
        <label class="form-label">Pilihan Warna</label>
        <small style="color:#64748B; display:block; margin-bottom:8px;">
            Pisahkan dengan koma. Contoh: <code style="background:#F1F5F9;padding:2px 6px;border-radius:4px;">Hitam, Putih, Biru</code>
        </small>
        <input type="text" name="colors" id="colorsInput" class="form-input"
               value="<?php echo e(old('colors', $colorsString)); ?>"
               placeholder="Hitam, Putih, Merah, Biru">
        <div id="colorPreview" style="display:flex;gap:8px;flex-wrap:wrap;margin-top:10px;min-height:32px;"></div>
        <?php if($colorsString): ?>
            <p style="font-size:12px;color:#64748B;margin-top:6px;">
                Warna saat ini: <strong><?php echo e($colorsString); ?></strong>
            </p>
        <?php else: ?>
            <p style="font-size:12px;color:#94A3B8;margin-top:6px;">Belum ada warna tersimpan.</p>
        <?php endif; ?>
    </div>
</div>

<div class="form-card">
    <h3 style="font-size:16px;font-weight:700;color:#0F172A;margin-bottom:20px;padding-bottom:12px;border-bottom:1px solid #F1F5F9;">📷 Gambar Produk</h3>

    <div class="form-group">
        <label class="form-label">Gambar Utama</label>
        <?php if($product->image): ?>
        <div style="margin-bottom:10px;">
            <img src="<?php echo e(asset('storage/' . $product->image)); ?>"
                 style="width:130px;height:130px;object-fit:contain;border-radius:10px;border:1px solid #E2E8F0;background:#F8FAFC;">
            <p style="font-size:11px;color:#94A3B8;margin-top:4px;">Saat ini</p>
        </div>
        <?php endif; ?>
        <input type="file" name="image" accept="image/*" class="form-input" onchange="previewMain(this)">
        <div id="mainPreview" style="display:none;margin-top:10px;">
            <img id="mainPreviewImg" src=""
                 style="width:130px;height:130px;object-fit:contain;border-radius:10px;border:1px solid #E2E8F0;">
        </div>
        <small style="color:#94A3B8;margin-top:4px;display:block;">Kosongkan jika tidak ingin mengganti.</small>
    </div>

    <?php if($product->images->count() > 0): ?>
    <div class="form-group">
        <label class="form-label">Gambar Tambahan Saat Ini (<?php echo e($product->images->count()); ?> foto)</label>
        <small style="color:#64748B;display:block;margin-bottom:10px;">Klik ✕ merah untuk menghapus.</small>
        <div style="display:flex;gap:12px;flex-wrap:wrap;">
            <?php $__currentLoopData = $product->images; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $img): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div id="imgWrap-<?php echo e($img->id); ?>" style="position:relative;text-align:center;">
                <img src="<?php echo e(asset('storage/' . $img->image)); ?>"
                     id="imgEl-<?php echo e($img->id); ?>"
                     style="width:90px;height:90px;object-fit:contain;border-radius:8px;border:2px solid #E2E8F0;background:#F8FAFC;display:block;">
                <label style="position:absolute;top:-6px;right:-6px;width:22px;height:22px;background:#ef4444;color:#fff;border-radius:50%;display:flex;align-items:center;justify-content:center;cursor:pointer;font-size:11px;font-weight:700;border:2px solid #fff;">
                    <input type="checkbox" name="delete_images[]" value="<?php echo e($img->id); ?>"
                           style="display:none;" onchange="markDelete(this, <?php echo e($img->id); ?>)">✕
                </label>
                <p style="font-size:10px;color:#94A3B8;margin-top:4px;">Foto <?php echo e($loop->iteration); ?></p>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
    </div>
    <?php endif; ?>

    <div class="form-group" style="margin-bottom:0;">
        <label class="form-label">Tambah Gambar Baru</label>
        <small style="color:#64748B;display:block;margin-bottom:10px;">
            Tidak ada batas jumlah — ditampilkan dengan arrow di halaman produk.
        </small>
        <div id="extraImagesWrap" style="display:flex;flex-direction:column;gap:8px;">
            <div style="display:flex;gap:10px;align-items:center;">
                <input type="file" name="extra_images[]" accept="image/*"
                       class="form-input" style="flex:1;" onchange="previewExtra(this)">
                <button type="button" onclick="addExtraRow()" class="btn-secondary"
                        style="white-space:nowrap;flex-shrink:0;">+ Tambah</button>
            </div>
        </div>
        <div id="extraPreviewWrap"
             style="display:flex;gap:8px;flex-wrap:wrap;margin-top:12px;padding:12px;background:#F8FAFC;border-radius:8px;min-height:48px;">
            <span style="color:#94A3B8;font-size:12px;align-self:center;" id="noPreviewText">Preview gambar baru</span>
        </div>
    </div>
</div>

<div style="display:flex;gap:12px;margin-top:4px;">
    <button type="submit" class="btn-primary">💾 Update Produk</button>
    <a href="<?php echo e(route('admin.products.index')); ?>" class="btn-secondary">Batal</a>
</div>

</form>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function previewMain(input) {
    if (!input.files?.[0]) return;
    const r = new FileReader();
    r.onload = e => {
        document.getElementById('mainPreviewImg').src = e.target.result;
        document.getElementById('mainPreview').style.display = 'block';
    };
    r.readAsDataURL(input.files[0]);
}
let pc = 0;
function previewExtra(input) {
    if (!input.files?.[0]) return;
    const r = new FileReader();
    r.onload = e => {
        document.getElementById('noPreviewText')?.remove();
        const wrap = document.getElementById('extraPreviewWrap');
        const div  = document.createElement('div');
        div.style.cssText = 'text-align:center;';
        div.innerHTML = `<img src="${e.target.result}" style="width:80px;height:80px;object-fit:contain;border-radius:8px;border:1px solid #E2E8F0;background:#fff;">
            <span style="font-size:10px;color:#94A3B8;margin-top:2px;display:block;">Baru ${++pc}</span>`;
        wrap.appendChild(div);
    };
    r.readAsDataURL(input.files[0]);
}
function addExtraRow() {
    const wrap = document.getElementById('extraImagesWrap');
    const row  = document.createElement('div');
    row.style.cssText = 'display:flex;gap:10px;align-items:center;';
    row.innerHTML = `<input type="file" name="extra_images[]" accept="image/*" class="form-input" style="flex:1;" onchange="previewExtra(this)">
        <button type="button" onclick="this.parentElement.remove()" class="btn-delete" style="flex-shrink:0;">✕</button>`;
    wrap.appendChild(row);
}
function markDelete(cb, id) {
    const w = document.getElementById('imgWrap-'+id);
    const i = document.getElementById('imgEl-'+id);
    w.style.opacity = cb.checked ? '0.3' : '1';
    i.style.filter  = cb.checked ? 'grayscale(1)' : 'none';
}

const COLOR_MAP = {
    'hitam':'#1a1a1a','putih':'#f0f0f0','merah':'#ef4444','biru':'#3b82f6','hijau':'#22c55e',
    'kuning':'#eab308','pink':'#ec4899','ungu':'#a855f7','orange':'#f97316','abu':'#9ca3af',
    'abu-abu':'#9ca3af','silver':'#c0c0c0','gold':'#d4af37','rose gold':'#b76e79',
    'navy':'#1e3a8a','tosca':'#14b8a6','coklat':'#92400e','krem':'#fef3c7','maroon':'#7f1d1d',
    'biru navy':'#1e3a8a','biru tua':'#1e40af','biru muda':'#93c5fd',
};
function renderColorPreview(val) {
    const p = document.getElementById('colorPreview');
    const colors = val.split(',').map(c=>c.trim()).filter(Boolean);
    p.innerHTML = colors.map(c => {
        const hex = COLOR_MAP[c.toLowerCase()] || '#CBD5E1';
        return `<span style="display:inline-flex;align-items:center;gap:6px;padding:5px 12px;background:#F1F5F9;border-radius:20px;font-size:13px;font-weight:600;color:#0F172A;">
            <span style="width:16px;height:16px;border-radius:50%;background:${hex};border:1.5px solid rgba(0,0,0,0.12);flex-shrink:0;"></span>${c}</span>`;
    }).join('');
}
const ci = document.getElementById('colorsInput');
renderColorPreview(ci.value);
ci.addEventListener('input', e => renderColorPreview(e.target.value));
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('admin.layouts.sidebar', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\E Commerce1\AccesZone\resources\views/admin/products/edit.blade.php ENDPATH**/ ?>