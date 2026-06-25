<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    protected $fillable = [
        'seller_id',
        'variant_id',
        'quantity',
        'total_price',
        'sale_date',
        'notes',
        'status',
    ];

    protected $casts = [
        'sale_date' => 'date',
        'status' => \App\Enums\SaleStatus::class,
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
