<?php

namespace App\Helpers;

use Illuminate\Support\Facades\Storage;

/**
 * Global helper for generating public storage URLs.
 * Always uses the 'public' disk to ensure correct URL generation.
 */
if (!function_exists('storageUrl')) {
    function storageUrl($path)
    {
        return $path ? Storage::disk('public')->url($path) : null;
    }
}
