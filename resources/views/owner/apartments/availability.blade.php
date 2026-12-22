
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
                        Manage Availability
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Manage unavailable dates for your apartment.
                    </p>
                </div>
            </div>

            {{-- Apartment Information --}}
            <div class="mb-7 flex items-center gap-4 rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                              d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-7h6v7"/>
                    </svg>
                </div>

                <div class="min-w-0">
                    <p class="text-xs font-semibold uppercase tracking-wide text-slate-400">
                        Selected Apartment
                    </p>
                    <h2 class="mt-1 truncate text-lg font-bold text-slate-900">
                        {{ $flat->title }}
                    </h2>
                </div>
            </div>

            {{-- Messages --}}
            @if(session('success'))
                <div class="mb-6 flex items-center gap-3 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    <svg class="h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M5 13l4 4L19 7"/>
                    </svg>
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Please check the following:</p>
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            {{-- Block New Dates --}}
            <div class="mb-8 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6 flex items-start gap-3">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14a1 1 0 01-1-1V6a1 1 0 011-1z"/>
                        </svg>
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Block New Dates
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Choose the dates when your apartment will not be available.
                        </p>
                    </div>
                </div>

                <form action="{{ route('owner.apartments.blocked-dates.store', $flat) }}"
                      method="POST">

                    @csrf

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        <div>
                            <label for="start_date" class="mb-2 block text-sm font-semibold text-slate-700">
                                Start Date
                            </label>

                            <input type="date"
                                   id="start_date"
                                   name="start_date"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('start_date') }}"
                                   required
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-blue-500">
                        </div>

                        <div>
                            <label for="end_date" class="mb-2 block text-sm font-semibold text-slate-700">
                                End Date
                            </label>

                            <input type="date"
                                   id="end_date"
                                   name="end_date"
                                   min="{{ date('Y-m-d') }}"
                                   value="{{ old('end_date') }}"
                                   required
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 focus:border-blue-500 focus:bg-white focus:ring-blue-500">
                        </div>

                        <div class="md:col-span-2">
                            <label for="reason" class="mb-2 block text-sm font-semibold text-slate-700">
                                Reason <span class="font-normal text-slate-400">(Optional)</span>
                            </label>

                            <input type="text"
                                   id="reason"
                                   name="reason"
                                   value="{{ old('reason') }}"
                                   placeholder="Example: Personal use, maintenance..."
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-700 placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-blue-500">
                        </div>

                    </div>

                    <div class="mt-6 flex justify-end">
                        <button type="submit"
                                class="inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                      d="M12 5v14m-7-7h14"/>
                            </svg>

                            Block These Dates
                        </button>
                    </div>

                </form>
            </div>

            {{-- Existing Blocked Dates --}}
            <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h3 class="text-lg font-bold text-slate-900">
                            Blocked Dates
                        </h3>
                        <p class="mt-1 text-sm text-slate-500">
                            Dates currently unavailable for reservations.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $blockedDates->count() }} Records
                    </span>
                </div>

                <div class="divide-y divide-slate-100">

                    @forelse($blockedDates as $blockedDate)

                        <div class="flex flex-col gap-4 py-5 first:pt-2 last:pb-2 sm:flex-row sm:items-center sm:justify-between">

                            <div class="flex items-start gap-4">
                                <div class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-red-50 text-red-500">
                                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/>
                                        <path stroke-linecap="round" stroke-width="1.8"
                                              d="M16 3v4M8 3v4M3 10h18M9 14l6 4m0-4l-6 4"/>
                                    </svg>
                                </div>

                                <div>
                                    <p class="font-semibold text-slate-900">
                                        {{ \Carbon\Carbon::parse($blockedDate->start_date)->format('d M Y') }}
                                        <span class="mx-1 text-slate-400">—</span>
                                        {{ \Carbon\Carbon::parse($blockedDate->end_date)->format('d M Y') }}
                                    </p>

                                    <p class="mt-1 text-sm text-slate-500">
                                        {{ $blockedDate->reason ?? 'No reason provided' }}
                                    </p>
                                </div>
                            </div>

                            <form action="{{ route('owner.blocked-dates.destroy', $blockedDate) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to remove these blocked dates?')">

                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="inline-flex items-center gap-2 rounded-lg px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                    </svg>

                                    Remove
                                </button>

                            </form>

                        </div>

                    @empty

                        <div class="py-12 text-center">
                            <div class="mx-auto flex h-14 w-14 items-center justify-center rounded-2xl bg-slate-100 text-slate-400">
                                <svg class="h-7 w-7" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.8"/>
                                    <path stroke-linecap="round" stroke-width="1.8"
                                          d="M16 3v4M8 3v4M3 10h18"/>
                                </svg>
                            </div>

                            <h4 class="mt-4 font-semibold text-slate-900">
                                No blocked dates yet
                            </h4>

                            <p class="mt-1 text-sm text-slate-500">
                                Your unavailable dates will appear here.
                            </p>
                        </div>

                    @endforelse

                </div>
            </div>

        </div>
    </div>

</x-app-layout>
