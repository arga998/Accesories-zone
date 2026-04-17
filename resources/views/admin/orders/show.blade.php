{{-- FILE: resources/views/admin/orders/show.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Detail Pesanan')
@section('content')

<div class="page-header">
    <h1 class="admin-page-title">
        Detail Pesanan
        <span style="font-size:18px; color:var(--gray-dark); font-weight:500;">
            #ORD-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }}
        </span>
    </h1>
    <a href="{{ route('admin.orders.index') }}" class="btn-secondary">← Kembali</a>
</div>

<div style="display:grid; grid-template-columns:1fr 340px; gap:24px; align-items:flex-start;">

    {{-- Kiri: Detail Item --}}
    <div>
        <div class="admin-table-card" style="margin-bottom:20px;">
            <div class="admin-table-header">
                <h3 class="admin-table-title">📦 Item Pesanan</h3>
            </div>
            <table class="admin-table">
                <thead>
                    <tr>
                        <th>PRODUK</th>
                        <th>WARNA</th>
                        <th>HARGA</th>
                        <th>JUMLAH</th>
                        <th>SUBTOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @php
                    $colorMap = [
                        'hitam'=>'#1a1a1a','putih'=>'#f0f0f0','merah'=>'#ef4444','biru'=>'#3b82f6',
                        'hijau'=>'#22c55e','kuning'=>'#eab308','pink'=>'#ec4899','ungu'=>'#a855f7',
                        'orange'=>'#f97316','abu'=>'#9ca3af','silver'=>'#c0c0c0','gold'=>'#d4af37',
                        'navy'=>'#1e3a8a','tosca'=>'#14b8a6','rose gold'=>'#b76e79',
                    ];
                    @endphp
                    @forelse($order->details as $detail)
                    <tr>
                        <td>
                            <div style="display:flex; align-items:center; gap:12px;">
                                @if($detail->product && $detail->product->image)
                                    <img src="{{ asset('storage/' . $detail->product->image) }}"
                                         style="width:52px;height:52px;object-fit:contain;border-radius:8px;border:1px solid #E2E8F0;background:#F8FAFC;">
                                @else
                                    <div style="width:52px;height:52px;background:#F1F5F9;border-radius:8px;display:flex;align-items:center;justify-content:center;font-size:20px;">📦</div>
                                @endif
                                <div>
                                    <p style="font-weight:600; font-size:14px;">
                                        {{ $detail->product->product_name ?? 'Produk dihapus' }}
                                    </p>
                                    <p style="font-size:12px; color:#64748B;">
                                        {{ $detail->product->category->category_name ?? '-' }}
                                    </p>
                                </div>
                            </div>
                        </td>

                        {{-- Kolom Warna --}}
                        <td>
                            @if($detail->selected_color)
                                @php $hex = $colorMap[strtolower($detail->selected_color)] ?? '#CBD5E1'; @endphp
                                <div style="display:flex; align-items:center; gap:8px;">
                                    <span style="width:16px;height:16px;border-radius:50%;background:{{ $hex }};border:1.5px solid rgba(0,0,0,0.15);display:inline-block;flex-shrink:0;"></span>
                                    <span style="font-size:13px; font-weight:600;">{{ $detail->selected_color }}</span>
                                </div>
                            @else
                                <span style="color:#94A3B8; font-size:13px;">—</span>
                            @endif
                        </td>

                        <td>Rp{{ number_format($detail->price, 0, ',', '.') }}</td>
                        <td>{{ $detail->jumlah }}</td>
                        <td style="font-weight:700;">Rp{{ number_format($detail->sub_total, 0, ',', '.') }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="table-empty">Tidak ada item</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Info Customer --}}
        <div class="form-card">
            <h3 style="font-size:15px; font-weight:700; margin-bottom:16px;">👤 Info Penerima</h3>
            <div style="display:grid; grid-template-columns:1fr 1fr; gap:16px;">
                <div>
                    <p style="font-size:11px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Nama Penerima</p>
                    <p style="font-size:14px; font-weight:600;">{{ $order->receiver_name ?? $order->user->name ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size:11px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Telepon</p>
                    <p style="font-size:14px;">{{ $order->receiver_phone ?? $order->user->phone_number ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size:11px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Email Customer</p>
                    <p style="font-size:14px;">{{ $order->user->email ?? '-' }}</p>
                </div>
                <div>
                    <p style="font-size:11px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:1px; margin-bottom:4px;">Akun Customer</p>
                    <p style="font-size:14px;">{{ $order->user->name ?? '-' }}</p>
                </div>
            </div>
            {{-- Alamat pengiriman full width --}}
            <div style="margin-top:16px; padding-top:16px; border-top:1px solid #F1F5F9;">
                <p style="font-size:11px; font-weight:700; color:#94A3B8; text-transform:uppercase; letter-spacing:1px; margin-bottom:6px;">Alamat Pengiriman</p>
                <p style="font-size:14px; line-height:1.6; color:#0F172A;">
                    {{ $order->shipping_address ?? $order->user->address ?? '-' }}
                </p>
            </div>
        </div>
    </div>

    <div style="display:flex; flex-direction:column; gap:20px;">

        {{-- Ringkasan --}}
        <div class="form-card">
            <h3 style="font-size:15px; font-weight:700; margin-bottom:16px;">💳 Ringkasan Pembayaran</h3>
            <div style="display:flex; flex-direction:column; gap:12px; font-size:14px;">
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#64748B;">Order ID</span>
                    <span style="font-weight:700;">#ORD-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }}</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#64748B;">Tanggal</span>
                    <span>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y, H:i') }}</span>
                </div>
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#64748B;">Metode</span>
                    <span>{{ $order->payment_method ?? 'Belum dibayar' }}</span>
                </div>
                @if($order->payment_date)
                <div style="display:flex; justify-content:space-between;">
                    <span style="color:#64748B;">Tgl Bayar</span>
                    <span>{{ \Carbon\Carbon::parse($order->payment_date)->format('d M Y') }}</span>
                </div>
                @endif
                <hr style="border-color:#F1F5F9; margin:4px 0;">
                <div style="display:flex; justify-content:space-between; font-size:18px; font-weight:900;">
                    <span>Total</span>
                    <span style="color:#f97316;">Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
                </div>
            </div>
        </div>

        {{-- Status Update --}}
        <div class="form-card">
            <h3 style="font-size:15px; font-weight:700; margin-bottom:16px;">🔄 Update Status</h3>
            <div style="margin-bottom:16px;">
                <p style="font-size:13px; color:#64748B; margin-bottom:8px;">Status saat ini:</p>
                <span class="status-badge status-{{ $order->payment_status }}">
                    {{ ucfirst($order->payment_status) }}
                </span>
            </div>
            <form action="{{ route('admin.orders.updateStatus', $order->order_id) }}" method="POST">
                @csrf @method('PATCH')
                <div class="form-group">
                    <label class="form-label">Ubah Status</label>
                    <select name="payment_status" class="form-input select-status">
                        <option value="pending"    {{ $order->payment_status === 'pending'    ? 'selected' : '' }}>⏳ Pending</option>
                        <option value="processing" {{ $order->payment_status === 'processing' ? 'selected' : '' }}>🔄 Processing</option>
                        <option value="completed"  {{ $order->payment_status === 'completed'  ? 'selected' : '' }}>✅ Completed</option>
                        <option value="cancelled"  {{ $order->payment_status === 'cancelled'  ? 'selected' : '' }}>❌ Cancelled</option>
                    </select>
                </div>
                <button type="submit" class="btn-primary" style="width:100%;">
                    💾 Simpan Status
                </button>
            </form>
        </div>

    </div>
</div>

@endsection