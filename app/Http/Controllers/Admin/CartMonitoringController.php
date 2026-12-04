<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\PasabuySession;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class CartMonitoringController extends Controller
{
    /**
     * Cart Monitoring: all customer carts for a selected session,
     * with search by username / Complete Facebook Name.
     */
    public function index(Request $request): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();
        $selectedSession = $this->resolveSession($request, $sessions);

        $customers = collect();
        $consolidated = collect();
        $totals = ['customers' => 0, 'items' => 0, 'sales' => 0.0, 'profit' => 0.0];

        if ($selectedSession) {
            $search = trim((string) $request->string('search'));

            $customers = User::where('role', 'customer')
                ->whereHas('carts', function (Builder $q) use ($selectedSession) {
                    $q->where('pasabuy_session_id', $selectedSession->id)
                        ->whereHas('items');
                })
                ->with(['carts' => function ($q) use ($selectedSession) {
                    $q->where('pasabuy_session_id', $selectedSession->id)
                        ->with(['items.product']);
                }])
                ->when($search !== '', function (Builder $q) use ($search) {
                    $q->where(function (Builder $q2) use ($search) {
                        $q2->where('username', 'like', "%{$search}%")
                            ->orWhere('facebook_name', 'like', "%{$search}%");
                    });
                })
                ->orderBy('username')
                ->get();

            // Compute each customer's cart total (Pasabuy prices only)
            foreach ($customers as $customer) {
                $cart = $customer->carts->first();
                $customer->cart_total = $cart ? $cart->total() : 0.0;
                $customer->item_count = $cart ? $cart->items->sum('quantity') : 0;
                $customer->last_updated = $cart ? $cart->updated_at : null;
            }

            $totals['customers'] = $customers->count();

            // Consolidated quantities per product across all carts
            $cartIds = $selectedSession->carts()->pluck('id');

            // For closed/archived sessions, use frozen price snapshots
            // so historical figures stay accurate.
            $isClosed = in_array($selectedSession->status, ['closed', 'archived']);

            // Aggregate per product_id in a subquery first, then join products
            // to avoid GROUP BY / only_full_group_by issues on MariaDB.
            $agg = CartItem::whereIn('cart_id', $cartIds)
                ->groupBy('product_id')
                ->selectRaw('product_id, SUM(quantity) as total_qty')
                ->get()
                ->keyBy('product_id');

            if ($agg->isNotEmpty()) {
                $productIds = $agg->keys()->toArray();

                $products = \App\Models\Product::whereIn('id', $productIds)->get()->keyBy('id');

                $consolidated = $agg->map(function ($row) use ($products, $isClosed) {
                    $product = $products->get($row->product_id);
                    if (! $product) {
                        return null;
                    }

                    $pasabuyPrice = $isClosed && $product->pasabuy_price_snapshot !== null
                        ? (float) $product->pasabuy_price_snapshot
                        : (float) $product->pasabuy_price;

                    $originalPrice = $isClosed && $product->original_price_snapshot !== null
                        ? (float) $product->original_price_snapshot
                        : (float) $product->original_price;

                    return (object) [
                        'id' => $product->id,
                        'product_name' => $product->display_name,
                        'image' => $product->image ? '/storage/' . $product->image : null,
                        'status' => $product->status,
                        'pasabuy_price' => $pasabuyPrice,
                        'original_price' => $originalPrice,
                        'total_qty' => (int) $row->total_qty,
                        'total_sales' => $pasabuyPrice * $row->total_qty,
                        'total_profit' => ($pasabuyPrice - $originalPrice) * $row->total_qty,
                    ];
                })->filter()->sortByDesc('total_qty')->values();
            }

            $totals['items'] = (int) CartItem::whereIn('cart_id', $cartIds)->sum('quantity');
            $totals['sales'] = (float) $consolidated->sum('total_sales');
            $totals['profit'] = (float) $consolidated->sum('total_profit');
        }

        return view('admin.carts.index', [
            'sessions'        => $sessions,
            'selectedSession' => $selectedSession,
            'customers'       => $customers,
            'consolidated'    => $consolidated,
            'totals'          => $totals,
            'search'          => (string) $request->string('search'),
            // Pre-serialised for Alpine initial state — no closures in Blade
            'customersJson'   => $this->serializeCustomers($customers),
            'consolidatedJson' => $consolidated->values()->toArray(),
        ]);
    }

    /**
     * A single customer's cart for the selected session.
     */
    public function show(Request $request, User $customer): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();
        $selectedSession = $this->resolveSession($request, $sessions);

        $cart = null;
        $items = collect();

        if ($selectedSession) {
            $cart = $customer->carts()
                ->where('pasabuy_session_id', $selectedSession->id)
                ->with(['items.product'])
                ->first();

            if ($cart) {
                $items = $cart->items->sortBy('created_at')->values();
            }
        }

        return view('admin.carts.show', [
            'sessions' => $sessions,
            'selectedSession' => $selectedSession,
            'customer' => $customer,
            'cart' => $cart,
            'items' => $items,
            'total' => $cart ? $cart->total() : 0.0,
        ]);
    }

    /**
     * JSON polling endpoint — called every N seconds by the Alpine.js poller.
     * Returns only the data needed to update the live numbers without a full reload.
     * Never returns original prices.
     */
    public function poll(Request $request): \Illuminate\Http\JsonResponse
    {
        $sessionId = (int) $request->input('session', 0);
        $session   = $sessionId
            ? PasabuySession::find($sessionId)
            : (PasabuySession::active() ?? PasabuySession::orderByDesc('session_date')->first());

        if (! $session) {
            return response()->json(['customers' => [], 'totals' => [], 'consolidated' => [], 'last_updated' => now()->toISOString()]);
        }

        $cartIds  = $session->carts()->pluck('id');
        $isClosed = in_array($session->status, ['closed', 'archived']);

        // Per-customer totals
        $customers = User::where('role', 'customer')
            ->whereHas('carts', fn ($q) => $q->where('pasabuy_session_id', $session->id)->whereHas('items'))
            ->with(['carts' => fn ($q) => $q->where('pasabuy_session_id', $session->id)->with('items.product')])
            ->orderBy('username')
            ->get()
            ->map(function (User $user) {
                $cart  = $user->carts->first();
                $total = $cart ? $cart->total() : 0.0;
                $items = $cart ? $cart->items->map(fn ($i) => [
                    'product_id'   => $i->product_id,
                    'product_name' => $i->product->display_name,
                    'image'        => $i->product->image ? '/storage/' . $i->product->image : null,
                    'quantity'     => $i->quantity,
                    'pasabuy_price' => (float) $i->product->pasabuy_price,
                    'subtotal'     => (float) $i->product->pasabuy_price * $i->quantity,
                    'updated_at'   => $i->updated_at->format('M j, Y g:i A'),
                ]) : collect();

                return [
                    'id'           => $user->id,
                    'username'     => $user->username,
                    'facebook_name' => $user->facebook_name,
                    'cart_total'   => $total,
                    'item_count'   => $cart ? $cart->items->sum('quantity') : 0,
                    'last_updated' => $cart?->updated_at?->format('M j, Y g:i A'),
                    'items'        => $items,
                ];
            });

        // Consolidated shopping list
        $agg = CartItem::whereIn('cart_id', $cartIds)
            ->groupBy('product_id')
            ->selectRaw('product_id, SUM(quantity) as total_qty')
            ->get()->keyBy('product_id');

        $consolidated = collect();
        if ($agg->isNotEmpty()) {
            $products = \App\Models\Product::whereIn('id', $agg->keys()->toArray())->get()->keyBy('id');
            $consolidated = $agg->map(function ($row) use ($products, $isClosed) {
                $product = $products->get($row->product_id);
                if (! $product) {
                    return null;
                }
                $pasabuyPrice = $isClosed && $product->pasabuy_price_snapshot !== null
                    ? (float) $product->pasabuy_price_snapshot
                    : (float) $product->pasabuy_price;
                $originalPrice = $isClosed && $product->original_price_snapshot !== null
                    ? (float) $product->original_price_snapshot
                    : (float) $product->original_price;

                return [
                    'id'           => $product->id,
                    'product_name' => $product->display_name,
                    'image'        => $product->image ? '/storage/' . $product->image : null,
                    'total_qty'    => (int) $row->total_qty,
                    'total_sales'  => round($pasabuyPrice * $row->total_qty, 2),
                    'total_profit' => round(($pasabuyPrice - $originalPrice) * $row->total_qty, 2),
                ];
            })->filter()->sortByDesc('total_qty')->values();
        }

        $totalItems  = (int) CartItem::whereIn('cart_id', $cartIds)->sum('quantity');
        $totalSales  = round((float) $consolidated->sum('total_sales'), 2);
        $totalProfit = round((float) $consolidated->sum('total_profit'), 2);

        return response()->json([
            'session_id'   => $session->id,
            'session_status' => $session->status,
            'customers'    => $customers,
            'consolidated' => $consolidated,
            'totals'       => [
                'customers' => $customers->count(),
                'items'     => $totalItems,
                'sales'     => $totalSales,
                'profit'    => $totalProfit,
            ],
            'last_updated' => now()->format('g:i:s A'),
        ]);
    }

    private function serializeCustomers($customers): array
    {
        return $customers->map(function ($customer) {
            $cart  = $customer->carts->first();
            $items = $cart
                ? $cart->items->map(fn ($i) => [
                    'product_id'    => $i->product_id,
                    'product_name'  => $i->product->display_name,
                    'image'         => $i->product->image ? '/storage/' . $i->product->image : null,
                    'quantity'      => $i->quantity,
                    'pasabuy_price' => (float) $i->product->pasabuy_price,
                    'subtotal'      => (float) $i->product->pasabuy_price * $i->quantity,
                    'updated_at'    => $i->updated_at->format('M j, Y g:i A'),
                ])->values()->toArray()
                : [];

            return [
                'id'            => $customer->id,
                'username'      => $customer->username,
                'facebook_name' => $customer->facebook_name,
                'cart_total'    => $customer->cart_total ?? 0.0,
                'item_count'    => $customer->item_count ?? 0,
                'last_updated'  => $customer->last_updated?->format('M j, Y g:i A'),
                'items'         => $items,
            ];
        })->values()->toArray();
    }

    private function resolveSession(Request $request, $sessions): ?PasabuySession
    {
        if ($request->filled('session')) {
            return $sessions->firstWhere('id', (int) $request->input('session'));
        }

        return PasabuySession::active() ?? $sessions->first();
    }
}
