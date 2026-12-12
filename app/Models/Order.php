<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    protected $fillable = [
        'user_id',
        'total',
    ];

    // Satu pesanan dimiliki oleh satu pembeli
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // Satu pesanan memiliki banyak item
    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }
}