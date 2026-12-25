
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-10 flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

                <div>
                    <span class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                        BlueNest Administration
                    </span>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        Admin Dashboard
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Manage BlueNest and monitor platform performance.
                    </p>
                </div>

                <div class="inline-flex w-fit items-center gap-2 rounded-full border border-blue-100 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                    <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                    Platform Overview
                </div>

            </div>


            {{-- Users Overview --}}
            <section class="mb-10">

                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-900">
                        Users Overview
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Overview of registered platform users.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- Total Users --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Total Users</p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M17 20h5v-2a4 4 0 00-5-3.87M9 20H2v-2a4 4 0 017.75-1.4M15 20v-2a4 4 0 00-6 0v2m6-11a3 3 0 11-6 0 3 3 0 016 0zm6 1a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-5 text-3xl font-bold text-slate-900">
                            {{ $totalUsers }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Registered accounts</p>
                    </div>

                    {{-- Owners --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Owners</p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 10l9-7 9 7v10a1 1 0 01-1 1h-6v-7h-4v7H4a1 1 0 01-1-1V10z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-5 text-3xl font-bold text-blue-600">
                            {{ $totalOwners }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Property owners</p>
                    </div>

                    {{-- Clients --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Clients</p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-sky-50 text-sky-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M16 21v-2a4 4 0 00-8 0v2m4-10a4 4 0 110-8 4 4 0 010 8zm8 10v-2a4 4 0 00-3-3.87"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-5 text-3xl font-bold text-slate-900">
                            {{ $totalClients }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Registered clients</p>
                    </div>

                </div>
            </section>


            {{-- Apartments Overview --}}
            <section class="mb-10">

                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-900">
                        Apartments Overview
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Monitor property listings across the platform.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                    {{-- Total Apartments --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Total Apartments</p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 21h18M5 21V7l8-4 8 4v14M9 21v-6h6v6"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-5 text-3xl font-bold text-slate-900">
                            {{ $totalApartments }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">All listed properties</p>
                    </div>

                    {{-- Published Apartments --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Published Apartments</p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-5 text-3xl font-bold text-green-600">
                            {{ $publishedApartments }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Visible to clients</p>
                    </div>

                </div>
            </section>


            {{-- Bookings Overview --}}
            <section class="mb-10">

                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-900">
                        Bookings Overview
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Track reservation activity and booking statuses.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                    {{-- Total Bookings --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <p class="text-sm font-medium text-slate-500">Total Bookings</p>
                        <p class="mt-4 text-3xl font-bold text-slate-900">
                            {{ $totalBookings }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">All reservations</p>
                    </div>

                    {{-- Pending --}}
                    <div class="rounded-2xl border border-yellow-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-yellow-500"></span>
                            <p class="text-sm font-medium text-slate-500">Pending</p>
                        </div>
                        <p class="mt-4 text-3xl font-bold text-yellow-600">
                            {{ $pendingBookings }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Awaiting response</p>
                    </div>

                    {{-- Confirmed --}}
                    <div class="rounded-2xl border border-blue-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-blue-600"></span>
                            <p class="text-sm font-medium text-slate-500">Confirmed</p>
                        </div>
                        <p class="mt-4 text-3xl font-bold text-blue-600">
                            {{ $confirmedBookings }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Approved reservations</p>
                    </div>

                    {{-- Completed --}}
                    <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center gap-2">
                            <span class="h-2 w-2 rounded-full bg-green-500"></span>
                            <p class="text-sm font-medium text-slate-500">Completed</p>
                        </div>
                        <p class="mt-4 text-3xl font-bold text-green-600">
                            {{ $completedBookings }}
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Finished stays</p>
                    </div>

                </div>
            </section>


            {{-- Financial Overview --}}
            <section class="mb-10">

                <div class="mb-5">
                    <h2 class="text-xl font-bold text-slate-900">
                        Financial Overview
                    </h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Monitor booking value, platform commission and payments.
                    </p>
                </div>

                <div class="grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-3">

                    {{-- Booking Value --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Booking Value</p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-slate-100 text-slate-600">
                                <span class="text-lg font-bold">DH</span>
                            </div>
                        </div>
                        <p class="mt-5 text-2xl font-bold text-slate-900">
                            {{ number_format($totalBookingValue, 2) }} MAD
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Total booking amount</p>
                    </div>

                    {{-- Commission --}}
                    <div class="rounded-2xl border border-blue-100 bg-blue-50 p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-semibold text-blue-700">
                                BlueNest Commission (8%)
                            </p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-white text-blue-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 8c-2 0-3 1-3 2s1 2 3 2 3 1 3 2-1 2-3 2m0-10V6m0 12v-2m9-4a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-5 text-2xl font-bold text-blue-700">
                            {{ number_format($totalCommission, 2) }} MAD
                        </p>
                        <p class="mt-2 text-xs text-blue-600/70">Platform earnings</p>
                    </div>

                    {{-- Payments --}}
                    <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:shadow-md">
                        <div class="flex items-center justify-between">
                            <p class="text-sm font-medium text-slate-500">Payments Received</p>
                            <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                                <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
                                </svg>
                            </div>
                        </div>
                        <p class="mt-5 text-2xl font-bold text-green-600">
                            {{ number_format($totalPaymentsReceived, 2) }} MAD
                        </p>
                        <p class="mt-2 text-xs text-slate-400">Successfully received</p>
                    </div>

                </div>
            </section>


            {{-- Platform Monitoring --}}
            <section class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">

                <div class="flex items-start gap-4">

                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3v18h18M7 14l4-4 4 4 6-7"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-900">
                            Platform Monitoring
                        </h2>

                        <p class="mt-2 text-sm leading-7 text-slate-500">
                            Monitor reservations, owner activity and platform revenue.
                            BlueNest earns an 8% commission on confirmed bookings.
                            Completed bookings are also included in the cumulative commission calculation.
                        </p>
                    </div>

                </div>

            </section>

        </div>
    </div>

</x-app-layout>
