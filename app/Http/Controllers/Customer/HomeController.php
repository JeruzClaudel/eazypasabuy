<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\PasabuySession;
use Illuminate\Http\Request;
use Illuminate\View\View;

class HomeController extends Controller
{
    /**
     * Customer homepage: shows the active Pasabuy session and its products.
     */
    public function index(Request $request): View
    {
        $session = PasabuySession::active();
        $products = collect();

        if ($session) {
            // Select only customer-safe columns. original_price is NEVER included.
            $products = $session->products()
                ->select(['id', 'pasabuy_session_id', 'product_name', 'description', 'image', 'pasabuy_price', 'available_quantity', 'status', 'created_at'])
                ->orderByDesc('created_at')
                ->get();
        }

        return view('customer.home', [
            'session' => $session,
            'products' => $products,
        ]);
    }

    /**
     * Public product browsing — guests can see products but cannot add to cart.
     */
    public function browse(): View
    {
        $session = PasabuySession::active();
        $products = collect();

        if ($session) {
            $products = $session->products()
                ->select(['id', 'pasabuy_session_id', 'product_name', 'description', 'image', 'pasabuy_price', 'available_quantity', 'status', 'created_at'])
                ->orderByDesc('created_at')
                ->get();
        }

        return view('customer.browse', [
            'session' => $session,
            'products' => $products,
        ]);
    }
}
