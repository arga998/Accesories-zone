<?php
// FILE: app/Models/DetailOrder.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailOrder extends Model
{
    protected $primaryKey = 'detail_id';

    protected $fillable = [
        'order_id', 'product_id', 'price',
        'jumlah', 'sub_total', 'selected_color',
    ];

    public function order()
    {
        return $this->belongsTo(Order::class, 'order_id', 'order_id');
    }

    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id', 'product_id');
    }
}