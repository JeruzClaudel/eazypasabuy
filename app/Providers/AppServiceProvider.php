<?php

namespace App\Providers;

use App\View\Composers\CartCountComposer;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        // Register global helper for storage URLs — must be in register() to load early enough
        if (!function_exists('storageUrl')) {
            function storageUrl($path)
            {
                return $path ? \Illuminate\Support\Facades\Storage::disk('public')->url($path) : null;
            }
        }
    }

    public function boot(): void
    {
        // Default cart count to 0 for all views — the composer will override for navigation
        \Illuminate\Support\Facades\View::share('cartCount', 0);

        // Share cart item count with the navigation so the badge
        // stays in sync without every controller having to pass it.
        View::composer('layouts.navigation', CartCountComposer::class);
    }
}
