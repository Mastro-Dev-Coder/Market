@extends('layouts.app')

@section('title', 'I miei annunci — Vicino')

@section('content')
    <div class="bg-ink-950 text-white">
        <div class="container-page flex flex-col gap-5 py-9 sm:flex-row sm:items-end sm:justify-between lg:py-11">
            <div>
                <p class="flex items-center gap-1.5 text-xs font-semibold text-brand-300">
                    <x-icon name="tag" class="h-4 w-4" /> Area venditore
                </p>
                <h1 class="mt-2 font-display text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">I miei annunci</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-white/65">Gestisci quello che hai messo in vendita: cambia stato, metti in vetrina o aggiorna i dettagli.</p>
            </div>
            <a href="{{ route('listings.create') }}" class="btn-primary shrink-0">
                <x-icon name="plus" class="h-4 w-4" /> Pubblica un annuncio
            </a>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        <div class="grid grid-cols-2 gap-3 sm:grid-cols-4 sm:gap-4">
            <div class="card p-4 sm:p-5">
                <p class="text-xs font-medium text-ink-400">Annunci totali</p>
                <p class="mt-2 font-display text-3xl font-extrabold text-ink-950">{{ $stats['total'] }}</p>
            </div>
            <div class="card p-4 sm:p-5">
                <p class="text-xs font-medium text-ink-400">Attivi ora</p>
                <p class="mt-2 font-display text-3xl font-extrabold text-mint-600">{{ $stats['active'] }}</p>
            </div>
            <div class="card p-4 sm:p-5">
                <p class="text-xs font-medium text-ink-400">Visualizzazioni</p>
                <p class="mt-2 font-display text-3xl font-extrabold text-ink-950">{{ number_format($stats['views'], 0, ',', '.') }}</p>
            </div>
            <div class="card p-4 sm:p-5">
                <p class="text-xs font-medium text-ink-400">Preferiti ricevuti</p>
                <p class="mt-2 font-display text-3xl font-extrabold text-brand-500">{{ $stats['favorites'] }}</p>
            </div>
        </div>

        <div class="mt-8 flex flex-col gap-4">
            @forelse ($listings as $listing)
                @php
                    $statusClasses = match ($listing->status) {
                        'sold' => 'badge-ink',
                        'reserved' => 'badge-amber',
                        'suspended' => 'badge-red',
                        default => 'badge-mint',
                    };
                @endphp
                <article class="card p-4 sm:p-5">
                    <div class="flex flex-col gap-4 lg:flex-row lg:items-start">
                        <a href="{{ route('listings.show', $listing) }}" class="relative block aspect-[4/3] w-full shrink-0 overflow-hidden rounded-2xl bg-ink-100 lg:h-32 lg:w-44">
                            <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" class="h-full w-full object-cover transition duration-300 hover:scale-105">
                            @if ($listing->is_featured_now)
                                <span class="absolute left-2 top-2 badge bg-ink-950/85 text-white backdrop-blur"><x-icon name="sparkles" class="h-3 w-3 text-sun" /> Vetrina</span>
                            @endif
                        </a>

                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="{{ $statusClasses }}">{{ $listing->status_label }}</span>
                                <span class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1 text-[11px] font-bold" style="background-color: color-mix(in srgb, {{ $listing->category->color }} 12%, white); color: {{ $listing->category->color }};">
                                    <x-icon :name="$listing->category->icon" class="h-3 w-3" /> {{ $listing->category->name }}
                                </span>
                                @if ($listing->is_featured_now)
                                    <span class="badge-soft">In vetrina fino al {{ $listing->featured_until?->format('d/m') }}</span>
                                @endif
                            </div>

                            <a href="{{ route('listings.show', $listing) }}" class="mt-2 block font-display text-xl font-bold leading-snug text-ink-950 transition hover:text-brand-600">{{ $listing->title }}</a>
                            <p class="mt-1 font-display text-lg font-extrabold {{ $listing->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $listing->price_label }}</p>

                            <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-ink-500">
                                <span class="inline-flex items-center gap-1.5"><x-icon name="eye" class="h-3.5 w-3.5" /> {{ $listing->views_count }} visite</span>
                                <span class="inline-flex items-center gap-1.5"><x-icon name="heart" class="h-3.5 w-3.5" /> {{ $listing->favorites_count }} preferiti</span>
                                <span class="inline-flex items-center gap-1.5"><x-icon name="message" class="h-3.5 w-3.5" /> {{ $listing->conversations_count }} conversazioni</span>
                                <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-3.5 w-3.5" /> {{ $listing->published_at?->diffForHumans() }}</span>
                            </div>
                        </div>

                        <div class="flex shrink-0 flex-col gap-2.5 lg:w-56">
                            <form method="POST" action="{{ route('listings.status', $listing) }}" class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')
                                <label for="status-{{ $listing->id }}" class="sr-only">Stato annuncio</label>
                                <select id="status-{{ $listing->id }}" name="status" class="input !py-2.5 text-sm font-semibold" data-auto-submit>
                                    <option value="active" @selected($listing->status === 'active')>Attivo</option>
                                    <option value="reserved" @selected($listing->status === 'reserved')>Riservato</option>
                                    <option value="sold" @selected($listing->status === 'sold')>Venduto</option>
                                </select>
                            </form>

                            <div class="flex flex-wrap gap-2">
                                <a href="{{ route('listings.edit', $listing) }}" class="btn-outline btn-sm flex-1">
                                    <x-icon name="edit" class="h-3.5 w-3.5" /> Modifica
                                </a>
                                <form method="POST" action="{{ route('listings.feature', $listing) }}" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="btn-outline btn-sm w-full {{ $listing->is_featured_now ? '!border-brand-300 !bg-brand-50 !text-brand-700' : '' }}">
                                        <x-icon name="sparkles" class="h-3.5 w-3.5" /> {{ $listing->is_featured_now ? 'Togli vetrina' : 'Vetrina' }}
                                    </button>
                                </form>
                            </div>

                            <div class="flex items-center justify-between gap-2">
                                <a href="{{ route('listings.show', $listing) }}" class="text-xs font-semibold text-ink-500 transition hover:text-ink-900">Vedi annuncio</a>
                                <form method="POST" action="{{ route('listings.destroy', $listing) }}" data-confirm="Eliminare definitivamente questo annuncio? L'operazione non si può annullare.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-2 py-1.5 text-xs font-semibold text-red-500 transition hover:bg-red-50 hover:text-red-700">
                                        <x-icon name="trash" class="h-3.5 w-3.5" /> Elimina
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </article>
            @empty
                <x-empty-state icon="tag" title="Non hai ancora pubblicato annunci" text="Dai una seconda vita a quello che non usi: pubblicare è gratis e ci vogliono meno di due minuti.">
                    <a href="{{ route('listings.create') }}" class="btn-primary btn-sm"><x-icon name="plus" class="h-4 w-4" /> Pubblica il primo annuncio</a>
                </x-empty-state>
            @endforelse
        </div>

        {{ $listings->links('partials.pagination') }}

        <div class="mt-8 flex items-start gap-3 rounded-3xl border border-ink-100 bg-white p-5 text-sm leading-relaxed text-ink-600">
            <x-icon name="info" class="mt-0.5 h-5 w-5 shrink-0 text-brand-500" />
            <p>La <strong>vetrina</strong> mette il tuo annuncio in evidenza per 7 giorni nella home e tra i primi risultati. Puoi attivarla o disattivarla quando vuoi, senza costi.</p>
        </div>
    </div>
@endsection
