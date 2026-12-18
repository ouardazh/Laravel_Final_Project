<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\ApartmentSearchController;

Route::get('/apartments/search', [ApartmentSearchController::class, 'search']);