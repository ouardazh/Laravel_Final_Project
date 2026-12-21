<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Neighborhood;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class NeighborhoodController extends Controller
{
    // Display all neighborhoods
    public function index()
    {
        $neighborhoods = Neighborhood::withCount('flats')
            ->latest()
            ->paginate(10);

        return view('admin.neighborhoods.index', compact('neighborhoods'));
    }

    // Store a new neighborhood
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:neighborhoods,name'],
            'description' => ['nullable', 'string', 'max:2000'],
            'beach_distance_km' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('photo')) {
            $validated['photo'] = $request->file('photo')->store('neighborhoods', 'public');
        }

        Neighborhood::create($validated);

        return redirect()
            ->route('admin.neighborhoods.index')
            ->with('success', 'Neighborhood created successfully.');
    }

    // Update a neighborhood
    public function update(Request $request, Neighborhood $neighborhood)
    {
        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                Rule::unique('neighborhoods', 'name')->ignore($neighborhood->id),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'beach_distance_km' => ['nullable', 'numeric', 'min:0', 'max:1000'],
            'photo' => ['nullable', 'image', 'max:5120'],
        ]);

        if ($request->hasFile('photo')) {
            if ($neighborhood->photo) {
                Storage::disk('public')->delete($neighborhood->photo);
            }

            $validated['photo'] = $request->file('photo')->store('neighborhoods', 'public');
        }

        $neighborhood->update($validated);

        return redirect()
            ->route('admin.neighborhoods.index')
            ->with('success', 'Neighborhood updated successfully.');
    }

    // Delete a neighborhood
    public function destroy(Neighborhood $neighborhood)
    {
        if ($neighborhood->flats()->exists()) {
            return redirect()
                ->route('admin.neighborhoods.index')
                ->with('error', 'You cannot delete a neighborhood that has apartments.');
        }

        if ($neighborhood->photo) {
            Storage::disk('public')->delete($neighborhood->photo);
        }

        $neighborhood->delete();

        return redirect()
            ->route('admin.neighborhoods.index')
            ->with('success', 'Neighborhood deleted successfully.');
    }
}
