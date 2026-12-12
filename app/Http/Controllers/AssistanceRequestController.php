<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\Senior;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AssistanceRequestController extends Controller
{
    public function create(): View
    {
        $requests = AssistanceRequest::with('senior')->latest()->get();
        $seniors = Senior::orderBy('last_name')->get();

        return view('assistance.index', compact('requests', 'seniors'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'senior_id' => ['required', 'exists:seniors,id'],
            'request_type' => ['required', 'string', 'max:255'],
            'details' => ['nullable', 'string', 'max:2000'],
        ], [
            'senior_id.required' => 'Please select a senior citizen.',
            'request_type.required' => 'Please select a request type.',
        ]);

        $duplicate = AssistanceRequest::where('senior_id', $validated['senior_id'])
            ->where('request_type', $validated['request_type'])
            ->where('status', 'Pending')
            ->exists();

        if ($duplicate) {
            return back()
                ->withInput()
                ->withErrors([
                    'duplicate' => 'Warning: This senior citizen already has a pending request for (' .
                        $validated['request_type'] . ')! Duplicate request prevented.',
                ]);
        }

        AssistanceRequest::create([
            'senior_id' => $validated['senior_id'],
            'request_type' => $validated['request_type'],
            'details' => $validated['details'] ?? null,
            'status' => 'Pending',
        ]);

        return redirect()->route('assistance.index')
            ->with('success', 'Assistance Request submitted successfully!');
    }
}
