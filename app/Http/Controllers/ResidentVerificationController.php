<?php

namespace App\Http\Controllers;

use App\Models\Senior;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ResidentVerificationController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if (! in_array($request->user()?->role, ['admin', 'super_admin'], true)) {
            return redirect()->route('resident.dashboard');
        }

        $pendingResidents = User::where('role', 'resident')
            ->where('senior_link_status', 'pending')
            ->whereNotNull('requested_osca_id')
            ->latest('senior_link_requested_at')
            ->get();

        $approvedResidents = User::where('role', 'resident')
            ->where('senior_link_status', 'verified')
            ->latest('senior_linked_at')
            ->get();

        $rejectedResidents = User::where('role', 'resident')
            ->where('senior_link_status', 'rejected')
            ->latest('senior_link_requested_at')
            ->get();

        $seniors = Senior::orderBy('last_name')->orderBy('first_name')->get();

        return view('resident.verification', compact('pendingResidents', 'approvedResidents', 'rejectedResidents', 'seniors'));
    }

    public function requestLink(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'requested_osca_id' => ['required', 'string', 'max:255'],
            'requested_first_name' => ['required', 'string', 'max:255'],
            'requested_last_name' => ['required', 'string', 'max:255'],
            'requested_birthdate' => ['required', 'date', 'before:today'],
            'requested_contact_number' => ['nullable', 'string', 'max:30'],
            'requested_barangay' => ['required', 'string', 'max:255'],
        ]);

        $request->user()->update([
            ...$validated,
            'senior_id' => null,
            'senior_link_status' => 'pending',
            'senior_link_requested_at' => now(),
            'senior_linked_at' => null,
        ]);

        return redirect()->route('resident.dashboard')->with('verification_sent', true);
    }

    public function verify(Request $request, User $resident): RedirectResponse
    {
        $senior = Senior::where('osca_id', $resident->requested_osca_id)->first();

        if (! $senior) {
            $senior = Senior::create([
                'osca_id' => $resident->requested_osca_id,
                'first_name' => $resident->requested_first_name,
                'last_name' => $resident->requested_last_name,
                'birthdate' => $resident->requested_birthdate,
                'contact_number' => $resident->requested_contact_number,
                'barangay' => $resident->requested_barangay ?: 'Barangay Anomar',
            ]);
        }

        $alreadyLinked = User::where('senior_id', $senior->id)
            ->where('id', '!=', $resident->id)
            ->exists();

        if ($alreadyLinked) {
            return back()->withErrors(['senior_id' => 'This senior is already linked to another resident account.']);
        }

        $resident->update([
            'senior_id' => $senior->id,
            'senior_link_status' => 'verified',
            'senior_linked_at' => now(),
        ]);

        return back()->with('success', 'Resident account verified and linked successfully.');
    }

    public function reject(User $resident): RedirectResponse
    {
        $resident->update([
            'senior_id' => null,
            'senior_link_status' => 'rejected',
            'senior_linked_at' => null,
        ]);

        return back()->with('success', 'Resident verification request rejected.');
    }
}
