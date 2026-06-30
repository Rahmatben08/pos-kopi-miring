<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ReplacementRequest extends Model
{
    protected $fillable = [
        'product_variant_id',
        'quantity',
        'reason',
        'status', // pending, completed, rejected
    ];

    public function productVariant()
    {
        return $this->belongsTo(ProductVariant::class);
    }
}
