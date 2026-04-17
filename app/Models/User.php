<?php
// ============================================================
// FILE: app/Models/User.php
// ============================================================

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'password',
        'phone_number',
        'address',
        'role',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password'          => 'hashed',
        ];
    }

    // Cek apakah admin
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    // Relasi ke orders
    public function orders()
    {
        return $this->hasMany(Order::class, 'user_id', 'id');
    }

    // Relasi ke cart
    public function carts()
    {
        return $this->hasMany(Cart::class, 'user_id', 'id');
    }

    // Hitung jumlah item di keranjang
    public function cartCount(): int
    {
        return $this->carts()->sum('quantity');
    }
}