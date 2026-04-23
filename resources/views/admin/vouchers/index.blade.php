{{-- FILE: resources/views/admin/vouchers/index.blade.php --}}
@extends('admin.layouts.sidebar')
@section('title', 'Kelola Voucher')
@section('content')

<div style="max-width:1100px;">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:28px;">
        <div>
            <h1 class="admin-page-title">🎟️ Kelola Voucher</h1>
            <p style="font-size:14px;color:#9CA3AF;margin-top:4px;">Buat dan kelola kode voucher diskon</p>
        </div>
        <a href="{{ route('admin.vouchers.create') }}" class="btn-primary"
           style="padding:10px 20px;text-decoration:none;">
            + Buat Voucher
        </a>
    </div>

    @if(session('success'))
        <div style="background:#f0fdf4;border:1px solid #86efac;color:#166534;padding:12px 16px;border-radius:8px;margin-bottom:20px;font-size:14px;">
            ✅ {{ session('success') }}
        </div>
    @endif

    <div class="admin-table-card" style="padding:0;overflow:hidden;">
        <table class="admin-table" style="width:100%;border-collapse:collapse;">
            <thead>
                <tr>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Kode</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Tipe & Nilai</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Min. Beli</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Pemakaian</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Berlaku</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Status</th>
                    <th style="padding:12px 20px;font-size:12px;font-weight:700;text-transform:uppercase;letter-spacing:0.8px;text-align:left;">Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($vouchers as $voucher)
                @php
                    $isExpired  = $voucher->expired_at && $voucher->expired_at->isPast();
                    $isFull     = $voucher->max_uses && $voucher->used_count >= $voucher->max_uses;
                    $statusOk   = $voucher->is_active && !$isExpired && !$isFull;
                @endphp
                <tr style="border-bottom:1px solid #DDD6FE;">
                    <td style="padding:16px 20px;">
                        <span style="font-size:15px;font-weight:800;color:#2D1B69;letter-spacing:1px;">{{ $voucher->code }}</span>
                        @if($voucher->description)
                        <p style="font-size:12px;color:#7C3AED;margin-top:2px;">{{ $voucher->description }}</p>
                        @endif
                    </td>
                    <td style="padding:16px 20px;font-size:14px;font-weight:700;color:#06B6D4;">
                        @if($voucher->type === 'fixed')
                            Rp{{ number_format($voucher->value, 0, ',', '.') }}
                        @else
                            {{ $voucher->value }}%
                            @if($voucher->max_discount)
                            <span style="font-size:11px;color:#9CA3AF;font-weight:400;display:block;">max Rp{{ number_format($voucher->max_discount, 0, ',', '.') }}</span>
                            @endif
                        @endif
                    </td>
                    <td style="padding:16px 20px;font-size:14px;color:#64748B;">
                        Rp{{ number_format($voucher->min_purchase, 0, ',', '.') }}
                    </td>
                    <td style="padding:16px 20px;font-size:14px;color:#64748B;">
                        {{ $voucher->used_count }} / {{ $voucher->max_uses ?? '∞' }}
                    </td>
                    <td style="padding:16px 20px;font-size:12px;color:#64748B;">
                        @if($voucher->started_at)
                            {{ $voucher->started_at->format('d M Y') }}<br>
                        @endif
                        @if($voucher->expired_at)
                            s/d {{ $voucher->expired_at->format('d M Y') }}
                        @else
                            Tidak ada batas
                        @endif
                    </td>
                    <td style="padding:16px 20px;">
                        @if(!$voucher->is_active)
                            <span style="background:#F1F5F9;color:#64748B;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Nonaktif</span>
                        @elseif($isExpired)
                            <span style="background:#FEE2E2;color:#991B1B;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Kadaluarsa</span>
                        @elseif($isFull)
                            <span style="background:#FEF3C7;color:#92400E;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">Kuota Habis</span>
                        @else
                            <span style="background:#DCFCE7;color:#166534;padding:4px 10px;border-radius:20px;font-size:12px;font-weight:600;">✅ Aktif</span>
                        @endif
                    </td>
                    <td style="padding:16px 20px;">
                        <div style="display:flex;gap:8px;">
                            <a href="{{ route('admin.vouchers.edit', $voucher) }}" class="btn-edit"
                               style="padding:6px 14px;font-size:13px;text-decoration:none;">Edit</a>
                            <form action="{{ route('admin.vouchers.destroy', $voucher) }}" method="POST"
                                  onsubmit="return confirm('Hapus voucher {{ $voucher->code }}?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn-delete"
                                        style="padding:6px 14px;font-size:13px;">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="7" style="padding:60px;text-align:center;color:#64748B;">
                        Belum ada voucher. <a href="{{ route('admin.vouchers.create') }}" style="color:#f97316;">Buat sekarang →</a>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection