<x-app-layout>
    <x-slot name="header">
        <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Request an Item</h2>
        <p class="mt-0.5 text-sm text-gray-500">Don't see what you want? Ask for it.</p>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($session)
                <div class="rounded-2xl border border-blue-100 bg-blue-50 p-4 mb-6">
                    <p class="text-sm text-blue-900">
                        <strong>Session:</strong> {{ $session->title }}
                    </p>
                </div>

                <form method="POST" action="{{ route('customer.requests.store') }}" enctype="multipart/form-data"
                    class="space-y-6 rounded-2xl border border-gray-100 bg-white shadow-sm p-6">
                    @csrf

                    {{-- Item name --}}
                    <div>
                        <label for="item_name" class="block text-sm font-bold text-gray-900">
                            Item Name *
                        </label>
                        <input type="text" name="item_name" id="item_name" value="{{ old('item_name') }}"
                            placeholder="e.g., Chocolate Bar, Fresh Milk"
                            class="mt-2 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm @error('item_name') border-red-500 @enderror" />
                        @error('item_name')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Description --}}
                    <div>
                        <label for="description" class="block text-sm font-bold text-gray-900">
                            Description
                        </label>
                        <p class="text-xs text-gray-500 mb-1">Tell the admin what you're looking for (brand, size, type, etc.)</p>
                        <textarea name="description" id="description" rows="3"
                            placeholder="e.g., Toblerone 50g, or any dark chocolate"
                            class="mt-2 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm @error('description') border-red-500 @enderror">{{ old('description') }}</textarea>
                        @error('description')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Photo --}}
                    <div>
                        <label for="photo" class="block text-sm font-bold text-gray-900">
                            Photo (Optional)
                        </label>
                        <p class="text-xs text-gray-500 mb-2">Upload a photo of the item you want (JPG, PNG, GIF, max 2MB)</p>
                        <input type="file" name="photo" id="photo" accept="image/*"
                            class="block w-full text-sm text-gray-500
                                file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0
                                file:text-sm file:font-bold file:bg-blue-600 file:text-white
                                hover:file:bg-blue-500
                                @error('photo') border-red-500 @enderror" />
                        @error('photo')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Quantity --}}
                    <div>
                        <label for="quantity" class="block text-sm font-bold text-gray-900">
                            Quantity *
                        </label>
                        <input type="number" name="quantity" id="quantity" value="{{ old('quantity', 1) }}"
                            min="1" max="1000"
                            class="mt-2 w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm @error('quantity') border-red-500 @enderror" />
                        @error('quantity')
                            <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-3 pt-4">
                        <button type="submit"
                            class="flex-1 rounded-lg bg-blue-600 px-4 py-2 text-sm font-bold text-white hover:bg-blue-500 transition-colors">
                            Submit Request
                        </button>
                        <a href="{{ route('home') }}"
                            class="flex-1 rounded-lg border border-gray-300 px-4 py-2 text-center text-sm font-bold text-gray-700 hover:bg-gray-50 transition-colors">
                            Cancel
                        </a>
                    </div>
                </form>
            @else
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No active session at this time. Check back later.
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
