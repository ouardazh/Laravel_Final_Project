
<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Welcome --}}
            <div class="mb-10">
                <p class="text-blue-600 font-semibold">CLIENT DASHBOARD</p>

                <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mt-2">
                    Welcome back, {{ auth()->user()->name }}!
                </h1>

                <p class="text-gray-500 mt-2">
                    Manage your stays, reservations and favorite apartments.
                </p>
            </div>


            {{-- Next Stay --}}
            <section class="mb-12">

                <h2 class="text-2xl font-bold text-gray-900 mb-5">
                    Your Next Stay
                </h2>

                @if($nextStay)

                    @php
                        $checkIn = \Carbon\Carbon::parse($nextStay->start_date);
                        $nextStayPhoto = $nextStay->flat?->photos?->first();
                    @endphp

                    <div class="bg-white rounded-3xl shadow-sm border overflow-hidden">

                        <div class="grid grid-cols-1 md:grid-cols-2">

                            {{-- Apartment Image --}}
                            <div class="h-64 md:h-full min-h-64 bg-gray-200">
                                @if($nextStayPhoto)
                                    <img
                                        src="{{ asset('storage/' . $nextStayPhoto->path) }}"
                                        alt="{{ $nextStay->flat->title }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="h-full flex items-center justify-center text-gray-400">
                                        No apartment image
                                    </div>
                                @endif
                            </div>

                            {{-- Details --}}
                            <div class="p-6 md:p-8">

                                <span class="inline-block px-3 py-1 bg-green-100 text-green-700 rounded-full text-sm font-semibold">
                                    Confirmed
                                </span>

                                <h3 class="text-2xl font-bold text-gray-900 mt-4">
                                    {{ $nextStay->flat->title ?? 'Apartment' }}
                                </h3>

                                <p class="text-gray-500 mt-2">
                                    {{ $nextStay->flat->neighborhood->name ?? 'Al Hoceima' }}
                                </p>

                                <div class="grid grid-cols-2 gap-4 mt-6">

                                    <div>
                                        <p class="text-sm text-gray-500">Check-in</p>
                                        <p class="font-semibold text-gray-900">
                                            {{ $checkIn->format('d M Y') }}
                                        </p>
                                    </div>

                                    <div>
                                        <p class="text-sm text-gray-500">Check-out</p>
                                        <p class="font-semibold text-gray-900">
                                            {{ \Carbon\Carbon::parse($nextStay->end_date)->format('d M Y') }}
                                        </p>
                                    </div>

                                </div>

                                {{-- Countdown --}}
                                <div class="mt-7 p-5 bg-blue-50 rounded-2xl">

                                    <p class="text-blue-800 font-semibold mb-3">
                                        Countdown to your stay
                                    </p>

                                    <div
                                        id="next-stay-countdown"
                                        data-date="{{ $checkIn->format('Y-m-d') }}T00:00:00"
                                        class="grid grid-cols-4 gap-2 text-center"
                                    >

                                        <div class="bg-white rounded-xl p-3">
                                            <p id="countdown-days" class="text-2xl font-bold text-blue-700">0</p>
                                            <p class="text-xs text-gray-500">Days</p>
                                        </div>

                                        <div class="bg-white rounded-xl p-3">
                                            <p id="countdown-hours" class="text-2xl font-bold text-blue-700">0</p>
                                            <p class="text-xs text-gray-500">Hours</p>
                                        </div>

                                        <div class="bg-white rounded-xl p-3">
                                            <p id="countdown-minutes" class="text-2xl font-bold text-blue-700">0</p>
                                            <p class="text-xs text-gray-500">Minutes</p>
                                        </div>

                                        <div class="bg-white rounded-xl p-3">
                                            <p id="countdown-seconds" class="text-2xl font-bold text-blue-700">0</p>
                                            <p class="text-xs text-gray-500">Seconds</p>
                                        </div>

                                    </div>

                                    <p id="countdown-message" class="text-sm text-blue-700 mt-3"></p>

                                </div>

                                <a href="{{ route('flats.show', $nextStay->flat_id) }}"
                                   class="inline-block mt-6 px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                                    View Apartment
                                </a>

                            </div>
                        </div>
                    </div>

                @else

                    <div class="bg-white rounded-2xl border p-8 text-center">
                        <div class="text-4xl mb-3">🏖️</div>

                        <h3 class="text-xl font-bold text-gray-800">
                            No upcoming stays
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Your next adventure in Al Hoceima is waiting!
                        </p>

                        <a href="{{ route('flats.index') }}"
                           class="inline-block mt-5 px-6 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                            Explore Apartments
                        </a>
                    </div>

                @endif

            </section>


            {{-- My Bookings --}}
            <section class="mb-12">

                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-2xl font-bold text-gray-900">
                        My Bookings
                    </h2>

                    <a href="{{ route('client.bookings.index') }}"
                       class="text-blue-600 hover:text-blue-800 font-semibold">
                        View All
                    </a>
                </div>

                <div class="bg-white rounded-2xl border shadow-sm overflow-hidden">

                    @forelse($bookings->take(5) as $booking)

                        @php
                            $statusColors = [
                                'pending' => 'bg-yellow-100 text-yellow-700',
                                'confirmed' => 'bg-green-100 text-green-700',
                                'refused' => 'bg-red-100 text-red-700',
                                'cancelled' => 'bg-gray-100 text-gray-700',
                                'completed' => 'bg-blue-100 text-blue-700',
                            ];

                            $bookingPhoto = $booking->flat?->photos?->first();
                        @endphp

                        <div class="p-5 border-b last:border-0 flex flex-col sm:flex-row gap-5">

                            <div class="w-full sm:w-36 h-28 rounded-xl overflow-hidden bg-gray-100 flex-shrink-0">
                                @if($bookingPhoto)
                                    <img
                                        src="{{ asset('storage/' . $bookingPhoto->path) }}"
                                        alt="{{ $booking->flat->title }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="h-full flex items-center justify-center text-gray-400 text-sm">
                                        No image
                                    </div>
                                @endif
                            </div>

                            <div class="flex-1">

                                <h3 class="font-bold text-gray-900 text-lg">
                                    {{ $booking->flat->title ?? 'Apartment unavailable' }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                    -
                                    {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                </p>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $booking->nights }} nights · {{ $booking->guests }} guests
                                </p>

                                <p class="font-semibold text-gray-900 mt-2">
                                    {{ number_format($booking->total, 2) }} MAD
                                </p>

                            </div>

                            <div class="flex sm:flex-col items-center sm:items-end justify-between gap-3">

                                <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>

                                @if($booking->flat)
                                    <a href="{{ route('flats.show', $booking->flat_id) }}"
                                       class="text-blue-600 text-sm font-semibold hover:underline">
                                        View Apartment
                                    </a>
                                @endif

                            </div>

                        </div>

                    @empty

                        <div class="p-10 text-center">
                            <p class="text-gray-500">
                                You haven't made any bookings yet.
                            </p>

                            <a href="{{ route('flats.index') }}"
                               class="inline-block mt-4 text-blue-600 font-semibold hover:underline">
                                Find your next stay
                            </a>
                        </div>

                    @endforelse

                </div>

            </section>


            {{-- My Favorites --}}
            <section>

                <div class="flex items-center justify-between mb-5">
                    <h2 class="text-2xl font-bold text-gray-900">
                        My Favorites
                    </h2>

                    <span class="text-sm text-gray-500">
                        {{ $favorites->count() }} saved apartments
                    </span>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">

                    @forelse($favorites as $favorite)

                        @php
                            $favoritePhoto = $favorite->photos->first();
                        @endphp

                        <div class="bg-white rounded-2xl border shadow-sm overflow-hidden hover:shadow-md transition">

                            <div class="h-52 bg-gray-100">

                                @if($favoritePhoto)
                                    <img
                                        src="{{ asset('storage/' . $favoritePhoto->path) }}"
                                        alt="{{ $favorite->title }}"
                                        class="w-full h-full object-cover"
                                    >
                                @else
                                    <div class="h-full flex items-center justify-center text-gray-400">
                                        No image
                                    </div>
                                @endif

                            </div>

                            <div class="p-5">

                                <h3 class="font-bold text-lg text-gray-900">
                                    {{ $favorite->title }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    {{ $favorite->neighborhood->name ?? 'Al Hoceima' }}
                                </p>

                                <p class="mt-3 text-gray-900">
                                    <strong>{{ number_format($favorite->price_per_night, 2) }} MAD</strong>
                                    <span class="text-gray-500 text-sm">/ night</span>
                                </p>

                                <a href="{{ route('flats.show', $favorite->id) }}"
                                   class="block text-center mt-4 px-4 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                                    View Apartment
                                </a>

                            </div>
                        </div>

                    @empty

                        <div class="col-span-full bg-white rounded-2xl border p-10 text-center">
                            <div class="text-4xl mb-3">♡</div>

                            <h3 class="font-bold text-gray-800">
                                No favorites yet
                            </h3>

                            <p class="text-gray-500 mt-2">
                                Save apartments you love and find them here.
                            </p>

                            <a href="{{ route('flats.index') }}"
                               class="inline-block mt-4 text-blue-600 font-semibold hover:underline">
                                Explore Apartments
                            </a>
                        </div>

                    @endforelse

                </div>

            </section>

        </div>
    </div>


    {{-- Countdown Script --}}
    @if($nextStay)
        <script>
            document.addEventListener('DOMContentLoaded', function () {

                const countdown = document.getElementById('next-stay-countdown');

                if (!countdown) return;

                const targetDate = new Date(countdown.dataset.date).getTime();

                function updateCountdown() {

                    const now = new Date().getTime();
                    const distance = targetDate - now;

                    if (distance <= 0) {
                        document.getElementById('countdown-days').textContent = '0';
                        document.getElementById('countdown-hours').textContent = '0';
                        document.getElementById('countdown-minutes').textContent = '0';
                        document.getElementById('countdown-seconds').textContent = '0';
                        document.getElementById('countdown-message').textContent =
                            'Your check-in day is here!';
                        return;
                    }

                    const days = Math.floor(distance / (1000 * 60 * 60 * 24));
                    const hours = Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60));
                    const minutes = Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60));
                    const seconds = Math.floor((distance % (1000 * 60)) / 1000);

                    document.getElementById('countdown-days').textContent = days;
                    document.getElementById('countdown-hours').textContent = hours;
                    document.getElementById('countdown-minutes').textContent = minutes;
                    document.getElementById('countdown-seconds').textContent = seconds;

                    document.getElementById('countdown-message').textContent =
                        'Get ready for your next stay!';
                }

                updateCountdown();
                setInterval(updateCountdown, 1000);

            });
        </script>
    @endif

</x-app-layout>
