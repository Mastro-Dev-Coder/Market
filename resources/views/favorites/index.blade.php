@extends('layouts.app')

@section('title', 'Preferiti — Vicino')

@section('content')
    <div class="bg-ink-950 text-white">
        <div class="container-page py-9 lg:py-11">
            <p class="flex items-center gap-1.5 text-xs font-semibold text-brand-300">
                <x-icon name="heart" class="h-4 w-4" /> La tua lista
            </p>
            <div class="mt-2 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="font-display text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">Preferiti</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-white/65">Gli annunci che hai salvato per non perderli di vista. Torna quando vuoi: li trovi qui.</p>
                </div>
                @if ($favorites->total() > 0)
                    <span class="badge w-fit bg-white/10 text-white">{{ $favorites->total() }} {{ $favorites->total() === 1 ? 'annuncio salvato' : 'annunci salvati' }}</span>
                @endif
            </div>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        @if ($favorites->isEmpty())
            <x-empty-state icon="heart" title="Non hai ancora salvato nessun annuncio" text="Tocca il cuore sugli annunci che ti interessano: li ritroverai qui, anche da un altro dispositivo.">
                <a href="{{ route('listings.index') }}" class="btn-primary btn-sm">Sfoglia gli annunci</a>
                <a href="{{ route('listings.create') }}" class="btn-outline btn-sm">Pubblica un annuncio</a>
            </x-empty-state>
        @else
            <div class="grid gap-5 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4">
                @foreach ($favorites as $favorite)
                    @if ($favorite->listing)
                        <x-listing-card :listing="$favorite->listing" :favorited="true" />
                    @endif
                @endforeach
            </div>

            {{ $favorites->links('partials.pagination') }}
        @endif
    </div>
@endsection
