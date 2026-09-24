{{--
    resources/views/listings/show.blade.php

    Route:
        Route::get('/listings/{property:slug}', [ListingController::class, 'show'])
            ->name('listings.show');

    IMPORTANT (per the build guide, Phase 4): the controller must NOT pass the
    exact street address into this view before an enquiry exists. Send only
    area-level coordinates for the map. Withholding it in the blade alone
    isn't enough — it'd still be visible in the page source.
--}}
<x-guest-layout>
    <x-slot name="title">{{ $listing->title }}</x-slot>

    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-8">

        <a href="{{ url()->previous() }}" class="inline-flex items-center gap-1.5 text-sm text-ink/50 hover:text-navy mb-4">
            ← Back to search
        </a>

        {{-- Gallery --}}
        @if ($listing->photos->isNotEmpty())
            <div class="grid grid-cols-4 grid-rows-2 gap-2 rounded-xl overflow-hidden h-[420px] mb-8">
                <img src="{{ $listing->photos->first()->url }}" alt="{{ $listing->title }}"
                     class="col-span-2 row-span-2 w-full h-full object-cover">

                @foreach ($listing->photos->slice(1, 4) as $photo)
                    <div class="relative">
                        <img src="{{ $photo->url }}" alt="" class="w-full h-full object-cover">

                        @if ($loop->last && $listing->photos->count() > 5)
                            <button type="button"
                                    class="absolute inset-0 bg-ink/50 text-white text-sm font-semibold flex items-center justify-center hover:bg-ink/60">
                                View all {{ $listing->photos->count() }} photos
                            </button>
                        @endif
                    </div>
                @endforeach
            </div>
        @endif

        <div class="grid grid-cols-1 lg:grid-cols-[1fr_360px] gap-10">

            {{-- Main column --}}
            <div>
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <h1 class="text-2xl font-extrabold text-navy leading-tight">{{ $listing->title }}</h1>
                        <p class="text-ink/50 mt-1">{{ $listing->area }}, {{ $listing->state }}</p>
                    </div>

                    @auth
                        <form method="POST" action="{{ route('listings.save', $listing) }}">
                            @csrf
                            <button type="submit" class="text-ink/40 hover:text-brandblue shrink-0" aria-label="Save listing">
                                <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 3h12a1 1 0 011 1v17l-7-4-7 4V4a1 1 0 011-1z"/>
                                </svg>
                            </button>
                        </form>
                    @endauth
                </div>

                <div class="flex flex-wrap items-center gap-4 mt-5 text-sm text-ink/70">
                    <span>{{ $listing->bedrooms }} Bedrooms</span><span class="text-navy-100">|</span>
                    <span>{{ $listing->bathrooms }} Bathrooms</span><span class="text-navy-100">|</span>
                    <span>{{ ucfirst($listing->type) }}</span><span class="text-navy-100">|</span>
                    <span>Available {{ $listing->available_from->format('M j, Y') }}</span>
                </div>

                @if ($listing->features)
                    <div class="flex flex-wrap gap-2 mt-5">
                        @foreach ($listing->features as $feature)
                            <span class="text-xs font-medium text-ink/70 bg-navy-50 px-2.5 py-1.5 rounded-md">{{ $feature }}</span>
                        @endforeach
                    </div>
                @endif

                <hr class="my-8 border-navy-100">

                <h2 class="font-bold text-navy mb-3">About this home</h2>
                <p class="text-ink/70 leading-relaxed">{{ $listing->description }}</p>

                <hr class="my-8 border-navy-100">

                <h2 class="font-bold text-navy mb-3">Location</h2>
                <div class="h-56 rounded-xl bg-navy-50 border border-navy-100 flex items-center justify-center text-sm text-ink/40">
                    {{-- Embed the map here using area-level coords only --}}
                    Map preview — exact address shared after you message the owner
                </div>
            </div>

            {{-- Sidebar --}}
            <div class="space-y-5">
                <x-panel>
                    <x-price :amount="$listing->published_price" period="yr" class="text-2xl" />
                    <p class="text-xs text-ink/40 mt-1">
                        Owner-declared price — this platform never allows a listing above it.
                    </p>

                    @auth
                        <form method="POST" action="{{ route('enquiries.store', $listing) }}" class="mt-5">
                            @csrf
                            <x-button class="w-full justify-center !py-3">Message owner</x-button>
                        </form>
                    @else
                        <a href="{{ route('login') }}"
                           class="block w-full mt-5 bg-navy hover:bg-navy-800 text-white font-semibold text-sm rounded-lg py-3 text-center">
                            Log in to message owner
                        </a>
                    @endauth

                    <x-secondary-button class="w-full justify-center mt-2 !py-3">Share listing</x-secondary-button>
                </x-panel>

                <x-owner-card :owner="$listing->owner" />

                @auth
                    <form method="POST" action="{{ route('listings.report', $listing) }}" class="text-center">
                        @csrf
                        <button type="submit" class="text-xs text-ink/40 hover:text-danger underline">Report this listing</button>
                    </form>
                @endauth
            </div>
        </div>
    </div>
</x-guest-layout>
