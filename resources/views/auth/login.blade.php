@extends('layouts.app')

@section('title', 'Masuk – Accecories Zone')

@section('content')

<div class="auth-wrapper">

    <div class="auth-bg"></div>
    <div class="auth-overlay"></div>

    <div class="auth-card">

        <div class="auth-card-header">
            <h1 class="auth-title">Masuk</h1>
        </div>

        {{-- Form dengan action ke route login --}}
        <form method="POST" action="{{ route('login') }}" class="auth-form">
            @csrf

            {{-- Session error --}}
            @if (session('status'))
                <div class="form-success">{{ session('status') }}</div>
            @endif

            {{-- Email --}}
            <div class="form-group">
                <label class="form-label" for="email">Alamat Email</label>
                <input
                    type="email"
                    id="email"
                    name="email"
                    class="form-input @error('email') input-error @enderror"
                    placeholder="Masukkan alamat email anda"
                    value="{{ old('email') }}"
                    autocomplete="email"
                    required
                    autofocus
                >
                @error('email')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Password --}}
            <div class="form-group">
                <div class="form-label-row">
                    <label class="form-label" for="password">Kata Sandi</label>
                    @if (Route::has('password.request'))
                        <a href="{{ route('password.request') }}" class="form-link-sm">
                            lupa sandi anda?
                        </a>
                    @endif
                </div>
                <div class="input-password-wrap">
                    <input
                        type="password"
                        id="password"
                        name="password"
                        class="form-input @error('password') input-error @enderror"
                        placeholder="Masukkan kata sandi anda"
                        autocomplete="current-password"
                        required
                    >
                    <button type="button" class="toggle-password" onclick="togglePassword('password', this)">
                        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
                            <circle cx="12" cy="12" r="3"/>
                        </svg>
                    </button>
                </div>
                @error('password')
                    <span class="form-error">{{ $message }}</span>
                @enderror
            </div>

            {{-- Remember me --}}
            <div class="form-checkbox">
                <input type="checkbox" id="remember" name="remember" class="checkbox-input">
                <label for="remember" class="checkbox-label">Ingat saya</label>
            </div>

            {{-- Tombol Masuk --}}
            <button type="submit" class="btn-auth">MASUK</button>

        </form>

        <div class="auth-card-footer">
            <p>Belum punya akun? <a href="{{ route('register') }}" class="auth-link">Daftar sekarang</a></p>
        </div>

    </div>
</div>

@endsection

@push('scripts')
<script>
function togglePassword(inputId, btn) {
    const input = document.getElementById(inputId);
    const isPassword = input.type === 'password';
    input.type = isPassword ? 'text' : 'password';

    // Ganti icon
    btn.innerHTML = isPassword ? `
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94"/>
            <path d="M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19"/>
            <line x1="1" y1="1" x2="23" y2="23"/>
        </svg>
    ` : `
        <svg width="18" height="18" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/>
            <circle cx="12" cy="12" r="3"/>
        </svg>
    `;
}
</script>
@endpush