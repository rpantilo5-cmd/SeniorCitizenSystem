<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\Senior;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AssistanceController extends Controller
{
    public function storeResident(Request $request): RedirectResponse
    {
        $resident = $request->user();

        if ($resident->role !== 'resident' || $resident->senior_link_status !== 'verified' || ! $resident->senior_id) {
            return back()->withErrors(['request_type' => 'Your resident account must be verified before submitting an assistance request.']);
        }

        $validated = $request->validate([
            'request_type' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        $duplicate = AssistanceRequest::where('user_id', $resident->id)
            ->where('request_type', $validated['request_type'])
            ->where('status', 'Pending')
            ->exists();

        if ($duplicate) {
            return back()->withErrors(['request_type' => 'You already have a pending request for this type.']);
        }

        AssistanceRequest::create([
            'user_id' => $resident->id,
            'senior_id' => $resident->senior_id,
            'request_type' => $validated['request_type'],
            'details' => $validated['details'] ?? null,
            'status' => 'Pending',
        ]);

        return redirect()->route('resident.dashboard')->with('assistance_sent', true);
    }

    public function index()
    {
        $requests = AssistanceRequest::with('senior')->latest()->get();
        $seniors = Senior::orderBy('last_name')->get();

        return view('assistance.index', compact('requests', 'seniors'));
    }

    public function update(Request $request, AssistanceRequest $assistance): RedirectResponse
    {
        $validated = $request->validate([
            'senior_id' => ['required', 'exists:seniors,id'],
            'request_type' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:2000'],
        ]);

        $assistance->update($validated);

        return redirect()->route('assistance.index')->with('success', 'Assistance Request updated successfully!');
    }

    public function approve(AssistanceRequest $assistance): RedirectResponse
    {
        $assistance->update(['status' => 'Approved']);

        return redirect()->route('assistance.index')->with('success', 'Assistance Request approved successfully!');
    }

    public function reject(AssistanceRequest $assistance): RedirectResponse
    {
        $assistance->update(['status' => 'Rejected']);

        return redirect()->route('assistance.index')->with('success', 'Assistance Request rejected successfully!');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'senior_id' => 'required|exists:seniors,id',
            'request_type' => 'required|string|max:255',
            'details' => 'nullable|string',
        ], [
            'senior_id.required' => 'Please select a senior citizen.',
            'request_type.required' => 'Please select a request type.',
        ]);

        $exists = AssistanceRequest::where('senior_id', $validated['senior_id'])
            ->where('request_type', $validated['request_type'])
            ->where('status', 'Pending')
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => 'Warning: This senior citizen ALREADY has a pending request for (' . $validated['request_type'] . ')! Duplicate request prevented.']);
        }

        AssistanceRequest::create([
            'senior_id' => $validated['senior_id'],
            'request_type' => $validated['request_type'],
            'details' => $validated['details'] ?? null,
            'status'       => 'Pending',
        ]);

        return redirect()->route('assistance.index')->with('success', 'Assistance Request submitted successfully!');
    }
}
