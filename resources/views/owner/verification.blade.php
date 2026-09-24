{{--
    resources/views/owner/verification.blade.php

    Routes:
        Route::get('/owner/verification', ...)->name('owner.verification');
        Route::post('/owner/verification', ...)->name('owner.verification.store');

    KYC documents must go to a PRIVATE disk (never the public one) — per the
    PRD's security requirements, they're only ever visible to admins
    reviewing them, never to tenants or other owners.
--}}
<x-app-layout>
    <x-slot name="title">Owner verification</x-slot>
    <x-slot name="subtitle">Required once before you can publish listings</x-slot>

    @php
        $verification = auth()->user()->ownerVerification;
        $status = $verification?->status ?? 'none';
    @endphp

    <div class="max-w-2xl space-y-5">

        <x-panel class="p-6">
            @if ($status !== 'none')
                <div class="flex items-center gap-3 mb-1">
                    <span @class([
                        'w-2 h-2 rounded-full',
                        'bg-gold'    => $status === 'pending',
                        'bg-success' => $status === 'approved',
                        'bg-danger'  => $status === 'rejected',
                        'bg-brandblue' => $status === 'more_info',
                    ])></span>
                    <p @class([
                        'text-sm font-semibold',
                        'text-gold'    => $status === 'pending',
                        'text-success' => $status === 'approved',
                        'text-danger'  => $status === 'rejected',
                        'text-brandblue' => $status === 'more_info',
                    ])>
                        {{ ['pending' => 'Pending review', 'approved' => 'Verified', 'rejected' => 'Rejected', 'more_info' => 'More information needed'][$status] }}
                    </p>
                </div>

                <p class="text-sm text-ink/50">
                    Submitted {{ $verification->created_at->format('M j, Y') }} · Usually reviewed within 24 hours
                </p>

                @if ($verification->admin_note)
                    <div class="mt-4 bg-navy-50 rounded-lg p-4 text-sm text-ink/70">
                        <span class="font-semibold text-navy">Note from our team:</span>
                        {{ $verification->admin_note }}
                    </div>
                @endif

                <hr class="my-6 border-navy-100">
            @endif

            <form method="POST" action="{{ route('owner.verification.store') }}" enctype="multipart/form-data" class="space-y-5">
                @csrf

                <x-validation-errors />

                <div class="grid sm:grid-cols-2 gap-4">
                    <div>
                        <x-label for="full_name" value="Full legal name" />
                        <x-input id="full_name" name="full_name" type="text"
                                     :value="old('full_name', auth()->user()->name)"
                                     class="block mt-1.5 w-full" required />
                    </div>

                    <div>
                        <x-label for="nin_bvn" value="NIN or BVN" />
                        <x-input id="nin_bvn" name="nin_bvn" type="text"
                                     placeholder="{{ $verification?->masked_nin ?? '' }}"
                                     class="block mt-1.5 w-full" required />
                    </div>
                </div>

                <div>
                    <x-label for="document" value="Supporting document" />
                    <p class="text-xs text-ink/40 mt-0.5 mb-2">
                        Utility bill, Certificate of Occupancy, or SCUML certificate
                    </p>
                    <input id="document" type="file" name="document" accept=".pdf,image/*"
                           class="block w-full text-sm text-ink/60 file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-navy-50 file:text-navy hover:file:bg-navy-100">
                </div>

                <div class="bg-navy-50 rounded-lg p-4 text-xs text-ink/60 leading-relaxed">
                    Your document is stored securely and is never shown to tenants or other owners.
                    It's only visible to HouseBridge admins reviewing your verification.
                </div>

                <div class="flex justify-end pt-2">
                    <x-button class="!px-6 !py-2.5">
                        {{ $status === 'none' ? 'Submit for verification' : 'Resubmit' }}
                    </x-button>
                </div>
            </form>
        </x-panel>

        {{-- Status timeline --}}
        <x-panel class="p-6">
            <p class="font-bold text-navy text-sm mb-4">Verification status</p>

            <div class="space-y-4">
                @php
                    $steps = [
                        ['label' => 'Documents submitted',        'done' => $status !== 'none'],
                        ['label' => 'Under admin review',          'done' => in_array($status, ['approved', 'rejected'])],
                        ['label' => 'Verified Owner badge granted','done' => $status === 'approved'],
                    ];
                @endphp

                @foreach ($steps as $i => $step)
                    <div class="flex items-start gap-3 {{ $step['done'] ? '' : 'opacity-40' }}">
                        <div @class([
                            'w-6 h-6 rounded-full flex items-center justify-center shrink-0 mt-0.5',
                            'bg-success text-white' => $step['done'],
                            'border-2 border-ink/20' => ! $step['done'],
                        ])>
                            @if ($step['done'])
                                <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"/>
                                </svg>
                            @endif
                        </div>
                        <p class="text-sm font-medium text-navy">{{ $step['label'] }}</p>
                    </div>
                @endforeach
            </div>
        </x-panel>
    </div>
</x-app-layout>
