{{-- FILE: resources/views/admin/dashboard.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Dashboard')
@section('content')

<h1 class="admin-page-title">Dashboard</h1>

<div class="stat-cards">
    <div class="stat-card" data-aos="fade-up" data-aos-delay="0">
        <p class="stat-label">Total Produk</p>
        <p class="stat-value">{{ $totalProducts }}</p>
    </div>
    <div class="stat-card" data-aos="fade-up" data-aos-delay="50">
        <p class="stat-label">Total Pesanan</p>
        <p class="stat-value">{{ $totalOrders }}</p>
    </div>
    <div class="stat-card" data-aos="fade-up" data-aos-delay="100">
        <p class="stat-label">Total Pengguna</p>
        <p class="stat-value">{{ $totalUsers }}</p>
    </div>
    <div class="stat-card" data-aos="fade-up" data-aos-delay="150">
        <p class="stat-label">Total Pendapatan</p>
        <p class="stat-value stat-value--revenue">
            Rp{{ number_format($totalRevenue, 0, ',', '.') }}
        </p>
    </div>
</div>

<div class="admin-table-card" data-aos="fade-up" data-aos-delay="200">
    <div class="admin-table-header">
        <h2 class="admin-table-title">Order Terbaru</h2>
        <a href="{{ route('admin.orders.index') }}" class="admin-table-link">Lihat Semua</a>
    </div>
    <table class="admin-table">
        <thead>
            <tr>
                <th>ORDER ID</th>
                <th>CUSTOMER</th>
                <th>TOTAL</th>
                <th>STATUS</th>
                <th>TANGGAL</th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
            <tr>
                <td class="order-id">#ORD-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>
                    <span class="status-badge status-{{ $order->payment_status }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
            </tr>
            @empty
            <tr>
                <td colspan="5" class="table-empty">Belum ada pesanan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
</div>

@endsection