@extends('layouts.app')

@section('title', $listing->title.' — Vicino')
@section('meta_description', \Illuminate\Support\Str::limit($listing->description, 150))

@php
    $images = $listing->images;
    $mainImage = $images->first();
    $isInactive = in_array($listing->status, ['sold', 'reserved', 'suspended'], true);
    $sellerFirstName = \Illuminate\Support\Str::before($seller->name, ' ');
    $statusBadge = match ($listing->status) {
        'sold' => 'badge-ink',
        'reserved' => 'badge-amber',
        'suspended' => 'badge-red',
        default => 'badge-mint',
    };
@endphp

@section('content')
    <div class="container-page pt-6">
        <nav class="flex flex-wrap items-center gap-1.5 text-xs text-ink-400 sm:text-sm" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="transition hover:text-ink-900">Home</a>
            <x-icon name="chevron-right" class="h-3.5 w-3.5" />
            <a href="{{ route('listings.index', ['category' => $listing->category->slug]) }}" class="transition hover:text-ink-900">{{ $listing->category->name }}</a>
            <x-icon name="chevron-right" class="h-3.5 w-3.5" />
            <span class="line-clamp-1 max-w-[240px] text-ink-600 sm:max-w-md">{{ $listing->title }}</span>
        </nav>

        <div class="mt-5 flex flex-col gap-5 lg:flex-row lg:items-start lg:justify-between lg:gap-10">
            <div class="min-w-0 flex-1">
                <div class="flex flex-wrap items-center gap-2">
                    <a href="{{ route('listings.index', ['category' => $listing->category->slug]) }}" class="inline-flex items-center gap-1.5 rounded-full px-3 py-1.5 text-xs font-bold" style="background-color: color-mix(in srgb, {{ $listing->category->color }} 12%, white); color: {{ $listing->category->color }};">
                        <x-icon :name="$listing->category->icon" class="h-3.5 w-3.5" />
                        {{ $listing->category->name }}
                    </a>
                    @if ($listing->is_featured_now)
                        <span class="badge-brand"><x-icon name="sparkles" class="h-3 w-3" /> In vetrina</span>
                    @endif
                    @if ($isInactive)
                        <span class="{{ $statusBadge }}">{{ $listing->status_label }}</span>
                    @endif
                    @if ($isAdmin && ! $isOwner)
                        <a href="{{ route('admin.listings.index', ['q' => $listing->slug]) }}" class="badge-soft">Vista admin</a>
                    @endif
                    @if ($isOwner)
                        <span class="badge-soft">È il tuo annuncio</span>
                    @endif
                </div>

                <h1 class="mt-3 font-display text-3xl font-extrabold leading-[1.05] tracking-[-0.035em] text-ink-950 sm:text-4xl xl:text-[42px]">{{ $listing->title }}</h1>

                <div class="mt-4 flex flex-wrap items-center gap-x-5 gap-y-2 text-sm text-ink-500">
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="map-pin" class="h-4 w-4 text-ink-400" />
                        {{ $listing->city }}@if ($listing->postal_code), {{ $listing->postal_code }}@endif · {{ $listing->region }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="clock" class="h-4 w-4 text-ink-400" />
                        Pubblicato {{ $listing->published_at?->diffForHumans() }}
                    </span>
                    <span class="inline-flex items-center gap-1.5">
                        <x-icon name="eye" class="h-4 w-4 text-ink-400" />
                        {{ number_format($listing->views_count, 0, ',', '.') }} visualizzazioni
                    </span>
                </div>
            </div>

            <div class="flex shrink-0 flex-col gap-2.5 sm:flex-row sm:items-center sm:justify-between lg:flex-col lg:items-end lg:justify-start">
                <div class="lg:text-right">
                    <p class="font-display text-4xl font-extrabold leading-none tracking-[-0.04em] {{ $listing->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $listing->price_label }}</p>
                    <p class="mt-1.5 text-xs font-medium text-ink-500">
                        @if ($listing->is_free)
                            Gratis, ritiro a carico di chi lo prende
                        @elseif ($listing->negotiable)
                            Prezzo trattabile
                        @else
                            Prezzo non trattabile
                        @endif
                    </p>
                </div>
                @if (! $isOwner && ! $isInactive)
                    <a href="#contatta" class="btn-primary btn-sm lg:hidden">Contatta il venditore</a>
                @endif
            </div>
        </div>
    </div>

    <div class="container-page mt-7 grid grid-cols-1 items-start gap-8 pb-10 lg:grid-cols-[minmax(0,1fr)_370px] lg:gap-10">
        {{-- Colonna principale --}}
        <div class="min-w-0 space-y-6">
            {{-- Galleria --}}
            <div>
                <div class="overflow-hidden rounded-[32px] bg-ink-950 shadow-card" data-gallery tabindex="0" aria-label="Galleria foto dell'annuncio">
                    <div class="relative aspect-[4/3] sm:aspect-[16/11]">
                        <img src="{{ $mainImage?->url ?? asset('images/placeholder.svg') }}" alt="{{ $listing->title }}" class="h-full w-full object-cover" data-gallery-main>

                        <div class="pointer-events-none absolute left-4 top-4 flex flex-wrap gap-2">
                            @if ($listing->is_featured_now)
                                <span class="badge bg-white/95 text-ink-950 shadow-sm backdrop-blur"><x-icon name="sparkles" class="h-3 w-3 text-brand-500" /> In vetrina</span>
                            @endif
                            <span class="badge bg-ink-950/70 text-white backdrop-blur">{{ $listing->condition_label }}</span>
                            @if ($isInactive)
                                <span class="badge {{ $listing->status === 'reserved' ? 'bg-amber-400 text-ink-950' : 'bg-ink-950 text-white' }}">{{ $listing->status_label }}</span>
                            @endif
                        </div>

                        <form method="POST" action="{{ route('favorites.toggle', $listing) }}" class="absolute right-4 top-4 z-10" @auth data-favorite-form data-listing-id="{{ $listing->id }}" @endauth>
                            @csrf
                            <button type="submit" aria-pressed="{{ $isFavorited ? 'true' : 'false' }}" aria-label="{{ $isFavorited ? 'Rimuovi dai preferiti' : 'Salva nei preferiti' }}" class="grid h-11 w-11 place-items-center rounded-full bg-white/95 shadow-lg backdrop-blur transition hover:scale-110 {{ $isFavorited ? 'text-brand-500' : 'text-ink-600 hover:text-brand-500' }}">
                                <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="{{ $isFavorited ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7a4.3 4.3 0 0 1 7.5 3.3C19.5 15.9 12 20.5 12 20.5Z" />
                                </svg>
                            </button>
                        </form>

                        @if ($images->count() > 1)
                            <button type="button" data-gallery-prev class="absolute left-4 top-1/2 z-10 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-ink-900 shadow-lg backdrop-blur transition hover:scale-105 hover:bg-white" aria-label="Foto precedente">
                                <x-icon name="chevron-left" class="h-5 w-5" />
                            </button>
                            <button type="button" data-gallery-next class="absolute right-4 top-1/2 z-10 grid h-11 w-11 -translate-y-1/2 place-items-center rounded-full bg-white/90 text-ink-900 shadow-lg backdrop-blur transition hover:scale-105 hover:bg-white" aria-label="Foto successiva">
                                <x-icon name="chevron-right" class="h-5 w-5" />
                            </button>
                        @endif

                        <div class="absolute bottom-4 left-4 flex items-center gap-2">
                            @if ($favoritesCount > 0)
                                <span class="inline-flex items-center gap-1.5 rounded-full bg-ink-950/70 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur">
                                    <x-icon name="heart" class="h-3.5 w-3.5 text-brand-400" />
                                    {{ $favoritesCount }} {{ $favoritesCount === 1 ? 'persona lo ha salvato' : 'persone lo hanno salvato' }}
                                </span>
                            @endif
                        </div>

                        @if ($images->count() > 1)
                            <span class="absolute bottom-4 right-4 rounded-full bg-ink-950/70 px-3 py-1.5 text-xs font-semibold text-white backdrop-blur" data-gallery-counter>1 / {{ $images->count() }}</span>
                        @endif
                    </div>
                </div>

                @if ($images->count() > 1)
                    <div class="no-scrollbar mt-3 flex gap-2.5 overflow-x-auto pb-1">
                        @foreach ($images as $index => $image)
                            <button type="button" data-gallery-thumb data-src="{{ $image->url }}" data-alt="{{ $listing->title }} — foto {{ $index + 1 }}" aria-current="{{ $index === 0 ? 'true' : 'false' }}" aria-label="Mostra foto {{ $index + 1 }}" class="relative aspect-[4/3] w-24 shrink-0 overflow-hidden rounded-2xl ring-2 ring-offset-2 ring-offset-cream transition sm:w-28 {{ $index === 0 ? 'ring-brand-500' : 'ring-transparent opacity-60 hover:opacity-100' }}">
                                <img src="{{ $image->url }}" alt="" class="h-full w-full object-cover">
                            </button>
                        @endforeach
                    </div>
                @endif
            </div>

            @if ($isInactive)
                <div class="flex items-start gap-3 rounded-3xl border px-5 py-4 {{ $listing->status === 'reserved' ? 'border-amber-200 bg-amber-50 text-amber-900' : 'border-ink-200 bg-white text-ink-700' }}">
                    <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0" />
                    <p class="text-sm leading-relaxed">
                        @if ($listing->status === 'reserved')
                            Questo annuncio è <strong>riservato</strong>: il venditore ha già un accordo in corso con un altro interessato. Puoi comunque vedere i dettagli e cercare annunci simili.
                        @elseif ($listing->status === 'sold')
                            Questo annuncio è stato <strong>venduto</strong>. Dai un'occhiata agli annunci simili qui sotto.
                        @else
                            Questo annuncio non è al momento visibile al pubblico.
                        @endif
                    </p>
                </div>
            @endif

            {{-- Descrizione --}}
            <section class="card p-6 sm:p-7">
                <h2 class="font-display text-2xl font-bold text-ink-950">Descrizione</h2>
                <p class="mt-4 whitespace-pre-line text-[15px] leading-[1.75] text-ink-600">{{ $listing->description }}</p>
            </section>

            {{-- Dettagli --}}
            <section class="card p-6 sm:p-7">
                <h2 class="font-display text-2xl font-bold text-ink-950">Dettagli dell'annuncio</h2>
                <dl class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                    <div class="rounded-2xl bg-ink-50 p-4">
                        <dt class="text-xs font-medium text-ink-400">Categoria</dt>
                        <dd class="mt-1.5 flex items-center gap-1.5 text-sm font-semibold text-ink-900">
                            <span class="h-2 w-2 rounded-full" style="background-color: {{ $listing->category->color }};"></span>
                            {{ $listing->category->name }}
                        </dd>
                    </div>
                    <div class="rounded-2xl bg-ink-50 p-4">
                        <dt class="text-xs font-medium text-ink-400">Condizione</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-ink-900">{{ $listing->condition_label }}</dd>
                    </div>
                    <div class="rounded-2xl bg-ink-50 p-4">
                        <dt class="text-xs font-medium text-ink-400">Località</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-ink-900">{{ $listing->city }}</dd>
                    </div>
                    <div class="rounded-2xl bg-ink-50 p-4">
                        <dt class="text-xs font-medium text-ink-400">Spedizione</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-ink-900">{{ $listing->shipping ? 'Disponibile' : 'Solo ritiro a mano' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-ink-50 p-4">
                        <dt class="text-xs font-medium text-ink-400">Trattativa</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-ink-900">{{ $listing->negotiable ? 'Prezzo trattabile' : 'Prezzo fisso' }}</dd>
                    </div>
                    <div class="rounded-2xl bg-ink-50 p-4">
                        <dt class="text-xs font-medium text-ink-400">Riferimento</dt>
                        <dd class="mt-1.5 text-sm font-semibold text-ink-900">#{{ str_pad((string) $listing->id, 5, '0', STR_PAD_LEFT) }}</dd>
                    </div>
                </dl>
            </section>

            {{-- Sicurezza --}}
            <section class="flex flex-col gap-4 rounded-3xl border border-mint-200 bg-mint-50 p-6 sm:flex-row sm:items-start">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-mint-600 text-white">
                    <x-icon name="shield" class="h-5 w-5" />
                </span>
                <div>
                    <h2 class="font-display text-xl font-bold text-ink-950">Comprare in sicurezza</h2>
                    <ul class="mt-3 space-y-1.5 text-sm leading-relaxed text-ink-700">
                        <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-mint-600"></span> Incontra il venditore in un luogo pubblico e di giorno.</li>
                        <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-mint-600"></span> Controlla l'oggetto prima di pagare e non inviare caparre.</li>
                        <li class="flex gap-2"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-mint-600"></span> Diffida di prezzi troppo bassi o di chi chiede pagamenti strani.</li>
                    </ul>
                    <a href="{{ route('pages.safety') }}" class="link-brand mt-3 inline-flex items-center gap-1.5 text-sm">
                        Leggi tutti i consigli
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
            </section>
        </div>

        {{-- Colonna laterale --}}
        <aside class="space-y-5 lg:sticky lg:top-32">
            <div id="contatta" class="card scroll-mt-32 overflow-hidden">
                <div class="flex items-center gap-3 border-b border-ink-100 p-5">
                    <x-avatar :user="$seller" class="h-12 w-12" />
                    <div class="min-w-0 flex-1">
                        <p class="text-xs text-ink-400">Venduto da</p>
                        <a href="{{ route('sellers.show', $seller) }}" class="block truncate font-display text-lg font-bold leading-tight text-ink-950 transition hover:text-brand-600">{{ $seller->name }}</a>
                        <div class="mt-1 flex items-center gap-1.5 text-xs text-ink-500">
                            <x-star-rating :rating="$seller->reviews_avg_rating ?? 0" class="h-3.5 w-3.5" />
                            @if ($seller->reviews_count > 0)
                                <span class="font-semibold text-ink-700">{{ number_format((float) $seller->reviews_avg_rating, 1, ',', '.') }}</span>
                                <span>({{ $seller->reviews_count }} {{ $seller->reviews_count === 1 ? 'recensione' : 'recensioni' }})</span>
                            @else
                                <span>Nuovo venditore</span>
                            @endif
                        </div>
                    </div>
                </div>

                <div class="p-5">
                    @if ($isOwner)
                        <p class="text-sm leading-relaxed text-ink-600">Questo è il tuo annuncio. Puoi modificarlo, metterlo in vetrina o segnarlo come venduto in qualsiasi momento.</p>
                        <div class="mt-4 space-y-2">
                            <a href="{{ route('listings.edit', $listing) }}" class="btn-dark w-full">
                                <x-icon name="edit" class="h-4 w-4" /> Modifica annuncio
                            </a>
                            <a href="{{ route('listings.mine') }}" class="btn-outline w-full">
                                <x-icon name="tag" class="h-4 w-4" /> I miei annunci
                            </a>
                        </div>
                    @elseif ($listing->status === 'sold' || $listing->status === 'suspended')
                        <p class="text-sm leading-relaxed text-ink-600">
                            @if ($listing->status === 'sold')
                                Questo oggetto è già stato venduto. Scopri gli altri annunci di {{ $sellerFirstName }} o cerca qualcosa di simile.
                            @else
                                Questo annuncio non è disponibile al momento.
                            @endif
                        </p>
                        <a href="{{ route('sellers.show', $seller) }}" class="btn-outline mt-4 w-full">Vedi il profilo di {{ $sellerFirstName }}</a>
                    @elseif (auth()->check())
                        @if ($existingConversation)
                            <a href="{{ route('conversations.show', $existingConversation) }}" class="mb-4 flex items-center justify-between gap-2 rounded-2xl border border-sky-200 bg-sky-50 px-4 py-3 text-sm font-semibold text-sky-800 transition hover:bg-sky-100">
                                <span class="flex items-center gap-2"><x-icon name="message" class="h-4 w-4" /> Hai già una conversazione</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        @endif

                        <form action="{{ route('conversations.start', $listing) }}" method="POST" class="space-y-3">
                            @csrf
                            <div>
                                <label for="contact-body" class="label">Scrivi a {{ $sellerFirstName }}</label>
                                <textarea id="contact-body" name="body" rows="3" maxlength="2000" required class="input resize-none @error('body') input-error @enderror" placeholder="Ciao {{ $sellerFirstName }}, è ancora disponibile? A me interesserebbe vederlo...">{{ old('body') }}</textarea>
                                @error('body')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>
                            <button type="submit" class="btn-primary w-full">
                                Invia messaggio
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </button>
                            <p class="hint text-center">La conversazione resta privata tra te e il venditore.</p>
                        </form>

                        @if ($listing->show_phone && $listing->phone)
                            <div class="my-4 flex items-center gap-3">
                                <span class="h-px flex-1 bg-ink-100"></span>
                                <span class="text-xs font-medium text-ink-400">oppure</span>
                                <span class="h-px flex-1 bg-ink-100"></span>
                            </div>
                            <button type="button" class="btn-outline w-full" data-phone-reveal data-phone-target="#seller-phone">
                                <x-icon name="phone" class="h-4 w-4" /> Mostra numero di telefono
                            </button>
                            <a id="seller-phone" href="tel:{{ preg_replace('/\s+/', '', $listing->phone) }}" class="btn-mint hidden w-full items-center justify-center gap-2 rounded-full bg-mint-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-mint-700">
                                <x-icon name="phone" class="h-4 w-4" /> {{ $listing->phone }}
                            </a>
                        @endif
                    @else
                        <p class="text-sm leading-relaxed text-ink-600">
                            Accedi o crea un account gratuito per scrivere a {{ $sellerFirstName }}, salvare l'annuncio e ricevere una risposta.
                        </p>
                        <div class="mt-4 space-y-2">
                            <a href="{{ route('login') }}" class="btn-primary w-full">Accedi per scrivere</a>
                            <a href="{{ route('register') }}" class="btn-outline w-full">Crea un account gratis</a>
                        </div>
                        @if ($listing->show_phone && $listing->phone)
                            <div class="my-4 flex items-center gap-3">
                                <span class="h-px flex-1 bg-ink-100"></span>
                                <span class="text-xs font-medium text-ink-400">oppure</span>
                                <span class="h-px flex-1 bg-ink-100"></span>
                            </div>
                            <button type="button" class="btn-outline w-full" data-phone-reveal data-phone-target="#seller-phone">
                                <x-icon name="phone" class="h-4 w-4" /> Mostra numero di telefono
                            </button>
                            <a id="seller-phone" href="tel:{{ preg_replace('/\s+/', '', $listing->phone) }}" class="hidden items-center justify-center gap-2 rounded-full bg-mint-600 px-5 py-3 text-sm font-semibold text-white transition hover:bg-mint-700">
                                <x-icon name="phone" class="h-4 w-4" /> {{ $listing->phone }}
                            </a>
                        @endif
                    @endif
                </div>
            </div>

            <div class="card p-5">
                <div class="flex items-center gap-3">
                    <x-avatar :user="$seller" class="h-11 w-11" />
                    <div class="min-w-0">
                        <a href="{{ route('sellers.show', $seller) }}" class="block truncate font-display text-lg font-bold leading-tight text-ink-950 hover:text-brand-600">{{ $seller->name }}</a>
                        <p class="mt-0.5 text-xs text-ink-500">Con {{ $sellerFirstName }} dal {{ $seller->created_at->translatedFormat('F Y') }}</p>
                    </div>
                </div>
                @if ($seller->bio)
                    <p class="mt-3 line-clamp-3 text-sm leading-relaxed text-ink-600">{{ $seller->bio }}</p>
                @endif
                <div class="mt-4 flex items-center justify-between gap-3 rounded-2xl bg-ink-50 px-4 py-3 text-sm">
                    <span class="text-ink-500">Annunci attivi</span>
                    <span class="font-bold text-ink-950">{{ $seller->seller_active_listings_count }}</span>
                </div>
                @if ($seller->city)
                    <p class="mt-3 flex items-center gap-1.5 text-sm text-ink-500">
                        <x-icon name="map-pin" class="h-4 w-4 text-ink-400" />
                        {{ $seller->city }}{{ $seller->region ? ', '.$seller->region : '' }}
                    </p>
                @endif
                <a href="{{ route('sellers.show', $seller) }}" class="btn-outline btn-sm mt-4 w-full">
                    Vedi profilo e annunci
                    <x-icon name="arrow-right" class="h-4 w-4" />
                </a>
            </div>

            @if (! $isOwner)
                <div class="flex items-center justify-center gap-2">
                    <button type="button" data-report-open="report-dialog" class="inline-flex items-center gap-1.5 rounded-full px-3 py-2 text-xs font-semibold text-ink-400 transition hover:bg-ink-100 hover:text-ink-700">
                        <x-icon name="flag" class="h-3.5 w-3.5" />
                        Segnala questo annuncio
                    </button>
                </div>
            @endif
        </aside>
    </div>

    {{-- Annunci simili --}}
    @if ($similar->isNotEmpty())
        <section class="border-t border-ink-100 bg-white py-14">
            <div class="container-page">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <h2 class="section-title">Annunci simili</h2>
                        <p class="mt-2 text-sm text-ink-500 sm:text-base">Altri annunci in {{ $listing->category->name }} che potrebbero interessarti.</p>
                    </div>
                    <a href="{{ route('listings.index', ['category' => $listing->category->slug]) }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-brand-600 transition hover:text-brand-700">
                        Vedi tutta la categoria
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>
                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($similar as $similarListing)
                        <x-listing-card :listing="$similarListing" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif
@endsection

@push('modals')
    <dialog id="report-dialog" class="m-auto w-[calc(100%-2rem)] max-w-lg rounded-[28px] border-0 bg-white p-0 text-ink-900 shadow-soft">
        <div class="flex items-start justify-between gap-4 border-b border-ink-100 p-6">
            <div>
                <h2 class="font-display text-2xl font-bold text-ink-950">Segnala annuncio</h2>
                <p class="mt-1 text-sm text-ink-500">Aiutaci a tenere Vicino un posto sicuro.</p>
            </div>
            <button type="button" data-dialog-close class="icon-btn -mr-2 -mt-2" aria-label="Chiudi">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        @auth
            <form method="POST" action="{{ route('reports.store', $listing) }}" class="space-y-4 p-6">
                @csrf
                <div>
                    <label for="report-reason" class="label">Perché vuoi segnalarlo?</label>
                    <select id="report-reason" name="reason" required class="input">
                        <option value="">Scegli un motivo</option>
                        @foreach (config('vicino.report_reasons') as $value => $label)
                            <option value="{{ $value }}" @selected(old('reason') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label for="report-details" class="label">Dettagli <span class="font-normal text-ink-400">(facoltativo)</span></label>
                    <textarea id="report-details" name="details" rows="4" maxlength="500" class="input resize-none" placeholder="Racconta cosa non va nell'annuncio...">{{ old('details') }}</textarea>
                </div>
                <div class="flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-dialog-close class="btn-ghost">Annulla</button>
                    <button type="submit" class="btn-primary">Invia segnalazione</button>
                </div>
            </form>
        @else
            <div class="p-6">
                <p class="text-sm leading-relaxed text-ink-600">Per inviare una segnalazione devi prima accedere. Il tuo nome non verrà mostrato al venditore.</p>
                <div class="mt-5 flex flex-col-reverse gap-2 sm:flex-row sm:justify-end">
                    <button type="button" data-dialog-close class="btn-ghost">Chiudi</button>
                    <a href="{{ route('login') }}" class="btn-primary">Accedi e segnala</a>
                </div>
            </div>
        @endauth
    </dialog>
@endpush
