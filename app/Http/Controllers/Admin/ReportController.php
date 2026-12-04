<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\PasabuySession;
use App\Models\Product;
use App\Models\PurchaseTransaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();
        $selectedSession = $this->resolveSession($request, $sessions);

        $summary   = $this->buildSummary($selectedSession);
        $products  = $this->buildProductRows($selectedSession);
        $recentTx  = $this->recentTransactions($selectedSession);

        return view('admin.reports.index', [
            'sessions'        => $sessions,
            'selectedSession' => $selectedSession,
            'summary'         => $summary,
            'products'        => $products,
            'recentTx'        => $recentTx,
        ]);
    }

    // -------------------------------------------------------------------------

    private function buildSummary(?PasabuySession $session): array
    {
        $empty = [
            'total_requested'   => 0,
            'total_purchased'   => 0,
            'total_remaining'   => 0,
            'actual_cost'       => 0.0,
            'estimated_revenue' => 0.0,
            'estimated_profit'  => 0.0,
            'fully_purchased'   => 0,
            'partially_purchased' => 0,
            'not_purchased'     => 0,
            'over_purchased'    => 0,
        ];

        if (! $session) {
            return $empty;
        }

        $isClosed = in_array($session->status, ['closed', 'archived']);

        $cartIds = $session->carts()->pluck('id');

        // Requested qty per product
        $requested = CartItem::whereIn('cart_id', $cartIds)
            ->groupBy('product_id')
            ->selectRaw('product_id, SUM(quantity) as total_requested')
            ->get()->keyBy('product_id');

        // Purchased qty + cost per product
        $purchased = PurchaseTransaction::where('pasabuy_session_id', $session->id)
            ->groupBy('product_id')
            ->selectRaw('product_id, SUM(quantity_purchased) as total_purchased, SUM(total_purchase_cost) as total_cost')
            ->get()->keyBy('product_id');

        $products = $session->products()->get();

        $totalRequested = 0;
        $totalPurchased = 0;
        $actualCost     = 0.0;
        $estRevenue     = 0.0;
        $fully = $partial = $none = $over = 0;

        foreach ($products as $product) {
            $req  = (int)   ($requested->get($product->id)?->total_requested ?? 0);
            $pur  = (int)   ($purchased->get($product->id)?->total_purchased ?? 0);
            $cost = (float) ($purchased->get($product->id)?->total_cost ?? 0);

            // Snapshot-aware pasabuy price for revenue
            $pasabuyPrice = $isClosed && $product->pasabuy_price_snapshot !== null
                ? (float) $product->pasabuy_price_snapshot
                : (float) $product->pasabuy_price;

            $totalRequested += $req;
            $totalPurchased += $pur;
            $actualCost     += $cost;
            $estRevenue     += $req * $pasabuyPrice;

            $status = PurchaseController::deriveStatus($req, $pur);
            match ($status) {
                'Fully Purchased'     => $fully++,
                'Partially Purchased' => $partial++,
                'Over Purchased'      => $over++,
                default               => $none++,
            };
        }

        return [
            'total_requested'     => $totalRequested,
            'total_purchased'     => $totalPurchased,
            'total_remaining'     => $totalRequested - $totalPurchased,
            'actual_cost'         => $actualCost,
            'estimated_revenue'   => $estRevenue,
            'estimated_profit'    => $estRevenue - $actualCost,
            'fully_purchased'     => $fully,
            'partially_purchased' => $partial,
            'not_purchased'       => $none,
            'over_purchased'      => $over,
        ];
    }

    private function buildProductRows(?PasabuySession $session): \Illuminate\Support\Collection
    {
        if (! $session) {
            return collect();
        }

        $isClosed = in_array($session->status, ['closed', 'archived']);

        $cartIds = $session->carts()->pluck('id');

        $requested = CartItem::whereIn('cart_id', $cartIds)
            ->groupBy('product_id')
            ->selectRaw('product_id, SUM(quantity) as total_requested')
            ->get()->keyBy('product_id');

        $purchased = PurchaseTransaction::where('pasabuy_session_id', $session->id)
            ->groupBy('product_id')
            ->selectRaw('product_id, SUM(quantity_purchased) as total_purchased, SUM(total_purchase_cost) as total_cost')
            ->get()->keyBy('product_id');

        return $session->products()->orderBy('product_name')->get()->map(function (Product $product) use ($requested, $purchased, $isClosed) {
            $req  = (int)   ($requested->get($product->id)?->total_requested ?? 0);
            $pur  = (int)   ($purchased->get($product->id)?->total_purchased ?? 0);
            $cost = (float) ($purchased->get($product->id)?->total_cost ?? 0);

            $pasabuyPrice  = $isClosed && $product->pasabuy_price_snapshot !== null
                ? (float) $product->pasabuy_price_snapshot
                : (float) $product->pasabuy_price;

            $originalPrice = $isClosed && $product->original_price_snapshot !== null
                ? (float) $product->original_price_snapshot
                : (float) $product->original_price;

            $estRevenue = $req * $pasabuyPrice;
            $estProfit  = $estRevenue - $cost;

            return (object) [
                'product'        => $product,
                'total_requested' => $req,
                'total_purchased' => $pur,
                'remaining'      => $req - $pur,
                'actual_cost'    => $cost,
                'pasabuy_price'  => $pasabuyPrice,
                'original_price' => $originalPrice,
                'est_revenue'    => $estRevenue,
                'est_profit'     => $estProfit,
                'status'         => PurchaseController::deriveStatus($req, $pur),
                'batch_count'    => PurchaseTransaction::where('pasabuy_session_id', $product->pasabuy_session_id)
                                        ->where('product_id', $product->id)->count(),
            ];
        });
    }

    private function recentTransactions(?PasabuySession $session, int $limit = 10): \Illuminate\Support\Collection
    {
        if (! $session) {
            return collect();
        }

        return PurchaseTransaction::where('pasabuy_session_id', $session->id)
            ->with(['product', 'recorder'])
            ->latest('purchased_at')
            ->limit($limit)
            ->get();
    }

    private function resolveSession(Request $request, $sessions): ?PasabuySession
    {
        if ($request->filled('session')) {
            return $sessions->firstWhere('id', (int) $request->input('session'));
        }

        return PasabuySession::active() ?? $sessions->first();
    }
}
