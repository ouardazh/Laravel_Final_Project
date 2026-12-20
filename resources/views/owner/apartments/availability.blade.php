
<x-app-layout>

    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Manage Availability
        </h2>
    </x-slot>

    <section class="max-w-5xl mx-auto px-6 py-10">

        <a href="{{ route('owner.apartments.index') }}"
           class="text-blue-600 hover:text-blue-800 font-medium">
            ← Back to My Apartments
        </a>

        <div class="mt-6 mb-8">
            <h1 class="text-2xl font-bold text-gray-800">
                {{ $flat->title }}
            </h1>
            <p class="text-gray-500 mt-1">
                Manage the dates when this apartment is unavailable.
            </p>
        </div>

        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-4 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        @if($errors->any())
            <div class="bg-red-100 text-red-700 p-4 rounded-lg mb-6">
                @foreach($errors->all() as $error)
                    <p>{{ $error }}</p>
                @endforeach
            </div>
        @endif

        <!-- Add Blocked Dates -->
        <div class="bg-white rounded-xl shadow-sm p-6 mb-8">

            <h3 class="text-lg font-semibold text-gray-800 mb-5">
                Block New Dates
            </h3>

            <form action="{{ route('owner.apartments.blocked-dates.store', $flat) }}"
                  method="POST">

                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            Start Date
                        </label>

                        <input type="date"
                               name="start_date"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('start_date') }}"
                               required
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">
                            End Date
                        </label>

                        <input type="date"
                               name="end_date"
                               min="{{ date('Y-m-d') }}"
                               value="{{ old('end_date') }}"
                               required
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium mb-2">
                            Reason (Optional)
                        </label>

                        <input type="text"
                               name="reason"
                               value="{{ old('reason') }}"
                               placeholder="Example: Personal use, maintenance..."
                               class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                    </div>

                </div>

                <button type="submit"
                        class="mt-6 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                    Block These Dates
                </button>

            </form>
        </div>

        <!-- Existing Blocked Dates -->
        <div class="bg-white rounded-xl shadow-sm p-6">

            <h3 class="text-lg font-semibold text-gray-800 mb-5">
                Blocked Dates
            </h3>

            @forelse($blockedDates as $blockedDate)

                <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 border-b border-gray-100 py-5 last:border-0">

                    <div>
                        <p class="font-semibold text-gray-800">
                            {{ \Carbon\Carbon::parse($blockedDate->start_date)->format('d M Y') }}
                            —
                            {{ \Carbon\Carbon::parse($blockedDate->end_date)->format('d M Y') }}
                        </p>

                        <p class="text-sm text-gray-500 mt-1">
                            {{ $blockedDate->reason ?? 'No reason provided' }}
                        </p>
                    </div>

                    <form action="{{ route('owner.blocked-dates.destroy', $blockedDate) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to remove these blocked dates?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="text-red-600 hover:text-red-800 font-medium">
                            Remove
                        </button>

                    </form>

                </div>

            @empty

                <p class="text-gray-500 text-center py-8">
                    No blocked dates yet.
                </p>

            @endforelse

        </div>

    </section>

</x-app-layout>
