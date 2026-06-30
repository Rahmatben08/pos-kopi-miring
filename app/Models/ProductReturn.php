<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductReturn extends Model
{
    use \App\Traits\Auditable;

    protected $table = 'returns';

    protected $fillable = [
        'seller_id',
        'variant_id',
        'quantity',
        'reason',
        'status',
    ];

    protected $casts = [
        'status' => \App\Enums\ReturnStatus::class,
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
