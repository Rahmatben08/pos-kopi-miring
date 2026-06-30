<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'seller_id',
        'order_number',
        'total_amount',
        'status',
        'notes',
        'shipping_date',
        'shipping_address',
    ];

    // status disimpan sebagai string (pending, approved, shipped, completed, cancelled)
    // Tidak perlu cast Enum karena tidak ada OrderStatus Enum

    public function seller()
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // Accessor agar ->total_price juga bisa digunakan
    public function getTotalPriceAttribute()
    {
        return $this->total_amount;
    }
}
