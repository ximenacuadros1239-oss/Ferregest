<nav x-data="{ open: false }" class="bg-white border-b border-gray-100">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <div class="flex">

                <div class="shrink-0 flex items-center">
                    <a href="{{ route('dashboard') }}"
                       class="font-bold text-2xl text-orange-600">
                        FERREGEST
                    </a>
                </div>

                <div class="hidden space-x-8 sm:-my-px sm:ms-10 sm:flex">

                    <x-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                        Dashboard
                    </x-nav-link>

                    <x-nav-link :href="route('productos.index')" :active="request()->routeIs('productos.*')">
                        Productos
                    </x-nav-link>

                    @if(Auth::user()->role_id == 1)

    <x-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
        Categorías
    </x-nav-link>

    <x-nav-link :href="route('proveedores.index')" :active="request()->routeIs('proveedores.*')">
        Proveedores
    </x-nav-link>

    <x-nav-link :href="route('reportes.ventas')" :active="request()->routeIs('reportes.*')">
        Reporte Ventas
    </x-nav-link>

@endif

                    @if(Auth::user()->role_id == 3)

                        <x-nav-link :href="route('carrito.index')" :active="request()->routeIs('carrito.*')">
                            Carrito
                        </x-nav-link>

                        <x-nav-link :href="route('pedidos.index')" :active="request()->routeIs('pedidos.*')">
                            Mis Pedidos
                        </x-nav-link>

                    @endif

                </div>
            </div>

            <div class="hidden sm:flex sm:items-center sm:ms-6">

                <span class="mr-4 text-sm text-gray-600">

                    @if(Auth::user()->role_id == 1)
                        👑 Administrador
                    @elseif(Auth::user()->role_id == 2)
                        🏪 Vendedor
                    @else
                        🛒 Cliente
                    @endif

                </span>

                <x-dropdown align="right" width="48">

                    <x-slot name="trigger">

                        <button class="inline-flex items-center px-3 py-2 border border-transparent text-sm leading-4 font-medium rounded-md text-gray-500 bg-white hover:text-gray-700">
                            <div>{{ Auth::user()->name }}</div>
                        </button>

                    </x-slot>

                    <x-slot name="content">

                        <x-dropdown-link :href="route('profile.edit')">
                            Perfil
                        </x-dropdown-link>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf

                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault();
                                         this.closest('form').submit();">
                                Cerrar sesión
                            </x-dropdown-link>

                        </form>

                    </x-slot>

                </x-dropdown>

            </div>

            <div class="-me-2 flex items-center sm:hidden">

                <button @click="open = ! open"
                        class="p-2 rounded-md text-gray-400">
                    ☰
                </button>

            </div>

        </div>
    </div>

    <div :class="{'block': open, 'hidden': ! open}"
         class="hidden sm:hidden">

        <div class="pt-2 pb-3 space-y-1">

            <x-responsive-nav-link :href="route('dashboard')" :active="request()->routeIs('dashboard')">
                Dashboard
            </x-responsive-nav-link>

            <x-responsive-nav-link :href="route('productos.index')" :active="request()->routeIs('productos.*')">
                Productos
            </x-responsive-nav-link>

            @if(Auth::user()->role_id == 1)

    <x-responsive-nav-link :href="route('categorias.index')" :active="request()->routeIs('categorias.*')">
        Categorías
    </x-responsive-nav-link>

    <x-responsive-nav-link :href="route('proveedores.index')" :active="request()->routeIs('proveedores.*')">
        Proveedores
    </x-responsive-nav-link>

    <x-responsive-nav-link :href="route('reportes.ventas')" :active="request()->routeIs('reportes.*')">
        Reporte Ventas
    </x-responsive-nav-link>

@endif

            @if(Auth::user()->role_id == 3)

                <x-responsive-nav-link :href="route('carrito.index')" :active="request()->routeIs('carrito.*')">
                    Carrito
                </x-responsive-nav-link>

                <x-responsive-nav-link :href="route('pedidos.index')" :active="request()->routeIs('pedidos.*')">
                    Mis Pedidos
                </x-responsive-nav-link>

            @endif

        </div>

        <div class="pt-4 pb-1 border-t border-gray-200">

            <div class="px-4">
                <div class="font-medium text-base text-gray-800">
                    {{ Auth::user()->name }}
                </div>

                <div class="font-medium text-sm text-gray-500">
                    {{ Auth::user()->email }}
                </div>
            </div>

            <div class="mt-3 space-y-1">

                <x-responsive-nav-link :href="route('profile.edit')">
                    Perfil
                </x-responsive-nav-link>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf

                    <x-responsive-nav-link :href="route('logout')"
                        onclick="event.preventDefault();
                                 this.closest('form').submit();">
                        Cerrar sesión
                    </x-responsive-nav-link>

                </form>

            </div>

        </div>

    </div>

</nav>