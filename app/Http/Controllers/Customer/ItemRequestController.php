<?php

namespace App\Http\Controllers\Customer;

use App\Http\Controllers\Controller;
use App\Models\ItemRequest;
use App\Models\PasabuySession;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ItemRequestController extends Controller
{
    /**
     * Show the item request form.
     */
    public function create(): View
    {
        $session = PasabuySession::active();

        return view('customer.requests.create', [
            'session' => $session,
        ]);
    }

    /**
     * Store a new item request.
     */
    public function store(Request $request): RedirectResponse
    {
        $session = PasabuySession::active();
        if (! $session) {
            return redirect()->back()->with('error', 'No active session at this time.');
        }

        $validated = $request->validate([
            'item_name'   => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:1000'],
            'quantity'    => ['required', 'integer', 'min:1', 'max:1000'],
            'photo'       => ['nullable', 'image', 'mimes:jpg,jpeg,png,gif', 'max:2048'],
        ]);

        // Check if this user already has a pending request for the same item in this session
        $existing = ItemRequest::where('user_id', $request->user()->id)
            ->where('pasabuy_session_id', $session->id)
            ->where('item_name', $validated['item_name'])
            ->where('status', 'pending')
            ->first();

        if ($existing) {
            return redirect()->back()->with('error', 'You already have a pending request for this item in this session.');
        }

        $data = [
            'user_id'            => $request->user()->id,
            'pasabuy_session_id' => $session->id,
            'item_name'          => $validated['item_name'],
            'description'        => $validated['description'] ?? null,
            'quantity'           => $validated['quantity'],
            'status'             => 'pending',
        ];

        // Store photo if provided
        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('item-requests', 'public');
        }

        ItemRequest::create($data);

        return redirect()->route('home')->with('success', 'Item request submitted! The admin will review it soon.');
    }

    /**
     * Customer can view their own requests (optional).
     */
    public function index(Request $request): View
    {
        $requests = ItemRequest::where('user_id', $request->user()->id)
            ->with('session')
            ->orderByDesc('created_at')
            ->paginate(10);

        return view('customer.requests.index', [
            'requests' => $requests,
        ]);
    }
}
