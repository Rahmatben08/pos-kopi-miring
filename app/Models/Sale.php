<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Sale extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'seller_id',
        'total_price',
        'sale_date',
        'notes',
        'status',
    ];

    public function details()
    {
        return $this->hasMany(SaleDetail::class);
    }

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
