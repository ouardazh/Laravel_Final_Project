
<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\ApartmentController;
use App\Http\Controllers\FlatController;
use App\Http\Controllers\BookingController;
use App\Models\Flat;
use App\Models\Neighborhood;
use App\Models\Booking;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Owner\PaymentController;
use App\Http\Controllers\Owner\DashboardController;


// ========================================
// Home Page
// ========================================

Route::get('/', function () {

    $apartments = Flat::with(['neighborhood', 'photos'])
        ->where('is_published', true)
        ->latest()
        ->take(6)
        ->get();

    $neighborhoods = Neighborhood::latest()
        ->take(6)
        ->get();

    return view('welcome', compact('apartments', 'neighborhoods'));

});


// ========================================
// Apartments
// ========================================

Route::get('/flats', [FlatController::class, 'index'])
    ->name('flats.index');

Route::get('/flats/{flat}', [FlatController::class, 'show'])
    ->name('flats.show');


// ========================================
// Check Apartment Availability
// Guest + Client
// ========================================

Route::get('/flats/{flat}/availability', [BookingController::class, 'checkAvailability'])
    ->name('bookings.availability');


// ========================================
// Booking Authentication Page
// Guest
// ========================================

Route::get('/booking-auth', function () {
    return view('auth.booking-auth');
})->name('booking.auth');


// ========================================
// Authenticated Routes
// ========================================

Route::middleware('auth')->group(function () {

    // Dashboard
    Route::get('/dashboard', function () {

        $bookings = Booking::with([
            'flat.neighborhood',
            'flat.photos'
        ])
            ->where('user_id', auth()->id())
            ->latest()
            ->get();

        return view('dashboard', compact('bookings'));

    })->middleware('verified')->name('dashboard');


    // Profile
    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');


    // Create Booking
    Route::post('/flats/{flat}/book', [BookingController::class, 'store'])
        ->name('bookings.store');


    // ========================================
    // Owner Routes
    // ========================================

    Route::middleware('role:owner')->group(function () {

        // Owner Apartments
        Route::get('/owner/neighborhoods', [ApartmentController::class, 'neighborhoods']);

        Route::post('/owner/apartments', [ApartmentController::class, 'store']);

        // Create Apartment
        Route::get('/owner/apartments/create', function () {
            return view('owner');
        })->name('owner.apartments.create');


        // Owner Reservations
        Route::get('/owner/bookings', [BookingController::class, 'ownerReservations'])
            ->name('owner.bookings.index');

        Route::patch('/owner/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
            ->name('owner.bookings.updateStatus');


        Route::post('/owner/bookings/{booking}/payments', [PaymentController::class, 'store'])
        ->name('owner.bookings.payments.store');

        Route::get('/owner/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');

    });

});


require __DIR__.'/auth.php';
