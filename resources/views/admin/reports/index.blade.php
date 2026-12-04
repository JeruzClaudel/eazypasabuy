<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Session Reports</h2>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Session selector --}}
            <form method="GET">
                <div class="flex flex-wrap gap-3 items-end">
                    <div>
                        <label class="block text-xs font-semibold text-gray-500 mb-1">Select Session</label>
                        <select name="session" onchange="this.form.submit()" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                            @foreach ($sessions as $s)
                                <option value="{{ $s->id }}" @selected($selectedSession?->id === $s->id)>
                                    {{ $s->title }} &mdash; {{ ucfirst($s->status) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if ($selectedSession)
                        <div class="text-sm text-gray-500">
                            {{ $selectedSession->session_date->format('F j, Y') }}
                            &middot; Created by {{ $selectedSession->creator->username }}
                            @include('admin.sessions.partials.status-badge', ['status' => $selectedSession->status])
                        </div>
                    @endif
                </div>
            </form>

            @if (! $selectedSession)
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">No sessions found.</div>
            @else

                {{-- Top financial summary cards --}}
                <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-6 gap-4">
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-4 text-center">
                        <div class="text-xs font-semibold uppercase text-gray-400">Requested</div>
                        <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ number_format($summary['total_requested']) }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">items</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-4 text-center">
                        <div class="text-xs font-semibold uppercase text-gray-400">Purchased</div>
                        <div class="mt-1 text-2xl font-extrabold text-gray-900">{{ number_format($summary['total_purchased']) }}</div>
                        <div class="text-xs text-gray-400 mt-0.5">items</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-4 text-center">
                        <div class="text-xs font-semibold uppercase text-gray-400">Remaining</div>
                        <div class="mt-1 text-2xl font-extrabold {{ $summary['total_remaining'] > 0 ? 'text-amber-600' : 'text-gray-400' }}">
                            {{ number_format($summary['total_remaining']) }}
                        </div>
                        <div class="text-xs text-gray-400 mt-0.5">to buy</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-orange-50 shadow-sm p-4 text-center">
                        <div class="text-xs font-semibold uppercase text-orange-500">Actual Cost</div>
                        <div class="mt-1 text-xl font-extrabold text-orange-700">PHP {{ number_format($summary['actual_cost'], 2) }}</div>
                        <div class="text-xs text-orange-400 mt-0.5">purchase total</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-blue-50 shadow-sm p-4 text-center">
                        <div class="text-xs font-semibold uppercase text-blue-500">Est. Revenue</div>
                        <div class="mt-1 text-xl font-extrabold text-blue-700">PHP {{ number_format($summary['estimated_revenue'], 2) }}</div>
                        <div class="text-xs text-blue-400 mt-0.5">cart-based</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-green-50 shadow-sm p-4 text-center">
                        <div class="text-xs font-semibold uppercase text-green-600">Est. Profit</div>
                        <div class="mt-1 text-xl font-extrabold {{ $summary['estimated_profit'] >= 0 ? 'text-green-700' : 'text-red-600' }}">
                            PHP {{ number_format($summary['estimated_profit'], 2) }}
                        </div>
                        <div class="text-xs text-green-400 mt-0.5">revenue &minus; cost</div>
                    </div>
                </div>

                {{-- Status breakdown --}}
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900 mb-3">Purchase Status Breakdown</h3>
                    @php
                        $total = $summary['fully_purchased'] + $summary['partially_purchased'] + $summary['not_purchased'] + $summary['over_purchased'];
                    @endphp
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-center">
                        <div class="rounded-xl bg-green-50 p-4">
                            <div class="text-3xl font-extrabold text-green-700">{{ $summary['fully_purchased'] }}</div>
                            <div class="text-sm font-semibold text-green-600 mt-1">Fully Purchased</div>
                        </div>
                        <div class="rounded-xl bg-amber-50 p-4">
                            <div class="text-3xl font-extrabold text-amber-700">{{ $summary['partially_purchased'] }}</div>
                            <div class="text-sm font-semibold text-amber-600 mt-1">Partially Purchased</div>
                        </div>
                        <div class="rounded-xl bg-gray-100 p-4">
                            <div class="text-3xl font-extrabold text-gray-600">{{ $summary['not_purchased'] }}</div>
                            <div class="text-sm font-semibold text-gray-500 mt-1">Not Yet Purchased</div>
                        </div>
                        <div class="rounded-xl bg-red-50 p-4">
                            <div class="text-3xl font-extrabold text-red-700">{{ $summary['over_purchased'] }}</div>
                            <div class="text-sm font-semibold text-red-600 mt-1">Over Purchased</div>
                        </div>
                    </div>
                </div>

                {{-- Price snapshot note --}}
                @if (in_array($selectedSession->status, ['closed', 'archived']))
                    <div class="rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm text-blue-800">
                        <strong>Historical accuracy:</strong> This session is {{ $selectedSession->status }}.
                        All prices shown use frozen snapshots recorded when the session was closed on
                        {{ $selectedSession->snapshot_at?->format('M j, Y g:i A') ?? 'unknown date' }}.
                        Later price edits do not affect these figures.
                    </div>
                @else
                    <div class="rounded-xl border border-amber-100 bg-amber-50 px-4 py-3 text-sm text-amber-800">
                        <strong>Estimates:</strong> Revenue and profit are based on current cart quantities and prices.
                        They will update as customers modify their carts.
                    </div>
                @endif

                {{-- Per-product breakdown table --}}
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <div class="px-5 py-4 border-b border-gray-100 bg-gray-50 flex items-center justify-between">
                        <h3 class="font-bold text-gray-900">Per-Product Report</h3>
                        <span class="text-xs text-gray-400">{{ $products->count() }} products</span>
                    </div>
                    @if ($products->isEmpty())
                        <div class="p-8 text-center text-sm text-gray-400">No products in this session.</div>
                    @else
                        <div class="overflow-x-auto">
                            <table class="min-w-full divide-y divide-gray-100 text-sm">
                                <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-5 py-3 text-left font-semibold text-gray-600">Product</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">Requested</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">Purchased</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">Remaining</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">Unit Cost</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">EaZy Pasabuy Price</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">Actual Cost</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">Est. Revenue</th>
                                        <th class="px-5 py-3 text-right font-semibold text-gray-600">Est. Profit</th>
                                        <th class="px-5 py-3 text-left font-semibold text-gray-600">Status</th>
                                    </tr>
                                </thead>
                                <tbody class="divide-y divide-gray-50">
                                    @foreach ($products as $row)
                                        @php($color = \App\Http\Controllers\Admin\PurchaseController::statusColor($row->status))
                                        <tr class="hover:bg-gray-50 {{ $row->status === 'Over Purchased' ? 'bg-red-50/30' : '' }}">
                                            <td class="px-5 py-3">
                                                <div class="flex items-center gap-2">
                                                    @if ($row->product->image)
                                                        <img src="{{ asset('storage/' . $row->product->image) }}" class="h-8 w-8 rounded-lg object-cover shrink-0" alt="{{ $row->product->display_name }}" />
                                                    @endif
                                                    <div>
                                                        <div class="font-semibold text-gray-900">{{ $row->product->display_name }}</div>
                                                        @if ($row->batch_count > 0)
                                                            <div class="text-xs text-gray-400">{{ $row->batch_count }} batch{{ $row->batch_count === 1 ? '' : 'es' }}</div>
                                                        @endif
                                                    </div>
                                                </div>
                                            </td>
                                            <td class="px-5 py-3 text-right font-mono text-gray-700">{{ $row->total_requested }}</td>
                                            <td class="px-5 py-3 text-right font-mono font-bold {{ $row->total_purchased > 0 ? 'text-green-700' : 'text-gray-400' }}">{{ $row->total_purchased }}</td>
                                            <td class="px-5 py-3 text-right font-mono {{ $row->remaining < 0 ? 'text-red-600 font-bold' : ($row->remaining === 0 ? 'text-gray-400' : 'text-amber-600') }}">
                                                {{ $row->remaining < 0 ? '0 (+'.abs($row->remaining).' extra)' : $row->remaining }}
                                            </td>
                                            <td class="px-5 py-3 text-right font-mono text-gray-600">{{ number_format($row->original_price, 2) }}</td>
                                            <td class="px-5 py-3 text-right font-mono text-orange-600">{{ number_format($row->pasabuy_price, 2) }}</td>
                                            <td class="px-5 py-3 text-right font-mono font-bold text-orange-700">PHP {{ number_format($row->actual_cost, 2) }}</td>
                                            <td class="px-5 py-3 text-right font-mono text-blue-600">PHP {{ number_format($row->est_revenue, 2) }}</td>
                                            <td class="px-5 py-3 text-right font-mono font-bold {{ $row->est_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                                PHP {{ number_format($row->est_profit, 2) }}
                                            </td>
                                            <td class="px-5 py-3">
                                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $color }}">{{ $row->status }}</span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                                <tfoot class="bg-gray-50 border-t-2 border-gray-200">
                                    <tr>
                                        <td class="px-5 py-4 font-bold text-gray-700">Totals</td>
                                        <td class="px-5 py-4 text-right font-extrabold text-gray-900">{{ $summary['total_requested'] }}</td>
                                        <td class="px-5 py-4 text-right font-extrabold text-green-700">{{ $summary['total_purchased'] }}</td>
                                        <td class="px-5 py-4 text-right font-extrabold {{ $summary['total_remaining'] > 0 ? 'text-amber-600' : 'text-gray-400' }}">{{ $summary['total_remaining'] }}</td>
                                        <td colspan="2"></td>
                                        <td class="px-5 py-4 text-right font-extrabold text-orange-700">PHP {{ number_format($summary['actual_cost'], 2) }}</td>
                                        <td class="px-5 py-4 text-right font-extrabold text-blue-700">PHP {{ number_format($summary['estimated_revenue'], 2) }}</td>
                                        <td class="px-5 py-4 text-right font-extrabold {{ $summary['estimated_profit'] >= 0 ? 'text-green-700' : 'text-red-700' }}">PHP {{ number_format($summary['estimated_profit'], 2) }}</td>
                                        <td></td>
                                    </tr>
                                </tfoot>
                            </table>
                        </div>
                    @endif
                </div>

                {{-- Calculation notes --}}
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900 mb-3 text-sm uppercase tracking-wide">How These Numbers Are Calculated</h3>
                    <dl class="space-y-2 text-sm text-gray-600">
                        <div class="flex gap-3"><dt class="font-semibold text-gray-700 w-48 shrink-0">Total Requested Qty</dt><dd>Sum of each product's quantity across all customer carts for this session.</dd></div>
                        <div class="flex gap-3"><dt class="font-semibold text-gray-700 w-48 shrink-0">Total Purchased Qty</dt><dd>Sum of all purchase transaction quantities for this session.</dd></div>
                        <div class="flex gap-3"><dt class="font-semibold text-gray-700 w-48 shrink-0">Actual Purchase Cost</dt><dd>Sum of (batch quantity × original unit cost at the time of purchase). Historical records are preserved even if prices change later.</dd></div>
                        <div class="flex gap-3"><dt class="font-semibold text-gray-700 w-48 shrink-0">Est. EaZy Pasabuy Revenue</dt><dd>Sum of (customer cart quantity × EaZy Pasabuy price). Labeled as an estimate because customers have not paid yet. Excess purchased units are not counted as revenue.</dd></div>
                        <div class="flex gap-3"><dt class="font-semibold text-gray-700 w-48 shrink-0">Est. Gross Profit</dt><dd>Estimated EaZy Pasabuy Revenue minus Actual Purchase Cost. This is a gross estimate before any other expenses.</dd></div>
                    </dl>
                </div>

                {{-- Recent transactions --}}
                @if ($recentTx->isNotEmpty())
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                        <div class="px-5 py-4 border-b border-gray-100 bg-gray-50">
                            <h3 class="font-bold text-gray-900">Recent Purchase Transactions</h3>
                        </div>
                        <table class="min-w-full divide-y divide-gray-100 text-sm">
                            <thead class="bg-gray-50">
                                <tr>
                                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Product</th>
                                    <th class="px-5 py-3 text-right font-semibold text-gray-600">Qty</th>
                                    <th class="px-5 py-3 text-right font-semibold text-gray-600">Unit Cost</th>
                                    <th class="px-5 py-3 text-right font-semibold text-gray-600">Batch Cost</th>
                                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Recorded</th>
                                    <th class="px-5 py-3 text-left font-semibold text-gray-600">By</th>
                                    <th class="px-5 py-3 text-left font-semibold text-gray-600">Remarks</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-50">
                                @foreach ($recentTx as $tx)
                                    <tr class="hover:bg-gray-50">
                                        <td class="px-5 py-3 font-semibold text-gray-800">{{ $tx->product->display_name }}</td>
                                        <td class="px-5 py-3 text-right font-mono">{{ $tx->quantity_purchased }}</td>
                                        <td class="px-5 py-3 text-right font-mono text-gray-600">PHP {{ number_format((float) $tx->original_unit_cost, 2) }}</td>
                                        <td class="px-5 py-3 text-right font-bold text-orange-600">PHP {{ number_format((float) $tx->total_purchase_cost, 2) }}</td>
                                        <td class="px-5 py-3 text-gray-500">{{ $tx->purchased_at->format('M j, Y g:i A') }}</td>
                                        <td class="px-5 py-3 text-gray-600">{{ $tx->recorder->username }}</td>
                                        <td class="px-5 py-3 text-gray-500 italic">{{ $tx->remarks ?: '—' }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                        <div class="px-5 py-3 border-t border-gray-100 text-xs text-gray-400">
                            Showing last {{ $recentTx->count() }} transactions. View full history via Purchase Tracking → View History.
                        </div>
                    </div>
                @endif

            @endif
        </div>
    </div>
</x-app-layout>
