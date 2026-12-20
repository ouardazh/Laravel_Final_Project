<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\BlockedDate;
use App\Models\Flat;
use Illuminate\Http\Request;

class BlockedDateController extends Controller
{
    // Display blocked dates for one apartment
    public function index(Flat $flat)
    {
        $flat = auth()->user()
            ->flats()
            ->findOrFail($flat->id);

        $blockedDates = $flat->blockedDates()
            ->latest('start_date')
            ->get();

        return view('owner.apartments.availability', compact(
            'flat',
            'blockedDates'
        ));
    }

    // Store a new blocked period
    public function store(Request $request, Flat $flat)
    {
        $flat = auth()->user()
            ->flats()
            ->findOrFail($flat->id);

        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after_or_equal:start_date'],
            'reason' => ['nullable', 'string', 'max:255'],
        ]);

        $hasConflict = $flat->blockedDates()
            ->where('start_date', '<=', $validated['end_date'])
            ->where('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($hasConflict) {
            return back()->withInput()->withErrors([
                'start_date' => 'These dates overlap with an existing blocked period.',
            ]);
        }

        $hasBooking = $flat->bookings()
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_date', '<=', $validated['end_date'])
            ->where('end_date', '>=', $validated['start_date'])
            ->exists();

        if ($hasBooking) {
            return back()->withInput()->withErrors([
                'start_date' => 'These dates overlap with an existing reservation.',
            ]);
        }

        $flat->blockedDates()->create($validated);

        return redirect()
            ->route('owner.apartments.availability', $flat)
            ->with('success', 'Dates blocked successfully.');
    }

    // Remove a blocked period
    public function destroy(BlockedDate $blockedDate)
    {
        $blockedDate = BlockedDate::whereKey($blockedDate->id)
            ->whereHas('flat', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->firstOrFail();

        $flatId = $blockedDate->flat_id;

        $blockedDate->delete();

        return redirect()
            ->route('owner.apartments.availability', $flatId)
            ->with('success', 'Blocked dates removed successfully.');
    }
}