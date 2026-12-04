<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Brand -->
                <div class="shrink-0 flex items-center gap-2">
                    @auth
                        <a href="{{ route(auth()->user()->isAdmin() ? 'admin.dashboard' : 'home') }}" class="flex items-center gap-2">
                    @else
                        <a href="{{ route('browse') }}" class="flex items-center gap-2">
                    @endauth
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl bg-blue-600 text-white font-bold">E</span>
                        <span class="text-lg font-extrabold tracking-tight text-gray-900">EaZy <span class="text-orange-500">Pasabuy</span></span>
                    </a>
                </div>

                @auth
                    @if (auth()->user()->isAdmin())
                        <!-- Admin Navigation Links -->
                        <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                            {{ __('Dashboard') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.sessions.index')" :active="request()->routeIs('admin.sessions.*')">
                            {{ __('Sessions') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                            {{ __('Products') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.carts.index')" :active="request()->routeIs('admin.carts.*')">
                            {{ __('Cart Monitoring') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.requests.index')" :active="request()->routeIs('admin.requests.*')">
                            {{ __('Item Requests') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.purchases.index')" :active="request()->routeIs('admin.purchases.*')">
                            {{ __('Purchase Tracking') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                            {{ __('Reports') }}
                        </x-nav-link>
                        <x-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                            {{ __('Users') }}
                        </x-nav-link>
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            {{ __('Customer View') }}
                        </x-nav-link>
                    </div>
                @else
                    <!-- Customer Navigation Links -->
                    <div class="hidden space-x-6 sm:-my-px sm:ms-10 sm:flex">
                        <x-nav-link :href="route('home')" :active="request()->routeIs('home')">
                            {{ __('Home') }}
                        </x-nav-link>
                        <x-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                            <span class="inline-flex items-center gap-1.5">
                                {{ __('My Cart') }}
                                @if ($cartCount > 0)
                                    <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1.5 text-[11px] font-black text-white">{{ $cartCount }}</span>
                                @endif
                            </span>
                        </x-nav-link>
                        <x-nav-link :href="route('customer.requests.index')" :active="request()->routeIs('customer.requests.*')">
                            {{ __('My Requests') }}
                        </x-nav-link>
                    </div>
                    @endif
                @endauth
            </div>

            <!-- Settings Dropdown / Auth Links -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                @auth
                    <x-dropdown align="right" width="48">
                        <x-slot name="trigger">
                            <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700 focus:outline-none transition ease-in-out duration-150">
                                <div>{{ Auth::user()->username }}</div>
                                <div class="ms-1">
                                    <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                        <path fill-rule="evenodd" d="M5.293 7.293a 1 1 0 011.414 0L10 10.586l3.293-3.293a 1 1 0 111.414 1.414l-4 4a 1 1 0 01-1.414 0l-4-4a 1 1 0 010-1.414z" clip-rule="evenodd" />
                                    </svg>
                                </div>
                            </button>
                        </x-slot>

                        <x-slot name="content">
                            <div class="px-3 py-2 text-xs text-gray-500 border-b border-gray-100">
                                {{ Auth::user()->facebook_name }}
                                @if (Auth::user()->isAdmin())
                                    <span class="ms-1 inline-flex items-center rounded-full bg-blue-100 text-blue-700 px-2 py-0.5 text-[10px] font-semibold uppercase">Admin</span>
                                @endif
                            </div>
                            <x-dropdown-link :href="route('profile.edit')">
                                {{ __('Account') }}
                            </x-dropdown-link>

                            <form method="POST" action="{{ route('logout') }}">
                                @csrf

                                <x-dropdown-link :href="route('logout')"
                                        onclick="event.preventDefault();
                                                    this.closest('form').submit();">
                                    {{ __('Log Out') }}
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
                @guest
                    <div class="flex items-center gap-2">
                        <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-semibold text-gray-700 hover:text-gray-900 transition-colors">
                            Log In
                        </a>
                        <a href="{{ route('register') }}" class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-bold text-white hover:bg-blue-500 active:bg-blue-700 transition-colors min-h-10 flex items-center">
                            Sign Up
                        </a>
                    </div>
                @endguest
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2.5 rounded-lg text-gray-500 hover:text-gray-700 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-700 transition duration-150 ease-in-out min-h-11 min-w-11" aria-label="Toggle navigation menu">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        @auth
            @if (auth()->user()->isAdmin())
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('admin.dashboard')" :active="request()->routeIs('admin.dashboard')">
                    {{ __('Dashboard') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.sessions.index')" :active="request()->routeIs('admin.sessions.*')">
                    {{ __('Sessions') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.products.index')" :active="request()->routeIs('admin.products.*')">
                    {{ __('Products') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.carts.index')" :active="request()->routeIs('admin.carts.*')">
                    {{ __('Cart Monitoring') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.purchases.index')" :active="request()->routeIs('admin.purchases.*')">
                    {{ __('Purchase Tracking') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.reports.index')" :active="request()->routeIs('admin.reports.*')">
                    {{ __('Reports') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('admin.users.index')" :active="request()->routeIs('admin.users.*')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    {{ __('Customer View') }}
                </x-responsive-nav-link>
            </div>
        @else
            <div class="pt-2 pb-3 space-y-1">
                <x-responsive-nav-link :href="route('home')" :active="request()->routeIs('home')">
                    {{ __('Home') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('cart.index')" :active="request()->routeIs('cart.*')">
                    <span class="inline-flex items-center gap-1.5">
                        {{ __('My Cart') }}
                        @if ($cartCount > 0)
                            <span class="inline-flex h-5 min-w-5 items-center justify-center rounded-full bg-orange-500 px-1.5 text-[11px] font-black text-white">{{ $cartCount }}</span>
                        @endif
                    </span>
                </x-responsive-nav-link>
            </div>
            @endif
        @endauth

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-200">
            @auth
                <div class="px-4">
                    <div class="font-medium text-base text-gray-800">{{ Auth::user()->username }}</div>
                    <div class="font-medium text-sm text-gray-500">{{ Auth::user()->facebook_name }}</div>
                </div>

                <div class="mt-3 space-y-1">
                    <x-responsive-nav-link :href="route('profile.edit')">
                        {{ __('Account') }}
                    </x-responsive-nav-link>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf

                        <x-responsive-nav-link :href="route('logout')"
                                onclick="event.preventDefault();
                                            this.closest('form').submit();">
                            {{ __('Log Out') }}
                        </x-responsive-nav-link>
                    </form>
                </div>
            @endauth
            @guest
                <div class="space-y-1">
                    <x-responsive-nav-link :href="route('login')">
                        {{ __('Log In') }}
                    </x-responsive-nav-link>
                    <x-responsive-nav-link :href="route('register')">
                        {{ __('Sign Up') }}
                    </x-responsive-nav-link>
                </div>
            @endguest
        </div>
    </div>
</nav>
