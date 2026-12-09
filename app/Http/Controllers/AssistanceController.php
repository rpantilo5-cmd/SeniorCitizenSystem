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

    public function store(Request $request)
    {
        // 1. Basic Validation
        $request->validate([
            'senior_id'    => 'required|exists:seniors,id',
            'request_type' => 'required|string|max:255',
            'details'      => 'nullable|string',
        ], [
            'senior_id.required'    => 'Please select a senior citizen.',
            'request_type.required' => 'Please select a request type.',
        ]);

        // 2. Prevent Duplicate Pending Request for the Same Senior and Request Type
        $exists = AssistanceRequest::where('senior_id', $request->senior_id)
            ->where('request_type', $request->request_type)
            ->where('status', 'Pending')
            ->exists();

        if ($exists) {
            return redirect()->back()
                ->withInput()
                ->withErrors(['duplicate' => 'Warning: This senior citizen ALREADY has a pending request for (' . $request->request_type . ')! Duplicate request prevented.']);
        }

        // 3. Save if valid
        AssistanceRequest::create([
            'senior_id'    => $request->senior_id,
            'request_type' => $request->request_type,
            'details'      => $request->details,
            'status'       => 'Pending',
        ]);

        return redirect()->route('assistance.index')->with('success', 'Assistance Request submitted successfully!');
    }
}
