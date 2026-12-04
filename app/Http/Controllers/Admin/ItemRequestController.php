<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ItemRequest;
use App\Models\Product;
use App\Models\PasabuySession;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemRequestController extends Controller
{
    /**
     * List all item requests for admin review.
     */
    public function index(Request $request): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();
        $selectedSession = $request->filled('session')
            ? $sessions->firstWhere('id', (int) $request->input('session'))
            : (PasabuySession::active() ?? $sessions->first());

        $requests = collect();
        $totals = ['pending' => 0, 'approved' => 0, 'dismissed' => 0];

        if ($selectedSession) {
            $requests = ItemRequest::where('pasabuy_session_id', $selectedSession->id)
                ->with(['user', 'product', 'reviewer'])
                ->when($request->filled('status'), fn (Builder $q) => $q->where('status', $request->input('status')))
                ->orderBy('status')
                ->orderByDesc('created_at')
                ->get();

            $totals['pending'] = $requests->where('status', 'pending')->count();
            $totals['approved'] = $requests->where('status', 'approved')->count();
            $totals['dismissed'] = $requests->where('status', 'dismissed')->count();
        }

        return view('admin.requests.index', [
            'sessions' => $sessions,
            'selectedSession' => $selectedSession,
            'requests' => $requests,
            'totals' => $totals,
        ]);
    }

    /**
     * Show a single request detail page.
     */
    public function show(ItemRequest $request): View
    {
        $request->load(['user', 'session', 'product', 'reviewer']);

        return view('admin.requests.show', [
            'itemRequest' => $request,
        ]);
    }

    /**
     * Approve a request and create a product from it.
     */
    public function approve(Request $request, ItemRequest $itemRequest): RedirectResponse
    {
        $validated = $request->validate([
            'original_price'  => ['required', 'numeric', 'min:0.01'],
            'pasabuy_price'   => ['required', 'numeric', 'min:0.01'],
            'available_quantity' => ['required', 'integer', 'min:1'],
            'description'     => ['nullable', 'string', 'max:1000'],
        ]);

        return DB::transaction(function () use ($itemRequest, $validated) {
            // Create product from the request
            $product = Product::create([
                'pasabuy_session_id'  => $itemRequest->pasabuy_session_id,
                'product_name'        => $itemRequest->item_name,
                'display_name'        => $itemRequest->item_name,
                'description'         => $validated['description'] ?? $itemRequest->description,
                'original_price'      => $validated['original_price'],
                'pasabuy_price'       => $validated['pasabuy_price'],
                'available_quantity'  => $validated['available_quantity'],
                'image'               => $itemRequest->photo, // Use the customer's uploaded photo
                'status'              => 'available',
            ]);

            // Mark request as approved
            $itemRequest->update([
                'status'      => 'approved',
                'product_id'  => $product->id,
                'reviewed_by' => auth()->id(),
                'reviewed_at' => now(),
            ]);

            return redirect()->route('admin.requests.show', $itemRequest)
                ->with('success', "Request approved! Product '{$product->product_name}' created.");
        });
    }

    /**
     * Dismiss a request.
     */
    public function dismiss(Request $request, ItemRequest $itemRequest): RedirectResponse
    {
        $validated = $request->validate([
            'admin_note' => ['nullable', 'string', 'max:500'],
        ]);

        $itemRequest->update([
            'status'      => 'dismissed',
            'admin_note'  => $validated['admin_note'] ?? null,
            'reviewed_by' => auth()->id(),
            'reviewed_at' => now(),
        ]);

        // Delete the photo if it exists
        if ($itemRequest->photo && Storage::disk('public')->exists($itemRequest->photo)) {
            Storage::disk('public')->delete($itemRequest->photo);
        }

        return redirect()->route('admin.requests.index')
            ->with('success', 'Request dismissed.');
    }
}
