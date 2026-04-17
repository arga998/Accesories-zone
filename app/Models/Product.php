<?php
// FILE: app/Models/Product.php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    protected $primaryKey = 'product_id';

    protected $fillable = [
        'category_id',
        'product_name',
        'description',
        'price',
        'stok',
        'image',
        'colors',   // ← WAJIB ada di fillable
    ];

    // Cast otomatis JSON ↔ PHP array
    protected $casts = [
        'colors' => 'array',
    ];

    public function category()
    {
        return $this->belongsTo(Category::class, 'category_id', 'category_id');
    }

    public function images()
    {
        return $this->hasMany(ProductImage::class, 'product_id', 'product_id')
                    ->orderBy('urutan');
    }

    public function details()
    {
        return $this->hasMany(DetailOrder::class, 'product_id', 'product_id');
    }
}