
<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-6">

            {{-- Header --}}
            <div class="flex flex-col md:flex-row md:items-center md:justify-between mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">
                        Reservations
                    </h1>
                    <p class="text-gray-500 mt-2">
                        Manage reservations and payments for your apartments.
                    </p>
                </div>

                <a href="{{ route('flats.index') }}"
                   class="mt-4 md:mt-0 inline-flex items-center px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                    View Apartments
                </a>
            </div>

            {{-- Success --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-6 p-4 bg-red-100 text-red-700 rounded-xl">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Statistics --}}
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-6 mb-10">

                <div class="bg-white p-6 rounded-2xl shadow-sm border">
                    <p class="text-gray-500 text-sm">Pending</p>
                    <h2 class="text-3xl font-bold text-yellow-600 mt-2">
                        {{ $bookings->where('status', 'pending')->count() }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border">
                    <p class="text-gray-500 text-sm">Confirmed</p>
                    <h2 class="text-3xl font-bold text-green-600 mt-2">
                        {{ $bookings->where('status', 'confirmed')->count() }}
                    </h2>
                </div>

                <div class="bg-white p-6 rounded-2xl shadow-sm border">
                    <p class="text-gray-500 text-sm">Refused</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-2">
                        {{ $bookings->where('status', 'refused')->count() }}
                    </h2>
                </div>

            </div>

            {{-- Reservations --}}
            <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-900">
                        All Reservations
                    </h2>
                </div>

                @forelse($bookings as $booking)

                    @php
                        $total = (float) $booking->total;
                        $deposit = (float) $booking->deposit;
                        $paid = (float) $booking->payments->sum('amount');
                        $remaining = max(0, round($total - $paid, 2));

                        $depositPaid = (float) $booking->payments
                            ->where('type', 'deposit')
                            ->sum('amount');

                        $depositRemaining = max(0, round($deposit - $depositPaid, 2));

                        $canPay = in_array($booking->status, ['confirmed', 'completed']);
                    @endphp

                    <div class="p-6 border-b last:border-0">

                        <div class="flex flex-col lg:flex-row lg:items-start lg:justify-between gap-6">

                            {{-- Client and Apartment --}}
                            <div class="flex-1">

                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $booking->flat->title ?? 'Apartment unavailable' }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Client: {{ $booking->user->name ?? 'Unknown client' }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $booking->user->email ?? '' }}
                                </p>

                                <div class="flex flex-wrap gap-4 mt-4 text-sm text-gray-600">
                                    <span>
                                        Check-in:
                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                    </span>

                                    <span>
                                        Check-out:
                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                    </span>

                                    <span>{{ $booking->nights }} Nights</span>
                                    <span>{{ $booking->guests }} Guests</span>
                                </div>

                                @if($booking->message)
                                    <div class="mt-3 p-3 bg-gray-50 rounded-lg">
                                        <p class="text-sm text-gray-600">
                                            <strong>Client message:</strong>
                                            {{ $booking->message }}
                                        </p>
                                    </div>
                                @endif

                            </div>

                            {{-- Price and Status --}}
                            <div class="lg:text-right lg:min-w-56">

                                <p class="text-2xl font-bold text-gray-900">
                                    {{ number_format($total, 2) }} MAD
                                </p>

                                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $booking->status === 'refused' ? 'bg-red-100 text-red-700' : '' }}
                                    {{ $booking->status === 'cancelled' ? 'bg-gray-100 text-gray-700' : '' }}
                                    {{ $booking->status === 'completed' ? 'bg-blue-100 text-blue-700' : '' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>

                                {{-- Booking Actions --}}
                                @if($booking->status === 'pending')
                                    <div class="flex gap-2 mt-4">

                                        {{-- Accept --}}
                                        <form action="{{ route('owner.bookings.updateStatus', $booking) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="confirmed">

                                            <button type="submit"
                                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                                Accept
                                            </button>
                                        </form>

                                        {{-- Refuse --}}
                                        <form action="{{ route('owner.bookings.updateStatus', $booking) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to refuse this reservation?')">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="refused">

                                            <button type="submit"
                                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                                Refuse
                                            </button>
                                        </form>

                                    </div>
                                @endif

                            </div>
                        </div>

                        {{-- Payment Section --}}
                        <div class="mt-6 p-5 bg-blue-50 rounded-2xl">

                            <h4 class="font-bold text-gray-900 mb-4">
                                Payment Details
                            </h4>

                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">

                                <div class="bg-white p-4 rounded-xl">
                                    <p class="text-sm text-gray-500">Total</p>
                                    <p class="text-lg font-bold text-gray-900">
                                        {{ number_format($total, 2) }} MAD
                                    </p>
                                </div>

                                <div class="bg-white p-4 rounded-xl">
                                    <p class="text-sm text-gray-500">Paid</p>
                                    <p class="text-lg font-bold text-green-600">
                                        {{ number_format($paid, 2) }} MAD
                                    </p>
                                </div>

                                <div class="bg-white p-4 rounded-xl">
                                    <p class="text-sm text-gray-500">Remaining</p>
                                    <p class="text-lg font-bold text-red-600">
                                        {{ number_format($remaining, 2) }} MAD
                                    </p>
                                </div>

                            </div>

                            <div class="mt-4 text-sm text-gray-700">
                                <p>
                                    Required deposit (30%):
                                    <strong>{{ number_format($deposit, 2) }} MAD</strong>
                                </p>

                                <p class="mt-1">
                                    Deposit paid:
                                    <strong>{{ number_format($depositPaid, 2) }} MAD</strong>
                                </p>

                                <p class="mt-1">
                                    Deposit remaining:
                                    <strong>{{ number_format($depositRemaining, 2) }} MAD</strong>
                                </p>
                            </div>

                            {{-- Payment Forms --}}
                            @if($canPay && $remaining > 0)

                                <div class="flex flex-col sm:flex-row flex-wrap gap-3 mt-5">

                                    {{-- Deposit --}}
                                    @if($depositRemaining > 0)

                                        <form action="{{ route('owner.bookings.payments.store', $booking) }}"
                                              method="POST"
                                              class="flex flex-wrap items-center gap-2">
                                            @csrf

                                            <input type="hidden" name="type" value="deposit">

                                            <select name="method"
                                                    required
                                                    class="rounded-lg border-gray-300 text-sm">
                                                <option value="">Payment method</option>
                                                <option value="cash">Cash</option>
                                                <option value="transfer">Transfer</option>
                                                <option value="card">Card</option>
                                            </select>

                                            <button type="submit"
                                                    class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">
                                                Record Deposit
                                            </button>
                                        </form>

                                    @endif

                                    {{-- Balance --}}
                                    @if($depositRemaining <= 0 && $remaining > 0)

                                        <form action="{{ route('owner.bookings.payments.store', $booking) }}"
                                              method="POST"
                                              class="flex flex-wrap items-center gap-2">
                                            @csrf

                                            <input type="hidden" name="type" value="balance">

                                            <select name="method"
                                                    required
                                                    class="rounded-lg border-gray-300 text-sm">
                                                <option value="">Payment method</option>
                                                <option value="cash">Cash</option>
                                                <option value="transfer">Transfer</option>
                                                <option value="card">Card</option>
                                            </select>

                                            <button type="submit"
                                                    class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">
                                                Record Balance
                                            </button>
                                        </form>

                                    @endif

                                </div>

                            @elseif(!$canPay)

                                <p class="mt-4 text-sm text-gray-500">
                                    Payments are available after the reservation is confirmed.
                                </p>

                            @else

                                <p class="mt-4 text-sm font-semibold text-green-700">
                                    This reservation is fully paid.
                                </p>

                            @endif

                            {{-- Payment History --}}
                            @if($booking->payments->isNotEmpty())

                                <div class="mt-6 border-t border-blue-200 pt-4">

                                    <h5 class="font-semibold text-gray-800 mb-3">
                                        Payment History
                                    </h5>

                                    <div class="space-y-2">

                                        @foreach($booking->payments->sortByDesc('paid_at') as $payment)

                                            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between bg-white rounded-lg p-3 text-sm gap-2">

                                                <div>
                                                    <span class="font-semibold">
                                                        {{ ucfirst($payment->type) }}
                                                    </span>

                                                    <span class="text-gray-500">
                                                        · {{ ucfirst($payment->method) }}
                                                    </span>

                                                    <p class="text-gray-500 text-xs mt-1">
                                                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, H:i') }}
                                                    </p>
                                                </div>

                                                <span class="font-bold text-green-600">
                                                    {{ number_format($payment->amount, 2) }} MAD
                                                </span>

                                            </div>

                                        @endforeach

                                    </div>
                                </div>

                            @endif

                        </div>

                    </div>

                @empty

                    <div class="p-12 text-center">
                        <div class="text-5xl mb-4">📅</div>

                        <h3 class="text-xl font-semibold text-gray-800">
                            No reservations yet
                        </h3>

                        <p class="text-gray-500 mt-2">
                            Reservations for your apartments will appear here.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>
