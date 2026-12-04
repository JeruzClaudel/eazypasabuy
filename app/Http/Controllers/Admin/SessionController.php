<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreSessionRequest;
use App\Http\Requests\Admin\UpdateSessionRequest;
use App\Models\PasabuySession;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SessionController extends Controller
{
    public function index(Request $request): View
    {
        $query = PasabuySession::with('creator')->withCount('products');

        if ($request->filled('search')) {
            $search = $request->string('search')->trim();
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        if ($request->filled('status') && in_array($request->string('status'), PasabuySession::STATUSES)) {
            $query->where('status', (string) $request->string('status'));
        }

        $sessions = $query->orderByDesc('session_date')
            ->orderByDesc('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.sessions.index', [
            'sessions' => $sessions,
            'activeSession' => PasabuySession::active(),
        ]);
    }

    public function create(): View
    {
        return view('admin.sessions.form', ['session' => new PasabuySession(['session_date' => now()->toDateString()])]);
    }

    public function store(StoreSessionRequest $request)
    {
        $session = PasabuySession::create($request->validated() + [
            'created_by' => $request->user()->id,
            'status' => 'upcoming',
        ]);

        return redirect()->route('admin.sessions.show', $session)
            ->with('success', 'Pasabuy session created.');
    }

    public function show(PasabuySession $session): View
    {
        $session->loadCount('products', 'carts');

        $customersWithItems = DB::table('cart_items')
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->where('carts.pasabuy_session_id', $session->id)
            ->distinct('carts.user_id')
            ->count('carts.user_id');

        return view('admin.sessions.show', [
            'session' => $session,
            'customersWithItems' => $customersWithItems,
            'activeSession' => PasabuySession::active(),
        ]);
    }

    public function edit(PasabuySession $session): View
    {
        return view('admin.sessions.form', ['session' => $session]);
    }

    public function update(UpdateSessionRequest $request, PasabuySession $session)
    {
        $session->update($request->validated());

        return redirect()->route('admin.sessions.show', $session)
            ->with('success', 'Session updated.');
    }

    /**
     * Status transitions: upcoming -> active -> closed -> archived.
     * Closing/archiving freezes product price snapshots.
     */
    public function updateStatus(Request $request, PasabuySession $session)
    {
        $request->validate([
            'status' => ['required', 'in:active,closed,archived,upcoming'],
        ]);

        $newStatus = $request->input('status');
        $allowed = [
            'upcoming' => [],
            'active' => ['upcoming'],
            'closed' => ['active', 'upcoming'],
            'archived' => ['closed'],
        ];

        if (! in_array($session->status, $allowed[$newStatus])) {
            return back()->withErrors(['status' => "A {$session->status} session cannot be set to {$newStatus}."]);
        }

        if ($newStatus === 'active') {
            $otherActive = PasabuySession::where('status', 'active')->where('id', '!=', $session->id)->exists();
            if ($otherActive) {
                return back()->withErrors(['status' => 'Another session is already active. Close it first.']);
            }

            if ($session->products()->count() === 0) {
                return back()->withErrors(['status' => 'Add at least one product before activating this session.']);
            }
        }

        DB::transaction(function () use ($session, $newStatus) {
            if (in_array($newStatus, ['closed', 'archived']) && $session->snapshot_at === null) {
                $session->products()->update([
                    'original_price_snapshot' => DB::raw('original_price'),
                    'pasabuy_price_snapshot' => DB::raw('pasabuy_price'),
                    'snapshot_at' => now(),
                ]);
                $session->update(['snapshot_at' => now()]);
            }

            $session->update(['status' => $newStatus]);
        });

        $message = match ($newStatus) {
            'active' => 'Session is now active. Customers can add items to their carts.',
            'closed' => 'Session closed. Cart changes are locked and history is preserved.',
            'archived' => 'Session archived. History remains accessible.',
            default => 'Session set to upcoming.',
        };

        return redirect()->route('admin.sessions.show', $session)->with('success', $message);
    }

    /**
     * Only upcoming sessions without any customer activity can be deleted.
     * Closed/archived sessions and their history are never deletable.
     */
    public function destroy(PasabuySession $session)
    {
        $hasActivity = $session->carts()->whereHas('items')->exists()
            || $session->purchaseTransactions()->exists();

        if ($session->status !== 'upcoming' || $hasActivity) {
            return back()->withErrors(['status' => 'This session cannot be deleted because it has history or is not upcoming.']);
        }

        DB::transaction(function () use ($session) {
            $session->products()->delete();
            $session->carts()->delete();
            $session->delete();
        });

        return redirect()->route('admin.sessions.index')
            ->with('success', 'Session deleted.');
    }

    /**
     * Delete all photos for a session.
     * Keeps product records, cart items, and purchase history intact.
     * Only the image files are removed and image references cleared.
     */
    public function deletePhotos(PasabuySession $session)
    {
        $products = $session->products()->whereNotNull('image')->get();

        if ($products->isEmpty()) {
            return back()->with('info', 'No photos to delete for this session.');
        }

        DB::transaction(function () use ($products) {
            foreach ($products as $product) {
                if ($product->image && Storage::exists($product->image)) {
                    Storage::delete($product->image);
                }
                $product->update(['image' => null]);
            }
        });

        $count = $products->count();
        $message = "Deleted {$count} photo" . ($count === 1 ? '.' : 's.');

        return back()->with('success', $message . ' Product records and orders are preserved.');
    }
}
