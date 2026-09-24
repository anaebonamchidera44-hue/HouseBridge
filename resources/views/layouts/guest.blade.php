{{--
    resources/views/layouts/guest.blade.php

    Replaces Jetstream's default (centered white card, no nav) GuestLayout.
    Used for the homepage, search, listing detail — and still works fine
    for login/register too, since those just render a card inside the slot.

        <x-guest-layout>
            <x-slot name="title">Search Listings</x-slot>
            ...page content...
        </x-guest-layout>
--}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ?? config('app.name') }} · HouseBridge</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=inter:400,500,600,700,800|jetbrains-mono:500,600" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-canvas">

    <header class="border-b border-navy-100 bg-white/90 backdrop-blur sticky top-0 z-40">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 h-16 flex items-center justify-between">
            <a href="{{ route('home') }}" class="flex items-center gap-2">
                <x-application-mark />
                <span class="font-extrabold text-navy text-lg tracking-tight">HouseBridge</span>
            </a>

            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('listings.search') }}" class="text-sm font-medium text-ink/60 hover:text-navy">Find a home</a>
                <a href="{{ route('listings.create') }}" class="text-sm font-medium text-ink/60 hover:text-navy">List your property</a>
            </nav>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ auth()->user()->role === 'owner' ? route('owner.dashboard') : route('tenant.dashboard') }}"
                       class="text-sm font-semibold text-white bg-navy hover:bg-navy-800 px-4 py-2 rounded-lg">Dashboard</a>
                @else
                    <a href="{{ route('login') }}" class="text-sm font-medium text-ink/70 hover:text-navy px-3 py-2">Log in</a>
                    <a href="{{ route('register') }}" class="text-sm font-semibold text-white bg-navy hover:bg-navy-800 px-4 py-2 rounded-lg">Get started</a>
                @endauth
            </div>
        </div>
    </header>

    {{ $slot }}

    <footer class="border-t border-navy-100 mt-24">
        <div class="max-w-6xl mx-auto px-5 sm:px-8 py-12 grid grid-cols-2 md:grid-cols-4 gap-8">
            <div class="col-span-2 md:col-span-1">
                <span class="font-extrabold text-navy text-lg">HouseBridge</span>
                <p class="text-sm text-ink/60 mt-3">Owner. Tenant. No agent. No fees.</p>
            </div>
            <div>
                <p class="text-sm font-semibold text-navy mb-3">For tenants</p>
                <ul class="space-y-2 text-sm text-ink/60">
                    <li><a href="{{ route('listings.search') }}" class="hover:text-navy">Find a home</a></li>
                </ul>
            </div>
            <div>
                <p class="text-sm font-semibold text-navy mb-3">For owners</p>
                <ul class="space-y-2 text-sm text-ink/60">
                    <li><a href="{{ route('listings.create') }}" class="hover:text-navy">List a property</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-navy-100 py-6 text-center text-xs text-ink/40">
            © {{ date('Y') }} HouseBridge · Schoolville Limited
        </div>
    </footer>
</body>
</html>
