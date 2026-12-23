
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-10">
                <span class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                    BlueNest Administration
                </span>

                <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                    Manage Flats
                </h1>

                <p class="mt-2 text-sm text-slate-500">
                    Review property listings and manage their publication status.
                </p>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Statistics --}}
            <div class="mb-10 grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div class="rounded-2xl border border-slate-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Total Flats</p>
                    <p class="mt-5 text-3xl font-bold text-slate-900">
                        {{ $totalFlats }}
                    </p>
                    <p class="mt-2 text-xs text-slate-400">All registered properties</p>
                </div>

                <div class="rounded-2xl border border-yellow-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Pending Approval</p>
                    <p class="mt-5 text-3xl font-bold text-yellow-600">
                        {{ $pendingFlats }}
                    </p>
                    <p class="mt-2 text-xs text-slate-400">Waiting for admin review</p>
                </div>

                <div class="rounded-2xl border border-green-100 bg-white p-6 shadow-sm">
                    <p class="text-sm font-medium text-slate-500">Published Flats</p>
                    <p class="mt-5 text-3xl font-bold text-green-600">
                        {{ $publishedFlats }}
                    </p>
                    <p class="mt-2 text-xs text-slate-400">Visible to clients</p>
                </div>

            </div>

            {{-- Filters --}}
            <div class="mb-6 flex flex-wrap gap-3">

                <a href="{{ route('admin.flats.index') }}"
                   class="rounded-xl px-5 py-2.5 text-sm font-semibold transition
                   {{ !$status ? 'bg-blue-600 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:text-blue-600' }}">
                    All Flats
                </a>

                <a href="{{ route('admin.flats.index', ['status' => 'pending']) }}"
                   class="rounded-xl px-5 py-2.5 text-sm font-semibold transition
                   {{ $status === 'pending' ? 'bg-yellow-500 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:text-yellow-600' }}">
                    Pending
                </a>

                <a href="{{ route('admin.flats.index', ['status' => 'published']) }}"
                   class="rounded-xl px-5 py-2.5 text-sm font-semibold transition
                   {{ $status === 'published' ? 'bg-green-600 text-white' : 'border border-slate-200 bg-white text-slate-600 hover:text-green-600' }}">
                    Published
                </a>

            </div>

            {{-- Flats List --}}
            <div class="overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm">

                <div class="border-b border-slate-100 px-6 py-5">
                    <h2 class="text-lg font-bold text-slate-900">
                        Property Listings
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Review apartment details, owners and publication status.
                    </p>
                </div>

                @forelse($apartments as $flat)

                    <div class="border-b border-slate-100 p-6 transition hover:bg-slate-50/70 last:border-0">

                        <div class="flex flex-col gap-5 lg:flex-row lg:items-center">

                            {{-- Photo --}}
                            <div class="h-36 w-full shrink-0 overflow-hidden rounded-xl bg-slate-100 sm:w-52">
                                @if($flat->photos->isNotEmpty())
                                    <img
                                        src="{{ asset('storage/' . $flat->photos->first()->path) }}"
                                        alt="{{ $flat->title }}"
                                        class="h-full w-full object-cover"
                                    >
                                @else
                                    <div class="flex h-full items-center justify-center text-sm text-slate-400">
                                        No photo available
                                    </div>
                                @endif
                            </div>

                            {{-- Information --}}
                            <div class="min-w-0 flex-1">

                                <h3 class="text-lg font-bold text-slate-900">
                                    {{ $flat->title }}
                                </h3>

                                <p class="mt-1 text-sm text-slate-500">
                                    {{ $flat->neighborhood->name ?? 'Unknown neighborhood' }}
                                </p>

                                <p class="mt-2 text-sm text-slate-500">
                                    Owner:
                                    <span class="font-semibold text-slate-700">
                                        {{ $flat->user->name ?? 'Unknown owner' }}
                                    </span>
                                </p>

                                <div class="mt-3 flex flex-wrap gap-3 text-xs text-slate-500">
                                    <span>{{ $flat->rooms }} Rooms</span>
                                    <span>{{ $flat->beds }} Beds</span>
                                    <span>{{ $flat->bathrooms }} Bathrooms</span>
                                    <span>{{ $flat->max_guests }} Guests</span>
                                </div>

                                <p class="mt-3 text-sm font-bold text-blue-600">
                                    {{ number_format($flat->price_per_night, 2) }} MAD / night
                                </p>

                            </div>

                            {{-- Status and Actions --}}
                            <div class="flex flex-col items-start gap-3 lg:items-end">

                                @if($flat->is_published)
                                    <span class="inline-flex items-center gap-2 rounded-full bg-green-50 px-3 py-1.5 text-xs font-semibold text-green-700">
                                        <span class="h-2 w-2 rounded-full bg-green-500"></span>
                                        Published
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-2 rounded-full bg-yellow-50 px-3 py-1.5 text-xs font-semibold text-yellow-700">
                                        <span class="h-2 w-2 rounded-full bg-yellow-500"></span>
                                        Pending Approval
                                    </span>
                                @endif

                                @if(!$flat->is_published)

                                    <form method="POST"
                                          action="{{ route('admin.flats.publish', $flat) }}"
                                          onsubmit="return confirm('Approve and publish this apartment?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="rounded-xl bg-blue-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                                            Approve & Publish
                                        </button>
                                    </form>

                                @else

                                    <form method="POST"
                                          action="{{ route('admin.flats.unpublish', $flat) }}"
                                          onsubmit="return confirm('Are you sure you want to unpublish this apartment?')">
                                        @csrf
                                        @method('PATCH')

                                        <button type="submit"
                                                class="rounded-xl border border-red-200 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                                            Unpublish
                                        </button>
                                    </form>

                                @endif

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="px-6 py-16 text-center">
                        <h3 class="text-lg font-bold text-slate-800">
                            No flats found
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            There are no properties matching this filter.
                        </p>
                    </div>

                @endforelse

                {{-- Pagination --}}
                <div class="border-t border-slate-100 p-6">
                    {{ $apartments->links() }}
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
