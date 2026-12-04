<?php

namespace App\View\Composers;

use App\Services\CartService;
use Illuminate\View\View;

class CartCountComposer
{
    public function __construct(private CartService $carts)
    {
    }

    public function compose(View $view): void
    {
        try {
            $user = auth()->user();
            $cartCount = 0;
            
            if ($user && ! $user->isAdmin()) {
                $cartCount = $this->carts->itemCount($user);
            }
            
            $view->with('cartCount', $cartCount);
        } catch (\Throwable $e) {
            // If there's any issue fetching cart count, default to 0
            // This prevents registration flow from breaking
            $view->with('cartCount', 0);
        }
    }
}
