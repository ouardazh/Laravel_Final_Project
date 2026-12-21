
<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use App\Models\Booking;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

// Automatically update booking statuses
Schedule::call(function () {

    // Refuse pending bookings after 48 hours
    Booking::where('status', 'pending')
        ->where('created_at', '<=', now()->subHours(48))
        ->update([
            'status' => 'refused',
        ]);

    // Complete bookings after checkout date has passed
    Booking::where('status', 'confirmed')
        ->whereDate('end_date', '<', today())
        ->update([
            'status' => 'completed',
        ]);

})->everyMinute();
