{{--
    resources/views/layouts/app.blade.php

    Replaces Jetstream's default (top-nav) AppLayout with the sidebar layout
    from the mockups. Used exactly like Jetstream's own:

        <x-app-layout>
            <x-slot name="title">Owner Dashboard</x-slot>
            <x-slot name="subtitle">Welcome back, {{ auth()->user()->name }}</x-slot>

            ...page content...
        </x-app-layout>

    Jetstream's session banner (<x-banner />) and the Livewire team-switcher
    are still available if you use them — just drop them into the topbar
    slot below wherever you'd like.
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
    <div class="flex min-h-screen" x-data="{ mobileNavOpen: false }">

        {{-- Sidebar --}}
        @php
            $role = auth()->user()->role; // owner | tenant | admin

            $navItems = match ($role) {
                'owner' => [
                    ['route' => 'owner.dashboard',    'label' => 'Overview',      'key' => 'overview'],
                    ['route' => 'owner.listings',     'label' => 'My listings',   'key' => 'listings'],
                    ['route' => 'enquiries.index',    'label' => 'Enquiries',     'key' => 'messages'],
                    ['route' => 'owner.verification', 'label' => 'Verification',  'key' => 'kyc'],
                    ['route' => 'owner.billing',      'label' => 'Billing',       'key' => 'billing'],
                ],
                'tenant' => [
                    ['route' => 'tenant.dashboard', 'label' => 'Overview',      'key' => 'overview'],
                    ['route' => 'listings.search',  'label' => 'Find a home',   'key' => 'search'],
                    ['route' => 'enquiries.index',  'label' => 'Messages',      'key' => 'messages'],
                    ['route' => 'tenant.saved',     'label' => 'Saved listings','key' => 'saved'],
                ],
                'admin' => [
                    ['route' => 'admin.stats',    'label' => 'Platform stats', 'key' => 'stats'],
                    ['route' => 'admin.kyc',      'label' => 'KYC review',     'key' => 'kyc'],
                    ['route' => 'admin.listings', 'label' => 'Listings',       'key' => 'listings'],
                    ['route' => 'admin.users',    'label' => 'Users',          'key' => 'users'],
                ],
            };
        @endphp

        <aside class="w-64 shrink-0 bg-navy min-h-screen hidden lg:flex lg:flex-col"
               :class="{ 'flex fixed inset-y-0 left-0 z-40': mobileNavOpen }">
            <div class="h-16 flex items-center px-5 border-b border-white/10">
                <a href="{{ route('home') }}" class="flex items-center gap-2">
                    <x-application-mark class="[&_path]:stroke-white [&_path:last-child]:stroke-gold" />
                    <span class="font-extrabold text-white text-base tracking-tight">HouseBridge</span>
                </a>
            </div>

            <nav class="flex-1 px-3 py-5 space-y-1">
                @foreach ($navItems as $item)
                    <a href="{{ route($item['route']) }}"
                       class="flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium transition-colors
                              {{ request()->routeIs($item['route']) ? 'bg-white text-navy' : 'text-white/70 hover:bg-white/10 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="p-3 border-t border-white/10">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left flex items-center gap-3 px-3.5 py-2.5 rounded-lg text-sm font-medium text-white/70 hover:bg-white/10 hover:text-white">
                        Log out
                    </button>
                </form>
            </div>
        </aside>

        {{-- Main column --}}
        <div class="flex-1 min-w-0">
            <div class="h-16 border-b border-navy-100 bg-white flex items-center justify-between px-5 sm:px-8">
                <button class="lg:hidden text-navy" @click="mobileNavOpen = !mobileNavOpen" aria-label="Toggle navigation">☰</button>

                <div>
                    <h1 class="text-lg font-bold text-navy leading-tight">{{ $title ?? '' }}</h1>
                    @isset($subtitle)
                        <p class="text-xs text-ink/50">{{ $subtitle }}</p>
                    @endisset
                </div>

                <div class="flex items-center gap-4">
                    <div class="w-9 h-9 rounded-full bg-brandblue-100 text-brandblue-700 flex items-center justify-center text-sm font-semibold">
                        {{ auth()->user()->initials() }}
                    </div>
                </div>
            </div>

            {{-- Jetstream's session flash banner still works as-is --}}
            <x-banner />

            <main class="p-5 sm:p-8">
                {{ $slot }}
            </main>
        </div>
    </div>
</body>
</html>
