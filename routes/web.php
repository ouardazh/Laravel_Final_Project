<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApartmentController;
use App\Models\Flat;
use App\Models\Neighborhood;
use App\Http\Controllers\FlatController;
use App\Http\Controllers\BookingController;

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

Route::get('/flats', [FlatController::class, 'index'])->name('flats.index');
Route::get('/flats/{flat}', [FlatController::class, 'show'])
    ->name('flats.show');
Route::post('/flats/{flat}/book', [BookingController::class, 'store'])
    ->name('bookings.store');


    


    

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::get('/owner/neighborhoods', [ApartmentController::class, 'neighborhoods']);

    Route::post('/owner/apartments', [ApartmentController::class, 'store']);
});


Route::get('/owner/apartments/create', function () {
    abort_unless(auth()->user()->hasRole('owner'), 403);

    return view('owner');
})->middleware('auth')->name('owner.apartments.create');


require __DIR__.'/auth.php';
