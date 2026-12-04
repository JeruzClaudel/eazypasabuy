<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.purchases.index', ['session' => $session->id]) }}" class="text-gray-400 hover:text-gray-600">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Purchase History</h2>
                <p class="text-sm text-gray-500 mt-0.5">
                    {{ $product->display_name }} &middot; {{ $session->title }} &middot; {{ $session->session_date->format('F j, Y') }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Product summary card --}}
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5 flex flex-col sm:flex-row sm:items-center gap-4">
                <div class="h-16 w-16 shrink-0 rounded-xl bg-gray-100 overflow-hidden">
                    @if ($product->image)
                        <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->display_name }}" class="h-full w-full object-cover" />
                    @endif
                </div>
                <div class="flex-1">
                    <div class="font-bold text-gray-900 text-lg">{{ $product->display_name }}</div>
                    <div class="text-sm text-gray-500 mt-0.5">{{ $session->title }}</div>
                    <div class="mt-2">
                        @php($color = \App\Http\Controllers\Admin\PurchaseController::statusColor($status))
                        <span class="inline-flex rounded-full px-3 py-1 text-xs font-bold {{ $color }}">{{ $status }}</span>
                    </div>
                </div>
                <div class="grid grid-cols-3 gap-4 text-center sm:text-right">
                    <div>
                        <div class="text-xs text-gray-400">Requested</div>
                        <div class="text-2xl font-extrabold text-gray-800">{{ $totalRequested }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">Purchased</div>
                        <div class="text-2xl font-extrabold {{ $totalPurchased >= $totalRequested && $totalPurchased > 0 ? 'text-green-600' : 'text-blue-600' }}">{{ $totalPurchased }}</div>
                    </div>
                    <div>
                        <div class="text-xs text-gray-400">Remaining</div>
                        <div class="text-2xl font-extrabold {{ $remaining < 0 ? 'text-red-500' : ($remaining === 0 ? 'text-gray-400' : 'text-amber-600') }}">
                            {{ $remaining < 0 ? 0 : $remaining }}
                            @if ($remaining < 0)
                                <span class="text-sm font-normal text-red-500">(+{{ abs($remaining) }} over)</span>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            {{-- Transaction history table --}}
            @if ($transactions->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No purchase transactions recorded yet for this product.
                    <div class="mt-3">
                        <a href="{{ route('admin.purchases.index', ['session' => $session->id]) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-500">
                            Record First Purchase
                        </a>
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">
                            {{ $transactions->count() }} Purchase Batch{{ $transactions->count() === 1 ? '' : 'es' }}
                        </h3>
                        <div class="text-sm font-semibold text-orange-600">
                            Total Cost: PHP {{ number_format($transactions->sum('total_purchase_cost'), 2) }}
                        </div>
                    </div>

                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Batch #</th>
                                <th class="px-5 py-3 text-right font-semibold text-gray-600">Qty</th>
                                <th class="px-5 py-3 text-right font-semibold text-gray-600">Unit Cost</th>
                                <th class="px-5 py-3 text-right font-semibold text-gray-600">Batch Cost</th>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Date & Time</th>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Recorded By</th>
                                <th class="px-5 py-3 text-left font-semibold text-gray-600">Remarks</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($transactions as $i => $tx)
                                <tr class="hover:bg-gray-50">
                                    <td class="px-5 py-3 font-mono text-gray-500">#{{ $transactions->count() - $i }}</td>
                                    <td class="px-5 py-3 text-right font-bold text-gray-800">{{ $tx->quantity_purchased }}</td>
                                    <td class="px-5 py-3 text-right font-mono text-gray-600">PHP {{ number_format((float) $tx->original_unit_cost, 2) }}</td>
                                    <td class="px-5 py-3 text-right font-bold text-orange-600">PHP {{ number_format((float) $tx->total_purchase_cost, 2) }}</td>
                                    <td class="px-5 py-3 text-gray-600">{{ $tx->purchased_at->format('M j, Y g:i A') }}</td>
                                    <td class="px-5 py-3 text-gray-600">{{ $tx->recorder->username }}</td>
                                    <td class="px-5 py-3 text-gray-500 italic">{{ $tx->remarks ?: '—' }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50 border-t border-gray-200">
                            <tr>
                                <td class="px-5 py-4 font-bold text-gray-700">Total</td>
                                <td class="px-5 py-4 text-right font-extrabold text-gray-900">{{ $transactions->sum('quantity_purchased') }}</td>
                                <td></td>
                                <td class="px-5 py-4 text-right font-extrabold text-orange-700">PHP {{ number_format($transactions->sum('total_purchase_cost'), 2) }}</td>
                                <td colspan="3"></td>
                            </tr>
                        </tfoot>
                    </table>
                </div>

                <p class="text-xs text-gray-400">
                    Each batch is a permanent transaction. Totals shown here use the unit cost recorded at the time of purchase — historical accuracy is preserved even if original prices are later edited.
                </p>
            @endif

            {{-- Record another batch button --}}
            <div class="flex items-center gap-3">
                <a href="{{ route('admin.purchases.index', ['session' => $session->id]) }}" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-500">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                    Record Another Batch
                </a>
                <a href="{{ route('admin.sessions.show', $session) }}" class="rounded-lg bg-gray-100 px-5 py-2.5 text-sm font-bold text-gray-700 hover:bg-gray-200">
                    Session Details
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
