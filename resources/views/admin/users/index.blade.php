<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Customers</h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-4">

            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            <form method="GET" class="flex gap-2">
                <input type="text" name="search" value="{{ $search }}" placeholder="Search username or Facebook name..."
                    class="flex-1 max-w-md rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm" />
                <button class="rounded-lg bg-gray-800 px-4 py-2 text-sm font-bold text-white hover:bg-gray-700">Search</button>
            </form>

            <div class="text-sm text-gray-500">{{ $customers->total() }} customer{{ $customers->total() === 1 ? '' : 's' }} registered</div>

            <div class="overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm">
                <table class="min-w-full divide-y divide-gray-100 text-sm">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-5 py-3 text-left font-semibold text-gray-600">Username</th>
                            <th class="px-5 py-3 text-left font-semibold text-gray-600">Complete Facebook Name</th>
                            <th class="px-5 py-3 text-right font-semibold text-gray-600">Sessions Shopped</th>
                            <th class="px-5 py-3 text-right font-semibold text-gray-600">Total Items Requested</th>
                            <th class="px-5 py-3 text-left font-semibold text-gray-600">Registered</th>
                            <th class="px-5 py-3"></th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-50">
                        @forelse ($customers as $customer)
                            <tr class="hover:bg-gray-50">
                                <td class="px-5 py-3 font-semibold text-gray-900">{{ $customer->username }}</td>
                                <td class="px-5 py-3 text-gray-700">{{ $customer->facebook_name }}</td>
                                <td class="px-5 py-3 text-right text-gray-600">{{ $customer->carts_count }}</td>
                                <td class="px-5 py-3 text-right">
                                    @if ($cartItemCounts->has($customer->id))
                                        <span class="rounded-full bg-blue-100 text-blue-700 px-2.5 py-1 text-xs font-bold">
                                            {{ $cartItemCounts->get($customer->id)->total_items }}
                                        </span>
                                    @else
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </td>
                                <td class="px-5 py-3 text-gray-500 text-xs">{{ $customer->created_at->format('M j, Y') }}</td>
                                <td class="px-5 py-3 text-right">
                                    <div class="flex items-center gap-2 justify-end">
                                        <a href="{{ route('admin.users.edit-password', $customer) }}" class="rounded-lg bg-orange-50 px-3 py-1.5 text-xs font-bold text-orange-700 hover:bg-orange-100 transition-colors">
                                            Reset Password
                                        </a>
                                        <a href="{{ route('admin.carts.show', [$customer, 'session' => request('session')]) }}" class="rounded-lg bg-blue-50 px-3 py-1.5 text-xs font-bold text-blue-700 hover:bg-blue-100">
                                            View Cart
                                        </a>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-5 py-10 text-center text-gray-400">No customers found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <div class="mt-4">{{ $customers->links() }}</div>
        </div>
    </div>
</x-app-layout>
