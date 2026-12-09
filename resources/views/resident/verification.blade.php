<x-app-layout>
    <div class="portal-shell verification-shell">
        <div class="portal-content">
            <div class="portal-page-header verification-header">
                <div>
                    <h1 class="portal-page-title">Resident verification</h1>
                    <p class="portal-page-description">Review resident submissions and link each account to one verified senior record.</p>
                </div>
                <a href="{{ route('seniors.index') }}" class="verification-directory-button">View senior directory</a>
            </div>

            @if(session('success'))
                <div class="resident-alert" role="status"><span>{{ session('success') }}</span></div>
            @endif

            @if($errors->any())
                <div class="resident-alert" role="alert"><span>{{ $errors->first() }}</span></div>
            @endif

            <section class="verification-card">
                <div class="verification-card-heading">
                    <div>
                        <h2>Senior link requests</h2>
                        <p>Confirm the resident's details and OSCA ID before approval.</p>
                    </div>
                    <span>{{ $pendingResidents->count() }} pending</span>
                </div>

                <div class="verification-table-wrap">
                    <table class="verification-table">
                        <thead>
                            <tr>
                                <th>Submitted senior</th>
                                <th>OSCA ID</th>
                                <th>Status</th>
                                <th>Submitted</th>
                                <th>Review</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($pendingResidents as $resident)
                                <tr>
                                    <td>
                                        <strong>{{ $resident->requested_first_name }} {{ $resident->requested_last_name }}</strong>
                                        <small>{{ $resident->email }}</small>
                                    </td>
                                    <td><span class="verification-osca">{{ $resident->requested_osca_id ?: 'Not submitted' }}</span></td>
                                    <td><span class="verification-status">Pending</span></td>
                                    <td>{{ optional($resident->senior_link_requested_at)->format('M d, Y') ?? 'Now' }}</td>
                                    <td>
                                        <div class="verification-review-actions">
                                            <form method="POST" action="{{ route('resident.verification.verify', $resident) }}" class="verification-actions">
                                                @csrf
                                                <button type="submit">Verify</button>
                                            </form>
                                            <form method="POST" action="{{ route('resident.verification.reject', $resident) }}" class="verification-reject-form">
                                                @csrf
                                                <button type="submit" class="verification-reject">Reject</button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-10 text-center text-slate-500">No resident verification requests.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>

            @if($approvedResidents->isNotEmpty())
                <section class="verification-card verification-history-card">
                    <div class="verification-card-heading"><div><h2>Approved residents</h2><p>Resident accounts currently linked to verified senior records.</p></div><span>{{ $approvedResidents->count() }} approved</span></div>
                    <div class="verification-history-list">
                        @foreach($approvedResidents as $resident)
                            <article>
                                <div><strong>{{ $resident->name }}</strong><small>{{ $resident->email }}</small></div>
                                <div><span class="verification-approved-label">Approved</span><small>Linked to {{ $resident->senior?->first_name }} {{ $resident->senior?->last_name }}</small></div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif

            @if($rejectedResidents->isNotEmpty())
                <section class="verification-card verification-history-card">
                    <div class="verification-card-heading"><div><h2>Rejected residents</h2><p>Resident accounts with rejected senior-link requests.</p></div><span>{{ $rejectedResidents->count() }} rejected</span></div>
                    <div class="verification-history-list">
                        @foreach($rejectedResidents as $resident)
                            <article>
                                <div><strong>{{ $resident->name }}</strong><small>{{ $resident->email }}</small></div>
                                <div><span class="verification-rejected-label">Rejected</span><small>No action required</small></div>
                            </article>
                        @endforeach
                    </div>
                </section>
            @endif
        </div>
    </div>
</x-app-layout>
