
@auth
    @if(auth()->user()->hasRole('admin'))

        {{-- ADMIN: TWO NAVBARS --}}
        <div x-data="{ open: false }" class="sticky top-0 z-50 w-full">

            {{-- FIRST NAVBAR --}}
            <nav class="border-b border-gray-100 bg-white/95 backdrop-blur-md">
                <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8 lg:px-10">

                    {{-- Logo --}}
                    <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-1">
                        <span class="text-2xl font-extrabold tracking-tight text-blue-700 sm:text-3xl">
                            BlueNest
                        </span>
                        <span class="text-3xl font-extrabold text-cyan-500">.</span>
                    </a>

                    {{-- Home & Explore --}}
                    <div class="hidden items-center gap-7 md:flex">
                        <a href="{{ url('/') }}"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->is('/') ? 'text-blue-700' : 'text-gray-600' }}">
                            Home
                        </a>

                        <a href="{{ route('flats.index') }}"
                           class="font-medium transition hover:text-cyan-500 {{ request()->routeIs('flats.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            Explore Flats
                        </a>
                    </div>

                    {{-- Profile & Logout --}}
                    <div class="hidden items-center gap-3 md:flex">
                        <a href="{{ route('profile.edit') }}"
                           class="rounded-full px-4 py-2.5 font-semibold text-gray-700 transition hover:bg-blue-50 hover:text-blue-700">
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="rounded-full px-5 py-2.5 font-semibold text-red-500 transition hover:bg-red-50 hover:text-red-700">
                                Logout
                            </button>
                        </form>
                    </div>

                    {{-- Mobile Button --}}
                    <button type="button"
                            @click="open = !open"
                            class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-700 md:hidden"
                            :aria-expanded="open.toString()"
                            aria-label="Toggle navigation menu">

                        <svg x-show="!open" class="h-6 w-6" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>

                        <svg x-show="open" x-cloak class="h-6 w-6" fill="none"
                             stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                  stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
            </nav>

            {{-- SECOND NAVBAR: ADMIN LINKS --}}
            <nav class="border-b border-gray-100 bg-white shadow-sm">
                <div class="mx-auto max-w-7xl px-5 sm:px-8 lg:px-10">

                    {{-- Desktop Admin Links --}}
                    <div class="hidden min-h-[68px] items-center justify-center gap-8 px-4 md:flex">

                        <a href="{{ route('admin.dashboard') }}"
                           class="whitespace-nowrap px-3 py-5 text-sm font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.dashboard') ? 'border-b-2 border-blue-600 text-blue-700' : 'text-gray-600' }}">
                            Admin Dashboard
                        </a>

                        <a href="{{ route('admin.owners.index') }}"
                           class="whitespace-nowrap px-3 py-5 text-sm font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.owners.*') ? 'border-b-2 border-blue-600 text-blue-700' : 'text-gray-600' }}">
                            Manage Owners
                        </a>

                        <a href="{{ route('admin.flats.index') }}"
                           class="whitespace-nowrap px-3 py-5 text-sm font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.flats.*') ? 'border-b-2 border-blue-600 text-blue-700' : 'text-gray-600' }}">
                            Manage Flats
                        </a>

                        <a href="{{ route('admin.neighborhoods.index') }}"
                           class="whitespace-nowrap px-3 py-5 text-sm font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.neighborhoods.*') ? 'border-b-2 border-blue-600 text-blue-700' : 'text-gray-600' }}">
                            Manage Neighborhoods
                        </a>

                        <a href="{{ route('admin.amenities.index') }}"
                           class="whitespace-nowrap px-3 py-5 text-sm font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.amenities.*') ? 'border-b-2 border-blue-600 text-blue-700' : 'text-gray-600' }}">
                            Manage Amenities
                        </a>

                        <a href="{{ route('admin.bookings.index') }}"
                           class="whitespace-nowrap px-3 py-5 text-sm font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.bookings.*') ? 'border-b-2 border-blue-600 text-blue-700' : 'text-gray-600' }}">
                            Manage Bookings
                        </a>
                    </div>

                    {{-- Mobile Admin Links --}}
                    <div x-show="open" x-transition x-cloak
                         class="flex flex-col gap-4 border-t border-gray-100 bg-white py-5 md:hidden">

                        <a @click="open = false"
                           href="{{ route('admin.dashboard') }}"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.dashboard') ? 'text-blue-700' : 'text-gray-600' }}">
                            Admin Dashboard
                        </a>

                        <a @click="open = false"
                           href="{{ route('admin.owners.index') }}"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.owners.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            Manage Owners
                        </a>

                        <a @click="open = false"
                           href="{{ route('admin.flats.index') }}"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.flats.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            Manage Flats
                        </a>

                        <a @click="open = false"
                           href="{{ route('admin.neighborhoods.index') }}"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.neighborhoods.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            Manage Neighborhoods
                        </a>

                        <a @click="open = false"
                           href="{{ route('admin.amenities.index') }}"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.amenities.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            Manage Amenities
                        </a>

                        <a @click="open = false"
                           href="{{ route('admin.bookings.index') }}"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('admin.bookings.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            Manage Bookings
                        </a>

                        <div class="my-2 border-t border-gray-100"></div>

                        <a @click="open = false"
                           href="{{ url('/') }}"
                           class="font-medium text-gray-600 transition hover:text-cyan-500">
                            Home
                        </a>

                        <a @click="open = false"
                           href="{{ route('flats.index') }}"
                           class="font-medium text-gray-600 transition hover:text-cyan-500">
                            Explore Flats
                        </a>

                        <a @click="open = false"
                           href="{{ route('profile.edit') }}"
                           class="font-medium text-gray-700">
                            Profile
                        </a>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-full border border-red-200 py-3 text-center font-semibold text-red-500 transition hover:bg-red-50">
                                Logout
                            </button>
                        </form>
                    </div>
                </div>
            </nav>
        </div>

    @else

        {{-- ORIGINAL NAVBAR: OWNER AND CLIENT --}}
        <nav x-data="{ open: false }"
             class="sticky top-0 z-50 w-full border-b border-gray-100 bg-white/95 backdrop-blur-md">

            <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8 lg:px-10">

                {{-- Logo --}}
                <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-1">
                    <span class="text-2xl font-extrabold tracking-tight text-blue-700 sm:text-3xl">
                        BlueNest
                    </span>
                    <span class="text-3xl font-extrabold text-cyan-500">.</span>
                </a>

                {{-- Desktop Navigation --}}
                <div class="hidden items-center gap-5 xl:gap-7 md:flex">

                    <a href="{{ url('/') }}"
                       class="font-semibold transition hover:text-cyan-500 {{ request()->is('/') ? 'text-blue-700' : 'text-gray-600' }}">
                        Home
                    </a>

                    <a href="{{ route('flats.index') }}"
                       class="font-medium transition hover:text-cyan-500 {{ request()->routeIs('flats.*') ? 'text-blue-700' : 'text-gray-600' }}">
                        Explore Flats
                    </a>

                    @if(auth()->user()->hasRole('owner'))

                        <a href="{{ route('owner.dashboard') }}"
                           class="whitespace-nowrap font-medium transition hover:text-cyan-500 {{ request()->routeIs('owner.dashboard') ? 'text-blue-700' : 'text-gray-600' }}">
                            Owner Dashboard
                        </a>

                        <a href="{{ route('owner.apartments.index') }}"
                           class="whitespace-nowrap font-medium transition hover:text-cyan-500 {{ request()->routeIs('owner.apartments.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Apartments
                        </a>

                        <a href="{{ route('owner.bookings.index') }}"
                           class="whitespace-nowrap font-medium transition hover:text-cyan-500 {{ request()->routeIs('owner.bookings.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Reservations
                        </a>

                    @elseif(auth()->user()->hasRole('client'))

                        <a href="{{ route('dashboard') }}"
                           class="whitespace-nowrap font-medium transition hover:text-cyan-500 {{ request()->routeIs('dashboard') ? 'text-blue-700' : 'text-gray-600' }}">
                            Dashboard
                        </a>

                        <a href="{{ route('client.bookings.index') }}"
                           class="whitespace-nowrap font-medium transition hover:text-cyan-500 {{ request()->routeIs('client.bookings.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Bookings
                        </a>

                        <a href="{{ route('client.favorites.index') }}"
                           class="whitespace-nowrap font-medium transition hover:text-cyan-500 {{ request()->routeIs('client.favorites.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Favorites
                        </a>

                    @endif
                </div>

                {{-- Desktop Auth Buttons --}}
                <div class="hidden shrink-0 items-center gap-3 md:flex">

                    <a href="{{ route('profile.edit') }}"
                       class="rounded-full px-4 py-2.5 font-semibold text-gray-700 transition hover:bg-blue-50 hover:text-blue-700">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="rounded-full px-5 py-2.5 font-semibold text-red-500 transition hover:bg-red-50 hover:text-red-700">
                            Logout
                        </button>
                    </form>
                </div>

                {{-- Mobile Menu Button --}}
                <button type="button"
                        @click="open = !open"
                        class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-gray-200 text-gray-700 transition hover:bg-blue-50 md:hidden"
                        aria-label="Toggle navigation menu"
                        :aria-expanded="open.toString()">

                    <svg x-show="!open" class="h-6 w-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>

                    <svg x-show="open" x-cloak class="h-6 w-6" fill="none"
                         stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                              stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            {{-- Mobile Navigation --}}
            <div x-show="open" x-transition x-cloak
                 class="border-t border-gray-100 bg-white px-5 py-5 shadow-lg md:hidden">

                <div class="flex flex-col gap-4">

                    <a href="{{ url('/') }}"
                       @click="open = false"
                       class="font-semibold transition hover:text-cyan-500 {{ request()->is('/') ? 'text-blue-700' : 'text-gray-600' }}">
                        Home
                    </a>

                    <a href="{{ route('flats.index') }}"
                       @click="open = false"
                       class="font-medium text-gray-600 transition hover:text-cyan-500">
                        Explore Flats
                    </a>

                    @if(auth()->user()->hasRole('owner'))

                        <a href="{{ route('owner.dashboard') }}"
                           @click="open = false"
                           class="font-medium transition hover:text-cyan-500 {{ request()->routeIs('owner.dashboard') ? 'text-blue-700' : 'text-gray-600' }}">
                            Owner Dashboard
                        </a>

                        <a href="{{ route('owner.apartments.index') }}"
                           @click="open = false"
                           class="font-medium transition hover:text-cyan-500 {{ request()->routeIs('owner.apartments.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Apartments
                        </a>

                        <a href="{{ route('owner.bookings.index') }}"
                           @click="open = false"
                           class="font-medium transition hover:text-cyan-500 {{ request()->routeIs('owner.bookings.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Reservations
                        </a>

                    @elseif(auth()->user()->hasRole('client'))

                        <a href="{{ route('dashboard') }}"
                           @click="open = false"
                           class="font-medium text-gray-600 transition hover:text-cyan-500">
                            Dashboard
                        </a>

                        <a href="{{ route('client.bookings.index') }}"
                           @click="open = false"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('client.bookings.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Bookings
                        </a>

                        <a href="{{ route('client.favorites.index') }}"
                           @click="open = false"
                           class="font-semibold transition hover:text-cyan-500 {{ request()->routeIs('client.favorites.*') ? 'text-blue-700' : 'text-gray-600' }}">
                            My Favorites
                        </a>

                    @endif

                    <div class="my-2 border-t border-gray-100"></div>

                    <a href="{{ route('profile.edit') }}"
                       @click="open = false"
                       class="font-medium text-gray-700 transition hover:text-blue-600">
                        Profile
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit"
                                class="w-full rounded-full border border-red-200 py-3 text-center font-semibold text-red-500 transition hover:bg-red-50">
                            Logout
                        </button>
                    </form>
                </div>
            </div>
        </nav>

    @endif

@else

    {{-- GUEST NAVBAR --}}
    <nav x-data="{ open: false }"
         class="sticky top-0 z-50 w-full border-b border-gray-100 bg-white/95 backdrop-blur-md">

        <div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4 sm:px-8 lg:px-10">

            {{-- Logo --}}
            <a href="{{ url('/') }}" class="flex shrink-0 items-center gap-1">
                <span class="text-2xl font-extrabold tracking-tight text-blue-700 sm:text-3xl">
                    BlueNest
                </span>
                <span class="text-3xl font-extrabold text-cyan-500">.</span>
            </a>

            {{-- Desktop Links --}}
            <div class="hidden items-center gap-7 md:flex">

                <a href="{{ url('/') }}"
                   class="font-semibold transition hover:text-cyan-500 {{ request()->is('/') ? 'text-blue-700' : 'text-gray-600' }}">
                    Home
                </a>

                <a href="{{ route('flats.index') }}"
                   class="font-medium transition hover:text-cyan-500 {{ request()->routeIs('flats.*') ? 'text-blue-700' : 'text-gray-600' }}">
                    Explore Flats
                </a>
            </div>

            {{-- Desktop Auth --}}
            <div class="hidden items-center gap-3 md:flex">

                <a href="{{ route('login') }}"
                   class="rounded-full px-5 py-2.5 font-semibold text-gray-700 transition hover:bg-blue-50 hover:text-blue-700">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="rounded-full bg-blue-600 px-6 py-2.5 font-semibold text-white shadow-md shadow-blue-600/20 transition hover:-translate-y-0.5 hover:bg-blue-700">
                    Register
                </a>
            </div>

            {{-- Mobile Button --}}
            <button type="button"
                    @click="open = !open"
                    class="flex h-10 w-10 items-center justify-center rounded-xl border border-gray-200 text-gray-700 md:hidden"
                    aria-label="Toggle navigation menu">

                <svg x-show="!open" class="h-6 w-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                </svg>

                <svg x-show="open" x-cloak class="h-6 w-6" fill="none"
                     stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round"
                          stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>

        {{-- Guest Mobile Menu --}}
        <div x-show="open" x-transition x-cloak
             class="border-t border-gray-100 bg-white px-5 py-5 shadow-lg md:hidden">

            <div class="flex flex-col gap-4">

                <a href="{{ url('/') }}"
                   @click="open = false"
                   class="font-semibold text-gray-600 transition hover:text-cyan-500">
                    Home
                </a>

                <a href="{{ route('flats.index') }}"
                   @click="open = false"
                   class="font-medium text-gray-600 transition hover:text-cyan-500">
                    Explore Flats
                </a>

                <div class="my-2 border-t border-gray-100"></div>

                <a href="{{ route('login') }}"
                   @click="open = false"
                   class="rounded-full border border-blue-600 py-3 text-center font-semibold text-blue-600 transition hover:bg-blue-50">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   @click="open = false"
                   class="rounded-full bg-blue-600 py-3 text-center font-semibold text-white transition hover:bg-blue-700">
                    Register
                </a>
            </div>
        </div>
    </nav>

@endauth
