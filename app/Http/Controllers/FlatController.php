<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use App\Models\Neighborhood;
use Illuminate\Http\Request;

class FlatController extends Controller
{
    public function index(Request $request)
    {
        $apartments = Flat::with(['neighborhood', 'photos'])
            ->where('is_published', true)
            ->when($request->location, function ($query, $location) {
                $query->whereHas('neighborhood', function ($q) use ($location) {
                    $q->where('name', 'like', "%{$location}%");
                });
            })
            ->when($request->guests, function ($query, $guests) {
                $query->where('max_guests', '>=', $guests);
            })
            ->when($request->max_price, function ($query, $price) {
                $query->where('price_per_night', '<=', $price);
            })
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $neighborhoods = Neighborhood::all();

        return view('flats.index', compact('apartments', 'neighborhoods'));
    }
}