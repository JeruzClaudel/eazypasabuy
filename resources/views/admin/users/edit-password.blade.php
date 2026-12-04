<x-app-layout>
    <x-slot name="header">
        <div class="flex items-center gap-3">
            <a href="{{ route('admin.users.index') }}" class="text-gray-400 hover:text-gray-600 transition-colors">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M10.5 19.5 3 12m0 0 7.5-7.5M3 12h18"/></svg>
            </a>
            <div>
                <h2 class="font-semibold text-xl text-gray-800 leading-tight">Reset Password</h2>
                <p class="text-sm text-gray-500 mt-0.5">{{ $user->username }} ({{ $user->facebook_name }})</p>
            </div>
        </div>
    </x-slot>

    <div class="py-8">
        <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Success message with temporary password --}}
            @if (session('temp_password'))
                <div class="mb-6 rounded-2xl border border-green-200 bg-green-50 p-5">
                    <div class="flex gap-3">
                        <svg class="h-5 w-5 mt-0.5 shrink-0 text-green-600" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75 11.25 15 15 9.75M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/></svg>
                        <div class="flex-1">
                            <p class="font-semibold text-green-900">Temporary Password Generated</p>
                            <p class="text-sm text-green-800 mt-1">Share this temporary password with the user. They should change it on their next login.</p>
                            <div class="mt-3 flex items-center gap-2">
                                <code class="flex-1 rounded-lg bg-white px-3 py-2 font-mono text-sm font-bold text-green-700 border border-green-200">{{ session('temp_password') }}</code>
                                <button onclick="navigator.clipboard.writeText('{{ session('temp_password') }}'); alert('Copied to clipboard!')" class="rounded-lg bg-green-600 px-4 py-2 text-xs font-bold text-white hover:bg-green-500 transition-colors">
                                    Copy
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif

            {{-- Password reset form --}}
            <div class="rounded-2xl border border-gray-100 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-gray-100 bg-gray-50 px-6 py-4">
                    <h3 class="font-bold text-gray-900">Set New Password</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Enter a new password for this user</p>
                </div>

                <form method="POST" action="{{ route('admin.users.reset-password', $user) }}" class="p-6 space-y-4">
                    @csrf

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">New Password</label>
                        <input type="password" name="password"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Enter new password" required />
                        @error('password')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-1">Confirm Password</label>
                        <input type="password" name="password_confirmation"
                            class="w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500"
                            placeholder="Confirm new password" required />
                    </div>

                    <div class="bg-blue-50 border border-blue-100 rounded-lg p-3 text-xs text-blue-700">
                        Password must be at least 8 characters long.
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="submit" class="flex-1 rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-500 transition-colors">
                            Set Password
                        </button>
                        <a href="{{ route('admin.users.index') }}" class="flex-1 rounded-lg border border-gray-200 px-4 py-2.5 text-sm font-bold text-gray-600 hover:bg-gray-50 transition-colors text-center">
                            Cancel
                        </a>
                    </div>
                </form>
            </div>

            {{-- Generate temporary password --}}
            <div class="mt-6 rounded-2xl border border-orange-100 bg-white shadow-sm overflow-hidden">
                <div class="border-b border-orange-100 bg-orange-50 px-6 py-4">
                    <h3 class="font-bold text-gray-900">Generate Temporary Password</h3>
                    <p class="text-xs text-gray-500 mt-0.5">Quickly generate a random password and display it once</p>
                </div>

                <div class="p-6">
                    <p class="text-sm text-gray-600 mb-4">
                        A random 12-character password will be generated and set for this user. Display it once, then the user should change it on login.
                    </p>

                    <form method="POST" action="{{ route('admin.users.generate-temp-password', $user) }}"
                        onsubmit="return confirm('Generate a temporary password for {{ $user->username }}?')">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-lg bg-orange-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-orange-500 transition-colors">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904 9 18.75l-.813-2.846a4.5 4.5 0 0 0-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 0 0 3.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 0 0 3.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 0 0-3.09 3.09Z"/></svg>
                            Generate Temporary Password
                        </button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</x-app-layout>
