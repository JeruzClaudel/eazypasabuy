<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\ItemRequest;
use App\Models\PasabuySession;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $session = PasabuySession::active();

        $totalCustomers = User::where('role', 'customer')->count();
        $productsInSession = $session ? $session->products()->count() : 0;

        $customersWithCartItems = 0;
        $totalRequestedQty = 0;
        $estimatedSales = 0.0;
        $actualPurchaseCost = 0.0;
        $recentCarts = collect();
        $topProducts = collect();
        $recentPurchases = collect();

        if ($session) {
            $cartIds = $session->carts()->pluck('id');

            $customersWithCartItems = CartItem::whereIn('cart_id', $cartIds)
                ->distinct('cart_id')
                ->count('cart_id');

            $totalRequestedQty = (int) CartItem::whereIn('cart_id', $cartIds)->sum('quantity');

            // Aggregate per product then map to avoid GROUP BY mode issues on MariaDB
            $agg = CartItem::whereIn('cart_id', $cartIds)
                ->groupBy('product_id')
                ->selectRaw('product_id, SUM(quantity) as total_qty')
                ->get()
                ->keyBy('product_id');

            if ($agg->isNotEmpty()) {
                $products = Product::whereIn('id', $agg->keys())->get()->keyBy('id');
                $estimatedSales = $agg->sum(function ($row) use ($products) {
                    $product = $products->get($row->product_id);
                    return $product ? (float) $product->pasabuy_price * $row->total_qty : 0;
                });
            }

            $actualPurchaseCost = (float) $session->purchaseTransactions()->sum('total_purchase_cost');

            // Recent cart activity
            $recentCarts = CartItem::with(['cart.user', 'product'])
                ->whereIn('cart_id', $cartIds)
                ->latest('updated_at')
                ->limit(8)
                ->get();

            // Top requested products — group in PHP to avoid only_full_group_by
            $topProductModels = Product::whereIn('id',
                CartItem::whereIn('cart_id', $cartIds)->distinct()->pluck('product_id')
            )->get()->keyBy('id');

            $topProducts = CartItem::whereIn('cart_id', $cartIds)
                ->groupBy('product_id')
                ->selectRaw('product_id, SUM(quantity) as total_qty')
                ->orderByDesc('total_qty')
                ->limit(5)
                ->get()
                ->map(function ($row) use ($topProductModels) {
                    $row->product_name = $topProductModels->get($row->product_id)?->display_name ?? 'Unknown';
                    return $row;
                });

            $recentPurchases = $session->purchaseTransactions()
                ->with(['product', 'recorder'])
                ->latest('purchased_at')
                ->limit(5)
                ->get();
        }

        // Pending item requests count
        $pendingRequests = ItemRequest::where('status', 'pending')->count();

        return view('admin.dashboard', [
            'session' => $session,
            'totalCustomers' => $totalCustomers,
            'productsInSession' => $productsInSession,
            'customersWithCartItems' => $customersWithCartItems,
            'totalRequestedQty' => $totalRequestedQty,
            'estimatedSales' => $estimatedSales,
            'actualPurchaseCost' => $actualPurchaseCost,
            'estimatedGrossProfit' => $estimatedSales - $actualPurchaseCost,
            'recentCarts' => $recentCarts,
            'topProducts' => $topProducts,
            'recentPurchases' => $recentPurchases,
            'pendingRequests' => $pendingRequests,
        ]);
    }
}
