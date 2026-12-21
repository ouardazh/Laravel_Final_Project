<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Client's bookings
        $bookings = Booking::with(['flat.photos', 'payments'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        // Next confirmed stay
        $nextStay = Booking::with(['flat.photos'])
            ->where('user_id', $user->id)
            ->where('status', 'confirmed')
            ->whereDate('start_date', '>=', today())
            ->orderBy('start_date')
            ->first();

        // Client's favorite apartments
        $favorites = $user->favorites()
            ->with(['photos', 'neighborhood'])
            ->get();

        // Countdown to next stay
        $daysUntilNextStay = $nextStay
            ? (int) today()->diffInDays($nextStay->start_date, false)
            : null;

        return view('client.dashboard', compact(
            'bookings',
            'nextStay',
            'favorites',
            'daysUntilNextStay'
        ));
    }
}
