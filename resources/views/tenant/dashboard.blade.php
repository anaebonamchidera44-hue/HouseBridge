{{--
    resources/views/tenant/dashboard.blade.php

    Route:
        Route::get('/tenant/dashboard', [TenantDashboardController::class, 'index'])
            ->name('tenant.dashboard');
--}}
<x-app-layout>
    <x-slot name="title">Overview</x-slot>
    <x-slot name="subtitle">Welcome back, {{ auth()->user()->name }}</x-slot>

    <div class="grid lg:grid-cols-[1fr_320px] gap-6">

        <div>
            <div class="flex items-center justify-between mb-4">
                <p class="font-bold text-navy">Saved listings</p>
                <a href="{{ route('listings.search') }}" class="text-sm font-medium text-brandblue hover:underline">
                    Find more homes
                </a>
            </div>

            @forelse ($savedListings as $listing)
                @if ($loop->first) <div class="grid sm:grid-cols-2 gap-3 mb-8"> @endif

                    <a href="{{ route('listings.show', $listing->slug) }}"
                       class="flex gap-3 bg-white rounded-xl border border-navy-100 p-3 hover:shadow-md hover:shadow-navy-900/5 transition-shadow">
                        <img src="{{ $listing->thumbnail_url }}" alt="" class="w-20 h-20 rounded-lg object-cover shrink-0">
                        <div class="min-w-0">
                            <p class="font-semibold text-navy text-sm truncate">{{ $listing->title }}</p>
                            <p class="text-xs text-ink/40">{{ $listing->area }}, {{ $listing->state }}</p>
                            <x-price :amount="$listing->published_price" period="yr" class="text-sm mt-1 block" />
                        </div>
                    </a>

                @if ($loop->last) </div> @endif
            @empty
                <x-panel class="text-center py-10 mb-8">
                    <p class="text-sm text-ink/50">You haven't saved any listings yet.</p>
                    <a href="{{ route('listings.search') }}" class="inline-block mt-3 text-sm font-semibold text-brandblue hover:underline">
                        Start browsing
                    </a>
                </x-panel>
            @endforelse

            @if ($recentlyViewed->isNotEmpty())
                <p class="font-bold text-navy mb-4">Recently viewed</p>
                <div class="grid sm:grid-cols-2 gap-3">
                    @foreach ($recentlyViewed as $listing)
                        <a href="{{ route('listings.show', $listing->slug) }}"
                           class="flex gap-3 bg-white rounded-xl border border-navy-100 p-3 hover:shadow-md hover:shadow-navy-900/5 transition-shadow">
                            <img src="{{ $listing->thumbnail_url }}" alt="" class="w-20 h-20 rounded-lg object-cover shrink-0">
                            <div class="min-w-0">
                                <p class="font-semibold text-navy text-sm truncate">{{ $listing->title }}</p>
                                <p class="text-xs text-ink/40">{{ $listing->area }}, {{ $listing->state }}</p>
                                <x-price :amount="$listing->published_price" period="yr" class="text-sm mt-1 block" />
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>

        <div class="space-y-5">
            <x-panel>
                <p class="font-bold text-navy text-sm mb-1">Saved searches</p>
                <p class="text-xs text-ink/40 mb-3">Get an email when a new home matches</p>

                @forelse ($savedSearches as $search)
                    <div class="flex items-center justify-between py-3 border-b border-navy-100 last:border-0">
                        <div>
                            <p class="text-sm font-medium text-navy">{{ $search->label }}</p>
                            <p class="text-xs text-ink/40">{{ $search->new_matches_count }} new matches this week</p>
                        </div>

                        <form method="POST" action="{{ route('tenant.searches.toggle', $search) }}">
                            @csrf @method('PATCH')
                            <button type="submit" class="relative inline-flex items-center" aria-label="Toggle email alerts">
                                <span @class([
                                    'w-9 h-5 rounded-full transition-colors block',
                                    'bg-navy' => $search->email_alerts,
                                    'bg-navy-100' => ! $search->email_alerts,
                                ])></span>
                                <span @class([
                                    'absolute top-0.5 w-4 h-4 bg-white rounded-full transition-transform',
                                    'left-0.5 translate-x-4' => $search->email_alerts,
                                    'left-0.5' => ! $search->email_alerts,
                                ])></span>
                            </button>
                        </form>
                    </div>
                @empty
                    <p class="text-sm text-ink/40 py-2">No saved searches yet.</p>
                @endforelse
            </x-panel>

            <x-panel>
                <p class="font-bold text-navy text-sm mb-3">Recent messages</p>

                @forelse ($recentEnquiries as $enquiry)
                    <a href="{{ route('enquiries.show', $enquiry) }}"
                       class="flex items-center gap-3 -mx-1 px-1 py-2 rounded-lg hover:bg-navy-50">
                        <div class="w-9 h-9 rounded-full bg-brandblue-100 text-brandblue-700 flex items-center justify-center text-xs font-semibold shrink-0">
                            {{ $enquiry->owner->initials() }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-medium text-navy truncate">{{ $enquiry->owner->display_name }}</p>
                            <p class="text-xs text-ink/40 truncate">{{ $enquiry->latestMessage?->body }}</p>
                        </div>
                    </a>
                @empty
                    <p class="text-sm text-ink/40">No messages yet.</p>
                @endforelse
            </x-panel>
        </div>
    </div>
</x-app-layout>
