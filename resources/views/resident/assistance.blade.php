<x-app-layout>
    <div class="portal-shell">
        <div class="portal-content">
            <div class="portal-page-header">
                <div>
                    <h1 class="portal-page-title">Assistance Requests</h1>
                    <p class="portal-page-description">Request support for your linked senior and follow the review status.</p>
                </div>
            </div>

            @php($resident = auth()->user()->load('senior'))

            @if(session('assistance_sent'))
                <div class="resident-alert" role="status"><span>Assistance request submitted for administrator review.</span></div>
            @endif

            @if($errors->any())
                <div class="resident-alert" role="alert"><span>{{ $errors->first() }}</span></div>
            @endif

            <section class="resident-card">
                <div class="resident-card-heading">
                    <div>
                        <h2>Submit a request</h2>
                        <p>An administrator will review your submission.</p>
                    </div>
                </div>

                @if($resident->senior_link_status !== 'verified' || ! $resident->senior)
                    <div class="resident-verification">
                        <div>
                            <h3>Senior account not verified</h3>
                            <p>Complete your senior registration and wait for administrator approval.</p>
                        </div>
                        <a class="resident-request-button" href="{{ route('resident.dashboard') }}">Go to dashboard</a>
                    </div>
                @else
                    <form method="POST" action="{{ route('resident.assistance.store') }}" class="resident-request-form">
                        @csrf
                        <div>
                            <label>Request type</label>
                            <select name="request_type" required>
                                <option value="">Select assistance type</option>
                                <option value="Medical Financial Assistance">Medical Financial Assistance</option>
                                <option value="Food and Grocery Relief">Food and Grocery Relief</option>
                                <option value="Emergency Relief Goods">Emergency Relief Goods</option>
                                <option value="Assistive Device">Assistive Device</option>
                            </select>
                        </div>
                        <div>
                            <label>Details / remarks</label>
                            <textarea name="details" rows="5" placeholder="Describe the assistance needed..."></textarea>
                        </div>
                        <button type="submit" class="resident-request-button">Submit request</button>
                    </form>
                @endif
            </section>

            @php($residentRequests = \App\Models\AssistanceRequest::with('senior')->where('user_id', $resident->id)->latest()->get())
            <section class="resident-card resident-assistance-history">
                <div class="resident-card-heading"><div><h2>My assistance requests</h2><p>Track submitted requests and their review status.</p></div></div>
                <div class="resident-table-wrap">
                    <table class="resident-table">
                        <thead><tr><th>Request</th><th>Status</th><th>Submitted</th></tr></thead>
                        <tbody>
                            @forelse($residentRequests as $assistance)
                                <tr>
                                    <td>{{ $assistance->request_type }}</td>
                                    <td><span>{{ $assistance->status }}</span></td>
                                    <td>{{ $assistance->created_at->format('M d, Y') }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-slate-500">No assistance requests submitted.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
