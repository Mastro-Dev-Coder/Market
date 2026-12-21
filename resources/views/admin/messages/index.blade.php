@extends('layouts.admin')

@section('title', 'Messaggi')
@section('heading', 'Messaggi')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Messaggi</h1>
            <p class="mt-1.5 text-sm text-ink-500">Consulta in sola lettura tutte le conversazioni tra acquirenti e venditori. Utile per verificare segnalazioni e controversie.</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-3 gap-3 sm:gap-4">
        <div class="card p-4 sm:p-5">
            <p class="text-xs font-medium text-ink-400">Conversazioni</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-ink-950">{{ $stats['conversations'] }}</p>
        </div>
        <div class="card p-4 sm:p-5">
            <p class="text-xs font-medium text-ink-400">Messaggi totali</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-ink-950">{{ $stats['messages'] }}</p>
        </div>
        <div class="card p-4 sm:p-5">
            <p class="text-xs font-medium text-ink-400">Non ancora letti</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-brand-600">{{ $stats['unread'] }}</p>
        </div>
    </div>

    <form method="GET" action="{{ route('admin.messages.index') }}" class="card mt-4 flex flex-col gap-2 p-4 sm:flex-row sm:items-center">
        <div class="relative flex-1">
            <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" />
            <label for="q" class="sr-only">Cerca nelle conversazioni</label>
            <input id="q" type="search" name="q" value="{{ $q }}" placeholder="Cerca per annuncio, partecipante, email o testo del messaggio..." class="input !py-2.5 !pl-10">
        </div>
        <button type="submit" class="btn-dark !py-2.5">Cerca</button>
        @if ($q !== '')
            <a href="{{ route('admin.messages.index') }}" class="btn-ghost !py-2.5">Reset</a>
        @endif
    </form>

    <div class="mt-4 space-y-3">
        @forelse ($conversations as $conversation)
            @php
                $conversationListing = $conversation->listing;
                $listingStatusClasses = match ($conversationListing?->status) {
                    'sold' => 'badge-ink',
                    'reserved' => 'badge-amber',
                    'suspended' => 'badge-red',
                    default => 'badge-mint',
                };
            @endphp
            <details class="group card overflow-hidden">
                <summary class="flex cursor-pointer flex-col gap-4 p-4 transition hover:bg-ink-50/50 sm:flex-row sm:items-center sm:p-5">
                    <div class="flex min-w-0 flex-1 items-center gap-4">
                        @if ($conversationListing)
                            <div class="h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-ink-100">
                                <img src="{{ $conversationListing->image_url }}" alt="" class="h-full w-full object-cover">
                            </div>
                        @endif
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <p class="truncate font-semibold text-ink-950">{{ $conversationListing?->title ?? 'Annuncio eliminato' }}</p>
                                @if ($conversationListing)
                                    <span class="{{ $listingStatusClasses }}">{{ $conversationListing->status_label }}</span>
                                @endif
                            </div>
                            <p class="mt-1 flex flex-wrap items-center gap-x-2 gap-y-1 text-xs text-ink-500">
                                <span class="font-semibold text-ink-700">Acquirente:</span> {{ $conversation->buyer->name }}
                                <x-icon name="arrow-right" class="h-3.5 w-3.5 text-ink-300" />
                                <span class="font-semibold text-ink-700">Venditore:</span> {{ $conversation->seller->name }}
                            </p>
                            <p class="mt-1 line-clamp-1 text-xs text-ink-400">
                                Ultimo messaggio: {{ $conversation->latestMessage?->body }}
                            </p>
                        </div>
                    </div>
                    <div class="flex shrink-0 items-center gap-3 sm:flex-col sm:items-end sm:gap-1">
                        <span class="badge-soft"><x-icon name="message" class="h-3 w-3" /> {{ $conversation->messages_count }} messaggi</span>
                        <span class="text-[11px] text-ink-400">{{ $conversation->last_message_at?->format('d/m/Y H:i') }}</span>
                    </div>
                    <span class="grid h-9 w-9 shrink-0 place-items-center self-end rounded-full bg-ink-100 text-ink-600 transition group-open:rotate-180 sm:self-center">
                        <x-icon name="chevron-down" class="h-4 w-4" />
                    </span>
                </summary>

                <div class="border-t border-ink-100 bg-ink-50/40">
                    @forelse ($conversation->messages as $message)
                        <div class="flex items-start gap-3 border-b border-ink-100 px-4 py-3.5 last:border-b-0 sm:px-5">
                            <x-avatar :user="$message->sender" class="h-8 w-8" text="text-[10px]" />
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2 text-xs">
                                    <span class="font-semibold text-ink-900">{{ $message->sender->name }}</span>
                                    <span class="badge-soft">{{ $message->sender_id === $conversation->seller_id ? 'Venditore' : 'Acquirente' }}</span>
                                    <span class="text-ink-400">{{ $message->created_at->format('d/m/Y H:i') }}</span>
                                    @if ($message->read_at)
                                        <span class="inline-flex items-center gap-1 text-mint-700"><x-icon name="check" class="h-3 w-3" /> letto</span>
                                    @else
                                        <span class="text-ink-400">non letto</span>
                                    @endif
                                </div>
                                <p class="mt-1.5 whitespace-pre-line text-sm leading-relaxed text-ink-700">{{ $message->body }}</p>
                            </div>
                        </div>
                    @empty
                        <p class="px-5 py-6 text-center text-sm text-ink-400">Nessun messaggio in questa conversazione.</p>
                    @endforelse

                    <div class="flex flex-wrap items-center justify-between gap-3 px-4 py-3 text-xs text-ink-400 sm:px-5">
                        <span>Conversazione #{{ $conversation->id }} · creata il {{ $conversation->created_at->format('d/m/Y') }}</span>
                        @if ($conversationListing && $conversationListing->status !== 'suspended')
                            <a href="{{ route('listings.show', $conversationListing) }}" target="_blank" class="inline-flex items-center gap-1.5 font-semibold text-brand-600 hover:underline">
                                Apri annuncio <x-icon name="external-link" class="h-3.5 w-3.5" />
                            </a>
                        @endif
                    </div>
                </div>
            </details>
        @empty
            <div class="card px-6 py-14 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-ink-100 text-ink-400"><x-icon name="chat" class="h-6 w-6" /></span>
                <p class="mt-3 font-display text-lg font-bold text-ink-950">Nessuna conversazione trovata</p>
                <p class="mt-1 text-sm text-ink-500">{{ $q !== '' ? 'Prova a cambiare i termini di ricerca.' : 'Quando gli utenti inizieranno a scriversi, le conversazioni compariranno qui.' }}</p>
            </div>
        @endforelse
    </div>

    {{ $conversations->links('partials.pagination') }}
@endsection
