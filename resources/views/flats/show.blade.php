
<x-app-layout>

    <section class="max-w-7xl mx-auto px-6 py-12">

        <!-- Back Button -->
        <a href="{{ route('flats.index') }}"
           class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to apartments
        </a>

        <!-- Apartment Title -->
        <div class="mt-6 mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                {{ $flat->title }}
            </h1>

            <p class="text-gray-500 mt-2">
                {{ $flat->neighborhood->name ?? 'Al Hoceima' }}
            </p>
        </div>

        <!-- Photo Gallery -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-10">

            @forelse ($flat->photos as $photo)

                <img
                    src="{{ asset('storage/' . $photo->path) }}"
                    alt="{{ $flat->title }}"
                    class="w-full h-72 object-cover rounded-2xl"
                >

            @empty

                <div class="w-full h-72 bg-gray-200 rounded-2xl flex items-center justify-center text-gray-500">
                    No photos available
                </div>

            @endforelse

        </div>

        <!-- Apartment Information -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-10">

            <!-- Main Details -->
            <div class="lg:col-span-2">

                <h2 class="text-2xl font-bold text-gray-900">
                    About this apartment
                </h2>

                <p class="text-gray-600 mt-4 leading-7">
                    {{ $flat->description }}
                </p>

                <!-- Property Details -->
                <div class="border-t border-gray-200 mt-8 pt-6">

                    <h2 class="text-xl font-bold mb-5">
                        Property Details
                    </h2>

                    <div class="grid grid-cols-2 sm:grid-cols-4 gap-5">

                        <div>
                            <p class="text-gray-500 text-sm">Rooms</p>
                            <p class="font-semibold">{{ $flat->rooms }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Beds</p>
                            <p class="font-semibold">{{ $flat->beds }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Bathrooms</p>
                            <p class="font-semibold">{{ $flat->bathrooms }}</p>
                        </div>

                        <div>
                            <p class="text-gray-500 text-sm">Guests</p>
                            <p class="font-semibold">{{ $flat->max_guests }}</p>
                        </div>

                    </div>

                </div>

                <!-- Amenities -->
                <div class="border-t border-gray-200 mt-8 pt-6">

                    <h2 class="text-xl font-bold mb-5">
                        What this apartment offers
                    </h2>

                    <div class="grid grid-cols-2 gap-4">

                        @forelse ($flat->amenities as $amenity)

                            <div class="flex items-center gap-2 text-gray-700">
                                <span class="text-blue-600">✓</span>
                                {{ $amenity->name }}
                            </div>

                        @empty

                            <p class="text-gray-500">
                                No amenities added yet.
                            </p>

                        @endforelse

                    </div>

                </div>

                <!-- Neighborhood -->
                <div class="border-t border-gray-200 mt-8 pt-6">

                    <h2 class="text-xl font-bold mb-3">
                        Location
                    </h2>

                    <p class="text-gray-600">
                        {{ $flat->neighborhood->name ?? 'Al Hoceima' }}
                    </p>

                </div>

            </div>

            <!-- Price Card -->
            <div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-6">

                    <p class="text-3xl font-bold text-blue-600">
                        {{ $flat->price_per_night }} MAD
                    </p>

                    <p class="text-gray-500">
                        per night
                    </p>

                    <div class="border-t mt-5 pt-5 space-y-3">

                        <div class="flex justify-between">
                            <span class="text-gray-500">Cleaning fee</span>
                            <span class="font-medium">
                                {{ $flat->cleaning_fee }} MAD
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Minimum nights</span>
                            <span class="font-medium">
                                {{ $flat->min_nights }}
                            </span>
                        </div>

                    </div>

                    
                <form action="{{ route('bookings.store', $flat) }}" method="POST" class="mt-6">
    @csrf

    <div class="space-y-4">

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Check-in
            </label>

            <input
                type="date"
                name="start_date"
                min="{{ now()->toDateString() }}"
                value="{{ old('start_date') }}"
                required
                class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
            >

            @error('start_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Check-out
            </label>

            <input
                type="date"
                name="end_date"
                min="{{ now()->addDay()->toDateString() }}"
                value="{{ old('end_date') }}"
                required
                class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
            >

            @error('end_date')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Guests
            </label>

            <input
                type="number"
                name="guests"
                min="1"
                max="{{ $flat->max_guests }}"
                value="{{ old('guests', 1) }}"
                required
                class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
            >

            @error('guests')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">
                Message to owner (optional)
            </label>

            <textarea
                name="message"
                rows="3"
                class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                placeholder="Write a message..."
            >{{ old('message') }}</textarea>

            @error('message')
                <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
            @enderror
        </div>

    </div>

    <button
        type="submit"
        class="w-full mt-6 bg-blue-600 text-white py-3 rounded-lg font-semibold hover:bg-blue-700 transition"
    >
        Request to Book
    </button>
</form>








                </div>

            </div>

        </div>

    </section>

</x-app-layout>
