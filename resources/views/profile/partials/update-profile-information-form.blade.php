<section>
    <header>
        <h2 class="text-lg font-medium text-gray-900">
            {{ __('Account Information') }}
        </h2>

        <p class="mt-1 text-sm text-gray-600">
            {{ __("Update your username and Complete Facebook Name.") }}
        </p>
    </header>

    <form method="post" action="{{ route('profile.update') }}" class="mt-6 space-y-6">
        @csrf
        @method('patch')

        <div>
            <x-input-label for="username" :value="__('Username')" />
            <x-text-input id="username" name="username" type="text" class="mt-1 block w-full" :value="old('username', $user->username)" required autofocus autocomplete="username" />
            <x-input-error class="mt-2" :messages="$errors->get('username')" />
        </div>

        <div>
            <x-input-label for="facebook_name" :value="__('Complete Facebook Name')" />
            <x-text-input id="facebook_name" name="facebook_name" type="text" class="mt-1 block w-full" :value="old('facebook_name', $user->facebook_name)" required autocomplete="name" />
            <x-input-error class="mt-2" :messages="$errors->get('facebook_name')" />
        </div>

        <div class="flex items-center gap-4">
            <x-primary-button>{{ __('Save') }}</x-primary-button>

            @if (session('status') === 'profile-updated')
                <p
                    x-data="{ show: true }"
                    x-show="show"
                    x-transition
                    x-init="setTimeout(() => show = false, 2000)"
                    class="text-sm text-gray-600"
                >{{ __('Saved.') }}</p>
            @endif
        </div>
    </form>
</section>
