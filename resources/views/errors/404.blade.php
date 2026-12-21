@extends('layouts.app')

@section('title', 'Pagina non trovata — Vicino')

@section('content')
    <div class="container-page flex flex-col items-center py-20 text-center lg:py-28">
        <span class="font-display text-[100px] font-extrabold leading-none tracking-[-0.06em] text-brand-500/20 sm:text-[140px]">404</span>
        <span class="grid h-16 w-16 -translate-y-4 place-items-center rounded-2xl bg-ink-950 text-brand-400"><x-icon name="search" class="h-8 w-8" /></span>
        <h1 class="mt-2 font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950 sm:text-4xl">Questo annuncio è già sparito.</h1>
        <p class="mt-3 max-w-lg text-[15px] leading-relaxed text-ink-500">La pagina che cercavi non esiste, è stata spostata oppure l'annuncio non è più disponibile. Prova a cercare qualcos'altro qui sotto.</p>
        <div class="mt-7 flex flex-wrap justify-center gap-3">
            <a href="{{ route('home') }}" class="btn-primary"><x-icon name="home" class="h-4 w-4" /> Torna alla home</a>
            <a href="{{ route('listings.index') }}" class="btn-outline">Sfoglia gli annunci</a>
        </div>
    </div>
@endsection
