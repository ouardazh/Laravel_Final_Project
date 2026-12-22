
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                        BlueNest / Owner
                    </span>
                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        Reservations
                    </h1>
                    <p class="mt-2 text-sm text-slate-500">
                        Manage reservations and payments for your apartments.
                    </p>
                </div>

                <a href="{{ route('flats.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-7h6v7"/>
                    </svg>
                    View Apartments
                </a>
            </div>

            {{-- Flash Messages --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Statistics --}}
            <div class="mb-8 grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Pending</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-amber-50 text-amber-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <circle cx="12" cy="12" r="9" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 7v5l3 2"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-amber-600">
                        {{ $bookings->where('status', 'pending')->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Waiting for your response</p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Confirmed</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-green-50 text-green-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-green-600">
                        {{ $bookings->where('status', 'confirmed')->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Approved reservations</p>
                </div>

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <p class="text-sm font-medium text-slate-500">Refused</p>
                        <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-red-50 text-red-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </span>
                    </div>
                    <p class="mt-4 text-3xl font-bold text-red-600">
                        {{ $bookings->where('status', 'refused')->count() }}
                    </p>
                    <p class="mt-1 text-xs text-slate-400">Declined reservations</p>
                </div>

            </div>

            {{-- Reservations Heading --}}
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 class="text-xl font-bold text-slate-900">All Reservations</h2>
                    <p class="mt-1 text-sm text-slate-500">
                        Review booking details and manage payments.
                    </p>
                </div>
            </div>

            {{-- Reservations List --}}
            <div class="space-y-5">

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

                        $statusStyles = [
                            'pending' => 'bg-amber-50 text-amber-700',
                            'confirmed' => 'bg-green-50 text-green-700',
                            'refused' => 'bg-red-50 text-red-700',
                            'cancelled' => 'bg-slate-100 text-slate-600',
                            'completed' => 'bg-blue-50 text-blue-700',
                        ];
                    @endphp

                    <article class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">

                        {{-- Booking Main Information --}}
                        <div class="flex flex-col gap-6 p-6 lg:flex-row lg:items-start lg:justify-between">

                            <div class="min-w-0 flex-1">

                                <div class="flex items-start gap-4">
                                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-7h6v7"/>
                                        </svg>
                                    </div>

                                    <div class="min-w-0">
                                        <h3 class="text-lg font-bold text-slate-900">
                                            {{ $booking->flat->title ?? 'Apartment unavailable' }}
                                        </h3>
                                        <p class="mt-1 text-sm text-slate-500">
                                            {{ $booking->user->name ?? 'Unknown client' }}
                                        </p>
                                        <p class="text-sm text-slate-400">
                                            {{ $booking->user->email ?? '' }}
                                        </p>
                                    </div>
                                </div>

                                <div class="mt-5 flex flex-wrap gap-x-6 gap-y-3 text-sm text-slate-600">
                                    <span>
                                        <span class="font-semibold text-slate-800">Check-in:</span>
                                        {{ \Carbon\Carbon::parse($booking->start_date)->format('d M Y') }}
                                    </span>

                                    <span>
                                        <span class="font-semibold text-slate-800">Check-out:</span>
                                        {{ \Carbon\Carbon::parse($booking->end_date)->format('d M Y') }}
                                    </span>

                                    <span>{{ $booking->nights }} Nights</span>
                                    <span>{{ $booking->guests }} Guests</span>
                                </div>

                                @if($booking->message)
                                    <div class="mt-4 border-l-2 border-blue-300 pl-4">
                                        <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                                            Client message
                                        </p>
                                        <p class="mt-1 text-sm leading-relaxed text-slate-600">
                                            {{ $booking->message }}
                                        </p>
                                    </div>
                                @endif

                            </div>

                            {{-- Status and Actions --}}
                            <div class="flex flex-col gap-3 lg:min-w-48 lg:items-end">

                                <p class="text-2xl font-bold text-slate-900">
                                    {{ number_format($total, 2) }}
                                    <span class="text-sm font-medium text-slate-500">MAD</span>
                                </p>

                                <span class="inline-flex w-fit rounded-full px-3 py-1.5 text-xs font-semibold {{ $statusStyles[$booking->status] ?? 'bg-slate-100 text-slate-600' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>

                                @if($booking->status === 'pending')
                                    <div class="mt-2 flex flex-wrap gap-2">

                                        <form action="{{ route('owner.bookings.updateStatus', $booking) }}" method="POST">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="confirmed">

                                            <button type="submit"
                                                    class="rounded-lg bg-green-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-green-700">
                                                Accept
                                            </button>
                                        </form>

                                        <form action="{{ route('owner.bookings.updateStatus', $booking) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to refuse this reservation?')">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="refused">

                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">
                                                Refuse
                                            </button>
                                        </form>

                                    </div>
                                @endif

                            </div>
                        </div>

                        {{-- Payment Details: simple section, no nested card --}}
                        <div class="border-t border-slate-100 bg-slate-50/70 px-6 py-6">

                            <div class="mb-5 flex items-center gap-2">
                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                          d="M3 7h18v12H3zM3 10h18M7 15h3"/>
                                </svg>
                                <h4 class="font-bold text-slate-900">Payment Details</h4>
                            </div>

                            {{-- Amounts --}}
                            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                                <div>
                                    <p class="text-sm text-slate-500">Total Amount</p>
                                    <p class="mt-1 text-lg font-bold text-slate-900">
                                        {{ number_format($total, 2) }} MAD
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-slate-500">Paid Amount</p>
                                    <p class="mt-1 text-lg font-bold text-green-600">
                                        {{ number_format($paid, 2) }} MAD
                                    </p>
                                </div>

                                <div>
                                    <p class="text-sm text-slate-500">Remaining Amount</p>
                                    <p class="mt-1 text-lg font-bold text-red-600">
                                        {{ number_format($remaining, 2) }} MAD
                                    </p>
                                </div>

                            </div>

                            <div class="mt-5 grid grid-cols-1 gap-3 border-t border-slate-200 pt-4 sm:grid-cols-3">
                                <p class="text-sm text-slate-600">
                                    Required deposit (30%):
                                    <strong class="text-slate-900">{{ number_format($deposit, 2) }} MAD</strong>
                                </p>

                                <p class="text-sm text-slate-600">
                                    Deposit paid:
                                    <strong class="text-green-600">{{ number_format($depositPaid, 2) }} MAD</strong>
                                </p>

                                <p class="text-sm text-slate-600">
                                    Deposit remaining:
                                    <strong class="text-red-600">{{ number_format($depositRemaining, 2) }} MAD</strong>
                                </p>
                            </div>

                            {{-- Payment Forms --}}
                            @if($canPay && $remaining > 0)

                                <div class="mt-5 flex flex-col flex-wrap gap-3 sm:flex-row">

                                    @if($depositRemaining > 0)
                                        <form action="{{ route('owner.bookings.payments.store', $booking) }}"
                                              method="POST"
                                              class="flex flex-col gap-2 sm:flex-row">
                                            @csrf
                                            <input type="hidden" name="type" value="deposit">

                                            <select name="method" required
                                                    class="rounded-lg border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-blue-500">
                                                <option value="">Payment method</option>
                                                <option value="cash">Cash</option>
                                                <option value="transfer">Transfer</option>
                                                <option value="card">Card</option>
                                            </select>

                                            <button type="submit"
                                                    class="rounded-lg bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                                Record Deposit
                                            </button>
                                        </form>
                                    @endif

                                    @if($depositRemaining <= 0 && $remaining > 0)
                                        <form action="{{ route('owner.bookings.payments.store', $booking) }}"
                                              method="POST"
                                              class="flex flex-col gap-2 sm:flex-row">
                                            @csrf
                                            <input type="hidden" name="type" value="balance">

                                            <select name="method" required
                                                    class="rounded-lg border-slate-200 bg-white text-sm focus:border-blue-500 focus:ring-blue-500">
                                                <option value="">Payment method</option>
                                                <option value="cash">Cash</option>
                                                <option value="transfer">Transfer</option>
                                                <option value="card">Card</option>
                                            </select>

                                            <button type="submit"
                                                    class="rounded-lg bg-green-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-green-700">
                                                Record Balance
                                            </button>
                                        </form>
                                    @endif

                                </div>

                            @elseif(!$canPay)

                                <p class="mt-5 text-sm text-slate-500">
                                    Payments are available after the reservation is confirmed.
                                </p>

                            @else

                                <p class="mt-5 text-sm font-semibold text-green-700">
                                    This reservation is fully paid.
                                </p>

                            @endif

                            {{-- Payment History --}}
                            @if($booking->payments->isNotEmpty())

                                <div class="mt-6 border-t border-slate-200 pt-5">

                                    <h5 class="mb-3 text-sm font-bold text-slate-800">
                                        Payment History
                                    </h5>

                                    <div class="divide-y divide-slate-200">
                                        @foreach($booking->payments->sortByDesc('paid_at') as $payment)

                                            <div class="flex flex-col gap-2 py-3 sm:flex-row sm:items-center sm:justify-between">

                                                <div>
                                                    <p class="text-sm font-semibold text-slate-800">
                                                        {{ ucfirst($payment->type) }}
                                                        <span class="font-normal text-slate-500">
                                                            · {{ ucfirst($payment->method) }}
                                                        </span>
                                                    </p>

                                                    <p class="mt-1 text-xs text-slate-400">
                                                        {{ \Carbon\Carbon::parse($payment->paid_at)->format('d M Y, H:i') }}
                                                    </p>
                                                </div>

                                                <p class="font-bold text-green-600">
                                                    {{ number_format($payment->amount, 2) }} MAD
                                                </p>

                                            </div>

                                        @endforeach
                                    </div>

                                </div>

                            @endif

                        </div>

                    </article>

                @empty

                    <div class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">
                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                            </svg>
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-slate-900">
                            No reservations yet
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Reservations for your apartments will appear here.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>
