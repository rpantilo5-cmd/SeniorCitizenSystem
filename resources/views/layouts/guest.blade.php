<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <meta name="theme-color" content="#143d32">
        <title>{{ config('app.name', 'OSCA Portal') }}</title>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-gray-900 antialiased min-h-screen flex items-center justify-center p-4" style="background:radial-gradient(ellipse at 15% 10%,#e5efe7 0,transparent 36rem),#f5f7f4">
        <div class="w-full max-w-5xl">
            <a href="{{ url('/') }}" class="mb-6 flex items-center justify-center gap-3 no-underline">
                <span class="portal-brand-mark"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor"><path d="M4 20v-1a4 4 0 0 1 4-4h2a4 4 0 0 1 4 4v1M9 11a3 3 0 1 0 0-6 3 3 0 0 0 0 6Zm7-5.8a3 3 0 0 1 0 5.6M17 15h1a4 4 0 0 1 4 4v1" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round"/></svg></span>
                <span class="grid"><strong class="text-sm tracking-[.12em] text-emerald-950">OSCA <span class="text-emerald-700">PORTAL</span></strong><small class="text-[11px] text-slate-500">Barangay Anomar</small></span>
            </a>
            {{ $slot }}
            <p class="mt-5 text-center text-xs text-slate-500">Office for Senior Citizens Affairs · Barangay Anomar</p>
        </div>
    </body>
</html>
