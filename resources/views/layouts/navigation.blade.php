<nav x-data="{ open: false }" class="portal-nav">
    <div class="portal-nav-inner reference-nav-inner">
        <button @click="open = ! open" class="reference-menu-button" type="button" aria-label="Toggle navigation">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path x-show="!open" stroke-linecap="round" stroke-width="2" d="M4 7h16M4 12h16M4 17h16"/><path x-show="open" stroke-linecap="round" stroke-width="2" d="m6 6 12 12M18 6 6 18"/></svg>
        </button>

        <div class="reference-breadcrumb">
            @if (in_array(Auth::user()->role, ['admin', 'super_admin'], true))
                <span>Admin</span><span>/</span><strong>
                    @if(request()->routeIs('dashboard'))Dashboard
                    @elseif(request()->routeIs('seniors.*'))Senior directory
                    @elseif(request()->routeIs('assistance.*'))Assistance requests
                    @elseif(request()->routeIs('benefits.*'))Benefit releases
                    @elseif(request()->routeIs('resident.verification'))Resident verification
                    @else Dashboard
                    @endif
                </strong>
            @else
                <span>Resident</span><span>/</span><strong>Resident Dashboard</strong>
            @endif
        </div>

        <div class="reference-account">
            <div class="reference-user-copy"><strong>{{ Auth::user()->name }}</strong><span>{{ Auth::user()->role === 'resident' ? 'Resident' : 'Admin' }}</span></div>
            <span class="reference-avatar" aria-hidden="true">{{ mb_strtoupper(mb_substr(Auth::user()->name, 0, 2)) }}</span>
            <form method="POST" action="{{ route('logout') }}">@csrf
                <button type="submit" class="reference-signout">
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M10 17l5-5-5-5M15 12H3m12-7h4a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2h-4" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    <span>Sign out</span>
                </button>
            </form>
        </div>
    </div>

    <aside x-show="open" x-transition class="reference-sidebar" style="display:none">
        <div class="reference-sidebar-brand"><span>OSCA Portal</span><small>Barangay Anomar</small></div>
        @if (in_array(Auth::user()->role, ['admin', 'super_admin'], true))
            <a href="{{ route('dashboard') }}" @class(['reference-sidebar-link', 'is-active' => request()->routeIs('dashboard')])>Dashboard</a>
            <a href="{{ route('seniors.index') }}" @class(['reference-sidebar-link', 'is-active' => request()->routeIs('seniors.*')])>Seniors</a>
            <a href="{{ route('assistance.index') }}" @class(['reference-sidebar-link', 'is-active' => request()->routeIs('assistance.*')])>Assistance Requests</a>
            <a href="{{ route('resident.verification') }}" @class(['reference-sidebar-link', 'is-active' => request()->routeIs('resident.verification')])>Resident Verification</a>
            <a href="{{ route('benefits.index') }}" @class(['reference-sidebar-link', 'is-active' => request()->routeIs('benefits.*')])>Benefit Releases</a>
        @else
            <a href="{{ route('resident.dashboard') }}" class="reference-sidebar-link is-active">Dashboard</a>
            <a href="{{ route('resident.assistance.index') }}" class="reference-sidebar-link">Assistance Requests</a>
            <a href="{{ route('resident.profile.edit') }}" class="reference-sidebar-link">My Profile</a>
        @endif
        <form method="POST" action="{{ route('logout') }}" class="reference-sidebar-signout">@csrf<button type="submit">Sign out</button></form>
    </aside>
</nav>
