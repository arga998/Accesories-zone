{{-- FILE: resources/views/checkout/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Checkout')
@section('content')

<div class="checkout-page">
    <h1 class="checkout-page-title">Checkout</h1>

    @if(session('error'))
        <div class="cart-alert-error" style="margin-bottom:20px;">{{ session('error') }}</div>
    @endif

    <form action="{{ route('checkout.process') }}" method="POST" id="checkoutForm">
        @csrf
        {{-- Voucher code dikirim via hidden input yang diisi JS --}}
        <input type="hidden" name="voucher_code" id="appliedVoucherCode" value="">
        <input type="hidden" name="discount_amount" id="appliedDiscountAmount" value="0">

        <div class="checkout-layout">

            {{-- ─── KIRI ─── --}}
            <div class="checkout-left">

                {{-- Data Penerima --}}
                <div class="checkout-section-card">
                    <h3 class="checkout-section-title">
                        <span class="checkout-section-icon">👤</span>
                        Data Penerima
                    </h3>
                    <div class="checkout-grid-2">
                        <div class="checkout-form-group">
                            <label class="checkout-label">Nama Penerima <span style="color:var(--orange);">*</span></label>
                            <input type="text" name="receiver_name"
                                   class="checkout-input"
                                   value="{{ old('receiver_name', auth()->user()->name) }}"
                                   placeholder="Nama penerima" required>
                        </div>
                        <div class="checkout-form-group">
                            <label class="checkout-label">Nomor Telepon <span style="color:var(--orange);">*</span></label>
                            <input type="text" name="phone"
                                   class="checkout-input"
                                   value="{{ old('phone', auth()->user()->phone_number) }}"
                                   placeholder="08xxxxxxxxxx" required>
                        </div>
                    </div>
                    <div class="checkout-form-group">
                        <label class="checkout-label">Alamat Lengkap <span style="color:var(--orange);">*</span></label>
                        <textarea name="address" class="checkout-input checkout-textarea"
                                  rows="3" placeholder="Jl. contoh No. 123, Kota, Provinsi"
                                  required>{{ old('address', auth()->user()->address) }}</textarea>
                    </div>
                    <p style="font-size:12px;color:var(--gray-dark);margin-top:4px;">
                        💡 Data diisi otomatis dari profil. Bisa diubah sesuai kebutuhan.
                    </p>
                </div>

                {{-- Metode Pembayaran --}}
                <div class="checkout-section-card">
                    <h3 class="checkout-section-title">
                        <span class="checkout-section-icon">💳</span>
                        Metode Pembayaran
                    </h3>
                    <div class="midtrans-info-box">
                        <div class="midtrans-info-logo"><span style="font-size:32px;">🏦</span></div>
                        <div class="midtrans-info-text">
                            <p class="midtrans-info-title">Semua Metode Tersedia</p>
                            <p class="midtrans-info-desc">Pilih metode pembayaran favoritmu di langkah selanjutnya</p>
                        </div>
                    </div>
                    <div class="midtrans-methods">
                        <div class="midtrans-method-item"><span>🏦</span><span>Transfer Bank (BCA, BRI, BNI, Mandiri)</span></div>
                        <div class="midtrans-method-item"><span>📱</span><span>E-Wallet (GoPay, OVO, Dana, ShopeePay)</span></div>
                        <div class="midtrans-method-item"><span>📷</span><span>QRIS</span></div>
                        <div class="midtrans-method-item"><span>💳</span><span>Kartu Kredit / Debit</span></div>
                    </div>
                    <div class="midtrans-powered">
                        <span>Pembayaran aman diproses oleh</span><strong>Midtrans</strong>
                    </div>
                </div>

            </div>

            {{-- ─── KANAN ─── --}}
            <div class="checkout-right">
                <div class="checkout-summary-card">
                    <h3 class="checkout-section-title">
                        <span class="checkout-section-icon">🧾</span>
                        Ringkasan Pesanan
                    </h3>

                    @foreach($cartItems as $item)
                    <div class="checkout-item-row">
                        @if($item->product->image)
                            <img src="{{ asset('storage/' . $item->product->image) }}"
                                 alt="{{ $item->product->product_name }}"
                                 class="checkout-item-img" style="object-fit:contain;">
                        @else
                            <div class="checkout-item-img checkout-item-placeholder">📦</div>
                        @endif
                        <div class="checkout-item-info">
                            <p class="checkout-item-name">{{ Str::limit($item->product->product_name, 28) }}</p>
                            <p style="font-size:11px;color:var(--gray-dark);">
                                ×{{ $item->quantity }}
                                @if($item->selected_color)
                                    · <span style="font-weight:600;">{{ $item->selected_color }}</span>
                                @endif
                            </p>
                        </div>
                        <span class="checkout-item-price">
                            Rp{{ number_format($item->product->price * $item->quantity, 0, ',', '.') }}
                        </span>
                    </div>
                    @endforeach

                    <div class="checkout-sum-divider"></div>

                    {{-- Subtotal --}}
                    <div class="checkout-sum-row">
                        <span>Subtotal</span>
                        <span id="subtotalDisplay">Rp{{ number_format($subtotal, 0, ',', '.') }}</span>
                    </div>

                    {{-- Diskon Voucher (hidden awalnya) --}}
                    <div class="checkout-sum-row" id="discountRow" style="display:none;color:#16a34a;">
                        <span>🎟️ Voucher (<span id="appliedCodeDisplay"></span>)</span>
                        <span id="discountDisplay" style="font-weight:700;">-Rp0</span>
                    </div>

                    <div class="checkout-sum-row">
                        <span>Pengiriman</span>
                        <span style="color:var(--orange);font-weight:600;">Gratis</span>
                    </div>

                    <div class="checkout-sum-divider"></div>

                    <div class="checkout-total-row">
                        <span>Total</span>
                        <span id="totalDisplay">Rp{{ number_format($total, 0, ',', '.') }}</span>
                    </div>

                    {{-- ─── VOUCHER INPUT ─── --}}
                    <div style="margin-bottom:16px;padding-bottom:16px;border-bottom:1px solid var(--gray-border);">
                        <label style="font-size:13px;font-weight:600;color:var(--text);display:block;margin-bottom:8px;">
                            🎟️ Kode Voucher
                        </label>
                        <div class="voucher-wrap">
                            <input type="text" id="voucherInput"
                                   class="voucher-input"
                                   placeholder="Masukkan kode voucher"
                                   oninput="this.value=this.value.toUpperCase()">
                            <button type="button" class="btn-apply-voucher" onclick="applyVoucher()">
                                Pakai
                            </button>
                        </div>
                        <p class="voucher-feedback" id="voucherFeedback"></p>
                    </div>

                    <button type="submit" class="btn-buat-pesanan">
                        Lanjut Pembayaran →
                    </button>
                    <p class="checkout-tos-text">
                        Dengan melanjutkan, kamu menyetujui syarat & ketentuan kami.
                    </p>
                </div>
            </div>

        </div>
    </form>
</div>

@endsection

@push('scripts')
<script>
const SUBTOTAL = {{ $subtotal }};
let appliedDiscount = 0;

function applyVoucher() {
    const code     = document.getElementById('voucherInput').value.trim();
    const feedback = document.getElementById('voucherFeedback');
    const input    = document.getElementById('voucherInput');

    if (!code) {
        feedback.textContent = '⚠️ Masukkan kode voucher terlebih dahulu.';
        feedback.className   = 'voucher-feedback error';
        return;
    }

    feedback.textContent = '⏳ Memeriksa voucher...';
    feedback.className   = 'voucher-feedback';
    input.className      = 'voucher-input';

    fetch('{{ route("voucher.check") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '',
            'Accept': 'application/json',
            'X-Requested-With': 'XMLHttpRequest',
        },
        body: JSON.stringify({ code: code, subtotal: SUBTOTAL }),
    })
    .then(r => r.json())
    .then(data => {
        if (data.valid) {
            appliedDiscount = data.discount;

            // Update hidden inputs
            document.getElementById('appliedVoucherCode').value    = code;
            document.getElementById('appliedDiscountAmount').value = data.discount;

            // Update UI
            document.getElementById('discountRow').style.display    = 'flex';
            document.getElementById('appliedCodeDisplay').textContent = code;
            document.getElementById('discountDisplay').textContent  = '-' + data.discount_fmt;
            document.getElementById('totalDisplay').textContent     = data.final_fmt;

            input.className    = 'voucher-input valid';
            feedback.textContent = '✅ ' + data.message;
            feedback.className   = 'voucher-feedback success';
        } else {
            clearVoucher();
            input.className    = 'voucher-input invalid';
            feedback.textContent = '❌ ' + data.message;
            feedback.className   = 'voucher-feedback error';
        }
    })
    .catch(() => {
        feedback.textContent = '❌ Gagal memeriksa voucher. Coba lagi.';
        feedback.className   = 'voucher-feedback error';
    });
}

function clearVoucher() {
    appliedDiscount = 0;
    document.getElementById('appliedVoucherCode').value    = '';
    document.getElementById('appliedDiscountAmount').value = '0';
    document.getElementById('discountRow').style.display   = 'none';
    document.getElementById('totalDisplay').textContent    =
        'Rp' + SUBTOTAL.toLocaleString('id-ID');
}

// Enter key untuk voucher
document.getElementById('voucherInput')?.addEventListener('keydown', e => {
    if (e.key === 'Enter') { e.preventDefault(); applyVoucher(); }
});
</script>
@endpush