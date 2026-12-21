
<x-app-layout>

    <section class="min-h-screen bg-gray-50 py-12">
        <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <h1 class="text-3xl font-bold text-gray-900">
                    My Bookings
                </h1>
                <p class="mt-2 text-gray-500">
                    Manage your reservations and share your experience.
                </p>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-lg bg-green-100 text-green-800 px-4 py-3">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-lg bg-red-100 text-red-700 px-4 py-3">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            @forelse($bookings as $booking)

                @php
                    $bookingStatus = strtolower($booking->status ?? '');
                    $canCancel = in_array($bookingStatus, ['pending', 'confirmed'])
                        && \Carbon\Carbon::parse($booking->start_date)->isAfter(today());
                @endphp

                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-6">

                    <div class="flex flex-col md:flex-row gap-6">

                        {{-- Apartment Image --}}
                        <div class="w-full md:w-64 h-48 flex-shrink-0">
                            @if($booking->flat && $booking->flat->photos->first())
                                <img
                                    src="{{ asset('storage/' . $booking->flat->photos->first()->path) }}"
                                    alt="{{ $booking->flat->title }}"
                                    class="w-full h-full object-cover rounded-xl"
                                >
                            @else
                                <div class="w-full h-full bg-gray-100 rounded-xl flex items-center justify-center text-gray-400">
                                    No Image
                                </div>
                            @endif
                        </div>

                        {{-- Booking Information --}}
                        <div class="flex-1">

                            <div class="flex flex-col sm:flex-row sm:justify-between gap-3">

                                <div>
                                    <h2 class="text-xl font-bold text-gray-900">
                                        {{ $booking->flat->title ?? 'Apartment' }}
                                    </h2>

                                    <p class="text-gray-500 mt-1">
                                        {{ $booking->flat->neighborhood->name ?? 'Al Hoceima' }}
                                    </p>
                                </div>

                                <span class="inline-flex h-fit px-3 py-1 rounded-full text-sm font-semibold
                                    @if($bookingStatus === 'completed') bg-green-100 text-green-700
                                    @elseif($bookingStatus === 'confirmed') bg-blue-100 text-blue-700
                                    @elseif(in_array($bookingStatus, ['cancelled', 'refused', 'rejected'])) bg-red-100 text-red-700
                                    @else bg-yellow-100 text-yellow-700
                                    @endif">
                                    {{ ucfirst($bookingStatus === 'rejected' ? 'refused' : $bookingStatus) }}
                                </span>

                            </div>

                            {{-- Booking Details --}}
                            <div class="grid grid-cols-2 sm:grid-cols-3 gap-4 mt-6">

                                <div>
                                    <p class="text-sm text-gray-400">Check-in</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-400">Check-out</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-400">Guests</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ $booking->guests }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-400">Nights</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ $booking->nights }}
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-gray-400">Total</p>
                                    <p class="font-semibold text-gray-800">
                                        {{ number_format($booking->total, 2) }} MAD
                                    </p>
                                </div>

                            </div>

                            {{-- Actions --}}
                            <div class="mt-5 flex flex-wrap items-center gap-4">

                                <a
                                    href="{{ route('flats.show', $booking->flat_id) }}"
                                    class="text-blue-600 hover:text-blue-800 font-semibold"
                                >
                                    View Apartment →
                                </a>

                                @if($canCancel)
                                    <form
                                        action="{{ route('client.bookings.cancel', $booking) }}"
                                        method="POST"
                                        onsubmit="return confirm('Are you sure you want to cancel this booking?')"
                                    >
                                        @csrf
                                        @method('PATCH')

                                        <button
                                            type="submit"
                                            class="bg-red-600 hover:bg-red-700 text-white font-semibold px-4 py-2 rounded-lg transition"
                                        >
                                            Cancel Booking
                                        </button>
                                    </form>
                                @endif

                            </div>

                        </div>
                    </div>

                    {{-- Review Section --}}
                    @if($bookingStatus === 'completed')

                        <div class="border-t border-gray-100 mt-6 pt-6">

                            @if($booking->review)

                                <div class="bg-blue-50 rounded-xl p-5">

                                    <h3 class="font-bold text-gray-900 mb-2">
                                        Your Review
                                    </h3>

                                    <div class="text-yellow-500 text-xl mb-2">
                                        @for($i = 1; $i <= 5; $i++)
                                            {{ $i <= $booking->review->rating ? '★' : '☆' }}
                                        @endfor
                                    </div>

                                    <p class="text-gray-700">
                                        {{ $booking->review->comment }}
                                    </p>

                                    @if($booking->review->owner_reply)
                                        <div class="mt-4 bg-white rounded-lg p-4">
                                            <p class="font-semibold text-gray-900">
                                                Owner Reply
                                            </p>
                                            <p class="text-gray-600 mt-1">
                                                {{ $booking->review->owner_reply }}
                                            </p>
                                        </div>
                                    @else
                                        <p class="text-sm text-gray-500 mt-3">
                                            The owner has not replied yet.
                                        </p>
                                    @endif

                                </div>

                            @else

                                <h3 class="text-lg font-bold text-gray-900 mb-2">
                                    How was your stay?
                                </h3>

                                <p class="text-sm text-gray-500 mb-4">
                                    Share your experience with other guests.
                                </p>

                                <form
                                    action="{{ route('client.bookings.reviews.store', $booking) }}"
                                    method="POST"
                                    class="space-y-4"
                                >
                                    @csrf

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Your Rating
                                        </label>

                                        <select
                                            name="rating"
                                            required
                                            class="w-full sm:w-64 rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                        >
                                            <option value="">Choose rating</option>
                                            <option value="5" {{ old('rating') == '5' ? 'selected' : '' }}>★★★★★ - Excellent</option>
                                            <option value="4" {{ old('rating') == '4' ? 'selected' : '' }}>★★★★ - Very Good</option>
                                            <option value="3" {{ old('rating') == '3' ? 'selected' : '' }}>★★★ - Good</option>
                                            <option value="2" {{ old('rating') == '2' ? 'selected' : '' }}>★★ - Fair</option>
                                            <option value="1" {{ old('rating') == '1' ? 'selected' : '' }}>★ - Poor</option>
                                        </select>
                                    </div>

                                    <div>
                                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                                            Your Comment
                                        </label>

                                        <textarea
                                            name="comment"
                                            rows="4"
                                            required
                                            minlength="5"
                                            maxlength="1000"
                                            placeholder="Tell us about your experience..."
                                            class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                        >{{ old('comment') }}</textarea>
                                    </div>

                                    <button
                                        type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-6 py-3 rounded-lg transition"
                                    >
                                        Submit Review
                                    </button>

                                </form>

                            @endif

                        </div>

                    @endif

                </div>

            @empty

                <div class="bg-white rounded-2xl shadow-sm p-12 text-center">

                    <h2 class="text-xl font-bold text-gray-800">
                        No bookings yet
                    </h2>

                    <p class="text-gray-500 mt-2 mb-6">
                        You haven't made any reservations yet.
                    </p>

                    <a
                        href="{{ route('flats.index') }}"
                        class="inline-block bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold"
                    >
                        Explore Apartments
                    </a>

                </div>

            @endforelse

            {{-- Pagination --}}
            @if(method_exists($bookings, 'links'))
                <div class="mt-6">
                    {{ $bookings->links() }}
                </div>
            @endif

        </div>
    </section>

</x-app-layout>
