{{--
    resources/views/owner/dashboard.blade.php

    Demonstrates the components in a dashboard/table context — different
    composition pattern from the homepage's cards, same design tokens.

    Route:
        Route::get('/owner/dashboard', [OwnerDashboardController::class, 'index'])
            ->name('owner.dashboard');
--}}
<x-app-layout>
    <x-slot name="title">Overview</x-slot>
    <x-slot name="subtitle">Welcome back, {{ auth()->user()->name }}</x-slot>

    @unless (auth()->user()->isVerified())
        <div class="bg-gold-50 border border-gold/30 rounded-xl p-4 flex items-center justify-between mb-6">
            <p class="text-sm text-ink/70">
                <span class="font-semibold text-navy">Verification pending.</span>
                You can save listings as drafts, but publishing needs an approved ID.
            </p>
            <a href="{{ route('owner.verification') }}" class="text-sm font-semibold text-navy whitespace-nowrap hover:underline">
                Verify now →
            </a>
        </div>
    @endunless

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <x-stat-card label="Active listings" :value="$stats['active_listings']" />
        <x-stat-card label="Total enquiries" :value="$stats['total_enquiries']" delta="+{{ $stats['enquiries_this_week'] }} this week" />
        <x-stat-card label="Unread messages" :value="$stats['unread_messages']" />
        <x-stat-card label="Profile views" :value="$stats['profile_views']" />
    </div>

    <div class="bg-white rounded-xl border border-navy-100">
        <div class="flex items-center justify-between p-5 border-b border-navy-100">
            <p class="font-bold text-navy">My listings</p>
            <a href="{{ route('listings.create') }}" class="text-sm font-semibold text-white bg-navy hover:bg-navy-800 px-4 py-2 rounded-lg">
                + Add listing
            </a>
        </div>

        <div class="overflow-x-auto px-5">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs text-ink/40 border-b border-navy-100">
                        <th class="py-3 font-medium">Property</th>
                        <th class="py-3 font-medium">Price / yr</th>
                        <th class="py-3 font-medium">Status</th>
                        <th class="py-3 font-medium">Enquiries</th>
                        <th class="py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($listings as $listing)
                        <tr class="border-b border-navy-100 last:border-0">
                            <td class="py-3.5 pr-4">
                                <p class="font-medium text-navy text-sm">{{ $listing->title }}</p>
                                <p class="text-xs text-ink/40">{{ $listing->area }}, {{ $listing->state }}</p>
                            </td>
                            <td class="py-3.5 pr-4">
                                <x-price :amount="$listing->declared_rent" />
                            </td>
                            <td class="py-3.5 pr-4">
                                <x-status-pill :status="$listing->status" />
                            </td>
                            <td class="py-3.5 pr-4 text-sm text-ink/60">
                                {{ $listing->enquiries_count }}
                            </td>
                            <td class="py-3.5 text-right">
                                <a href="{{ route('owner.listings.edit', $listing) }}" class="text-xs font-medium text-brandblue hover:underline">
                                    Manage
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="p-4"></div>
    </div>
</x-app-layout>
