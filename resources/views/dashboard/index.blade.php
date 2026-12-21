@extends('layouts.app')

@section('title', 'Dashboard — Vicino')

@php
    $user = auth()->user();
    $firstName = \Illuminate\Support\Str::before($user->name, ' ');
@endphp

@section('content')
    <div class="bg-ink-950 text-white">
        <div class="container-page flex flex-col gap-6 py-9 sm:flex-row sm:items-center sm:justify-between lg:py-11">
            <div class="flex items-center gap-4">
                <x-avatar :user="$user" class="h-16 w-16" text="text-xl" />
                <div>
                    <p class="text-xs font-semibold text-brand-300">La tua dashboard</p>
                    <h1 class="mt-1 font-display text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">Ciao, {{ $firstName }}.</h1>
                    <p class="mt-1.5 text-sm text-white/65">Ecco come stanno andando i tuoi annunci e le tue conversazioni.</p>
                </div>
            </div>
            <div class="flex flex-wrap gap-2.5">
                <a href="{{ route('listings.create') }}" class="btn-primary btn-sm">
                    <x-icon name="plus" class="h-4 w-4" /> Pubblica annuncio
                </a>
                <a href="{{ route('sellers.show', $user) }}" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20">
                    <x-icon name="eye" class="h-4 w-4" /> Profilo pubblico
                </a>
            </div>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        {{-- Statistiche --}}
        <div class="grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
            <a href="{{ route('listings.mine') }}" class="card group p-4 transition hover:-translate-y-0.5 hover:shadow-card sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-mint-100 text-mint-700"><x-icon name="tag" class="h-5 w-5" /></span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" />
                </div>
                <p class="mt-4 font-display text-3xl font-extrabold text-ink-950">{{ $stats['active'] }}</p>
                <p class="mt-1 text-xs font-medium text-ink-500">Annunci attivi <span class="text-ink-300">· {{ $stats['total'] }} totali</span></p>
            </a>
            <div class="card p-4 sm:p-5">
                <span class="grid h-10 w-10 place-items-center rounded-2xl bg-sky-100 text-sky-700"><x-icon name="eye" class="h-5 w-5" /></span>
                <p class="mt-4 font-display text-3xl font-extrabold text-ink-950">{{ number_format($stats['views'], 0, ',', '.') }}</p>
                <p class="mt-1 text-xs font-medium text-ink-500">Visualizzazioni totali</p>
            </div>
            <a href="{{ route('listings.mine') }}" class="card group p-4 transition hover:-translate-y-0.5 hover:shadow-card sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-brand-50 text-brand-500"><x-icon name="heart" class="h-5 w-5" /></span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" />
                </div>
                <p class="mt-4 font-display text-3xl font-extrabold text-ink-950">{{ $stats['favorites'] }}</p>
                <p class="mt-1 text-xs font-medium text-ink-500">Preferiti ricevuti</p>
            </a>
            <a href="{{ route('conversations.index') }}" class="card group p-4 transition hover:-translate-y-0.5 hover:shadow-card sm:p-5">
                <div class="flex items-center justify-between">
                    <span class="grid h-10 w-10 place-items-center rounded-2xl bg-amber-100 text-amber-700"><x-icon name="message" class="h-5 w-5" /></span>
                    <x-icon name="arrow-right" class="h-4 w-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" />
                </div>
                <p class="mt-4 font-display text-3xl font-extrabold {{ $stats['unread_messages'] > 0 ? 'text-brand-600' : 'text-ink-950' }}">{{ $stats['unread_messages'] }}</p>
                <p class="mt-1 text-xs font-medium text-ink-500">Messaggi non letti <span class="text-ink-300">· {{ $stats['conversations'] }} chat</span></p>
            </a>
        </div>

        <div class="mt-8 grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="min-w-0 space-y-8">
                {{-- Annunci recenti --}}
                <section class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4 sm:px-6">
                        <h2 class="font-display text-xl font-bold text-ink-950">I tuoi annunci recenti</h2>
                        <a href="{{ route('listings.mine') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 transition hover:text-brand-700">
                            Tutti <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    @forelse ($recentListings as $listing)
                        @php
                            $statusClasses = match ($listing->status) {
                                'sold' => 'badge-ink',
                                'reserved' => 'badge-amber',
                                'suspended' => 'badge-red',
                                default => 'badge-mint',
                            };
                        @endphp
                        <div class="flex items-center gap-4 border-b border-ink-100 px-5 py-4 last:border-b-0 sm:px-6">
                            <a href="{{ route('listings.show', $listing) }}" class="block h-16 w-20 shrink-0 overflow-hidden rounded-2xl bg-ink-100 sm:h-20 sm:w-28">
                                <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" class="h-full w-full object-cover">
                            </a>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <span class="{{ $statusClasses }}">{{ $listing->status_label }}</span>
                                    @if ($listing->is_featured_now)
                                        <span class="badge-soft"><x-icon name="sparkles" class="h-3 w-3 text-brand-500" /> Vetrina</span>
                                    @endif
                                </div>
                                <a href="{{ route('listings.show', $listing) }}" class="mt-1.5 block truncate font-semibold text-ink-900 transition hover:text-brand-600">{{ $listing->title }}</a>
                                <p class="mt-1 flex flex-wrap items-center gap-x-3 gap-y-1 text-xs text-ink-500">
                                    <span class="font-display text-sm font-extrabold {{ $listing->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $listing->price_label }}</span>
                                    <span class="inline-flex items-center gap-1"><x-icon name="eye" class="h-3.5 w-3.5" /> {{ $listing->views_count }}</span>
                                    <span class="inline-flex items-center gap-1"><x-icon name="heart" class="h-3.5 w-3.5" /> {{ $listing->favorites_count }}</span>
                                </p>
                            </div>
                            <a href="{{ route('listings.edit', $listing) }}" class="icon-btn shrink-0" aria-label="Modifica {{ $listing->title }}">
                                <x-icon name="edit" class="h-[18px] w-[18px]" />
                            </a>
                        </div>
                    @empty
                        <div class="px-5 py-10 text-center sm:px-6">
                            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-brand-50 text-brand-500"><x-icon name="tag" class="h-7 w-7" /></span>
                            <p class="mt-4 font-display text-lg font-bold text-ink-950">Ancora nessun annuncio</p>
                            <p class="mx-auto mt-1 max-w-sm text-sm text-ink-500">Metti in vendita qualcosa che non usi: basta una foto e una breve descrizione.</p>
                            <a href="{{ route('listings.create') }}" class="btn-primary btn-sm mt-5"><x-icon name="plus" class="h-4 w-4" /> Pubblica il primo annuncio</a>
                        </div>
                    @endforelse
                </section>

                {{-- Conversazioni recenti --}}
                <section class="card overflow-hidden">
                    <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4 sm:px-6">
                        <h2 class="font-display text-xl font-bold text-ink-950">Messaggi recenti</h2>
                        <a href="{{ route('conversations.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 transition hover:text-brand-700">
                            Tutti <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>

                    @forelse ($recentConversations as $conversation)
                        @php $other = $conversation->otherParticipant($user->id); @endphp
                        <a href="{{ route('conversations.show', $conversation) }}" class="flex items-center gap-3.5 border-b border-ink-100 px-5 py-4 transition last:border-b-0 hover:bg-ink-50/70 sm:px-6">
                            <x-avatar :user="$other" class="h-11 w-11" text="text-xs" />
                            <div class="min-w-0 flex-1">
                                <div class="flex items-center gap-2">
                                    <p class="truncate text-sm font-bold text-ink-950">{{ $other->name }}</p>
                                    <span class="shrink-0 text-[11px] text-ink-400">· {{ $conversation->last_message_at?->diffForHumans(short: true) }}</span>
                                </div>
                                <p class="mt-0.5 truncate text-xs text-ink-400">{{ $conversation->listing?->title }}</p>
                                <p class="mt-1 truncate text-sm {{ $conversation->unread_count > 0 ? 'font-semibold text-ink-900' : 'text-ink-500' }}">
                                    {{ $conversation->latestMessage?->body }}
                                </p>
                            </div>
                            @if ($conversation->unread_count > 0)
                                <span class="badge-brand shrink-0">{{ $conversation->unread_count }}</span>
                            @endif
                        </a>
                    @empty
                        <div class="px-5 py-10 text-center sm:px-6">
                            <span class="mx-auto grid h-14 w-14 place-items-center rounded-2xl bg-sky-50 text-sky-600"><x-icon name="message" class="h-7 w-7" /></span>
                            <p class="mt-4 font-display text-lg font-bold text-ink-950">Nessun messaggio, per ora</p>
                            <p class="mx-auto mt-1 max-w-sm text-sm text-ink-500">Quando scrivi a un venditore o qualcuno risponde a un tuo annuncio, troverai qui la conversazione.</p>
                            <a href="{{ route('listings.index') }}" class="btn-outline btn-sm mt-5">Sfoglia gli annunci</a>
                        </div>
                    @endforelse
                </section>
            </div>

            {{-- Colonna laterale --}}
            <aside class="min-w-0 space-y-5">
                <div class="card p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-display text-xl font-bold text-ink-950">Il tuo profilo</h2>
                        <span class="font-display text-2xl font-extrabold text-brand-500">{{ $profileCompletion }}%</span>
                    </div>
                    <div class="mt-3 h-2.5 overflow-hidden rounded-full bg-ink-100">
                        <div class="h-full rounded-full bg-gradient-to-r from-brand-400 to-brand-600 transition-all" style="width: {{ $profileCompletion }}%"></div>
                    </div>
                    <p class="mt-3 text-sm leading-relaxed text-ink-500">Un profilo completo convince di più chi deve fidarsi di te.</p>

                    <ul class="mt-4 space-y-2">
                        @foreach ($profileFields as $label => $done)
                            <li class="flex items-center gap-2.5 text-sm">
                                <span class="grid h-5 w-5 place-items-center rounded-full {{ $done ? 'bg-mint-100 text-mint-700' : 'bg-ink-100 text-ink-400' }}">
                                    <x-icon :name="$done ? 'check' : 'x'" class="h-3 w-3" />
                                </span>
                                <span class="{{ $done ? 'text-ink-700' : 'text-ink-400' }}">{{ $label }}</span>
                            </li>
                        @endforeach
                    </ul>

                    <a href="{{ route('profile.edit') }}" class="btn-dark btn-sm mt-5 w-full">
                        <x-icon name="settings" class="h-4 w-4" /> Personalizza il profilo
                    </a>
                </div>

                <div class="card p-6">
                    <div class="flex items-center justify-between gap-3">
                        <h2 class="font-display text-xl font-bold text-ink-950">La tua reputazione</h2>
                        <a href="{{ route('sellers.show', $user) }}#recensioni" class="text-xs font-semibold text-brand-600 hover:underline">Vedi</a>
                    </div>
                    <div class="mt-4 flex items-center gap-3">
                        <p class="font-display text-4xl font-extrabold text-ink-950">{{ $user->reviews_count > 0 ? number_format((float) $user->reviews_avg_rating, 1, ',', '.') : '—' }}</p>
                        <div>
                            <x-star-rating :rating="$user->reviews_avg_rating ?? 0" class="h-[18px] w-[18px]" />
                            <p class="mt-1 text-xs text-ink-500">{{ $user->reviews_count }} {{ $user->reviews_count === 1 ? 'recensione ricevuta' : 'recensioni ricevute' }}</p>
                        </div>
                    </div>

                    @if ($recentReviews->isNotEmpty())
                        <div class="mt-5 space-y-4 border-t border-ink-100 pt-4">
                            @foreach ($recentReviews as $review)
                                <div>
                                    <div class="flex items-center justify-between gap-2">
                                        <p class="truncate text-sm font-semibold text-ink-800">{{ $review->reviewer->name }}</p>
                                        <x-star-rating :rating="$review->rating" class="h-3.5 w-3.5" />
                                    </div>
                                    <p class="mt-1 line-clamp-2 text-xs leading-relaxed text-ink-500">{{ $review->body }}</p>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="mt-4 rounded-2xl bg-ink-50 px-4 py-3 text-xs leading-relaxed text-ink-500">Le recensioni arrivano dopo le prime trattative concluse. Continua così!</p>
                    @endif
                </div>

                <div class="rounded-3xl bg-ink-950 p-6 text-white">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-brand-300"><x-icon name="sparkles" class="h-5 w-5" /></span>
                    <h2 class="mt-4 font-display text-xl font-bold">Vuoi vendere più in fretta?</h2>
                    <p class="mt-2 text-sm leading-relaxed text-white/65">Metti in vetrina i tuoi annunci migliori: per 7 giorni saranno in evidenza nella home e tra i primi risultati.</p>
                    <a href="{{ route('listings.mine') }}" class="btn-white btn-sm mt-5">
                        Gestisci la vetrina <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </aside>
        </div>
    </div>
@endsection
