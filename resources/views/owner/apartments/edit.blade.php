
<x-app-layout>

    <section class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('owner.apartments.index') }}"
                   class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    ← Back to My Apartments
                </a>

                <h1 class="text-3xl font-bold text-gray-900 mt-4">
                    Edit Apartment
                </h1>

                <p class="text-gray-500 mt-2">
                    Update your apartment information.
                </p>
            </div>

            {{-- Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl bg-red-50 border border-red-200 p-4">
                    <p class="font-semibold text-red-700 mb-2">
                        Please correct the following errors:
                    </p>

                    <ul class="list-disc pl-5 text-sm text-red-600 space-y-1">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('owner.apartments.update', $flat) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-8">

                @csrf
                @method('PUT')

                {{-- Basic Information --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

                    <h2 class="text-xl font-bold text-gray-900 mb-6">
                        Basic Information
                    </h2>

                    <div class="space-y-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Apartment Title
                            </label>

                            <input type="text"
                                   name="title"
                                   value="{{ old('title', $flat->title) }}"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Description
                            </label>

                            <textarea name="description"
                                      rows="5"
                                      required
                                      class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('description', $flat->description) }}</textarea>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Neighborhood
                            </label>

                            <select name="neighborhood_id"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                @foreach($neighborhoods as $neighborhood)
                                    <option value="{{ $neighborhood->id }}"
                                        {{ old('neighborhood_id', $flat->neighborhood_id) == $neighborhood->id ? 'selected' : '' }}>
                                        {{ $neighborhood->name }}
                                    </option>
                                @endforeach

                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Address
                            </label>

                            <input type="text"
                                   name="address"
                                   value="{{ old('address', $flat->address) }}"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>
                </div>

                {{-- Apartment Details --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

                    <h2 class="text-xl font-bold text-gray-900 mb-6">
                        Apartment Details
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        @foreach([
                            'rooms' => 'Rooms',
                            'beds' => 'Beds',
                            'bathrooms' => 'Bathrooms',
                            'max_guests' => 'Maximum Guests'
                        ] as $field => $label)

                            <div>
                                <label class="block text-sm font-semibold text-gray-700 mb-2">
                                    {{ $label }}
                                </label>

                                <input type="number"
                                       name="{{ $field }}"
                                       min="1"
                                       value="{{ old($field, $flat->$field) }}"
                                       required
                                       class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            </div>

                        @endforeach

                    </div>
                </div>

                {{-- Pricing --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

                    <h2 class="text-xl font-bold text-gray-900 mb-6">
                        Pricing
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-3 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Price Per Night (MAD)
                            </label>

                            <input type="number"
                                   name="price_per_night"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('price_per_night', $flat->price_per_night) }}"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Cleaning Fee (MAD)
                            </label>

                            <input type="number"
                                   name="cleaning_fee"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('cleaning_fee', $flat->cleaning_fee) }}"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Minimum Nights
                            </label>

                            <input type="number"
                                   name="min_nights"
                                   min="1"
                                   value="{{ old('min_nights', $flat->min_nights) }}"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                        </div>

                    </div>
                </div>

                {{-- Current Photos --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

                    <h2 class="text-xl font-bold text-gray-900 mb-2">
                        Current Photos
                    </h2>

                    <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4 mt-5">

                        @forelse($flat->photos as $photo)
                            <img src="{{ asset('storage/' . $photo->path) }}"
                                 alt="Apartment photo"
                                 class="h-28 w-full rounded-xl object-cover border border-gray-200">
                        @empty
                            <p class="text-gray-500 text-sm">
                                No photos uploaded yet.
                            </p>
                        @endforelse

                    </div>

                    <div class="mt-7">
                        <label class="block text-sm font-semibold text-gray-700 mb-2">
                            Add New Photos
                        </label>

                        <p class="text-sm text-gray-500 mb-3">
                            You can add up to 10 photos per update. JPG, PNG or WEBP, maximum 5 MB each.
                        </p>

                        <input type="file"
                               name="photos[]"
                               accept="image/jpeg,image/png,image/webp"
                               multiple
                               class="block w-full text-sm text-gray-600
                                      file:mr-4 file:rounded-lg file:border-0
                                      file:bg-blue-50 file:px-4 file:py-2
                                      file:font-semibold file:text-blue-700
                                      hover:file:bg-blue-100">
                    </div>

                </div>

                {{-- Buttons --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3">

                    <a href="{{ route('owner.apartments.index') }}"
                       class="rounded-xl border border-gray-300 px-6 py-3 text-center font-semibold text-gray-700 hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-blue-600 px-8 py-3 font-semibold text-white shadow-sm hover:bg-blue-700">
                        Save Changes
                    </button>

                </div>

            </form>

        </div>
    </section>

</x-app-layout>
