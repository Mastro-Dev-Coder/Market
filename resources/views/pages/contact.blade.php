@extends('layouts.app')

@section('title', 'Contatti e assistenza — Vicino')

@section('content')
    <section class="relative overflow-hidden bg-ink-950 text-white">
        <div class="hero-pattern pointer-events-none absolute inset-0 opacity-60"></div>
        <div class="pointer-events-none absolute -right-20 -top-20 h-72 w-72 rounded-full bg-brand-500/25 blur-3xl"></div>
        <div class="container-page relative py-14 text-center lg:py-20">
            <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span> Assistenza
            </span>
            <h1 class="mx-auto mt-5 max-w-3xl font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.04em] sm:text-5xl lg:text-6xl">Siamo qui per aiutarti.</h1>
            <p class="mx-auto mt-5 max-w-2xl text-base leading-relaxed text-white/70">Problemi con un annuncio, un account o una trattativa? Scrivici: rispondiamo a tutti, di solito entro un giorno lavorativo.</p>
        </div>
    </section>

    <div class="container-page py-14 lg:py-16">
        <div class="grid gap-5 sm:grid-cols-3">
            <a href="mailto:assistenza@vicino.it" class="card group p-6 transition hover:-translate-y-1 hover:shadow-card">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-brand-50 text-brand-500"><x-icon name="mail" class="h-6 w-6" /></span>
                <h2 class="mt-4 font-display text-xl font-bold text-ink-950">Assistenza generale</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-500">Account, annunci, messaggi e suggerimenti.</p>
                <p class="mt-3 font-semibold text-brand-600">assistenza@vicino.it</p>
            </a>
            <a href="mailto:sicurezza@vicino.it" class="card group p-6 transition hover:-translate-y-1 hover:shadow-card">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-mint-100 text-mint-700"><x-icon name="shield" class="h-6 w-6" /></span>
                <h2 class="mt-4 font-display text-xl font-bold text-ink-950">Sicurezza e segnalazioni</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-500">Truffe, annunci sospetti o comportamenti scorretti.</p>
                <p class="mt-3 font-semibold text-mint-700">sicurezza@vicino.it</p>
            </a>
            <a href="mailto:privacy@vicino.it" class="card group p-6 transition hover:-translate-y-1 hover:shadow-card">
                <span class="grid h-12 w-12 place-items-center rounded-2xl bg-sky-100 text-sky-700"><x-icon name="lock" class="h-6 w-6" /></span>
                <h2 class="mt-4 font-display text-xl font-bold text-ink-950">Privacy e dati personali</h2>
                <p class="mt-2 text-sm leading-relaxed text-ink-500">Accesso, modifica o cancellazione dei tuoi dati.</p>
                <p class="mt-3 font-semibold text-sky-700">privacy@vicino.it</p>
            </a>
        </div>

        <div class="mt-14 grid gap-10 lg:grid-cols-[0.8fr_1.2fr] lg:items-start">
            <div>
                <h2 class="section-title">Risposte rapide</h2>
                <p class="mt-3 text-[15px] leading-relaxed text-ink-600">Prima di scriverci, dai un'occhiata alle domande più frequenti: potresti trovare subito la soluzione.</p>
                <div class="mt-6 rounded-3xl border border-ink-100 bg-white p-5">
                    <p class="flex items-center gap-2 text-sm font-bold text-ink-950"><x-icon name="clock" class="h-4 w-4 text-brand-500" /> Tempi di risposta</p>
                    <p class="mt-2 text-sm leading-relaxed text-ink-500">Lunedì–venerdì, 9:00–18:00. Le segnalazioni di sicurezza hanno priorità e vengono esaminate entro 24 ore.</p>
                </div>
            </div>

            <div class="space-y-3">
                @foreach ([
                    ['Non riesco ad accedere al mio account. Cosa faccio?', 'Controlla di usare la stessa email con cui ti sei registrato e che la password sia scritta correttamente. Se hai dimenticato la password, scrivici da questo indirizzo email: verificheremo l\'identità e ti aiuteremo a rientrare.'],
                    ['Perché il mio annuncio non è più visibile?', 'Un annuncio può essere sospeso dal team se riceve segnalazioni o non rispetta le regole (per esempio prezzi ingannevoli o contenuti vietati). Trovi lo stato in "I miei annunci"; per chiarimenti scrivi a sicurezza@vicino.it.'],
                    ['Come posso cancellare il mio account?', 'Puoi chiedere la cancellazione scrivendo a privacy@vicino.it dall\'email registrata. Elimineremo profilo, annunci, messaggi e preferiti, salvo gli obblighi di legge.'],
                    ['Un utente mi ha chiesto di pagare con un metodo strano. È normale?', 'No. Su Vicino non è mai necessario inviare caparre, ricariche o bonifici anticipati. Non condividere codici e segnala subito l\'annuncio e l\'utente.'],
                    ['Posso modificare una recensione già pubblicata?', 'Sì. Torna sul profilo del venditore: se hai già lasciato una recensione, il modulo ti permetterà di aggiornarla.'],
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
        </div>
    </div>
@endsection
