
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            My Bookings
        </h2>
    </x-slot>

    <section class="max-w-7xl mx-auto px-6 py-10">

        <div class="mb-8">
            <h1 class="text-3xl font-bold text-gray-900">
                My Bookings
            </h1>

            <p class="text-gray-500 mt-2">
                Manage and track your apartment reservations.
            </p>
        </div>

        @if (session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @forelse ($bookings as $booking)

            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 mb-6 overflow-hidden">

                <div class="grid grid-cols-1 md:grid-cols-4">

                    <!-- Apartment Image -->
                    <div class="h-48 md:h-full">

                        @if ($booking->flat && $booking->flat->photos->isNotEmpty())

                            <img
                                src="{{ asset('storage/' . $booking->flat->photos->first()->path) }}"
                                alt="{{ $booking->flat->title }}"
                                class="w-full h-full object-cover"
                            >

                        @else

                            <div class="w-full h-full min-h-48 bg-gray-200 flex items-center justify-center text-gray-500">
                                No image
                            </div>

                        @endif

                    </div>

                    <!-- Booking Information -->
                    <div class="md:col-span-3 p-6">

                        <div class="flex flex-col sm:flex-row sm:justify-between gap-4">

                            <div>
                                <h2 class="text-xl font-bold text-gray-900">
                                    {{ $booking->flat->title ?? 'Apartment unavailable' }}
                                </h2>

                                <p class="text-gray-500 mt-1">
                                    {{ $booking->flat->neighborhood->name ?? 'Al Hoceima' }}
                                </p>
                            </div>

                            <div>
                                @php
                                    $statusColors = [
                                         'pending' => 'bg-yellow-100 text-yellow-700',
                                         'confirmed' => 'bg-green-100 text-green-700',
                                         'refused' => 'bg-red-100 text-red-700',
                                         'cancelled' => 'bg-gray-100 text-gray-700',
                                         'completed' => 'bg-blue-100 text-blue-700',
                                    ];

                                    $status = strtolower($booking->status);
                                @endphp

                                <span class="px-4 py-2 rounded-full text-sm font-semibold {{ $statusColors[$status] ?? 'bg-gray-100 text-gray-700' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </div>

                        </div>

                        <div class="grid grid-cols-2 sm:grid-cols-4 gap-5 mt-6">

                            <div>
                                <p class="text-sm text-gray-500">Check-in</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $booking->start_date }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Check-out</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $booking->end_date }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Guests</p>
                                <p class="font-semibold text-gray-800">
                                    {{ $booking->guests }}
                                </p>
                            </div>

                            <div>
                                <p class="text-sm text-gray-500">Total</p>
                                <p class="font-bold text-blue-600">
                                    {{ number_format($booking->total, 2) }} MAD
                                </p>
                            </div>

                        </div>

                        <div class="border-t border-gray-100 mt-6 pt-4 flex justify-between items-center">

                            <p class="text-sm text-gray-500">
                                {{ $booking->nights }} nights
                            </p>

                            @if ($booking->flat)
                                <a
                                    href="{{ route('flats.show', $booking->flat) }}"
                                    class="text-blue-600 font-semibold hover:text-blue-800"
                                >
                                    View Apartment →
                                </a>
                            @endif

                        </div>

                    </div>

                </div>

            </div>

        @empty

            <div class="bg-white rounded-2xl border border-gray-100 p-12 text-center">

                <div class="text-5xl mb-4">🏡</div>

                <h2 class="text-xl font-bold text-gray-900">
                    No bookings yet
                </h2>

                <p class="text-gray-500 mt-2">
                    You haven't booked an apartment yet. Start exploring!
                </p>

                <a
                    href="{{ route('flats.index') }}"
                    class="inline-block mt-6 bg-blue-600 text-white px-6 py-3 rounded-lg font-semibold hover:bg-blue-700 transition"
                >
                    Explore Apartments
                </a>

            </div>

        @endforelse

    </section>

</x-app-layout>
