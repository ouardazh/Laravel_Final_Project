<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\Flat;
use App\Models\Booking;
use App\Models\Payment;

class DashboardController extends Controller
{
    public function index()
    {
        // Users Statistics
        $totalUsers = User::count();
        $totalOwners = User::role('owner')->count();
        $totalClients = User::role('client')->count();

        // Apartments Statistics
        $totalApartments = Flat::count();
        $publishedApartments = Flat::where('is_published', true)->count();

        // Bookings Statistics
        $totalBookings = Booking::count();
        $pendingBookings = Booking::where('status', 'pending')->count();
        $confirmedBookings = Booking::where('status', 'confirmed')->count();
        $completedBookings = Booking::where('status', 'completed')->count();
        $rejectedBookings = Booking::where('status', 'rejected')->count();

        // Confirmed Booking Value
        // Completed bookings were previously confirmed too.
        $totalBookingValue = Booking::whereIn('status', [
            'confirmed',
            'completed',
        ])->sum('total');

        // BackHome Commission: 8%
        $commissionRate = 0.08;
        $totalCommission = $totalBookingValue * $commissionRate;

        // Payments
        $totalPaymentsReceived = Payment::sum('amount');

        return view('admin.dashboard', compact(
            'totalUsers',
            'totalOwners',
            'totalClients',
            'totalApartments',
            'publishedApartments',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'completedBookings',
            'rejectedBookings',
            'totalBookingValue',
            'totalCommission',
            'commissionRate',
            'totalPaymentsReceived'
        ));
    }
}