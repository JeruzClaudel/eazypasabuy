<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cart extends Model
{
    protected $fillable = [
        'user_id',
        'pasabuy_session_id',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function pasabuySession(): BelongsTo
    {
        return $this->belongsTo(PasabuySession::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    /**
     * Total of the cart using Pasabuy prices (snapshot-aware) only.
     * Never uses original prices.
     */
    public function total(): float
    {
        $session = $this->pasabuySession;
        $closed = in_array($session->status, ['closed', 'archived']);

        return $this->items->sum(function (CartItem $item) use ($session, $closed) {
            $product = $item->product;

            $price = $closed && $product->pasabuy_price_snapshot !== null
                ? (float) $product->pasabuy_price_snapshot
                : (float) $product->pasabuy_price;

            return $price * $item->quantity;
        });
    }
}
