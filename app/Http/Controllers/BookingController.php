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

        $pricing = $this->calculateBookingPrice(
            $flat,
            $validated['start_date'],
            $validated['end_date']
        );

        $nights = $pricing['nights'];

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

        // Calculate total
        $subtotal = $pricing['subtotal'];
        $cleaningFee = (float) ($flat->cleaning_fee ?? 0);
        $discount = 0;

        $total = round($subtotal + $cleaningFee - $discount, 2);

        // Calculate 30% deposit
        $deposit = round($total * 0.30, 2);

        return response()->json([
            'available' => true,
            'message' => 'Great! This apartment is available for your selected dates.',

            'nights' => $nights,

            // Average effective price per night
            'price_per_night' => $pricing['average_price'],
            'base_price_per_night' => (float) $flat->price_per_night,

            'subtotal' => $subtotal,
            'cleaning_fee' => $cleaningFee,
            'discount' => $discount,
            'total' => $total,
            'deposit' => $deposit,

            'seasonal_pricing_applied' => $pricing['seasonal_pricing_applied'],
            'daily_prices' => $pricing['daily_prices'],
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

        // Calculate price using seasonal pricing
        $pricing = $this->calculateBookingPrice(
            $flat,
            $validated['start_date'],
            $validated['end_date']
        );

        $nights = $pricing['nights'];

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

        // Calculate booking total
        $subtotal = $pricing['subtotal'];
        $cleaningFee = (float) ($flat->cleaning_fee ?? 0);
        $discount = 0;

        $total = round($subtotal + $cleaningFee - $discount, 2);

        // Calculate 30% deposit
        $deposit = round($total * 0.30, 2);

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
            'deposit' => $deposit,

            'message' => $validated['message'] ?? null,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('flats.show', $flat)
            ->with('success', 'Your reservation has been submitted successfully!');
    }


    // Calculate nightly prices, including seasonal prices
    private function calculateBookingPrice(
        Flat $flat,
        string $startDate,
        string $endDate
    ): array {

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        $nights = $start->diffInDays($end);

        // Last night is the day before checkout
        $lastNight = $end->copy()->subDay();

        // Get seasonal periods affecting this booking
        $pricePeriods = $flat->pricePeriods()
            ->whereDate('start_date', '<=', $lastNight->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->orderBy('start_date')
            ->get();

        $basePrice = (float) $flat->price_per_night;

        $subtotal = 0;
        $dailyPrices = [];
        $seasonalPricingApplied = false;

        // Calculate each night separately
        for ($i = 0; $i < $nights; $i++) {

            $currentDate = $start->copy()->addDays($i);
            $date = $currentDate->toDateString();

            // Find seasonal price for this date
            $pricePeriod = $pricePeriods->first(function ($period) use ($date) {

                $periodStart = Carbon::parse($period->start_date)->toDateString();
                $periodEnd = Carbon::parse($period->end_date)->toDateString();

                // Seasonal period start and end dates are inclusive
                return $date >= $periodStart && $date <= $periodEnd;
            });

            if ($pricePeriod) {
                $nightPrice = (float) $pricePeriod->price_per_night;
                $seasonalPricingApplied = true;
            } else {
                $nightPrice = $basePrice;
            }

            $subtotal += $nightPrice;

            $dailyPrices[] = [
                'date' => $date,
                'price' => round($nightPrice, 2),
                'is_seasonal' => $pricePeriod !== null,
            ];
        }

        $subtotal = round($subtotal, 2);

        $averagePrice = $nights > 0
            ? round($subtotal / $nights, 2)
            : 0;

        return [
            'nights' => $nights,
            'subtotal' => $subtotal,
            'average_price' => $averagePrice,
            'seasonal_pricing_applied' => $seasonalPricingApplied,
            'daily_prices' => $dailyPrices,
        ];
    }


    // Owner: Display reservations for their apartments
    public function ownerReservations()
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);

        $bookings = Booking::with(['user', 'flat', 'payments'])
            ->whereHas('flat', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('owner.bookings.index', compact('bookings'));
    }


    // Owner: Update reservation status
    public function updateStatus(Request $request, Booking $booking)
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);

        // Make sure this booking belongs to the owner's apartment
        abort_unless($booking->flat->user_id == auth()->id(), 403);

        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,rejected'],
        ]);

        // Check availability again before confirming
        if ($validated['status'] === 'confirmed') {

            $hasConflict = Booking::where('flat_id', $booking->flat_id)
                ->where('id', '!=', $booking->id)
                ->whereIn('status', ['pending', 'confirmed'])
                ->where('start_date', '<', $booking->end_date)
                ->where('end_date', '>', $booking->start_date)
                ->exists();

            if ($hasConflict) {
                return back()->withErrors([
                    'status' => 'Another reservation conflicts with these dates.',
                ]);
            }
        }

        $booking->update([
            'status' => $validated['status'],
        ]);

        return redirect()
            ->route('owner.bookings.index')
            ->with('success', 'Reservation status updated successfully!');
    }
}