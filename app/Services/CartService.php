<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\PasabuySession;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class CartService
{
    /**
     * The user's cart for the active session (created on first add).
     */
    public function activeCart(User $user): ?Cart
    {
        $session = PasabuySession::active();
        if (! $session) {
            return null;
        }

        return $user->carts()->where('pasabuy_session_id', $session->id)->with('items.product')->first();
    }

    public function itemCount(User $user): int
    {
        $session = PasabuySession::active();
        if (! $session) {
            return 0;
        }

        $cart = $user->carts()->where('pasabuy_session_id', $session->id)->first();

        return $cart ? (int) $cart->items()->sum('quantity') : 0;
    }

    /**
     * Add a product (or increase its quantity) to the user's cart
     * for the current active session. Persists immediately.
     */
    public function add(User $user, Product $product, int $quantity = 1): CartItem
    {
        return DB::transaction(function () use ($user, $product, $quantity) {
            if ($user->isAdmin()) {
                throw new InvalidArgumentException('Administrator accounts cannot add items to customer carts.');
            }

            $session = PasabuySession::active();

            if (! $session) {
                throw new InvalidArgumentException('There is no active Pasabuy session right now.');
            }

            if ($product->pasabuy_session_id !== $session->id) {
                throw new InvalidArgumentException('This product is not part of the active session.');
            }

            if (! $product->isAvailable()) {
                throw new InvalidArgumentException('This product is currently sold out.');
            }

            if ($quantity < 1) {
                throw new InvalidArgumentException('Quantity must be at least 1.');
            }

            $cart = $user->carts()->firstOrCreate(
                ['pasabuy_session_id' => $session->id],
            );

            $existing = $cart->items()->where('product_id', $product->id)->first();
            $newQty = ($existing?->quantity ?? 0) + $quantity;

            $this->assertStock($product, $newQty, $existing?->quantity ?? 0);

            return $cart->items()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $newQty],
            );
        });
    }

    /**
     * Set the quantity of an item (must be >= 1; use removeItem to delete).
     */
    public function setQuantity(User $user, CartItem $item, int $quantity): CartItem
    {
        return DB::transaction(function () use ($user, $item, $quantity) {
            $this->assertOwnership($user, $item);

            $session = $item->cart->pasabuySession;

            if (! $session || ! $session->isActive()) {
                throw new InvalidArgumentException('This session is closed. Cart changes are no longer allowed.');
            }

            if ($quantity < 1) {
                throw new InvalidArgumentException('Quantity must be at least 1. Remove the item instead.');
            }

            $product = $item->product;

            if (! $product->isAvailable()) {
                throw new InvalidArgumentException('This product is currently sold out.');
            }

            $this->assertStock($product, $quantity, $item->quantity);

            $item->update(['quantity' => $quantity]);

            return $item->fresh();
        });
    }

    public function removeItem(User $user, CartItem $item): void
    {
        DB::transaction(function () use ($user, $item) {
            $this->assertOwnership($user, $item);

            $session = $item->cart->pasabuySession;

            if (! $session || ! $session->isActive()) {
                throw new InvalidArgumentException('This session is closed. Cart changes are no longer allowed.');
            }

            $item->delete();
        });
    }

    /**
     * Total requested quantity of a product across all carts in its session.
     */
    public static function requestedQuantityFor(Product $product): int
    {
        $session = $product->pasabuySession;
        if (! $session) {
            return 0;
        }

        $cartIds = $session->carts()->pluck('id');

        return (int) CartItem::whereIn('cart_id', $cartIds)->where('product_id', $product->id)->sum('quantity');
    }

    private function assertOwnership(User $user, CartItem $item): void
    {
        if ($item->cart->user_id !== $user->id) {
            abort(403, 'You can only access your own cart.');
        }
    }

    private function assertStock(Product $product, int $newQty, int $currentQty): void
    {
        if ($product->available_quantity === null) {
            return;
        }

        $othersRequested = self::requestedQuantityFor($product);

        $availableForUser = $product->available_quantity - ($othersRequested - $currentQty);

        if ($newQty > $availableForUser) {
            throw new InvalidArgumentException(
                $availableForUser > 0
                    ? "Only {$availableForUser} left in stock."
                    : 'This product is out of stock.'
            );
        }
    }
}
