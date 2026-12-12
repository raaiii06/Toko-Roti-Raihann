<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class OrderItem extends Model
{
    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'price',
    ];

    // Setiap item dimiliki oleh satu pesanan
    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    // Setiap item merujuk ke satu produk
    public function product()
    {
        return $this->belongsTo(Product::class);
    }
}