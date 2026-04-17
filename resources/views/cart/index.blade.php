{{-- FILE: resources/views/cart/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Keranjang Belanja')
@section('content')

<div class="cart-page">
    <h1 class="cart-page-title">🛒 Keranjang Belanja</h1>

    @if(session('success'))
        <div class="cart-alert-success">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="cart-alert-error">{{ session('error') }}</div>
    @endif

    @if($carts->isEmpty())
        <div class="cart-empty-state">
            <p style="font-size:56px; margin-bottom:16px;">🛒</p>
            <p style="font-size:18px; font-weight:700; margin-bottom:8px;">Keranjang masih kosong</p>
            <p style="color:var(--gray-dark); margin-bottom:24px;">Yuk belanja aksesori HP favoritmu!</p>
            <a href="{{ route('products.index') }}" class="btn-beli-sekarang"
               style="display:inline-flex; width:auto; padding:12px 28px; text-decoration:none;">
                Mulai Belanja
            </a>
        </div>
    @else
    <div class="cart-layout">
        {{-- Desktop Table (hidden on mobile via CSS) --}}
        <div>
            <div class="cart-table-card">
                <table class="cart-table">
                    <thead>
                        <tr>
                            <th>PRODUK</th>
                            <th>HARGA</th>
                            <th>QTY</th>
                            <th>SUBTOTAL</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($carts as $cart)
                        <tr>
                            {{-- Produk --}}
                            <td>
                                <div class="cart-product-cell">
                                    @if($cart->product && $cart->product->image)
                                        <img src="{{ asset('storage/' . $cart->product->image) }}"
                                             class="cart-product-thumb" alt="{{ $cart->product->product_name }}">
                                    @else
                                        <div class="cart-product-thumb cart-thumb-placeholder">📦</div>
                                    @endif
                                    <div>
                                        <p class="cart-product-name">
                                            {{ $cart->product->product_name ?? 'Produk dihapus' }}
                                        </p>
                                        <p class="cart-product-cat">
                                            {{ $cart->product->category->category_name ?? '' }}
                                        </p>
                                        {{-- Tampilkan warna yang dipilih --}}
                                        @if($cart->selected_color)
                                        <div style="display:flex; align-items:center; gap:6px; margin-top:4px;">
                                            @php
                                            $colorMap = [
                                                'hitam'=>'#1a1a1a','putih'=>'#f0f0f0','merah'=>'#ef4444',
                                                'biru'=>'#3b82f6','hijau'=>'#22c55e','kuning'=>'#eab308',
                                                'pink'=>'#ec4899','ungu'=>'#a855f7','orange'=>'#f97316',
                                                'abu'=>'#9ca3af','silver'=>'#c0c0c0','gold'=>'#d4af37',
                                                'navy'=>'#1e3a8a','tosca'=>'#14b8a6',
                                            ];
                                            $hex = $colorMap[strtolower($cart->selected_color)] ?? '#CBD5E1';
                                            @endphp
                                            <span style="width:12px;height:12px;border-radius:50%;background:{{ $hex }};border:1.5px solid rgba(0,0,0,0.15);display:inline-block;"></span>
                                            <span style="font-size:12px; color:var(--gray-dark);">{{ $cart->selected_color }}</span>
                                        </div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            {{-- Harga --}}
                            <td class="cart-td-price">
                                Rp{{ number_format($cart->product->price ?? 0, 0, ',', '.') }}
                            </td>

                            {{-- Qty --}}
                            <td>
                                <form action="{{ route('cart.update', $cart->id) }}" method="POST">
                                    @csrf @method('PATCH')
                                    <div class="cart-qty-control">
                                        <button type="button"
                                                onclick="updateQty(this, -1, {{ $cart->product->stok ?? 99 }})">−</button>
                                        <input type="number" name="quantity"
                                               class="cart-qty-input"
                                               value="{{ $cart->quantity }}"
                                               min="1" max="{{ $cart->product->stok ?? 99 }}"
                                               onchange="this.form.submit()">
                                        <button type="button"
                                                onclick="updateQty(this, 1, {{ $cart->product->stok ?? 99 }})">+</button>
                                    </div>
                                </form>
                            </td>

                            {{-- Subtotal --}}
                            <td class="cart-td-subtotal">
                                Rp{{ number_format(($cart->product->price ?? 0) * $cart->quantity, 0, ',', '.') }}
                            </td>

                            {{-- Hapus --}}
                            <td>
                                <form action="{{ route('cart.remove', $cart->id) }}" method="POST">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="cart-remove-btn" title="Hapus">🗑️</button>
                                </form>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="cart-back-wrap">
                    <a href="{{ route('products.index') }}" class="cart-back-link">← Lanjut Belanja</a>
                </div>
            </div>

            {{-- Mobile Card Layout (visible on mobile, hidden on desktop via CSS) --}}
            <div class="cart-mobile-cards">
                @foreach($carts as $cart)
                @php
                    $colorMap = [
                        'hitam'=>'#1a1a1a','putih'=>'#f0f0f0','merah'=>'#ef4444',
                        'biru'=>'#3b82f6','hijau'=>'#22c55e','kuning'=>'#eab308',
                        'pink'=>'#ec4899','ungu'=>'#a855f7','orange'=>'#f97316',
                        'abu'=>'#9ca3af','silver'=>'#c0c0c0','gold'=>'#d4af37',
                        'navy'=>'#1e3a8a','tosca'=>'#14b8a6',
                    ];
                @endphp
                <div class="cart-mobile-card">
                    @if($cart->product && $cart->product->image)
                        <img src="{{ asset('storage/' . $cart->product->image) }}"
                             class="cart-mobile-card-img" alt="{{ $cart->product->product_name }}">
                    @else
                        <div class="cart-mobile-card-img-placeholder">📦</div>
                    @endif
                    <div class="cart-mobile-card-info">
                        <p class="cart-mobile-card-name">{{ $cart->product->product_name ?? 'Produk dihapus' }}</p>
                        <p class="cart-mobile-card-cat">{{ $cart->product->category->category_name ?? '' }}</p>
                        @if($cart->selected_color)
                            <div style="display:flex;align-items:center;gap:5px;margin-bottom:4px;">
                                <span style="width:10px;height:10px;border-radius:50%;background:{{ $colorMap[strtolower($cart->selected_color)] ?? '#CBD5E1' }};border:1px solid rgba(0,0,0,0.1);display:inline-block;"></span>
                                <span style="font-size:11px;color:var(--gray-dark);">{{ $cart->selected_color }}</span>
                            </div>
                        @endif
                        <p class="cart-mobile-card-price">Rp{{ number_format(($cart->product->price ?? 0) * $cart->quantity, 0, ',', '.') }}</p>
                        <div class="cart-mobile-card-bottom">
                            <form action="{{ route('cart.update', $cart->id) }}" method="POST">
                                @csrf @method('PATCH')
                                <div class="cart-qty-control">
                                    <button type="button"
                                            onclick="updateQty(this, -1, {{ $cart->product->stok ?? 99 }})">−</button>
                                    <input type="number" name="quantity"
                                           class="cart-qty-input"
                                           value="{{ $cart->quantity }}"
                                           min="1" max="{{ $cart->product->stok ?? 99 }}"
                                           onchange="this.form.submit()">
                                    <button type="button"
                                            onclick="updateQty(this, 1, {{ $cart->product->stok ?? 99 }})">+</button>
                                </div>
                            </form>
                            <form action="{{ route('cart.remove', $cart->id) }}" method="POST">
                                @csrf @method('DELETE')
                                <button type="submit" class="cart-mobile-card-remove" title="Hapus">🗑️</button>
                            </form>
                        </div>
                    </div>
                </div>
                @endforeach
                <a href="{{ route('products.index') }}" class="cart-back-link" style="margin-top:8px;">← Lanjut Belanja</a>
            </div>
        </div>

        {{-- Summary --}}
        <div class="cart-summary-card">
            <h3 class="cart-summary-title">Ringkasan Pesanan</h3>
            <div class="cart-summary-rows">
                <div class="cart-summary-row">
                    <span>Subtotal ({{ $carts->sum('quantity') }} item)</span>
                    <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
                </div>
                <div class="cart-summary-row">
                    <span>Ongkos Kirim</span>
                    <span style="color:var(--orange); font-weight:600;">Dihitung saat checkout</span>
                </div>
            </div>
            <div class="cart-summary-divider"></div>
            <div class="cart-summary-total">
                <span>Total</span>
                <span>Rp{{ number_format($total, 0, ',', '.') }}</span>
            </div>
            <a href="{{ route('checkout.index') }}" class="btn-checkout-cart">
                Lanjut ke Checkout →
            </a>
            <p style="font-size:12px; color:var(--gray-mid); text-align:center; margin-top:12px;">
                🔒 Pembayaran aman via Midtrans
            </p>
        </div>
    </div>
    @endif
</div>

@endsection

@push('scripts')
<script>
function updateQty(btn, delta, maxStock) {
    const form  = btn.closest('form');
    const input = form.querySelector('input[name="quantity"]');
    let val = parseInt(input.value) + delta;
    if (val < 1) val = 1;
    if (val > maxStock) val = maxStock;
    input.value = val;
    form.submit();
}
</script>
@endpush