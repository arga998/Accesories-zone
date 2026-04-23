<?php
// FILE: app/Models/Voucher.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Auth;

class Voucher extends Model
{
    protected $fillable = [
        'code', 'description', 'type', 'value',
        'min_purchase', 'max_discount', 'max_uses',
        'used_count', 'max_uses_per_user', 'is_active',
        'started_at', 'expired_at',
    ];

    protected $casts = [
        'is_active'   => 'boolean',
        'started_at'  => 'datetime',
        'expired_at'  => 'datetime',
        'value'       => 'decimal:2',
        'min_purchase'=> 'decimal:2',
        'max_discount'=> 'decimal:2',
    ];

    public function uses()
    {
        return $this->hasMany(VoucherUse::class);
    }

    // ── Hitung besaran diskon ────────────────────────────────
    public function calculateDiscount(float $subtotal): float
    {
        if ($this->type === 'fixed') {
            return min((float) $this->value, $subtotal);
        }

        // percent
        $discount = $subtotal * ((float) $this->value / 100);
        if ((float) $this->max_discount > 0) {
            $discount = min($discount, (float) $this->max_discount);
        }
        return $discount;
    }

    // ── Validasi apakah voucher bisa dipakai ────────────────
    public function validate(float $subtotal, int $userId): array
    {
        if (!$this->is_active) {
            return ['valid' => false, 'message' => 'Voucher tidak aktif.'];
        }

        $now = now();
        if ($this->started_at && $now->lt($this->started_at)) {
            return ['valid' => false, 'message' => 'Voucher belum berlaku.'];
        }
        if ($this->expired_at && $now->gt($this->expired_at)) {
            return ['valid' => false, 'message' => 'Voucher sudah kadaluarsa.'];
        }
        if ($subtotal < (float) $this->min_purchase) {
            return ['valid' => false, 'message' => 'Minimum pembelian Rp' . number_format($this->min_purchase, 0, ',', '.') . ' untuk pakai voucher ini.'];
        }
        if ($this->max_uses && $this->used_count >= $this->max_uses) {
            return ['valid' => false, 'message' => 'Kuota voucher sudah habis.'];
        }

        // Cek pemakaian per user
        $userUseCount = $this->uses()->where('user_id', $userId)->count();
        if ($userUseCount >= $this->max_uses_per_user) {
            return ['valid' => false, 'message' => 'Kamu sudah pernah memakai voucher ini.'];
        }

        $discount = $this->calculateDiscount($subtotal);
        return [
            'valid'    => true,
            'discount' => $discount,
            'message'  => 'Voucher berhasil diterapkan! Hemat Rp' . number_format($discount, 0, ',', '.'),
        ];
    }
}