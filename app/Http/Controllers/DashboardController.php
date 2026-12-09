<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\BenefitRelease;
use App\Models\Senior;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()?->role === 'resident') {
            return redirect()->route('resident.dashboard');
        }

        $seniors = Senior::latest()->get();
        $totalSeniors = $seniors->count();
        $pendingRequests = AssistanceRequest::where('status', 'Pending')->count();
        $benefitsDistributed = BenefitRelease::count();

        return view('dashboard', compact(
            'seniors',
            'totalSeniors',
            'pendingRequests',
            'benefitsDistributed'
        ));
    }

    public function resident(Request $request): View|RedirectResponse
    {
        if ($request->user()?->role !== 'resident') {
            return redirect()->route('dashboard');
        }

        $resident = User::with('senior')->findOrFail($request->user()->getAuthIdentifier());
        $benefitReleases = $resident->senior_id
            ? BenefitRelease::with('senior')->where('senior_id', $resident->senior_id)->latest('release_date')->get()
            : collect();

        return view('resident.dashboard', compact('resident', 'benefitReleases'));
    }
}
