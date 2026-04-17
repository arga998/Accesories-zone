{{-- FILE: resources/views/profile/edit.blade.php --}}
@extends('layouts.app')
@section('title', 'Profil Saya')
@section('content')

<div class="profile-page">

    {{-- Header --}}
    <div class="profile-header">
        <div class="profile-avatar-wrap">
            <div class="profile-avatar-lg">
                {{ strtoupper(substr($user->name, 0, 1)) }}
            </div>
            <div>
                <p class="profile-name">{{ $user->name }}</p>
                <p class="profile-email">{{ $user->email }}</p>
            </div>
        </div>
    </div>

    <div class="profile-layout">

        {{-- Sidebar --}}
        <div class="profile-sidebar">
            <a href="{{ route('profile.edit') }}" class="profile-nav-item active">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"/><circle cx="12" cy="7" r="4"/>
                </svg>
                Profil Saya
            </a>
            <a href="{{ route('orders.index') }}" class="profile-nav-item">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path d="M6 2 3 6v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6l-3-4z"/>
                    <line x1="3" y1="6" x2="21" y2="6"/><path d="M16 10a4 4 0 0 1-8 0"/>
                </svg>
                Pesanan Saya
            </a>
            <a href="{{ route('cek-resi') }}" class="profile-nav-item">
                <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <rect x="1" y="3" width="15" height="13"/><polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                    <circle cx="5.5" cy="18.5" r="2.5"/><circle cx="18.5" cy="18.5" r="2.5"/>
                </svg>
                Cek Resi
            </a>
            <div class="profile-nav-divider"></div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="profile-nav-item profile-nav-logout">
                    <svg width="16" height="16" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                        <polyline points="16 17 21 12 16 7"/><line x1="21" y1="12" x2="9" y2="12"/>
                    </svg>
                    Log Out
                </button>
            </form>
        </div>

        {{-- Content --}}
        <div class="profile-content">

            {{-- Alert --}}
            @if(session('success'))
                <div class="profile-alert-success">✅ {{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="profile-alert-error">❌ {{ session('error') }}</div>
            @endif

            {{-- ── Card 1: Data Profil (hanya nama & alamat) ── --}}
            <div class="profile-card">
                <h3 class="profile-card-title">Data Profil</h3>

                <form method="POST" action="{{ route('profile.update') }}">
                    @csrf
                    @method('PATCH')

                    {{-- Nama — BISA DIUBAH --}}
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">Nama Lengkap <span style="color:var(--orange);">*</span></label>
                        <input type="text" name="name"
                               class="profile-input @error('name') is-error @enderror"
                               value="{{ old('name', $user->name) }}"
                               placeholder="Nama lengkap" required>
                        @error('name')
                            <span class="profile-error">{{ $message }}</span>
                        @enderror
                    </div>

                    {{-- Email — READONLY, tidak bisa diubah --}}
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">
                            Email
                            <span style="font-size:11px; font-weight:400; color:var(--gray-mid); margin-left:6px;">
                                (tidak dapat diubah)
                            </span>
                        </label>
                        <input type="email"
                               class="profile-input"
                               value="{{ $user->email }}"
                               disabled
                               style="background:#F8FAFC; color:var(--gray-mid); cursor:not-allowed;">
                    </div>

                    {{-- Telepon — READONLY, tidak bisa diubah --}}
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">
                            Nomor Telepon
                            <span style="font-size:11px; font-weight:400; color:var(--gray-mid); margin-left:6px;">
                                (tidak dapat diubah)
                            </span>
                        </label>
                        <input type="tel"
                               class="profile-input"
                               value="{{ $user->phone_number ?? '-' }}"
                               disabled
                               style="background:#F8FAFC; color:var(--gray-mid); cursor:not-allowed;">
                    </div>

                    {{-- Alamat — BISA DIUBAH --}}
                    <div class="profile-form-group" style="margin-bottom:20px;">
                        <label class="profile-label">Alamat</label>
                        <textarea name="address"
                                  class="profile-input profile-textarea @error('address') is-error @enderror"
                                  rows="3"
                                  placeholder="Alamat lengkap kamu">{{ old('address', $user->address) }}</textarea>
                        @error('address')
                            <span class="profile-error">{{ $message }}</span>
                        @enderror
                        <p style="font-size:12px; color:var(--gray-mid); margin-top:4px;">
                            💡 Alamat ini akan dipakai sebagai default saat checkout.
                        </p>
                    </div>

                    <div class="profile-form-actions">
                        <button type="submit" class="profile-btn-save">Simpan Perubahan</button>
                    </div>
                </form>
            </div>

            {{-- ── Card 2: Ubah Password ── --}}
            <div class="profile-card">
                <h3 class="profile-card-title">Ubah Password</h3>

                <form method="POST" action="{{ route('profile.password') }}">
                    @csrf
                    @method('PATCH')

                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">Password Lama <span style="color:var(--orange);">*</span></label>
                        <input type="password" name="current_password"
                               class="profile-input @error('current_password') is-error @enderror"
                               placeholder="Masukkan password lama">
                        @error('current_password')
                            <span class="profile-error">{{ $message }}</span>
                        @enderror
                    </div>

                    <div class="profile-form-grid">
                        <div class="profile-form-group">
                            <label class="profile-label">Password Baru <span style="color:var(--orange);">*</span></label>
                            <input type="password" name="password"
                                   class="profile-input @error('password') is-error @enderror"
                                   placeholder="Min. 8 karakter">
                            @error('password')
                                <span class="profile-error">{{ $message }}</span>
                            @enderror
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

            {{-- ── Card 3: Hapus Akun ── --}}
            <div class="profile-card profile-card-danger">
                <h3 class="profile-card-title" style="color:#dc2626;">Hapus Akun</h3>
                <p style="font-size:14px; color:var(--gray-dark); margin-bottom:20px; line-height:1.6;">
                    Setelah akun dihapus, semua data akan dihapus permanen dan tidak dapat dipulihkan.
                </p>
                <form method="POST" action="{{ route('profile.destroy') }}"
                      onsubmit="return confirm('Yakin ingin menghapus akun? Tindakan ini tidak dapat dibatalkan!')">
                    @csrf
                    @method('DELETE')
                    <div class="profile-form-group" style="margin-bottom:16px;">
                        <label class="profile-label">Konfirmasi dengan Password</label>
                        <input type="password" name="password"
                               class="profile-input @error('password') is-error @enderror"
                               placeholder="Masukkan password kamu">
                        @error('password')
                            <span class="profile-error">{{ $message }}</span>
                        @enderror
                    </div>
                    <button type="submit" class="profile-btn-danger">Hapus Akun Saya</button>
                </form>
            </div>

        </div>
    </div>
</div>
@endsection