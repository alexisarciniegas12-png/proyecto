<style>
/* === ESTILOS PERSONALIZADOS DEL NAVBAR === */

/* Texto blanco general */
nav.bg-gray-800,
nav.bg-gray-800 a,
nav.bg-gray-800 button,
nav.bg-gray-800 div,
nav.bg-gray-800 span,
nav.bg-gray-800 svg {
    color: #ffffff !important;
}

/* Hover gris claro */
nav.bg-gray-800 a:hover,
nav.bg-gray-800 button:hover {
    color: #d1d5db !important;
}

/* Enlace activo (subrayado o borde blanco) */
nav.bg-gray-800 .border-indigo-400 {
    border-color: #ffffff !important;
}

/* Fondo de dropdown oscuro */
nav.bg-gray-800 .bg-white {
    background-color: #374151 !important; /* gris oscuro */
    color: #ffffff !important;
}

/* Hover en dropdown */
nav.bg-gray-800 .hover\:bg-gray-100:hover {
    background-color: #4b5563 !important;
}

/* Borde inferior gris medio */
nav.bg-gray-800 {
    border-color: #4b5563 !important;
}
</style>

<nav x-data="{ open: false }" class="bg-gray-800 border-b border-gray-700">
    <!-- Primary Navigation Menu -->
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">
            <div class="flex">
                <!-- Logo -->
                <div class="login-logo flex items-center">
                    <div class="logo-frame">
                        <img src="{{ asset('images/logo.png') }}"  alt="Logo del restaurante" style="width: 50px; height: 50px; object-fit: cover;"/>
                    </div>
                </div>

                <!-- Navigation Links -->
                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex text-white">
                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        {{ __('INICIO') }}
                    </x-nav-link>

                    @if(Auth::user()->role->name === 'Administrador')
                        <x-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                            {{ __('USUARIOS') }}
                        </x-nav-link>
                    @endif

                    @if(Auth::user()->role->name === 'Administrador' || Auth::user()->role->name === 'Empleado')
                        <x-nav-link :href="route('events.index')" :active="request()->routeIs('events.*')">
                            {{ __('EVENTOS') }}
                        </x-nav-link>
                    @endif
                    <x-nav-link :href="route('reservations.index')" :active="request()->routeIs('reservations.*')">
                        {{ __('RESERVACIONES') }}
                    </x-nav-link>

                    @if(Auth::user()->role->name === 'Administrador')
                        <x-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                            {{ __('PEDIDOS') }}
                        </x-nav-link>
                    @endif
                </div>
            </div>

            <!-- Settings Dropdown -->
            <div class="hidden sm:flex sm:items-center sm:ms-6">
                <x-dropdown align="right" width="48">
                    <x-slot name="trigger">
                        <button
                            class="inline-flex items-center px-3 py-2 border border-transparent text-white bg-gray-700 hover:text-white hover:bg-gray-600 rounded-md text-sm leading-4 font-medium focus:outline-none transition ease-in-out duration-150">
                            <div>{{ Auth::user()->name }}</div>

                            <div class="ms-1">
                                <svg class="fill-current h-4 w-4" xmlns="http://www.w3.org/2000/svg"
                                    viewBox="0 0 20 20">
                                    <path fill-rule="evenodd"
                                        d="M5.293 7.293a1 1 0 011.414 0L10 10.586l3.293-3.293a1 1 0 111.414 1.414l-4 4a1 1 0 01-1.414 0l-4-4a1 1 0 010-1.414z"
                                        clip-rule="evenodd" />
                                </svg>
                            </div>
                        </button>
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('PERFIL') }}
                        </x-dropdown-link>

                        <!-- Authentication -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')" onclick="event.preventDefault();
                                                this.closest('form').submit();">
                                {{ __('CERRAR SESIÓN') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </div>

            <!-- Hamburger -->
            <div class="-me-2 flex items-center sm:hidden">
                <button @click="open = ! open"
                    class="inline-flex items-center justify-center p-2 rounded-md text-white hover:text-white hover:bg-gray-700 focus:outline-none focus:bg-gray-700 focus:text-white transition duration-150 ease-in-out">
                    <svg class="h-6 w-6" stroke="currentColor" fill="none" viewBox="0 0 24 24">
                        <path :class="{'hidden': open, 'inline-flex': ! open }" class="inline-flex"
                            stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 6h16M4 12h16M4 18h16" />
                        <path :class="{'hidden': ! open, 'inline-flex': open }" class="hidden" stroke-linecap="round"
                            stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>
            </div>
        </div>
    </div>

    <!-- Responsive Navigation Menu -->
    <div :class="{'block': open, 'hidden': ! open}" class="hidden sm:hidden bg-gray-700">
        <div class="pt-2 pb-3 space-y-1 text-white">
            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                {{ __('Dashboard') }}
            </x-responsive-nav-link>
            @if(Auth::user()->role->name === 'Administrador')
                <x-responsive-nav-link :href="route('users.index')" :active="request()->routeIs('users.*')">
                    {{ __('Users') }}
                </x-responsive-nav-link>
            @endif

            @if(Auth::user()->role->name === 'Administrador' || Auth::user()->role->name === 'Empleado')
                <x-responsive-nav-link :href="route('events.index')" :active="request()->routeIs('events.*')">
                    {{ __('Events') }}
                </x-responsive-nav-link>
            @endif

            <x-responsive-nav-link :href="route('reservations.index')" :active="request()->routeIs('reservations.*')">
                {{ __('Reservations') }}
            </x-responsive-nav-link>

            @if(Auth::user()->role->name === 'Administrador')
                <x-responsive-nav-link :href="route('products.index')" :active="request()->routeIs('products.*')">
                    {{ __('Products') }}
                </x-responsive-nav-link>
            @endif

        </div>

        <!-- Responsive Settings Options -->
        <div class="pt-4 pb-1 border-t border-gray-600">
            <div class="px-4">
                <div class="font-medium text-base text-white">{{ Auth::user()->name }}</div>
                <div class="font-medium text-sm text-white">{{ Auth::user()->email }}</div>
            </div>

            <div class="mt-3 space-y-1">
                <x-responsive-nav-link :href="route('profile.edit')">
                    {{ __('Profile') }}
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