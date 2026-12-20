<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class PaymentController extends Controller
{
    public function store(Request $request, Booking $booking)
    {
        // Only the owner of this apartment can record a payment.
        abort_unless(
            auth()->user()->hasRole('owner') &&
            $booking->flat->user_id === auth()->id(),
            403
        );

        $validated = $request->validate([
            'type' => ['required', 'in:deposit,balance'],
            'method' => ['required', 'in:cash,transfer,card'],
        ]);

        if (! in_array($booking->status, ['confirmed', 'completed'])) {
            return back()->withErrors([
                'payment' => 'Payments can only be recorded for confirmed bookings.',
            ]);
        }

        return DB::transaction(function () use ($booking, $validated) {
            $booking = Booking::whereKey($booking->id)
                ->lockForUpdate()
                ->firstOrFail();

            $paid = (float) $booking->payments()->sum('amount');
            $remaining = round((float) $booking->total - $paid, 2);

            if ($remaining <= 0) {
                return back()->withErrors([
                    'payment' => 'This booking is already fully paid.',
                ]);
            }

            if ($validated['type'] === 'deposit') {
                $depositPaid = (float) $booking->payments()
                    ->where('type', 'deposit')
                    ->sum('amount');

                $amount = round((float) $booking->deposit - $depositPaid, 2);

                if ($amount <= 0) {
                    return back()->withErrors([
                        'payment' => 'The deposit has already been paid.',
                    ]);
                }

                $amount = min($amount, $remaining);
            } else {
                $depositPaid = (float) $booking->payments()
                    ->where('type', 'deposit')
                    ->sum('amount');

                if ($depositPaid + 0.001 < (float) $booking->deposit) {
                    return back()->withErrors([
                        'payment' => 'Please record the full deposit before the balance.',
                    ]);
                }

                $amount = $remaining;
            }

            Payment::create([
                'booking_id' => $booking->id,
                'amount' => $amount,
                'type' => $validated['type'],
                'method' => $validated['method'],
                'paid_at' => now(),
            ]);

            return redirect()
                ->route('owner.bookings.index')
                ->with('success', 'Payment recorded successfully!');
        });
    }
}
