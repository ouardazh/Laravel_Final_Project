<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Flat;
use App\Models\Photo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FlatController extends Controller
{
    public function index(Request $request)
    {
        $query = Flat::with(['user', 'neighborhood', 'photos']);

        if ($request->status === 'pending') {
            $query->where('is_published', false);
        } elseif ($request->status === 'published') {
            $query->where('is_published', true);
        }

        $apartments = $query->latest()
            ->paginate(10)
            ->withQueryString();

        $totalFlats = Flat::count();
        $pendingFlats = Flat::where('is_published', false)->count();
        $publishedFlats = Flat::where('is_published', true)->count();

        $status = $request->status;

        return view('admin.flats.index', compact(
            'apartments',
            'totalFlats',
            'pendingFlats',
            'publishedFlats',
            'status'
        ));
    }

    public function publish(Flat $flat)
    {
        $flat->update(['is_published' => true]);

        return back()->with('success', 'Apartment approved and published successfully.');
    }

    public function unpublish(Flat $flat)
    {
        $flat->update(['is_published' => false]);

        return back()->with('success', 'Apartment unpublished successfully.');
    }

    public function destroy(Flat $flat)
    {
        // Protect booking and payment history.
        if ($flat->bookings()->exists()) {
            return back()->withErrors([
                'delete' => 'This apartment cannot be deleted because it has reservations.',
            ]);
        }

        // Remove related pivot records.
        $flat->amenities()->detach();
        $flat->favoritedByUsers()->detach();

        // Remove related availability and pricing records.
        $flat->blockedDates()->delete();
        $flat->pricePeriods()->delete();

        // Delete photo records and remove unused physical files.
        foreach ($flat->photos as $photo) {
            $path = $photo->path;

            $photo->delete();

            // Some demo photos may be shared by multiple apartments.
            if (!Photo::where('path', $path)->exists()) {
                Storage::disk('public')->delete($path);
            }
        }

        $flat->delete();

        return redirect()
            ->route('admin.flats.index')
            ->with('success', 'Apartment deleted successfully.');
    }
}
