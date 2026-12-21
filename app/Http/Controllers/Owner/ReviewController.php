<?php

namespace App\Http\Controllers\Owner;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    // Display reviews for the owner's apartments
    public function index()
    {
        $reviews = Review::with([
            'user',
            'booking.flat',
        ])
        ->whereHas('booking.flat', function ($query) {
            $query->where('user_id', auth()->id());
        })
        ->latest()
        ->paginate(10);

        return view('owner.reviews.index', compact('reviews'));
    }

    // Add or update an owner reply
    public function reply(Request $request, Review $review)
    {
        $review = Review::whereKey($review->id)
            ->whereHas('booking.flat', function ($query) {
                $query->where('user_id', auth()->id());
            })
            ->firstOrFail();

        $validated = $request->validate([
            'owner_reply' => [
                'required',
                'string',
                'min:2',
                'max:1000',
            ],
        ]);

        $review->update([
            'owner_reply' => $validated['owner_reply'],
        ]);

        return redirect()
            ->route('owner.reviews.index')
            ->with('success', 'Your reply has been saved successfully.');
    }
}