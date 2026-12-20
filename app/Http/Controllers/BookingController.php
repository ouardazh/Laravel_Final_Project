<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flat;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    // Check apartment availability before reservation
    public function checkAvailability(Request $request, Flat $flat)
    {
        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'guests' => ['required', 'integer', 'min:1', 'max:' . $flat->max_guests],
        ]);

        // Calculate nights
        $nights = Carbon::parse($validated['start_date'])
            ->diffInDays(Carbon::parse($validated['end_date']));

        // Check minimum nights
        if ($nights < $flat->min_nights) {
            return response()->json([
                'available' => false,
                'message' => "Minimum stay is {$flat->min_nights} nights.",
            ]);
        }

        // Check existing bookings
        $hasBooking = Booking::where('flat_id', $flat->id)
            ->whereIn('status', ['pending', 'confirmed'])
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasBooking) {
            return response()->json([
                'available' => false,
                'message' => 'Sorry, this apartment is already booked for these dates.',
            ]);
        }

        // Check blocked dates
        $hasBlockedDates = $flat->blockedDates()
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasBlockedDates) {
            return response()->json([
                'available' => false,
                'message' => 'Some of these dates are unavailable.',
            ]);
        }

        // Calculate price
        $subtotal = $nights * $flat->price_per_night;
        $cleaningFee = $flat->cleaning_fee ?? 0;
        $discount = 0;
        $total = $subtotal + $cleaningFee - $discount;

        return response()->json([
            'available' => true,
            'message' => 'Great! This apartment is available for your selected dates.',
            'nights' => $nights,
            'price_per_night' => $flat->price_per_night,
            'subtotal' => $subtotal,
            'cleaning_fee' => $cleaningFee,
            'discount' => $discount,
            'total' => $total,
        ]);
    }


    // Create booking
    public function store(Request $request, Flat $flat)
    {
        // Only clients can book apartments
        if (
            !auth()->user()->hasRole('client') ||
            auth()->id() == $flat->user_id
        ) {
            abort(403, 'Only clients can reserve apartments.');
        }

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
            return back()->withInput()->withErrors([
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
            return back()->withInput()->withErrors([
                'start_date' => 'This apartment is not available for these dates.'
            ]);
        }

        // Check blocked dates
        $hasBlockedDates = $flat->blockedDates()
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasBlockedDates) {
            return back()->withInput()->withErrors([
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
            ->with('success', 'Your reservation has been submitted successfully!');
    }
}