<x-app-layout>
    <section class="portal-shell">
        <div class="portal-content space-y-7">
            <div class="portal-page-header">
                <div>
                    <p class="portal-eyebrow">Barangay Anomar</p>
                    <h1 class="portal-page-title">Dashboard</h1>
                    <p class="portal-page-description">Overview of senior citizen records, assistance requests and benefit releases for Barangay Anomar.</p>
                </div>
            </div>

            @if(session('success'))
                <div role="status" class="rounded-xl border border-emerald-200 bg-emerald-50 px-5 py-4 text-sm font-semibold text-emerald-800">{{ session('success') }}</div>
            @endif

            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3">
                <a href="{{ route('seniors.index') }}" class="portal-surface portal-metric-card block no-underline" style="--metric-color:#28724f;--metric-tint:#e5f2e8">
                    <div class="relative flex items-center justify-between"><span class="portal-metric-label">Registered seniors</span><span class="portal-metric-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-4A4.5 4.5 0 0 0 3 18.5V20m6.5-9a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm6-6.5a3.5 3.5 0 0 1 0 6.9M17 14h.5a3.5 3.5 0 0 1 3.5 3.5V20" stroke-width="1.7" stroke-linecap="round"/></svg></span></div>
                    <p class="portal-metric-value">{{ $totalSeniors ?? count($seniors ?? []) }}</p><span class="portal-metric-foot">View the senior directory <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('assistance.index') }}" class="portal-surface portal-metric-card block no-underline" style="--metric-color:#a86c17;--metric-tint:#fbf0dc">
                    <div class="relative flex items-center justify-between"><span class="portal-metric-label">Pending requests</span><span class="portal-metric-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><circle cx="12" cy="12" r="8.5" stroke-width="1.7"/><path d="M12 7v5l3 2" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span></div>
                    <p class="portal-metric-value">{{ $pendingRequests ?? 0 }}</p><span class="portal-metric-foot">Review assistance requests <span aria-hidden="true">→</span></span>
                </a>
                <a href="{{ route('benefits.index') }}" class="portal-surface portal-metric-card block no-underline" style="--metric-color:#3c6891;--metric-tint:#e7f0f8">
                    <div class="relative flex items-center justify-between"><span class="portal-metric-label">Benefits released</span><span class="portal-metric-icon"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M12 3v18m5-14.5C17 5.1 14.8 4 12 4S7 5.1 7 7.1 9.2 10 12 10s5 1 5 3-2.2 4-5 4-5-1.1-5-2.5" stroke-width="1.7" stroke-linecap="round"/></svg></span></div>
                    <p class="portal-metric-value">{{ $benefitsDistributed ?? 0 }}</p><span class="portal-metric-foot">Open the release log <span aria-hidden="true">→</span></span>
                </a>
            </div>

            <section aria-labelledby="dashboard-analytics-title">
                <div class="analytics-section-heading">
                    <div>
                        <h2 id="dashboard-analytics-title">Analytics</h2>
                        <p>Trends across senior records, assistance requests and benefit releases.</p>
                    </div>
                    <span>Updated {{ now()->format('M j, Y') }}</span>
                </div>

                <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
                    <section class="portal-surface analytics-card" aria-labelledby="age-analytics-title">
                        <div class="analytics-card-heading">
                            <div>
                                <h3 id="age-analytics-title">Senior age groups</h3>
                                <p>{{ number_format($totalSeniors) }} registered seniors</p>
                            </div>
                            <span class="analytics-card-icon" aria-hidden="true">65+</span>
                        </div>
                        @php($maxAgeCount = max(1, max(array_column($ageBands, 'count'))))
                        @if($totalSeniors === 0)
                            <p class="analytics-empty">No senior records to analyze yet.</p>
                        @else
                            <div class="analytics-bars">
                                @foreach($ageBands as $band)
                                    <div class="analytics-bar-row">
                                        <div class="analytics-bar-label"><span>{{ $band['label'] }}</span><strong>{{ number_format($band['count']) }}</strong></div>
                                        <div class="analytics-bar-track" role="progressbar" aria-label="{{ $band['label'] }} years" aria-valuemin="0" aria-valuemax="{{ $maxAgeCount }}" aria-valuenow="{{ $band['count'] }}">
                                            <span style="width: {{ round($band['count'] / $maxAgeCount * 100) }}%;background:#3b9468"></span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    <section class="portal-surface analytics-card" aria-labelledby="request-analytics-title">
                        <div class="analytics-card-heading">
                            <div>
                                <h3 id="request-analytics-title">Assistance requests</h3>
                                <p>{{ number_format($requestStatusAnalytics->sum('count')) }} total requests by status</p>
                            </div>
                            <span class="analytics-card-icon" aria-hidden="true">↗</span>
                        </div>
                        @php($maxRequestCount = max(1, $requestStatusAnalytics->max('count')))
                        @if($requestStatusAnalytics->sum('count') === 0)
                            <p class="analytics-empty">No assistance requests to analyze yet.</p>
                        @else
                            <div class="analytics-bars">
                                @foreach($requestStatusAnalytics as $status)
                                    <div class="analytics-bar-row">
                                        <div class="analytics-bar-label"><span>{{ $status['label'] }}</span><strong>{{ number_format($status['count']) }}</strong></div>
                                        <div class="analytics-bar-track" role="progressbar" aria-label="{{ $status['label'] }} assistance requests" aria-valuemin="0" aria-valuemax="{{ $maxRequestCount }}" aria-valuenow="{{ $status['count'] }}">
                                            <span style="width: {{ round($status['count'] / $maxRequestCount * 100) }}%;background:{{ $status['color'] }}"></span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>

                    <section class="portal-surface analytics-card" aria-labelledby="release-analytics-title">
                        <div class="analytics-card-heading">
                            <div>
                                <h3 id="release-analytics-title">Benefit releases</h3>
                                <p>Monthly releases for the last six months</p>
                            </div>
                            <span class="analytics-card-icon" aria-hidden="true">₱</span>
                        </div>
                        @php($maxReleaseCount = max(1, $monthlyReleases->max('count')))
                        @if($monthlyReleases->sum('count') === 0)
                            <p class="analytics-empty">No benefit releases in the last six months.</p>
                        @else
                            <div class="analytics-bars">
                                @foreach($monthlyReleases as $month)
                                    <div class="analytics-bar-row">
                                        <div class="analytics-bar-label"><span>{{ $month['label'] }}</span><strong>{{ number_format($month['count']) }}</strong></div>
                                        <div class="analytics-bar-track" role="progressbar" aria-label="{{ $month['label'] }} benefit releases" aria-valuemin="0" aria-valuemax="{{ $maxReleaseCount }}" aria-valuenow="{{ $month['count'] }}">
                                            <span style="width: {{ round($month['count'] / $maxReleaseCount * 100) }}%;background:#4f86b3"></span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @endif
                    </section>
                </div>
            </section>
        </div>
    </section>
</x-app-layout>
