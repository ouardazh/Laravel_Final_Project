<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Api\ApartmentController;
use App\Http\Controllers\FlatController;
use App\Http\Controllers\BookingController;

use App\Http\Controllers\Owner\PaymentController;
use App\Http\Controllers\Owner\DashboardController;
use App\Http\Controllers\Owner\BlockedDateController;
use App\Http\Controllers\Owner\PricePeriodController;
use App\Http\Controllers\Owner\ReviewController;

use App\Http\Controllers\Client\DashboardController as ClientDashboardController;

use App\Http\Controllers\Admin\DashboardController as AdminDashboardController;
use App\Http\Controllers\Admin\OwnerController;
use App\Http\Controllers\Admin\NeighborhoodController;
use App\Http\Controllers\Admin\AmenityController;
use App\Http\Controllers\Admin\BookingController as AdminBookingController;
use App\Http\Controllers\Admin\FlatController as AdminFlatController;
use App\Http\Controllers\FavoriteController;
use App\Models\Flat;
use App\Models\Neighborhood;

use Illuminate\Support\Facades\Route;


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
// ========================================

Route::get('/flats/{flat}/availability', [BookingController::class, 'checkAvailability'])
    ->name('bookings.availability');


// ========================================
// Booking Authentication Page
// ========================================

Route::get('/booking-auth', function () {
    return view('auth.booking-auth');
})->name('booking.auth');


// ========================================
// Authenticated Routes
// ========================================

Route::middleware('auth')->group(function () {

    // Role-based Dashboard Redirect
    Route::get('/dashboard', function () {

        $user = auth()->user();

        if ($user->hasRole('admin')) {
            return redirect()->route('admin.dashboard');
        }

        if ($user->hasRole('owner')) {
            return redirect()->route('owner.dashboard');
        }

        if ($user->hasRole('client')) {
            return redirect()->route('client.dashboard');
        }

        abort(403);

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
    // Client Routes
    // ========================================

    Route::middleware('role:client')->group(function () {

        Route::get('/client/dashboard', [ClientDashboardController::class, 'index'])
            ->name('client.dashboard');

        Route::get('/my-bookings', [BookingController::class, 'myBookings'])
            ->name('client.bookings.index');

        Route::patch('/my-bookings/{booking}/cancel', [BookingController::class, 'cancel'])
            ->name('client.bookings.cancel');

        Route::post('/my-bookings/{booking}/reviews', [BookingController::class, 'storeReview'])
            ->name('client.bookings.reviews.store');



        // Favorites
        Route::get('/favorites', [FavoriteController::class, 'index'])
           ->name('client.favorites.index');

        Route::post('/favorites/{flat}', [FavoriteController::class, 'store'])
           ->name('client.favorites.store');

        Route::delete('/favorites/{flat}', [FavoriteController::class, 'destroy'])
           ->name('client.favorites.destroy');
    });


    // ========================================
    // Owner Routes
    // ========================================

    Route::middleware('role:owner')->group(function () {

        Route::get('/owner/neighborhoods', [ApartmentController::class, 'neighborhoods']);

        Route::get('/owner/apartments', [ApartmentController::class, 'index'])
            ->name('owner.apartments.index');

        Route::post('/owner/apartments', [ApartmentController::class, 'store'])
            ->name('owner.apartments.store');

        Route::get('/owner/apartments/create', function () {
            $neighborhoods = Neighborhood::orderBy('name')->get();

            return view('owner.apartments.create', compact('neighborhoods'));
        })->name('owner.apartments.create');

        Route::get('/owner/apartments/{flat}/edit', [ApartmentController::class, 'edit'])
            ->name('owner.apartments.edit');

        Route::put('/owner/apartments/{flat}', [ApartmentController::class, 'update'])
            ->name('owner.apartments.update');

        Route::delete('/owner/apartments/{flat}', [ApartmentController::class, 'destroy'])
            ->name('owner.apartments.destroy');


        // Owner Reservations
        Route::get('/owner/bookings', [BookingController::class, 'ownerReservations'])
            ->name('owner.bookings.index');

        Route::patch('/owner/bookings/{booking}/status', [BookingController::class, 'updateStatus'])
            ->name('owner.bookings.updateStatus');


        // Owner Payments
        Route::post('/owner/bookings/{booking}/payments', [PaymentController::class, 'store'])
            ->name('owner.bookings.payments.store');


        // Owner Dashboard
        Route::get('/owner/dashboard', [DashboardController::class, 'index'])
            ->name('owner.dashboard');


        // Manage Apartment Availability
        Route::get('/owner/apartments/{flat}/availability', [BlockedDateController::class, 'index'])
            ->name('owner.apartments.availability');

        Route::post('/owner/apartments/{flat}/blocked-dates', [BlockedDateController::class, 'store'])
            ->name('owner.apartments.blocked-dates.store');

        Route::delete('/owner/blocked-dates/{blockedDate}', [BlockedDateController::class, 'destroy'])
            ->name('owner.blocked-dates.destroy');


        // Manage Seasonal Pricing
        Route::get('/owner/apartments/{flat}/pricing', [PricePeriodController::class, 'index'])
            ->name('owner.apartments.pricing');

        Route::post('/owner/apartments/{flat}/pricing', [PricePeriodController::class, 'store'])
            ->name('owner.apartments.pricing.store');

        Route::put('/owner/apartments/{flat}/pricing/{pricePeriod}', [PricePeriodController::class, 'update'])
            ->name('owner.apartments.pricing.update');

        Route::delete('/owner/apartments/{flat}/pricing/{pricePeriod}', [PricePeriodController::class, 'destroy'])
            ->name('owner.apartments.pricing.destroy');


        // Owner Reviews
        Route::get('/owner/reviews', [ReviewController::class, 'index'])
            ->name('owner.reviews.index');

        Route::put('/owner/reviews/{review}/reply', [ReviewController::class, 'reply'])
            ->name('owner.reviews.reply');
    });
});


// ========================================
// Admin Routes
// ========================================

Route::middleware(['auth', 'role:admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        // Admin Dashboard
        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        // Manage Owners
        Route::get('/owners', [OwnerController::class, 'index'])
            ->name('owners.index');

        Route::patch('/owners/{owner}/approve', [OwnerController::class, 'approve'])
            ->name('owners.approve');

        Route::patch('/owners/{owner}/reject', [OwnerController::class, 'reject'])
            ->name('owners.reject');


        // Manage Neighborhoods
        Route::get('/neighborhoods', [NeighborhoodController::class, 'index'])
            ->name('neighborhoods.index');

        Route::post('/neighborhoods', [NeighborhoodController::class, 'store'])
            ->name('neighborhoods.store');

        Route::put('/neighborhoods/{neighborhood}', [NeighborhoodController::class, 'update'])
            ->name('neighborhoods.update');

        Route::delete('/neighborhoods/{neighborhood}', [NeighborhoodController::class, 'destroy'])
            ->name('neighborhoods.destroy');


        // Manage Amenities
        Route::get('/amenities', [AmenityController::class, 'index'])
            ->name('amenities.index');

        Route::post('/amenities', [AmenityController::class, 'store'])
            ->name('amenities.store');

        Route::put('/amenities/{amenity}', [AmenityController::class, 'update'])
            ->name('amenities.update');

        Route::delete('/amenities/{amenity}', [AmenityController::class, 'destroy'])
            ->name('amenities.destroy');


        // Manage Bookings
        Route::get('/bookings', [AdminBookingController::class, 'index'])
            ->name('bookings.index');





        // Manage Flats
        Route::get('/flats', [AdminFlatController::class, 'index'])
           ->name('flats.index');

        Route::patch('/flats/{flat}/publish', [AdminFlatController::class, 'publish'])
           ->name('flats.publish');

        Route::patch('/flats/{flat}/unpublish', [AdminFlatController::class, 'unpublish'])
           ->name('flats.unpublish');

        Route::delete('/flats/{flat}', [AdminFlatController::class, 'destroy'])
           ->name('flats.destroy');
    });


require __DIR__.'/auth.php';
