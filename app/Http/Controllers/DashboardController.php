<?php

namespace App\Http\Controllers;

use App\Models\AssistanceRequest;
use App\Models\BenefitRelease;
use App\Models\Senior;
use App\Models\User;
use Carbon\Carbon;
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

        $ageBands = [
            ['label' => 'Under 70', 'count' => 0],
            ['label' => '70-79', 'count' => 0],
            ['label' => '80-89', 'count' => 0],
            ['label' => '90+', 'count' => 0],
        ];

        foreach ($seniors as $senior) {
            $age = Carbon::parse($senior->birthdate)->age;
            $band = match (true) {
                $age < 70 => 0,
                $age < 80 => 1,
                $age < 90 => 2,
                default => 3,
            };
            $ageBands[$band]['count']++;
        }

        $requestStatuses = AssistanceRequest::query()
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');
        $requestColors = [
            'Pending' => '#d79a35',
            'Approved' => '#3b9468',
            'Rejected' => '#c65c5c',
        ];
        $requestStatusAnalytics = collect(['Pending', 'Approved', 'Rejected'])
            ->map(fn (string $status) => [
                'label' => $status,
                'count' => (int) ($requestStatuses[$status] ?? 0),
                'color' => $requestColors[$status],
            ]);

        foreach ($requestStatuses as $status => $total) {
            if (! $requestStatusAnalytics->contains('label', $status)) {
                $requestStatusAnalytics->push([
                    'label' => $status,
                    'count' => (int) $total,
                    'color' => '#73877b',
                ]);
            }
        }

        $today = Carbon::today();
        $firstMonth = $today->copy()->startOfMonth()->subMonths(5);
        $releaseCounts = BenefitRelease::query()
            ->whereBetween('release_date', [$firstMonth->toDateString(), $today->toDateString()])
            ->pluck('release_date')
            ->countBy(fn ($releaseDate) => Carbon::parse($releaseDate)->format('Y-m'));
        $monthlyReleases = collect(range(0, 5))
            ->map(function (int $offset) use ($firstMonth, $releaseCounts) {
                $month = $firstMonth->copy()->addMonths($offset);

                return [
                    'label' => $month->format('M Y'),
                    'count' => (int) ($releaseCounts[$month->format('Y-m')] ?? 0),
                ];
            });

        return view('dashboard', compact(
            'seniors',
            'totalSeniors',
            'pendingRequests',
            'benefitsDistributed',
            'ageBands',
            'requestStatusAnalytics',
            'monthlyReleases'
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
