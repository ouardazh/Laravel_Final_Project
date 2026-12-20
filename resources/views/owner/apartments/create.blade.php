
<x-app-layout>

    <div class="min-h-screen bg-gray-50 py-10">
        <div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('owner.dashboard') }}"
                   class="text-sm font-medium text-blue-600 hover:text-blue-800">
                    ← Back to Dashboard
                </a>

                <h1 class="mt-4 text-3xl font-bold text-gray-900">
                    Add New Apartment
                </h1>

                <p class="mt-2 text-gray-500">
                    Share your property with guests in Al Hoceima.
                </p>
            </div>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="mb-6 rounded-xl bg-green-50 border border-green-200 p-4 text-green-700">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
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

            <form action="{{ route('owner.apartments.store') }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-8">

                @csrf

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
                                   value="{{ old('title') }}"
                                   placeholder="Example: Beautiful apartment near Quemado Beach"
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('title')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Description
                            </label>

                            <textarea name="description"
                                      rows="5"
                                      required
                                      placeholder="Describe your apartment, facilities and location..."
                                      class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">{{ old('description') }}</textarea>

                            @error('description')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Neighborhood
                            </label>

                            <select name="neighborhood_id"
                                    required
                                    class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                                <option value="">Choose a neighborhood</option>

                                @foreach($neighborhoods as $neighborhood)
                                    <option value="{{ $neighborhood->id }}"
                                        {{ old('neighborhood_id') == $neighborhood->id ? 'selected' : '' }}>
                                        {{ $neighborhood->name }}
                                    </option>
                                @endforeach

                            </select>

                            @error('neighborhood_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Full Address
                            </label>

                            <input type="text"
                                   name="address"
                                   value="{{ old('address') }}"
                                   placeholder="Street, building, apartment number..."
                                   required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">

                            @error('address')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Apartment Details --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

                    <h2 class="text-xl font-bold text-gray-900 mb-6">
                        Apartment Details
                    </h2>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Rooms
                            </label>
                            <input type="number" name="rooms" min="1"
                                   value="{{ old('rooms', 1) }}" required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('rooms')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Beds
                            </label>
                            <input type="number" name="beds" min="1"
                                   value="{{ old('beds', 1) }}" required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('beds')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Bathrooms
                            </label>
                            <input type="number" name="bathrooms" min="1"
                                   value="{{ old('bathrooms', 1) }}" required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('bathrooms')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Maximum Guests
                            </label>
                            <input type="number" name="max_guests" min="1"
                                   value="{{ old('max_guests', 2) }}" required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('max_guests')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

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
                            <input type="number" name="price_per_night"
                                   min="0.01" step="0.01"
                                   value="{{ old('price_per_night') }}" required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('price_per_night')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Cleaning Fee (MAD)
                            </label>
                            <input type="number" name="cleaning_fee"
                                   min="0" step="0.01"
                                   value="{{ old('cleaning_fee', 0) }}" required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('cleaning_fee')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm font-semibold text-gray-700 mb-2">
                                Minimum Nights
                            </label>
                            <input type="number" name="min_nights"
                                   min="1"
                                   value="{{ old('min_nights', 2) }}" required
                                   class="w-full rounded-xl border-gray-300 focus:border-blue-500 focus:ring-blue-500">
                            @error('min_nights')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- Photos --}}
                <div class="bg-white rounded-2xl shadow-sm border border-gray-100 p-6 sm:p-8">

                    <h2 class="text-xl font-bold text-gray-900 mb-2">
                        Apartment Photos
                    </h2>

                    <p class="text-sm text-gray-500 mb-5">
                        Upload between 1 and 10 photos. JPG, PNG or WEBP. Maximum 5 MB each.
                    </p>

                    <input type="file"
                           id="photos"
                           name="photos[]"
                           accept="image/jpeg,image/png,image/webp"
                           multiple
                           required
                           class="block w-full text-sm text-gray-600
                                  file:mr-4 file:rounded-lg file:border-0
                                  file:bg-blue-50 file:px-4 file:py-2
                                  file:font-semibold file:text-blue-700
                                  hover:file:bg-blue-100">

                    @error('photos')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    @error('photos.*')
                        <p class="text-red-500 text-sm mt-2">{{ $message }}</p>
                    @enderror

                    <div id="preview" class="mt-5 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-4"></div>

                </div>

                {{-- Submit --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3">

                    <a href="{{ route('owner.dashboard') }}"
                       class="rounded-xl border border-gray-300 px-6 py-3 text-center font-semibold text-gray-700 hover:bg-gray-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="rounded-xl bg-blue-600 px-8 py-3 font-semibold text-white shadow-sm hover:bg-blue-700 transition">
                        Submit Apartment
                    </button>

                </div>

                <p class="text-sm text-gray-500 text-center">
                    Your apartment will remain unpublished until it is approved by the admin.
                </p>

            </form>

        </div>
    </div>

    {{-- Image Preview --}}
    <script>
        const photoInput = document.getElementById('photos');
        const preview = document.getElementById('preview');

        photoInput.addEventListener('change', function () {
            preview.innerHTML = '';

            const files = Array.from(this.files);

            if (files.length > 10) {
                alert('You can upload a maximum of 10 photos.');
                this.value = '';
                return;
            }

            files.forEach(file => {
                if (!file.type.startsWith('image/')) {
                    return;
                }

                const reader = new FileReader();

                reader.onload = function (event) {
                    const image = document.createElement('img');
                    image.src = event.target.result;
                    image.className = 'h-28 w-full rounded-xl object-cover border border-gray-200';
                    preview.appendChild(image);
                };

                reader.readAsDataURL(file);
            });
        });
    </script>

</x-app-layout>
