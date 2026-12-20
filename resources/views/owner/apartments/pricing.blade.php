
<x-app-layout>

    <section class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('owner.apartments.index') }}"
                   class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    ← Back to My Apartments
                </a>

                <h1 class="text-3xl font-bold text-gray-900 mt-3">
                    Seasonal Pricing
                </h1>

                <p class="text-gray-500 mt-2">
                    {{ $flat->title }} — Manage special prices for specific periods.
                </p>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
                    <p class="font-semibold text-red-700 mb-2">
                        Please fix the following errors:
                    </p>

                    <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Add Seasonal Price --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6 mb-8">

                <h2 class="text-xl font-bold text-gray-900 mb-5">
                    Add New Price Period
                </h2>

                <form action="{{ route('owner.apartments.pricing.store', $flat) }}"
                      method="POST">

                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-5">

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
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
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                End Date
                            </label>

                            <input type="date"
                                   name="end_date"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('end_date') }}"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Price Per Night (MAD)
                            </label>

                            <input type="number"
                                   name="price_per_night"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('price_per_night') }}"
                                   placeholder="Example: 800"
                                   required
                                   class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>

                    <button type="submit"
                            class="mt-6 rounded-xl bg-blue-600 px-6 py-3 text-white font-semibold hover:bg-blue-700 transition">
                        + Add Price Period
                    </button>

                </form>

            </div>

            {{-- Existing Price Periods --}}
            <div class="bg-white rounded-2xl border border-gray-200 shadow-sm p-6">

                <h2 class="text-xl font-bold text-gray-900 mb-5">
                    Existing Price Periods
                </h2>

                @forelse($pricePeriods as $pricePeriod)

                    <div class="border-b border-gray-100 py-5 last:border-0">

                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

                            <div>
                                <p class="font-semibold text-gray-900">
                                    {{ \Carbon\Carbon::parse($pricePeriod->start_date)->format('d M Y') }}
                                    —
                                    {{ \Carbon\Carbon::parse($pricePeriod->end_date)->format('d M Y') }}
                                </p>

                                <p class="text-blue-700 font-bold mt-2">
                                    {{ number_format($pricePeriod->price_per_night, 2) }} MAD / night
                                </p>
                            </div>

                            <div class="flex gap-3">

                                {{-- Edit --}}
                                <button type="button"
                                        onclick="document.getElementById('edit-price-{{ $pricePeriod->id }}').classList.toggle('hidden')"
                                        class="rounded-lg bg-blue-50 text-blue-700 px-4 py-2 font-semibold hover:bg-blue-100">
                                    Edit
                                </button>

                                {{-- Delete --}}
                                <form action="{{ route('owner.apartments.pricing.destroy', [$flat, $pricePeriod]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this price period?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="rounded-lg bg-red-50 text-red-600 px-4 py-2 font-semibold hover:bg-red-100">
                                        Delete
                                    </button>

                                </form>

                            </div>

                        </div>

                        {{-- Edit Form --}}
                        <div id="edit-price-{{ $pricePeriod->id }}"
                             class="hidden mt-5 rounded-xl bg-gray-50 p-5">

                            <form action="{{ route('owner.apartments.pricing.update', [$flat, $pricePeriod]) }}"
                                  method="POST">

                                @csrf
                                @method('PUT')

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">

                                    <div>
                                        <label class="block text-sm font-medium mb-2">
                                            Start Date
                                        </label>

                                        <input type="date"
                                               name="start_date"
                                               value="{{ $pricePeriod->start_date }}"
                                               min="{{ date('Y-m-d') }}"
                                               required
                                               class="w-full rounded-lg border-gray-300">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium mb-2">
                                            End Date
                                        </label>

                                        <input type="date"
                                               name="end_date"
                                               value="{{ $pricePeriod->end_date }}"
                                               min="{{ date('Y-m-d') }}"
                                               required
                                               class="w-full rounded-lg border-gray-300">
                                    </div>

                                    <div>
                                        <label class="block text-sm font-medium mb-2">
                                            Price Per Night (MAD)
                                        </label>

                                        <input type="number"
                                               name="price_per_night"
                                               value="{{ $pricePeriod->price_per_night }}"
                                               min="0.01"
                                               step="0.01"
                                               required
                                               class="w-full rounded-lg border-gray-300">
                                    </div>

                                </div>

                                <button type="submit"
                                        class="mt-4 rounded-lg bg-blue-600 px-5 py-2 text-white font-semibold hover:bg-blue-700">
                                    Save Changes
                                </button>

                            </form>

                        </div>

                    </div>

                @empty

                    <div class="text-center py-10">
                        <div class="text-4xl mb-3">💰</div>

                        <p class="font-semibold text-gray-800">
                            No seasonal prices yet
                        </p>

                        <p class="text-sm text-gray-500 mt-2">
                            Add a special price for summer or another period.
                        </p>
                    </div>

                @endforelse

            </div>

        </div>
    </section>

</x-app-layout>
