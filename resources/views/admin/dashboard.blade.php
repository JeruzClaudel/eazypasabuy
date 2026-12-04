<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Admin Dashboard
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">
            <!-- Session Status -->
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <div>
                    <div class="text-xs font-bold uppercase tracking-wide text-gray-400">Current Active Session</div>
                    @if ($session)
                        <div class="mt-1 text-lg font-extrabold text-gray-900">
                            <a href="{{ route('admin.sessions.show', $session) }}" class="hover:text-blue-600">{{ $session->title }}</a>
                        </div>
                        <div class="text-sm text-gray-500">Session date: {{ $session->session_date->format('F j, Y') }}</div>
                    @else
                        <div class="mt-1 text-lg font-bold text-gray-500">No active session</div>
                        <div class="text-sm text-gray-400">Activate a session to allow customers to start adding items to their carts.</div>
                        <a href="{{ route('admin.sessions.create') }}" class="mt-2 inline-flex items-center rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500">Create a session</a>
                    @endif
                </div>
                @if ($session)
                    <div class="flex items-center gap-2 self-start sm:self-center">
                        <a href="{{ route('admin.carts.index') }}" class="rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500">View Cart Monitoring</a>
                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold uppercase">
                            <span class="h-1.5 w-1.5 rounded-full bg-green-500 animate-pulse"></span> Active
                        </span>
                    </div>
                @endif
            </div>

            <!-- Summary Cards -->
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Registered Customers</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($totalCustomers) }}</div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Products in Active Session</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($productsInSession) }}</div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Customers with Cart Items</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($customersWithCartItems) }}</div>
                </div>
                <a href="{{ route('admin.requests.index') }}" class="rounded-2xl border border-yellow-100 bg-yellow-50 shadow-sm p-5 hover:shadow-md transition-shadow cursor-pointer">
                    <div class="text-xs font-semibold uppercase text-yellow-600">Pending Item Requests</div>
                    <div class="mt-2 text-3xl font-extrabold text-yellow-700">{{ number_format($pendingRequests) }}</div>
                    <div class="text-xs text-yellow-600 mt-2 font-semibold">Review now →</div>
                </a>
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-gray-400">Total Requested Qty</div>
                    <div class="mt-2 text-3xl font-extrabold text-gray-900">{{ number_format($totalRequestedQty) }}</div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-blue-50 shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-blue-500">Est. EaZy Pasabuy Sales (cart-based)</div>
                    <div class="mt-2 text-3xl font-extrabold text-blue-700">PHP {{ number_format($estimatedSales, 2) }}</div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-orange-50 shadow-sm p-5">
                    <div class="text-xs font-semibold uppercase text-orange-500">Actual Purchase Cost</div>
                    <div class="mt-2 text-3xl font-extrabold text-orange-700">PHP {{ number_format($actualPurchaseCost, 2) }}</div>
                </div>
                <div class="rounded-2xl border border-gray-100 bg-green-50 shadow-sm p-5 col-span-2 md:col-span-2">
                    <div class="text-xs font-semibold uppercase text-green-600">Est. Gross Profit</div>
                    <div class="mt-2 text-3xl font-extrabold text-green-700">PHP {{ number_format($estimatedGrossProfit, 2) }}</div>
                </div>
            </div>

            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Recent Cart Activity -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Recent Cart Activity</h3>
                    @if ($recentCarts->isEmpty())
                        <p class="mt-3 text-sm text-gray-400">No cart activity yet.</p>
                    @else
                        <ul class="mt-3 divide-y divide-gray-100">
                            @foreach ($recentCarts as $item)
                                <li class="py-2 flex items-center justify-between gap-2 text-sm">
                                    <div class="min-w-0">
                                        <span class="font-semibold text-gray-800">{{ $item->cart->user->facebook_name }}</span>
                                        <span class="text-gray-400">added</span>
                                        <span class="text-gray-700">{{ $item->product->display_name }}</span>
                                        <span class="text-gray-400">&times;{{ $item->quantity }}</span>
                                        <div class="text-xs text-gray-400">{{ $item->updated_at->diffForHumans() }}</div>
                                    </div>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Top Requested Products -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Highest Requested Products</h3>
                    @if ($topProducts->isEmpty())
                        <p class="mt-3 text-sm text-gray-400">No requests yet.</p>
                    @else
                        <ul class="mt-3 space-y-2">
                            @foreach ($topProducts as $tp)
                                <li class="flex items-center gap-3">
                                    <span class="flex-1 text-sm text-gray-800">{{ $tp->product_name }}</span>
                                    <span class="rounded-full bg-blue-100 text-blue-700 text-xs font-bold px-2.5 py-1">{{ $tp->total_qty }} pcs</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Purchase Tracking Summary -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Purchase Tracking Summary</h3>
                    @if ($recentPurchases->isEmpty())
                        <p class="mt-3 text-sm text-gray-400">No purchases recorded yet.</p>
                    @else
                        <ul class="mt-3 divide-y divide-gray-100">
                            @foreach ($recentPurchases as $purchase)
                                <li class="py-2 flex items-center justify-between text-sm">
                                    <div>
                                        <span class="font-semibold text-gray-800">{{ $purchase->product->display_name }}</span>
                                        <span class="text-gray-400">&times;{{ $purchase->quantity_purchased }}</span>
                                        <div class="text-xs text-gray-400">by {{ $purchase->recorder->username }} &middot; {{ $purchase->purchased_at->format('M j, g:i A') }}</div>
                                    </div>
                                    <span class="font-bold text-orange-600">PHP {{ number_format((float) $purchase->total_purchase_cost, 2) }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>

                <!-- Session Status & Dates -->
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-5">
                    <h3 class="font-bold text-gray-900">Session Status</h3>
                    @if ($session)
                        <dl class="mt-3 space-y-2 text-sm">
                            <div class="flex justify-between"><dt class="text-gray-500">Title</dt><dd class="font-semibold text-gray-800">{{ $session->title }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Status</dt><dd class="font-semibold text-green-600 capitalize">{{ $session->status }}</dd></div>
                            <div class="flex justify-between"><dt class="text-gray-500">Session Date</dt><dd class="font-semibold text-gray-800">{{ $session->session_date->format('F j, Y') }}</dd></div>
                            @if ($session->start_datetime)
                                <div class="flex justify-between"><dt class="text-gray-500">Starts</dt><dd class="font-semibold text-gray-800">{{ $session->start_datetime->format('M j, Y g:i A') }}</dd></div>
                            @endif
                            @if ($session->end_datetime)
                                <div class="flex justify-between"><dt class="text-gray-500">Ends</dt><dd class="font-semibold text-gray-800">{{ $session->end_datetime->format('M j, Y g:i A') }}</dd></div>
                            @endif
                        </dl>
                    @else
                        <p class="mt-3 text-sm text-gray-400">No session is currently active.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
