
<x-app-layout>

    <section class="max-w-7xl mx-auto px-6 py-12">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                Explore Apartments
            </h1>
            <p class="text-gray-500 mt-2">
                Find your perfect summer stay in Al Hoceima.
            </p>
        </div>

        <!-- Search Filters -->
        <form action="{{ route('flats.index') }}" method="GET"
              class="bg-white p-6 rounded-2xl shadow-md mb-10">

            <div class="grid grid-cols-1 md:grid-cols-4 gap-5">

                <div>
                    <label class="block text-sm font-semibold mb-2">Neighborhood</label>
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
                    <label class="block text-sm font-semibold mb-2">Guests</label>
                    <input type="number" name="guests" min="1"
                           value="{{ request('guests') }}"
                           placeholder="Number of guests"
                           class="w-full rounded-lg border-gray-300">
                </div>

                <div>
                    <label class="block text-sm font-semibold mb-2">Maximum price (MAD)</label>
                    <input type="number" name="max_price" min="1"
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
        </form>

        <!-- Results -->
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-bold text-gray-800">
                Available Apartments
            </h2>

            <span class="text-gray-500">
                {{ $apartments->total() }} apartments found
            </span>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">

            @forelse ($apartments as $apartment)

                <div class="bg-white rounded-2xl shadow-md overflow-hidden hover:shadow-xl transition">

                    @if ($apartment->photos->isNotEmpty())
                        <img src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                             alt="{{ $apartment->title }}"
                             class="w-full h-56 object-cover">
                    @else
                        <div class="w-full h-56 bg-gray-200 flex items-center justify-center text-gray-500">
                            No image available
                        </div>
                    @endif

                    <div class="p-5">

                        <h3 class="text-xl font-bold text-gray-900">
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

                <div class="col-span-3 text-center py-16">
                    <h3 class="text-xl font-semibold text-gray-700">
                        No apartments found
                    </h3>
                    <p class="text-gray-500 mt-2">
                        Try changing your search filters.
                    </p>
                </div>

            @endforelse

        </div>

        <!-- Pagination -->
        <div class="mt-10">
            {{ $apartments->links() }}
        </div>

    </section>

</x-app-layout>
