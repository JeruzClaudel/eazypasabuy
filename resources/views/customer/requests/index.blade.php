<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Item Requests</h2>
                <p class="text-sm text-gray-500 mt-0.5">Track and manage your requests</p>
            </div>
            <a href="{{ route('customer.requests.create') }}" class="inline-flex items-center gap-1.5 rounded-lg bg-orange-600 px-4 py-2 text-sm font-bold text-white hover:bg-orange-500 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                New Request
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($requests->isEmpty())
                <div class="rounded-2xl border border-dashed border-gray-300 bg-white p-12 text-center">
                    <svg class="h-12 w-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12h3.75M9 15h3.75M9 18h3.75m3 .75H18a2.25 2.25 0 0 0 2.25-2.25V6.108c0-1.135-.845-2.098-1.976-2.192a48.424 48.424 0 0 0-1.123-.08m-5.801 0c-.566.034-1.08.16-1.556.309m-1.653-.697a48.485 48.485 0 0 0-3.102 2.553c-.635.459-1.007 1.172-1.007 1.972v6.902c0 .771.277 1.49.74 2.054a48.509 48.509 0 0 0 3.423-3.828c.946-1.312 1.74-2.796 2.502-4.306m2.504-9.896a48.485 48.485 0 0 1 3.102 2.553c.635.459 1.007 1.172 1.007 1.972v6.902a3.75 3.75 0 0 1-.740 2.054m-5.238-.095A3.75 3.75 0 0 0 9 18.75V3.75m9.75 0A3.75 3.75 0 0 0 15 0H9a3.75 3.75 0 0 0-3.75 3.75m19.5 0v18.75c0 1.035-.84 1.875-1.875 1.875H3.75c-1.035 0-1.875-.84-1.875-1.875V3.75m19.5 0h-18"/></svg>
                    <h3 class="text-lg font-semibold text-gray-900">No requests yet</h3>
                    <p class="text-sm text-gray-500 mt-2">Create your first item request to get started</p>
                    <a href="{{ route('customer.requests.create') }}" class="mt-4 inline-flex items-center gap-1.5 rounded-lg bg-orange-600 px-4 py-2 text-sm font-bold text-white hover:bg-orange-500 transition-colors">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Create Request
                    </a>
                </div>
            @else
                <div class="space-y-4">
                    @foreach ($requests as $request)
                        <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden hover:shadow-md transition-shadow">
                            <div class="p-5">
                                <div class="grid grid-cols-1 sm:grid-cols-4 gap-4 items-start">
                                    {{-- Photo --}}
                                    <div class="sm:col-span-1">
                                        @if ($request->photo)
                                            <img src="{{ asset('storage/' . $request->photo) }}" alt="{{ $request->item_name }}" class="h-32 w-full rounded-lg object-cover border border-gray-100" />
                                        @else
                                            <div class="h-32 w-full rounded-lg bg-gray-100 flex items-center justify-center border border-gray-100">
                                                <svg class="h-8 w-8 text-gray-300" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m2.25 15.75 5.159-5.159a2.25 2.25 0 0 1 3.182 0l5.159 5.159m-1.5-1.5 1.409-1.409a2.25 2.25 0 0 1 3.182 0l2.909 2.909M3.75 21h16.5A1.5 1.5 0 0 0 21.75 19.5V4.5A1.5 1.5 0 0 0 20.25 3H3.75A1.5 1.5 0 0 0 2.25 4.5v15A1.5 1.5 0 0 0 3.75 21Z" /></svg>
                                            </div>
                                        @endif
                                    </div>

                                    {{-- Details --}}
                                    <div class="sm:col-span-3 space-y-3">
                                        <div>
                                            <div class="flex items-start justify-between gap-3">
                                                <div>
                                                    <h3 class="text-lg font-bold text-gray-900">{{ $request->item_name }}</h3>
                                                    @if ($request->description)
                                                        <p class="text-sm text-gray-600 mt-1">{{ $request->description }}</p>
                                                    @endif
                                                </div>
                                                <span class="inline-flex items-center rounded-full px-3 py-1 text-xs font-bold uppercase tracking-wide whitespace-nowrap
                                                    @switch($request->status)
                                                        @case('pending')
                                                            bg-yellow-100 text-yellow-700
                                                            @break
                                                        @case('approved')
                                                            bg-green-100 text-green-700
                                                            @break
                                                        @case('dismissed')
                                                            bg-red-100 text-red-700
                                                            @break
                                                        @default
                                                            bg-gray-100 text-gray-700
                                                    @endswitch
                                                ">
                                                    {{ $request->status }}
                                                </span>
                                            </div>
                                        </div>

                                        <div class="flex flex-wrap items-center gap-4 text-sm">
                                            <div>
                                                <span class="text-gray-500">Quantity:</span>
                                                <span class="ml-1 font-semibold text-gray-900">{{ $request->quantity }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-500">Session:</span>
                                                <span class="ml-1 font-semibold text-gray-900">{{ $request->session->title ?? 'N/A' }}</span>
                                            </div>
                                            <div>
                                                <span class="text-gray-500">Requested:</span>
                                                <span class="ml-1 font-semibold text-gray-900">{{ $request->created_at->format('M j, Y') }}</span>
                                            </div>
                                        </div>

                                        @if ($request->isApproved() && $request->product)
                                            <div class="rounded-lg bg-green-50 border border-green-200 p-3 text-sm">
                                                <p class="text-green-800"><strong>✓ Approved!</strong> Your item has been added as a product: <span class="font-semibold">{{ $request->product->display_name }}</span></p>
                                                @if ($request->product->pasabuy_price)
                                                    <p class="text-green-700 mt-1">Price: <span class="font-bold">PHP {{ number_format((float) $request->product->pasabuy_price, 2) }}</span></p>
                                                @endif
                                            </div>
                                        @elseif ($request->isDismissed())
                                            <div class="rounded-lg bg-red-50 border border-red-200 p-3 text-sm">
                                                <p class="text-red-800"><strong>Dismissed</strong> @if ($request->admin_note) — {{ $request->admin_note }} @endif</p>
                                            </div>
                                        @elseif ($request->isPending())
                                            <div class="rounded-lg bg-yellow-50 border border-yellow-200 p-3 text-sm">
                                                <p class="text-yellow-800"><strong>Pending Review</strong> — The admin is reviewing your request</p>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                {{-- Pagination --}}
                <div class="mt-6">
                    {{ $requests->links() }}
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
