<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Product extends Model
{
    protected $fillable = [
        'pasabuy_session_id',
        'product_name',
        'description',
        'image',
        'original_price',
        'pasabuy_price',
        'available_quantity',
        'status',
        'original_price_snapshot',
        'pasabuy_price_snapshot',
        'snapshot_at',
    ];

    protected function casts(): array
    {
        return [
            'original_price' => 'decimal:2',
            'pasabuy_price' => 'decimal:2',
            'available_quantity' => 'integer',
            'original_price_snapshot' => 'decimal:2',
            'pasabuy_price_snapshot' => 'decimal:2',
            'snapshot_at' => 'datetime',
        ];
    }

    public function pasabuySession(): BelongsTo
    {
        return $this->belongsTo(PasabuySession::class);
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function purchaseTransactions(): HasMany
    {
        return $this->hasMany(PurchaseTransaction::class);
    }

    public function isAvailable(): bool
    {
        return $this->status === 'available';
    }

    /**
     * Display fallback when a product has no name (photo-only products).
     */
    public function getDisplayNameAttribute(): string
    {
        $name = trim((string) ($this->product_name ?? ''));

        return $name !== '' ? $name : 'Unnamed Product';
    }
}
