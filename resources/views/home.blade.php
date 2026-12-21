@extends('layouts.app')

@section('title', 'Vicino — Compra e vendi vicino a te')

@section('content')
    {{-- Hero --}}
    <section class="relative overflow-hidden bg-ink-950 text-white">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-70"></div>
        <div class="pointer-events-none absolute -left-24 top-10 h-72 w-72 rounded-full bg-brand-500/25 blur-3xl"></div>
        <div class="pointer-events-none absolute bottom-0 right-1/3 h-80 w-80 rounded-full bg-mint-400/10 blur-3xl"></div>

        <div class="container-page relative grid items-center gap-12 py-12 lg:grid-cols-[1.05fr_0.95fr] lg:py-20">
            <div>
                <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85 backdrop-blur">
                    <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                    Il mercato di quartiere, online
                </span>

                <h1 class="mt-6 font-display text-[44px] font-extrabold leading-[0.95] tracking-[-0.045em] text-shadow-hero sm:text-6xl xl:text-[72px]">
                    Quello che cerchi è già
                    <span class="relative inline-block text-brand-400">
                        dietro l'angolo
                        <svg class="absolute -bottom-1 left-0 h-3 w-full text-brand-500/80 sm:-bottom-2" viewBox="0 0 300 16" preserveAspectRatio="none" fill="none" aria-hidden="true">
                            <path d="M4 11C62 4 154 3 296 9" stroke="currentColor" stroke-width="6" stroke-linecap="round" />
                        </svg>
                    </span>.
                </h1>

                <p class="mt-6 max-w-xl text-base leading-relaxed text-white/70 sm:text-lg">
                    Compra e vendi vicino a te. Annunci gratuiti, contatti diretti e zero commissioni: quello che non usi può diventare l'affare di qualcun altro.
                </p>

                <form action="{{ route('listings.index') }}" method="GET" class="mt-8 flex flex-col gap-2 rounded-[26px] bg-white p-2 shadow-soft sm:flex-row sm:items-center" role="search">
                    <div class="flex flex-1 items-center gap-2.5 rounded-2xl bg-ink-50 px-4 py-3 sm:bg-transparent sm:py-2">
                        <x-icon name="search" class="h-5 w-5 shrink-0 text-ink-400" />
                        <input type="search" name="q" placeholder="Cosa stai cercando? Es. bici, divano, iPhone..." class="w-full border-0 bg-transparent px-0 py-0.5 text-sm text-ink-900 placeholder:text-ink-400 focus:outline-none" aria-label="Cosa stai cercando">
                    </div>
                    <div class="flex items-center gap-2.5 rounded-2xl bg-ink-50 px-4 py-3 sm:w-44 sm:border-l sm:border-ink-100 sm:bg-transparent sm:py-2">
                        <x-icon name="map-pin" class="h-5 w-5 shrink-0 text-ink-400" />
                        <input type="text" name="city" placeholder="Dove?" class="w-full border-0 bg-transparent px-0 py-0.5 text-sm text-ink-900 placeholder:text-ink-400 focus:outline-none" aria-label="Città">
                    </div>
                    <button type="submit" class="btn-primary btn-lg shrink-0">
                        Cerca
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </form>

                <div class="mt-5 flex flex-wrap items-center gap-2">
                    <span class="text-xs font-medium text-white/50">Cerca anche:</span>
                    @foreach (['bici' => 'bici', 'divano' => 'divano', 'iphone' => 'iPhone', 'monolocale' => 'monolocale', 'vinili' => 'vinili'] as $term => $label)
                        <a href="{{ route('listings.index', ['q' => $term]) }}" class="chip">{{ $label }}</a>
                    @endforeach
                </div>

                <dl class="mt-9 grid max-w-lg grid-cols-3 gap-4 border-t border-white/10 pt-6">
                    <div>
                        <dt class="text-xs font-medium text-white/50">Annunci attivi</dt>
                        <dd class="mt-1 font-display text-2xl font-extrabold text-white">{{ number_format($stats['active_listings'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-white/50">Persone iscritte</dt>
                        <dd class="mt-1 font-display text-2xl font-extrabold text-white">{{ number_format($stats['sellers'], 0, ',', '.') }}</dd>
                    </div>
                    <div>
                        <dt class="text-xs font-medium text-white/50">Città e categorie</dt>
                        <dd class="mt-1 font-display text-2xl font-extrabold text-white">{{ $stats['cities'] }} <span class="text-base font-semibold text-white/40">città</span></dd>
                    </div>
                </dl>
            </div>

            {{-- Collage di annunci in vetrina --}}
            <div class="relative hidden h-[460px] lg:block">
                <div class="absolute -right-8 top-4 h-80 w-80 rounded-full bg-brand-500"></div>
                <div class="absolute -right-2 top-10 h-80 w-80 rounded-full border-[26px] border-ink-950/15"></div>
                <div class="absolute bottom-6 left-6 h-40 w-40 rounded-full border-[18px] border-white/10"></div>

                @foreach ($heroListings->values() as $index => $card)
                    @php
                        $positions = [
                            'left-0 top-6 z-20 w-[228px] -rotate-[7deg]',
                            'right-0 top-16 z-10 w-[250px] rotate-[5deg]',
                            'bottom-0 left-24 z-30 w-[224px] rotate-[2deg]',
                        ];
                    @endphp
                    <a href="{{ route('listings.show', $card) }}" class="absolute {{ $positions[$index] ?? 'left-10 top-24 z-10 w-56' }} rounded-[26px] border border-white/10 bg-white p-2.5 pb-3 text-ink-950 shadow-2xl transition duration-300 hover:z-40 hover:rotate-0 hover:scale-[1.03]">
                        <div class="relative aspect-[4/3] overflow-hidden rounded-[18px] bg-ink-100">
                            <img src="{{ $card->image_url }}" alt="{{ $card->title }}" class="h-full w-full object-cover">
                            <span class="absolute left-2.5 top-2.5 badge-ink">
                                <x-icon name="sparkles" class="h-3 w-3 text-sun" />
                                {{ $card->is_featured_now ? 'In vetrina' : 'Vicino a te' }}
                            </span>
                        </div>
                        <div class="flex items-end justify-between gap-2 px-1.5 pt-3">
                            <div class="min-w-0">
                                <p class="truncate text-[13px] font-semibold text-ink-800">{{ \Illuminate\Support\Str::limit($card->title, 28) }}</p>
                                <p class="mt-1 flex items-center gap-1 text-[11px] text-ink-400">
                                    <x-icon name="map-pin" class="h-3 w-3" /> {{ $card->city }}
                                </p>
                            </div>
                            <p class="shrink-0 font-display text-lg font-extrabold {{ $card->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $card->price_label }}</p>
                        </div>
                    </a>
                @endforeach

                <div class="absolute -left-2 bottom-24 z-40 flex -rotate-3 items-center gap-2 rounded-2xl bg-white px-4 py-3 text-ink-950 shadow-2xl">
                    <span class="grid h-9 w-9 place-items-center rounded-xl bg-mint-100 text-mint-700">
                        <x-icon name="shield" class="h-[18px] w-[18px]" />
                    </span>
                    <div>
                        <p class="text-xs font-bold leading-none">Incontro sicuro</p>
                        <p class="mt-1 text-[11px] leading-none text-ink-500">Di persona, senza fretta</p>
                    </div>
                </div>

                <div class="absolute -top-1 right-10 z-40 flex rotate-6 items-center gap-1.5 rounded-full bg-sun px-3.5 py-2 text-xs font-extrabold text-ink-950 shadow-xl">
                    <x-icon name="tag" class="h-4 w-4" />
                    0% commissioni
                </div>
            </div>
        </div>
    </section>

    {{-- Vantaggi --}}
    <section class="border-b border-ink-100 bg-white">
        <div class="container-page grid gap-6 py-7 sm:grid-cols-3">
            <div class="flex items-center gap-3.5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-50 text-brand-500"><x-icon name="wallet" class="h-5 w-5" /></span>
                <div>
                    <p class="text-sm font-bold text-ink-950">Gratis davvero</p>
                    <p class="text-xs text-ink-500">Pubblicare e rispondere non costa nulla.</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-mint-50 text-mint-600"><x-icon name="map-pin" class="h-5 w-5" /></span>
                <div>
                    <p class="text-sm font-bold text-ink-950">Persone della tua zona</p>
                    <p class="text-xs text-ink-500">Niente spedizioni se preferisci l'incontro.</p>
                </div>
            </div>
            <div class="flex items-center gap-3.5">
                <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-sky-50 text-sky-600"><x-icon name="shield" class="h-5 w-5" /></span>
                <div>
                    <p class="text-sm font-bold text-ink-950">Annunci controllati</p>
                    <p class="text-xs text-ink-500">Segnalazioni gestite dal team ogni giorno.</p>
                </div>
            </div>
        </div>
    </section>

    {{-- Categorie --}}
    <section class="container-page py-14 lg:py-16">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="section-title">Cosa stai cercando?</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500 sm:text-base">Dai un'occhiata alle categorie e trova subito quello che ti serve, vicino a casa.</p>
            </div>
            <a href="{{ route('listings.index') }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-brand-600 transition hover:text-brand-700">
                Sfoglia tutti gli annunci
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <div class="mt-8 grid grid-cols-2 gap-3 sm:grid-cols-3 lg:grid-cols-5 lg:gap-4">
            @foreach ($categories as $category)
                <a href="{{ route('listings.index', ['category' => $category->slug]) }}" class="group flex min-w-0 flex-col items-start gap-3 rounded-3xl border border-ink-100 bg-white p-4 transition duration-300 hover:-translate-y-1 hover:border-ink-200 hover:shadow-card sm:flex-row sm:items-center sm:gap-3.5">
                    <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl transition duration-300 group-hover:scale-110" style="background-color: color-mix(in srgb, {{ $category->color }} 13%, white); color: {{ $category->color }};">
                        <x-icon :name="$category->icon" class="h-6 w-6" />
                    </span>
                    <span class="min-w-0">
                        <span class="block text-sm font-bold leading-tight text-ink-950">{{ $category->name }}</span>
                        <span class="mt-1 block text-xs text-ink-400">{{ $category->active_listings_count }} {{ $category->active_listings_count === 1 ? 'annuncio' : 'annunci' }}</span>
                    </span>
                </a>
            @endforeach
        </div>
    </section>

    {{-- In vetrina --}}
    @if ($featured->isNotEmpty())
        <section class="border-y border-ink-100 bg-white py-14 lg:py-16">
            <div class="container-page">
                <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <span class="badge-brand"><x-icon name="sparkles" class="h-3 w-3" /> Scelti per te</span>
                        <h2 class="section-title mt-3">In vetrina</h2>
                        <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500 sm:text-base">Gli annunci che gli altri utenti stanno guardando adesso.</p>
                    </div>
                    <a href="{{ route('listings.index') }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-brand-600 transition hover:text-brand-700">
                        Vedi tutti
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @foreach ($featured as $listing)
                        <x-listing-card :listing="$listing" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    {{-- Promo: vendi in 3 mosse --}}
    <section class="container-page py-14 lg:py-16">
        <div class="relative overflow-hidden rounded-[36px] bg-ink-950 px-6 py-10 text-white sm:px-10 lg:px-14 lg:py-14">
            <div class="pointer-events-none absolute -right-16 -top-20 h-72 w-72 rounded-full bg-brand-500/80 blur-2xl"></div>
            <div class="pointer-events-none absolute -bottom-24 left-1/3 h-64 w-64 rounded-full bg-mint-400/10 blur-3xl"></div>
            <div class="hero-pattern pointer-events-none absolute inset-0 opacity-50"></div>

            <div class="relative grid items-center gap-10 lg:grid-cols-[1.05fr_0.95fr]">
                <div>
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85">
                        <x-icon name="tag" class="h-3.5 w-3.5 text-brand-400" />
                        Vendere è semplice
                    </span>
                    <h2 class="mt-5 max-w-xl font-display text-3xl font-extrabold leading-[1.02] tracking-[-0.035em] sm:text-5xl">
                        Hai qualcosa che non usi? Qualcuno lo sta cercando.
                    </h2>
                    <p class="mt-5 max-w-lg text-sm leading-relaxed text-white/65 sm:text-base">
                        Bastano una foto, una descrizione onesta e il posto giusto. Al resto pensi tu: qui non ci sono commissioni né intermediari.
                    </p>
                    <div class="mt-8 flex flex-wrap items-center gap-3">
                        <a href="{{ route('listings.create') }}" class="btn-white btn-lg">
                            <x-icon name="plus" class="h-5 w-5" />
                            Pubblica un annuncio gratis
                        </a>
                        <a href="{{ route('pages.how') }}" class="inline-flex items-center gap-1.5 rounded-full px-4 py-3 text-sm font-semibold text-white/80 transition hover:bg-white/10 hover:text-white">
                            Scopri come funziona
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </div>

                <ol class="space-y-2.5">
                    @foreach ([
                        ['camera', 'Scatta qualche foto', 'Anche col telefono: luce naturale e un paio di dettagli in più fanno la differenza.'],
                        ['edit', 'Racconta l\'oggetto', 'Titolo chiaro, prezzo onesto e condizione reale. La fiducia si costruisce così.'],
                        ['shield', 'Incontra l\'acquirente', 'Scegli un luogo pubblico, fai provare l\'oggetto e concludi di persona.'],
                    ] as $index => [$icon, $title, $text])
                        <li class="flex items-start gap-4 rounded-3xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl bg-brand-500 font-display text-lg font-extrabold text-white">{{ $index + 1 }}</span>
                            <div class="min-w-0">
                                <p class="flex items-center gap-2 font-display text-lg font-bold leading-tight text-white">
                                    <x-icon :name="$icon" class="h-[18px] w-[18px] text-brand-300" />
                                    {{ $title }}
                                </p>
                                <p class="mt-1.5 text-sm leading-relaxed text-white/60">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
            </div>
        </div>
    </section>

    {{-- Appena pubblicati --}}
    <section class="container-page pb-16">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h2 class="section-title">Appena pubblicati</h2>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-ink-500 sm:text-base">Le novità del momento, da chi abita a pochi chilometri da te.</p>
            </div>
            <a href="{{ route('listings.index', ['sort' => 'recent']) }}" class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-brand-600 transition hover:text-brand-700">
                Tutti gli annunci
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>

        <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
            @foreach ($recent as $listing)
                <x-listing-card :listing="$listing" />
            @endforeach
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-5 rounded-[32px] border border-ink-100 bg-white px-6 py-7 text-center sm:flex-row sm:text-left">
            <div class="flex items-center gap-4">
                <span class="hidden h-12 w-12 shrink-0 place-items-center rounded-2xl bg-mint-100 text-mint-700 sm:grid">
                    <x-icon name="shield" class="h-6 w-6" />
                </span>
                <div>
                    <p class="font-display text-xl font-bold text-ink-950">Prima di incontrare qualcuno, leggi i nostri consigli.</p>
                    <p class="mt-1 text-sm text-ink-500">Poche regole semplici per comprare e vendere in tranquillità.</p>
                </div>
            </div>
            <a href="{{ route('pages.safety') }}" class="btn-dark btn-sm shrink-0">
                Come comprare in sicurezza
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </section>
@endsection
