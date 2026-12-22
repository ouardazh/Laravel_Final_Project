
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('owner.apartments.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 transition hover:text-blue-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to My Apartments
                </a>

                <div class="mt-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                        BlueNest / Owner
                    </span>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        Seasonal Pricing
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        {{ $flat->title }} — Manage special prices for specific periods.
                    </p>
                </div>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                    <p class="mb-2 font-semibold text-red-700">
                        Please fix the following errors:
                    </p>

                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Add Seasonal Price --}}
            <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-lg font-bold text-slate-900">
                            Add New Price Period
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Set a special nightly rate for selected dates.
                        </p>
                    </div>
                </div>

                <form action="{{ route('owner.apartments.pricing.store', $flat) }}"
                      method="POST">

                    @csrf

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-3">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Start Date
                            </label>

                            <input type="date"
                                   name="start_date"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('start_date') }}"
                                   required
                                   class="w-full rounded-xl border-slate-300 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                End Date
                            </label>

                            <input type="date"
                                   name="end_date"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('end_date') }}"
                                   required
                                   class="w-full rounded-xl border-slate-300 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Price Per Night (MAD)
                            </label>

                            <input type="number"
                                   name="price_per_night"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('price_per_night') }}"
                                   placeholder="Example: 800"
                                   required
                                   class="w-full rounded-xl border-slate-300 bg-slate-50 text-sm focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 5v14m-7-7h14"/>
                            </svg>

                            Add Price Period
                        </button>
                    </div>

                </form>
            </div>

            {{-- Existing Price Periods --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-7">

                <div class="mb-6 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-slate-900">
                            Existing Price Periods
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Review and update your special rates.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $pricePeriods->count() }} Periods
                    </span>
                </div>

                @forelse($pricePeriods as $pricePeriod)

                    <div class="border-t border-slate-100 py-5 first:border-t-0 first:pt-0 last:pb-0">

                        {{-- Price Period Information --}}
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            <div>
                                <div class="flex items-center gap-2 text-sm font-semibold text-slate-800">
                                    <svg class="h-4 w-4 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.7"/>
                                        <path stroke-linecap="round" stroke-width="1.7"
                                              d="M16 3v4M8 3v4M3 10h18"/>
                                    </svg>

                                    {{ \Carbon\Carbon::parse($pricePeriod->start_date)->format('d M Y') }}
                                    <span class="text-slate-400">—</span>
                                    {{ \Carbon\Carbon::parse($pricePeriod->end_date)->format('d M Y') }}
                                </div>

                                <p class="mt-2 text-lg font-bold text-blue-700">
                                    {{ number_format($pricePeriod->price_per_night, 2) }}
                                    <span class="text-sm font-semibold text-slate-500">MAD / night</span>
                                </p>
                            </div>

                            <div class="flex gap-2">

                                {{-- Edit --}}
                                <button type="button"
                                        onclick="document.getElementById('edit-price-{{ $pricePeriod->id }}').classList.toggle('hidden')"
                                        class="inline-flex items-center gap-2 rounded-xl border border-blue-200 bg-white px-4 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4z"/>
                                    </svg>

                                    Edit
                                </button>

                                {{-- Delete --}}
                                <form action="{{ route('owner.apartments.pricing.destroy', [$flat, $pricePeriod]) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this price period?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="inline-flex items-center gap-2 rounded-xl border border-red-200 bg-white px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                        </svg>

                                        Delete
                                    </button>
                                </form>

                            </div>
                        </div>

                        {{-- Edit Form --}}
                        <div id="edit-price-{{ $pricePeriod->id }}"
                             class="mt-5 hidden rounded-xl border border-blue-100 bg-slate-50 p-5">

                            <div class="mb-5">
                                <h3 class="font-bold text-slate-900">
                                    Edit Price Period
                                </h3>
                                <p class="mt-1 text-sm text-slate-500">
                                    Update the dates or nightly price.
                                </p>
                            </div>

                            <form action="{{ route('owner.apartments.pricing.update', [$flat, $pricePeriod]) }}"
                                  method="POST">

                                @csrf
                                @method('PUT')

                                <div class="grid grid-cols-1 gap-4 md:grid-cols-3">

                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Start Date
                                        </label>

                                        <input type="date"
                                               name="start_date"
                                               value="{{ $pricePeriod->start_date }}"
                                               min="{{ date('Y-m-d') }}"
                                               required
                                               class="w-full rounded-xl border-slate-300 bg-white text-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            End Date
                                        </label>

                                        <input type="date"
                                               name="end_date"
                                               value="{{ $pricePeriod->end_date }}"
                                               min="{{ date('Y-m-d') }}"
                                               required
                                               class="w-full rounded-xl border-slate-300 bg-white text-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                    <div>
                                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                                            Price Per Night (MAD)
                                        </label>

                                        <input type="number"
                                               name="price_per_night"
                                               value="{{ $pricePeriod->price_per_night }}"
                                               min="0.01"
                                               step="0.01"
                                               required
                                               class="w-full rounded-xl border-slate-300 bg-white text-sm focus:border-blue-500 focus:ring-blue-500">
                                    </div>

                                </div>

                                <div class="mt-5 flex justify-end">
                                    <button type="submit"
                                            class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                        Save Changes
                                    </button>
                                </div>

                            </form>
                        </div>

                    </div>

                @empty

                    {{-- Empty State --}}
                    <div class="border-t border-slate-100 py-12 text-center">

                        <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                            <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                            </svg>
                        </div>

                        <h3 class="mt-4 font-bold text-slate-900">
                            No seasonal prices yet
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Add a special price for summer or another period.
                        </p>

                    </div>

                @endforelse

            </div>

        </div>
    </div>

</x-app-layout>
