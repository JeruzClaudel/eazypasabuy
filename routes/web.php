<?php

use App\Http\Controllers\Admin\CartMonitoringController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\PurchaseController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\SessionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Customer\CartController;
use App\Http\Controllers\Customer\HomeController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

/*
 * Test route for debugging storage URLs
 */
Route::get('/test-storage', function () {
    return view('test-storage-url');
});

/*
 * Guest / auth entry
 */
Route::get('/', function () {
    if (auth()->check()) {
        return redirect()->route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'home');
    }

    return redirect()->route('browse');
})->name('welcome');

/*
 * Public area — no login required
 */
Route::get('/browse', [HomeController::class, 'browse'])->name('browse');

/*
 * Customer area
 */
Route::middleware(['auth'])->group(function () {
    Route::get('/home', [HomeController::class, 'index'])->name('home');

    // Cart routes — customers only
    Route::middleware('customer')->group(function () {
        Route::get('/cart', [CartController::class, 'index'])->name('cart.index');
        Route::post('/cart/product/{product}', [CartController::class, 'add'])->name('cart.add');
        Route::patch('/cart/item/{item}', [CartController::class, 'update'])->name('cart.update');
        Route::delete('/cart/item/{item}', [CartController::class, 'remove'])->name('cart.remove');

        // Item requests
        Route::get('/request-item', [\App\Http\Controllers\Customer\ItemRequestController::class, 'create'])->name('customer.requests.create');
        Route::post('/request-item', [\App\Http\Controllers\Customer\ItemRequestController::class, 'store'])->name('customer.requests.store');
        Route::get('/my-requests', [\App\Http\Controllers\Customer\ItemRequestController::class, 'index'])->name('customer.requests.index');
    });

    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
 * Admin area
 */
Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/sessions', [SessionController::class, 'index'])->name('sessions.index');
    Route::get('/sessions/create', [SessionController::class, 'create'])->name('sessions.create');
    Route::post('/sessions', [SessionController::class, 'store'])->name('sessions.store');
    Route::get('/sessions/{session}', [SessionController::class, 'show'])->name('sessions.show');
    Route::get('/sessions/{session}/edit', [SessionController::class, 'edit'])->name('sessions.edit');
    Route::put('/sessions/{session}', [SessionController::class, 'update'])->name('sessions.update');
    Route::patch('/sessions/{session}/status', [SessionController::class, 'updateStatus'])->name('sessions.status');
    Route::delete('/sessions/{session}/photos', [SessionController::class, 'deletePhotos'])->name('sessions.delete-photos');
    Route::delete('/sessions/{session}', [SessionController::class, 'destroy'])->name('sessions.destroy');

    Route::get('/products', [ProductController::class, 'index'])->name('products.index');
    Route::get('/products/create', [ProductController::class, 'create'])->name('products.create');
    Route::post('/products', [ProductController::class, 'store'])->name('products.store');
    Route::get('/products/{product}/edit', [ProductController::class, 'edit'])->name('products.edit');
    Route::put('/products/{product}', [ProductController::class, 'update'])->name('products.update');
    Route::patch('/products/{product}/toggle-status', [ProductController::class, 'toggleStatus'])->name('products.toggle-status');
    Route::delete('/products/{product}', [ProductController::class, 'destroy'])->name('products.destroy');

    Route::get('/cart-monitoring', [CartMonitoringController::class, 'index'])->name('carts.index');
    Route::get('/cart-monitoring/poll', [CartMonitoringController::class, 'poll'])->name('carts.poll');
    Route::get('/cart-monitoring/{customer}', [CartMonitoringController::class, 'show'])->name('carts.show');

    // Item requests
    Route::get('/item-requests', [\App\Http\Controllers\Admin\ItemRequestController::class, 'index'])->name('requests.index');
    Route::get('/item-requests/{itemRequest}', [\App\Http\Controllers\Admin\ItemRequestController::class, 'show'])->name('requests.show');
    Route::post('/item-requests/{itemRequest}/approve', [\App\Http\Controllers\Admin\ItemRequestController::class, 'approve'])->name('requests.approve');
    Route::post('/item-requests/{itemRequest}/dismiss', [\App\Http\Controllers\Admin\ItemRequestController::class, 'dismiss'])->name('requests.dismiss');

    // Purchase Tracking
    // GET  /purchase-tracking                           → index (all products in session with status)
    // POST /purchase-tracking/{session}/{product}       → store (record one batch)
    // GET  /purchase-tracking/{session}/{product}/history → history (all batches for that product)
    Route::get('/purchase-tracking', [PurchaseController::class, 'index'])->name('purchases.index');
    Route::post('/purchase-tracking/{session}/{product}', [PurchaseController::class, 'store'])->name('purchases.store');
    Route::get('/purchase-tracking/{session}/{product}/history', [PurchaseController::class, 'history'])->name('purchases.history');

    Route::get('/reports', [ReportController::class, 'index'])->name('reports.index');

    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::get('/users/{user}/password', [UserController::class, 'editPassword'])->name('users.edit-password');
    Route::post('/users/{user}/password', [UserController::class, 'resetPassword'])->name('users.reset-password');
    Route::post('/users/{user}/password/temporary', [UserController::class, 'generateTemporaryPassword'])->name('users.generate-temp-password');
});

require __DIR__.'/auth.php';
