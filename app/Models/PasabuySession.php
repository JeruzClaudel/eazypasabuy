<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PasabuySession extends Model
{
    public const STATUSES = ['upcoming', 'active', 'closed', 'archived'];

    protected $fillable = [
        'title',
        'description',
        'session_date',
        'start_datetime',
        'end_datetime',
        'status',
        'created_by',
        'snapshot_at',
    ];

    protected function casts(): array
    {
        return [
            'session_date' => 'date',
            'start_datetime' => 'datetime',
            'end_datetime' => 'datetime',
            'snapshot_at' => 'datetime',
        ];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function carts(): HasMany
    {
        return $this->hasMany(Cart::class);
    }

    public function purchaseTransactions(): HasMany
    {
        return $this->hasMany(PurchaseTransaction::class);
    }

    public function isActive(): bool
    {
        return $this->status === 'active';
    }

    public static function active(): ?self
    {
        return self::where('status', 'active')->latest('session_date')->first();
    }

    /**
     * The price a customer should be charged for a product in this session.
     * After a session is closed/archived, the snapshot price is authoritative.
     */
    public function priceFor(Product $product): float
    {
        if (in_array($this->status, ['closed', 'archived']) && $product->pasabuy_price_snapshot !== null) {
            return (float) $product->pasabuy_price_snapshot;
        }

        return (float) $product->pasabuy_price;
    }
}
