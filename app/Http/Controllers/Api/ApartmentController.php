<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Neighborhood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApartmentController extends Controller
{
    public function neighborhoods(Request $request)
    {
        abort_unless($request->user()->hasRole('owner'), 403);

        return response()->json(
            Neighborhood::select('id', 'name')->orderBy('name')->get()
        );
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

        return response()->json([
            'success' => true,
            'message' => 'Apartment submitted successfully. Waiting for approval.',
            'apartment' => $flat->load('photos', 'neighborhood'),
        ], 201);
    }
}
