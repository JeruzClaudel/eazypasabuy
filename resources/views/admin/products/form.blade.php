<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ $product->exists ? 'Edit Product' : 'Add Product' }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
            @if ($errors->any())
                <div class="mb-4 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            <form method="POST" enctype="multipart/form-data"
                action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}"
                class="space-y-5 rounded-2xl border border-gray-100 bg-white p-6 shadow-sm">
                @csrf
                @if ($product->exists)
                    @method('PUT')
                @endif

                <div>
                    <label for="pasabuy_session_id" class="block text-sm font-semibold text-gray-700">Pasabuy Session</label>
                    <select id="pasabuy_session_id" name="pasabuy_session_id" required
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        <optgroup label="Upcoming Sessions">
                            @forelse ($sessions->where('status', 'upcoming') as $s)
                                <option value="{{ $s->id }}" @selected(old('pasabuy_session_id', $selectedSessionId) == $s->id)>
                                    {{ $s->title }}
                                </option>
                            @empty
                                <option disabled>No upcoming sessions</option>
                            @endforelse
                        </optgroup>
                        <optgroup label="Active Sessions">
                            @forelse ($sessions->where('status', 'active') as $s)
                                <option value="{{ $s->id }}" @selected(old('pasabuy_session_id', $selectedSessionId) == $s->id)>
                                    {{ $s->title }}
                                </option>
                            @empty
                                <option disabled>No active sessions</option>
                            @endforelse
                        </optgroup>
                    </select>
                    <p class="mt-1 text-xs text-gray-500">Add products to upcoming sessions, then activate when ready. Products cannot be added to closed or archived sessions.</p>
                    @error('pasabuy_session_id')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="product_name" class="block text-sm font-semibold text-gray-700">Product Name <span class="text-gray-400">(optional)</span></label>
                    <input id="product_name" name="product_name" type="text" value="{{ old('product_name', $product->product_name) }}"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="e.g. Korean Ramen" />
                    <p class="mt-1 text-xs text-gray-400">If left blank, the product photo becomes the identifier and it will show as "Unnamed Product".</p>
                    @error('product_name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="description" class="block text-sm font-semibold text-gray-700">Description</label>
                    <textarea id="description" name="description" rows="3"
                        class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                        placeholder="Short description shown to customers">{{ old('description', $product->description) }}</textarea>
                    @error('description')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <x-camera-input name="image" label="Product Image" :existing="$product->image" />
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    <div>
                        <label for="original_price" class="block text-sm font-semibold text-gray-700">Original Price <span class="text-red-500">(admin-only)</span></label>
                        <input id="original_price" name="original_price" type="number" step="0.01" min="0" value="{{ old('original_price', $product->original_price) }}" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="45.00" />
                        @error('original_price')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="pasabuy_price" class="block text-sm font-semibold text-gray-700">Pasabuy Price <span class="text-orange-500">(customer price)</span></label>
                        <input id="pasabuy_price" name="pasabuy_price" type="number" step="0.01" min="0" value="{{ old('pasabuy_price', $product->pasabuy_price) }}" required
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="65.00" />
                        @error('pasabuy_price')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label for="available_quantity" class="block text-sm font-semibold text-gray-700">Stock Limit <span class="text-gray-400">(optional)</span></label>
                        <input id="available_quantity" name="available_quantity" type="number" min="0" value="{{ old('available_quantity', $product->available_quantity) }}"
                            class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500" placeholder="Unlimited" />
                        @error('available_quantity')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                    </div>
                </div>

                <div>
                    <label class="block text-sm font-semibold text-gray-700">Status</label>
                    <div class="mt-2 flex gap-4">
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" name="status" value="available" @checked(old('status', $product->status ?? 'available') === 'available') class="text-blue-600" />
                            Available
                        </label>
                        <label class="inline-flex items-center gap-2 text-sm text-gray-700">
                            <input type="radio" name="status" value="sold_out" @checked(old('status', $product->status) === 'sold_out') class="text-blue-600" />
                            Sold Out
                        </label>
                    </div>
                </div>

                <div class="flex items-center justify-end gap-3 pt-2">
                    <a href="{{ route('admin.products.index') }}" class="rounded-lg px-4 py-2 text-sm font-semibold text-gray-600 hover:text-gray-900">Cancel</a>
                    <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-500">
                        {{ $product->exists ? 'Save Changes' : 'Add Product' }}
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
