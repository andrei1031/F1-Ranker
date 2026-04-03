<nav x-data="{ open: false }"
    class="bg-f1-panel/95 backdrop-blur-xl border-b border-f1-red-700/30 shadow-neon-red font-rajdhani">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="/dashboard"
                        class="flex items-center gap-3 p-2 rounded-lg hover:bg-red-600/30 transition-all group">
                        <x-application-logo
                            class="block h-9 w-auto fill-current text-red-400 drop-shadow-2xl group-hover:scale-110 transition-transform" />
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <x-f1-nav-button :active="request()->routeIs('dashboard')" href="{{ route('dashboard') }}">
                        Dashboard
                    </x-f1-nav-button>
                    <x-f1-nav-button :active="request()->routeIs('rankings.index')"
                        href="{{ route('rankings.index') }}">
                        Rankings
                    </x-f1-nav-button>
                    <x-f1-nav-button :active="request()->routeIs('profile.edit')" href="{{ route('profile.edit') }}">
                        Profile
                    </x-f1-nav-button>
                </div>

            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <div class="flex gap-3" style="pointer-events: auto; z-index: 50;">
                    <x-f1-button href="{{ route('dashboard') }}">
                        Dashboard
                    </x-f1-button>
                    <form id="logout-form" method="POST" action="{{ route('logout') }}" class="inline"
                        style="pointer-events: auto; z-index: 50;">
                        @csrf
                        <x-f1-button onclick="event.preventDefault(); this.form.submit();" type="submit">
                            Log Out
                        </x-f1-button>
                    </form>
                </div>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-3 rounded-xl text-gray-300 hover:text-f1-red-400 hover:bg-f1-red-600/20 focus:outline-none focus:ring-2 ring-f1-red-400/50 transition-all duration-300 shadow-lg hover:shadow-neon-glow group">
                    <svg class="h-6 w-6 group-hover:rotate-90 transition-transform" stroke="currentColor" fill="none"
                        viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2.5" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden">
        <div class="pt-2 pb-3 space-y-1">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-white/10 bg-f1-panel/50 backdrop-blur-sm">
            <div class="px-6 py-4">
                <div class="font-bold text-xl font-teko text-f1-red-400 uppercase tracking-wider mb-1 drop-shadow-lg">
                    {{ Auth::user()->name }}
                </div>
                <div class="text-gray-400 text-sm tracking-wider uppercase">Pilot ID: {{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>
                <x-responsive-nav-link :href="route('rankings.index')">
                    Rankings
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')" onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>