@extends('layouts.app')

@section('title', 'Come funziona — Vicino')

@section('content')
    <section class="relative overflow-hidden bg-ink-950 text-white">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-60"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-brand-500/25 blur-3xl"></div>
        <div class="container-page relative py-14 text-center lg:py-20">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span> Come funziona
            </span>
            <h1 class="mx-auto mt-5 max-w-3xl font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.04em] sm:text-5xl lg:text-6xl">Vendere e comprare in tre mosse.</h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/70">Nessuna asta, nessun intermediario, nessuna commissione. Solo un modo semplice per incontrare chi cerca quello che tu non usi più.</p>
        </div>
    </section>

    <div class="container-page py-14 lg:py-16">
        <div class="grid gap-8 lg:grid-cols-2">
            {{-- Vendere --}}
            <section class="card p-7 sm:p-9">
                <span class="badge-brand">Per chi vende</span>
                <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Da ripostiglio a vetrina.</h2>
                <ol class="mt-7 space-y-5">
                    @foreach ([
                        ['camera', 'Scatta le foto', 'Luce naturale, sfondo pulito e qualche dettaglio in più. Puoi caricare fino a 6 immagini: la prima diventa la copertina.'],
                        ['edit', 'Scrivi l\'annuncio', 'Scegli categoria e condizione, inserisci un titolo chiaro, una descrizione onesta e il prezzo. Se vuoi regalarlo, spunta "Lo regalo".'],
                        ['message', 'Rispondi e concludi', 'Ricevi i messaggi nella tua area personale. Fissa l\'incontro, fai provare l\'oggetto e segna l\'annuncio come venduto.'],
                    ] as $index => [$icon, $title, $text])
                        <li class="flex items-start gap-4">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-ink-950 font-display text-lg font-extrabold text-white">{{ $index + 1 }}</span>
                            <div>
                                <h3 class="flex items-center gap-2 font-display text-xl font-bold text-ink-950"><x-icon :name="$icon" class="h-5 w-5 text-brand-500" /> {{ $title }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-ink-500">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <a href="{{ route('listings.create') }}" class="btn-primary mt-8 w-full sm:w-auto"><x-icon name="plus" class="h-4 w-4" /> Pubblica un annuncio gratis</a>
            </section>

            {{-- Comprare --}}
            <section class="card p-7 sm:p-9">
                <span class="badge-mint">Per chi compra</span>
                <h2 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Cerca, chiedi, incontra.</h2>
                <ol class="mt-7 space-y-5">
                    @foreach ([
                        ['search', 'Trova quello che cerchi', 'Usa la ricerca o i filtri per categoria, città, prezzo, condizione e spedizione. Salva gli annunci interessanti nei preferiti.'],
                        ['message', 'Scrivi al venditore', 'Fai domande precise: condizioni reali, misure, disponibilità. Tutte le risposte restano nella chat privata.'],
                        ['shield', 'Incontra e concludi', 'Scegli un luogo pubblico, controlla l\'oggetto con calma e paga solo quando sei soddisfatto. Niente caparre o anticipi.'],
                    ] as $index => [$icon, $title, $text])
                        <li class="flex items-start gap-4">
                            <span class="grid h-12 w-12 shrink-0 place-items-center rounded-2xl bg-brand-500 font-display text-lg font-extrabold text-white">{{ $index + 1 }}</span>
                            <div>
                                <h3 class="flex items-center gap-2 font-display text-xl font-bold text-ink-950"><x-icon :name="$icon" class="h-5 w-5 text-brand-500" /> {{ $title }}</h3>
                                <p class="mt-1.5 text-sm leading-relaxed text-ink-500">{{ $text }}</p>
                            </div>
                        </li>
                    @endforeach
                </ol>
                <a href="{{ route('listings.index') }}" class="btn-dark mt-8 w-full sm:w-auto"><x-icon name="search" class="h-4 w-4" /> Inizia a cercare</a>
            </section>
        </div>

        {{-- Domande frequenti --}}
        <section class="mx-auto mt-16 max-w-3xl">
            <h2 class="section-title text-center">Le domande più comuni</h2>
            <div class="mt-8 space-y-3">
                @foreach ([
                    ['Pubblicare un annuncio costa qualcosa?', 'No. Pubblicare, modificare e rispondere ai messaggi è gratuito. Non tratteniamo commissioni sulle vendite e non ci sono costi nascosti.'],
                    ['Quanto resta online un annuncio?', 'Un annuncio resta attivo finché non lo elimini o lo segni come venduto. Puoi metterlo in vetrina per 7 giorni per dargli più visibilità.'],
                    ['Posso modificare un annuncio dopo la pubblicazione?', 'Sì. Dalla sezione "I miei annunci" puoi cambiare titolo, descrizione, prezzo, foto e stato in qualsiasi momento.'],
                    ['Come funzionano le recensioni?', 'Chi ha concluso una trattativa può lasciare una recensione sul profilo del venditore. Le recensioni sono pubbliche e controllate dal team.'],
                    ['Cosa succede se trovo un annuncio sospetto?', 'Apri l\'annuncio e premi "Segnala questo annuncio". Il team esamina la segnalazione e può sospendere l\'annuncio e bloccare l\'account.'],
                ] as [$question, $answer])
                    <details class="card group overflow-hidden">
                        <summary class="flex cursor-pointer items-center justify-between gap-4 px-5 py-4 font-semibold text-ink-900 sm:px-6">
                            {{ $question }}
                            <span class="grid h-8 w-8 shrink-0 place-items-center rounded-full bg-ink-100 text-ink-600 transition group-open:rotate-45 group-open:bg-brand-500 group-open:text-white">
                                <x-icon name="plus" class="h-4 w-4" />
                            </span>
                        </summary>
                        <p class="border-t border-ink-100 px-5 py-4 text-sm leading-relaxed text-ink-600 sm:px-6">{{ $answer }}</p>
                    </details>
                @endforeach
            </div>
        </section>
    </div>
@endsection
