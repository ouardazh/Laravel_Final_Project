
<x-app-layout>
    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <!-- Header -->
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
                <div>
                    <h1 class="text-3xl font-bold text-gray-900">Neighborhoods</h1>
                    <p class="text-gray-500 mt-2">
                        Manage the neighborhoods available on BackHome.
                    </p>
                </div>

                <a href="{{ route('admin.dashboard') }}"
                   class="text-blue-600 hover:text-blue-800 font-medium">
                    ← Back to Dashboard
                </a>
            </div>

            <!-- Messages -->
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-4 rounded-xl mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
                    {{ session('error') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-700 p-4 rounded-xl mb-6">
                    <ul class="list-disc pl-5">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Add Neighborhood -->
            <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 mb-8">
                <h2 class="text-xl font-bold text-gray-900 mb-5">
                    Add New Neighborhood
                </h2>

                <form action="{{ route('admin.neighborhoods.store') }}"
                      method="POST"
                      enctype="multipart/form-data">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Neighborhood Name *
                            </label>
                            <input type="text"
                                   name="name"
                                   value="{{ old('name') }}"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Example: Quemado">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Distance from Beach (KM)
                            </label>
                            <input type="number"
                                   name="beach_distance_km"
                                   value="{{ old('beach_distance_km') }}"
                                   min="0"
                                   step="0.1"
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                   placeholder="Example: 0.5">
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Description
                            </label>
                            <textarea name="description"
                                      rows="3"
                                      class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500"
                                      placeholder="Describe this neighborhood...">{{ old('description') }}</textarea>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                Neighborhood Photo
                            </label>
                            <input type="file"
                                   name="photo"
                                   accept="image/*"
                                   class="w-full rounded-xl border border-gray-300 p-2">
                            <p class="text-xs text-gray-400 mt-1">
                                Maximum file size: 5 MB.
                            </p>
                        </div>
                    </div>

                    <button type="submit"
                            class="mt-5 bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-xl font-semibold transition">
                        + Add Neighborhood
                    </button>
                </form>
            </div>

            <!-- Neighborhood List -->
            <div class="mb-5">
                <h2 class="text-xl font-bold text-gray-900">
                    All Neighborhoods
                </h2>
                <p class="text-sm text-gray-500 mt-1">
                    {{ $neighborhoods->total() }} neighborhoods registered
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-6">
                @forelse($neighborhoods as $neighborhood)
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden">

                        @if($neighborhood->photo)
                            <img src="{{ asset('storage/' . $neighborhood->photo) }}"
                                 alt="{{ $neighborhood->name }}"
                                 class="w-full h-48 object-cover">
                        @else
                            <div class="w-full h-48 bg-blue-50 flex items-center justify-center">
                                <span class="text-blue-300 text-5xl">📍</span>
                            </div>
                        @endif

                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <h3 class="text-lg font-bold text-gray-900">
                                    {{ $neighborhood->name }}
                                </h3>

                                <span class="bg-blue-50 text-blue-700 text-xs font-semibold px-3 py-1 rounded-full whitespace-nowrap">
                                    {{ $neighborhood->flats_count }} Apartments
                                </span>
                            </div>

                            <p class="text-sm text-gray-500 mt-3 min-h-10">
                                {{ $neighborhood->description ?: 'No description available.' }}
                            </p>

                            <p class="text-sm text-gray-600 mt-3">
                                <span class="font-semibold">Beach distance:</span>
                                {{ $neighborhood->beach_distance_km !== null
                                    ? $neighborhood->beach_distance_km . ' km'
                                    : 'Not specified' }}
                            </p>

                            <div class="border-t border-gray-100 mt-5 pt-5">
                                <!-- Edit Form -->
                                <details>
                                    <summary class="cursor-pointer text-blue-600 hover:text-blue-800 font-semibold text-sm">
                                        Edit Neighborhood
                                    </summary>

                                    <form action="{{ route('admin.neighborhoods.update', $neighborhood) }}"
                                          method="POST"
                                          enctype="multipart/form-data"
                                          class="mt-4 space-y-4">
                                        @csrf
                                        @method('PUT')

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Name
                                            </label>
                                            <input type="text"
                                                   name="name"
                                                   value="{{ $neighborhood->name }}"
                                                   required
                                                   class="w-full rounded-lg border-gray-300 text-sm">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Description
                                            </label>
                                            <textarea name="description"
                                                      rows="3"
                                                      class="w-full rounded-lg border-gray-300 text-sm">{{ $neighborhood->description }}</textarea>
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Beach Distance (KM)
                                            </label>
                                            <input type="number"
                                                   name="beach_distance_km"
                                                   value="{{ $neighborhood->beach_distance_km }}"
                                                   min="0"
                                                   step="0.1"
                                                   class="w-full rounded-lg border-gray-300 text-sm">
                                        </div>

                                        <div>
                                            <label class="block text-sm font-medium text-gray-700 mb-1">
                                                Change Photo
                                            </label>
                                            <input type="file"
                                                   name="photo"
                                                   accept="image/*"
                                                   class="w-full text-sm">
                                        </div>

                                        <button type="submit"
                                                class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-lg text-sm font-semibold">
                                            Save Changes
                                        </button>
                                    </form>
                                </details>

                                <!-- Delete Form -->
                                <form action="{{ route('admin.neighborhoods.destroy', $neighborhood) }}"
                                      method="POST"
                                      class="mt-4"
                                      onsubmit="return confirm('Are you sure you want to delete this neighborhood?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit"
                                            class="text-red-600 hover:text-red-800 text-sm font-semibold">
                                        Delete Neighborhood
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-span-full bg-white rounded-2xl p-10 text-center">
                        <p class="text-gray-500">No neighborhoods found.</p>
                    </div>
                @endforelse
            </div>

            <div class="mt-8">
                {{ $neighborhoods->links() }}
            </div>

        </div>
    </div>
</x-app-layout>
