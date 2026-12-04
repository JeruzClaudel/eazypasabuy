<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private CartService $carts)
    {
    }

    /**
     * My Cart page: items with image, name, Pasabuy price, quantity
     * controls, line subtotal, and the automatically updated total.
     * When the session is closed, the last cart is shown read-only.
     */
    public function index(Request $request): View
    {
        $session = \App\Models\PasabuySession::active();
        $editable = (bool) $session;

        $cart = null;
        if ($session) {
            $cart = $this->carts->activeCart($request->user());
        } else {
            // Read-only view of the most recent cart (session may be closed/archived)
            $cart = $request->user()->carts()
                ->whereHas('items')
                ->with(['items.product', 'pasabuySession'])
                ->latest('updated_at')
                ->first();
        }

        $items = collect();
        $total = 0.0;
        $viewSession = $session ?? $cart?->pasabuySession;

        if ($cart) {
            $items = $cart->items->sortBy('created_at')->values();
            $total = $cart->total();
        }

        return view('customer.cart', [
            'session' => $viewSession,
            'editable' => $editable,
            'cart' => $cart,
            'items' => $items,
            'total' => $total,
        ]);
    }

    /**
     * Add to cart. Saves immediately; the admin sees it without any
     * checkout or submission step.
     */
    public function add(Request $request, Product $product)
    {
        $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        try {
            $this->carts->add($request->user(), $product, (int) ($request->input('quantity') ?? 1));
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return back()->with('success', "\"{$product->display_name}\" added to your cart.");
    }

    public function update(Request $request, CartItem $item)
    {
        $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:999'],
        ]);

        try {
            $this->carts->setQuantity($request->user(), $item, (int) $request->input('quantity'));
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return back();
    }

    public function remove(Request $request, CartItem $item)
    {
        try {
            $this->carts->removeItem($request->user(), $item);
        } catch (\InvalidArgumentException $e) {
            return back()->withErrors(['cart' => $e->getMessage()]);
        }

        return back()->with('success', 'Item removed from your cart.');
    }
}
