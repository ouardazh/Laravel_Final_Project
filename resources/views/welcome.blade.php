<x-app-layout>
    

    {{-- Hero Section --}}
    <section class="max-w-7xl mx-auto px-6 sm:px-8 py-16 md:py-20">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-12 items-center">

            {{-- Hero Content --}}
            <div>
                <span class="inline-block bg-blue-50 text-blue-700 px-4 py-2 rounded-full text-sm font-semibold">
                    Discover Al Hoceima
                </span>

                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold text-slate-900 leading-tight mt-6">
                    Find your
                    <span class="text-blue-600"> perfect </span>
                    place to stay.
                </h1>

                <p class="text-gray-500 text-lg mt-6 leading-relaxed max-w-xl">
                    Discover beautiful apartments and unforgettable
                    stays in Al Hoceima. Your next home away from home
                    is waiting for you.
                </p>

                <a href="#apartments"
                   class="inline-block mt-8 bg-blue-600 text-white px-8 py-4 rounded-xl font-semibold shadow-lg shadow-blue-200 hover:bg-blue-700 transition duration-300">
                    Explore Apartments →
                </a>
            </div>

            {{-- Hero Image --}}
            <div class="relative">
                <img
                    src="https://upload.wikimedia.org/wikipedia/commons/8/82/Playa_quemado_Alhoceima_2024.jpg?utm_source=en.wikipedia.org&utm_campaign=index&utm_content=original"
                    alt="Mediterranean coastal destination"
                    class="w-full h-[320px] md:h-[420px] object-cover rounded-3xl shadow-xl"
                >

                <div class="absolute bottom-6 left-6 bg-white p-4 rounded-2xl shadow-lg">
                    <p class="text-gray-500 text-sm">Your destination</p>
                    <p class="font-bold text-slate-900 text-lg">
                        Al Hoceima, Morocco
                    </p>
                </div>
            </div>

        </div>
    </section>


    {{-- Search Form --}}
    <section class="relative z-10 mx-auto -mt-8 max-w-7xl px-5 pb-16">

        <form action="/flats" method="GET"
              class="rounded-2xl border border-slate-100 bg-white p-6 shadow-xl md:p-8">

            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Find your perfect stay
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Search for apartments in Al Hoceima.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-5 md:grid-cols-2 lg:grid-cols-5">

                {{-- Location --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Location
                    </label>

                    <select name="location"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">

                        <option value="">All neighborhoods</option>

                        <option value="Quemado" {{ request('location') == 'Quemado' ? 'selected' : '' }}>
                            Quemado
                        </option>

                        <option value="Cala Bonita" {{ request('location') == 'Cala Bonita' ? 'selected' : '' }}>
                            Cala Bonita
                        </option>

                        <option value="Centre Ville" {{ request('location') == 'Centre Ville' ? 'selected' : '' }}>
                            Centre Ville
                        </option>

                        <option value="Sfiha" {{ request('location') == 'Sfiha' ? 'selected' : '' }}>
                            Sfiha
                        </option>

                    </select>
                </div>

                {{-- Check-in --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Check-in
                    </label>

                    <input
                        type="date"
                        name="check_in"
                        value="{{ request('check_in') }}"
                        min="{{ now()->toDateString() }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Check-out --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Check-out
                    </label>

                    <input
                        type="date"
                        name="check_out"
                        value="{{ request('check_out') }}"
                        min="{{ request('check_in') ?: now()->toDateString() }}"
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                    >
                </div>

                {{-- Guests --}}
                <div>
                    <label class="mb-2 block text-sm font-semibold text-slate-700">
                        Guests
                    </label>

                    <select name="guests"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100">

                        @for ($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}"
                                {{ request('guests', 1) == $i ? 'selected' : '' }}>
                                {{ $i }} {{ $i === 1 ? 'Guest' : 'Guests' }}
                            </option>
                        @endfor

                    </select>
                </div>

                {{-- Search Button --}}
                <div class="flex items-end">
                    <button
                        type="submit"
                        class="w-full rounded-xl bg-blue-600 px-5 py-3 font-semibold text-white shadow-md transition duration-300 hover:-translate-y-0.5 hover:bg-blue-700 hover:shadow-lg">
                        Search Apartments
                    </button>
                </div>

            </div>

        </form>

    </section>


    {{-- Featured Apartments --}}
    <section id="apartments" class="bg-slate-50 px-6 py-20">

        <div class="mx-auto max-w-7xl">

            {{-- Section Heading --}}
            <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-end">

                <div>
                    <span class="font-semibold text-blue-600">
                        DISCOVER YOUR NEXT STAY
                    </span>

                    <h2 class="mt-2 text-3xl font-bold text-slate-900 md:text-4xl">
                        Featured Apartments
                    </h2>

                    <p class="mt-3 max-w-xl text-slate-500">
                        Explore our handpicked apartments and enjoy
                        unforgettable moments in Al Hoceima.
                    </p>
                </div>

                <a href="{{ route('flats.index') }}"
                   class="w-fit rounded-xl border border-blue-600 px-5 py-3 font-semibold text-blue-600 transition hover:bg-blue-600 hover:text-white">
                    View All Apartments
                </a>

            </div>


            {{-- Apartment Cards --}}
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">

                @forelse ($apartments as $apartment)

                    <div class="group overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        {{-- Apartment Image --}}
                        <div class="relative overflow-hidden">

                            @if ($apartment->photos->isNotEmpty())
                                <img
                                    src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                                    alt="{{ $apartment->title }}"
                                    class="h-64 w-full object-cover transition duration-500 group-hover:scale-105"
                                >
                            @else
                                <div class="flex h-64 w-full items-center justify-center bg-slate-200 text-slate-500">
                                    No image available
                                </div>
                            @endif

                            {{-- Featured Badge --}}
                            <span class="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-sm font-semibold text-blue-600 shadow-sm">
                                Featured
                            </span>

                            {{-- Favorite Heart --}}
                            @auth
                                @if (auth()->user()->hasRole('client'))

                                    @php
                                        $isFavorite = auth()->user()
                                            ->favorites
                                            ->contains('id', $apartment->id);
                                    @endphp

                                    <div class="absolute right-4 top-4 z-10">

                                        @if ($isFavorite)

                                            {{-- Remove Favorite --}}
                                            <form action="{{ route('client.favorites.destroy', $apartment) }}"
                                                  method="POST">
                                                @csrf
                                                @method('DELETE')

                                                <button type="submit"
                                                        title="Remove from favorites"
                                                        class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-md transition hover:scale-110 hover:bg-red-50">

                                                    <svg class="h-6 w-6 text-red-500"
                                                         fill="currentColor"
                                                         viewBox="0 0 24 24">
                                                        <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                                                        2 5.42 4.42 3 7.5 3c1.74 0 3.41.81
                                                        4.5 2.09C13.09 3.81 14.76 3
                                                        16.5 3 19.58 3 22 5.42 22 8.5c0
                                                        3.78-3.4 6.86-8.55 11.54L12 21.35z"/>
                                                    </svg>

                                                </button>
                                            </form>

                                        @else

                                            {{-- Add Favorite --}}
                                            <form action="{{ route('client.favorites.store', $apartment) }}"
                                                  method="POST">
                                                @csrf

                                                <button type="submit"
                                                        title="Add to favorites"
                                                        class="flex h-11 w-11 items-center justify-center rounded-full bg-white shadow-md transition hover:scale-110 hover:bg-red-50">

                                                    <svg class="h-6 w-6 text-gray-500 transition hover:text-red-500"
                                                         fill="none"
                                                         stroke="currentColor"
                                                         stroke-width="1.8"
                                                         viewBox="0 0 24 24">
                                                        <path stroke-linecap="round"
                                                              stroke-linejoin="round"
                                                              d="M20.84 4.61a5.5 5.5 0 00-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 00-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 000-7.78z"/>
                                                    </svg>

                                                </button>
                                            </form>

                                        @endif

                                    </div>

                                @endif
                            @endauth

                        </div>


                        {{-- Apartment Information --}}
                        <div class="p-5">

                            {{-- Location --}}
                            <div class="mb-3 flex items-center justify-between gap-3">

                                <span class="text-sm text-slate-500">
                                    {{ $apartment->neighborhood->name ?? 'Al Hoceima' }}
                                </span>

                                <span class="shrink-0 rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-600">
                                    Al Hoceima
                                </span>

                            </div>


                            {{-- Title --}}
                            <h3 class="text-xl font-bold text-slate-900">
                                {{ $apartment->title }}
                            </h3>


                            {{-- Apartment Features --}}
                            <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-500">

                                <span>
                                    👥 {{ $apartment->max_guests }} Guests
                                </span>

                                <span>
                                    🛏️ {{ $apartment->beds }} Beds
                                </span>

                                <span>
                                    🚿 {{ $apartment->bathrooms }} Bathrooms
                                </span>

                            </div>


                            {{-- Price and Details --}}
                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4 gap-3">

                                <p class="text-lg font-bold text-blue-600">
                                    {{ $apartment->price_per_night }} MAD

                                    <span class="text-sm font-normal text-slate-500">
                                        / night
                                    </span>
                                </p>

                                <a href="{{ route('flats.show', $apartment) }}"
                                   class="shrink-0 rounded-lg bg-blue-600 px-4 py-2 font-semibold text-white transition hover:bg-blue-700">
                                    View Details
                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full rounded-2xl bg-white p-10 text-center shadow-sm">
                        <p class="text-slate-500">
                            No apartments available at the moment.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

    </section>


    {{-- Popular Neighborhoods --}}
    <section id="neighborhoods" class="bg-slate-50 px-6 py-20">

        <div class="mx-auto max-w-7xl">

            {{-- Section Heading --}}
            <div class="mb-10">

                <span class="font-semibold text-blue-600">
                    EXPLORE AL HOCEIMA
                </span>

                <h2 class="mt-2 text-3xl font-bold text-slate-900 md:text-4xl">
                    Explore Popular Neighborhoods
                </h2>

                <p class="mt-3 max-w-xl text-slate-500">
                    Discover the beautiful neighborhoods of Al Hoceima
                    and find the perfect location for your next stay.
                </p>

            </div>


            {{-- Neighborhood Cards --}}
            <div class="grid grid-cols-1 gap-8 md:grid-cols-2 lg:grid-cols-3">

                @forelse ($neighborhoods as $neighborhood)

                    <div class="group overflow-hidden rounded-2xl bg-white shadow-sm transition duration-300 hover:-translate-y-2 hover:shadow-xl">

                        {{-- Neighborhood Image --}}
                        <div class="relative overflow-hidden">

                            @if ($neighborhood->photo)

                                <img
                                    src="{{ asset('storage/' . $neighborhood->photo) }}"
                                    alt="{{ $neighborhood->name }}"
                                    class="h-64 w-full object-cover transition duration-500 group-hover:scale-105"
                                >

                            @else

                                <div class="flex h-64 w-full items-center justify-center bg-blue-50 text-blue-600">
                                    No image available
                                </div>

                            @endif

                            {{-- Badge --}}
                            <span class="absolute left-4 top-4 rounded-full bg-white px-3 py-1 text-sm font-semibold text-blue-600 shadow-sm">
                                Popular Area
                            </span>

                        </div>


                        {{-- Neighborhood Information --}}
                        <div class="p-5">

                            <h3 class="text-xl font-bold text-slate-900">
                                {{ $neighborhood->name }}
                            </h3>

                            <p class="mt-3 min-h-[48px] leading-relaxed text-slate-500">
                                {{ $neighborhood->description }}
                            </p>

                            {{-- Bottom Decoration --}}
                            <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">

                                <span class="text-sm font-medium text-slate-500">
                                    Al Hoceima, Morocco
                                </span>

                                <a href="{{ route('flats.index', ['location' => $neighborhood->name]) }}"
                                   class="font-semibold text-blue-600 transition hover:text-blue-700">
                                    Discover →
                                </a>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full rounded-2xl bg-white p-10 text-center shadow-sm">
                        <p class="text-slate-500">
                            No neighborhoods available.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>

    </section>

</x-app-layout>
