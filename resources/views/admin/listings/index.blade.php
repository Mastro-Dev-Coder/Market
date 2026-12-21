@extends('layouts.admin')

@section('title', 'Annunci')
@section('heading', 'Annunci')

@php
    $statusLabels = config('vicino.statuses');
    $statusBadge = fn ($status) => match ($status) {
        'sold' => 'badge-ink',
        'reserved' => 'badge-amber',
        'suspended' => 'badge-red',
        default => 'badge-mint',
    };
    $totalStatus = $statusCounts->sum();
@endphp

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Annunci</h1>
            <p class="mt-1.5 text-sm text-ink-500">Controlla, sospendi, metti in vetrina o elimina qualsiasi annuncio pubblicato.</p>
        </div>
        <a href="{{ route('listings.create') }}" class="btn-dark btn-sm w-fit"><x-icon name="plus" class="h-4 w-4" /> Nuovo annuncio</a>
    </div>

    {{-- Filtri --}}
    <form method="GET" action="{{ route('admin.listings.index') }}" class="card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1.4fr_1fr_1fr_1fr_auto] lg:items-end">
        <div>
            <label for="q" class="label">Cerca</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" />
                <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Titolo, venditore, email..." class="input !py-2.5 !pl-10">
            </div>
        </div>
        <div>
            <label for="status" class="label">Stato</label>
            <select id="status" name="status" class="input !py-2.5">
                <option value="">Tutti gli stati</option>
                @foreach ($statusLabels as $value => $label)
                    <option value="{{ $value }}" @selected($filters['status'] === $value)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="category" class="label">Categoria</label>
            <select id="category" name="category" class="input !py-2.5">
                <option value="">Tutte le categorie</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->slug }}" @selected($filters['category'] === $category->slug)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label for="featured" class="label">Vetrina</label>
            <select id="featured" name="featured" class="input !py-2.5">
                <option value="">Tutti</option>
                <option value="1" @selected($filters['featured'] === '1')>Solo in vetrina</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-dark !py-2.5">Filtra</button>
            <a href="{{ route('admin.listings.index') }}" class="btn-ghost !py-2.5">Reset</a>
        </div>
    </form>

    {{-- Chip stato --}}
    <div class="mt-4 flex flex-wrap gap-2">
        <a href="{{ route('admin.listings.index', array_filter(['q' => $filters['q'], 'category' => $filters['category'], 'featured' => $filters['featured']])) }}" class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['status'] === '' ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-200 bg-white text-ink-600 hover:border-ink-400' }}">
            Tutti <span class="opacity-60">{{ $totalStatus }}</span>
        </a>
        @foreach ($statusLabels as $value => $label)
            <a href="{{ route('admin.listings.index', array_filter(['status' => $value, 'q' => $filters['q'], 'category' => $filters['category'], 'featured' => $filters['featured']])) }}" class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $filters['status'] === $value ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-200 bg-white text-ink-600 hover:border-ink-400' }}">
                {{ $label }} <span class="opacity-60">{{ $statusCounts[$value] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    {{-- Tabella --}}
    <section class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1050px] text-left text-sm">
                <thead class="bg-ink-50/70 text-[11px] font-bold uppercase tracking-wide text-ink-400">
                    <tr>
                        <th class="px-5 py-3.5">Annuncio</th>
                        <th class="px-4 py-3.5">Venditore</th>
                        <th class="px-4 py-3.5">Prezzo</th>
                        <th class="px-4 py-3.5">Stato</th>
                        <th class="px-4 py-3.5">Vetrina</th>
                        <th class="px-4 py-3.5">Attività</th>
                        <th class="px-5 py-3.5 text-right">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($listings as $listing)
                        <tr class="align-top transition hover:bg-ink-50/40">
                            <td class="px-5 py-4">
                                <div class="flex items-start gap-3">
                                    <a href="{{ route('listings.show', $listing) }}" target="_blank" class="block h-14 w-20 shrink-0 overflow-hidden rounded-xl bg-ink-100">
                                        <img src="{{ $listing->image_url }}" alt="" class="h-full w-full object-cover">
                                    </a>
                                    <div class="min-w-0">
                                        <a href="{{ route('listings.show', $listing) }}" target="_blank" class="block max-w-[260px] truncate font-semibold text-ink-900 hover:text-brand-600">{{ $listing->title }}</a>
                                        <p class="mt-0.5 text-xs text-ink-400">{{ $listing->category->name }} · #{{ $listing->id }} · {{ $listing->created_at->format('d/m/Y') }}</p>
                                        <div class="mt-1.5 flex flex-wrap gap-1.5">
                                            @if ($listing->is_featured_now)
                                                <span class="badge-soft"><x-icon name="sparkles" class="h-3 w-3 text-brand-500" /> In vetrina</span>
                                            @endif
                                            @if ($listing->open_reports_count > 0)
                                                <span class="badge-red"><x-icon name="flag" class="h-3 w-3" /> {{ $listing->open_reports_count }} {{ $listing->open_reports_count === 1 ? 'segnalazione' : 'segnalazioni' }}</span>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <p class="max-w-[140px] truncate font-medium text-ink-800">{{ $listing->user->name }}</p>
                                <p class="mt-0.5 max-w-[150px] truncate text-xs text-ink-400">{{ $listing->user->email }}</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 font-display font-bold {{ $listing->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $listing->price_label }}</td>
                            <td class="px-4 py-4">
                                <span class="{{ $statusBadge($listing->status) }}">{{ $listing->status_label }}</span>
                                <form method="POST" action="{{ route('admin.listings.status', $listing) }}" class="mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <label for="status-{{ $listing->id }}" class="sr-only">Cambia stato</label>
                                    <select id="status-{{ $listing->id }}" name="status" data-auto-submit class="input !w-auto !rounded-full !px-3 !py-1.5 text-xs font-semibold">
                                        @foreach ($statusLabels as $value => $label)
                                            <option value="{{ $value }}" @selected($listing->status === $value)>{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>
                            <td class="px-4 py-4">
                                <form method="POST" action="{{ route('admin.listings.feature', $listing) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="inline-flex items-center gap-1.5 rounded-full border px-3 py-1.5 text-xs font-semibold transition {{ $listing->is_featured_now ? 'border-brand-300 bg-brand-50 text-brand-700 hover:bg-brand-100' : 'border-ink-200 bg-white text-ink-600 hover:border-ink-400' }}">
                                        <x-icon name="sparkles" class="h-3.5 w-3.5" />
                                        {{ $listing->is_featured_now ? 'Togli' : 'Metti in vetrina' }}
                                    </button>
                                </form>
                                @if ($listing->is_featured_now)
                                    <p class="mt-1.5 text-[11px] text-ink-400">fino al {{ $listing->featured_until?->format('d/m/Y') }}</p>
                                @endif
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-xs text-ink-500">
                                <p class="flex items-center gap-1.5"><x-icon name="eye" class="h-3.5 w-3.5 text-ink-400" /> {{ number_format($listing->views_count, 0, ',', '.') }} visite</p>
                                <p class="mt-1.5 flex items-center gap-1.5"><x-icon name="heart" class="h-3.5 w-3.5 text-ink-400" /> {{ $listing->favorites_count }} preferiti</p>
                                <p class="mt-1.5 flex items-center gap-1.5"><x-icon name="flag" class="h-3.5 w-3.5 text-ink-400" /> {{ $listing->reports_count }} segnalazioni</p>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex items-center justify-end gap-1">
                                    <a href="{{ route('listings.show', $listing) }}" target="_blank" class="icon-btn !h-9 !w-9" aria-label="Apri {{ $listing->title }}" title="Apri annuncio">
                                        <x-icon name="external-link" class="h-4 w-4" />
                                    </a>
                                    <form method="POST" action="{{ route('admin.listings.destroy', $listing) }}" data-confirm="Eliminare definitivamente l'annuncio &quot;{{ $listing->title }}&quot;? L'operazione non si può annullare.">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="grid h-9 w-9 place-items-center rounded-full text-red-500 transition hover:bg-red-50 hover:text-red-700" aria-label="Elimina {{ $listing->title }}" title="Elimina annuncio">
                                            <x-icon name="trash" class="h-4 w-4" />
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-6 py-14 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-ink-100 text-ink-400"><x-icon name="search" class="h-6 w-6" /></span>
                                <p class="mt-3 font-semibold text-ink-800">Nessun annuncio trovato</p>
                                <p class="mt-1 text-sm text-ink-500">Prova a cambiare i filtri di ricerca.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $listings->links('partials.pagination') }}
@endsection
