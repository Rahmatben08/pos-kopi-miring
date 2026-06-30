<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProductVariant extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'product_id',
        'weight_grams',
        'hpp',
        'selling_price',
        'stock_quantity',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }
}
