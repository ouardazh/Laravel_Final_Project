
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-10 flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <div class="mb-2 flex items-center gap-2">
                        <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                            BlueNest / Owner
                        </span>
                    </div>

                    <h1 class="text-3xl font-bold tracking-tight text-slate-900">
                        Owner Dashboard
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Manage your apartments and track your reservations.
                    </p>
                </div>

                <div class="flex flex-col gap-3 sm:flex-row">
                    <a href="{{ route('owner.bookings.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>

                        My Reservations
                    </a>

                    <a href="{{ route('owner.reviews.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-700">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M11.48 3.5a.75.75 0 011.04 0l2.2 2.23 3.13.46a.75.75 0 01.42 1.28l-2.26 2.2.53 3.12a.75.75 0 01-1.09.79L12 12.1l-2.8 1.48a.75.75 0 01-1.09-.79l.53-3.12-2.26-2.2a.75.75 0 01.42-1.28l3.13-.46 1.55-2.23z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M5 16.5v3h14v-3"/>
                        </svg>

                        Guest Reviews
                    </a>
                </div>
            </div>

            {{-- Statistics --}}
            <div class="mb-10 grid grid-cols-1 gap-5 sm:grid-cols-2 xl:grid-cols-3">

                {{-- Occupancy --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Occupancy Rate</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="mt-5 text-3xl font-bold text-blue-600">
                        {{ $occupancyRate }}%
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        {{ $bookedNights }} / {{ $availableNights }} booked nights
                    </p>
                </div>

                {{-- Pending Requests --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Pending Requests</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 7v5l3 2"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="mt-5 text-3xl font-bold text-amber-600">
                        {{ $pendingRequests }}
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        Reservations waiting for your response
                    </p>
                </div>

                {{-- Upcoming Arrivals --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Upcoming Arrivals</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="mt-5 text-3xl font-bold text-green-600">
                        {{ $upcomingArrivals->count() }}
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        Confirmed reservations
                    </p>
                </div>

                {{-- Revenue --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Revenue This Month</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 8c-2 0-3.5 1-3.5 2.5S10 13 12 13s3.5 1 3.5 2.5S14 18 12 18m0-12v12m0-15v3m0 12v3"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="mt-5 text-3xl font-bold text-slate-900">
                        {{ number_format($revenueThisMonth, 2) }}
                        <span class="text-base font-semibold text-slate-500">MAD</span>
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        From confirmed and completed reservations
                    </p>
                </div>

                {{-- Payments Received --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Payments Received</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 7h18v12H3zM3 10h18M7 15h3"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="mt-5 text-3xl font-bold text-green-600">
                        {{ number_format($moneyReceived, 2) }}
                        <span class="text-base font-semibold text-slate-500">MAD</span>
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        Total recorded payments
                    </p>
                </div>

                {{-- Outstanding --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-semibold text-slate-500">Outstanding Payments</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 9v4m0 4h.01M10.3 3.9L2.8 17a2 2 0 001.7 3h15a2 2 0 001.7-3L13.7 3.9a2 2 0 00-3.4 0z"/>
                            </svg>
                        </div>
                    </div>
                    <h2 class="mt-5 text-3xl font-bold text-red-600">
                        {{ number_format($moneyRemaining, 2) }}
                        <span class="text-base font-semibold text-slate-500">MAD</span>
                    </h2>
                    <p class="mt-2 text-xs text-slate-400">
                        Remaining amount to be collected
                    </p>
                </div>

            </div>

            {{-- Average Rating --}}
            <div class="mb-10 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                <div class="flex flex-col gap-5 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <p class="text-sm font-semibold text-slate-500">Average Rating</p>

                        <div class="mt-3 flex items-center gap-2">
                            <span class="text-3xl font-bold text-slate-900">
                                {{ $averageRating ? number_format($averageRating, 1) : 'N/A' }}
                            </span>
                            <svg class="h-7 w-7 text-amber-400" fill="currentColor" viewBox="0 0 20 20">
                                <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.538 1.118l-2.8-2.034a1 1 0 00-1.176 0l-2.8 2.034c-.783.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.363-1.118l-2.8-2.034c-.784-.57-.382-1.81.587-1.81h3.462a1 1 0 00.951-.69l1.07-3.292z"/>
                            </svg>
                        </div>

                        <p class="mt-2 text-sm text-slate-400">
                            Based on reviews from your guests
                        </p>
                    </div>

                    <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-amber-50 text-amber-500">
                        <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                  d="M12 3l2.4 5 5.5.8-4 3.9.9 5.5-4.8-2.6-4.8 2.6.9-5.5-4-3.9 5.5-.8L12 3z"/>
                        </svg>
                    </div>
                </div>
            </div>

            {{-- Upcoming Reservations --}}
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                <div class="flex flex-col gap-4 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <div class="flex items-center gap-2">
                            <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-blue-50 text-blue-600">
                                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-slate-900">
                                Upcoming Reservations
                            </h2>
                        </div>

                        <p class="mt-2 text-sm text-slate-500">
                            Your next confirmed guest arrivals
                        </p>
                    </div>

                    <a href="{{ route('owner.bookings.index') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 transition hover:text-blue-800">
                        View All

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 12h14m-6-6l6 6-6 6"/>
                        </svg>
                    </a>
                </div>

                @forelse($upcomingArrivals->take(5) as $booking)
                    <div class="flex flex-col gap-4 border-b border-slate-100 p-6 transition last:border-0 hover:bg-slate-50/70 md:flex-row md:items-center md:justify-between">

                        <div>
                            <h3 class="font-semibold text-slate-900">
                                {{ $booking->flat->title ?? 'Apartment' }}
                            </h3>

                            <p class="mt-2 flex items-center gap-2 text-sm text-slate-500">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M16 18a4 4 0 00-8 0m8 0H4m12 0h4m-8-9a3 3 0 110-6 3 3 0 010 6z"/>
                                </svg>
                                Guest: {{ $booking->user->name ?? 'Unknown' }}
                            </p>

                            <p class="mt-2 flex items-center gap-2 text-sm text-slate-500">
                                <svg class="h-4 w-4 text-slate-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 01-1 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                                </svg>
                                {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                -
                                {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                            </p>
                        </div>

                        <div class="flex flex-row items-center justify-between gap-4 md:flex-col md:items-end">
                            <p class="text-lg font-bold text-slate-900">
                                {{ number_format($booking->total, 2) }} MAD
                            </p>

                            <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 ring-1 ring-inset ring-green-200">
                                <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                Confirmed
                            </span>
                        </div>

                    </div>
                @empty
                    <div class="px-6 py-14 text-center">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13a1 1 0 01-1 1H5a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <h3 class="mt-4 text-base font-semibold text-slate-900">
                            No upcoming reservations
                        </h3>

                        <p class="mt-1 text-sm text-slate-500">
                            You don't have any upcoming reservations yet.
                        </p>
                    </div>
                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>
