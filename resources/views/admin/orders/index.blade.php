{{-- FILE: resources/views/admin/orders/index.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Pesanan')
@section('content')

<div class="page-header">
    <h1 class="admin-page-title">Pesanan</h1>
</div>

<div class="admin-table-card">
    <table class="admin-table">
        <thead>
            <tr>
                <th>ORDER ID</th>
                <th>CUSTOMER</th>
                <th>TOTAL</th>
                <th>METODE</th>
                <th>STATUS</th>
                <th>TANGGAL</th>
                <th>AKSI</th>
            </tr>
        </thead>
        <tbody>
            @forelse($orders as $order)
            <tr>
                <td class="order-id">#ORD-{{ str_pad($order->order_id, 3, '0', STR_PAD_LEFT) }}</td>
                <td>{{ $order->user->name ?? '-' }}</td>
                <td>Rp{{ number_format($order->total_price, 0, ',', '.') }}</td>
                <td>{{ $order->payment_method ?? '-' }}</td>
                <td>
                    <span class="status-badge status-{{ $order->payment_status }}">
                        {{ ucfirst($order->payment_status) }}
                    </span>
                </td>
                <td>{{ \Carbon\Carbon::parse($order->order_date)->format('d M Y') }}</td>
                <td>
                    <div class="action-btns">
                        <a href="{{ route('admin.orders.show', $order->order_id) }}" class="btn-edit">Detail</a>
                        <form action="{{ route('admin.orders.updateStatus', $order->order_id) }}"
                              method="POST">
                            @csrf
                            @method('PATCH')
                            <select name="payment_status" class="select-status"
                                    onchange="this.form.submit()">
                                <option value="pending"    {{ $order->payment_status==='pending'    ?'selected':'' }}>Pending</option>
                                <option value="processing" {{ $order->payment_status==='processing' ?'selected':'' }}>Processing</option>
                                <option value="completed"  {{ $order->payment_status==='completed'  ?'selected':'' }}>Completed</option>
                                <option value="cancelled"  {{ $order->payment_status==='cancelled'  ?'selected':'' }}>Cancelled</option>
                            </select>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr><td colspan="7" class="table-empty">Belum ada pesanan</td></tr>
            @endforelse
        </tbody>
    </table>
    <div class="table-pagination">{{ $orders->links() }}</div>
</div>

@endsection