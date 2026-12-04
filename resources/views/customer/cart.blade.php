<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Cart</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">
            @if (session('success'))
                <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach
                </div>
            @endif

            @if (! $session)
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
                    <p class="text-gray-500 font-medium">There is currently no active EaZy Pasabuy session.</p>
                    <p class="mt-1 text-sm text-gray-400">You can browse and add items once the administrator opens the next session.</p>
                </div>
            @elseif ($items->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
                    <p class="text-gray-500 font-medium">Your cart is empty.</p>
                    @if ($editable)
                        <p class="mt-1 text-sm text-gray-400">Add products from the active session: {{ $session->title }}</p>
                        <a href="{{ route('home') }}" class="mt-4 inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-500">Browse Products</a>
                    @else
                        <p class="mt-1 text-sm text-gray-400">You didn't have items in that session.</p>
                    @endif
                </div>
            @else
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="px-4 sm:px-5 py-3 sm:py-4 border-b border-gray-100 bg-blue-50/50">
                        <p class="text-sm sm:text-base font-semibold text-gray-800">{{ $session->title }}</p>
                        @if ($editable)
                            <p class="text-xs sm:text-sm text-gray-600 mt-1">Cart changes are saved automatically. No checkout needed &mdash; the administrator sees your requests right away.</p>
                        @else
                            <p class="text-xs sm:text-sm text-gray-600 inline-flex items-center gap-1 mt-1">
                                <svg class="h-3.5 w-3.5 text-amber-500 flex-shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 1 0-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 0 0 2.25-2.25v-6.75a2.25 2.25 0 0 0-2.25-2.25H6.75a2.25 2.25 0 0 0-2.25 2.25v6.75a2.25 2.25 0 0 0 2.25 2.25Z" /></svg>
                                This session is {{ $session->status }} &mdash; your cart is locked and kept as a record. Changes are no longer allowed.
                            </p>
                        @endif
                    </div>

                    <ul class="divide-y divide-gray-100">
                        @foreach ($items as $item)
                            @php($price = (float) $item->product->pasabuy_price)
                            <li class="p-3 sm:p-4 md:p-5 flex flex-col sm:flex-row sm:items-center gap-3 sm:gap-4">
                                <div class="h-20 w-20 shrink-0 rounded-lg sm:rounded-xl bg-gray-100 overflow-hidden flex-shrink-0">
                                    @if ($item->product->image)
                                        <img src="{{ asset('storage/' . $item->product->image) }}" alt="{{ $item->product->display_name }}" class="h-full w-full object-cover" loading="lazy" />
                                    @else
                                        <div class="h-full w-full bg-gradient-to-br from-gray-200 to-gray-300 flex items-center justify-center text-gray-400">
                                            <svg class="h-8 w-8" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-15-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-15-6a2.25 2.25 0 0 0-2.25 2.25v12a2.25 2.25 0 0 0 2.25 2.25h12a2.25 2.25 0 0 0 2.25-2.25V3.75m-15 6h12" /></svg>
                                        </div>
                                    @endif
                                </div>

                                <div class="flex-1 min-w-0 flex flex-col justify-between">
                                    <div>
                                        <h3 class="font-semibold text-sm sm:text-base text-gray-900 line-clamp-2">{{ $item->product->display_name }}</h3>
                                        <p class="text-sm sm:text-base text-orange-600 font-bold mt-1">PHP {{ number_format($price, 2) }}</p>
                                        <p class="text-xs sm:text-xs text-gray-500 mt-0.5 leading-relaxed">Added {{ $item->created_at->diffForHumans() }} &middot; updated {{ $item->updated_at->diffForHumans() }}</p>
                                    </div>
                                </div>

                                <div class="flex items-center gap-2 sm:gap-3 justify-between sm:justify-start">
                                    {{-- Quantity controls only when session is active --}}
                                    @if ($editable)
                                        @if ($item->quantity > 1)
                                            <form method="POST" action="{{ route('cart.update', $item) }}">
                                                @csrf @method('PATCH')
                                                <input type="hidden" name="quantity" value="{{ $item->quantity - 1 }}" />
                                                <button class="h-11 w-11 rounded-lg border border-gray-300 text-gray-700 font-bold hover:bg-gray-50 active:bg-gray-100 flex items-center justify-center transition-colors text-lg" aria-label="Decrease quantity" title="Decrease quantity">&minus;</button>
                                            </form>
                                        @else
                                            <form method="POST" action="{{ route('cart.remove', $item) }}">
                                                @csrf @method('DELETE')
                                                <button class="h-11 w-11 rounded-lg border border-red-300 text-red-600 font-bold hover:bg-red-50 active:bg-red-100 flex items-center justify-center transition-colors text-lg" aria-label="Remove item" title="Remove item">&minus;</button>
                                            </form>
                                        @endif
                                        <span class="w-10 text-center font-bold text-gray-900 text-sm sm:text-base">{{ $item->quantity }}</span>
                                        <form method="POST" action="{{ route('cart.update', $item) }}">
                                            @csrf @method('PATCH')
                                            <input type="hidden" name="quantity" value="{{ $item->quantity + 1 }}" />
                                            <button class="h-11 w-11 rounded-lg border border-blue-300 bg-blue-50 text-blue-700 font-bold hover:bg-blue-100 active:bg-blue-200 flex items-center justify-center transition-colors text-lg" aria-label="Increase quantity" title="Increase quantity">+</button>
                                        </form>
                                    @else
                                        <span class="text-center font-bold text-gray-700 text-sm sm:text-base px-3 py-2 bg-gray-50 rounded-lg">{{ $item->quantity }}</span>
                                    @endif
                                </div>

                                <div class="text-right sm:w-24 md:w-28 flex flex-col items-end justify-center">
                                    <div class="text-xs text-gray-500 font-medium">Subtotal</div>
                                    <div class="font-extrabold text-sm sm:text-base text-gray-900">PHP {{ number_format($price * $item->quantity, 2) }}</div>
                                    @if ($editable)
                                        <form method="POST" action="{{ route('cart.remove', $item) }}" class="mt-1.5">
                                            @csrf @method('DELETE')
                                            <button class="text-xs sm:text-sm text-red-600 hover:text-red-700 hover:underline font-medium transition-colors">Remove</button>
                                        </form>
                                    @endif
                                </div>
                            </li>
                        @endforeach
                    </ul>

                    <div class="px-4 sm:px-5 py-3 sm:py-4 border-t border-gray-100 bg-gray-50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <div class="text-xs sm:text-sm text-gray-600 font-medium">
                            {{ $items->count() }} product{{ $items->count() === 1 ? '' : 's' }} &middot;
                            {{ $items->sum('quantity') }} total item{{ $items->sum('quantity') === 1 ? '' : 's' }}
                        </div>
                        <div class="text-base sm:text-lg font-black text-gray-900 text-right">
                            Cart Total: <span class="text-orange-600">PHP {{ number_format($total, 2) }}</span>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
