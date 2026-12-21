
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Manage Amenities</h1>
                    <p class="mt-2 text-gray-500">
                        Manage the facilities available in BackHome apartments.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="inline-flex items-center px-4 py-2 bg-white border border-gray-200 rounded-xl text-gray-700 hover:bg-gray-100">
                    ← Back to Dashboard
                </a>
            </div>

            {{-- Messages --}}
            @if (session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            @if (session('error'))
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">
                    {{ session('error') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4 text-red-700">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Add Amenity --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-4">Add New Amenity</h2>

                <form action="{{ route('admin.amenities.store') }}" method="POST"
                      class="flex flex-col sm:flex-row gap-4">
                    @csrf

                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="Example: Wi-Fi, Swimming Pool, Parking..."
                        required
                        maxlength="255"
                        class="flex-1 rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                    >

                    <button type="submit"
                            class="px-6 py-3 bg-blue-600 text-white font-semibold rounded-xl hover:bg-blue-700 transition">
                        + Add Amenity
                    </button>
                </form>
            </div>

            {{-- Amenities List --}}
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">
                <div class="p-6 border-b border-gray-100">
                    <h2 class="text-xl font-bold text-gray-900">All Amenities</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        {{ $amenities->total() }} amenities available
                    </p>
                </div>

                @forelse ($amenities as $amenity)
                    <div class="p-6 border-b border-gray-100 last:border-0">
                        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-5">

                            <div>
                                <h3 class="text-lg font-semibold text-gray-900">
                                    {{ $amenity->name }}
                                </h3>

                                <p class="text-sm text-gray-500 mt-1">
                                    Used by
                                    <span class="font-semibold text-blue-600">
                                        {{ $amenity->flats_count }}
                                    </span>
                                    apartments
                                </p>
                            </div>

                            <div class="flex flex-col sm:flex-row gap-3">

                                {{-- Edit --}}
                                <details class="relative">
                                    <summary class="cursor-pointer list-none px-5 py-2.5 text-center bg-blue-50 text-blue-700 rounded-xl font-semibold hover:bg-blue-100">
                                        Edit
                                    </summary>

                                    <div class="mt-3 sm:absolute sm:right-0 sm:z-10 sm:w-80 bg-white border border-gray-200 rounded-xl shadow-lg p-4">
                                        <form action="{{ route('admin.amenities.update', $amenity) }}"
                                              method="POST">
                                            @csrf
                                            @method('PUT')

                                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                                Amenity name
                                            </label>

                                            <input
                                                type="text"
                                                name="name"
                                                value="{{ $amenity->name }}"
                                                required
                                                maxlength="255"
                                                class="w-full rounded-lg border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                            >

                                            <button type="submit"
                                                    class="w-full mt-3 px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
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
                                            class="w-full px-5 py-2.5 bg-red-50 text-red-600 rounded-xl font-semibold hover:bg-red-100">
                                        Delete
                                    </button>
                                </form>

                            </div>
                        </div>
                    </div>
                @empty
                    <div class="p-12 text-center">
                        <p class="text-gray-500">No amenities found. Add your first amenity above.</p>
                    </div>
                @endforelse

                {{-- Pagination --}}
                @if ($amenities->hasPages())
                    <div class="p-6 border-t border-gray-100">
                        {{ $amenities->links() }}
                    </div>
                @endif
            </div>

        </div>
    </div>
</x-app-layout>
