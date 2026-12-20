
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
                        Manage reservations for your apartments.
                    </p>
                </div>

                <a href="{{ route('flats.index') }}"
                   class="mt-4 md:mt-0 inline-flex items-center px-5 py-3 bg-blue-600 text-white rounded-xl hover:bg-blue-700 transition">
                    View Apartments
                </a>
            </div>


            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 p-4 bg-green-100 text-green-700 rounded-xl">
                    {{ session('success') }}
                </div>
            @endif


            {{-- Error Messages --}}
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
                    <p class="text-gray-500 text-sm">Rejected</p>
                    <h2 class="text-3xl font-bold text-red-600 mt-2">
                        {{ $bookings->where('status', 'rejected')->count() }}
                    </h2>
                </div>

            </div>


            {{-- Reservations List --}}
            <div class="bg-white rounded-2xl shadow-sm border overflow-hidden">

                <div class="p-6 border-b">
                    <h2 class="text-xl font-bold text-gray-900">
                        All Reservations
                    </h2>
                </div>

                @forelse($bookings as $booking)

                    <div class="p-6 border-b last:border-0">

                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">

                            {{-- Client and Apartment --}}
                            <div class="flex-1">

                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $booking->flat->title }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Client: {{ $booking->user->name }}
                                </p>

                                <p class="text-sm text-gray-500">
                                    {{ $booking->user->email }}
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

                                    <span>
                                        {{ $booking->nights }} Nights
                                    </span>

                                    <span>
                                        {{ $booking->guests }} Guests
                                    </span>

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
                            <div class="lg:text-right">

                                <p class="text-2xl font-bold text-gray-900">
                                    {{ number_format($booking->total, 2) }} MAD
                                </p>

                                <span class="inline-block mt-2 px-3 py-1 rounded-full text-xs font-semibold
                                    {{ $booking->status === 'pending' ? 'bg-yellow-100 text-yellow-700' : '' }}
                                    {{ $booking->status === 'confirmed' ? 'bg-green-100 text-green-700' : '' }}
                                    {{ $booking->status === 'rejected' ? 'bg-red-100 text-red-700' : '' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>


                                {{-- Actions --}}
                                @if($booking->status === 'pending')

                                    <div class="flex gap-2 mt-4">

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


                                        <form action="{{ route('owner.bookings.updateStatus', $booking) }}"
                                              method="POST">
                                            @csrf
                                            @method('PATCH')

                                            <input type="hidden" name="status" value="rejected">

                                            <button type="submit"
                                                    onclick="return confirm('Are you sure you want to reject this reservation?')"
                                                    class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition">
                                                Reject
                                            </button>
                                        </form>

                                    </div>

                                @endif

                            </div>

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
