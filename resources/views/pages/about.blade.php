@extends('layouts.app')

@section('title', 'Chi siamo — Vicino')

@section('content')
    <section class="relative overflow-hidden bg-ink-950 text-white">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-60"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-brand-500/25 blur-3xl"></div>
        <div class="container-page relative py-14 text-center lg:py-20">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span> Chi siamo
            </span>
            <h1 class="mx-auto mt-5 max-w-3xl font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.04em] sm:text-5xl lg:text-6xl">Un mercato a misura di quartiere.</h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/70">
                Vicino nasce da un'idea semplice: gli oggetti migliori sono spesso a pochi passi da casa. Una bici che non usi, un divano che hai amato, una scrivania che cerca una nuova stanza.
            </p>
        </div>
    </section>

    <div class="container-page py-14 lg:py-16">
        <div class="grid gap-10 lg:grid-cols-[1.1fr_0.9fr] lg:items-center">
            <div>
                <h2 class="section-title">Crediamo nelle persone, non negli algoritmi complicati.</h2>
                <div class="mt-5 space-y-4 text-[15px] leading-relaxed text-ink-600">
                    <p>Vicino è un mercato online di annunci tra privati. Chi compra trova qualcosa di utile senza aspettare un corriere. Chi vende libera spazio, recupera valore e conosce di persona chi porta a casa il proprio oggetto.</p>
                    <p>Non facciamo da intermediario nella trattativa e non tratteniamo commissioni. Il nostro lavoro è tenere il mercato semplice, veloce e sicuro: strumenti chiari, profili curati, segnalazioni gestite e regole valide per tutti.</p>
                    <p>Il nome dice tutto: qui le persone sono vicine. Ed è proprio nella vicinanza che nasce la fiducia.</p>
                </div>
            </div>
            <div class="grid gap-4 sm:grid-cols-2">
                @foreach ([
                    ['wallet', 'Zero commissioni', 'Pubblicare, rispondere e concludere non costano nulla. Il prezzo che vedi è quello che incassi.'],
                    ['map-pin', 'Radici locali', 'Annunci, città e persone reali. Puoi incontrare chi vende e toccare con mano quello che compri.'],
                    ['shield', 'Regole chiare', 'Segnalazioni verificate, annunci sospetti bloccati e consigli semplici per evitare truffe.'],
                    ['sparkles', 'Profili curati', 'Foto, copertina, bio e recensioni: ogni venditore può raccontarsi e costruire la propria reputazione.'],
                ] as [$icon, $title, $text])
                    <div class="card p-5">
                        <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-50 text-brand-500"><x-icon :name="$icon" class="h-5 w-5" /></span>
                        <h3 class="mt-4 font-display text-xl font-bold text-ink-950">{{ $title }}</h3>
                        <p class="mt-2 text-sm leading-relaxed text-ink-500">{{ $text }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="mt-16 grid gap-6 rounded-[36px] bg-ink-950 p-8 text-white sm:grid-cols-3 sm:p-10">
            <div class="sm:col-span-3">
                <h2 class="font-display text-3xl font-extrabold tracking-[-0.03em]">I numeri di oggi</h2>
                <p class="mt-2 text-sm text-white/60">Piccoli numeri, che crescono grazie alle persone che scelgono Vicino ogni giorno.</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-5">
                <p class="font-display text-4xl font-extrabold text-white">{{ \App\Models\Listing::active()->count() }}</p>
                <p class="mt-1 text-sm text-white/60">annunci attivi</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-5">
                <p class="font-display text-4xl font-extrabold text-white">{{ \App\Models\User::where('is_blocked', false)->count() }}</p>
                <p class="mt-1 text-sm text-white/60">persone iscritte</p>
            </div>
            <div class="rounded-3xl border border-white/10 bg-white/[0.06] p-5">
                <p class="font-display text-4xl font-extrabold text-white">{{ \App\Models\Listing::active()->distinct()->count('city') }}</p>
                <p class="mt-1 text-sm text-white/60">città rappresentate</p>
            </div>
        </div>

        <div class="mt-12 flex flex-col items-center justify-between gap-4 rounded-3xl border border-ink-100 bg-white px-6 py-7 text-center sm:flex-row sm:text-left">
            <div>
                <p class="font-display text-xl font-bold text-ink-950">Pronto a fare spazio?</p>
                <p class="mt-1 text-sm text-ink-500">Pubblica il tuo primo annuncio: è gratis e servono meno di due minuti.</p>
            </div>
            <div class="flex flex-wrap justify-center gap-2.5">
                <a href="{{ route('listings.create') }}" class="btn-primary btn-sm">Pubblica un annuncio</a>
                <a href="{{ route('listings.index') }}" class="btn-outline btn-sm">Sfoglia gli annunci</a>
            </div>
        </div>
    </div>
@endsection
