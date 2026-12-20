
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

            <!-- Reservation Card -->
            <div>

                <div class="bg-white rounded-2xl shadow-lg border border-gray-100 p-6 sticky top-6">

                    <!-- Base Price -->
                    <p class="text-3xl font-bold text-blue-600">
                        {{ number_format($flat->price_per_night, 2) }} MAD
                    </p>

                    <p class="text-gray-500">per night</p>

                    <p class="text-xs text-gray-400 mt-1">
                        Base price. Seasonal rates may apply depending on your dates.
                    </p>

                    <div class="border-t mt-5 pt-5 space-y-3">

                        <div class="flex justify-between">
                            <span class="text-gray-500">Cleaning fee</span>
                            <span class="font-medium">
                                {{ number_format($flat->cleaning_fee ?? 0, 2) }} MAD
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Minimum nights</span>
                            <span class="font-medium">
                                {{ $flat->min_nights }}
                            </span>
                        </div>

                    </div>

                    @if (auth()->check() &&
                        (!auth()->user()->hasRole('client') || auth()->id() == $flat->user_id))

                        <div class="mt-6 bg-yellow-50 text-yellow-700 p-4 rounded-lg text-sm">
                            You cannot reserve this apartment with your current account.
                        </div>

                    @else

                        <!-- Reservation Form -->
                        <form
                            id="reservationForm"
                            action="{{ route('bookings.store', $flat) }}"
                            method="POST"
                            class="mt-6"
                        >

                            @csrf

                            <div class="space-y-4">

                                <!-- Check-in -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Check-in
                                    </label>

                                    <input
                                        type="date"
                                        id="start_date"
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

                                <!-- Check-out -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Check-out
                                    </label>

                                    <input
                                        type="date"
                                        id="end_date"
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

                                <!-- Guests -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-1">
                                        Guests
                                    </label>

                                    <input
                                        type="number"
                                        id="guests"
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

                                @auth

                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">
                                            Message to owner (optional)
                                        </label>

                                        <textarea
                                            id="message"
                                            name="message"
                                            rows="3"
                                            class="w-full border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500"
                                            placeholder="Write a message..."
                                        >{{ old('message') }}</textarea>

                                        @error('message')
                                            <p class="text-red-600 text-sm mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>

                                @endauth

                            </div>

                            <!-- Availability Result -->
                            <div
                                id="availabilityResult"
                                class="hidden mt-5 p-4 rounded-lg text-sm"
                                aria-live="polite"
                            ></div>

                            <!-- Price Summary -->
                            <div id="priceSummary" class="hidden border-t mt-5 pt-5 space-y-3">

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Nights</span>
                                    <span id="nightsCount" class="font-medium"></span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Average price / night</span>
                                    <span id="averagePrice" class="font-medium"></span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Accommodation</span>
                                    <span id="subtotal" class="font-medium"></span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Cleaning fee</span>
                                    <span id="cleaningFee" class="font-medium"></span>
                                </div>

                                <!-- Seasonal Pricing Notice -->
                                <div
                                    id="seasonalPricingNotice"
                                    class="hidden bg-blue-50 text-blue-700 p-3 rounded-lg text-sm"
                                >
                                    Seasonal pricing has been applied to your stay.
                                </div>

                                <div class="flex justify-between border-t pt-3">
                                    <span class="font-bold text-gray-900">Total</span>
                                    <span id="totalPrice" class="font-bold text-blue-600"></span>
                                </div>

                                <div class="flex justify-between">
                                    <span class="text-gray-500">Deposit (30%)</span>
                                    <span id="depositPrice" class="font-semibold"></span>
                                </div>

                            </div>

                            <!-- Reserve Button -->
                            @guest

                                <button
                                    type="button"
                                    id="reserveButton"
                                    disabled
                                    class="w-full mt-6 bg-blue-600 text-white py-3 rounded-lg font-semibold opacity-50 cursor-not-allowed"
                                >
                                    Reserve
                                </button>

                            @else

                                <button
                                    type="submit"
                                    id="reserveButton"
                                    disabled
                                    class="w-full mt-6 bg-blue-600 text-white py-3 rounded-lg font-semibold opacity-50 cursor-not-allowed"
                                >
                                    Reserve
                                </button>

                            @endguest

                            <p class="text-xs text-gray-500 text-center mt-3">
                                Check availability before making your reservation.
                            </p>

                        </form>

                    @endif

                </div>

            </div>

        </div>

    </section>

    <!-- Availability & Seasonal Pricing -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            const form = document.getElementById('reservationForm');

            if (!form) return;

            const startDate = document.getElementById('start_date');
            const endDate = document.getElementById('end_date');
            const guests = document.getElementById('guests');

            const result = document.getElementById('availabilityResult');
            const priceSummary = document.getElementById('priceSummary');
            const reserveButton = document.getElementById('reserveButton');
            const seasonalNotice = document.getElementById('seasonalPricingNotice');

            let available = false;
            let checkNumber = 0;

            const availabilityUrl = @json(route('bookings.availability', $flat));
            const bookingAuthUrl = @json(route('booking.auth'));

            function resetResult() {

                available = false;

                reserveButton.disabled = true;

                reserveButton.classList.add(
                    'opacity-50',
                    'cursor-not-allowed'
                );

                result.className = 'hidden mt-5 p-4 rounded-lg text-sm';

                priceSummary.classList.add('hidden');

                seasonalNotice.classList.add('hidden');
            }

            async function checkAvailability() {

                const currentCheck = ++checkNumber;

                resetResult();

                if (!startDate.value || !endDate.value || !guests.value) {
                    return;
                }

                if (endDate.value <= startDate.value) {

                    result.textContent = 'Check-out must be after check-in.';

                    result.className =
                        'mt-5 p-4 rounded-lg text-sm bg-red-50 text-red-700';

                    return;
                }

                if (
                    Number(guests.value) < 1 ||
                    Number(guests.value) > Number(guests.max)
                ) {

                    result.textContent = 'Please select a valid number of guests.';

                    result.className =
                        'mt-5 p-4 rounded-lg text-sm bg-red-50 text-red-700';

                    return;
                }

                result.textContent = 'Checking availability...';

                result.className =
                    'mt-5 p-4 rounded-lg text-sm bg-blue-50 text-blue-700';

                try {

                    const params = new URLSearchParams({
                        start_date: startDate.value,
                        end_date: endDate.value,
                        guests: guests.value
                    });

                    const response = await fetch(
                        availabilityUrl + '?' + params.toString(),
                        {
                            headers: {
                                'Accept': 'application/json'
                            }
                        }
                    );

                    const data = await response.json();

                    if (currentCheck !== checkNumber) return;

                    if (!response.ok) {
                        throw new Error(
                            data.message || 'Please check your selected dates and guests.'
                        );
                    }

                    if (!data.available) {

                        result.textContent = data.message;

                        result.className =
                            'mt-5 p-4 rounded-lg text-sm bg-red-50 text-red-700';

                        return;
                    }

                    // Availability confirmed
                    available = true;

                    result.textContent = data.message;

                    result.className =
                        'mt-5 p-4 rounded-lg text-sm bg-green-50 text-green-700';

                    // Price Summary
                    document.getElementById('nightsCount').textContent =
                        data.nights + ' nights';

                    document.getElementById('averagePrice').textContent =
                        Number(data.price_per_night).toFixed(2) + ' MAD';

                    document.getElementById('subtotal').textContent =
                        Number(data.subtotal).toFixed(2) + ' MAD';

                    document.getElementById('cleaningFee').textContent =
                        Number(data.cleaning_fee).toFixed(2) + ' MAD';

                    document.getElementById('totalPrice').textContent =
                        Number(data.total).toFixed(2) + ' MAD';

                    document.getElementById('depositPrice').textContent =
                        Number(data.deposit).toFixed(2) + ' MAD';

                    // Seasonal Pricing
                    if (data.seasonal_pricing_applied) {
                        seasonalNotice.classList.remove('hidden');
                    } else {
                        seasonalNotice.classList.add('hidden');
                    }

                    priceSummary.classList.remove('hidden');

                    reserveButton.disabled = false;

                    reserveButton.classList.remove(
                        'opacity-50',
                        'cursor-not-allowed'
                    );

                } catch (error) {

                    if (currentCheck !== checkNumber) return;

                    result.textContent =
                        error.message || 'Unable to check availability.';

                    result.className =
                        'mt-5 p-4 rounded-lg text-sm bg-red-50 text-red-700';

                }
            }

            // Check-in changed
            startDate.addEventListener('change', function () {

                endDate.min = startDate.value
                    ? startDate.value
                    : '{{ now()->addDay()->toDateString() }}';

                if (endDate.value && endDate.value <= startDate.value) {
                    endDate.value = '';
                }

                checkAvailability();
            });

            // Check-out changed
            endDate.addEventListener('change', checkAvailability);

            // Guests changed
            guests.addEventListener('change', checkAvailability);

            // Guest must login before reservation
            @guest

                reserveButton.addEventListener('click', function () {

                    if (!available) return;

                    const params = new URLSearchParams({
                        start_date: startDate.value,
                        end_date: endDate.value,
                        guests: guests.value
                    });

                    window.location.href =
                        bookingAuthUrl + '?' + params.toString();

                });

            @else

                // Client submits reservation
                form.addEventListener('submit', function (event) {

                    if (!available) {
                        event.preventDefault();
                    }

                });

            @endguest

        });
    </script>

</x-app-layout>
