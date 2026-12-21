@extends('layouts.app')

@section('title', 'Messaggi — Vicino')

@section('content')
    <div class="bg-ink-950 text-white">
        <div class="container-page py-9 lg:py-11">
            <p class="flex items-center gap-1.5 text-xs font-semibold text-brand-300">
                <x-icon name="message" class="h-4 w-4" /> Le tue trattative
            </p>
            <h1 class="mt-2 font-display text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">Messaggi</h1>
            <p class="mt-2 max-w-xl text-sm leading-relaxed text-white/65">Tutte le conversazioni con acquirenti e venditori, in un unico posto.</p>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        @if ($conversations->isEmpty())
            <x-empty-state icon="message" title="La tua casella è vuota" text="Quando scrivi a un venditore o qualcuno ti contatta per un annuncio, la conversazione comparirà qui.">
                <a href="{{ route('listings.index') }}" class="btn-primary btn-sm">Trova qualcosa che ti piace</a>
                <a href="{{ route('listings.mine') }}" class="btn-outline btn-sm">I miei annunci</a>
            </x-empty-state>
        @else
            <div class="space-y-3">
                @foreach ($conversations as $conversation)
                    @php
                        $userId = auth()->id();
                        $other = $conversation->otherParticipant($userId);
                        $isSeller = $conversation->seller_id === $other->id;
                        $listing = $conversation->listing;
                        $unread = $conversation->unread_count;
                    @endphp
                    <a href="{{ route('conversations.show', $conversation) }}" class="card flex flex-col gap-4 p-4 transition duration-200 hover:-translate-y-0.5 hover:border-ink-200 hover:shadow-card sm:flex-row sm:items-center sm:gap-5 sm:p-5 {{ $unread > 0 ? '!border-brand-200 bg-brand-50/30' : '' }}">
                        <div class="flex min-w-0 flex-1 items-center gap-3.5">
                            <div class="relative shrink-0">
                                <x-avatar :user="$other" class="h-12 w-12" />
                                @if ($unread > 0)
                                    <span class="absolute -right-1 -top-1 grid min-w-[20px] place-items-center rounded-full bg-brand-500 px-1 text-[10px] font-bold leading-5 text-white ring-2 ring-white">{{ $unread }}</span>
                                @endif
                            </div>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="truncate font-display text-lg font-bold leading-tight text-ink-950">{{ $other->name }}</p>
                                    <span class="badge-soft">{{ $isSeller ? 'Venditore' : 'Acquirente' }}</span>
                                </div>
                                <p class="mt-1 truncate text-sm {{ $unread > 0 ? 'font-semibold text-ink-800' : 'text-ink-500' }}">
                                    {{ $conversation->latestMessage?->body ?? 'Nessun messaggio' }}
                                </p>
                            </div>
                        </div>

                        <div class="flex items-center gap-3 border-t border-ink-100 pt-3 sm:w-72 sm:shrink-0 sm:border-l sm:border-t-0 sm:pl-5 sm:pt-0">
                            @if ($listing)
                                <div class="h-14 w-16 shrink-0 overflow-hidden rounded-xl bg-ink-100">
                                    <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" class="h-full w-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <p class="truncate text-xs font-semibold text-ink-800">{{ $listing->title }}</p>
                                    <p class="mt-1 font-display text-base font-extrabold {{ $listing->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $listing->price_label }}</p>
                                    <p class="mt-0.5 text-[11px] text-ink-400">{{ $conversation->last_message_at?->diffForHumans(short: true) }}</p>
                                </div>
                            @endif
                            <x-icon name="chevron-right" class="hidden h-4 w-4 shrink-0 text-ink-300 sm:block" />
                        </div>
                    </a>
                @endforeach
            </div>

            {{ $conversations->links('partials.pagination') }}
        @endif
    </div>
@endsection
