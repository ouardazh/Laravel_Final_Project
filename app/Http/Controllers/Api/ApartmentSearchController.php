<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use Illuminate\Http\Request;

class ApartmentSearchController extends Controller
{
    public function search(Request $request)
    {
        $validated = $request->validate([
            'location' => ['nullable', 'string', 'max:255'],
            'checkIn' => ['required', 'date', 'after_or_equal:today'],
            'checkOut' => ['required', 'date', 'after:checkIn'],
            'guests' => ['required', 'integer', 'min:1'],
        ]);

        $apartments = Flat::query()
            ->with(['neighborhood', 'photos'])
            ->where('is_published', true)
            ->where('max_guests', '>=', $validated['guests'])

            ->when($validated['location'] ?? null, function ($query, $location) {
                $query->whereHas('neighborhood', function ($neighborhoodQuery) use ($location) {
                    $neighborhoodQuery->where('name', 'like', "%{$location}%");
                });
            })

            ->whereDoesntHave('bookings', function ($query) use ($validated) {
                $query->whereIn('status', ['pending', 'confirmed'])
                    ->where('start_date', '<', $validated['checkOut'])
                    ->where('end_date', '>', $validated['checkIn']);
            })

            ->whereDoesntHave('blockedDates', function ($query) use ($validated) {
                $query->where('start_date', '<', $validated['checkOut'])
                    ->where('end_date', '>', $validated['checkIn']);
            })

            ->get();

        return response()->json([
            'success' => true,
            'count' => $apartments->count(),
            'apartments' => $apartments,
        ]);
    }
}
