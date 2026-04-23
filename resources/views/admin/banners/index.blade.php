{{-- FILE: resources/views/admin/banners/index.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Kelola Banner / Slider')
@section('content')

<div style="max-width:900px;">

    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
        <div>
            <h1 class="admin-page-title">🖼️ Kelola Banner Slider</h1>
            <p style="font-size:14px;color:#9CA3AF;margin-top:4px;">Kelola gambar slider di landing page & dashboard</p>
        </div>
    </div>

    @if(session('success'))
        <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    {{-- Upload Banner Baru --}}
    <div class="form-card" style="margin-bottom:28px; padding: 24px;">
        <h3 style="font-size:15px;font-weight:700;color:#2D1B69;margin-bottom:16px;">➕ Tambah Banner Baru</h3>
        <form action="{{ route('admin.banners.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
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
                    @error('image')<span style="font-size:12px;color:#ef4444;">{{ $message }}</span>@enderror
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

    {{-- Daftar Banner --}}
    <div class="form-card" style="padding: 24px;">
        <h3 style="font-size:15px;font-weight:700;color:#2D1B69;margin-bottom:16px;">
            Daftar Banner ({{ $banners->count() }} slide)
        </h3>

        @if($banners->isEmpty())
            <div style="text-align:center;padding:48px 24px;color:#9CA3AF;">
                <p style="font-size:40px;margin-bottom:12px;">🖼️</p>
                <p>Belum ada banner. Upload gambar pertama!</p>
            </div>
        @else
        <div style="display:flex;flex-direction:column;gap:14px;">
            @foreach($banners as $banner)
            <div style="display:flex;align-items:center;gap:16px;padding:14px;border:1px solid #DDD6FE;border-radius:10px;background:#F5F3FF;">

                {{-- Preview --}}
                <img src="{{ asset('storage/' . $banner->image) }}"
                     style="width:160px;height:64px;object-fit:cover;border-radius:6px;flex-shrink:0;border:1px solid #DDD6FE;">

                {{-- Info --}}
                <div style="flex:1;">
                    <p style="font-size:14px;font-weight:600;color:#2D1B69;">
                        {{ $banner->title ?: 'Banner #' . $banner->id }}
                    </p>
                    <p style="font-size:12px;color:#7C3AED;margin-top:2px;">
                        Urutan: {{ $banner->urutan }} ·
                        <span style="color:{{ $banner->is_active ? '#06B6D4' : '#9CA3AF' }};font-weight:600;">
                            {{ $banner->is_active ? '✅ Aktif' : '⛔ Nonaktif' }}
                        </span>
                    </p>
                </div>

                {{-- Actions --}}
                <div style="display:flex;gap:8px;align-items:center;flex-shrink:0;">

                    {{-- Naik --}}
                    <form action="{{ route('admin.banners.moveUp', $banner) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" title="Geser ke atas" class="btn-secondary"
                                style="width:36px;height:36px;padding:0;font-size:16px;">↑</button>
                    </form>

                    {{-- Turun --}}
                    <form action="{{ route('admin.banners.moveDown', $banner) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" title="Geser ke bawah" class="btn-secondary"
                                style="width:36px;height:36px;padding:0;font-size:16px;">↓</button>
                    </form>

                    {{-- Toggle aktif --}}
                    <form action="{{ route('admin.banners.toggle', $banner) }}" method="POST">
                        @csrf @method('PATCH')
                        <button type="submit" class="btn-secondary"
                                style="padding:6px 14px;font-size:13px;background:{{ $banner->is_active ? '#EDE9FE' : '#F5F3FF' }};border-color:{{ $banner->is_active ? '#7C3AED' : '#DDD6FE' }};">
                            {{ $banner->is_active ? 'Nonaktifkan' : 'Aktifkan' }}
                        </button> 
                    </form>

                    {{-- Hapus --}}
                    <form action="{{ route('admin.banners.destroy', $banner) }}" method="POST"
                          onsubmit="return confirm('Hapus banner ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn-delete"
                                style="padding:6px 14px;font-size:13px;">
                            Hapus
                        </button>
                    </form>
                </div> 
            </div>
            @endforeach
        </div>
        @endif
    </div>

</div>
@endsection