<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Neighborhood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Flat;

class ApartmentController extends Controller
{
    public function neighborhoods(Request $request)
    {
        abort_unless($request->user()->hasRole('owner'), 403);

        return response()->json(
            Neighborhood::select('id', 'name')->orderBy('name')->get()
        );
    }



    public function index(Request $request)
    {
       abort_unless($request->user()->hasRole('owner'), 403);

    $apartments = $request->user()
        ->flats()
        ->with(['neighborhood', 'photos'])
        ->latest()
        ->get();

       return view('owner.apartments.index', compact('apartments'));
    
    
       }



       public function edit(Request $request, Flat $flat)
{
    $flat = $request->user()->flats()
        ->with('photos')
        ->findOrFail($flat->id);

    $neighborhoods = Neighborhood::orderBy('name')->get();

    return view('owner.apartments.edit', compact('flat', 'neighborhoods'));
}


public function update(Request $request, Flat $flat)
{
    $flat = $request->user()->flats()->findOrFail($flat->id);

    $validated = $request->validate([
        'neighborhood_id' => ['required', 'exists:neighborhoods,id'],
        'title' => ['required', 'string', 'max:255'],
        'description' => ['required', 'string'],
        'address' => ['required', 'string', 'max:255'],
        'rooms' => ['required', 'integer', 'min:1'],
        'beds' => ['required', 'integer', 'min:1'],
        'bathrooms' => ['required', 'integer', 'min:1'],
        'max_guests' => ['required', 'integer', 'min:1'],
        'price_per_night' => ['required', 'numeric', 'min:0.01'],
        'cleaning_fee' => ['required', 'numeric', 'min:0'],
        'min_nights' => ['required', 'integer', 'min:1'],
        'photos' => ['nullable', 'array', 'max:10'],
        'photos.*' => ['image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
    ]);

    $flat->update([
        'neighborhood_id' => $validated['neighborhood_id'],
        'title' => $validated['title'],
        'description' => $validated['description'],
        'address' => $validated['address'],
        'rooms' => $validated['rooms'],
        'beds' => $validated['beds'],
        'bathrooms' => $validated['bathrooms'],
        'max_guests' => $validated['max_guests'],
        'price_per_night' => $validated['price_per_night'],
        'cleaning_fee' => $validated['cleaning_fee'],
        'min_nights' => $validated['min_nights'],
    ]);

    if ($request->hasFile('photos')) {
        foreach ($request->file('photos') as $index => $photo) {
            $path = $photo->store('flats', 'public');

            $flat->photos()->create([
                'path' => $path,
                'position' => $flat->photos()->count() + $index + 1,
            ]);
        }
    }

    return redirect()
        ->route('owner.apartments.index')
        ->with('success', 'Apartment updated successfully.');
   }


    public function destroy(Request $request, Flat $flat)
    {
    $flat = $request->user()->flats()
        ->with('photos')
        ->findOrFail($flat->id);

    // Do not delete apartments that have reservations.
    if ($flat->bookings()->exists()) {
        return back()->withErrors([
            'delete' => 'You cannot delete an apartment that has reservations.',
        ]);
    }

    foreach ($flat->photos as $photo) {
        Storage::disk('public')->delete($photo->path);
    }

    $flat->delete();

    return redirect()
        ->route('owner.apartments.index')
        ->with('success', 'Apartment deleted successfully.');
    }

    public function store(Request $request)
    {
        abort_unless($request->user()->hasRole('owner'), 403);

        $validated = $request->validate([
            'neighborhood_id' => ['required', 'exists:neighborhoods,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'address' => ['required', 'string', 'max:255'],

            'rooms' => ['required', 'integer', 'min:1'],
            'beds' => ['required', 'integer', 'min:1'],
            'bathrooms' => ['required', 'integer', 'min:1'],
            'max_guests' => ['required', 'integer', 'min:1'],

            'price_per_night' => ['required', 'numeric', 'min:0.01'],
            'cleaning_fee' => ['required', 'numeric', 'min:0'],
            'min_nights' => ['required', 'integer', 'min:1'],

            'photos' => ['required', 'array', 'min:1', 'max:10'],
            'photos.*' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);

        $flat = $request->user()->flats()->create([
            'neighborhood_id' => $validated['neighborhood_id'],
            'title' => $validated['title'],
            'description' => $validated['description'],
            'address' => $validated['address'],
            'rooms' => $validated['rooms'],
            'beds' => $validated['beds'],
            'bathrooms' => $validated['bathrooms'],
            'max_guests' => $validated['max_guests'],
            'price_per_night' => $validated['price_per_night'],
            'cleaning_fee' => $validated['cleaning_fee'],
            'min_nights' => $validated['min_nights'],
            'is_published' => false,
        ]);

        foreach ($request->file('photos') as $index => $photo) {
            $path = $photo->store('flats', 'public');

            $flat->photos()->create([
                'path' => $path,
                'position' => $index + 1,
            ]);
        }

        return redirect()
        ->route('owner.apartments.create')
        ->with('success', 'Apartment submitted successfully. Waiting for approval.');
    }
}
