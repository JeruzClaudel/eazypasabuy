<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Review Item Request</h2>
                <p class="mt-0.5 text-sm text-gray-500">{{ $itemRequest->item_name }} by {{ $itemRequest->user?->username ?? 'Unknown Customer' }}</p>
            </div>
            <a href="{{ route('admin.requests.index') }}" class="text-blue-600 hover:text-blue-700 text-sm font-bold">
                ← Back to Requests
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Status banner --}}
            @if ($itemRequest->isPending())
                <div class="rounded-2xl border border-yellow-100 bg-yellow-50 p-4">
                    <p class="text-sm font-semibold text-yellow-900">
                        ⏳ Pending — Awaiting your review
                    </p>
                </div>
            @elseif ($itemRequest->isApproved())
                <div class="rounded-2xl border border-green-100 bg-green-50 p-4">
                    <p class="text-sm font-semibold text-green-900">
                        ✓ Approved on {{ $itemRequest->reviewed_at->format('M j, Y g:i A') }}
                        @if ($itemRequest->product_id)
                            — Product ID: {{ $itemRequest->product_id }}
                        @endif
                    </p>
                </div>
            @else
                <div class="rounded-2xl border border-gray-100 bg-gray-50 p-4">
                    <p class="text-sm font-semibold text-gray-900">
                        ✗ Dismissed on {{ $itemRequest->reviewed_at->format('M j, Y g:i A') }}
                    </p>
                    @if ($itemRequest->admin_note)
                        <p class="text-sm text-gray-700 mt-2 italic">{{ $itemRequest->admin_note }}</p>
                    @endif
                </div>
            @endif

            {{-- Request details --}}
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6 p-6">
                    {{-- Photo --}}
                    <div>
                        <h3 class="text-xs font-bold uppercase text-gray-400 mb-2">Photo</h3>
                        @if ($itemRequest->photo)
                            <img src="{{ asset('storage/' . $itemRequest->photo) }}" alt="{{ $itemRequest->item_name }}"
                                class="rounded-lg object-cover h-40 w-full"/>
                        @else
                            <div class="rounded-lg bg-gray-100 h-40 w-full flex items-center justify-center">
                                <svg class="h-12 w-12 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159M9 11.25h.008v.008H9V11.25zm4 0h.008v.008h-.008V11.25zm4 0h.008v.008h-.008V11.25z"/>
                                </svg>
                            </div>
                        @endif
                    </div>

                    {{-- Details --}}
                    <div class="md:col-span-2 space-y-4">
                        <div>
                            <div class="text-xs font-bold uppercase text-gray-400">Item Name</div>
                            <div class="text-lg font-bold text-gray-900 mt-1">{{ $itemRequest->item_name }}</div>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase text-gray-400">Description</div>
                            <div class="text-sm text-gray-700 mt-1">{{ $itemRequest->description ?? 'None provided' }}</div>
                        </div>
                        <div class="grid grid-cols-2 gap-4">
                            <div>
                                <div class="text-xs font-bold uppercase text-gray-400">Quantity Requested</div>
                                <div class="text-xl font-extrabold text-gray-900 mt-1">{{ $itemRequest->quantity }} pcs</div>
                            </div>
                            <div>
                                <div class="text-xs font-bold uppercase text-gray-400">Requested By</div>
                                @if ($itemRequest->user)
                                    <div class="text-sm font-semibold text-gray-900 mt-1">{{ $itemRequest->user->username }}</div>
                                    <div class="text-xs text-gray-600">{{ $itemRequest->user->facebook_name }}</div>
                                @else
                                    <div class="text-sm font-semibold text-gray-700 mt-1 italic">Customer account deleted</div>
                                    <div class="text-xs text-gray-500">User ID: {{ $itemRequest->user_id }}</div>
                                @endif
                            </div>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase text-gray-400">Requested On</div>
                            <div class="text-sm text-gray-700 mt-1">{{ $itemRequest->created_at->format('M j, Y g:i A') }}</div>
                        </div>
                    </div>
                </div>
            </div>

            {{-- Approve form --}}
            @if ($itemRequest->isPending())
                <form method="POST" action="{{ route('admin.requests.approve', $itemRequest) }}"
                    class="rounded-2xl border border-green-100 bg-green-50 shadow-sm p-6">
                    @csrf
                    <h3 class="text-lg font-bold text-green-900 mb-4">Approve & Create Product</h3>

                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label for="original_price" class="block text-sm font-bold text-gray-900">
                                    Original Price (Supplier) *
                                </label>
                                <input type="number" name="original_price" id="original_price" step="0.01" min="0.01"
                                    value="{{ old('original_price') }}" required
                                    placeholder="e.g., 50.00"
                                    class="mt-2 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500 text-sm @error('original_price') border-red-500 @enderror" />
                                @error('original_price')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="pasabuy_price" class="block text-sm font-bold text-gray-900">
                                    Pasabuy Price (Customer) *
                                </label>
                                <input type="number" name="pasabuy_price" id="pasabuy_price" step="0.01" min="0.01"
                                    value="{{ old('pasabuy_price') }}" required
                                    placeholder="e.g., 60.00"
                                    class="mt-2 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500 text-sm @error('pasabuy_price') border-red-500 @enderror" />
                                @error('pasabuy_price')
                                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                        <div>
                            <label for="available_quantity" class="block text-sm font-bold text-gray-900">
                                Available Quantity *
                            </label>
                            <input type="number" name="available_quantity" id="available_quantity" min="1"
                                value="{{ old('available_quantity', $itemRequest->quantity) }}" required
                                class="mt-2 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500 text-sm @error('available_quantity') border-red-500 @enderror" />
                            @error('available_quantity')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="description" class="block text-sm font-bold text-gray-900">
                                Product Description (Optional)
                            </label>
                            <textarea name="description" id="description" rows="3"
                                class="mt-2 w-full rounded-lg border-gray-300 focus:border-green-500 focus:ring-green-500 text-sm @error('description') border-red-500 @enderror">{{ old('description', $itemRequest->description) }}</textarea>
                            @error('description')
                                <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="submit"
                            class="flex-1 rounded-lg bg-green-600 px-4 py-2 text-sm font-bold text-white hover:bg-green-500 transition-colors">
                            Approve & Create Product
                        </button>
                        <a href="{{ route('admin.requests.index') }}"
                            class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>

                {{-- Dismiss form --}}
                <form method="POST" action="{{ route('admin.requests.dismiss', $itemRequest) }}"
                    class="rounded-2xl border border-red-100 bg-red-50 shadow-sm p-6">
                    @csrf
                    <h3 class="text-lg font-bold text-red-900 mb-4">Dismiss Request</h3>
                    <div>
                        <label for="admin_note" class="block text-sm font-bold text-gray-900">
                            Note (Optional)
                        </label>
                        <p class="text-xs text-gray-600 mb-1">Explain why you're dismissing this request (customer won't see this)</p>
                        <textarea name="admin_note" id="admin_note" rows="3" placeholder="e.g., Not in scope, too expensive, already stocked"
                            class="mt-2 w-full rounded-lg border-gray-300 focus:border-red-500 focus:ring-red-500 text-sm @error('admin_note') border-red-500 @enderror">{{ old('admin_note') }}</textarea>
                        @error('admin_note')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                    <button type="submit"
                        class="mt-4 w-full rounded-lg bg-red-600 px-4 py-2 text-sm font-bold text-white hover:bg-red-500 transition-colors"
                        onclick="return confirm('Dismiss this request? The customer will not be notified.')">
                        Dismiss Request
                    </button>
                </form>
            @endif
        </div>
    </div>
</x-app-layout>
