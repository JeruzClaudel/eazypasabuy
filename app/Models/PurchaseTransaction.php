<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PurchaseTransaction extends Model
{
    protected $fillable = [
        'pasabuy_session_id',
        'product_id',
        'quantity_purchased',
        'original_unit_cost',
        'total_purchase_cost',
        'remarks',
        'recorded_by',
        'purchased_at',
    ];

    protected function casts(): array
    {
        return [
            'quantity_purchased' => 'integer',
            'original_unit_cost' => 'decimal:2',
            'total_purchase_cost' => 'decimal:2',
            'purchased_at' => 'datetime',
        ];
    }

    public function pasabuySession(): BelongsTo
    {
        return $this->belongsTo(PasabuySession::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }
}
