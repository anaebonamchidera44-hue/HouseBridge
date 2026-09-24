{{--
    resources/views/admin/dashboard.blade.php

    Routes (all behind an admin middleware group):
        Route::middleware(['auth', 'role:admin'])->prefix('admin')->group(function () {
            Route::get('/', [AdminDashboardController::class, 'index'])->name('admin.stats');
            Route::post('/verifications/{verification}/approve', ...)->name('admin.verifications.approve');
            Route::post('/verifications/{verification}/reject',  ...)->name('admin.verifications.reject');
            Route::post('/reports/{report}/dismiss',  ...)->name('admin.reports.dismiss');
            Route::post('/listings/{property}/takedown', ...)->name('admin.listings.takedown');
        });
--}}
<x-app-layout>
    <x-slot name="title">Platform overview</x-slot>
    <x-slot name="subtitle">Moderation and platform health</x-slot>

    <div class="grid grid-cols-2 lg:grid-cols-4 gap-4 mb-8">
        <x-stat-card label="New listings today" :value="$stats['new_listings_today']" />
        <x-stat-card label="Verified owners"    :value="$stats['verified_owners']" />
        <x-stat-card label="Total tenants"      :value="$stats['total_tenants']" />
        <x-stat-card label="Active enquiries"   :value="$stats['active_enquiries']" />
    </div>

    {{-- KYC review queue --}}
    <x-panel padded="false" class="mb-6">
        <div class="flex items-center justify-between p-5 border-b border-navy-100">
            <p class="font-bold text-navy">KYC review queue</p>
            <span class="text-xs font-medium text-gold bg-gold-50 px-2.5 py-1 rounded-full">
                {{ $pendingVerifications->count() }} pending
            </span>
        </div>

        <div class="overflow-x-auto px-5">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs text-ink/40 border-b border-navy-100">
                        <th class="py-3 font-medium">Owner</th>
                        <th class="py-3 font-medium">Document</th>
                        <th class="py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($pendingVerifications as $verification)
                        <tr class="border-b border-navy-100 last:border-0">
                            <td class="py-3.5 pr-4">
                                <p class="font-medium text-navy text-sm">{{ $verification->user->name }}</p>
                                <p class="text-xs text-ink/40">Submitted {{ $verification->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="py-3.5 pr-4 text-sm text-ink/60">
                                <a href="{{ route('admin.verifications.document', $verification) }}"
                                   class="text-brandblue hover:underline">
                                    {{ $verification->document_type }}
                                </a>
                            </td>
                            <td class="py-3.5 text-right space-x-2 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.verifications.reject', $verification) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-ink/50 hover:text-danger px-3 py-1.5 border border-navy-100 rounded-lg">
                                        Reject
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.verifications.approve', $verification) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-white bg-success hover:bg-success/90 px-3 py-1.5 rounded-lg">
                                        Approve
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center text-sm text-ink/40">Queue is clear.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4"></div>
    </x-panel>

    {{-- Reported listings --}}
    <x-panel padded="false">
        <div class="flex items-center justify-between p-5 border-b border-navy-100">
            <p class="font-bold text-navy">Reported listings</p>
            <span class="text-xs font-medium text-danger bg-danger/10 px-2.5 py-1 rounded-full">
                {{ $reports->count() }} flagged
            </span>
        </div>

        <div class="overflow-x-auto px-5">
            <table class="w-full text-left">
                <thead>
                    <tr class="text-xs text-ink/40 border-b border-navy-100">
                        <th class="py-3 font-medium">Listing</th>
                        <th class="py-3 font-medium">Reason</th>
                        <th class="py-3"></th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($reports as $report)
                        <tr class="border-b border-navy-100 last:border-0">
                            <td class="py-3.5 pr-4">
                                <p class="font-medium text-navy text-sm">{{ $report->property->title }}</p>
                                <p class="text-xs text-ink/40">Reported by {{ $report->reporter->display_name }}</p>
                            </td>
                            <td class="py-3.5 pr-4 text-sm text-ink/60">{{ $report->reason }}</td>
                            <td class="py-3.5 text-right space-x-2 whitespace-nowrap">
                                <form method="POST" action="{{ route('admin.reports.dismiss', $report) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-ink/50 px-3 py-1.5 border border-navy-100 rounded-lg">
                                        Dismiss
                                    </button>
                                </form>
                                <form method="POST" action="{{ route('admin.listings.takedown', $report->property) }}" class="inline">
                                    @csrf
                                    <button type="submit" class="text-xs font-semibold text-white bg-danger hover:bg-danger/90 px-3 py-1.5 rounded-lg">
                                        Take down
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="3" class="py-8 text-center text-sm text-ink/40">No reports to review.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        <div class="p-4"></div>
    </x-panel>
</x-app-layout>
