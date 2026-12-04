<!DOCTYPE html>
<html>
<head>
    <title>Storage URL Test</title>
</head>
<body>
    <h1>Storage URL Test</h1>
    
    <h2>Debug Information</h2>
    <p><strong>APP_URL:</strong> {{ env('APP_URL') }}</p>
    <p><strong>FILESYSTEM_DISK:</strong> {{ config('filesystems.default') }}</p>
    <p><strong>Public Disk URL Config:</strong> {{ config('filesystems.disks.public.url') }}</p>
    
    <h2>Test URLs</h2>
    <p><strong>Test Path:</strong> products/test.jpg</p>
    <p><strong>Generated URL:</strong> {{ \Storage::disk('public')->url('products/test.jpg') }}</p>
    
    <h2>Actual Images in Database</h2>
    @php
        $products = \App\Models\Product::where('image', '!=', null)->limit(3)->get();
    @endphp
    
    @forelse ($products as $product)
        <div style="border: 1px solid #ddd; padding: 10px; margin: 10px 0;">
            <p><strong>Product:</strong> {{ $product->display_name }}</p>
            <p><strong>Stored Path:</strong> {{ $product->image }}</p>
            <p><strong>Generated URL:</strong> {{ \Storage::disk('public')->url($product->image) }}</p>
            <p><strong>Full HTML:</strong></p>
            <code>&lt;img src="{{ \Storage::disk('public')->url($product->image) }}" /&gt;</code>
            <p><strong>Actual Image:</strong></p>
            <img src="{{ \Storage::disk('public')->url($product->image) }}" width="100" style="border: 1px solid red;" />
        </div>
    @empty
        <p>No products with images found.</p>
    @endforelse
</body>
</html>
