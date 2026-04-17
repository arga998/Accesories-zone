{{-- FILE: resources/views/orders/index.blade.php --}}
@extends('layouts.app')
@section('title', 'Pesanan Saya')
@section('content')

<div class="customer-orders-page">

    {{-- Header --}}
    <div class="customer-orders-header">
        <div class="customer-orders-header-inner">
            <h1 class="customer-orders-title">📦 Pesanan Saya</h1>
            <p class="customer-orders-sub">Lacak semua pesanan dan status pembayaranmu</p>
        </div>
    </div>

    <div class="customer-orders-content">

        @if(session('success'))
            <div class="cart-alert-success" style="margin-bottom:20px;">{{ session('success') }}</div>
        @endif

        @if($orders->isEmpty())
            {{-- Empty state --}}
            <div class="orders-empty-state">
                <div class="orders-empty-icon">🛍️</div>
                <h3>Belum ada pesanan</h3>
                <p>Yuk mulai belanja aksesori handphone favoritmu!</p>
                <a href="{{ route('products.index') }}" class="btn-beli-sekarang"
                   style="display:inline-flex; width:auto; padding:14px 32px; text-decoration:none; margin-top:8px;">
                    Mulai Belanja
                </a>
            </div>
        @else
            {{-- Order Cards --}}
            <div class="orders-list">
                @foreach($orders as $order)
                <div class="order-card">

                    {{-- Header order --}}
                    <div class="order-card-header">
                        <div class="order-card-id-wrap">
                            <span class="order-card-id">
                                #ORD-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }}
                            </span>
                            <span class="order-card-date">
                                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}
                            </span>
                        </div>
                        <div class="order-card-status-wrap">
                            <span class="status-badge status-{{ $order->payment_status }}">
                                @if($order->payment_status === 'pending') ⏳
                                @elseif($order->payment_status === 'completed') ✅
                                @elseif($order->payment_status === 'cancelled') ❌
                                @else 🔄
                                @endif
                                {{ ucfirst($order->payment_status) }}
                            </span>
                        </div>
                    </div>

                    {{-- Produk dalam pesanan --}}
                    <div class="order-card-items">
                        @forelse($order->details as $detail)
                        <div class="order-item-row">
                            {{-- Gambar produk --}}
                            <div class="order-item-img-wrap">
                                @if($detail->product && $detail->product->image)
                                    <img src="{{ asset('storage/' . $detail->product->image) }}"
                                         alt="{{ $detail->product->product_name }}"
                                         class="order-item-img">
                                @else
                                    <div class="order-item-img-placeholder">📦</div>
                                @endif
                            </div>

                            {{-- Info produk --}}
                            <div class="order-item-info">
                                <p class="order-item-name">
                                    {{ $detail->product->product_name ?? 'Produk telah dihapus' }}
                                </p>
                                <p class="order-item-qty">
                                    {{ $detail->jumlah }} × Rp{{ number_format($detail->price, 0, ',', '.') }}
                                </p>
                            </div>

                            {{-- Subtotal --}}
                            <div class="order-item-subtotal">
                                Rp{{ number_format($detail->sub_total, 0, ',', '.') }}
                            </div>
                        </div>
                        @empty
                        <p style="color:var(--gray-mid); font-size:13px; padding:12px 0;">
                            Detail pesanan tidak tersedia
                        </p>
                        @endforelse
                    </div>

                    {{-- Footer order --}}
                    <div class="order-card-footer">
                        <div class="order-card-meta">
                            @if($order->payment_method && $order->payment_method !== 'Pending')
                            <span class="order-meta-item">
                                💳 {{ $order->payment_method }}
                            </span>
                            @endif
                            @if($order->payment_date)
                            <span class="order-meta-item">
                                📅 Dibayar: {{ \Carbon\Carbon::parse($order->payment_date)->format('d M Y') }}
                            </span>
                            @endif
                        </div>
                        <div class="order-card-total">
                            <span class="order-total-label">Total</span>
                            <span class="order-total-amount">
                                Rp{{ number_format($order->total_price, 0, ',', '.') }}
                            </span>
                        </div>
                    </div>

                    {{-- Alamat pengiriman --}}
                    @if($order->shipping_address)
                    <div style="padding:12px 20px; background:#F8FAFC; border-top:1px solid var(--gray-border);">
                        <p style="font-size:11px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">ALAMAT PENGIRIMAN</p>
                        <p style="font-size:13px; color:var(--text);">
                            {{ $order->receiver_name ?? '' }}
                            @if($order->receiver_phone) · {{ $order->receiver_phone }}@endif
                        </p>
                        <p style="font-size:13px; color:var(--gray-dark);">{{ $order->shipping_address }}</p>
                    </div>
                    @endif


                </div>
                @endforeach
            </div>

            {{-- Pagination --}}
            <div class="orders-pagination">
                {{ $orders->links() }}
            </div>
        @endif

    </div>
</div>

@endsection