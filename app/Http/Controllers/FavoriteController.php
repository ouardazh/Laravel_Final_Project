<?php

namespace App\Http\Controllers;

use App\Models\Flat;
use Illuminate\Http\Request;

class FavoriteController extends Controller
{
    /**
     * Display the authenticated user's favorite flats.
     */
    public function index()
    {
        abort_unless(auth()->user()->hasRole('client'), 403);

        $favorites = auth()->user()
            ->favorites()
            ->with(['neighborhood', 'photos'])
            ->latest()
            ->paginate(9);

        return view('client.favorites.index', compact('favorites'));
    }

    /**
     * Add a flat to favorites.
     */
    public function store(Flat $flat)
    {
        abort_unless(auth()->user()->hasRole('client'), 403);

        if (!$flat->is_published) {
            return back()->with('error', 'This apartment is not available.');
        }

        auth()->user()->favorites()->syncWithoutDetaching([$flat->id]);

        return back()->with('success', 'Apartment added to your favorites.');
    }

    /**
     * Remove a flat from favorites.
     */
    public function destroy(Flat $flat)
    {
        abort_unless(auth()->user()->hasRole('client'), 403);

        auth()->user()->favorites()->detach($flat->id);

        return back()->with('success', 'Apartment removed from your favorites.');
    }
}
