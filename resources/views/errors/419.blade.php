@extends('layouts.app')

@section('title', 'Sessione scaduta — Vicino')

@section('content')
    <div class="container-page flex flex-col items-center py-20 text-center lg:py-28">
        <span class="font-display text-[100px] font-extrabold leading-none tracking-[-0.06em] text-brand-500/20 sm:text-[140px]">419</span>
        <span class="grid h-16 w-16 -translate-y-4 place-items-center rounded-2xl bg-ink-950 text-brand-400"><x-icon name="clock" class="h-8 w-8" /></span>
        <h1 class="mt-2 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950 sm:text-4xl">La sessione è scaduta.</h1>
        <p class="mt-3 max-w-lg text-[15px] leading-relaxed text-ink-500">Per sicurezza la pagina è rimasta aperta troppo a lungo. Torna indietro, ricarica e riprova: non perderai i dati già salvati.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ url()->previous() !== url()->current() ? url()->previous() : route('home') }}" class="btn-primary">Ricarica la pagina</a>
            <a href="{{ route('home') }}" class="btn-outline">Torna alla home</a>
        </div>
    </div>
@endsection
