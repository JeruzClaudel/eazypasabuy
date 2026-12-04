<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreTransactionRequest;
use App\Models\CartItem;
use App\Models\PasabuySession;
use App\Models\Product;
use App\Models\PurchaseTransaction;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PurchaseController extends Controller
{
    /**
     * Purchase Tracking index — shows all products in the selected session
     * with consolidated cart quantities, cumulative purchased amounts,
     * remaining to buy, and purchase status.
     */
    public function index(Request $request): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();
        $selectedSession = $this->resolveSession($request, $sessions);

        $rows = collect();

        if ($selectedSession) {
            $cartIds = $selectedSession->carts()->pluck('id');

            // Requested quantities per product from all customer carts
            $requested = CartItem::whereIn('cart_id', $cartIds)
                ->groupBy('product_id')
                ->selectRaw('product_id, SUM(quantity) as total_requested')
                ->get()
                ->keyBy('product_id');

            // Purchased quantities per product from all transaction batches
            $purchased = PurchaseTransaction::where('pasabuy_session_id', $selectedSession->id)
                ->groupBy('product_id')
                ->selectRaw('product_id, SUM(quantity_purchased) as total_purchased, SUM(total_purchase_cost) as total_cost')
                ->get()
                ->keyBy('product_id');

            $products = $selectedSession->products()->orderBy('product_name')->get();

            $rows = $products->map(function (Product $product) use ($requested, $purchased) {
                $totalRequested = (int) ($requested->get($product->id)?->total_requested ?? 0);
                $totalPurchased = (int) ($purchased->get($product->id)?->total_purchased ?? 0);
                $totalCost      = (float) ($purchased->get($product->id)?->total_cost ?? 0);
                $remaining      = $totalRequested - $totalPurchased;

                return (object) [
                    'product'        => $product,
                    'total_requested' => $totalRequested,
                    'total_purchased' => $totalPurchased,
                    'total_cost'     => $totalCost,
                    'remaining'      => $remaining,
                    'status'         => $this->deriveStatus($totalRequested, $totalPurchased),
                ];
            });
        }

        return view('admin.purchases.index', [
            'sessions'        => $sessions,
            'selectedSession' => $selectedSession,
            'rows'            => $rows,
        ]);
    }

    /**
     * Record a new purchase batch for a product.
     * Never touches customer carts — carts and transactions are independent.
     */
    public function store(StoreTransactionRequest $request, PasabuySession $session, Product $product)
    {
        // Validate product belongs to this session
        if ($product->pasabuy_session_id !== $session->id) {
            abort(422, 'This product does not belong to the selected session.');
        }

        $qty = (int) $request->validated()['quantity_purchased'];

        // Calculate remaining to give a meaningful over-purchase warning
        $cartIds = $session->carts()->pluck('id');
        $totalRequested = (int) CartItem::whereIn('cart_id', $cartIds)
            ->where('product_id', $product->id)
            ->sum('quantity');

        $alreadyPurchased = (int) PurchaseTransaction::where('pasabuy_session_id', $session->id)
            ->where('product_id', $product->id)
            ->sum('quantity_purchased');

        $remaining = $totalRequested - $alreadyPurchased;

        // Over-purchase: allow only when confirmed explicitly
        if ($qty > $remaining && ! $request->boolean('confirmed_over_purchase')) {
            return back()
                ->withInput()
                ->with('over_purchase_warning', [
                    'product_id'  => $product->id,
                    'qty'         => $qty,
                    'remaining'   => $remaining,
                    'total_requested' => $totalRequested,
                    'already_purchased' => $alreadyPurchased,
                ]);
        }

        // Use original_price snapshot for closed/archived sessions; live price otherwise
        $isClosed = in_array($session->status, ['closed', 'archived']);
        $unitCost = $isClosed && $product->original_price_snapshot !== null
            ? (float) $product->original_price_snapshot
            : (float) $product->original_price;

        DB::transaction(function () use ($session, $product, $qty, $unitCost, $request) {
            PurchaseTransaction::create([
                'pasabuy_session_id' => $session->id,
                'product_id'         => $product->id,
                'quantity_purchased' => $qty,
                'original_unit_cost' => $unitCost,
                'total_purchase_cost' => $unitCost * $qty,
                'remarks'            => $request->validated()['remarks'] ?? null,
                'recorded_by'        => $request->user()->id,
                'purchased_at'       => now(),
            ]);
        });

        $newTotal = $alreadyPurchased + $qty;
        $newRemaining = $totalRequested - $newTotal;
        $status = $this->deriveStatus($totalRequested, $newTotal);

        return redirect()
            ->route('admin.purchases.index', ['session' => $session->id])
            ->with('success', "Recorded {$qty} pcs of \"{$product->display_name}\". Status: {$status}."
                . ($newRemaining < 0 ? " ⚠ Over-purchased by " . abs($newRemaining) . " pcs." : ''));
    }

    /**
     * Purchase history for a specific product within a session.
     */
    public function history(Request $request, PasabuySession $session, Product $product): View
    {
        if ($product->pasabuy_session_id !== $session->id) {
            abort(404);
        }

        $transactions = PurchaseTransaction::where('pasabuy_session_id', $session->id)
            ->where('product_id', $product->id)
            ->with('recorder')
            ->latest('purchased_at')
            ->get();

        $cartIds = $session->carts()->pluck('id');
        $totalRequested = (int) CartItem::whereIn('cart_id', $cartIds)
            ->where('product_id', $product->id)
            ->sum('quantity');

        $totalPurchased = (int) $transactions->sum('quantity_purchased');

        return view('admin.purchases.history', [
            'session'          => $session,
            'product'          => $product,
            'transactions'     => $transactions,
            'totalRequested'   => $totalRequested,
            'totalPurchased'   => $totalPurchased,
            'remaining'        => $totalRequested - $totalPurchased,
            'status'           => $this->deriveStatus($totalRequested, $totalPurchased),
        ]);
    }

    // -------------------------------------------------------------------------
    // Helpers
    // -------------------------------------------------------------------------

    public static function deriveStatus(int $requested, int $purchased): string
    {
        if ($purchased <= 0) {
            return 'Not Yet Purchased';
        }
        if ($purchased < $requested) {
            return 'Partially Purchased';
        }
        if ($purchased === $requested) {
            return 'Fully Purchased';
        }
        return 'Over Purchased';
    }

    public static function statusColor(string $status): string
    {
        return match ($status) {
            'Not Yet Purchased' => 'bg-gray-100 text-gray-600',
            'Partially Purchased' => 'bg-amber-100 text-amber-700',
            'Fully Purchased' => 'bg-green-100 text-green-700',
            'Over Purchased' => 'bg-red-100 text-red-700',
            default => 'bg-gray-100 text-gray-500',
        };
    }

    private function resolveSession(Request $request, $sessions): ?PasabuySession
    {
        if ($request->filled('session')) {
            return $sessions->firstWhere('id', (int) $request->input('session'));
        }

        return PasabuySession::active() ?? $sessions->first();
    }
}
