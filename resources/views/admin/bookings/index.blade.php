
<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                        BlueNest Administration
                    </span>

                    <h1 class="mt-2 text-3xl font-bold text-slate-900">
                        Manage Bookings
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Monitor all reservations and platform commission.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7M8 12h13"/>
                    </svg>
                    Back to Dashboard
                </a>
            </div>

            {{-- Statistics --}}
            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-2 lg:grid-cols-4">

                {{-- Total Bookings --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Total Bookings</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-slate-900">{{ $totalBookings }}</p>
                    <p class="mt-1 text-xs text-slate-400">All platform reservations</p>
                </div>

                {{-- Pending --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Pending</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-width="1.8" d="M12 7v5l3 2"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-amber-600">{{ $pendingBookings }}</p>
                    <p class="mt-1 text-xs text-slate-400">Awaiting confirmation</p>
                </div>

                {{-- Confirmed --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Confirmed</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-blue-600">{{ $confirmedBookings }}</p>
                    <p class="mt-1 text-xs text-slate-400">Approved reservations</p>
                </div>

                {{-- Completed --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Completed</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M5 12l4 4L19 6"/>
                            </svg>
                        </div>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-green-600">{{ $completedBookings }}</p>
                    <p class="mt-1 text-xs text-slate-400">Successfully completed stays</p>
                </div>
            </div>

            {{-- Financial Overview --}}
            <div class="mb-8 grid grid-cols-1 gap-5 md:grid-cols-3">

                {{-- Eligible Booking Value --}}
                <div class="rounded-2xl bg-blue-600 p-6 text-white shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-blue-100">Eligible Booking Value</p>
                        <svg class="h-6 w-6 text-blue-100" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M12 8c-2 0-3 1-3 2s1 2 3 2 3 1 3 2-1 2-3 2m0-8V6m0 12v-2m8-4a8 8 0 11-16 0 8 8 0 0116 0z"/>
                        </svg>
                    </div>

                    <p class="mt-4 text-2xl font-bold">
                        {{ number_format($eligibleBookingValue, 2) }} MAD
                    </p>

                    <p class="mt-2 text-xs text-blue-100">
                        Confirmed + completed bookings
                    </p>
                </div>

                {{-- Commission --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Platform Commission (8%)</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M9 15l6-6m-5 0h.01M14 15h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-4 text-2xl font-bold text-blue-600">
                        {{ number_format($totalCommission, 2) }} MAD
                    </p>

                    <p class="mt-2 text-xs text-slate-400">Estimated commission</p>
                </div>

                {{-- Payments --}}
                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Payments Recorded</p>
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 7h18v12H3zM3 10h18M7 15h3"/>
                            </svg>
                        </div>
                    </div>

                    <p class="mt-4 text-2xl font-bold text-green-600">
                        {{ number_format($totalPaymentsRecorded, 2) }} MAD
                    </p>

                    <p class="mt-2 text-xs text-slate-400">Total recorded payments</p>
                </div>
            </div>

            {{-- Search and Filter --}}
            <div class="mb-6 rounded-2xl border border-slate-100 bg-white p-5 shadow-sm">
                <div class="mb-5 flex items-center gap-3">
                    <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <circle cx="11" cy="11" r="7" stroke-width="1.8"/>
                            <path stroke-linecap="round" stroke-width="1.8" d="M16 16l4 4"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="font-bold text-slate-900">Search & Filter</h2>
                        <p class="text-xs text-slate-500">Find specific reservations.</p>
                    </div>
                </div>

                <form method="GET" action="{{ route('admin.bookings.index') }}"
                      class="grid grid-cols-1 gap-4 md:grid-cols-3">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Search client, apartment or owner..."
                        class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                    >

                    <select name="status"
                            class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10">

                        <option value="">All Bookings</option>

                        @foreach ($statuses as $bookingStatus)
                            <option value="{{ $bookingStatus }}"
                                @selected(($status ?? '') === $bookingStatus)>
                                {{ ucfirst($bookingStatus) }}
                            </option>
                        @endforeach
                    </select>

                    <div class="flex gap-2">
                        <button type="submit"
                                class="inline-flex flex-1 items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="11" cy="11" r="7" stroke-width="2"/>
                                <path stroke-linecap="round" stroke-width="2" d="M16 16l4 4"/>
                            </svg>
                            Search
                        </button>

                        <a href="{{ route('admin.bookings.index') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-200 px-5 py-3 text-sm font-semibold text-slate-600 transition hover:bg-slate-50">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Bookings Table --}}
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                {{-- Table Header --}}
                <div class="flex flex-col gap-2 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">
                            All Reservations
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Manage and monitor platform bookings.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-blue-50 px-4 py-2 text-sm font-bold text-blue-600">
                        {{ $bookings->total() }} Bookings Found
                    </span>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-slate-100">

                        <thead class="bg-slate-50">
                            <tr>
                                @foreach (['Client', 'Apartment', 'Owner', 'Dates', 'Total', 'Paid', 'Commission', 'Status'] as $heading)
                                    <th class="whitespace-nowrap px-6 py-4 text-left text-xs font-bold uppercase tracking-wider text-slate-500">
                                        {{ $heading }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-slate-100">

                            @forelse ($bookings as $booking)

                                @php
                                    $paidAmount = $booking->payments->sum('amount');

                                    $bookingCommission = in_array($booking->status, ['confirmed', 'completed'])
                                        ? $booking->total * $commissionRate
                                        : 0;

                                    $statusColors = [
                                        'pending' => 'bg-amber-50 text-amber-700 ring-amber-200',
                                        'confirmed' => 'bg-blue-50 text-blue-700 ring-blue-200',
                                        'completed' => 'bg-green-50 text-green-700 ring-green-200',
                                        'refused' => 'bg-red-50 text-red-700 ring-red-200',
                                    ];
                                @endphp

                                <tr class="transition hover:bg-slate-50">

                                    {{-- Client --}}
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $booking->user->name ?? 'Unknown client' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-500">
                                            {{ $booking->user->email ?? '' }}
                                        </p>
                                    </td>

                                    {{-- Apartment --}}
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $booking->flat->title ?? 'Apartment unavailable' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            Booking #{{ $booking->id }}
                                        </p>
                                    </td>

                                    {{-- Owner --}}
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <p class="text-sm font-semibold text-slate-900">
                                            {{ $booking->flat->user->name ?? 'Unknown owner' }}
                                        </p>
                                        <p class="mt-1 text-xs text-slate-400">
                                            Property owner
                                        </p>
                                    </td>

                                    {{-- Dates --}}
                                    <td class="whitespace-nowrap px-6 py-5 text-sm text-slate-600">
                                        <p>
                                            {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                        </p>
                                        <p class="my-1 text-xs text-slate-400">to</p>
                                        <p>
                                            {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                        </p>
                                    </td>

                                    {{-- Total --}}
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <span class="text-sm font-bold text-slate-900">
                                            {{ number_format($booking->total, 2) }} MAD
                                        </span>
                                    </td>

                                    {{-- Paid --}}
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <span class="text-sm font-semibold text-green-600">
                                            {{ number_format($paidAmount, 2) }} MAD
                                        </span>
                                    </td>

                                    {{-- Commission --}}
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <span class="text-sm font-semibold text-blue-600">
                                            {{ number_format($bookingCommission, 2) }} MAD
                                        </span>
                                    </td>

                                    {{-- Status --}}
                                    <td class="whitespace-nowrap px-6 py-5">
                                        <span class="inline-flex items-center rounded-full px-3 py-1.5 text-xs font-bold ring-1 ring-inset {{ $statusColors[$booking->status] ?? 'bg-slate-100 text-slate-600 ring-slate-200' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>

                                </tr>

                            @empty

                                <tr>
                                    <td colspan="8" class="px-6 py-16 text-center">
                                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v13H4V6a1 1 0 011-1z"/>
                                            </svg>
                                        </div>

                                        <h3 class="mt-4 text-base font-bold text-slate-900">
                                            No Bookings Found
                                        </h3>

                                        <p class="mt-1 text-sm text-slate-500">
                                            No reservations match your search criteria.
                                        </p>
                                    </td>
                                </tr>

                            @endforelse

                        </tbody>
                    </table>
                </div>

                {{-- Pagination --}}
                @if ($bookings->hasPages())
                    <div class="border-t border-slate-100 p-6">
                        {{ $bookings->links() }}
                    </div>
                @endif

            </div>

            {{-- Commission Note --}}
            <div class="mt-5 flex items-start gap-3 rounded-xl border border-blue-100 bg-blue-50/70 p-4">
                <svg class="mt-0.5 h-5 w-5 shrink-0 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                          d="M12 11v5m0-8h.01"/>
                </svg>

                <p class="text-xs leading-relaxed text-blue-700">
                    Commission is estimated at 8% of confirmed and completed booking totals.
                    It is not necessarily the amount already collected by BlueNest.
                </p>
            </div>

        </div>
    </div>
</x-app-layout>
