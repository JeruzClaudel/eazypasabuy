<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">Pasabuy Sessions</h2>
                <p class="mt-0.5 text-sm text-gray-500">Create and manage daily buying sessions</p>
            </div>
            <a href="{{ route('admin.sessions.create') }}"
                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-500 transition-colors">
                <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                New Session
            </a>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 space-y-5">

            {{-- Flash --}}
            @if (session('success'))
                <div class="flex items-center gap-3 rounded-xl bg-green-50 border border-green-200 px-4 py-3 text-sm font-medium text-green-700">
                    <svg class="h-4 w-4 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                    {{ session('success') }}
                </div>
            @endif

            {{-- Active session banner --}}
            @if ($activeSession)
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 rounded-2xl bg-gradient-to-r from-blue-600 to-blue-500 px-5 py-4 shadow-sm">
                    <div class="flex items-center gap-3">
                        <div class="flex h-9 w-9 items-center justify-center rounded-full bg-white/20">
                            <span class="h-2.5 w-2.5 rounded-full bg-green-300 animate-pulse"></span>
                        </div>
                        <div>
                            <div class="text-xs font-bold uppercase tracking-wide text-blue-100">Currently Active</div>
                            <div class="font-bold text-white">{{ $activeSession->title }}</div>
                        </div>
                    </div>
                    <div class="flex items-center gap-3 sm:flex-row-reverse">
                        <a href="{{ route('admin.sessions.show', $activeSession) }}"
                            class="rounded-xl bg-white px-4 py-2 text-xs font-bold text-blue-600 hover:bg-blue-50 transition-colors">
                            Manage →
                        </a>
                        <span class="text-sm text-blue-100">{{ $activeSession->session_date->format('F j, Y') }}</span>
                    </div>
                </div>
            @endif

            {{-- Filters --}}
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm p-4">
                <form method="GET" class="flex flex-col sm:flex-row gap-3">
                    <div class="relative flex-1">
                        <svg class="absolute left-3 top-1/2 -translate-y-1/2 h-4 w-4 text-gray-400" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z"/>
                        </svg>
                        <input type="text" name="search" value="{{ request('search') }}"
                            placeholder="Search by title or description..."
                            class="w-full rounded-xl border-gray-200 pl-9 pr-4 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 bg-gray-50"/>
                    </div>
                    <select name="status"
                        class="rounded-xl border-gray-200 bg-gray-50 py-2 text-sm focus:border-blue-500 focus:ring-blue-500 min-w-[160px]">
                        <option value="">All statuses</option>
                        @foreach (\App\Models\PasabuySession::STATUSES as $s)
                            <option value="{{ $s }}" @selected(request('status') === $s)>{{ ucfirst($s) }}</option>
                        @endforeach
                    </select>
                    <button type="submit"
                        class="rounded-xl bg-gray-900 px-5 py-2 text-sm font-bold text-white hover:bg-gray-700 transition-colors">
                        Filter
                    </button>
                    @if (request('search') || request('status'))
                        <a href="{{ route('admin.sessions.index') }}"
                            class="rounded-xl border border-gray-200 px-4 py-2 text-sm font-semibold text-gray-600 hover:bg-gray-50 transition-colors">
                            Clear
                        </a>
                    @endif
                </form>
            </div>

            {{-- Sessions list --}}
            @if ($sessions->isEmpty())
                <div class="rounded-2xl border-2 border-dashed border-gray-200 bg-white p-16 text-center">
                    <div class="mx-auto h-14 w-14 rounded-2xl bg-blue-50 flex items-center justify-center mb-4">
                        <svg class="h-7 w-7 text-blue-400" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 0 1 2.25-2.25h13.5A2.25 2.25 0 0 1 21 7.5v11.25m-18 0A2.25 2.25 0 0 0 5.25 21h13.5A2.25 2.25 0 0 0 21 18.75m-18 0v-7.5A2.25 2.25 0 0 1 5.25 9h13.5A2.25 2.25 0 0 1 21 11.25v7.5"/>
                        </svg>
                    </div>
                    <p class="text-base font-semibold text-gray-700">No sessions found</p>
                    <p class="mt-1 text-sm text-gray-400">Create your first Pasabuy session to get started</p>
                    <a href="{{ route('admin.sessions.create') }}"
                        class="mt-4 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-bold text-white hover:bg-blue-500">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                        Create First Session
                    </a>
                </div>
            @else
                <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                    <table class="min-w-full divide-y divide-gray-100 text-sm">
                        <thead>
                            <tr class="bg-gray-50">
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-500">Session</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-500">Date</th>
                                <th class="px-5 py-3.5 text-center text-xs font-bold uppercase tracking-wide text-gray-500">Products</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-500">Status</th>
                                <th class="px-5 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-500">Created By</th>
                                <th class="px-5 py-3.5"></th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-50">
                            @foreach ($sessions as $session)
                                <tr class="hover:bg-blue-50/30 transition-colors {{ $session->status === 'active' ? 'bg-green-50/40' : '' }}">
                                    <td class="px-5 py-4">
                                        <a href="{{ route('admin.sessions.show', $session) }}" class="group">
                                            <div class="font-semibold text-gray-900 group-hover:text-blue-600 transition-colors">
                                                {{ $session->title }}
                                            </div>
                                            @if ($session->description)
                                                <div class="mt-0.5 text-xs text-gray-400 line-clamp-1 max-w-xs">
                                                    {{ Str::limit($session->description, 70) }}
                                                </div>
                                            @endif
                                        </a>
                                    </td>
                                    <td class="px-5 py-4">
                                        <div class="text-gray-700 font-medium">{{ $session->session_date->format('M j, Y') }}</div>
                                        @if ($session->start_datetime)
                                            <div class="mt-0.5 text-xs text-gray-400">{{ $session->start_datetime->format('g:i A') }} – {{ $session->end_datetime?->format('g:i A') }}</div>
                                        @endif
                                    </td>
                                    <td class="px-5 py-4 text-center">
                                        <span class="inline-flex h-7 w-7 items-center justify-center rounded-full bg-gray-100 text-xs font-bold text-gray-700">
                                            {{ $session->products_count }}
                                        </span>
                                    </td>
                                    <td class="px-5 py-4">
                                        @include('admin.sessions.partials.status-badge', ['status' => $session->status])
                                    </td>
                                    <td class="px-5 py-4 text-sm text-gray-500">{{ $session->creator->username }}</td>
                                    <td class="px-5 py-4 text-right">
                                        <a href="{{ route('admin.sessions.show', $session) }}"
                                            class="inline-flex items-center gap-1 rounded-lg bg-blue-600 px-3.5 py-1.5 text-xs font-bold text-white hover:bg-blue-500 transition-colors">
                                            Manage
                                            <svg class="h-3 w-3" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5"/></svg>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                @if ($sessions->hasPages())
                    <div class="mt-4">{{ $sessions->links() }}</div>
                @endif
            @endif

        </div>
    </div>
</x-app-layout>
