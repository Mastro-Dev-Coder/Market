@extends('layouts.app')

@php
    $pageTitle = $activeCategory
        ? 'Annunci di '.$activeCategory->name
        : ($filters['q'] !== '' ? 'Risultati per “'.$filters['q'].'”' : 'Trova il tuo prossimo affare');
    $conditions = config('vicino.conditions');
    $cleanFilters = array_filter($filters, fn ($value) => $value !== '' && $value !== null);
    $without = fn (string ...$keys) => \Illuminate\Support\Arr::except($cleanFilters, $keys);
    $hasActiveFilters = count($cleanFilters) > ($filters['sort'] !== 'recent' ? 1 : 0);
@endphp

@section('title', $pageTitle.' — Vicino')

@section('content')
    <section class="relative overflow-hidden bg-ink-950 text-white">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-60"></div>
        <div class="pointer-events-none absolute -right-16 top-0 h-64 w-64 rounded-full bg-brand-500/25 blur-3xl"></div>

        <div class="container-page relative py-9 lg:py-12">
            <nav class="flex items-center gap-1.5 text-xs text-white/50" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                <span class="text-white/80">Annunci</span>
                @if ($activeCategory)
                    <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                    <span class="text-white/80">{{ $activeCategory->name }}</span>
                @endif
            </nav>

            <div class="mt-4 flex flex-col gap-6 lg:flex-row lg:items-end lg:justify-between">
                <div class="max-w-2xl">
                    <h1 class="font-display text-3xl font-extrabold leading-[1.02] tracking-[-0.035em] sm:text-5xl">
                        {{ $pageTitle }}
                    </h1>
                    <p class="mt-3 text-sm leading-relaxed text-white/65 sm:text-base">
                        @if ($activeCategory && $activeCategory->description)
                            {{ $activeCategory->description }}
                        @else
                            Filtra per zona, prezzo e condizione. Gli annunci in vetrina compaiono per primi.
                        @endif
                    </p>
                </div>

                <form action="{{ route('listings.index') }}" method="GET" class="flex w-full items-center gap-1 rounded-full border border-white/10 bg-white/10 p-1.5 backdrop-blur lg:max-w-md" role="search">
                    @if ($filters['category'] !== '')
                        <input type="hidden" name="category" value="{{ $filters['category'] }}">
                    @endif
                    @if ($filters['region'] !== '')
                        <input type="hidden" name="region" value="{{ $filters['region'] }}">
                    @endif
                    <div class="flex min-w-0 flex-1 items-center gap-2 pl-3">
                        <x-icon name="search" class="h-[18px] w-[18px] shrink-0 text-white/50" />
                        <input type="search" name="q" value="{{ $filters['q'] }}" placeholder="Cerca negli annunci..." class="w-full border-0 bg-transparent px-0 py-2 text-sm text-white placeholder:text-white/45 focus:outline-none" aria-label="Cerca annunci">
                    </div>
                    <button type="submit" class="btn-primary btn-sm shrink-0 px-4 py-2.5">Cerca</button>
                </form>
            </div>
        </div>
    </section>

    <div class="container-page grid items-start gap-8 py-8 lg:grid-cols-[286px_1fr] lg:py-10">
        {{-- Filtri --}}
        <aside class="card p-5 lg:sticky lg:top-32">
            <div class="flex items-center justify-between gap-3">
                <h2 class="flex items-center gap-2 font-display text-xl font-bold text-ink-950">
                    <x-icon name="filter" class="h-5 w-5 text-brand-500" />
                    Filtra annunci
                </h2>
                @if ($hasActiveFilters)
                    <a href="{{ route('listings.index') }}" class="text-xs font-semibold text-brand-600 hover:underline">Azzera</a>
                @endif
            </div>

            <form method="GET" action="{{ route('listings.index') }}" class="mt-5 space-y-6">
                @if ($filters['sort'] !== 'recent')
                    <input type="hidden" name="sort" value="{{ $filters['sort'] }}">
                @endif

                <div>
                    <label for="filter-q" class="label">Parola chiave</label>
                    <div class="relative">
                        <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" />
                        <input id="filter-q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Es. divano, bici..." class="input !pl-10">
                    </div>
                </div>

                <div>
                    <p class="label">Categoria</p>
                    <div class="max-h-64 space-y-0.5 overflow-y-auto pr-1">
                        <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-sm text-ink-700 transition hover:bg-ink-50 has-[:checked]:bg-brand-50 has-[:checked]:font-semibold has-[:checked]:text-brand-700">
                            <span class="flex items-center gap-2">
                                <input type="radio" name="category" value="" class="accent-brand-500" @checked($filters['category'] === '')>
                                Tutte le categorie
                            </span>
                        </label>
                        @foreach ($categories as $category)
                            <label class="flex cursor-pointer items-center justify-between gap-2 rounded-xl px-3 py-2 text-sm text-ink-700 transition hover:bg-ink-50 has-[:checked]:bg-brand-50 has-[:checked]:font-semibold has-[:checked]:text-brand-700">
                                <span class="flex items-center gap-2">
                                    <input type="radio" name="category" value="{{ $category->slug }}" class="accent-brand-500" @checked($filters['category'] === $category->slug)>
                                    {{ $category->name }}
                                </span>
                                <span class="text-xs text-ink-400">{{ $category->active_listings_count }}</span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div class="border-t border-ink-100 pt-5">
                    <p class="label">Zona</p>
                    <div class="space-y-2.5">
                        <select name="region" class="input !py-2.5" data-region-select data-city-target="#filter-city" aria-label="Regione">
                            <option value="">Tutte le regioni</option>
                            @foreach (array_keys($regions) as $region)
                                <option value="{{ $region }}" @selected($filters['region'] === $region)>{{ $region }}</option>
                            @endforeach
                        </select>
                        <select id="filter-city" name="city" class="input !py-2.5" data-cities='@json($regions)' data-placeholder="Tutte le città" data-all="1" data-selected="{{ $filters['city'] }}" aria-label="Città">
                            <option value="">Tutte le città</option>
                        </select>
                    </div>
                </div>

                <div class="border-t border-ink-100 pt-5">
                    <p class="label">Prezzo</p>
                    <div class="grid grid-cols-2 gap-2.5">
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-ink-400">€</span>
                            <input type="number" name="min_price" min="0" step="1" value="{{ $filters['min_price'] }}" placeholder="Min" class="input !py-2.5 !pl-8" aria-label="Prezzo minimo">
                        </div>
                        <div class="relative">
                            <span class="pointer-events-none absolute left-3.5 top-1/2 -translate-y-1/2 text-sm text-ink-400">€</span>
                            <input type="number" name="max_price" min="0" step="1" value="{{ $filters['max_price'] }}" placeholder="Max" class="input !py-2.5 !pl-8" aria-label="Prezzo massimo">
                        </div>
                    </div>
                </div>

                <div class="border-t border-ink-100 pt-5">
                    <label for="filter-condition" class="label">Condizione</label>
                    <select id="filter-condition" name="condition" class="input !py-2.5">
                        <option value="">Qualsiasi condizione</option>
                        @foreach ($conditions as $value => $label)
                            <option value="{{ $value }}" @selected($filters['condition'] === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>

                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-ink-100 bg-ink-50/60 px-3.5 py-3 text-sm font-medium text-ink-700 transition hover:border-ink-200">
                    <input type="checkbox" name="shipping" value="1" class="h-4 w-4 rounded accent-brand-500" @checked($filters['shipping'] === '1')>
                    <span class="flex items-center gap-2"><x-icon name="truck" class="h-4 w-4 text-ink-400" /> Spedizione disponibile</span>
                </label>

                <div class="space-y-2">
                    <button type="submit" class="btn-primary w-full">Mostra risultati</button>
                    @if ($hasActiveFilters)
                        <a href="{{ route('listings.index') }}" class="btn-ghost w-full !py-2.5 text-sm">Azzera tutti i filtri</a>
                    @endif
                </div>
            </form>
        </aside>

        {{-- Risultati --}}
        <section aria-label="Risultati">
            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <p class="font-display text-2xl font-bold text-ink-950">
                        {{ $listings->total() }} {{ $listings->total() === 1 ? 'annuncio trovato' : 'annunci trovati' }}
                    </p>
                    @if ($filters['city'] !== '' || $filters['region'] !== '')
                        <p class="mt-1 flex items-center gap-1.5 text-sm text-ink-500">
                            <x-icon name="map-pin" class="h-4 w-4" />
                            {{ $filters['city'] !== '' ? $filters['city'] : 'Tutta la regione' }}{{ $filters['region'] !== '' ? ', '.$filters['region'] : '' }}
                        </p>
                    @endif
                </div>

                <form method="GET" action="{{ route('listings.index') }}" class="flex items-center gap-2">
                    @foreach (\Illuminate\Support\Arr::except($cleanFilters, ['sort']) as $key => $value)
                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                    @endforeach
                    <label for="sort" class="shrink-0 text-sm text-ink-500">Ordina per</label>
                    <select id="sort" name="sort" class="input !w-auto !rounded-full !py-2.5 !pl-4 !pr-9 text-sm font-semibold" data-auto-submit>
                        <option value="recent" @selected($filters['sort'] === 'recent')>Più recenti</option>
                        <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Prezzo crescente</option>
                        <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Prezzo decrescente</option>
                        <option value="popular" @selected($filters['sort'] === 'popular')>Più visti</option>
                    </select>
                </form>
            </div>

            @if ($hasActiveFilters)
                <div class="mt-4 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-semibold text-ink-400">Filtri attivi:</span>
                    @if ($filters['q'] !== '')
                        <a href="{{ route('listings.index', $without('q')) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">
                            “{{ $filters['q'] }}” <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                    @if ($activeCategory)
                        <a href="{{ route('listings.index', $without('category')) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">
                            {{ $activeCategory->name }} <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                    @if ($filters['region'] !== '')
                        <a href="{{ route('listings.index', $without('region', 'city')) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">
                            {{ $filters['region'] }} <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                    @if ($filters['city'] !== '')
                        <a href="{{ route('listings.index', $without('city')) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">
                            {{ $filters['city'] }} <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                    @if ($filters['condition'] !== '' && isset($conditions[$filters['condition']]))
                        <a href="{{ route('listings.index', $without('condition')) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">
                            {{ $conditions[$filters['condition']] }} <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                    @if ($filters['min_price'] !== '' || $filters['max_price'] !== '')
                        <a href="{{ route('listings.index', $without('min_price', 'max_price')) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">
                            Prezzo {{ $filters['min_price'] !== '' ? 'da € '.$filters['min_price'] : '' }}{{ $filters['min_price'] !== '' && $filters['max_price'] !== '' ? ' ' : '' }}{{ $filters['max_price'] !== '' ? 'fino a € '.$filters['max_price'] : '' }}
                            <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                    @if ($filters['shipping'] === '1')
                        <a href="{{ route('listings.index', $without('shipping')) }}" class="inline-flex items-center gap-1.5 rounded-full border border-brand-200 bg-brand-50 px-3 py-1.5 text-xs font-semibold text-brand-700 transition hover:bg-brand-100">
                            Spedizione <x-icon name="x" class="h-3.5 w-3.5" />
                        </a>
                    @endif
                </div>
            @endif

            @if ($listings->isEmpty())
                <div class="mt-6">
                    <x-empty-state icon="search" title="Nessun annuncio con questi filtri" text="Prova ad allargare la zona, alzare il budget o a cercare con meno filtri. Nuovi annunci arrivano ogni giorno.">
                        <a href="{{ route('listings.index') }}" class="btn-primary btn-sm">Azzera i filtri</a>
                        <a href="{{ route('listings.create') }}" class="btn-outline btn-sm">Pubblica un annuncio</a>
                    </x-empty-state>
                </div>
            @else
                <div class="mt-6 grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                    @foreach ($listings as $listing)
                        <x-listing-card :listing="$listing" />
                    @endforeach
                </div>

                {{ $listings->links('partials.pagination') }}
            @endif
        </section>
    </div>
@endsection
