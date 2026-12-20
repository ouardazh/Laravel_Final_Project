
<x-app-layout>

    <section class="max-w-7xl mx-auto px-6 py-12">

        <!-- Page Header -->
        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                Explore Apartments
            </h1>

            <p class="text-gray-500 mt-2">
                Find your perfect summer stay in Al Hoceima.
            </p>
        </div>

        <!-- Search Filters -->
        <form action="{{ route('flats.index') }}"
              method="GET"
              class="bg-white p-6 rounded-2xl shadow-md mb-10">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5">

                <!-- Neighborhood -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Neighborhood
                    </label>

                    <select name="location"
                            class="w-full rounded-lg border-gray-300">

                        <option value="">All neighborhoods</option>

                        @foreach ($neighborhoods as $neighborhood)
                            <option value="{{ $neighborhood->name }}"
                                @selected(request('location') == $neighborhood->name)>
                                {{ $neighborhood->name }}
                            </option>
                        @endforeach

                    </select>
                </div>

                <!-- Check-in -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Check-in
                    </label>

                    <input
                        type="date"
                        name="check_in"
                        min="{{ date('Y-m-d') }}"
                        value="{{ request('check_in') }}"
                        class="w-full rounded-lg border-gray-300"
                    >
                </div>

                <!-- Check-out -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Check-out
                    </label>

                    <input
                        type="date"
                        name="check_out"
                        min="{{ date('Y-m-d') }}"
                        value="{{ request('check_out') }}"
                        class="w-full rounded-lg border-gray-300"
                    >
                </div>

                <!-- Guests -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Guests
                    </label>

                    <input
                        type="number"
                        name="guests"
                        min="1"
                        value="{{ request('guests') }}"
                        placeholder="Number of guests"
                        class="w-full rounded-lg border-gray-300"
                    >
                </div>

                <!-- Maximum Price -->
                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Maximum price (MAD)
                    </label>

                    <input
                        type="number"
                        name="max_price"
                        min="1"
                        value="{{ request('max_price') }}"
                        placeholder="Maximum price"
                        class="w-full rounded-lg border-gray-300"
                    >
                </div>

                <!-- Search Button -->
                <div class="flex items-end">
                    <button
                        type="submit"
                        class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition"
                    >
                        Search Apartments
                    </button>
                </div>

            </div>

            <!-- Amenities Filter -->
            <div class="mt-7 border-t border-gray-200 pt-6">

                <h3 class="text-sm font-semibold text-gray-900 mb-4">
                    Amenities
                </h3>

                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">

                    @foreach ($amenities as $amenity)

                        <label class="flex items-center gap-2 text-gray-700">

                            <input
                                type="checkbox"
                                name="amenities[]"
                                value="{{ $amenity->id }}"
                                @checked(in_array(
                                    $amenity->id,
                                    array_map('intval', (array) request('amenities', []))
                                ))
                                class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                            >

                            <span>{{ $amenity->name }}</span>

                        </label>

                    @endforeach

                </div>

            </div>

            <!-- Clear Filters -->
            <div class="mt-5 text-right">
                <a href="{{ route('flats.index') }}"
                   class="text-sm text-blue-600 hover:text-blue-800 font-medium">
                    Clear all filters
                </a>
            </div>

        </form>

        <!-- Results Header -->
        <div class="flex justify-between items-center mb-6">

            <h2 class="text-xl font-bold text-gray-800">
                Available Apartments
            </h2>

            <span class="text-gray-500">
                {{ $apartments->total() }} apartments found
            </span>

        </div>

        <!-- Apartments Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse ($apartments as $apartment)

                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">

                    <!-- Apartment Image -->
                    <a href="{{ route('flats.show', $apartment->id) }}">

                        @if ($apartment->photos->isNotEmpty())

                            <img
                                src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                                alt="{{ $apartment->title }}"
                                class="w-full h-56 object-cover hover:scale-105 transition duration-300"
                            >

                        @else

                            <div class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-500">
                                No image available
                            </div>

                        @endif

                    </a>

                    <!-- Apartment Information -->
                    <div class="p-5">

                        <!-- Apartment Title -->
                        <h3 class="text-xl font-bold text-gray-900">

                            <a href="{{ route('flats.show', $apartment->id) }}"
                               class="hover:text-blue-600 transition">

                                {{ $apartment->title }}

                            </a>

                        </h3>

                        <!-- Neighborhood -->
                        <p class="text-gray-500 mt-2">
                            {{ $apartment->neighborhood->name ?? 'Al Hoceima' }}
                        </p>

                        <!-- Apartment Details -->
                        <div class="flex flex-wrap gap-3 text-sm text-gray-600 mt-3">

                            <span>
                                {{ $apartment->beds }} beds
                            </span>

                            <span>
                                {{ $apartment->bathrooms }} bathrooms
                            </span>

                            <span>
                                {{ $apartment->max_guests }} guests
                            </span>

                        </div>

                        <!-- Amenities -->
                        @if ($apartment->amenities->isNotEmpty())

                            <div class="flex flex-wrap gap-2 mt-4">

                                @foreach ($apartment->amenities as $amenity)

                                    <span class="bg-blue-50 text-blue-700 text-xs px-3 py-1 rounded-full">
                                        {{ $amenity->name }}
                                    </span>

                                @endforeach

                            </div>

                        @endif

                        <!-- Price -->
                        <div class="mt-5">

                            <span class="text-blue-600 font-bold text-xl">
                                {{ $apartment->price_per_night }} MAD
                            </span>

                            <span class="text-gray-500">
                                / night
                            </span>

                        </div>

                        <!-- View Details Button -->
                        <a href="{{ route('flats.show', $apartment->id) }}"
                           class="block text-center mt-5 w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">

                            View Details

                        </a>

                    </div>

                </div>

            @empty

                <div class="col-span-full text-center py-16">

                    <h3 class="text-xl font-semibold text-gray-700">
                        No apartments found
                    </h3>

                    <p class="text-gray-500 mt-2">
                        Try changing your search filters.
                    </p>

                    <a href="{{ route('flats.index') }}"
                       class="inline-block mt-5 bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">

                        Reset Search

                    </a>

                </div>

            @endforelse

        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $apartments->links() }}
        </div>

    </section>

</x-app-layout>
