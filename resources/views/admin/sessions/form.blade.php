<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.sessions.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h2 class="text-2xl font-extrabold text-gray-900 tracking-tight">
                    {{ $session->exists ? 'Edit Session' : 'Create New Session' }}
                </h2>
                <p class="mt-0.5 text-sm text-gray-500">
                    {{ $session->exists ? 'Update the session details below' : 'Set up a new Pasabuy buying session' }}
                </p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            @if ($errors->any())
                <div class="mb-4 flex items-start gap-3 rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-700">
                    <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                    <div>@foreach ($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>
                </div>
            @endif

            <form method="POST" action="{{ $session->exists ? route('admin.sessions.update', $session) : route('admin.sessions.store') }}"
                class="space-y-6 rounded-2xl border border-gray-100 bg-white p-6 sm:p-8 shadow-sm">
                @csrf
                @if ($session->exists)
                    @method('PUT')
                @endif

                {{-- Title --}}
                <div>
                    <label for="title" class="flex items-center gap-2 text-sm font-bold text-gray-700 mb-1.5">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-100">
                            <svg class="h-3 w-3 text-blue-600" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 3.75V7.5M12 3.75V7.5M7.5 3.75V7.5M3 9h18"/></svg>
                        </span>
                        Pasabuy Title
                    </label>
                    <input id="title" name="title" type="text" value="{{ old('title', $session->title) }}" required
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 py-2.5 px-4 text-sm focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-colors"
                        placeholder="e.g. December 2 Pasabuy" />
                    @error('title')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Description --}}
                <div>
                    <label for="description" class="flex items-center gap-2 text-sm font-bold text-gray-700 mb-1.5">
                        <span class="flex h-5 w-5 items-center justify-center rounded-md bg-blue-100">
                            <svg class="h-3 w-3 text-blue-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 20.25h7.5A2.25 2.25 0 0 0 21.75 18v-12A2.25 2.25 0 0 0 19.5 3.75H4.5A2.25 2.25 0 0 0 2.25 6v12a2.25 2.25 0 0 0 2.25 2.25h7.5Z"/></svg>
                        </span>
                        Description / Announcement
                    </label>
                    <textarea id="description" name="description" rows="4"
                        class="block w-full rounded-xl border-gray-200 bg-gray-50 py-2.5 px-4 text-sm focus:border-blue-500 focus:ring-blue-500 focus:bg-white transition-colors"
                        placeholder="Shown to customers on the homepage banner">{{ old('description', $session->description) }}</textarea>
                    <p class="mt-1.5 text-xs text-gray-400">This text appears to customers as the session announcement.</p>
                    @error('description')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                </div>

                {{-- Date/time grid --}}
                <div class="rounded-2xl border border-gray-100 bg-gray-50/50 p-4 sm:p-5 space-y-4">
                    <div class="text-xs font-bold uppercase tracking-wide text-gray-400">Schedule</div>
                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                        <div>
                            <label for="session_date" class="block text-sm font-bold text-gray-700 mb-1.5">Session Date <span class="text-red-500">*</span></label>
                            <input id="session_date" name="session_date" type="date" value="{{ old('session_date', $session->session_date?->format('Y-m-d')) }}" required
                                class="block w-full rounded-xl border-gray-200 bg-white py-2 text-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('session_date')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="start_datetime" class="block text-sm font-bold text-gray-700 mb-1.5">Starts (optional)</label>
                            <input id="start_datetime" name="start_datetime" type="datetime-local" value="{{ old('start_datetime', $session->start_datetime?->format('Y-m-d\TH:i')) }}"
                                class="block w-full rounded-xl border-gray-200 bg-white py-2 text-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('start_datetime')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="end_datetime" class="block text-sm font-bold text-gray-700 mb-1.5">Ends (optional)</label>
                            <input id="end_datetime" name="end_datetime" type="datetime-local" value="{{ old('end_datetime', $session->end_datetime?->format('Y-m-d\TH:i')) }}"
                                class="block w-full rounded-xl border-gray-200 bg-white py-2 text-sm focus:border-blue-500 focus:ring-blue-500" />
                            @error('end_datetime')<p class="mt-1.5 text-xs font-medium text-red-600">{{ $message }}</p>@enderror
                        </div>
                    </div>
                </div>

                {{-- Status notice for closed/archived --}}
                @if ($session->exists && ! in_array($session->status, ['upcoming', 'active']))
                    <div class="flex items-start gap-3 rounded-xl bg-amber-50 border border-amber-200 px-4 py-3 text-sm text-amber-800">
                        <svg class="h-4 w-4 mt-0.5 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126ZM12 15.75h.007v.008H12v-.008Z"/></svg>
                        <p>This session is <strong class="capitalize">{{ $session->status }}</strong>. You can update the title and details, but historical financial records stay intact.</p>
                    </div>
                @endif

                {{-- Actions --}}
                <div class="flex items-center justify-end gap-3 pt-2 border-t border-gray-100">
                    <a href="{{ route('admin.sessions.index') }}"
                        class="rounded-xl px-4 py-2.5 text-sm font-bold text-gray-500 hover:text-gray-800 transition-colors">
                        Cancel
                    </a>
                    <button type="submit"
                        class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-2.5 text-sm font-bold text-white shadow-sm hover:bg-blue-500 transition-colors">
                        @if ($session->exists)
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                            Save Changes
                        @else
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/></svg>
                            Create Session
                        @endif
                    </button>
                </div>
            </form>
        </div>
    </div>
</x-app-layout>
