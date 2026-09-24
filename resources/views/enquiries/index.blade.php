{{--
    resources/views/enquiries/index.blade.php

    Routes:
        Route::get('/messages', ...)->name('enquiries.index');
        Route::get('/messages/{enquiry}', ...)->name('enquiries.show');
        Route::post('/messages/{enquiry}', ...)->name('messages.store');
        Route::post('/messages/{enquiry}/share-contact', ...)->name('enquiries.share-contact');

    Works for BOTH owner and tenant — the only difference is whose name shows
    in the header and who can click "Share contact" (owner only, per FR-06).

    There is deliberately no delete-message route: messages are immutable for
    the audit trail, and the safest way to guarantee that is to never build
    the endpoint.
--}}
<x-app-layout>
    <x-slot name="title">{{ auth()->user()->role === 'owner' ? 'Enquiries' : 'Messages' }}</x-slot>
    <x-slot name="subtitle">
        {{ $enquiries->count() }} conversations · {{ $unreadCount }} unread
    </x-slot>

    <x-panel padded="false" class="flex h-[calc(100vh-160px)] overflow-hidden">

        {{-- Thread list --}}
        <div class="w-80 border-r border-navy-100 shrink-0 overflow-y-auto hidden md:block">
            <div class="p-4 border-b border-navy-100">
                <x-input type="text" placeholder="Search messages" class="w-full" />
            </div>

            @foreach ($enquiries as $enquiry)
                @php
                    $counterpart = auth()->user()->role === 'owner' ? $enquiry->tenant : $enquiry->owner;
                @endphp

                <a href="{{ route('enquiries.show', $enquiry) }}"
                   class="block px-4 py-3.5 border-b border-navy-100 {{ $activeEnquiry?->is($enquiry) ? 'bg-navy-50' : 'hover:bg-navy-50/50' }}">
                    <div class="flex items-center justify-between gap-2">
                        <p class="text-sm font-semibold text-navy truncate">{{ $counterpart->display_name }}</p>
                        <span class="text-[11px] text-ink/40 shrink-0">
                            {{ $enquiry->latestMessage?->created_at->diffForHumans(short: true) }}
                        </span>
                    </div>
                    <p class="text-xs text-ink/50 truncate mt-0.5">{{ $enquiry->property->title }}</p>
                    <div class="flex items-center justify-between gap-2 mt-1">
                        <p class="text-xs text-ink/50 truncate">{{ $enquiry->latestMessage?->body }}</p>
                        @if ($enquiry->hasUnreadFor(auth()->user()))
                            <span class="w-2 h-2 rounded-full bg-brandblue shrink-0"></span>
                        @endif
                    </div>
                </a>
            @endforeach
        </div>

        {{-- Active thread --}}
        <div class="flex-1 flex flex-col min-w-0">
            @if ($activeEnquiry)
                @php
                    $counterpart = auth()->user()->role === 'owner' ? $activeEnquiry->tenant : $activeEnquiry->owner;
                @endphp

                <div class="flex items-center justify-between px-5 py-4 border-b border-navy-100">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 rounded-full bg-brandblue-100 text-brandblue-700 flex items-center justify-center text-sm font-semibold">
                            {{ $counterpart->initials() }}
                        </div>
                        <div>
                            <p class="font-semibold text-navy text-sm">{{ $counterpart->display_name }}</p>
                            <p class="text-xs text-ink/40">Re: {{ $activeEnquiry->property->title }}</p>
                        </div>
                    </div>

                    @if ($activeEnquiry->contact_shared)
                        <span class="text-xs font-medium text-success bg-success/10 rounded-full px-3 py-1">
                            Contact shared
                        </span>
                    @else
                        <span class="text-xs font-medium text-ink/40 border border-navy-100 rounded-full px-3 py-1">
                            Contact hidden
                        </span>
                    @endif
                </div>

                <div class="flex-1 overflow-y-auto p-5 space-y-4 bg-canvas">
                    @foreach ($activeEnquiry->messages as $message)
                        @php $mine = $message->sender_id === auth()->id(); @endphp

                        <div class="flex {{ $mine ? 'justify-end' : 'justify-start' }}">
                            <div class="max-w-xs sm:max-w-sm">
                                <div @class([
                                    'rounded-2xl px-4 py-2.5 text-sm leading-relaxed',
                                    'bg-navy text-white rounded-br-sm' => $mine,
                                    'bg-white border border-navy-100 text-ink rounded-bl-sm' => ! $mine,
                                ])>
                                    {{ $message->body }}
                                </div>
                                <p class="text-[11px] text-ink/30 mt-1 {{ $mine ? 'text-right' : '' }}">
                                    {{ $message->created_at->format('g:i A') }}
                                </p>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-navy-100 p-4">
                    @if (auth()->user()->role === 'owner' && ! $activeEnquiry->contact_shared)
                        <form method="POST" action="{{ route('enquiries.share-contact', $activeEnquiry) }}"
                              class="bg-navy-50 border border-navy-100 rounded-xl p-3 flex items-center justify-between gap-3 mb-3">
                            @csrf
                            <p class="text-xs text-ink/60">Ready to share your phone number and exact address?</p>
                            <button type="submit" class="text-xs font-semibold text-navy whitespace-nowrap hover:underline">
                                Share contact
                            </button>
                        </form>
                    @endif

                    <form method="POST" action="{{ route('messages.store', $activeEnquiry) }}" class="flex items-center gap-2">
                        @csrf
                        <x-input name="body" type="text" placeholder="Type a message" class="flex-1" required />
                        <x-button class="!px-4 !py-2.5">Send</x-button>
                    </form>
                </div>
            @else
                <div class="flex-1 flex items-center justify-center text-sm text-ink/40">
                    Select a conversation to start reading
                </div>
            @endif
        </div>
    </x-panel>
</x-app-layout>
