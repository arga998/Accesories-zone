{{-- FILE: resources/views/admin/categories/create.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Tambah Kategori')
@section('content')

<div class="page-header">
    <h1 class="admin-page-title">Tambah Kategori</h1>
    <a href="{{ route('admin.categories.index') }}" class="btn-secondary">← Kembali</a>
</div>

<div class="form-card">
    <form action="{{ route('admin.categories.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form-group">
            <label class="form-label">Nama Kategori <span class="required">*</span></label>
            <input type="text" name="category_name"
                   class="form-input @error('category_name') input-error @enderror"
                   value="{{ old('category_name') }}"
                   placeholder="Contoh: Chargers" required>
            @error('category_name')
                <span class="form-error">{{ $message }}</span>
            @enderror
        </div>

        <div class="form-group">
            <label class="form-label">Gambar Kategori</label>
            <input type="file" name="image" accept="image/*"
                   class="form-input"
                   onchange="previewImage(this)">
            @error('image')
                <span class="form-error">{{ $message }}</span>
            @enderror
            <div id="imagePreview" style="margin-top:12px; display:none;">
                <img id="previewImg" src=""
                     style="width:120px; height:120px; object-fit:cover; border-radius:8px; border:1px solid #E2E8F0;">
            </div>
            <small style="color:#94A3B8; margin-top:4px; display:block;">Format: JPG, PNG, WEBP. Max 2MB.</small>
        </div>

        <div class="form-actions">
            <button type="submit" class="btn-primary">Simpan Kategori</button>
            <a href="{{ route('admin.categories.index') }}" class="btn-secondary">Batal</a>
        </div>
    </form>
</div>

@endsection

@push('scripts')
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
@endpush