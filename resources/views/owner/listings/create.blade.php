{{--
    resources/views/owner/listings/create.blade.php

    Routes:
        Route::get('/owner/listings/create', ...)->name('listings.create');
        Route::post('/owner/listings', ...)->name('owner.listings.store');

    The declared_rent field is the rent ceiling. Per the build guide (Part Two),
    validation must live in a FormRequest + a model guard + a DB CHECK
    constraint — the `max` attribute below is a convenience for the user, NOT
    a security control. A crafted POST bypasses it entirely.
--}}
<x-app-layout>
    <x-slot name="title">Add a listing</x-slot>
    <x-slot name="subtitle">Fill in details below — you can save a draft anytime</x-slot>

    <form method="POST" action="{{ route('owner.listings.store') }}" enctype="multipart/form-data">
        @csrf

        <div class="max-w-3xl space-y-5">

            <x-validation-errors class="mb-2" />

            <x-form-section-card step="1" title="Basic details" subtitle="What kind of home is this?">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div class="sm:col-span-2">
                        <x-label for="title" value="Listing title" />
                        <x-input id="title" name="title" type="text" :value="old('title')"
                                     placeholder="e.g. 2 Bedroom Flat, Okpanam Road"
                                     class="block mt-1.5 w-full" required />
                    </div>

                    <div>
                        <x-label for="type" value="Property type" />
                        <select id="type" name="type" class="block mt-1.5 w-full border-navy-100 focus:border-brandblue focus:ring-brandblue rounded-lg shadow-sm text-sm">
                            @foreach (['flat' => 'Flat', 'self-contain' => 'Self-contain', 'bungalow' => 'Bungalow', 'duplex' => 'Duplex', 'room' => 'Room'] as $value => $label)
                                <option value="{{ $value }}" @selected(old('type') === $value)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>

                    @foreach (['bedrooms' => 'Bedrooms', 'bathrooms' => 'Bathrooms', 'toilets' => 'Toilets'] as $field => $label)
                        <div>
                            <x-label for="{{ $field }}" value="{{ $label }}" />
                            <x-input id="{{ $field }}" name="{{ $field }}" type="number" min="0" max="20"
                                         :value="old($field)" class="block mt-1.5 w-full" required />
                        </div>
                    @endforeach
                </div>
            </x-form-section-card>

            <x-form-section-card step="2" title="Location" subtitle="Pick your state, then LGA, then area">
                <div class="grid sm:grid-cols-3 gap-4">
                    <div>
                        <x-label for="state" value="State" />
                        <select id="state" name="state" class="block mt-1.5 w-full border-navy-100 focus:border-brandblue focus:ring-brandblue rounded-lg shadow-sm text-sm">
                            @foreach ($states as $state)
                                <option value="{{ $state->id }}" @selected(old('state') == $state->id)>{{ $state->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <x-label for="lga" value="LGA" />
                        <select id="lga" name="lga" class="block mt-1.5 w-full border-navy-100 focus:border-brandblue focus:ring-brandblue rounded-lg shadow-sm text-sm">
                            {{-- Populated by JS on state change, hitting a small /api/lgas/{state} endpoint --}}
                        </select>
                    </div>

                    <div>
                        <x-label for="area" value="Area / street" />
                        <x-input id="area" name="area" type="text" :value="old('area')"
                                     placeholder="Okpanam Road" class="block mt-1.5 w-full" required />
                    </div>
                </div>
            </x-form-section-card>

            <x-form-section-card step="3" title="Rent" subtitle="This becomes your rent ceiling — no listing can ever show above it">
                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <x-label for="declared_rent" value="Declared annual rent" />
                        <div class="relative mt-1.5">
                            <span class="absolute left-3.5 top-1/2 -translate-y-1/2 text-ink/40 text-sm">₦</span>
                            <x-input id="declared_rent" name="declared_rent" type="number" min="50000"
                                         :value="old('declared_rent')" class="block w-full !pl-8 font-mono" required />
                        </div>
                    </div>

                    <div>
                        <x-label for="available_from" value="Availability date" />
                        <x-input id="available_from" name="available_from" type="date"
                                     :value="old('available_from')" class="block mt-1.5 w-full" required />
                    </div>
                </div>

                <p class="text-xs text-ink/40 mt-3 bg-navy-50 rounded-lg px-3.5 py-2.5">
                    HouseBridge will never let this listing be shown to tenants above this price.
                </p>
            </x-form-section-card>

            <x-form-section-card step="4" title="Features" subtitle="Select everything that applies">
                <div class="flex flex-wrap gap-2">
                    @foreach (['24hr water', 'Generator', 'BQ', 'Security', 'Tiled compound', 'Parking'] as $feature)
                        <label class="flex items-center gap-2 text-sm border border-navy-100 rounded-lg px-3 py-2 cursor-pointer has-[:checked]:border-navy has-[:checked]:bg-navy-50">
                            <input type="checkbox" name="features[]" value="{{ $feature }}"
                                   @checked(in_array($feature, (array) old('features')))
                                   class="rounded border-navy-100 text-brandblue focus:ring-brandblue">
                            {{ $feature }}
                        </label>
                    @endforeach
                </div>
            </x-form-section-card>

            <x-form-section-card step="5" title="Photos" subtitle="3–10 photos · first photo becomes the thumbnail">
                <input type="file" name="photos[]" multiple accept="image/*"
                       class="block w-full text-sm text-ink/60 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-navy-50 file:text-navy hover:file:bg-navy-100">
                <p class="text-xs text-ink/40 mt-2">Minimum 3 photos required before you can submit for review.</p>
            </x-form-section-card>

            <div class="flex items-center justify-end gap-3 pb-8">
                <button type="submit" name="action" value="draft" class="text-sm font-medium text-ink/60 px-5 py-2.5">
                    Save as draft
                </button>
                <x-button type="submit" name="action" value="submit" class="!px-6 !py-2.5">
                    Submit for review
                </x-button>
            </div>
        </div>
    </form>
</x-app-layout>
