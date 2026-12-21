
<nav x-data="{ open: false }" class="bg-white border-b border-gray-100 shadow-sm">

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            {{-- Logo --}}
            <div class="flex items-center">
                <a href="{{ url('/') }}" class="text-2xl font-bold text-blue-600">
                    BackHome.
                </a>
            </div>

            {{-- Desktop Navigation --}}
            <div class="hidden sm:flex items-center gap-8">

                <a href="{{ url('/') }}" class="text-gray-700 hover:text-blue-600">
                    Home
                </a>

                <a href="{{ route('flats.index') }}" class="text-gray-700 hover:text-blue-600">
                    Explore Flats
                </a>

                @auth

                    {{-- OWNER --}}
                    @if(auth()->user()->hasRole('owner'))

                        <a href="{{ route('owner.dashboard') }}"
                           class="font-medium {{ request()->routeIs('owner.dashboard') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            Owner Dashboard
                        </a>

                        <a href="{{ route('owner.apartments.index') }}"
                           class="font-medium {{ request()->routeIs('owner.apartments.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            My Apartments
                        </a>

                        <a href="{{ route('owner.bookings.index') }}"
                           class="font-medium {{ request()->routeIs('owner.bookings.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            My Reservations
                        </a>

                    {{-- CLIENT --}}
                    @elseif(auth()->user()->hasRole('client'))

                        <a href="{{ route('dashboard') }}"
                           class="text-gray-700 hover:text-blue-600">
                            Dashboard
                        </a>

                        <a href="{{ route('client.bookings.index') }}"
                           class="font-medium {{ request()->routeIs('client.bookings.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            My Bookings
                        </a>

                    {{-- ADMIN --}}
                    @elseif(auth()->user()->hasRole('admin'))

                        <a href="{{ route('admin.dashboard') }}"
                           class="font-medium {{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            Admin Dashboard
                        </a>

                        <a href="{{ route('admin.owners.index') }}"
                           class="font-medium {{ request()->routeIs('admin.owners.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            Manage Owners
                        </a>

                        <a href="{{ route('admin.neighborhoods.index') }}"
                           class="font-medium {{ request()->routeIs('admin.neighborhoods.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            Manage Neighborhoods
                        </a>

                        <a href="{{ route('admin.amenities.index') }}"
                           class="font-medium {{ request()->routeIs('admin.amenities.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            Manage Amenities
                        </a>

                        <a href="{{ route('admin.bookings.index') }}"
                           class="font-medium {{ request()->routeIs('admin.bookings.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                            Manage Bookings
                        </a>

                    @endif

                    {{-- Profile --}}
                    <a href="{{ route('profile.edit') }}" class="text-gray-700 hover:text-blue-600">
                        Profile
                    </a>

                    {{-- Logout --}}
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700">
                            Logout
                        </button>
                    </form>

                @else

                    {{-- Guest Links --}}
                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Register
                    </a>

                @endauth

            </div>

            {{-- Mobile Menu Button --}}
            <div class="flex items-center sm:hidden">
                <button
                    @click="open = !open"
                    class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg"
                    aria-label="Toggle navigation menu">

                    <span x-show="!open">☰</span>
                    <span x-show="open">✕</span>

                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div
        x-show="open"
        x-transition
        class="sm:hidden border-t border-gray-100 p-4 space-y-3">

        <a href="{{ url('/') }}" class="block text-gray-700 hover:text-blue-600">
            Home
        </a>

        <a href="{{ route('flats.index') }}" class="block text-gray-700 hover:text-blue-600">
            Explore Flats
        </a>

        @auth

            {{-- OWNER MOBILE LINKS --}}
            @if(auth()->user()->hasRole('owner'))

                <a href="{{ route('owner.dashboard') }}"
                   class="block font-medium {{ request()->routeIs('owner.dashboard') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    Owner Dashboard
                </a>

                <a href="{{ route('owner.apartments.index') }}"
                   class="block font-medium {{ request()->routeIs('owner.apartments.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    My Apartments
                </a>

                <a href="{{ route('owner.bookings.index') }}"
                   class="block font-medium {{ request()->routeIs('owner.bookings.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    My Reservations
                </a>

            {{-- CLIENT MOBILE LINKS --}}
            @elseif(auth()->user()->hasRole('client'))

                <a href="{{ route('dashboard') }}"
                   class="block text-gray-700 hover:text-blue-600">
                    Dashboard
                </a>

                <a href="{{ route('client.bookings.index') }}"
                   class="block font-semibold {{ request()->routeIs('client.bookings.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    My Bookings
                </a>

            {{-- ADMIN MOBILE LINKS --}}
            @elseif(auth()->user()->hasRole('admin'))

                <a href="{{ route('admin.dashboard') }}"
                   class="block font-semibold {{ request()->routeIs('admin.dashboard') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    Admin Dashboard
                </a>

                <a href="{{ route('admin.owners.index') }}"
                   class="block font-semibold {{ request()->routeIs('admin.owners.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    Manage Owners
                </a>

                <a href="{{ route('admin.neighborhoods.index') }}"
                   class="block font-semibold {{ request()->routeIs('admin.neighborhoods.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    Manage Neighborhoods
                </a>

                <a href="{{ route('admin.amenities.index') }}"
                   class="block font-semibold {{ request()->routeIs('admin.amenities.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    Manage Amenities
                </a>

                <a href="{{ route('admin.bookings.index') }}"
                   class="block font-semibold {{ request()->routeIs('admin.bookings.*') ? 'text-blue-600' : 'text-gray-700 hover:text-blue-600' }}">
                    Manage Bookings
                </a>

            @endif

            {{-- Profile --}}
            <a href="{{ route('profile.edit') }}" class="block text-gray-700 hover:text-blue-600">
                Profile
            </a>

            {{-- Logout --}}
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-500 hover:text-red-700">
                    Logout
                </button>
            </form>

        @else

            {{-- Guest Mobile Links --}}
            <a href="{{ route('login') }}" class="block text-gray-700 hover:text-blue-600">
                Login
            </a>

            <a href="{{ route('register') }}" class="block text-blue-600 font-semibold">
                Register
            </a>

        @endauth

    </div>

</nav>
