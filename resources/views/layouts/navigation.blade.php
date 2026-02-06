<nav x-data="{ open: false }" class="border-b-4" style="background: linear-gradient(135deg, #E0F6FF 0%, #B3E5FC 100%); border-color: #00BCD4;">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}" class="font-bold text-xl" style="color: #00838F;">
                        🌊 Sea Cafe
                    </a>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">
                    <a href="{{ route('dashboard') }}" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out" style="color: #00838F; border-color: {{ request()->routeIs('dashboard') ? '#00BCD4' : 'transparent' }};">
                        📊 {{ __('Dashboard') }}
                    </a>
                    <a href="/admin/menu" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out" style="color: #00838F; border-color: {{ request()->routeIs('admin.menu.*') ? '#00BCD4' : 'transparent' }};">
                        🍽️ {{ __('Menu') }}
                    </a>
                    <a href="/" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out" style="color: #00838F; border-color: {{ request()->routeIs('home') ? '#00BCD4' : 'transparent' }};">
                        🏠 {{ __('Home') }}
                    </a>
                    <a href="/contact" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out" style="color: #00838F; border-color: {{ request()->routeIs('contact') ? '#00BCD4' : 'transparent' }};">
                        📞 {{ __('Contact') }}
                    </a>
                    <a href="/about" class="inline-flex items-center px-1 pt-1 border-b-2 text-sm font-medium transition duration-150 ease-in-out" style="color: #00838F; border-color: {{ request()->routeIs('about') ? '#00BCD4' : 'transparent' }};">
                        📖 {{ __('About') }}
                    </a>

                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6 gap-3">
                <!-- Buttons Navigation -->
                <div class="flex gap-2">
                    <a href="{{ route('dashboard') }}" class="px-4 py-2 rounded-lg text-sm font-medium transition-all" style="background: {{ request()->routeIs('dashboard') ? 'linear-gradient(135deg, #00BCD4 0%, #0097A7 100%)' : '#ffffff' }}; color: {{ request()->routeIs('dashboard') ? '#fff' : '#00838F' }}; box-shadow: {{ request()->routeIs('dashboard') ? '0 4px 15px rgba(0, 188, 212, 0.3)' : 'none' }};">
                        📊 Dashboard
                    </a>
                    <a href="/admin/menu" class="px-4 py-2 rounded-lg text-sm font-medium transition-all" style="background: {{ request()->routeIs('admin.menu.*') ? 'linear-gradient(135deg, #00BCD4 0%, #0097A7 100%)' : '#ffffff' }}; color: {{ request()->routeIs('admin.menu.*') ? '#fff' : '#00838F' }}; box-shadow: {{ request()->routeIs('admin.menu.*') ? '0 4px 15px rgba(0, 188, 212, 0.3)' : 'none' }};">
                        🍽️ Menu
                    </a>
                    <a href="/" class="px-4 py-2 rounded-lg text-sm font-medium transition-all" style="background: {{ request()->routeIs('home') ? 'linear-gradient(135deg, #00BCD4 0%, #0097A7 100%)' : '#ffffff' }}; color: {{ request()->routeIs('home') ? '#fff' : '#00838F' }}; box-shadow: {{ request()->routeIs('home') ? '0 4px 15px rgba(0, 188, 212, 0.3)' : 'none' }};">
                        🏠 Home
                    </a>
                </div>

                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button class="inline-flex items-center px-3 py-2 border-2 text-sm leading-4 font-medium rounded-lg transition ease-in-out duration-150" style="border-color: #00BCD4; color: #00838F; background: white;">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z" clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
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
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open" class="inline-flex items-center justify-center p-2 rounded-md text-gray-400 hover:text-gray-500 hover:bg-gray-100 focus:outline-none focus:bg-gray-100 focus:text-gray-500 transition duration-150 ease-in-out">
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
        <div class="pt-2 pb-3 space-y-1">
            <a href="{{ route('dashboard') }}" class="block px-4 py-2 text-base font-medium transition-colors" style="color: {{ request()->routeIs('dashboard') ? '#fff' : '#00838F' }}; background: {{ request()->routeIs('dashboard') ? 'linear-gradient(135deg, #00BCD4 0%, #0097A7 100%)' : 'transparent' }};">
                📊 {{ __('Dashboard') }}
            </a>
            <a href="/admin/menu" class="block px-4 py-2 text-base font-medium transition-colors" style="color: {{ request()->routeIs('admin.menu.*') ? '#fff' : '#00838F' }}; background: {{ request()->routeIs('admin.menu.*') ? 'linear-gradient(135deg, #00BCD4 0%, #0097A7 100%)' : 'transparent' }};">
                🍽️ {{ __('Menu') }}
            </a>
            <a href="/" class="block px-4 py-2 text-base font-medium transition-colors" style="color: {{ request()->routeIs('home') ? '#fff' : '#00838F' }}; background: {{ request()->routeIs('home') ? 'linear-gradient(135deg, #00BCD4 0%, #0097A7 100%)' : 'transparent' }};">
                🏠 {{ __('Home') }}
            </a>
        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t-2" style="border-color: #00BCD4;">
            <div class="px-4">
                <div class="font-medium text-base" style="color: #00838F;">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm" style="color: #0097A7;">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
                </x-responsive-nav-link>

                <!-- Authentication -->
                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                            onclick="event.preventDefault();
                                        this.closest('form').submit();">
                        {{ __('Log Out') }}
                    </x-responsive-nav-link>
                </form>
            </div>
        </div>
    </div>
</nav>
