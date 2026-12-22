
<x-app-layout>

    <div class="min-h-screen bg-slate-50 py-10">
        <div class="mx-auto max-w-5xl px-4 sm:px-6 lg:px-8">

            {{-- Header --}}
            <div class="mb-8">
                <a href="{{ route('owner.apartments.index') }}"
                   class="inline-flex items-center gap-2 text-sm font-semibold text-blue-600 transition hover:text-blue-800">
                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="M15 19l-7-7 7-7"/>
                    </svg>
                    Back to My Apartments
                </a>

                <div class="mt-5">
                    <span class="text-xs font-bold uppercase tracking-wider text-blue-600">
                        BlueNest / Owner
                    </span>

                    <h1 class="mt-2 text-3xl font-bold tracking-tight text-slate-900">
                        Edit Apartment
                    </h1>

                    <p class="mt-2 text-sm text-slate-500">
                        Update your apartment information and photos.
                    </p>
                </div>
            </div>

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="mb-6 rounded-xl border border-red-200 bg-red-50 p-5">
                    <p class="mb-2 font-semibold text-red-700">
                        Please correct the following errors:
                    </p>

                    <ul class="list-disc space-y-1 pl-5 text-sm text-red-600">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('owner.apartments.update', $flat) }}"
                  method="POST"
                  enctype="multipart/form-data"
                  class="space-y-6">

                @csrf
                @method('PUT')

                {{-- Basic Information --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                    <div class="mb-7 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M4 6h16M4 12h16M4 18h10"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Basic Information</h2>
                            <p class="text-sm text-slate-500">Update your apartment description and location.</p>
                        </div>
                    </div>

                    <div class="space-y-5">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Apartment Title
                            </label>

                            <input type="text"
                                   name="title"
                                   value="{{ old('title', $flat->title) }}"
                                   required
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">

                            @error('title')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Description
                            </label>

                            <textarea name="description"
                                      rows="5"
                                      required
                                      class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">{{ old('description', $flat->description) }}</textarea>

                            @error('description')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="grid grid-cols-1 gap-5 md:grid-cols-2">

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Neighborhood
                                </label>

                                <select name="neighborhood_id"
                                        required
                                        class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">

                                    @foreach($neighborhoods as $neighborhood)
                                        <option value="{{ $neighborhood->id }}"
                                            {{ old('neighborhood_id', $flat->neighborhood_id) == $neighborhood->id ? 'selected' : '' }}>
                                            {{ $neighborhood->name }}
                                        </option>
                                    @endforeach

                                </select>

                                @error('neighborhood_id')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    Full Address
                                </label>

                                <input type="text"
                                       name="address"
                                       value="{{ old('address', $flat->address) }}"
                                       required
                                       class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">

                                @error('address')
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>
                    </div>
                </section>

                {{-- Apartment Details --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                    <div class="mb-7 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M3 10.5L12 3l9 7.5M5 9v11h14V9M9 20v-7h6v7"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Apartment Details</h2>
                            <p class="text-sm text-slate-500">Update rooms and guest capacity.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-2">

                        @foreach([
                            'rooms' => 'Rooms',
                            'beds' => 'Beds',
                            'bathrooms' => 'Bathrooms',
                            'max_guests' => 'Maximum Guests'
                        ] as $field => $label)

                            <div>
                                <label class="mb-2 block text-sm font-semibold text-slate-700">
                                    {{ $label }}
                                </label>

                                <input type="number"
                                       name="{{ $field }}"
                                       min="1"
                                       value="{{ old($field, $flat->$field) }}"
                                       required
                                       class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">

                                @error($field)
                                    <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                                @enderror
                            </div>

                        @endforeach

                    </div>
                </section>

                {{-- Pricing --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                    <div class="mb-7 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M12 2v20m5-16H9.5a3.5 3.5 0 000 7h5a3.5 3.5 0 010 7H6"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Pricing</h2>
                            <p class="text-sm text-slate-500">Manage your apartment rates in MAD.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Price Per Night (MAD)
                            </label>

                            <input type="number"
                                   name="price_per_night"
                                   min="0.01"
                                   step="0.01"
                                   value="{{ old('price_per_night', $flat->price_per_night) }}"
                                   required
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">

                            @error('price_per_night')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Cleaning Fee (MAD)
                            </label>

                            <input type="number"
                                   name="cleaning_fee"
                                   min="0"
                                   step="0.01"
                                   value="{{ old('cleaning_fee', $flat->cleaning_fee) }}"
                                   required
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">

                            @error('cleaning_fee')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="mb-2 block text-sm font-semibold text-slate-700">
                                Minimum Nights
                            </label>

                            <input type="number"
                                   name="min_nights"
                                   min="1"
                                   value="{{ old('min_nights', $flat->min_nights) }}"
                                   required
                                   class="w-full rounded-xl border-slate-200 bg-slate-50 px-4 py-3 text-sm focus:border-blue-500 focus:bg-white focus:ring-blue-500">

                            @error('min_nights')
                                <p class="mt-1 text-sm text-red-500">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </section>

                {{-- Current Photos --}}
                <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm sm:p-8">

                    <div class="mb-6 flex items-center gap-3">
                        <div class="flex h-11 w-11 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <rect x="3" y="3" width="18" height="18" rx="2" stroke-width="1.8"/>
                                <circle cx="8.5" cy="8.5" r="1.5" stroke-width="1.8"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                      d="M21 15l-5-5L5 21"/>
                            </svg>
                        </div>

                        <div>
                            <h2 class="text-lg font-bold text-slate-900">Current Photos</h2>
                            <p class="text-sm text-slate-500">Photos currently uploaded for this apartment.</p>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-4 sm:grid-cols-3 md:grid-cols-5">

                        @forelse($flat->photos as $photo)
                            <img src="{{ asset('storage/' . $photo->path) }}"
                                 alt="Apartment photo"
                                 class="h-28 w-full rounded-xl border border-slate-200 object-cover">
                        @empty
                            <p class="text-sm text-slate-500">
                                No photos uploaded yet.
                            </p>
                        @endforelse

                    </div>

                    <div class="mt-7 border-t border-slate-100 pt-6">

                        <label class="mb-2 block text-sm font-semibold text-slate-700">
                            Add New Photos
                        </label>

                        <p class="mb-4 text-sm text-slate-500">
                            You can add up to 10 photos per update. JPG, PNG or WEBP, maximum 5 MB each.
                        </p>

                        <input type="file"
                               name="photos[]"
                               accept="image/jpeg,image/png,image/webp"
                               multiple
                               class="block w-full rounded-xl border border-slate-200 bg-slate-50 p-3 text-sm text-slate-600 file:mr-4 file:rounded-lg file:border-0 file:bg-blue-50 file:px-4 file:py-2 file:font-semibold file:text-blue-700 hover:file:bg-blue-100">

                        @error('photos')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                        @error('photos.*')
                            <p class="mt-2 text-sm text-red-500">{{ $message }}</p>
                        @enderror

                    </div>
                </section>

                {{-- Buttons --}}
                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:justify-end">

                    <a href="{{ route('owner.apartments.index') }}"
                       class="rounded-xl border border-slate-200 bg-white px-6 py-3 text-center text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                        Cancel
                    </a>

                    <button type="submit"
                            class="inline-flex items-center justify-center gap-2 rounded-xl bg-blue-600 px-8 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">

                        <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="M5 13l4 4L19 7"/>
                        </svg>

                        Save Changes
                    </button>

                </div>

            </form>

        </div>
    </div>

</x-app-layout>
