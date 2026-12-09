<x-app-layout>
    <div class="portal-shell resident-shell">
        @if(session('verification_sent'))
            <div class="resident-alert" role="status">
                <span>Your senior link request was sent to the administrator for verification.</span>
                <button type="button" onclick="this.parentElement.remove()" aria-label="Dismiss">&times;</button>
            </div>
        @endif

        <div class="portal-content resident-content">
            <section class="resident-hero">
                <div>
                    <p class="resident-hero-kicker">Resident portal</p>
                    <h1>Welcome, {{ Auth::user()->name }}</h1>
                    <p>View the upcoming benefit release schedule and manage your verified senior connection.</p>
                </div>
                <span class="resident-hero-icon" aria-hidden="true">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                        <path d="M16 20v-1.5a4.5 4.5 0 0 0-4.5-4.5h-4A4.5 4.5 0 0 0 3 18.5V20M9.5 11a3.5 3.5 0 1 0 0-7 3.5 3.5 0 0 0 0 7Zm6-6.5a3.5 3.5 0 0 1 0 6.9M17 14h.5a3.5 3.5 0 0 1 3.5 3.5V20" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/>
                    </svg>
                </span>
            </section>

            <section class="resident-card">
                <div class="resident-card-heading">
                    <div>
                        <h2>Senior account link</h2>
                        <p>One resident account can be linked to one senior. An administrator verifies every request.</p>
                    </div>
                </div>
                @if($resident->senior_link_status === 'verified' && $resident->senior)
                    <div class="resident-verification resident-verification-approved">
                        <div>
                            <h3>Account verified</h3>
                            <p>Linked to {{ $resident->senior->first_name }} {{ $resident->senior->last_name }} · OSCA ID {{ $resident->senior->osca_id }}</p>
                        </div>
                        <span>Verified</span>
                    </div>
                @elseif($resident->senior_link_status === 'rejected')
                    <div class="resident-verification">
                        <div>
                            <h3>Verification rejected</h3>
                            <p>Correct the submitted information below, then send a new request.</p>
                        </div>
                        <span>Rejected</span>
                    </div>
                    <form method="POST" action="{{ route('resident.senior-link.request') }}" class="resident-request-form">
                        @csrf
                        <div>
                            <label>OSCA ID number</label>
                            <input type="text" name="requested_osca_id" value="{{ old('requested_osca_id', $resident->requested_osca_id) }}" placeholder="e.g. OSCA-2026-001" required>
                        </div>
                        <div class="resident-request-grid">
                            <div><label>First name</label><input type="text" name="requested_first_name" value="{{ old('requested_first_name', $resident->requested_first_name) }}" required></div>
                            <div><label>Last name</label><input type="text" name="requested_last_name" value="{{ old('requested_last_name', $resident->requested_last_name) }}" required></div>
                        </div>
                        <div class="resident-request-grid">
                            <div><label>Birthdate</label><input type="date" name="requested_birthdate" value="{{ old('requested_birthdate', optional($resident->requested_birthdate)->format('Y-m-d')) }}" required></div>
                            <div><label>Contact number</label><input type="text" name="requested_contact_number" value="{{ old('requested_contact_number', $resident->requested_contact_number) }}" placeholder="09xxxxxxxxx"></div>
                        </div>
                        <div>
                            <label>Barangay</label>
                            <input type="text" name="requested_barangay" value="{{ old('requested_barangay', $resident->requested_barangay ?: 'Barangay Anomar') }}" required>
                        </div>
                        @if($errors->any())
                            <p class="resident-request-error">{{ $errors->first() }}</p>
                        @endif
                        <button type="submit" class="resident-request-button">Resubmit verification request</button>
                    </form>
                @elseif($resident->requested_osca_id)
                    <div class="resident-verification">
                        <div>
                            <h3>Verification pending</h3>
                            <p>Request for {{ $resident->requested_first_name }} {{ $resident->requested_last_name }} · OSCA ID {{ $resident->requested_osca_id }}</p>
                        </div>
                        <span>Awaiting admin review</span>
                    </div>
                @else
                    <form method="POST" action="{{ route('resident.senior-link.request') }}" class="resident-request-form">
                        @csrf
                        <div>
                            <label>OSCA ID number</label>
                            <input type="text" name="requested_osca_id" value="{{ old('requested_osca_id') }}" placeholder="e.g. OSCA-2026-001" required>
                        </div>
                        <div class="resident-request-grid">
                            <div><label>First name</label><input type="text" name="requested_first_name" value="{{ old('requested_first_name', $resident->name) }}" required></div>
                            <div><label>Last name</label><input type="text" name="requested_last_name" value="{{ old('requested_last_name') }}" required></div>
                        </div>
                        <div class="resident-request-grid">
                            <div><label>Birthdate</label><input type="date" name="requested_birthdate" value="{{ old('requested_birthdate') }}" required></div>
                            <div><label>Contact number</label><input type="text" name="requested_contact_number" value="{{ old('requested_contact_number') }}" placeholder="09xxxxxxxxx"></div>
                        </div>
                        <div>
                            <label>Barangay</label>
                            <input type="text" name="requested_barangay" value="{{ old('requested_barangay', 'Barangay Anomar') }}" required>
                        </div>
                        @if($errors->any())
                            <p class="resident-request-error">{{ $errors->first() }}</p>
                        @endif
                        <button type="submit" class="resident-request-button">Send verification request</button>
                    </form>
                @endif
            </section>

            <section class="resident-card">
                <div class="resident-card-heading resident-release-heading">
                    <div>
                        <h2>Upcoming benefit releases</h2>
                        <p>Names and scheduled dates for upcoming releases. Benefit amounts are not shown in the resident portal.</p>
                    </div>
                    <span class="resident-count">{{ $benefitReleases->count() }} scheduled</span>
                </div>
                <div class="resident-table-wrap">
                    <table class="resident-table">
                        <thead>
                            <tr>
                                <th>Senior citizen</th>
                                <th>Benefit</th>
                                <th>Scheduled release</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($benefitReleases as $release)
                                <tr>
                                    <td>{{ $release->senior->first_name }} {{ $release->senior->last_name }}</td>
                                    <td>{{ $release->benefit_type }}</td>
                                    <td><span>{{ \Carbon\Carbon::parse($release->release_date)->format('M d, Y') }}</span></td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="text-slate-500">No upcoming benefit releases.</td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
