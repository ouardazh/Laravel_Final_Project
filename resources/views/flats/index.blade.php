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

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Neighborhood
                    </label>

                    <select name="location" class="w-full rounded-lg border-gray-300">
                        <option value="">All neighborhoods</option>

                        @foreach ($neighborhoods as $neighborhood)
                            <option value="{{ $neighborhood->name }}"
                                @selected(request('location') == $neighborhood->name)>
                                {{ $neighborhood->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Check-in
                    </label>

                    <input type="date"
                           name="check_in"
                           min="{{ date('Y-m-d') }}"
                           value="{{ request('check_in') }}"
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Check-out
                    </label>

                    <input type="date"
                           name="check_out"
                           min="{{ date('Y-m-d') }}"
                           value="{{ request('check_out') }}"
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Guests
                    </label>

                    <input type="number"
                           name="guests"
                           min="1"
                           value="{{ request('guests') }}"
                           placeholder="Number of guests"
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">
                        Maximum price (MAD)
                    </label>

                    <input type="number"
                           name="max_price"
                           min="1"
                           value="{{ request('max_price') }}"
                           placeholder="Maximum price"
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div class="flex items-end">
                    <button type="submit"
                            class="w-full bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition">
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

                            <input type="checkbox"
                                   name="amenities[]"
                                   value="{{ $amenity->id }}"
                                   @checked(in_array(
                                       $amenity->id,
                                       array_map('intval', (array) request('amenities', []))
                                   ))
                                   class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">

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
                    <div class="relative">

                        <a href="{{ route('flats.show', $apartment->id) }}">

                            @if ($apartment->photos->isNotEmpty())
                                <img src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                                     alt="{{ $apartment->title }}"
                                     class="w-full h-56 object-cover hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-500">
                                    No image available
                                </div>
                            @endif

                        </a>

                        <!-- Favorite Button: Clients Only -->
                        @auth
                            @if (auth()->user()->hasRole('client'))

                                @php
                                    $isFavorite = auth()->user()
                                        ->favorites
                                        ->contains('id', $apartment->id);
                                @endphp

                                <form action="{{ $isFavorite
                                        ? route('client.favorites.destroy', $apartment->id)
                                        : route('client.favorites.store', $apartment->id) }}"
                                      method="POST"
                                      class="absolute top-4 right-4">

                                    @csrf

                                    @if ($isFavorite)
                                        @method('DELETE')
                                    @endif

                                    <button type="submit"
                                            aria-label="{{ $isFavorite ? 'Remove from favorites' : 'Add to favorites' }}"
                                            title="{{ $isFavorite ? 'Remove from favorites' : 'Add to favorites' }}"
                                            class="w-11 h-11 rounded-full bg-white shadow-lg flex items-center justify-center hover:scale-110 transition">

                                        @if ($isFavorite)
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 viewBox="0 0 24 24"
                                                 fill="currentColor"
                                                 class="w-6 h-6 text-red-500">
                                                <path d="M11.645 20.91a.75.75 0 0 0 .71 0l.001-.001c.061-.033.153-.084.27-.15.235-.134.572-.333.985-.59.825-.514 1.96-1.28 3.1-2.25C19.02 16.02 21.5 13.4 21.5 10.25a5.75 5.75 0 0 0-9.5-4.36 5.75 5.75 0 0 0-9.5 4.36c0 3.15 2.48 5.77 4.79 7.67 1.14.97 2.275 1.736 3.1 2.25.413.257.75.456.985.59.117.066.209.117.27.15Z"/>
                                            </svg>
                                        @else
                                            <svg xmlns="http://www.w3.org/2000/svg"
                                                 fill="none"
                                                 viewBox="0 0 24 24"
                                                 stroke-width="1.7"
                                                 stroke="currentColor"
                                                 class="w-6 h-6 text-gray-600 hover:text-red-500">
                                                <path stroke-linecap="round"
                                                      stroke-linejoin="round"
                                                      d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733C11.285 4.876 9.623 3.75 7.688 3.75 5.099 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12Z"/>
                                            </svg>
                                        @endif

                                    </button>
                                </form>

                            @endif
                        @endauth

                    </div>

                    <!-- Apartment Information -->
                    <div class="p-5">

                        <h3 class="text-xl font-bold text-gray-900">
                            <a href="{{ route('flats.show', $apartment->id) }}"
                               class="hover:text-blue-600 transition">
                                {{ $apartment->title }}
                            </a>
                        </h3>

                        <p class="text-gray-500 mt-2">
                            {{ $apartment->neighborhood->name ?? 'Al Hoceima' }}
                        </p>

                        <!-- Apartment Details -->
                        <div class="flex flex-wrap gap-3 text-sm text-gray-600 mt-3">
                            <span>{{ $apartment->beds }} beds</span>
                            <span>{{ $apartment->bathrooms }} bathrooms</span>
                            <span>{{ $apartment->max_guests }} guests</span>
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

                            <div class="flex items-baseline gap-2">
                                <span class="text-blue-600 font-bold text-2xl">
                                    {{ number_format($apartment->price_per_night, 0) }} MAD
                                </span>

                                <span class="text-gray-500 text-sm">
                                    / night
                                </span>
                            </div>

                            <p class="text-xs text-gray-400 mt-1">
                                Base price. Seasonal rates may apply depending on your dates.
                            </p>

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
