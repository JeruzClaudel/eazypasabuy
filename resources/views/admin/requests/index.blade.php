<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Item Requests</h2>
                <p class="mt-0.5 text-sm text-gray-500">Review and approve customer item requests</p>
            </div>
            <div class="text-xs font-semibold text-blue-600 bg-blue-50 rounded-full px-3 py-1">
                {{ $totals['pending'] }} pending
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-6">

            {{-- Session selector --}}
            <form method="GET" class="flex flex-col sm:flex-row gap-2">
                <select name="session" onchange="this.form.submit()" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    @foreach ($sessions as $s)
                        <option value="{{ $s->id }}" @selected($selectedSession?->id === $s->id)>
                            {{ $s->title }} &mdash; {{ ucfirst($s->status) }}
                        </option>
                    @endforeach
                </select>
                <select name="status" onchange="this.form.submit()" class="rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500 text-sm">
                    <option value="">All Statuses</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pending</option>
                    <option value="approved" @selected(request('status') === 'approved')>Approved</option>
                    <option value="dismissed" @selected(request('status') === 'dismissed')>Dismissed</option>
                </select>
            </form>

            @if (! $selectedSession)
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No sessions exist yet.
                </div>
            @elseif ($requests->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center text-gray-500">
                    No requests found.
                </div>
            @else

                {{-- Summary cards --}}
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div class="rounded-2xl border border-yellow-100 bg-yellow-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-yellow-600">Pending Review</div>
                        <div class="mt-2 text-3xl font-extrabold text-yellow-700">{{ $totals['pending'] }}</div>
                    </div>
                    <div class="rounded-2xl border border-green-100 bg-green-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-green-600">Approved</div>
                        <div class="mt-2 text-3xl font-extrabold text-green-700">{{ $totals['approved'] }}</div>
                    </div>
                    <div class="rounded-2xl border border-gray-100 bg-gray-50 shadow-sm p-5">
                        <div class="text-xs font-semibold uppercase text-gray-600">Dismissed</div>
                        <div class="mt-2 text-3xl font-extrabold text-gray-700">{{ $totals['dismissed'] }}</div>
                    </div>
                </div>

                {{-- Requests list --}}
                <div class="space-y-4">
                    @foreach ($requests as $req)
                        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                            <div class="p-5">
                                <div class="flex items-start justify-between gap-4">
                                    {{-- Left: photo + customer info --}}
                                    <div class="flex gap-4 flex-1 min-w-0">
                                        @if ($req->photo)
                                            <div class="h-16 w-16 shrink-0 rounded-lg bg-gray-100 overflow-hidden">
                                                <img src="{{ asset('storage/' . $req->photo) }}" alt="{{ $req->item_name }}" class="h-full w-full object-cover"/>
                                            </div>
                                        @else
                                            <div class="h-16 w-16 shrink-0 rounded-lg bg-gray-100 flex items-center justify-center">
                                                <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-6-6 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159M9 11.25h.008v.008H9V11.25zm4 0h.008v.008h-.008V11.25zm4 0h.008v.008h-.008V11.25z"/>
                                                </svg>
                                            </div>
                                        @endif
                                        <div class="flex-1 min-w-0">
                                            <div class="font-bold text-gray-900 truncate">{{ $req->item_name }}</div>
                                            <div class="text-sm text-gray-600 truncate">by {{ $req->user->username }} ({{ $req->user->facebook_name }})</div>
                                            @if ($req->description)
                                                <p class="text-xs text-gray-500 mt-1 line-clamp-2">{{ $req->description }}</p>
                                            @endif
                                            <div class="mt-2 flex items-center gap-3 text-xs font-semibold text-gray-500">
                                                <span class="rounded-full bg-blue-100 text-blue-700 px-2.5 py-0.5">Qty: {{ $req->quantity }}</span>
                                                <span>{{ $req->created_at->format('M j, Y g:i A') }}</span>
                                            </div>
                                        </div>
                                    </div>

                                    {{-- Right: status badge + action button --}}
                                    <div class="shrink-0 text-right">
                                        @if ($req->isPending())
                                            <span class="inline-block rounded-full bg-yellow-100 text-yellow-700 px-3 py-1 text-xs font-bold mb-3">Pending</span>
                                        @elseif ($req->isApproved())
                                            <span class="inline-block rounded-full bg-green-100 text-green-700 px-3 py-1 text-xs font-bold mb-3">Approved</span>
                                            <div class="text-xs text-gray-500 mt-1">by {{ $req->reviewer->username }}</div>
                                        @else
                                            <span class="inline-block rounded-full bg-gray-100 text-gray-700 px-3 py-1 text-xs font-bold mb-3">Dismissed</span>
                                        @endif
                                        <a href="{{ route('admin.requests.show', $req) }}"
                                            class="block mt-3 rounded-lg bg-blue-600 px-3 py-1.5 text-xs font-bold text-white hover:bg-blue-500 text-center transition-colors">
                                            Review
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
