<?php

namespace App\Http\Controllers;

use App\Models\Booking;
use App\Models\Flat;
use App\Models\Review;
use Illuminate\Http\Request;
use Carbon\Carbon;

class BookingController extends Controller
{
    // ========================================
    // Check Apartment Availability
    // ========================================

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

        if ($nights < $flat->min_nights) {
            return response()->json([
                'available' => false,
                'message' => "Minimum stay is {$flat->min_nights} nights.",
            ]);
        }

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

        $subtotal = $pricing['subtotal'];
        $cleaningFee = (float) ($flat->cleaning_fee ?? 0);
        $discount = 0;

        $total = round($subtotal + $cleaningFee - $discount, 2);
        $deposit = round($total * 0.30, 2);

        return response()->json([
            'available' => true,
            'message' => 'Great! This apartment is available for your selected dates.',
            'nights' => $nights,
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

    // ========================================
    // Create Booking
    // ========================================

    public function store(Request $request, Flat $flat)
    {
        if (
            !auth()->check() ||
            !auth()->user()->hasRole('client') ||
            (int) auth()->id() === (int) $flat->user_id
        ) {
            abort(403, 'Only clients can reserve apartments.');
        }

        $validated = $request->validate([
            'start_date' => ['required', 'date', 'after_or_equal:today'],
            'end_date' => ['required', 'date', 'after:start_date'],
            'guests' => ['required', 'integer', 'min:1', 'max:' . $flat->max_guests],
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        $pricing = $this->calculateBookingPrice(
            $flat,
            $validated['start_date'],
            $validated['end_date']
        );

        $nights = $pricing['nights'];

        if ($nights < $flat->min_nights) {
            return back()->withInput()->withErrors([
                'end_date' => "Minimum stay is {$flat->min_nights} nights."
            ]);
        }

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

        $hasBlockedDates = $flat->blockedDates()
            ->where('start_date', '<', $validated['end_date'])
            ->where('end_date', '>', $validated['start_date'])
            ->exists();

        if ($hasBlockedDates) {
            return back()->withInput()->withErrors([
                'start_date' => 'Some of these dates are unavailable.'
            ]);
        }

        $subtotal = $pricing['subtotal'];
        $cleaningFee = (float) ($flat->cleaning_fee ?? 0);
        $discount = 0;

        $total = round($subtotal + $cleaningFee - $discount, 2);
        $deposit = round($total * 0.30, 2);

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

    // ========================================
    // Client: My Bookings
    // ========================================

    public function myBookings()
    {
        abort_unless(auth()->user()->hasRole('client'), 403);

        $bookings = Booking::with([
            'flat.neighborhood',
            'flat.photos',
            'payments',
            'review',
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('bookings.index', compact('bookings'));
    }

    // ========================================
    // Client: Cancel Booking
    // ========================================

    public function cancel(Booking $booking)
    {
        abort_unless(auth()->user()->hasRole('client'), 403);

        abort_unless(
            (int) $booking->user_id === (int) auth()->id(),
            403
        );

        if (!in_array($booking->status, ['pending', 'confirmed'])) {
            return back()->withErrors([
                'booking' => 'This reservation can no longer be cancelled.',
            ]);
        }

        if (\Carbon\Carbon::parse($booking->start_date)->isBefore(today())) {
            return back()->withErrors([
                'booking' => 'You cannot cancel a reservation after check-in.',
            ]);
        }

        $booking->update([
            'status' => 'cancelled',
        ]);

        return redirect()
            ->route('client.bookings.index')
            ->with('success', 'Your reservation has been cancelled successfully!');
    }

    // ========================================
    // Client: Submit Review
    // ========================================

    public function storeReview(Request $request, Booking $booking)
    {
        abort_unless(auth()->user()->hasRole('client'), 403);

        abort_unless(
            (int) $booking->user_id === (int) auth()->id(),
            403
        );

        if ($booking->status !== 'completed') {
            return back()->withErrors([
                'review' => 'You can only review completed reservations.',
            ]);
        }

        if ($booking->review()->exists()) {
            return back()->withErrors([
                'review' => 'You have already reviewed this reservation.',
            ]);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'min:1', 'max:5'],
            'comment' => ['required', 'string', 'min:5', 'max:1000'],
        ]);

        Review::create([
            'booking_id' => $booking->id,
            'user_id' => auth()->id(),
            'rating' => $validated['rating'],
            'comment' => $validated['comment'],
        ]);

        return redirect()
            ->route('client.bookings.index')
            ->with('success', 'Your review has been submitted successfully!');
    }

    // ========================================
    // Calculate Booking Price
    // Including Seasonal Pricing
    // ========================================

    private function calculateBookingPrice(
        Flat $flat,
        string $startDate,
        string $endDate
    ): array {

        $start = Carbon::parse($startDate)->startOfDay();
        $end = Carbon::parse($endDate)->startOfDay();

        $nights = $start->diffInDays($end);
        $lastNight = $end->copy()->subDay();

        $pricePeriods = $flat->pricePeriods()
            ->whereDate('start_date', '<=', $lastNight->toDateString())
            ->whereDate('end_date', '>=', $start->toDateString())
            ->orderBy('start_date')
            ->get();

        $basePrice = (float) $flat->price_per_night;

        $subtotal = 0;
        $dailyPrices = [];
        $seasonalPricingApplied = false;

        for ($i = 0; $i < $nights; $i++) {
            $currentDate = $start->copy()->addDays($i);
            $date = $currentDate->toDateString();

            $pricePeriod = $pricePeriods->first(function ($period) use ($date) {
                $periodStart = Carbon::parse($period->start_date)->toDateString();
                $periodEnd = Carbon::parse($period->end_date)->toDateString();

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

    // ========================================
    // Owner: Reservations
    // ========================================

    public function ownerReservations()
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);

        $bookings = Booking::with([
            'user',
            'flat',
            'payments'
        ])
            ->whereHas('flat', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->latest()
            ->get();

        return view('owner.bookings.index', compact('bookings'));
    }

    // ========================================
    // Owner: Update Reservation Status
    // ========================================

    public function updateStatus(Request $request, Booking $booking)
    {
        abort_unless(auth()->user()->hasRole('owner'), 403);

        abort_unless(
            (int) $booking->flat->user_id === (int) auth()->id(),
            403
        );

        $validated = $request->validate([
            'status' => ['required', 'in:confirmed,refused'],
        ]);

        if ($booking->status !== 'pending') {
            return back()->withErrors([
                'status' => 'Only pending reservations can be accepted or refused.',
            ]);
        }

        if ($validated['status'] === 'confirmed') {
            $hasConflict = Booking::where('flat_id', $booking->flat_id)
                ->where('id', '!=', $booking->id)
                ->where('status', 'confirmed')
                ->where('start_date', '<', $booking->end_date)
                ->where('end_date', '>', $booking->start_date)
                ->exists();

            if ($hasConflict) {
                return back()->withErrors([
                    'status' => 'Another confirmed reservation conflicts with these dates.',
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
