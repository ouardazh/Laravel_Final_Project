<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;

class BookingController extends Controller
{
    public function index(Request $request)
    {
        $statuses = [
            'pending',
            'confirmed',
            'completed',
            'rejected',
        ];

        $status = $request->query('status');
        $search = $request->query('search');

        $bookings = Booking::with([
            'user',
            'flat.user',
            'payments',
        ])
            ->when(
                in_array($status, $statuses),
                fn ($query) => $query->where('status', $status)
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($q) use ($search) {

                    $q->whereHas('user', function ($userQuery) use ($search) {
                        $userQuery->where('name', 'like', "%{$search}%")
                            ->orWhere('email', 'like', "%{$search}%");
                    })

                    ->orWhereHas('flat', function ($flatQuery) use ($search) {
                        $flatQuery->where('title', 'like', "%{$search}%")
                            ->orWhereHas('user', function ($ownerQuery) use ($search) {
                                $ownerQuery->where('name', 'like', "%{$search}%");
                            });
                    });

                });
            })
            ->latest()
            ->paginate(15)
            ->withQueryString();

        $totalBookings = Booking::count();

        $pendingBookings = Booking::where('status', 'pending')->count();

        $confirmedBookings = Booking::where('status', 'confirmed')->count();

        $completedBookings = Booking::where('status', 'completed')->count();

        $rejectedBookings = Booking::where('status', 'rejected')->count();

        $eligibleBookingValue = Booking::whereIn('status', [
            'confirmed',
            'completed',
        ])->sum('total');

        $commissionRate = 0.08;

        $totalCommission = $eligibleBookingValue * $commissionRate;

        $totalPaymentsRecorded = Payment::sum('amount');

        return view('admin.bookings.index', compact(
            'bookings',
            'statuses',
            'status',
            'search',
            'totalBookings',
            'pendingBookings',
            'confirmedBookings',
            'completedBookings',
            'rejectedBookings',
            'eligibleBookingValue',
            'commissionRate',
            'totalCommission',
            'totalPaymentsRecorded'
        ));
    }
}