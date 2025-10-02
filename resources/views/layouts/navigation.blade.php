<nav x-data="{ open: false }" class="bg-gray-800 border-b border-gray-700 h-full flex flex-col justify-between">
    <div>
        <!-- Logo -->
        <div class="p-4 shrink-0 flex items-center">
            <a href="{{ route('dashboard') }}">
                <x-application-logo class="block h-9 w-auto fill-current text-gray-200" />
            </a>
        </div>

        <!-- Navigation Links -->
        <div class="mt-4 space-y-2">
            <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-nav-link>
            <x-nav-link :href="route('services.index')" :active="request()->routeIs('services.*')">
                {{ __('Servicios') }}
            </x-nav-link>
            <x-nav-link :href="route('providers.index')" :active="request()->routeIs('providers.*')">
                {{ __('Proveedores') }}
            </x-nav-link>
            <x-nav-link :href="route('clients.index')" :active="request()->routeIs('clients.*')">
                {{ __('Clientes') }}
            </x-nav-link>
            <x-nav-link :href="route('accounts.index')" :active="request()->routeIs('accounts.*')">
                {{ __('Cuentas') }}
            </x-nav-link>
            <x-nav-link :href="route('sales.create')" :active="request()->routeIs('sales.create')">
                {{ __('Venta Rápida') }}
            </x-nav-link>
             <x-nav-link :href="route('renewals.create')" :active="request()->routeIs('renewals.create')">
                {{ __('Renovar Perfil') }}
            </x-nav-link>
        </div>
    </div>

    <!-- Settings Dropdown -->
    <div class="p-4 border-t border-gray-700">
        <div class="flex items-center justify-between">
            <x-theme-toggle-button />
            <x-dropdown align="top" width="48">
            <x-slot name="trigger">
                <button class="w-full inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-400 bg-gray-800 hover:text-gray-300 focus:outline-none transition ease-in-out duration-150">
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
    </div>
</nav>