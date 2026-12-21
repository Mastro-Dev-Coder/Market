@extends('layouts.admin')

@section('title', 'Categorie')
@section('heading', 'Categorie')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Categorie</h1>
            <p class="mt-1.5 text-sm text-ink-500">Crea, rinomina, riordina o disattiva le categorie del mercato. Icona e colore compaiono in tutto il sito.</p>
        </div>
        <span class="badge-soft w-fit"><x-icon name="folder" class="h-4 w-4" /> {{ $categories->count() }} categorie</span>
    </div>

    <div class="mt-6 grid grid-cols-1 items-start gap-6 xl:grid-cols-[360px_minmax(0,1fr)]">
        {{-- Nuova categoria --}}
        <section class="card p-5 sm:p-6 xl:sticky xl:top-24">
            <span class="badge-brand"><x-icon name="plus" class="h-3 w-3" /> Nuova</span>
            <h2 class="mt-3 font-display text-2xl font-bold text-ink-950">Aggiungi categoria</h2>
            <p class="mt-1 text-sm text-ink-500">Comparirà subito nella home e nei filtri di ricerca.</p>

            <form method="POST" action="{{ route('admin.categories.store') }}" class="mt-5 space-y-4">
                @csrf
                <div>
                    <label for="new-name" class="label">Nome <span class="text-brand-500">*</span></label>
                    <input id="new-name" type="text" name="name" value="{{ old('name') }}" required maxlength="60" class="input @error('name') input-error @enderror" placeholder="Es. Giardinaggio">
                    @error('name')
                        <p class="error-text">{{ $message }}</p>
                    @enderror
                </div>
                <div>
                    <label for="new-description" class="label">Descrizione</label>
                    <input id="new-description" type="text" name="description" value="{{ old('description') }}" maxlength="255" class="input" placeholder="Una riga che spiega cosa contiene">
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="new-icon" class="label">Icona</label>
                        <select id="new-icon" name="icon" class="input !py-2.5">
                            @foreach ($icons as $key => $label)
                                <option value="{{ $key }}" @selected(old('icon', 'tag') === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label for="new-color" class="label">Colore</label>
                        <select id="new-color" name="color" class="input !py-2.5">
                            @foreach ($colors as $hex => $label)
                                <option value="{{ $hex }}" @selected(old('color', '#F05A24') === $hex)>{{ $label }} ({{ $hex }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-2 gap-3">
                    <div>
                        <label for="new-sort" class="label">Ordinamento</label>
                        <input id="new-sort" type="number" name="sort_order" value="{{ old('sort_order', 11) }}" min="0" max="999" class="input !py-2.5">
                    </div>
                    <div class="flex items-end pb-1">
                        <label class="flex w-full cursor-pointer items-center gap-2.5 rounded-2xl border border-ink-100 bg-ink-50/60 px-3.5 py-3 text-sm font-semibold text-ink-800">
                            <input type="hidden" name="is_active" value="0">
                            <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded accent-brand-500" @checked(old('is_active', '1') === '1')>
                            Attiva
                        </label>
                    </div>
                </div>
                <button type="submit" class="btn-primary w-full"><x-icon name="plus" class="h-4 w-4" /> Crea categoria</button>
            </form>
        </section>

        {{-- Elenco --}}
        <div class="space-y-4">
            @forelse ($categories as $category)
                <section class="card p-5">
                    <div class="flex flex-col gap-3 border-b border-ink-100 pb-4 sm:flex-row sm:items-center sm:justify-between">
                        <div class="flex min-w-0 items-center gap-3">
                            <span class="grid h-11 w-11 shrink-0 place-items-center rounded-2xl" style="background-color: color-mix(in srgb, {{ $category->color }} 13%, white); color: {{ $category->color }};">
                                <x-icon :name="$category->icon" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h2 class="truncate font-display text-xl font-bold text-ink-950">{{ $category->name }}</h2>
                                    @if ($category->is_active)
                                        <span class="badge-mint">Attiva</span>
                                    @else
                                        <span class="badge-soft">Nascosta</span>
                                    @endif
                                </div>
                                <p class="mt-0.5 text-xs text-ink-400">/{{ $category->slug }} · {{ $category->listings_count }} annunci ({{ $category->active_listings_count }} attivi)</p>
                            </div>
                        </div>
                        <div class="flex shrink-0 items-center gap-2">
                            <a href="{{ route('listings.index', ['category' => $category->slug]) }}" target="_blank" class="btn-ghost btn-sm"><x-icon name="external-link" class="h-4 w-4" /> Apri</a>
                            <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" data-confirm="Eliminare la categoria &quot;{{ $category->name }}&quot;? Puoi farlo solo se non contiene annunci.">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="grid h-9 w-9 place-items-center rounded-full text-red-500 transition hover:bg-red-50 hover:text-red-700 disabled:cursor-not-allowed disabled:opacity-30" aria-label="Elimina categoria {{ $category->name }}" title="{{ $category->listings_count > 0 ? 'Non puoi eliminare una categoria con annunci' : 'Elimina categoria' }}">
                                    <x-icon name="trash" class="h-4 w-4" />
                                </button>
                            </form>
                        </div>
                    </div>

                    <form method="POST" action="{{ route('admin.categories.update', $category) }}" class="mt-4">
                        @csrf
                        @method('PUT')
                        <div class="grid gap-3 sm:grid-cols-2 xl:grid-cols-12">
                            <div class="xl:col-span-3">
                                <label for="name-{{ $category->id }}" class="label">Nome</label>
                                <input id="name-{{ $category->id }}" type="text" name="name" value="{{ $category->name }}" required maxlength="60" class="input !py-2.5">
                            </div>
                            <div class="xl:col-span-3">
                                <label for="icon-{{ $category->id }}" class="label">Icona</label>
                                <select id="icon-{{ $category->id }}" name="icon" class="input !py-2.5">
                                    @foreach ($icons as $key => $label)
                                        <option value="{{ $key }}" @selected($category->icon === $key)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="xl:col-span-3">
                                <label for="color-{{ $category->id }}" class="label">Colore</label>
                                <select id="color-{{ $category->id }}" name="color" class="input !py-2.5">
                                    @foreach ($colors as $hex => $label)
                                        <option value="{{ $hex }}" @selected(strtoupper($category->color) === strtoupper($hex))>{{ $label }} ({{ $hex }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="xl:col-span-1">
                                <label for="sort-{{ $category->id }}" class="label">Ordine</label>
                                <input id="sort-{{ $category->id }}" type="number" name="sort_order" value="{{ $category->sort_order }}" min="0" max="999" class="input !py-2.5 !px-3">
                            </div>
                            <div class="flex items-end xl:col-span-2">
                                <label class="flex w-full cursor-pointer items-center gap-2.5 rounded-2xl border border-ink-100 bg-ink-50/60 px-3.5 py-2.5 text-sm font-semibold text-ink-800">
                                    <input type="hidden" name="is_active" value="0">
                                    <input type="checkbox" name="is_active" value="1" class="h-4 w-4 rounded accent-brand-500" @checked($category->is_active)>
                                    Attiva
                                </label>
                            </div>
                            <div class="sm:col-span-2 xl:col-span-12">
                                <label for="description-{{ $category->id }}" class="label">Descrizione</label>
                                <div class="flex flex-col gap-2 sm:flex-row">
                                    <input id="description-{{ $category->id }}" type="text" name="description" value="{{ $category->description }}" maxlength="255" class="input !py-2.5 flex-1" placeholder="Descrizione breve mostrata nell'intestazione della categoria">
                                    <button type="submit" class="btn-dark btn-sm shrink-0 justify-center !py-2.5"><x-icon name="check" class="h-4 w-4" /> Salva</button>
                                </div>
                            </div>
                        </div>
                    </form>
                </section>
            @empty
                <div class="card p-10 text-center text-sm text-ink-400">Nessuna categoria presente. Creane una dal modulo a sinistra.</div>
            @endforelse
        </div>
    </div>
@endsection
