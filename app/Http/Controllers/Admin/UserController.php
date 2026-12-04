<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\CartItem;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim((string) $request->string('search'));

        $customers = User::where('role', 'customer')
            ->when($search !== '', fn ($q) => $q->where(function ($q2) use ($search) {
                $q2->where('username', 'like', "%{$search}%")
                   ->orWhere('facebook_name', 'like', "%{$search}%");
            }))
            ->withCount(['carts'])
            ->orderBy('username')
            ->paginate(25)
            ->withQueryString();

        // For each customer, get total cart items across all sessions
        $customerIds = $customers->pluck('id');
        $cartItemCounts = CartItem::query()
            ->join('carts', 'carts.id', '=', 'cart_items.cart_id')
            ->whereIn('carts.user_id', $customerIds)
            ->groupBy('carts.user_id')
            ->selectRaw('carts.user_id, COUNT(*) as item_types, SUM(cart_items.quantity) as total_items')
            ->get()->keyBy('user_id');

        return view('admin.users.index', [
            'customers'      => $customers,
            'cartItemCounts' => $cartItemCounts,
            'search'         => $search,
        ]);
    }

    /**
     * Show password management form for a user
     */
    public function editPassword(User $user): View
    {
        return view('admin.users.edit-password', ['user' => $user]);
    }

    /**
     * Reset user password
     */
    public function resetPassword(Request $request, User $user)
    {
        $request->validate([
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user->update([
            'password' => Hash::make($request->input('password')),
        ]);

        return redirect()->route('admin.users.index')
            ->with('success', "Password for {$user->username} has been reset successfully.");
    }

    /**
     * Generate temporary password and show it once
     */
    public function generateTemporaryPassword(User $user)
    {
        $tempPassword = str()->random(12);

        $user->update([
            'password' => Hash::make($tempPassword),
        ]);

        return redirect()->route('admin.users.edit-password', $user)
            ->with('temp_password', $tempPassword)
            ->with('success', 'Temporary password generated. Share it with the user.');
    }
}
