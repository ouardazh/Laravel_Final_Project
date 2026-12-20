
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

                    @if(auth()->user()->hasRole('owner'))

                        <a href="{{ route('owner.dashboard') }}"
                           class="text-gray-700 hover:text-blue-600 font-medium">
                            Owner Dashboard
                        </a>

                        <a href="{{ route('owner.apartments.index') }}"
                           class="text-gray-700 hover:text-blue-600 font-medium">
                            My Apartments
                        </a>

                        <a href="{{ route('owner.bookings.index') }}"
                           class="text-gray-700 hover:text-blue-600 font-medium">
                            My Reservations
                        </a>

                    @else

                        <a href="{{ route('dashboard') }}"
                           class="text-gray-700 hover:text-blue-600">
                            Dashboard
                        </a>

                    @endif

                    <a href="{{ route('profile.edit') }}"
                       class="text-gray-700 hover:text-blue-600">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700">
                            Logout
                        </button>
                    </form>

                @else

                    <a href="{{ route('login') }}" class="text-gray-700 hover:text-blue-600">
                        Login
                    </a>

                    <a href="{{ route('register') }}"
                       class="bg-blue-600 text-white px-5 py-2 rounded-lg hover:bg-blue-700">
                        Register
                    </a>

                @endauth

            </div>

            {{-- Mobile Button --}}
            <div class="flex items-center sm:hidden">
                <button @click="open = !open"
                        class="p-2 text-gray-600 hover:bg-gray-100 rounded-lg">
                    <span x-show="!open">☰</span>
                    <span x-show="open">✕</span>
                </button>
            </div>

        </div>
    </div>

    {{-- Mobile Navigation --}}
    <div x-show="open" x-transition class="sm:hidden border-t p-4 space-y-3">

        <a href="{{ url('/') }}" class="block text-gray-700">
            Home
        </a>

        <a href="{{ route('flats.index') }}" class="block text-gray-700">
            Explore Flats
        </a>

        @auth

            @if(auth()->user()->hasRole('owner'))

                <a href="{{ route('owner.dashboard') }}"
                   class="block text-gray-700 font-medium">
                    Owner Dashboard
                </a>

                <a href="{{ route('owner.apartments.index') }}"
                   class="block text-gray-700 font-medium">
                    My Apartments
                </a>

                <a href="{{ route('owner.bookings.index') }}"
                   class="block text-gray-700 font-medium">
                    My Reservations
                </a>

            @else

                <a href="{{ route('dashboard') }}" class="block text-gray-700">
                    Dashboard
                </a>

            @endif

            <a href="{{ route('profile.edit') }}" class="block text-gray-700">
                Profile
            </a>

            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="text-red-500">
                    Logout
                </button>
            </form>

        @else

            <a href="{{ route('login') }}" class="block text-gray-700">
                Login
            </a>

            <a href="{{ route('register') }}" class="block text-blue-600 font-semibold">
                Register
            </a>

        @endauth

    </div>
</nav>
