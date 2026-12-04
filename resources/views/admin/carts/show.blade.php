<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('admin.carts.index', ['session' => $selectedSession?->id]) }}" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
                    </a>
                    <h2 class="font-semibold text-xl text-gray-800 leading-tight">{{ $customer->facebook_name }}'s Cart</h2>
                </div>
                <p class="text-sm text-gray-500 mt-0.5 ml-7">
                    @username: {{ $customer->username }}
                    @if ($selectedSession)
                        &middot; {{ $selectedSession->title }}
                    @endif
                </p>
            </div>

            @if ($selectedSession)
                <div class="ms-7">
                    <form method="GET">
                        <select name="session" onchange="this.form.submit()" class="rounded-lg border-gray-300 text-sm focus:border-blue-500 focus:ring-blue-500">
                            @foreach ($sessions as $s)
                                <option value="{{ $s->id }}" @selected($selectedSession->id === $s->id)>
                                    {{ $s->title }} ({{ ucfirst($s->status) }})
                                </option>
                            @endforeach
                        </select>
                    </form>
                </div>
            @endif
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (! $selectedSession || ! $cart || $items->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    @if (! $selectedSession)
                        No session selected.
                    @else
                        {{ $customer->facebook_name }} has no items in their cart for <strong>{{ $selectedSession->title }}</strong>.
                    @endif
                </div>
            @else
                {{-- Session & lock status --}}
                <div class="flex items-center gap-2">
                    @include('admin.sessions.partials.status-badge', ['status' => $selectedSession->status])
                    <span class="text-sm text-gray-500">{{ $selectedSession->session_date->format('F j, Y') }}</span>
                </div>

                {{-- Cart items table --}}
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                        <div class="font-bold text-gray-900">{{ $customer->username }}</div>
                        <div class="text-sm text-gray-500">{{ $customer->facebook_name }}</div>
                    </div>

                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Product</th>
                                <th class="px-5 py-3 text-right font-semibold text-gray-600">Pasabuy Price</th>
                                <th class="px-5 py-3 text-right font-semibold text-gray-600">Qty</th>
                                <th class="px-5 py-3 text-right font-semibold text-gray-600">Subtotal</th>
                                <th class="px-5 py-3 text-right font-semibold text-gray-600">Last Updated</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($items as $item)
                                @php($price = (float) $item->product->pasabuy_price)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3">
                                        <div class="flex items-center gap-3">
                                            <div class="h-10 w-10 shrink-0 rounded-lg bg-gray-100 overflow-hidden">
                                                @if ($item->product->image)
                                                    <img src="{{ asset('storage/' . $item->product->image) }}" class="h-full w-full object-cover" alt="{{ $item->product->display_name }}" />
                                                @endif
                                            </div>
                                            <span class="font-semibold text-gray-900">{{ $item->product->display_name }}</span>
                                        </div>
                                    </td>
                                    <td class="px-5 py-3 text-right font-mono text-orange-600">PHP {{ number_format($price, 2) }}</td>
                                    <td class="px-5 py-3 text-right font-bold text-gray-800">{{ $item->quantity }}</td>
                                    <td class="px-5 py-3 text-right font-bold text-gray-900">PHP {{ number_format($price * $item->quantity, 2) }}</td>
                                    <td class="px-5 py-3 text-right text-xs text-gray-400">{{ $item->updated_at->format('M j, Y g:i A') }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t border-gray-200">
                            <tr>
                                <td colspan="2" class="px-5 py-4 text-sm text-gray-500">
                                    {{ $items->count() }} product{{ $items->count() === 1 ? '' : 's' }} &middot;
                                    {{ $items->sum('quantity') }} total item{{ $items->sum('quantity') === 1 ? '' : 's' }}
                                </td>
                                <td colspan="3" class="px-5 py-4 text-right">
                                    <span class="text-sm text-gray-500">Customer Cart Total</span>
                                    <span class="ms-3 text-xl font-extrabold text-orange-600">PHP {{ number_format($total, 2) }}</span>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                {{-- Note: no original price is shown here (admin cart monitoring is for logistics, not financial review) --}}
                <p class="text-xs text-gray-400">Cart records are read-only here. Original prices are excluded from this view. See Reports for financial summaries.</p>
            @endif
        </div>
    </div>
</x-app-layout>
