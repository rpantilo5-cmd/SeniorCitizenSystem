<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0"><meta name="theme-color" content="#143d32">
    <title>Senior Citizen Services · Barangay Anomar</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f5f7f4] font-sans text-slate-800 antialiased">
    <header class="bg-[#143d32] text-white">
        <nav class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 sm:px-8">
            <a href="{{ url('/') }}" class="flex items-center gap-3 text-white no-underline">
                <span class="portal-brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 20v-1a4 4 0 0 1 4-4h2a4 4 0 0 1 4 4v1M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7-5.8a3 3 0 0 1 0 5.6M17 15h1a4 4 0 0 1 4 4v1" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span><strong class="block text-sm tracking-[.12em]">OSCA <span class="text-amber-200">PORTAL</span></strong><small class="text-[11px] text-emerald-100/80">Barangay Anomar</small></span>
            </a>
            @if (Route::has('login'))
                <div class="flex items-center gap-3">
                    @auth
                        <a href="{{ Auth::user()->role === 'resident' ? route('resident.dashboard') : route('dashboard') }}" class="rounded-lg bg-white/10 px-4 py-2.5 text-sm font-semibold text-white no-underline transition hover:bg-white/20">Open portal</a>
                    @else
                        <a href="{{ route('login') }}" class="rounded-lg bg-[#e5bd76] px-5 py-2.5 text-sm font-bold text-emerald-950 no-underline transition hover:bg-amber-200">Sign in</a>
                    @endauth
                </div>
            @endif
        </nav>
    </header>

    <main class="mx-auto max-w-7xl px-5 py-10 sm:px-8 sm:py-16">
        <section class="relative overflow-hidden rounded-3xl bg-[#173e33] px-7 py-12 text-white shadow-xl sm:px-14 sm:py-16">
            <div class="pointer-events-none absolute -right-20 -top-28 h-96 w-96 rounded-full border-[54px] border-white/[.04]"></div>
            <div class="pointer-events-none absolute -bottom-36 right-1/4 h-72 w-72 rounded-full bg-emerald-400/[.08] blur-2xl"></div>
            <div class="relative max-w-3xl">
                <p class="mb-4 text-xs font-extrabold uppercase tracking-[.2em] text-amber-200">Office for Senior Citizens Affairs · Anomar</p>
                <h1 class="max-w-2xl text-4xl font-bold leading-tight tracking-tight sm:text-5xl">Care, services, and support in one place.</h1>
                <p class="mt-5 max-w-2xl text-base leading-7 text-emerald-50/80 sm:text-lg">A secure community portal for organizing senior citizen records, tracking requests for assistance, and keeping benefit releases transparent.</p>
                @guest
                    <a href="{{ route('login') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-[#e5bd76] px-6 py-3.5 text-sm font-bold text-emerald-950 no-underline shadow-lg transition hover:-translate-y-0.5 hover:bg-amber-200">Continue to portal <span aria-hidden="true">→</span></a>
                @else
                    <a href="{{ Auth::user()->role === 'resident' ? route('resident.dashboard') : route('dashboard') }}" class="mt-8 inline-flex items-center gap-2 rounded-xl bg-[#e5bd76] px-6 py-3.5 text-sm font-bold text-emerald-950 no-underline shadow-lg transition hover:-translate-y-0.5 hover:bg-amber-200">Continue to portal <span aria-hidden="true">→</span></a>
                @endguest
            </div>
        </section>

        <section class="py-12 sm:py-16">
            <div class="mb-7 max-w-2xl"><p class="portal-eyebrow">A simpler way to serve</p><h2 class="text-2xl font-bold tracking-tight text-slate-800 sm:text-3xl">Tools for coordinated community care</h2></div>
            <div class="grid gap-4 md:grid-cols-3">
                <article class="portal-surface p-6"><span class="grid h-11 w-11 place-items-center rounded-xl bg-emerald-50 text-lg font-bold text-emerald-800">01</span><h3 class="mt-5 text-base font-bold text-slate-800">Senior directory</h3><p class="mt-2 text-sm leading-6 text-slate-600">Keep essential registration details organized and easy for authorized staff to find.</p></article>
                <article class="portal-surface p-6"><span class="grid h-11 w-11 place-items-center rounded-xl bg-amber-50 text-lg font-bold text-amber-800">02</span><h3 class="mt-5 text-base font-bold text-slate-800">Assistance tracking</h3><p class="mt-2 text-sm leading-6 text-slate-600">Review submitted support requests and follow their progress in one shared view.</p></article>
                <article class="portal-surface p-6"><span class="grid h-11 w-11 place-items-center rounded-xl bg-sky-50 text-lg font-bold text-sky-800">03</span><h3 class="mt-5 text-base font-bold text-slate-800">Benefit records</h3><p class="mt-2 text-sm leading-6 text-slate-600">Maintain a clear log of benefit releases for more consistent community service.</p></article>
            </div>
        </section>
        <footer class="border-t border-slate-200 py-5 text-xs text-slate-500">Office for Senior Citizens Affairs · Barangay Anomar</footer>
    </main>
</body>
</html>
