
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">

        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-10 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <span class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                        BlueNest Administration
                    </span>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        Neighborhoods
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Manage the neighborhoods available on BlueNest.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex w-fit items-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-2.5 text-sm font-semibold text-slate-600 shadow-sm transition hover:border-blue-200 hover:bg-blue-50 hover:text-blue-600">
                    ← Back to Dashboard
                </a>

            </div>


            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 p-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Message --}}
            @if(session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <ul class="list-disc space-y-1 pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif


            {{-- Add Neighborhood --}}
            <div class="mb-10 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6 flex items-center gap-4">
                    <div class="flex h-12 w-12 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M12 5v14m-7-7h14"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold text-slate-900">
                            Add New Neighborhood
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Create a new location for property listings.
                        </p>
                    </div>
                </div>


                <form action="{{ route('admin.neighborhoods.store') }}"
                      method="POST"
                      enctype="multipart/form-data">

                    @csrf

                    <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                        {{-- Name --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Neighborhood Name *
                            </label>

                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Example: Quemado">
                        </div>


                        {{-- Beach Distance --}}
                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Distance from Beach (KM)
                            </label>

                            <input type="number"
                                   name="beach_distance_km"
                                   value="{{ old('beach_distance_km') }}"
                                   min="0"
                                   step="0.1"
                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Example: 0.5">
                        </div>


                        {{-- Description --}}
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Description
                            </label>

                            <textarea name="description"
                                      rows="3"
                                      class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Describe this neighborhood...">{{ old('description') }}</textarea>
                        </div>


                        {{-- Photo --}}
                        <div class="md:col-span-2">
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Neighborhood Photo
                            </label>

                            <input type="file"
                                   name="photo"
                                   accept="image/*"
                                   class="w-full rounded-xl border border-slate-200 p-2 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:text-sm file:font-semibold file:text-blue-600 hover:file:bg-blue-100">

                            <p class="mt-2 text-xs text-slate-400">
                                Maximum file size: 5 MB.
                            </p>
                        </div>

                    </div>


                    {{-- Submit --}}
                    <button type="submit"
                            class="mt-6 inline-flex items-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 5v14m-7-7h14"/>
                        </svg>

                        Add Neighborhood
                    </button>

                </form>

            </div>


            {{-- Neighborhood List Header --}}
            <div class="mb-5 flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">

                <div>
                    <h2 class="text-xl font-bold text-slate-900">
                        All Neighborhoods
                    </h2>

                    <p class="mt-1 text-sm text-slate-500">
                        Explore and manage all registered locations.
                    </p>
                </div>

                <span class="w-fit rounded-full bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700">
                    {{ $neighborhoods->total() }} Neighborhoods
                </span>

            </div>


            {{-- Neighborhood Cards --}}
            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">

                @forelse($neighborhoods as $neighborhood)

                    <div class="group overflow-hidden rounded-2xl border border-slate-100 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-lg">

                        {{-- Neighborhood Image --}}
                        <div class="relative h-48 overflow-hidden">

                            @if($neighborhood->photo)

                                <img src="{{ asset('storage/' . $neighborhood->photo) }}"
                                     alt="{{ $neighborhood->name }}"
                                     class="h-full w-full object-cover transition duration-500 group-hover:scale-105">

                            @else

                                <div class="flex h-full w-full items-center justify-center bg-blue-50">
                                    <span class="text-5xl">📍</span>
                                </div>

                            @endif

                            <div class="absolute right-4 top-4 rounded-full bg-white/95 px-3 py-1.5 text-xs font-bold text-blue-700 shadow-sm">
                                {{ $neighborhood->flats_count }} Apartments
                            </div>

                        </div>


                        {{-- Card Content --}}
                        <div class="p-5">

                            <h3 class="text-lg font-bold text-slate-900">
                                {{ $neighborhood->name }}
                            </h3>

                            <p class="mt-3 min-h-10 text-sm leading-6 text-slate-500">
                                {{ $neighborhood->description ?: 'No description available.' }}
                            </p>


                            {{-- Beach Distance --}}
                            <div class="mt-4 flex items-center gap-2 text-sm text-slate-600">

                                <svg class="h-5 w-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 18c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 4-2M3 13c2 0 2-2 4-2s2 2 4 2 2-2 4-2 2 2 4 2 2-2 4-2M12 3v5m-3-2l3 3 3-3"/>
                                </svg>

                                <span>
                                    <span class="font-semibold">Beach distance:</span>

                                    {{ $neighborhood->beach_distance_km !== null
                                        ? $neighborhood->beach_distance_km . ' km'
                                        : 'Not specified' }}
                                </span>

                            </div>


                            {{-- Edit and Delete --}}
                            <div class="mt-5 border-t border-slate-100 pt-5">

                                {{-- Edit --}}
                                <details class="group/edit">

                                    <summary class="flex cursor-pointer list-none items-center justify-between rounded-xl border border-blue-100 bg-blue-50 px-4 py-3 text-sm font-semibold text-blue-600 transition hover:bg-blue-100">

                                        Edit Neighborhood

                                        <svg class="h-4 w-4 transition group-open/edit:rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                        </svg>

                                    </summary>


                                    <form action="{{ route('admin.neighborhoods.update', $neighborhood) }}"
                                          method="POST"
                                          enctype="multipart/form-data"
                                          class="mt-4 space-y-4 rounded-xl border border-slate-100 bg-slate-50 p-4">

                                        @csrf
                                        @method('PUT')

                                        {{-- Name --}}
                                        <div>
                                            <label class="mb-1 block text-sm font-semibold text-slate-700">
                                                Name
                                            </label>

                                            <input type="text"
                                                   name="name"
                                                   value="{{ $neighborhood->name }}"
                                                   required
                                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>


                                        {{-- Description --}}
                                        <div>
                                            <label class="mb-1 block text-sm font-semibold text-slate-700">
                                                Description
                                            </label>

                                            <textarea name="description"
                                                      rows="3"
                                                      class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">{{ $neighborhood->description }}</textarea>
                                        </div>


                                        {{-- Distance --}}
                                        <div>
                                            <label class="mb-1 block text-sm font-semibold text-slate-700">
                                                Beach Distance (KM)
                                            </label>

                                            <input type="number"
                                                   name="beach_distance_km"
                                                   value="{{ $neighborhood->beach_distance_km }}"
                                                   min="0"
                                                   step="0.1"
                                                   class="w-full rounded-xl border-slate-200 text-sm focus:border-blue-500 focus:ring-blue-500">
                                        </div>


                                        {{-- Change Photo --}}
                                        <div>
                                            <label class="mb-1 block text-sm font-semibold text-slate-700">
                                                Change Photo
                                            </label>

                                            <input type="file"
                                                   name="photo"
                                                   accept="image/*"
                                                   class="w-full text-sm text-slate-600 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-50 file:px-3 file:py-2 file:text-xs file:font-semibold file:text-blue-600">
                                        </div>


                                        <button type="submit"
                                                class="w-full rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-blue-700">
                                            Save Changes
                                        </button>

                                    </form>

                                </details>


                                {{-- Delete --}}
                                <form action="{{ route('admin.neighborhoods.destroy', $neighborhood) }}"
                                      method="POST"
                                      class="mt-4"
                                      onsubmit="return confirm('Are you sure you want to delete this neighborhood?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="w-full rounded-xl border border-red-100 bg-red-50 px-4 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                                        Delete Neighborhood
                                    </button>

                                </form>

                            </div>

                        </div>

                    </div>

                @empty

                    <div class="col-span-full rounded-2xl border border-slate-100 bg-white p-12 text-center shadow-sm">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-4xl">
                            📍
                        </div>

                        <h3 class="mt-4 text-lg font-bold text-slate-900">
                            No neighborhoods found
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Start by adding your first neighborhood.
                        </p>

                    </div>

                @endforelse

            </div>


            {{-- Pagination --}}
            <div class="mt-8">
                {{ $neighborhoods->links() }}
            </div>

        </div>
    </div>

</x-app-layout>
