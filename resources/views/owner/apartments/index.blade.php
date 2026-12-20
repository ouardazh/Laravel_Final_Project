
<x-app-layout>

    <section class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">

                <div>
                    <a href="{{ route('owner.dashboard') }}"
                       class="text-sm font-medium text-blue-600 hover:text-blue-800">
                        ← Back to Dashboard
                    </a>

                    <h1 class="text-3xl font-bold text-gray-900 mt-3">
                        My Apartments
                    </h1>

                    <p class="text-gray-500 mt-2">
                        Manage and follow the status of your apartments.
                    </p>
                </div>

                <a href="{{ route('owner.apartments.create') }}"
                   class="inline-flex justify-center items-center rounded-xl bg-blue-600 px-6 py-3 text-white font-semibold hover:bg-blue-700 transition">
                    + Add New Apartment
                </a>

            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Error Messages --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
                    <p class="font-semibold text-red-700 mb-2">
                        Something went wrong:
                    </p>

                    <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Empty State --}}
            @if($apartments->isEmpty())

                <div class="bg-white rounded-2xl border border-gray-200 p-12 text-center shadow-sm">

                    <div class="text-5xl mb-4">🏡</div>

                    <h2 class="text-xl font-bold text-gray-800">
                        No apartments yet
                    </h2>

                    <p class="text-gray-500 mt-2">
                        Start by adding your first apartment.
                    </p>

                    <a href="{{ route('owner.apartments.create') }}"
                       class="inline-block mt-6 rounded-xl bg-blue-600 px-6 py-3 text-white font-semibold hover:bg-blue-700 transition">
                        Add Your First Apartment
                    </a>

                </div>

            @else

                {{-- Apartments Grid --}}
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">

                    @foreach($apartments as $apartment)

                        <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden hover:shadow-md transition">

                            {{-- Apartment Image --}}
                            @if($apartment->photos->first())

                                <img
                                    src="{{ asset('storage/' . $apartment->photos->first()->path) }}"
                                    alt="{{ $apartment->title }}"
                                    class="w-full h-52 object-cover"
                                >

                            @else

                                <div class="w-full h-52 bg-gray-100 flex items-center justify-center text-gray-400">
                                    No photo available
                                </div>

                            @endif

                            <div class="p-5">

                                {{-- Title and Status --}}
                                <div class="flex items-start justify-between gap-3">

                                    <h2 class="text-lg font-bold text-gray-900">
                                        {{ $apartment->title }}
                                    </h2>

                                    @if($apartment->is_published)

                                        <span class="shrink-0 rounded-full bg-green-100 px-3 py-1 text-xs font-semibold text-green-700">
                                            Published
                                        </span>

                                    @else

                                        <span class="shrink-0 rounded-full bg-yellow-100 px-3 py-1 text-xs font-semibold text-yellow-700">
                                            Pending Approval
                                        </span>

                                    @endif

                                </div>

                                {{-- Neighborhood --}}
                                <p class="text-sm text-gray-500 mt-2">
                                    📍 {{ $apartment->neighborhood->name ?? 'No neighborhood' }}
                                </p>

                                {{-- Description --}}
                                <p class="text-gray-600 text-sm mt-3">
                                    {{ Str::limit($apartment->description, 90) }}
                                </p>

                                {{-- Price and Photos --}}
                                <div class="border-t border-gray-100 mt-4 pt-4 flex items-center justify-between">

                                    <p class="font-bold text-gray-900">
                                        {{ number_format($apartment->price_per_night, 2) }} MAD
                                        <span class="font-normal text-gray-500 text-sm">
                                            / night
                                        </span>
                                    </p>

                                    <span class="text-sm text-gray-500">
                                        {{ $apartment->photos->count() }} photos
                                    </span>

                                </div>

                                {{-- Apartment Actions --}}
                                <div class="flex flex-wrap gap-3 mt-5">

                                    {{-- Manage Availability --}}
                                    <a href="{{ route('owner.apartments.availability', $apartment) }}"
                                       class="w-full text-center rounded-lg bg-blue-600 text-white px-4 py-2.5 font-semibold hover:bg-blue-700 transition">
                                        Manage Availability
                                    </a>

                                    {{-- Seasonal Pricing --}}
                                    <a href="{{ route('owner.apartments.pricing', $apartment) }}"
                                       class="w-full text-center rounded-lg bg-indigo-50 text-indigo-700 px-4 py-2.5 font-semibold hover:bg-indigo-100 transition">
                                        Seasonal Pricing
                                    </a>

                                    {{-- Edit --}}
                                    <a href="{{ route('owner.apartments.edit', $apartment) }}"
                                       class="flex-1 text-center rounded-lg bg-blue-50 text-blue-700 px-4 py-2.5 font-semibold hover:bg-blue-100 transition">
                                        Edit
                                    </a>

                                    {{-- Delete --}}
                                    <form action="{{ route('owner.apartments.destroy', $apartment) }}"
                                          method="POST"
                                          class="flex-1"
                                          onsubmit="return confirm('Are you sure you want to delete this apartment?')">

                                        @csrf
                                        @method('DELETE')

                                        <button type="submit"
                                                class="w-full rounded-lg bg-red-50 text-red-600 px-4 py-2.5 font-semibold hover:bg-red-100 transition">
                                            Delete
                                        </button>

                                    </form>

                                </div>

                            </div>

                        </div>

                    @endforeach

                </div>

            @endif

        </div>
    </section>

</x-app-layout>
