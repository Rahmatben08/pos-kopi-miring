<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Payment extends Model
{
    use \App\Traits\Auditable;

    protected $fillable = [
        'seller_id',
        'amount',
        'due_date',
        'paid_at',
        'status',
        'bank_name',
        'account_number',
        'proof_path',
    ];

    protected $casts = [
        'due_date' => 'date',
        'paid_at' => 'datetime',
        'status' => \App\Enums\PaymentStatus::class,
    ];

    public function seller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'seller_id');
    }
}
