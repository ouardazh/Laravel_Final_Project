
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('admin.dashboard') }}"
                   class="text-sm text-blue-600 hover:text-blue-800">
                    ← Back to Dashboard
                </a>

                <h1 class="mt-3 text-3xl font-bold text-gray-900">
                    Manage Bookings
                </h1>

                <p class="mt-2 text-gray-500">
                    Monitor all reservations and platform commission.
                </p>
            </div>

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-8">
                @foreach ([
                    ['Total Bookings', $totalBookings, 'text-gray-900'],
                    ['Pending', $pendingBookings, 'text-yellow-600'],
                    ['Confirmed', $confirmedBookings, 'text-blue-600'],
                    ['Completed', $completedBookings, 'text-green-600'],
                ] as [$label, $value, $color])
                    <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                        <p class="text-sm text-gray-500">{{ $label }}</p>
                        <p class="text-3xl font-bold {{ $color }} mt-2">{{ $value }}</p>
                    </div>
                @endforeach
            </div>

            {{-- Commission --}}
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5 mb-8">
                <div class="bg-blue-600 text-white p-6 rounded-2xl shadow-sm">
                    <p class="text-sm text-blue-100">Eligible Booking Value</p>
                    <p class="text-2xl font-bold mt-2">
                        {{ number_format($eligibleBookingValue, 2) }} MAD
                    </p>
                    <p class="text-xs text-blue-100 mt-2">Confirmed + completed bookings</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Platform Commission (8%)</p>
                    <p class="text-2xl font-bold text-blue-600 mt-2">
                        {{ number_format($totalCommission, 2) }} MAD
                    </p>
                    <p class="text-xs text-gray-400 mt-2">Estimated commission</p>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border border-gray-100">
                    <p class="text-sm text-gray-500">Payments Recorded</p>
                    <p class="text-2xl font-bold text-green-600 mt-2">
                        {{ number_format($totalPaymentsRecorded, 2) }} MAD
                    </p>
                    <p class="text-xs text-gray-400 mt-2">Total recorded payments</p>
                </div>
            </div>

            {{-- Search and Filter --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-5 mb-6">
                <form method="GET" action="{{ route('admin.bookings.index') }}"
                      class="grid grid-cols-1 md:grid-cols-3 gap-4">

                    <input
                        type="text"
                        name="search"
                        value="{{ $search ?? '' }}"
                        placeholder="Search client, apartment or owner..."
                        class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                    <select name="status"
                            class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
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
                                class="flex-1 bg-blue-600 hover:bg-blue-700 text-white rounded-xl px-5 py-2 font-semibold">
                            Search
                        </button>

                        <a href="{{ route('admin.bookings.index') }}"
                           class="px-5 py-2 rounded-xl border border-gray-300 text-gray-600 hover:bg-gray-50">
                            Reset
                        </a>
                    </div>
                </form>
            </div>

            {{-- Bookings Table --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900">All Reservations</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $bookings->total() }} bookings found
                    </p>
                </div>

                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-100">
                        <thead class="bg-gray-50">
                            <tr>
                                @foreach (['Client', 'Apartment', 'Owner', 'Dates', 'Total', 'Paid', 'Commission', 'Status'] as $heading)
                                    <th class="px-6 py-4 text-left text-xs font-semibold text-gray-500 uppercase whitespace-nowrap">
                                        {{ $heading }}
                                    </th>
                                @endforeach
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100">
                            @forelse ($bookings as $booking)
                                @php
                                    $paidAmount = $booking->payments->sum('amount');

                                    $bookingCommission = in_array($booking->status, ['confirmed', 'completed'])
                                        ? $booking->total * $commissionRate
                                        : 0;

                                    $statusColors = [
                                        'pending' => 'bg-yellow-100 text-yellow-700',
                                        'confirmed' => 'bg-blue-100 text-blue-700',
                                        'completed' => 'bg-green-100 text-green-700',
                                        'rejected' => 'bg-red-100 text-red-700',
                                    ];
                                @endphp

                                <tr class="hover:bg-gray-50">
                                    <td class="px-6 py-4">
                                        <p class="font-semibold text-gray-900">
                                            {{ $booking->user->name ?? 'Unknown client' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            {{ $booking->user->email ?? '' }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900">
                                            {{ $booking->flat->title ?? 'Apartment unavailable' }}
                                        </p>
                                        <p class="text-xs text-gray-500">
                                            Booking #{{ $booking->id }}
                                        </p>
                                    </td>

                                    <td class="px-6 py-4">
                                        <p class="font-medium text-gray-900">
                                            {{ $booking->flat->user->name ?? 'Unknown owner' }}
                                        </p>
                                        <p class="text-xs text-gray-500">Property owner</p>
                                    </td>

                                    <td class="px-6 py-4 text-sm text-gray-600 whitespace-nowrap">
                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                        <span class="text-gray-400">to</span>
                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                    </td>

                                    <td class="px-6 py-4 font-semibold text-gray-900 whitespace-nowrap">
                                        {{ number_format($booking->total, 2) }} MAD
                                    </td>

                                    <td class="px-6 py-4 text-sm text-green-600 font-medium whitespace-nowrap">
                                        {{ number_format($paidAmount, 2) }} MAD
                                    </td>

                                    <td class="px-6 py-4 text-sm text-blue-600 font-semibold whitespace-nowrap">
                                        {{ number_format($bookingCommission, 2) }} MAD
                                    </td>

                                    <td class="px-6 py-4">
                                        <span class="inline-flex px-3 py-1 rounded-full text-xs font-semibold {{ $statusColors[$booking->status] ?? 'bg-gray-100 text-gray-700' }}">
                                            {{ ucfirst($booking->status) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="8" class="px-6 py-12 text-center text-gray-500">
                                        No bookings found.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                @if ($bookings->hasPages())
                    <div class="p-6 border-t border-gray-100">
                        {{ $bookings->links() }}
                    </div>
                @endif
            </div>

            <p class="mt-4 text-xs text-gray-400">
                Commission is estimated at 8% of confirmed and completed booking totals.
                It is not necessarily the amount already collected by BackHome.
            </p>
        </div>
    </div>
</x-app-layout>
