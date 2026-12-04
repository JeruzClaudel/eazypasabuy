<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\StoreProductRequest;
use App\Http\Requests\Admin\UpdateProductRequest;
use App\Models\PasabuySession;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(Request $request): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();
        $sessionId = $request->filled('session') ? (int) $request->input('session') : null;

        $query = Product::with('pasabuySession');

        if ($sessionId) {
            $query->where('pasabuy_session_id', $sessionId);
        }

        if ($request->filled('search')) {
            $search = (string) $request->string('search');
            $query->where('product_name', 'like', "%{$search}%");
        }

        if ($request->filled('status')) {
            $query->where('status', $request->input('status'));
        }

        $products = $query->orderBy('product_name')->paginate(20)->withQueryString();

        return view('admin.products.index', [
            'products' => $products,
            'sessions' => $sessions,
            'selectedSession' => $sessions->firstWhere('id', $sessionId),
        ]);
    }

    public function create(Request $request): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();

        return view('admin.products.form', [
            'product' => new Product(),
            'sessions' => $sessions,
            'selectedSessionId' => $request->query('session'),
        ]);
    }

    public function store(StoreProductRequest $request)
    {
        $data = $request->validated();
        $data['image'] = $this->storeImage($request);

        $product = Product::create($data);

        return redirect()->route('admin.products.index', ['session' => $product->pasabuy_session_id])
            ->with('success', "Product \"{$product->display_name}\" added.");
    }

    public function edit(Product $product): View
    {
        $sessions = PasabuySession::orderByDesc('session_date')->orderByDesc('id')->get();

        return view('admin.products.form', [
            'product' => $product,
            'sessions' => $sessions,
            'selectedSessionId' => $product->pasabuy_session_id,
        ]);
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $data = $request->validated();

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
        }

        $product->update($data);

        return redirect()->route('admin.products.index', ['session' => $product->pasabuy_session_id])
            ->with('success', "Product \"{$product->display_name}\" updated.");
    }

    /**
     * Toggle Available / Sold Out.
     */
    public function toggleStatus(Request $request, Product $product)
    {
        $product->update([
            'status' => $product->status === 'available' ? 'sold_out' : 'available',
        ]);

        return back()->with('success', "Product \"{$product->display_name}\" marked as {$product->fresh()->status}.");
    }

    /**
     * Products with customer cart items or purchase history can never be deleted.
     */
    public function destroy(Product $product)
    {
        if ($product->cartItems()->exists() || $product->purchaseTransactions()->exists()) {
            return back()->withErrors(['product' => 'This product has cart items or purchase history and cannot be deleted. Mark it Sold Out instead.']);
        }

        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->delete();

        return redirect()->route('admin.products.index', ['session' => $product->pasabuy_session_id])
            ->with('success', 'Product deleted.');
    }

    private function storeImage(Request $request): ?string
    {
        if (! $request->hasFile('image')) {
            return null;
        }

        return $request->file('image')->store('products', 'public');
    }
}
