
<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Owner Dashboard
                    </h1>
                    <p class="text-gray-500 mt-2">
                        Manage your apartments and track your reservations.
                    </p>
                </div>

                <div class="flex flex-col sm:flex-row gap-3 mt-4 sm:mt-0">

                    <a href="{{ route('owner.bookings.index') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-blue-600 px-5 py-3 text-white font-semibold hover:bg-blue-700 transition">
                        My Reservations
                    </a>

                    <a href="{{ route('owner.reviews.index') }}"
                       class="inline-flex items-center justify-center rounded-xl bg-white border border-blue-200 px-5 py-3 text-blue-700 font-semibold hover:bg-blue-50 transition">
                        Guest Reviews
                    </a>

                </div>
            </div>

            <!-- Statistics -->
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 mb-10">

                <!-- Occupancy -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Occupancy Rate</p>
                    <h2 class="text-3xl font-bold text-blue-600 mt-3">
                        {{ $occupancyRate }}%
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        {{ $bookedNights }} / {{ $availableNights }} booked nights
                    </p>
                </div>

                <!-- Pending Requests -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Pending Requests</p>
                    <h2 class="text-3xl font-bold text-orange-500 mt-3">
                        {{ $pendingRequests }}
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Reservations waiting for your response
                    </p>
                </div>

                <!-- Upcoming Arrivals -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Upcoming Arrivals</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-3">
                        {{ $upcomingArrivals->count() }}
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Confirmed reservations
                    </p>
                </div>

                <!-- Revenue -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Revenue This Month</p>
                    <h2 class="text-3xl font-bold text-gray-900 mt-3">
                        {{ number_format($revenueThisMonth, 2) }}
                        <span class="text-base font-medium text-gray-500">MAD</span>
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        From confirmed and completed reservations
                    </p>
                </div>

                <!-- Received -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Payments Received</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-3">
                        {{ number_format($moneyReceived, 2) }}
                        <span class="text-base font-medium text-gray-500">MAD</span>
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Total recorded payments
                    </p>
                </div>

                <!-- Outstanding -->
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6">
                    <p class="text-sm font-medium text-gray-500">Outstanding Payments</p>
                    <h2 class="text-3xl font-bold text-red-500 mt-3">
                        {{ number_format($moneyRemaining, 2) }}
                        <span class="text-base font-medium text-gray-500">MAD</span>
                    </h2>
                    <p class="text-sm text-gray-400 mt-2">
                        Remaining amount to be collected
                    </p>
                </div>

            </div>

            <!-- Average Rating -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-10">
                <p class="text-sm font-medium text-gray-500">Average Rating</p>
                <div class="flex items-center gap-2 mt-3">
                    <span class="text-3xl font-bold text-gray-900">
                        {{ $averageRating ? number_format($averageRating, 1) : 'N/A' }}
                    </span>
                    <span class="text-yellow-400 text-2xl">★</span>
                </div>
                <p class="text-sm text-gray-400 mt-2">
                    Based on reviews from your guests
                </p>
            </div>

            <!-- Upcoming Reservations -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="flex items-center justify-between p-6 border-b border-gray-100">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">
                            Upcoming Reservations
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Your next confirmed guest arrivals
                        </p>
                    </div>

                    <a href="{{ route('owner.bookings.index') }}"
                       class="text-blue-600 font-semibold hover:text-blue-800">
                        View All →
                    </a>
                </div>

                @forelse($upcomingArrivals->take(5) as $booking)
                    <div class="p-6 border-b border-gray-100 last:border-0 flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                        <div>
                            <h3 class="font-semibold text-gray-900">
                                {{ $booking->flat->title ?? 'Apartment' }}
                            </h3>

                            <p class="text-sm text-gray-500 mt-1">
                                Guest: {{ $booking->user->name ?? 'Unknown' }}
                            </p>

                            <p class="text-sm text-gray-500 mt-1">
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                            </p>
                        </div>

                        <div class="md:text-right">
                            <p class="font-bold text-gray-900">
                                {{ number_format($booking->total, 2) }} MAD
                            </p>

                            <span class="inline-block mt-2 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                Confirmed
                            </span>
                        </div>

                    </div>
                @empty
                    <div class="p-10 text-center">
                        <p class="text-gray-500">
                            You don't have any upcoming reservations yet.
                        </p>
                    </div>
                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>
