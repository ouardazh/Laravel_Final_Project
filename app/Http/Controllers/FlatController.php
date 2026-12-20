<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\Neighborhood;
use App\Models\Amenity;
use Illuminate\Http\Request;

class FlatController extends Controller
{
    public function index(Request $request)
    {
        // Validate search filters
        $validated = $request->validate([
            'location' => ['nullable', 'string', 'max:255'],
            'guests' => ['nullable', 'integer', 'min:1'],
            'max_price' => ['nullable', 'numeric', 'min:0'],
            'check_in' => ['nullable', 'date', 'after_or_equal:today'],
            'check_out' => [
                'nullable',
                'date',
                'after:check_in',
                'required_with:check_in'
            ],
            'amenities' => ['nullable', 'array'],
            'amenities.*' => ['integer', 'exists:amenities,id'],
        ]);

        // Get published apartments
        $apartments = Flat::with(['neighborhood', 'photos', 'amenities'])
            ->where('is_published', true)

            // Filter by neighborhood
            ->when($validated['location'] ?? null, function ($query, $location) {
                $query->whereHas('neighborhood', function ($q) use ($location) {
                    $q->where('name', 'like', "%{$location}%");
                });
            })

            // Filter by number of guests
            ->when($validated['guests'] ?? null, function ($query, $guests) {
                $query->where('max_guests', '>=', $guests);
            })

            // Filter by maximum price
            ->when($validated['max_price'] ?? null, function ($query, $price) {
                $query->where('price_per_night', '<=', $price);
            })

            // Filter by amenities
            ->when(!empty($validated['amenities']), function ($query) use ($validated) {
                $query->whereHas('amenities', function ($q) use ($validated) {
                    $q->whereIn('amenities.id', $validated['amenities']);
                }, '=', count($validated['amenities']));
            })

            // Check availability for selected dates
            ->when(
                !empty($validated['check_in']) && !empty($validated['check_out']),
                function ($query) use ($validated) {

                    $checkIn = $validated['check_in'];
                    $checkOut = $validated['check_out'];

                    // Exclude apartments with overlapping bookings
                    $query->whereDoesntHave('bookings', function ($q) use ($checkIn, $checkOut) {
                        $q->whereIn('status', ['pending', 'confirmed'])
                            ->where('start_date', '<', $checkOut)
                            ->where('end_date', '>', $checkIn);
                    });

                    // Exclude apartments with blocked dates
                    $query->whereDoesntHave('blockedDates', function ($q) use ($checkIn, $checkOut) {
                        $q->where('start_date', '<', $checkOut)
                            ->where('end_date', '>', $checkIn);
                    });
                }
            )

            ->latest()
            ->paginate(9)
            ->withQueryString();

        // Get neighborhoods for the filter
        $neighborhoods = Neighborhood::all();

        // Get amenities for the filter
        $amenities = Amenity::all();

        return view('flats.index', compact(
            'apartments',
            'neighborhoods',
            'amenities'
        ));
    }




    public function show(Flat $flat)
{
    $flat = Flat::with([
        'neighborhood',
        'photos',
        'amenities',
        'pricePeriods',
        'user',
    ])
    ->where('is_published', true)
    ->findOrFail($flat->id);

    return view('flats.show', compact('flat'));
}
}