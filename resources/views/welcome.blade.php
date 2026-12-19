<!-- <!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BackHome</title>

    @viteReactRefresh
    @vite(['resources/css/app.css', 'resources/js/app.jsx'])
</head>
<body>
    <div id="root"></div>
</body>
</html> -->



<x-app-layout>
    <section class="bg-blue-600 text-white py-24">
        <div class="max-w-7xl mx-auto px-6 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-6">
                Find Your Perfect Summer Stay
            </h1>

            <p class="text-lg mb-8">
                Discover beautiful apartments in Al Hoceima.
            </p>

            <a href="#apartments"
               class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100">
                Explore Apartments
            </a>
        </div>
    </section>


    <!-- // Search ------------------------------- -->

    <!-- Search Form -->
    <section class="max-w-5xl mx-auto px-6 -mt-8 relative z-10">
        <form action="/flats" method="GET"
              class="bg-white p-6 rounded-2xl shadow-lg">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">

                <!-- Location -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Location
                    </label>
                    <select name="location"
                            class="w-full border-gray-300 rounded-lg">
                        <option value="">All neighborhoods</option>
                        <option value="Quemado">Quemado</option>
                        <option value="Cala Bonita">Cala Bonita</option>
                        <option value="Centre Ville">Centre Ville</option>
                        <option value="Sfiha">Sfiha</option>
                    </select>
                </div>

                <!-- Check-in -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Check-in
                    </label>
                    <input type="date" name="check_in"
                           class="w-full border-gray-300 rounded-lg">
                </div>

                <!-- Check-out -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Check-out
                    </label>
                    <input type="date" name="check_out"
                           class="w-full border-gray-300 rounded-lg">
                </div>

                <!-- Guests -->
                <div>
                    <label class="block text-sm font-semibold text-gray-700 mb-2">
                        Guests
                    </label>
                    <select name="guests"
                            class="w-full border-gray-300 rounded-lg">
                        @for ($i = 1; $i <= 10; $i++)
                            <option value="{{ $i }}">{{ $i }} Guests</option>
                        @endfor
                    </select>
                </div>

            </div>

            <button type="submit"
                    class="w-full mt-5 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
                Search Apartments
            </button>

        </form>
    </section>


    <!-- //------------------------------------------ -->

    
    <!-- Featured Apartments -->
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






    <!-- Popular Neighborhoods -->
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
