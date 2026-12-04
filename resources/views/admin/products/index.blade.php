<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Products</h2>
            <a href="{{ route('admin.products.create', ['session' => request('session')]) }}" class="inline-flex items-center gap-1.5 rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-500">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15" /></svg>
                Add Product
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <!-- Filters -->
            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="session" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">All sessions</option>
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}" @selected(request('session') == $s->id)>{{ $s->title }} ({{ ucfirst($s->status) }})</option>
                    @endforeach
                </select>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Search product name..."
                    class="flex-1 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm" />
                <select name="status" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">All statuses</option>
                    <option value="available" @selected(request('status') === 'available')>Available</option>
                    <option value="sold_out" @selected(request('status') === 'sold_out')>Sold Out</option>
                </select>
                <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-bold text-white hover:bg-gray-700">Filter</button>
            </form>

            @if ($selectedSession)
                <div class="rounded-xl bg-blue-50 border border-blue-200 px-4 py-3 text-sm text-blue-800">
                    Showing products for <span class="font-bold">{{ $selectedSession->title }}</span>
                    &middot; <a class="underline font-semibold" href="{{ route('admin.sessions.show', $selectedSession) }}">Back to session</a>
                </div>
            @endif

            @if ($products->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No products found. Add your first product to a session.
                </div>
            @else
                <div class="overflow-x-auto rounded-2xl border border-gray-100 bg-white shadow-sm">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Product</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Session</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Original</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Pasabuy</th>
                                <th class="px-4 py-3 text-right font-semibold text-gray-600">Diff/Item</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Stock</th>
                                <th class="px-4 py-3 text-left font-semibold text-gray-600">Status</th>
                                <th class="px-4 py-3"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($products as $product)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-4 py-3">
                                        <div class="flex items-center gap-3">
                                            @if ($product->image)
                                                <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->display_name }}" class="h-10 w-10 rounded-lg object-cover" />
                                            @else
                                                <div class="h-10 w-10 rounded-lg bg-gray-100 flex items-center justify-center text-gray-300">
                                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" /></svg>
                                                </div>
                                            @endif
                                            <div>
                                                <div class="font-semibold text-gray-900">{{ $product->display_name }}</div>
                                                <div class="text-xs text-gray-400 line-clamp-1">{{ Str::limit($product->description, 40) }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td class="px-4 py-3 text-gray-600">{{ $product->pasabuySession->title }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-gray-600">{{ number_format((float) $product->original_price, 2) }}</td>
                                    <td class="px-4 py-3 text-right font-mono font-bold text-orange-600">{{ number_format((float) $product->pasabuy_price, 2) }}</td>
                                    <td class="px-4 py-3 text-right font-mono text-green-600">+{{ number_format((float) $product->pasabuy_price - (float) $product->original_price, 2) }}</td>
                                    <td class="px-4 py-3 text-gray-600">{{ $product->available_quantity === null ? 'Unlimited' : $product->available_quantity }}</td>
                                    <td class="px-4 py-3">
                                        <span class="inline-flex rounded-full px-2.5 py-1 text-xs font-bold uppercase {{ $product->status === 'available' ? 'bg-green-100 text-green-700' : 'bg-gray-200 text-gray-600' }}">
                                            {{ $product->status === 'available' ? 'Available' : 'Sold Out' }}
                                        </span>
                                    </td>
                                    <td class="px-4 py-3 text-right whitespace-nowrap">
                                        <form method="POST" action="{{ route('admin.products.toggle-status', $product) }}" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <button class="rounded-lg bg-gray-100 px-2.5 py-1.5 text-xs font-bold text-gray-700 hover:bg-gray-200" title="Toggle availability">
                                                {{ $product->status === 'available' ? 'Mark Sold Out' : 'Mark Available' }}
                                            </button>
                                        </form>
                                        <a href="{{ route('admin.products.edit', $product) }}" class="rounded-lg bg-blue-50 px-2.5 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100">Edit</a>
                                        <form method="POST" action="{{ route('admin.products.destroy', $product) }}" class="inline" onsubmit="return confirm('Delete this product?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg bg-red-50 px-2.5 py-1.5 text-xs font-bold text-red-600 hover:bg-red-100">Delete</button>
                                        </form>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-4">{{ $products->links() }}</div>
            @endif
        </div>
    </div>
</x-app-layout>
