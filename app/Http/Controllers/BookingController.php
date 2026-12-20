<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flat;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    public function store(Request $request, Flat $flat)
    {
        // Validate booking information
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'guests' => ['required', 'integer', 'min:1', 'max:' . $flat->max_guests],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        // Calculate number of nights
        $nights = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date']));

        // Check minimum nights
        if ($nights < $flat->min_nights) {
            return back()
                ->withInput()
                ->withErrors([
                    'end_date' => "Minimum stay is {$flat->min_nights} nights."
                ]);
        }

        // Check existing bookings
        $hasBooking = Booking::where('flat_id', $flat->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasBooking) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'This apartment is not available for these dates.'
                ]);
        }

        // Check blocked dates
        $hasBlockedDates = $flat->blockedDates()
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasBlockedDates) {
            return back()
                ->withInput()
                ->withErrors([
                    'start_date' => 'Some of these dates are unavailable.'
                ]);
        }

        // Calculate booking price
        $subtotal = $nights * $flat->price_per_night;
        $cleaningFee = $flat->cleaning_fee ?? 0;
        $discount = 0;
        $total = $subtotal + $cleaningFee - $discount;

        // Create booking
        Booking::create([
            'flat_id' => $flat->id,
            'user_id' => auth()->id(),
            'start_date' => $validated['start_date'],
            'end_date' => $validated['end_date'],
            'guests' => $validated['guests'],
            'nights' => $nights,
            'subtotal' => $subtotal,
            'cleaning_fee' => $cleaningFee,
            'discount' => $discount,
            'total' => $total,
            'deposit' => 0,
            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('flats.show', $flat)
            ->with('success', 'Your booking request has been submitted successfully!');
    }
}