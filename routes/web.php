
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
use App\Http\Controllers\Owner\BlockedDateController;
use App\Http\Controllers\Owner\PricePeriodController;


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

        Route::get('/owner/apartments', [ApartmentController::class, 'index'])
        ->name('owner.apartments.index');

        Route::post('/owner/apartments', [ApartmentController::class, 'store'])
        ->name('owner.apartments.store');

        // Create Apartment
        Route::get('/owner/apartments/create', function () {
        $neighborhoods = Neighborhood::orderBy('name')->get();
        return view('owner.apartments.create', compact('neighborhoods'));
        })->name('owner.apartments.create');



        // Edit Apartment
       Route::get('/owner/apartments/{flat}/edit', [ApartmentController::class, 'edit'])
      ->name('owner.apartments.edit');

       // Update Apartment
      Route::put('/owner/apartments/{flat}', [ApartmentController::class, 'update'])
      ->name('owner.apartments.update');

       // Delete Apartment
       Route::delete('/owner/apartments/{flat}', [ApartmentController::class, 'destroy'])
      ->name('owner.apartments.destroy');


        // Owner Reservations
        Route::get('/owner/bookings', [BookingController::class, 'ownerReservations'])
            ->name('owner.bookings.index');

        Route::patch('/owner/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
            ->name('owner.bookings.updateStatus');


        Route::post('/owner/bookings/{booking}/payments', [PaymentController::class, 'store'])
        ->name('owner.bookings.payments.store');

        Route::get('/owner/dashboard', [DashboardController::class, 'index'])
        ->name('owner.dashboard');



        // Manage Apartment Availability
    Route::get('/owner/apartments/{flat}/availability',
    [BlockedDateController::class, 'index'])
    ->name('owner.apartments.availability');

     Route::post('/owner/apartments/{flat}/blocked-dates',
    [BlockedDateController::class, 'store'])
    ->name('owner.apartments.blocked-dates.store');

    Route::delete('/owner/blocked-dates/{blockedDate}',
    [BlockedDateController::class, 'destroy'])
    ->name('owner.blocked-dates.destroy');



    // Manage Seasonal Pricing

    Route::get('/owner/apartments/{flat}/pricing',
    [PricePeriodController::class, 'index'])
    ->name('owner.apartments.pricing');

    Route::post('/owner/apartments/{flat}/pricing',
    [PricePeriodController::class, 'store'])
    ->name('owner.apartments.pricing.store');

    Route::put('/owner/apartments/{flat}/pricing/{pricePeriod}',
    [PricePeriodController::class, 'update'])
    ->name('owner.apartments.pricing.update');

    Route::delete('/owner/apartments/{flat}/pricing/{pricePeriod}',
    [PricePeriodController::class, 'destroy'])
    ->name('owner.apartments.pricing.destroy');

    });

});


require __DIR__.'/auth.php';
