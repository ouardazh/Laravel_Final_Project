<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Review;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $ownerId = Auth::id();

        // Get all bookings belonging to this owner's apartments
        $bookings = Booking::with(['flat', 'payments'])
            ->whereHas('flat', function ($query) use ($ownerId) {
                $query->where('user_id', $ownerId);
            })
            ->get();

        // Current month dates
        $today = Carbon::today();
        $monthStart = Carbon::now()->startOfMonth();
        $monthEnd = Carbon::now()->endOfMonth();

        // Pending requests
        $pendingRequests = $bookings
            ->where('status', 'pending')
            ->count();

        // Upcoming arrivals
        $upcomingArrivals = $bookings
            ->where('status', 'confirmed')
            ->filter(function ($booking) use ($today) {
                return Carbon::parse($booking->start_date)->gte($today);
            })
            ->sortBy('start_date');

        // Confirmed and completed bookings
        $validBookings = $bookings->whereIn('status', [
            'confirmed',
            'completed',
        ]);

        // Calculate occupancy rate
        $bookedNights = 0;

        foreach ($validBookings as $booking) {
            $start = Carbon::parse($booking->start_date);
            $end = Carbon::parse($booking->end_date);

            // Calculate overlap with current month
            $overlapStart = $start->greaterThan($monthStart)
                ? $start
                : $monthStart->copy();

            $overlapEnd = $end->lessThan($monthEnd->copy()->addDay())
                ? $end
                : $monthEnd->copy()->addDay();

            if ($overlapStart->lt($overlapEnd)) {
                $bookedNights += $overlapStart->diffInDays($overlapEnd);
            }
        }

        $numberOfFlats = $bookings
            ->pluck('flat_id')
            ->unique()
            ->count();

        $availableNights = $numberOfFlats * $monthStart->daysInMonth;

        $occupancyRate = $availableNights > 0
            ? round(($bookedNights / $availableNights) * 100, 2)
            : 0;

        // Revenue this month (bookings starting this month)
        $revenueThisMonth = $validBookings
            ->filter(function ($booking) use ($monthStart, $monthEnd) {
                $date = Carbon::parse($booking->start_date);

                return $date->between(
                    $monthStart->copy()->startOfDay(),
                    $monthEnd->copy()->startOfDay()
                );
            })
            ->sum('total');

        // Total money received
        $moneyReceived = $validBookings->sum(function ($booking) {
            return $booking->payments->sum('amount');
        });

        // Total money still to receive
        $moneyRemaining = $validBookings->sum(function ($booking) {
            $paid = $booking->payments->sum('amount');

            return max(0, (float) $booking->total - $paid);
        });

        // Average rating of this owner's apartments
        $averageRating = Review::whereHas('booking.flat', function ($query) use ($ownerId) {
            $query->where('user_id', $ownerId);
        })->avg('rating');

        return view('owner.dashboard', compact(
            'pendingRequests',
            'upcomingArrivals',
            'occupancyRate',
            'bookedNights',
            'availableNights',
            'revenueThisMonth',
            'moneyReceived',
            'moneyRemaining',
            'averageRating'
        ));
    }
}