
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
                    src="https://images.unsplash.com/photo-1516483638261-f4dbaf036963?w=1000"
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

            {{-- Search Heading --}}
            <div class="mb-6">
                <h2 class="text-xl font-bold text-slate-900">
                    Find your perfect stay
                </h2>
                <p class="mt-1 text-sm text-slate-500">
                    Search for apartments in Al Hoceima.
                </p>
            </div>

            {{-- Search Fields --}}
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
    <section id="apartments" class="max-w-7xl mx-auto px-6 py-16">

        <div class="flex justify-between items-center mb-8">
            <div>
                <h2 class="text-3xl font-bold text-gray-800">
                    Featured Apartments
                </h2>
                <p class="text-gray-500 mt-2">
                    Discover our best places to stay.
                </p>
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse ($apartments as $apartment)

                <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                    @if ($apartment->photos->isNotEmpty())
                        <img
                            src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                            alt="{{ $apartment->title }}"
                            class="w-full h-56 object-cover"
                        >
                    @else
                        <div class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-500">
                            No image available
                        </div>
                    @endif

                    <div class="p-5">

                        <h3 class="text-xl font-bold text-gray-800">
                            {{ $apartment->title }}
                        </h3>

                        <p class="text-gray-500 mt-2">
                            {{ $apartment->neighborhood->name ?? 'Al Hoceima' }}
                        </p>

                        <p class="text-gray-600 mt-3">
                            {{ $apartment->beds }} beds ·
                            {{ $apartment->bathrooms }} bathrooms ·
                            {{ $apartment->max_guests }} guests
                        </p>

                        <div class="mt-4">
                            <span class="text-blue-600 font-bold text-xl">
                                {{ $apartment->price_per_night }} MAD
                            </span>
                            <span class="text-gray-500"> / night</span>
                        </div>

                    </div>
                </div>

            @empty

                <p class="text-gray-500 col-span-3">
                    No apartments available at the moment.
                </p>

            @endforelse

        </div>
    </section>


    {{-- Popular Neighborhoods --}}
    <section class="bg-gray-50 py-16">

        <div class="max-w-7xl mx-auto px-6">

            <div class="mb-8">
                <h2 class="text-3xl font-bold text-gray-800">
                    Explore Popular Neighborhoods
                </h2>

                <p class="text-gray-500 mt-2">
                    Discover the beautiful areas of Al Hoceima.
                </p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

                @forelse ($neighborhoods as $neighborhood)

                    <div class="bg-white rounded-2xl shadow-md overflow-hidden">

                        @if ($neighborhood->photo)
                            <img
                                src="{{ asset('storage/' . $neighborhood->photo) }}"
                                alt="{{ $neighborhood->name }}"
                                class="w-full h-52 object-cover"
                            >
                        @else
                            <div class="w-full h-52 bg-blue-100 flex items-center justify-center text-blue-600">
                                No image available
                            </div>
                        @endif

                        <div class="p-5">
                            <h3 class="text-xl font-bold text-gray-800">
                                {{ $neighborhood->name }}
                            </h3>

                            <p class="text-gray-500 mt-2">
                                {{ $neighborhood->description }}
                            </p>
                        </div>

                    </div>

                @empty

                    <p class="text-gray-500">
                        No neighborhoods available.
                    </p>

                @endforelse

            </div>

        </div>

    </section>

</x-app-layout>
