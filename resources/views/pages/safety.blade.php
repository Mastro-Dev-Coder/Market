@extends('layouts.app')

@section('title', 'Comprare in sicurezza — Vicino')

@section('content')
    <section class="relative overflow-hidden bg-ink-950 text-white">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-60"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-mint-500/20 blur-3xl"></div>
        <div class="container-page relative py-14 text-center lg:py-20">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85">
                <x-icon name="shield" class="h-3.5 w-3.5 text-mint-300" /> Sicurezza
            </span>
            <h1 class="mx-auto mt-5 max-w-3xl font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.04em] sm:text-5xl lg:text-6xl">Comprare e vendere in tranquillità.</h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/70">La maggior parte delle persone su Vicino è in buona fede. Queste poche regole ti aiutano a riconoscere i casi in cui non lo è.</p>
        </div>
    </section>

    <div class="container-page py-14 lg:py-16">
        <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ([
                ['map-pin', 'Incontri in un luogo pubblico', 'Scegli una zona trafficata e di giorno: una piazza, un bar, l\'ingresso di un centro commerciale. Se puoi, non andare da solo.'],
                ['eye', 'Controlla prima di pagare', 'Prova l\'oggetto, verifica che funzioni e che corrisponda alla descrizione. Solo dopo passa al pagamento.'],
                ['wallet', 'Niente anticipi o caparre', 'Non inviare denaro, ricariche o bonifici prima di aver visto quello che compri. Diffida di chi insiste per un pagamento anticipato.'],
                ['message', 'Resta nella chat di Vicino', 'Non spostare subito la conversazione su altri canali. Se qualcosa non torna, puoi segnalare l\'annuncio e aiutarci a intervenire.'],
                ['alert', 'Prezzi troppo bassi? Attenzione', 'Un prezzo molto sotto la media è il segnale più comune di una truffa. Chiedi foto reali, video o un incontro di persona.'],
                ['lock', 'Mai condividere codici o dati bancari', 'Nessun venditore serio ha bisogno delle tue password, dei codici ricevuti via SMS o dei dati completi della tua carta.'],
            ] as [$icon, $title, $text])
                <article class="card p-6">
                    <span class="grid h-12 w-12 place-items-center rounded-2xl bg-mint-100 text-mint-700"><x-icon :name="$icon" class="h-6 w-6" /></span>
                    <h2 class="mt-4 font-display text-xl font-bold text-ink-950">{{ $title }}</h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $text }}</p>
                </article>
            @endforeach
        </div>

        <div class="mt-12 grid gap-6 rounded-[36px] bg-ink-950 p-8 text-white lg:grid-cols-[1.1fr_0.9fr] lg:p-12">
            <div>
                <span class="badge-brand"><x-icon name="flag" class="h-3 w-3" /> Segnalazioni</span>
                <h2 class="mt-4 font-display text-3xl font-extrabold leading-tight tracking-[-0.03em] sm:text-4xl">Hai visto qualcosa che non va? Diccelo.</h2>
                <p class="mt-4 max-w-xl text-sm leading-relaxed text-white/65 sm:text-base">
                    Ogni annuncio ha il link "Segnala questo annuncio". Puoi indicare il motivo e aggiungere dettagli. Il team esamina la segnalazione e, se necessario, sospende l'annuncio o blocca l'account. Il tuo nome non viene mostrato a chi hai segnalato.
                </p>
                <div class="mt-7 flex flex-wrap gap-3">
                    <a href="{{ route('listings.index') }}" class="btn-white btn-sm">Torna agli annunci</a>
                    <a href="{{ route('pages.contact') }}" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20"><x-icon name="mail" class="h-4 w-4" /> Scrivi all'assistenza</a>
                </div>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-6">
                <p class="text-sm font-bold text-white">Se qualcosa è già successo</p>
                <ul class="mt-4 space-y-3 text-sm leading-relaxed text-white/65">
                    <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span> Conserva foto, messaggi e ricevute della trattativa.</li>
                    <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span> Segnala subito l'annuncio e scrivi a assistenza@vicino.it.</li>
                    <li class="flex gap-2.5"><span class="mt-2 h-1.5 w-1.5 shrink-0 rounded-full bg-brand-400"></span> Se hai subito un danno economico, presenta denuncia alle autorità competenti.</li>
                </ul>
            </div>
        </div>
    </div>
@endsection
