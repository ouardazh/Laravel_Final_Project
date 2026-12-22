
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">

                <div>
                    <a href="{{ route('owner.dashboard') }}"
                       class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 transition hover:text-blue-800">
                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M15 19l-7-7 7-7"/>
                        </svg>
                        Back to Dashboard
                    </a>

                    <div class="mt-5">
                        <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                            BlueNest / Owner
                        </span>

                        <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                            My Apartments
                        </h1>

                        <p class="mt-2 text-sm text-slate-500">
                            Manage your properties, availability and pricing.
                        </p>
                    </div>
                </div>

                <a href="{{ route('owner.apartments.create') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 5v14m-7-7h14"/>
                    </svg>

                    Add New Apartment
                </a>

            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                    <p class="mb-2 font-semibold text-red-700">
                        Something went wrong:
                    </p>

                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Apartments Count --}}
            @if($apartments->isNotEmpty())
                <div class="mb-5 flex items-center justify-between">
                    <h2 class="text-lg font-bold text-slate-900">
                        Your Properties
                    </h2>

                    <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-semibold text-blue-700">
                        {{ $apartments->count() }} Apartments
                    </span>
                </div>
            @endif

            {{-- Empty State --}}
            @if($apartments->isEmpty())

                <div class="rounded-2xl border border-slate-200 bg-white px-6 py-16 text-center shadow-sm">

                    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                        <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                  d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-7h6v7"/>
                        </svg>
                    </div>

                    <h2 class="mt-5 text-xl font-bold text-slate-900">
                        No apartments yet
                    </h2>

                    <p class="mt-2 text-sm text-slate-500">
                        Start by adding your first apartment to BlueNest.
                    </p>

                    <a href="{{ route('owner.apartments.create') }}"
                       class="mt-6 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 5v14m-7-7h14"/>
                        </svg>

                        Add Your First Apartment
                    </a>

                </div>

            @else

                {{-- Apartments Grid --}}
                <div class="grid grid-cols-1 items-start gap-6 md:grid-cols-2 xl:grid-cols-3">

                    @foreach($apartments as $apartment)

                        <article class="self-start overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-200 hover:shadow-md">

                            {{-- Apartment Image --}}
                            <div class="relative h-52 bg-slate-100">

                                @if($apartment->photos->first())

                                    <img src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                                         alt="{{ $apartment->title }}"
                                         class="h-full w-full object-cover">

                                @else

                                    <div class="flex h-full w-full items-center justify-center text-sm text-slate-400">
                                        <div class="text-center">
                                            <svg class="mx-auto mb-2 h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.5"/>
                                                <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.5"/>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                                      d="M21 15l-5-5L5 21"/>
                                            </svg>
                                            No photo available
                                        </div>
                                    </div>

                                @endif

                                {{-- Publication Status --}}
                                <div class="absolute right-3 top-3">
                                    @if($apartment->is_published)

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700 shadow-sm">
                                            <span class="h-1.5 w-1.5 rounded-full bg-green-500"></span>
                                            Published
                                        </span>

                                    @else

                                        <span class="inline-flex items-center gap-1.5 rounded-full bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-700 shadow-sm">
                                            <span class="h-1.5 w-1.5 rounded-full bg-amber-500"></span>
                                            Pending Approval
                                        </span>

                                    @endif
                                </div>

                            </div>

                            {{-- Apartment Information --}}
                            <div class="p-5">

                                <h2 class="text-lg font-bold leading-snug text-slate-900">
                                    {{ $apartment->title }}
                                </h2>

                                {{-- Neighborhood --}}
                                <p class="mt-2 flex items-center gap-2 text-sm text-slate-500">
                                    <svg class="h-4 w-4 shrink-0 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M12 21s7-5.5 7-12a7 7 0 10-14 0c0 6.5 7 12 7 12z"/>
                                        <circle cx="12" cy="9" r="2.5" stroke-width="1.8"/>
                                    </svg>

                                    {{ $apartment->neighborhood->name ?? 'No neighborhood' }}
                                </p>

                                {{-- Description --}}
                                <p class="mt-4 min-h-10 text-sm leading-relaxed text-slate-600">
                                    {{ Str::limit($apartment->description, 90) }}
                                </p>

                                {{-- Price and Photos --}}
                                <div class="mt-5 flex items-center justify-between border-t border-slate-100 pt-4">

                                    <div>
                                        <p class="text-lg font-bold text-slate-900">
                                            {{ number_format($apartment->price_per_night, 2) }}
                                            <span class="text-sm font-semibold text-slate-600">MAD</span>
                                        </p>
                                        <p class="text-xs text-slate-400">Per night</p>
                                    </div>

                                    <span class="inline-flex items-center gap-1.5 text-sm text-slate-500">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.6"/>
                                            <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.6"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                                  d="M21 15l-5-5L5 21"/>
                                        </svg>
                                        {{ $apartment->photos->count() }} Photos
                                    </span>

                                </div>

                                {{-- Actions --}}
                                <div class="mt-5 space-y-2.5">

                                    {{-- Availability --}}
                                    <a href="{{ route('owner.apartments.availability', $apartment) }}"
                                       class="flex w-full items-center justify-center gap-2 rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <rect x="3" y="5" width="18" height="16" rx="2" stroke-width="1.7"/>
                                            <path stroke-linecap="round" stroke-width="1.7"
                                                  d="M16 3v4M8 3v4M3 10h18"/>
                                        </svg>

                                        Manage Availability
                                    </a>

                                    {{-- Seasonal Pricing --}}
                                    <a href="{{ route('owner.apartments.pricing', $apartment) }}"
                                       class="flex w-full items-center justify-center gap-2 rounded-xl bg-indigo-50 px-4 py-2.5 text-sm font-semibold text-indigo-700 transition hover:bg-indigo-100">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                                        </svg>

                                        Seasonal Pricing
                                    </a>

                                    {{-- Edit and Delete --}}
                                    <div class="grid grid-cols-2 gap-2.5">

                                        <a href="{{ route('owner.apartments.edit', $apartment) }}"
                                           class="flex items-center justify-center gap-2 rounded-xl border border-blue-200 bg-white px-3 py-2.5 text-sm font-semibold text-blue-700 transition hover:bg-blue-50">

                                            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                      d="M12 20h9M16.5 3.5a2.1 2.1 0 013 3L8 18l-4 1 1-4z"/>
                                            </svg>

                                            Edit
                                        </a>

                                        <form action="{{ route('owner.apartments.destroy', $apartment) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this apartment?')">

                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="flex w-full items-center justify-center gap-2 rounded-xl border border-red-200 bg-white px-3 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-50">

                                                <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                          d="M4 7h16M10 11v6m4-6v6M5 7l1 14h12l1-14M9 7V4h6v3"/>
                                                </svg>

                                                Delete
                                            </button>

                                        </form>

                                    </div>

                                </div>

                            </div>

                        </article>

                    @endforeach

                </div>

            @endif

        </div>
    </div>

</x-app-layout>
