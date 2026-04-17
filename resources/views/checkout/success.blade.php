{{-- FILE: resources/views/checkout/success.blade.php --}}
@extends('layouts.app')
@section('title', 'Pesanan Berhasil')
@section('content')

<div class="success-page">

    <div class="success-check-circle">
        <svg width="36" height="36" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
            <polyline points="20 6 9 17 4 12"/>
        </svg>
    </div>

    <h1 class="success-page-title">Pesanan Berhasil Dibuat!</h1>
    <p class="success-page-sub">Terima kasih! Pesananmu sedang diproses.</p>

    <div class="success-detail-card">

        <div class="success-detail-row">
            <span class="success-detail-label">ID PESANAN</span>
            <span class="success-detail-value">#ORD-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }}</span>
        </div>
        <div class="success-detail-divider"></div>

        <div class="success-detail-row">
            <span class="success-detail-label">TANGGAL</span>
            <span class="success-detail-value">
                {{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, H:i') }}
            </span>
        </div>
        <div class="success-detail-divider"></div>

        <div class="success-detail-row">
            <span class="success-detail-label">METODE PEMBAYARAN</span>
            <span class="success-detail-value">
                @if($order->payment_method)
                    {{ $order->payment_method }}
                @else
                    <span style="color:var(--gray-mid);">Menunggu konfirmasi</span>
                @endif
            </span>
        </div>
        <div class="success-detail-divider"></div>

        <div class="success-detail-row">
            <span class="success-detail-label">TOTAL</span>
            <span class="success-detail-value" style="font-weight:900; font-size:18px;">
                Rp{{ number_format($order->total_price, 0, ',', '.') }}
            </span>
        </div>
        <div class="success-detail-divider"></div>

        <div class="success-detail-row">
            <span class="success-detail-label">STATUS</span>
            <span class="status-badge status-{{ $order->payment_status }}">
                {{ ucfirst($order->payment_status) }}
            </span>
        </div>

    </div>

    <a href="{{ route('orders.index') }}"
       class="btn-masukkan-keranjang"
       style="width:100%; display:block; text-align:center; text-decoration:none; margin-bottom:12px;">
        📦 Lihat Semua Pesanan
    </a>

    <a href="{{ route('products.index') }}"
       style="font-size:13px; color:var(--gray-dark); text-decoration:none; display:block; text-align:center;">
        ← Lanjut Belanja
    </a>

</div>
@endsection