<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class OwnerController extends Controller
{
    /**
     * Display all owners.
     */
    public function index(Request $request)
    {
        $status = $request->query('status');

        $owners = User::role('owner')
            ->when($status === 'pending', function ($query) {
                $query->where('is_approved', false);
            })
            ->when($status === 'approved', function ($query) {
                $query->where('is_approved', true);
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        $totalOwners = User::role('owner')->count();

        $pendingOwners = User::role('owner')
            ->where('is_approved', false)
            ->count();

        $approvedOwners = User::role('owner')
            ->where('is_approved', true)
            ->count();

        return view('admin.owners.index', compact(
            'owners',
            'totalOwners',
            'pendingOwners',
            'approvedOwners',
            'status'
        ));
    }

    /**
     * Approve an owner.
     */
    public function approve(User $owner)
    {
        abort_unless($owner->hasRole('owner'), 404);

        $owner->update([
            'is_approved' => true,
        ]);

        return redirect()
            ->route('admin.owners.index')
            ->with('success', 'Owner approved successfully.');
    }

    /**
     * Reject an owner.
     */
    public function reject(User $owner)
    {
        abort_unless($owner->hasRole('owner'), 404);

        $owner->update([
            'is_approved' => false,
        ]);

        return redirect()
            ->route('admin.owners.index')
            ->with('success', 'Owner approval has been rejected.');
    }
}
