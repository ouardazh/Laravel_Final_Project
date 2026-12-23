<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-12">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Page Header --}}
            <div class="mb-10 flex flex-col justify-between gap-5 sm:flex-row sm:items-end">

                <div>
                    <span class="text-sm font-semibold uppercase tracking-widest text-blue-600">
                        Your Collection
                    </span>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-gray-900 sm:text-4xl">
                        My Favorites
                    </h1>

                    <p class="mt-3 text-gray-500">
                        All the apartments you've saved in one place.
                    </p>
                </div>

                <a href="{{ route('flats.index') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M12 4v16m8-8H4"/>
                    </svg>

                    Explore Apartments
                </a>

            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Favorites Grid --}}
            @if($favorites->count() > 0)

                <div class="grid grid-cols-1 gap-7 sm:grid-cols-2 lg:grid-cols-3">

                    @foreach($favorites as $apartment)

                        <div class="group overflow-hidden rounded-2xl border border-gray-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-xl">

                            {{-- Apartment Image --}}
                            <div class="relative h-60 overflow-hidden bg-gray-100">

                                @if($apartment->photos->first())
                                    <img
                                        src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                                        alt="{{ $apartment->title }}"
                                        class="h-full w-full object-cover transition duration-500 group-hover:scale-105"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center text-gray-400">
                                        No image available
                                    </div>
                                @endif

                                {{-- Favorite Button --}}
                                <div class="absolute right-4 top-4">

                                    <form action="{{ route('client.favorites.destroy', $apartment) }}"
                                          method="POST"
                                          onsubmit="return confirm('Remove this apartment from your favorites?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                title="Remove from favorites"
                                                class="flex h-10 w-10 items-center justify-center rounded-full bg-white shadow-md transition hover:scale-110 hover:bg-red-50">

                                            <svg class="h-5 w-5 text-red-500"
                                                 fill="currentColor"
                                                 viewBox="0 0 24 24">

                                                <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                                                2 5.42 4.42 3 7.5 3c1.74 0 3.41.81
                                                4.5 2.09C13.09 3.81 14.76 3
                                                16.5 3 19.58 3 22 5.42 22 8.5c0
                                                3.78-3.4 6.86-8.55 11.54L12 21.35z"/>

                                            </svg>

                                        </button>

                                    </form>

                                </div>

                                {{-- Price Badge --}}
                                <div class="absolute bottom-4 left-4 rounded-lg bg-white/95 px-3 py-2 shadow-sm backdrop-blur">
                                    <span class="text-lg font-bold text-gray-900">
                                        {{ number_format($apartment->price_per_night, 0) }} DH
                                    </span>
                                    <span class="text-xs text-gray-500">/ night</span>
                                </div>

                            </div>

                            {{-- Apartment Information --}}
                            <div class="p-5">

                                <div class="mb-3">

                                    <p class="mb-1 flex items-center gap-1 text-sm font-medium text-blue-600">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                        </svg>

                                        {{ $apartment->neighborhood->name ?? 'Al Hoceima' }}

                                    </p>

                                    <h2 class="text-xl font-bold text-gray-900 transition group-hover:text-blue-600">
                                        {{ $apartment->title }}
                                    </h2>

                                </div>

                                {{-- Apartment Details --}}
                                <div class="flex flex-wrap items-center gap-4 border-b border-gray-100 pb-4 text-sm text-gray-500">

                                    <span class="flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4"/>
                                        </svg>
                                        {{ $apartment->beds }} Beds
                                    </span>

                                    <span class="flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M4 21V5a2 2 0 012-2h12a2 2 0 012 2v16M4 11h16"/>
                                        </svg>
                                        {{ $apartment->bathrooms }} Baths
                                    </span>

                                    <span class="flex items-center gap-1.5">
                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                  d="M17 21v-2a4 4 0 00-4-4H9a4 4 0 00-4 4v2m12-13a4 4 0 11-8 0 4 4 0 018 0z"/>
                                        </svg>
                                        {{ $apartment->max_guests }} Guests
                                    </span>

                                </div>

                                {{-- Actions --}}
                                <div class="mt-4 flex items-center justify-between gap-3">

                                    <a href="{{ route('flats.show', $apartment) }}"
                                       class="inline-flex flex-1 items-center justify-center rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">

                                        View Details

                                    </a>

                                    <form action="{{ route('client.favorites.destroy', $apartment) }}"
                                          method="POST"
                                          onsubmit="return confirm('Remove this apartment from your favorites?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="rounded-xl border border-gray-200 px-4 py-3 text-sm font-semibold text-gray-600 transition hover:border-red-200 hover:bg-red-50 hover:text-red-600">

                                            Remove

                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

                {{-- Pagination --}}
                <div class="mt-10">
                    {{ $favorites->links() }}
                </div>

            @else

                {{-- Empty Favorites State --}}
                <div class="rounded-3xl border border-gray-100 bg-white px-6 py-20 text-center shadow-sm">

                    <div class="mx-auto flex h-20 w-20 items-center justify-center rounded-full bg-blue-50">

                        <svg class="h-10 w-10 text-blue-500"
                             fill="none"
                             stroke="currentColor"
                             viewBox="0 0 24 24">

                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                  d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5
                                  2 5.42 4.42 3 7.5 3c1.74 0 3.41.81
                                  4.5 2.09C13.09 3.81 14.76 3
                                  16.5 3 19.58 3 22 5.42 22 8.5c0
                                  3.78-3.4 6.86-8.55 11.54L12 21.35z"/>

                        </svg>

                    </div>

                    <h2 class="mt-6 text-2xl font-bold text-gray-900">
                        No Favorites Yet
                    </h2>

                    <p class="mx-auto mt-3 max-w-md text-gray-500">
                        You haven't saved any apartments yet. Explore our apartments
                        and add your favorite places to your collection.
                    </p>

                    <a href="{{ route('flats.index') }}"
                       class="mt-7 inline-flex items-center justify-center rounded-xl bg-blue-600 px-6 py-3 font-semibold text-white transition hover:bg-blue-700">

                        Explore Apartments

                    </a>

                </div>

            @endif

        </div>

    </div>

</x-app-layout>
