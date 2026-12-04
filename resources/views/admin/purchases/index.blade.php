<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between flex-wrap gap-3">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">Purchase Tracking</h2>
            <button onclick="window.location.reload()" class="inline-flex items-center gap-1.5 rounded-lg bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-200">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0 3.181 3.183a8.25 8.25 0 0 0 13.803-3.7M4.031 9.865a8.25 8.25 0 0 1 13.803-3.7l3.181 3.182m0-4.991v4.99" /></svg>
                Refresh
            </button>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Flash --}}
            @if (session('success'))
                <div class="rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">{{ session('success') }}</div>
            @endif

            @if ($errors->any())
                <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    @foreach ($errors->all() as $e)<p>{{ $e }}</p>@endforeach
                </div>
            @endif

            {{-- Over-purchase confirmation --}}
            @if (session('over_purchase_warning') && $selectedSession)
                @php
                    $w = session('over_purchase_warning');
                    $wProduct = $selectedSession->products()->find($w['product_id']);
                @endphp
                @if ($wProduct)
                    <div class="rounded-2xl border-2 border-red-400 bg-red-50 p-5 space-y-3">
                        <div class="flex items-center gap-2 font-bold text-red-700">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z" /></svg>
                            Over-Purchase Warning: {{ $wProduct->display_name }}
                        </div>
                        <dl class="grid grid-cols-2 sm:grid-cols-4 gap-3 text-sm">
                            <div class="rounded-lg bg-white px-3 py-2"><dt class="text-xs text-gray-400">Requested</dt><dd class="font-bold">{{ $w['total_requested'] }}</dd></div>
                            <div class="rounded-lg bg-white px-3 py-2"><dt class="text-xs text-gray-400">Already Purchased</dt><dd class="font-bold">{{ $w['already_purchased'] }}</dd></div>
                            <div class="rounded-lg bg-white px-3 py-2"><dt class="text-xs text-gray-400">Remaining</dt><dd class="font-bold text-amber-600">{{ $w['remaining'] }}</dd></div>
                            <div class="rounded-lg bg-white px-3 py-2"><dt class="text-xs text-gray-400">You Entered</dt><dd class="font-bold text-red-600">{{ $w['qty'] }}</dd></div>
                        </dl>
                        <p class="text-sm text-red-700">Recording <strong>{{ $w['qty'] }}</strong> pcs will exceed the requested quantity by <strong>{{ $w['qty'] - $w['remaining'] }}</strong> pcs.</p>
                        <form method="POST" action="{{ route('admin.purchases.store', [$selectedSession, $wProduct]) }}" class="flex items-center gap-3">
                            @csrf
                            <input type="hidden" name="quantity_purchased" value="{{ $w['qty'] }}" />
                            <input type="hidden" name="confirmed_over_purchase" value="1" />
                            @if (old('remarks'))
                                <input type="hidden" name="remarks" value="{{ old('remarks') }}" />
                            @endif
                            <button type="submit" class="rounded-lg bg-red-600 px-5 py-2 text-sm font-bold text-white hover:bg-red-500">Yes, Record {{ $w['qty'] }} pcs Anyway</button>
                            <a href="{{ route('admin.purchases.index', ['session' => $selectedSession->id]) }}" class="rounded-lg bg-gray-100 px-5 py-2 text-sm font-bold text-gray-700 hover:bg-gray-200">Cancel</a>
                        </form>
                    </div>
                @endif
            @endif

            {{-- Session selector --}}
            <form method="GET">
                <select name="session" onchange="this.form.submit()" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}" @selected($selectedSession?->id === $s->id)>{{ $s->title }} &mdash; {{ ucfirst($s->status) }}</option>
                    @endforeach
                </select>
            </form>

            @if (! $selectedSession)
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">No sessions exist. Create a session first.</div>

            @elseif ($rows->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">No products in this session yet.</div>

            @else
                {{-- Summary cards --}}
                @php
                    $sumRequested = $rows->sum('total_requested');
                    $sumPurchased = $rows->sum('total_purchased');
                    $sumCost      = $rows->sum('total_cost');
                    $countFull    = $rows->where('status', 'Fully Purchased')->count();
                    $countPartial = $rows->where('status', 'Partially Purchased')->count();
                    $countNone    = $rows->where('status', 'Not Yet Purchased')->count();
                    $countOver    = $rows->where('status', 'Over Purchased')->count();
                @endphp

                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-gray-400">Total Requested</div>
                        <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($sumRequested) }}</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-gray-400">Total Purchased</div>
                        <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($sumPurchased) }}</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-orange-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-orange-500">Actual Purchase Cost</div>
                        <div class="mt-2 text-2xl font-extrabold text-orange-700">PHP {{ number_format($sumCost, 2) }}</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-gray-400">Status Breakdown</div>
                        <div class="mt-2 flex flex-wrap gap-1 text-xs font-bold">
                            @if ($countFull)    <span class="rounded-full bg-green-100 text-green-700 px-2 py-1">{{ $countFull }} Fully</span> @endif
                            @if ($countPartial) <span class="rounded-full bg-amber-100 text-amber-700 px-2 py-1">{{ $countPartial }} Partial</span> @endif
                            @if ($countNone)    <span class="rounded-full bg-gray-100 text-gray-600 px-2 py-1">{{ $countNone }} None</span> @endif
                            @if ($countOver)    <span class="rounded-full bg-red-100 text-red-700 px-2 py-1">{{ $countOver }} Over</span> @endif
                        </div>
                    </div>
                </div>

                {{-- Product rows --}}
                <div class="space-y-4">
                    @foreach ($rows as $row)
                        @php
                            $product = $row->product;
                            $statusColor = \App\Http\Controllers\Admin\PurchaseController::statusColor($row->status);
                            $isOver = $row->status === 'Over Purchased';
                            $excess = max(0, $row->total_purchased - $row->total_requested);
                        @endphp

                        <div class="rounded-2xl border {{ $isOver ? 'border-red-200' : 'border-gray-100' }} bg-white shadow-sm overflow-hidden">
                            {{-- Header --}}
                            <div class="px-5 py-4 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 border-b border-gray-100 bg-gray-50/50">
                                <div class="flex items-center gap-3">
                                    <div class="h-12 w-12 shrink-0 rounded-xl bg-gray-100 overflow-hidden">
                                        @if ($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->display_name }}" class="h-full w-full object-cover" />
                                        @endif
                                    </div>
                                    <div>
                                        <div class="font-bold text-gray-900">{{ $product->display_name }}</div>
                                        <div class="flex flex-wrap items-center gap-2 mt-1">
                                            <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $statusColor }}">{{ $row->status }}</span>
                                            @if ($isOver)
                                                <span class="text-xs text-red-600 font-semibold">+{{ $excess }} over</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <a href="{{ route('admin.purchases.history', [$selectedSession, $product]) }}"
                                    class="rounded-lg bg-gray-100 px-3 py-1.5 text-xs font-bold text-gray-700 hover:bg-gray-200 self-start sm:self-auto">
                                    View History
                                </a>
                            </div>

                            {{-- Stats --}}
                            <div class="grid grid-cols-2 sm:grid-cols-5 divide-x divide-gray-100 border-b border-gray-100">
                                <div class="px-4 py-3 text-center">
                                    <div class="text-xs text-gray-400">Requested</div>
                                    <div class="text-lg font-extrabold text-gray-900">{{ $row->total_requested }}</div>
                                </div>
                                <div class="px-4 py-3 text-center">
                                    <div class="text-xs text-gray-400">Purchased</div>
                                    <div class="text-lg font-extrabold {{ $row->total_purchased > 0 ? 'text-green-700' : 'text-gray-400' }}">{{ $row->total_purchased }}</div>
                                </div>
                                <div class="px-4 py-3 text-center">
                                    <div class="text-xs text-gray-400">Remaining</div>
                                    <div class="text-lg font-extrabold {{ $row->remaining < 0 ? 'text-red-600' : ($row->remaining === 0 ? 'text-gray-400' : 'text-amber-600') }}">
                                        {{ $row->remaining < 0 ? '0 (+'.abs($row->remaining).' extra)' : $row->remaining }}
                                    </div>
                                </div>
                                <div class="px-4 py-3 text-center">
                                    <div class="text-xs text-gray-400">Unit Cost (admin)</div>
                                    <div class="text-sm font-bold text-gray-700">PHP {{ number_format((float) $product->original_price, 2) }}</div>
                                </div>
                                <div class="px-4 py-3 text-center">
                                    <div class="text-xs text-gray-400">Total Cost So Far</div>
                                    <div class="text-sm font-bold text-orange-600">PHP {{ number_format($row->total_cost, 2) }}</div>
                                </div>
                            </div>

                            {{-- Mark as Purchased form --}}
                            <div x-data="{ open: false }" class="px-5 py-4">
                                @if ($row->status === 'Fully Purchased')
                                    <p class="text-sm text-green-600 font-semibold">
                                        ✓ All {{ $row->total_requested }} pcs purchased.
                                        <button type="button" @click="open = !open" class="ms-2 text-xs text-gray-500 underline hover:text-gray-700">Record additional batch</button>
                                    </p>
                                @elseif ($row->status === 'Over Purchased')
                                    <p class="text-sm text-red-600 font-semibold">
                                        ⚠ Over-purchased by {{ $excess }} pcs.
                                        <button type="button" @click="open = !open" class="ms-2 text-xs text-gray-500 underline hover:text-gray-700">Record another batch</button>
                                    </p>
                                @else
                                    <button type="button" @click="open = !open" class="inline-flex items-center gap-2 rounded-lg bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" /></svg>
                                        Mark as Purchased
                                    </button>
                                @endif

                                <div x-show="open" x-transition class="mt-4">
                                    <form method="POST" action="{{ route('admin.purchases.store', [$selectedSession, $product]) }}"
                                        class="rounded-xl border border-blue-100 bg-blue-50/40 p-4 space-y-4">
                                        @csrf
                                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-3 text-sm">
                                            <div class="rounded-lg bg-white px-3 py-2">
                                                <div class="text-xs text-gray-400">Total Requested</div>
                                                <div class="font-bold text-gray-800">{{ $row->total_requested }} pcs</div>
                                            </div>
                                            <div class="rounded-lg bg-white px-3 py-2">
                                                <div class="text-xs text-gray-400">Previously Purchased</div>
                                                <div class="font-bold text-gray-800">{{ $row->total_purchased }} pcs</div>
                                            </div>
                                            <div class="rounded-lg bg-white px-3 py-2">
                                                <div class="text-xs text-gray-400">Remaining</div>
                                                <div class="font-bold text-amber-600">{{ max(0, $row->remaining) }} pcs</div>
                                            </div>
                                        </div>
                                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700">Quantity Purchased in This Batch <span class="text-red-500">*</span></label>
                                                <input type="number" name="quantity_purchased" min="1"
                                                    value="{{ old('quantity_purchased', max(1, $row->remaining)) }}"
                                                    class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm" required />
                                            </div>
                                            <div>
                                                <label class="block text-sm font-semibold text-gray-700">Unit Cost (auto)</label>
                                                <div class="mt-1 flex items-center gap-2 rounded-lg border border-gray-200 bg-gray-50 px-3 py-2 text-sm text-gray-700">
                                                    PHP {{ number_format((float) $product->original_price, 2) }} <span class="text-xs text-gray-400">(auto-applied)</span>
                                                </div>
                                            </div>
                                        </div>
                                        <div>
                                            <label class="block text-sm font-semibold text-gray-700">Remarks (optional)</label>
                                            <input type="text" name="remarks" value="{{ old('remarks') }}"
                                                class="mt-1 block w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm"
                                                placeholder="e.g. Second batch, store was out of stock initially" />
                                        </div>
                                        <div class="flex items-center gap-3">
                                            <button type="submit" class="rounded-lg bg-blue-600 px-5 py-2 text-sm font-bold text-white hover:bg-blue-500">Save Purchase Batch</button>
                                            <button type="button" @click="open = false" class="rounded-lg bg-gray-100 px-4 py-2 text-sm font-bold text-gray-700 hover:bg-gray-200">Cancel</button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
