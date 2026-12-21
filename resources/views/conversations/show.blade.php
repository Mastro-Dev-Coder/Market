@extends('layouts.app')

@section('title', 'Conversazione con '.$other->name.' — Vicino')

@php
    $me = auth()->user();
    $listing = $conversation->listing;
    $listingStatusClasses = match ($listing?->status) {
        'sold' => 'badge-ink',
        'reserved' => 'badge-amber',
        'suspended' => 'badge-red',
        default => 'badge-mint',
    };
@endphp

@section('content')
    <div class="container-page py-6 lg:py-8">
        <a href="{{ route('conversations.index') }}" class="inline-flex items-center gap-1.5 text-sm font-semibold text-ink-500 transition hover:text-ink-950">
            <x-icon name="arrow-left" class="h-4 w-4" /> Torna ai messaggi
        </a>

        <div class="mt-4 grid grid-cols-1 items-start gap-6 lg:grid-cols-[minmax(0,1fr)_330px]">
            {{-- Chat --}}
            <section class="card flex flex-col overflow-hidden" aria-label="Conversazione">
                <div class="flex items-center gap-3.5 border-b border-ink-100 bg-white px-5 py-4 sm:px-6">
                    <x-avatar :user="$other" class="h-11 w-11" />
                    <div class="min-w-0 flex-1">
                        <a href="{{ route('sellers.show', $other) }}" class="block truncate font-display text-lg font-bold leading-tight text-ink-950 transition hover:text-brand-600">{{ $other->name }}</a>
                        @if ($listing)
                            <a href="{{ $listing->status === 'suspended' ? '#' : route('listings.show', $listing) }}" class="mt-0.5 block truncate text-xs text-ink-500 transition hover:text-ink-800">
                                {{ $conversation->buyer_id === $me->id ? 'Stai chiedendo info per' : 'In vendita' }}: <span class="font-semibold">{{ $listing->title }}</span>
                            </a>
                        @endif
                    </div>
                    <span class="hidden items-center gap-1.5 rounded-full bg-mint-50 px-3 py-1.5 text-[11px] font-semibold text-mint-700 sm:inline-flex">
                        <x-icon name="lock" class="h-3.5 w-3.5" /> Conversazione privata
                    </span>
                </div>

                <div class="chat-pattern h-[56vh] min-h-[360px] max-h-[640px] overflow-y-auto p-5 sm:p-6" data-chat-scroll>
                    @forelse ($messages as $message)
                        @php
                            $mine = $message->sender_id === $me->id;
                            $showDate = $loop->first || $message->created_at->toDateString() !== $messages[$loop->index - 1]->created_at->toDateString();
                        @endphp

                        @if ($showDate)
                            <div class="my-5 flex items-center gap-3 first:mt-0">
                                <span class="h-px flex-1 bg-ink-200/70"></span>
                                <span class="rounded-full bg-white px-3 py-1 text-[11px] font-semibold text-ink-500 shadow-sm">{{ ucfirst($message->created_at->translatedFormat('l d F Y')) }}</span>
                                <span class="h-px flex-1 bg-ink-200/70"></span>
                            </div>
                        @endif

                        <div class="mb-3 flex items-end gap-2.5 {{ $mine ? 'flex-row-reverse' : '' }}">
                            @if (! $mine)
                                <x-avatar :user="$message->sender" class="h-8 w-8" text="text-[10px]" />
                            @endif
                            <div class="max-w-[82%] sm:max-w-[72%]">
                                <div class="rounded-2xl px-4 py-2.5 text-sm leading-relaxed shadow-sm {{ $mine ? 'rounded-br-md bg-brand-500 text-white' : 'rounded-bl-md border border-ink-100 bg-white text-ink-800' }}">
                                    <p class="whitespace-pre-line break-words">{{ $message->body }}</p>
                                    <p class="mt-1 text-right text-[10px] {{ $mine ? 'text-white/65' : 'text-ink-400' }}">{{ $message->created_at->format('H:i') }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="flex h-full flex-col items-center justify-center text-center">
                            <span class="grid h-14 w-14 place-items-center rounded-2xl bg-white text-brand-500 shadow-sm"><x-icon name="message" class="h-7 w-7" /></span>
                            <p class="mt-4 font-display text-lg font-bold text-ink-950">Ancora nessun messaggio</p>
                            <p class="mt-1 max-w-xs text-sm text-ink-500">Scrivi il primo messaggio qui sotto per iniziare la conversazione.</p>
                        </div>
                    @endforelse
                    <div id="ultimo"></div>
                </div>

                <form action="{{ route('conversations.reply', $conversation) }}" method="POST" class="border-t border-ink-100 bg-white p-3 sm:p-4">
                    @csrf
                    <div class="flex items-end gap-2">
                        <label for="reply-body" class="sr-only">Scrivi un messaggio</label>
                        <textarea id="reply-body" name="body" rows="1" required maxlength="2000" data-autogrow data-submit-on-enter class="input max-h-40 min-h-[48px] flex-1 resize-none !rounded-3xl !py-3.5" placeholder="Scrivi un messaggio... (Invio per inviare)">{{ old('body') }}</textarea>
                        <button type="submit" class="btn-primary grid h-12 w-12 shrink-0 place-items-center !p-0" aria-label="Invia messaggio">
                            <x-icon name="arrow-right" class="h-5 w-5" />
                        </button>
                    </div>
                    @error('body')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                    <p class="mt-2 px-1 text-[11px] leading-relaxed text-ink-400">Non condividere codici, password o dati bancari. Per la tua sicurezza, preferisci incontri di persona in luoghi pubblici.</p>
                </form>
            </section>

            {{-- Dettagli --}}
            <aside class="space-y-5">
                @if ($listing)
                    <div class="card overflow-hidden">
                        @if ($listing->status !== 'suspended')
                            <a href="{{ route('listings.show', $listing) }}" class="block aspect-[4/3] overflow-hidden bg-ink-100">
                                <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" class="h-full w-full object-cover transition duration-300 hover:scale-105">
                            </a>
                        @else
                            <div class="aspect-[4/3] overflow-hidden bg-ink-100">
                                <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" class="h-full w-full object-cover opacity-60">
                            </div>
                        @endif
                        <div class="p-5">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="{{ $listingStatusClasses }}">{{ $listing->status_label }}</span>
                                <span class="badge-soft">{{ $listing->condition_label }}</span>
                            </div>
                            <p class="mt-2.5 font-display text-lg font-bold leading-snug text-ink-950">{{ $listing->title }}</p>
                            <p class="mt-1.5 font-display text-2xl font-extrabold {{ $listing->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $listing->price_label }}</p>
                            <p class="mt-1.5 flex items-center gap-1.5 text-xs text-ink-500"><x-icon name="map-pin" class="h-3.5 w-3.5" /> {{ $listing->city }}, {{ $listing->region }}</p>
                            @if ($listing->status !== 'suspended')
                                <a href="{{ route('listings.show', $listing) }}" class="btn-outline btn-sm mt-4 w-full">Vedi l'annuncio</a>
                            @else
                                <p class="mt-4 rounded-2xl bg-red-50 px-4 py-3 text-xs font-medium text-red-700">Questo annuncio è stato sospeso dal team di Vicino.</p>
                            @endif
                        </div>
                    </div>
                @endif

                <div class="card p-5">
                    <div class="flex items-center gap-3">
                        <x-avatar :user="$other" class="h-12 w-12" />
                        <div class="min-w-0">
                            <p class="text-xs text-ink-400">{{ $conversation->buyer_id === $me->id ? 'Venditore' : 'Acquirente' }}</p>
                            <p class="truncate font-display text-lg font-bold leading-tight text-ink-950">{{ $other->name }}</p>
                        </div>
                    </div>
                    @if ($other->bio)
                        <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-ink-600">{{ $other->bio }}</p>
                    @endif
                    <a href="{{ route('sellers.show', $other) }}" class="btn-outline btn-sm mt-4 w-full">Vedi il profilo</a>
                </div>

                <div class="flex items-start gap-3 rounded-3xl border border-mint-200 bg-mint-50 p-5">
                    <x-icon name="shield" class="mt-0.5 h-5 w-5 shrink-0 text-mint-700" />
                    <div class="text-sm leading-relaxed text-ink-700">
                        <p class="font-bold text-ink-950">Una trattativa serena</p>
                        <p class="mt-1">Fissa l'incontro in un luogo pubblico. Controlla l'oggetto e paga solo alla consegna.</p>
                    </div>
                </div>
            </aside>
        </div>
    </div>
@endsection
