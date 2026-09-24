{{--
    resources/views/listings/search.blade.php

    Route:
        Route::get('/listings', [ListingSearchController::class, 'index'])
            ->name('listings.search');

    Controller should return $listings as a paginator, and pass through the
    current filter values so the form repopulates on reload. Filters live in
    the query string (per the build guide, Phase 4) so searches are
    shareable and bookmarkable.
--}}
<x-guest-layout>
    <x-slot name="title">Search Listings</x-slot>

    <div class="max-w-6xl mx-auto px-5 sm:px-8 py-8">

        {{-- Keyword / location bar --}}
        <form method="GET" action="{{ route('listings.search') }}"
              class="bg-white rounded-xl border border-navy-100 p-2 flex flex-col sm:flex-row gap-2 mb-6">
            <div class="flex-1 flex items-center gap-2 px-3 py-2">
                <x-input name="q" type="text" value="{{ request('q') }}"
                             placeholder="Area, e.g. Asaba, Delta State"
                             class="w-full !border-0 !shadow-none !ring-0 p-0 text-sm" />
            </div>
            <x-button type="submit">Update search</x-button>
        </form>

        <div class="grid grid-cols-1 lg:grid-cols-[240px_1fr] gap-8">

            {{-- Filters --}}
            <aside class="hidden lg:block">
                <form method="GET" action="{{ route('listings.search') }}" id="filters">
                    <input type="hidden" name="q" value="{{ request('q') }}">

                    <x-panel padded="false" class="px-4">
                        <div class="py-4 border-b border-navy-100 flex items-center justify-between">
                            <p class="font-bold text-navy text-sm">Filters</p>
                            <a href="{{ route('listings.search', ['q' => request('q')]) }}"
                               class="text-xs text-brandblue font-medium hover:underline">Reset</a>
                        </div>

                        <div class="py-4 border-b border-navy-100">
                            <p class="text-sm font-semibold text-navy mb-3">Property type</p>
                            <div class="space-y-2">
                                @foreach (['flat' => 'Flat', 'self-contain' => 'Self-contain', 'bungalow' => 'Bungalow', 'duplex' => 'Duplex', 'room' => 'Room'] as $value => $label)
                                    <label class="flex items-center gap-2 text-sm text-ink/70 cursor-pointer">
                                        <input type="checkbox" name="type[]" value="{{ $value }}"
                                               @checked(in_array($value, (array) request('type')))
                                               class="rounded border-navy-100 text-brandblue focus:ring-brandblue">
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="py-4 border-b border-navy-100">
                            <p class="text-sm font-semibold text-navy mb-3">Bedrooms</p>
                            <div class="space-y-2">
                                @foreach ([1, 2, 3, 4] as $beds)
                                    <label class="flex items-center gap-2 text-sm text-ink/70 cursor-pointer">
                                        <input type="checkbox" name="bedrooms[]" value="{{ $beds }}"
                                               @checked(in_array($beds, (array) request('bedrooms')))
                                               class="rounded border-navy-100 text-brandblue focus:ring-brandblue">
                                        {{ $beds === 4 ? '4+' : $beds }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="py-4 border-b border-navy-100">
                            <p class="text-sm font-semibold text-navy mb-3">Features</p>
                            <div class="space-y-2">
                                @foreach (['water' => '24hr water', 'generator' => 'Generator', 'bq' => 'BQ', 'security' => 'Security'] as $value => $label)
                                    <label class="flex items-center gap-2 text-sm text-ink/70 cursor-pointer">
                                        <input type="checkbox" name="features[]" value="{{ $value }}"
                                               @checked(in_array($value, (array) request('features')))
                                               class="rounded border-navy-100 text-brandblue focus:ring-brandblue">
                                        {{ $label }}
                                    </label>
                                @endforeach
                            </div>
                        </div>

                        <div class="py-4">
                            <label class="flex items-center gap-2 text-sm text-ink/70 cursor-pointer">
                                <input type="checkbox" name="verified_only" value="1"
                                       @checked(request('verified_only'))
                                       class="rounded border-navy-100 text-brandblue focus:ring-brandblue">
                                Verified owners only
                            </label>
                        </div>
                    </x-panel>

                    <x-button type="submit" class="w-full mt-3 justify-center">Apply filters</x-button>
                </form>
            </aside>

            {{-- Results --}}
            <div>
                <div class="flex items-center justify-between mb-5">
                    <p class="text-sm text-ink/60">
                        <span class="font-semibold text-navy">{{ $listings->total() }} homes</span>
                        @if(request('q')) in {{ request('q') }} @endif
                    </p>

                    <select name="sort" onchange="window.location = this.value"
                            class="text-sm border border-navy-100 rounded-lg px-3 py-1.5 text-ink/70 outline-none">
                        @foreach (['newest' => 'Newest first', 'price_asc' => 'Price: low to high', 'price_desc' => 'Price: high to low', 'enquiries' => 'Most enquired'] as $value => $label)
                            <option value="{{ request()->fullUrlWithQuery(['sort' => $value]) }}"
                                    @selected(request('sort', 'newest') === $value)>
                                {{ $label }}
                            </option>
                        @endforeach
                    </select>
                </div>

                @forelse ($listings as $listing)
                    @if ($loop->first)
                        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5">
                    @endif

                    <x-listing-card :listing="$listing" />

                    @if ($loop->last)
                        </div>
                    @endif
                @empty
                    <x-panel class="text-center py-16">
                        <p class="font-semibold text-navy">No listings match your search yet</p>
                        <p class="text-sm text-ink/50 mt-1.5">Try expanding your area or budget.</p>
                        <a href="{{ route('listings.search') }}"
                           class="inline-block mt-4 text-sm font-semibold text-brandblue hover:underline">
                            Reset filters
                        </a>
                    </x-panel>
                @endforelse

                <div class="mt-10">
                    {{ $listings->withQueryString()->links() }}
                </div>
            </div>
        </div>
    </div>
</x-guest-layout>
