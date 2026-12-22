
<x-app-layout>
    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-7xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                        BlueNest Administration
                    </span>

                    <h1 class="mt-2 text-3xl font-bold text-slate-900">
                        Manage Amenities
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Manage the facilities available in BlueNest apartments.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-200 bg-white px-5 py-3 text-sm font-semibold text-slate-700 shadow-sm transition hover:bg-slate-50">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7M8 12h13"/>
                    </svg>
                    Back to Dashboard
                </a>
            </div>

            {{-- Messages --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl border border-green-200 bg-green-50 px-5 py-4 text-sm font-medium text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-5 py-4 text-sm font-medium text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5 text-sm text-red-700">
                    <p class="mb-2 font-semibold">Please check the following errors:</p>

                    <ul class="list-inside list-disc space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Add Amenity --}}
            <div class="mb-10 rounded-2xl border border-slate-100 bg-white p-6 shadow-sm sm:p-8">

                <div class="mb-6 flex items-center gap-3">
                    <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 5v14m-7-7h14"/>
                        </svg>
                    </div>

                    <div>
                        <h2 class="text-xl font-bold text-slate-900">
                            Add New Amenity
                        </h2>
                        <p class="mt-1 text-sm text-slate-500">
                            Add a new facility to your apartments.
                        </p>
                    </div>
                </div>

                <form action="{{ route('admin.amenities.store') }}"
                      method="POST"
                      class="flex flex-col gap-4 sm:flex-row">

                    @csrf

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Example: Wi-Fi, Swimming Pool, Parking..."
                        required
                        maxlength="255"
                        class="min-w-0 flex-1 rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                    >

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M12 5v14m-7-7h14"/>
                        </svg>

                        Add Amenity
                    </button>
                </form>
            </div>

            {{-- Amenities List --}}
            <div class="overflow-visible rounded-2xl border border-slate-100 bg-white shadow-sm">

                {{-- List Header --}}
                <div class="flex flex-col gap-2 border-b border-slate-100 p-6 sm:flex-row sm:items-center sm:justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-slate-900">
                            All Amenities
                        </h2>

                        <p class="mt-1 text-sm text-slate-500">
                            Manage all available apartment facilities.
                        </p>
                    </div>

                    <span class="w-fit rounded-full bg-blue-50 px-4 py-2 text-sm font-bold text-blue-600">
                        {{ $amenities->total() }} Amenities
                    </span>
                </div>

                {{-- Amenities Rows --}}
                @forelse ($amenities as $amenity)

                    <div class="border-b border-slate-100 p-5 last:border-0 sm:p-6">

                        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                            {{-- Amenity Information --}}
                            <div class="flex items-center gap-4">

                                <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                                    <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                              d="M9 12l2 2 4-4m5 2a8 8 0 11-16 0 8 8 0 0116 0z"/>
                                    </svg>
                                </div>

                                <div>
                                    <h3 class="text-base font-bold text-slate-900">
                                        {{ $amenity->name }}
                                    </h3>

                                    <p class="mt-1 text-sm text-slate-500">
                                        Used by
                                        <span class="font-semibold text-blue-600">
                                            {{ $amenity->flats_count }}
                                        </span>
                                        apartments
                                    </p>
                                </div>
                            </div>

                            {{-- Actions --}}
                            <div class="flex flex-col gap-3 sm:flex-row sm:items-center">

                                {{-- Edit --}}
                                <details class="group relative">

                                    <summary class="flex cursor-pointer list-none items-center justify-center gap-2 rounded-xl bg-blue-50 px-5 py-2.5 text-sm font-semibold text-blue-600 transition hover:bg-blue-100">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M16.862 4.487l2.651 2.651M8 16l-1 4 4-1L19.5 10.5a2.121 2.121 0 00-3-3L8 16z"/>
                                        </svg>

                                        Edit
                                    </summary>

                                    {{-- Edit Dropdown --}}
                                    <div class="mt-3 w-full rounded-xl border border-slate-200 bg-white p-5 shadow-lg sm:absolute sm:right-0 sm:top-full sm:z-20 sm:mt-2 sm:w-80">

                                        <div class="mb-4">
                                            <h4 class="font-bold text-slate-900">
                                                Edit Amenity
                                            </h4>

                                            <p class="mt-1 text-xs text-slate-500">
                                                Update the amenity name.
                                            </p>
                                        </div>

                                        <form action="{{ route('admin.amenities.update', $amenity) }}"
                                              method="POST">

                                            @csrf
                                            @method('PUT')

                                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                                Amenity Name
                                            </label>

                                            <input
                                                type="text"
                                                name="name"
                                                value="{{ $amenity->name }}"
                                                required
                                                maxlength="255"
                                                class="w-full rounded-xl border border-slate-200 bg-slate-50 px-4 py-3 text-sm text-slate-900 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-4 focus:ring-blue-500/10"
                                            >

                                            <button type="submit"
                                                    class="mt-4 w-full rounded-xl bg-blue-600 px-4 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                                                Save Changes
                                            </button>
                                        </form>
                                    </div>
                                </details>

                                {{-- Delete --}}
                                <form action="{{ route('admin.amenities.destroy', $amenity) }}"
                                      method="POST"
                                      onsubmit="return confirm('Are you sure you want to delete this amenity?')">

                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="inline-flex w-full items-center justify-center gap-2 rounded-xl border border-red-100 bg-red-50 px-5 py-2.5 text-sm font-semibold text-red-600 transition hover:bg-red-100">

                                        <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M4 7h16M10 11v6m4-6v6M5 7l1 13h12l1-13M9 7V4h6v3"/>
                                        </svg>

                                        Delete
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>

                @empty

                    {{-- Empty State --}}
                    <div class="px-6 py-16 text-center">

                        <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-2xl bg-blue-50 text-blue-600">
                            <svg class="h-8 w-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                            </svg>
                        </div>

                        <h3 class="mt-5 text-lg font-bold text-slate-900">
                            No Amenities Found
                        </h3>

                        <p class="mt-2 text-sm text-slate-500">
                            Add your first amenity to get started.
                        </p>
                    </div>

                @endforelse

                {{-- Pagination --}}
                @if ($amenities->hasPages())
                    <div class="border-t border-slate-100 p-6">
                        {{ $amenities->links() }}
                    </div>
                @endif

            </div>
        </div>
    </div>
</x-app-layout>
