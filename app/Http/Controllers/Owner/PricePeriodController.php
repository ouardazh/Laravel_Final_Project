<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use App\Models\PricePeriod;
use Illuminate\Http\Request;

class PricePeriodController extends Controller
{
    /**
     * Display seasonal prices for an apartment.
     */
    public function index(Flat $flat)
    {
        $flat = auth()->user()->flats()->findOrFail($flat->id);

        $pricePeriods = $flat->pricePeriods()
            ->orderBy('start_date')
            ->get();

        return view('owner.apartments.pricing', compact(
            'flat',
            'pricePeriods'
        ));
    }

    /**
     * Store a new seasonal price.
     */
    public function store(Request $request, Flat $flat)
    {
        $flat = auth()->user()->flats()->findOrFail($flat->id);

        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'price_per_night' => ['required', 'numeric', 'min:0.01'],
        ]);

        $hasConflict = $flat->pricePeriods()
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasConflict) {
            return back()->withInput()->withErrors([
                'start_date' => 'These dates overlap with an existing price period.',
            ]);
        }

        $flat->pricePeriods()->create($validated);

        return redirect()
            ->route('owner.apartments.pricing', $flat)
            ->with('success', 'Seasonal price added successfully.');
    }

    /**
     * Update an existing seasonal price.
     */
    public function update(
        Request $request,
        Flat $flat,
        PricePeriod $pricePeriod
    ) {
        $flat = auth()->user()->flats()->findOrFail($flat->id);

        $pricePeriod = $flat->pricePeriods()
            ->findOrFail($pricePeriod->id);

        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'price_per_night' => ['required', 'numeric', 'min:0.01'],
        ]);

        $hasConflict = $flat->pricePeriods()
            ->where('id', '!=', $pricePeriod->id)
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasConflict) {
            return back()->withInput()->withErrors([
                'start_date' => 'These dates overlap with another price period.',
            ]);
        }

        $pricePeriod->update($validated);

        return redirect()
            ->route('owner.apartments.pricing', $flat)
            ->with('success', 'Seasonal price updated successfully.');
    }

    /**
     * Delete a seasonal price.
     */
    public function destroy(Flat $flat, PricePeriod $pricePeriod)
    {
        $flat = auth()->user()->flats()->findOrFail($flat->id);

        $pricePeriod = $flat->pricePeriods()
            ->findOrFail($pricePeriod->id);

        $pricePeriod->delete();

        return redirect()
            ->route('owner.apartments.pricing', $flat)
            ->with('success', 'Seasonal price deleted successfully.');
    }
}