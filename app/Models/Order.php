<?php
// FILE: app/Models/Order.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $primaryKey = 'order_id';

    protected $fillable = [
        'user_id',
        'receiver_name',
        'receiver_phone',
        'shipping_address',
        'total_price',
        'payment_method',
        'payment_status',
        'order_date',
        'payment_date',
        'snap_token',
        'voucher_code',
        'discount_amount',
    ];

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id', 'id');
    }

    public function details()
    {
        return $this->hasMany(DetailOrder::class, 'order_id', 'order_id');
    }
}