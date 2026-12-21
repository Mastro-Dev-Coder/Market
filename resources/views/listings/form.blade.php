@extends('layouts.app')

@php
    $editing = $listing !== null;
    $existingImages = $editing ? $listing->images : collect();
    $currentRegion = old('region', $listing->region ?? '');
    $currentCity = old('city', $listing->city ?? '');
    $isFreeChecked = (bool) old('free', $editing && $listing->is_free);
@endphp

@section('title', ($editing ? 'Modifica annuncio' : 'Pubblica un annuncio').' — Vicino')

@section('content')
    <div class="bg-ink-950 text-white">
        <div class="container-page py-8 lg:py-10">
            <nav class="flex items-center gap-1.5 text-xs text-white/50" aria-label="Breadcrumb">
                <a href="{{ route('dashboard') }}" class="transition hover:text-white">Dashboard</a>
                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                <a href="{{ route('listings.mine') }}" class="transition hover:text-white">I miei annunci</a>
                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                <span class="text-white/80">{{ $editing ? 'Modifica' : 'Nuovo annuncio' }}</span>
            </nav>
            <h1 class="mt-3 font-display text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">{{ $editing ? 'Modifica il tuo annuncio' : 'Pubblica un annuncio' }}</h1>
            <p class="mt-2 max-w-2xl text-sm leading-relaxed text-white/65 sm:text-base">
                {{ $editing ? 'Aggiorna foto, prezzo e dettagli: le modifiche sono visibili subito.' : 'Ci vogliono meno di due minuti. Descrivi bene l\'oggetto e aggiungi qualche foto: gli annunci completi ricevono più risposte.' }}
            </p>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        <form method="POST" action="{{ $editing ? route('listings.update', $listing) : route('listings.store') }}" enctype="multipart/form-data" class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_330px]">
            @csrf
            @if ($editing)
                @method('PUT')
            @endif

            <div class="space-y-6">
                {{-- Categoria e condizione --}}
                <section class="card p-6 sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 font-display text-base font-extrabold text-brand-600">1</span>
                        <h2 class="font-display text-2xl font-bold text-ink-950">Cosa stai vendendo?</h2>
                    </div>
                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="category_id" class="label">Categoria <span class="text-brand-500">*</span></label>
                            <select id="category_id" name="category_id" required class="input @error('category_id') input-error @enderror">
                                <option value="">Scegli la categoria</option>
                                @foreach ($categories as $category)
                                    <option value="{{ $category->id }}" @selected((string) old('category_id', $listing->category_id ?? '') === (string) $category->id)>{{ $category->name }}</option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="condition" class="label">Condizione <span class="text-brand-500">*</span></label>
                            <select id="condition" name="condition" required class="input @error('condition') input-error @enderror">
                                @foreach ($conditions as $value => $label)
                                    <option value="{{ $value }}" @selected(old('condition', $listing->condition ?? 'buono') === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                            @error('condition')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>
                </section>

                {{-- Titolo e descrizione --}}
                <section class="card p-6 sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 font-display text-base font-extrabold text-brand-600">2</span>
                        <h2 class="font-display text-2xl font-bold text-ink-950">Racconta l'oggetto</h2>
                    </div>

                    <div class="mt-5">
                        <div class="flex items-center justify-between gap-3">
                            <label for="title" class="label">Titolo <span class="text-brand-500">*</span></label>
                            <span class="mb-1.5 text-xs text-ink-400"><span data-counter="#title-count" id="title-count">{{ strlen(old('title', $listing->title ?? '')) }}</span>/90</span>
                        </div>
                        <input id="title" type="text" name="title" value="{{ old('title', $listing->title ?? '') }}" required minlength="8" maxlength="90" data-counter="#title-count" class="input @error('title') input-error @enderror" placeholder="Es. Bici da città vintage con cestino, taglia M">
                        <p class="hint">Sii specifico: marca, modello, taglia o misura. Evita le maiuscole e i punti esclamativi.</p>
                        @error('title')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="mt-5">
                        <div class="flex items-center justify-between gap-3">
                            <label for="description" class="label">Descrizione <span class="text-brand-500">*</span></label>
                            <span class="mb-1.5 text-xs text-ink-400"><span data-counter="#description-count" id="description-count">{{ strlen(old('description', $listing->description ?? '')) }}</span>/4000</span>
                        </div>
                        <textarea id="description" name="description" rows="8" required minlength="30" maxlength="4000" data-counter="#description-count" class="input resize-y leading-relaxed @error('description') input-error @enderror" placeholder="Descrivi le condizioni reali, il motivo della vendita, cosa è incluso e come preferisci concludere (ritiro a mano, spedizione...).">{{ old('description', $listing->description ?? '') }}</textarea>
                        <p class="hint">Almeno 30 caratteri. Chi legge vuole sapere com'è tenuto l'oggetto e se ci sono difetti.</p>
                        @error('description')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>
                </section>

                {{-- Prezzo --}}
                <section class="card p-6 sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 font-display text-base font-extrabold text-brand-600">3</span>
                        <h2 class="font-display text-2xl font-bold text-ink-950">Prezzo</h2>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-[1fr_1fr]">
                        <div>
                            <label for="price-input" class="label">Prezzo in euro</label>
                            <div class="relative">
                                <span class="pointer-events-none absolute left-4 top-1/2 -translate-y-1/2 font-display text-lg font-bold text-ink-400">€</span>
                                <input id="price-input" type="number" name="price" value="{{ old('price', $editing ? (float) $listing->price : '') }}" min="0" max="9999999" step="0.01" inputmode="decimal" class="input !pl-9 font-display !text-lg !font-bold @error('price') input-error @enderror" placeholder="0" aria-describedby="price-hint">
                            </div>
                            <p id="price-hint" class="hint">Inserisci 0 o spunta "Regalo" se vuoi regalare l'oggetto.</p>
                            @error('price')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="space-y-3">
                            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-ink-100 bg-ink-50/60 px-4 py-3 transition hover:border-ink-200">
                                <input type="checkbox" name="free" value="1" class="h-4 w-4 rounded accent-brand-500" data-free-toggle="#price-input" @checked($isFreeChecked)>
                                <span>
                                    <span class="flex items-center gap-1.5 text-sm font-semibold text-ink-900"><x-icon name="gift" class="h-4 w-4 text-mint-600" /> Lo regalo</span>
                                    <span class="mt-0.5 block text-xs text-ink-500">L'annuncio mostrerà "Regalo" invece del prezzo.</span>
                                </span>
                            </label>

                            <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-ink-100 bg-ink-50/60 px-4 py-3 transition hover:border-ink-200">
                                <input type="hidden" name="negotiable" value="0">
                                <input type="checkbox" name="negotiable" value="1" class="h-4 w-4 rounded accent-brand-500" @checked((bool) old('negotiable', $listing->negotiable ?? false))>
                                <span class="text-sm font-semibold text-ink-900">Prezzo trattabile</span>
                            </label>
                        </div>
                    </div>
                </section>

                {{-- Foto --}}
                <section class="card p-6 sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 font-display text-base font-extrabold text-brand-600">4</span>
                        <h2 class="font-display text-2xl font-bold text-ink-950">Aggiungi le foto</h2>
                    </div>

                    @if ($existingImages->isNotEmpty())
                        <p class="mt-5 text-sm font-semibold text-ink-800">Foto attuali <span class="font-normal text-ink-400">({{ $existingImages->count() }} di 6)</span></p>
                        <div class="mt-3 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($existingImages as $image)
                                <label class="group relative block cursor-pointer overflow-hidden rounded-2xl border border-ink-100 bg-ink-50">
                                    <img src="{{ $image->url }}" alt="Foto attuale {{ $loop->iteration }}" class="aspect-[4/3] w-full object-cover">
                                    <span class="absolute inset-x-2 bottom-2 flex items-center justify-between gap-2 rounded-xl bg-white/95 px-2.5 py-1.5 text-[11px] font-semibold text-ink-700 shadow-sm backdrop-blur">
                                        <span class="flex items-center gap-1.5">
                                            <input type="checkbox" name="remove_images[]" value="{{ $image->id }}" class="h-3.5 w-3.5 rounded accent-red-600">
                                            Rimuovi
                                        </span>
                                        @if ($loop->first)
                                            <span class="text-[10px] font-bold text-brand-600">Copertina</span>
                                        @endif
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        <p class="hint">La prima foto è la copertina dell'annuncio. Se ne rimuovi una, puoi caricarne subito un'altra qui sotto.</p>
                    @endif

                    <div class="mt-5">
                        <input id="images" type="file" name="images[]" accept="image/jpeg,image/png,image/webp" multiple class="sr-only @error('images') input-error @enderror" data-image-input data-image-preview="#image-preview" data-image-count="#image-count" data-file-name="#file-name" @if (! $editing) required @endif>
                        <label for="images" class="flex cursor-pointer flex-col items-center justify-center rounded-3xl border-2 border-dashed border-ink-200 bg-ink-50/50 px-6 py-9 text-center transition hover:border-brand-400 hover:bg-brand-50/50">
                            <span class="grid h-12 w-12 place-items-center rounded-2xl bg-white text-brand-500 shadow-sm">
                                <x-icon name="upload" class="h-6 w-6" />
                            </span>
                            <span class="mt-3 font-semibold text-ink-900">{{ $editing ? 'Aggiungi altre foto' : 'Trascina o scegli le foto' }}</span>
                            <span class="mt-1 text-xs text-ink-500" id="file-name">Nessun file selezionato</span>
                            <span class="mt-1.5 text-xs text-ink-400">JPG, PNG o WEBP · massimo 6 foto · 4 MB ciascuna</span>
                        </label>
                        @error('images')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                        @error('images.*')
                            <p class="error-text">{{ $message }}</p>
                        @enderror

                        <div id="image-preview" class="mt-4 grid grid-cols-2 gap-3 sm:grid-cols-3 [&:empty]:hidden [&:not(:empty)]:grid"></div>
                    </div>
                </section>

                {{-- Luogo e contatti --}}
                <section class="card p-6 sm:p-7">
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 font-display text-base font-extrabold text-brand-600">5</span>
                        <h2 class="font-display text-2xl font-bold text-ink-950">Dove e come</h2>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="region" class="label">Regione <span class="text-brand-500">*</span></label>
                            <select id="region" name="region" required class="input @error('region') input-error @enderror" data-region-select data-city-target="#city-select">
                                <option value="">Scegli la regione</option>
                                @foreach (array_keys($regions) as $region)
                                    <option value="{{ $region }}" @selected($currentRegion === $region)>{{ $region }}</option>
                                @endforeach
                            </select>
                            @error('region')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="city-select" class="label">Città <span class="text-brand-500">*</span></label>
                            <select id="city-select" name="city" required class="input @error('city') input-error @enderror" data-cities='@json($regions)' data-placeholder="Scegli la città" data-selected="{{ $currentCity }}">
                                <option value="">Scegli la città</option>
                            </select>
                            @error('city')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="postal_code" class="label">CAP <span class="font-normal text-ink-400">(facoltativo)</span></label>
                            <input id="postal_code" type="text" name="postal_code" value="{{ old('postal_code', $listing->postal_code ?? '') }}" maxlength="10" inputmode="numeric" class="input @error('postal_code') input-error @enderror" placeholder="Es. 20135">
                            @error('postal_code')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="phone" class="label">Telefono <span class="font-normal text-ink-400">(facoltativo)</span></label>
                            <input id="phone" type="tel" name="phone" value="{{ old('phone', $listing->phone ?? auth()->user()->phone ?? '') }}" maxlength="30" class="input @error('phone') input-error @enderror" placeholder="Es. +39 347 123 4567">
                            @error('phone')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="mt-5 space-y-3">
                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-ink-100 bg-ink-50/60 px-4 py-3.5 transition hover:border-ink-200">
                            <input type="hidden" name="show_phone" value="0">
                            <input type="checkbox" name="show_phone" value="1" class="mt-0.5 h-4 w-4 rounded accent-brand-500" @checked((bool) old('show_phone', $listing->show_phone ?? auth()->user()->show_phone ?? false))>
                            <span>
                                <span class="block text-sm font-semibold text-ink-900">Mostra il numero nell'annuncio</span>
                                <span class="mt-0.5 block text-xs text-ink-500">Chi visita l'annuncio potrà premere "Mostra numero" e chiamarti.</span>
                            </span>
                        </label>

                        <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-ink-100 bg-ink-50/60 px-4 py-3.5 transition hover:border-ink-200">
                            <input type="hidden" name="shipping" value="0">
                            <input type="checkbox" name="shipping" value="1" class="mt-0.5 h-4 w-4 rounded accent-brand-500" @checked((bool) old('shipping', $listing->shipping ?? false))>
                            <span>
                                <span class="flex items-center gap-1.5 text-sm font-semibold text-ink-900"><x-icon name="truck" class="h-4 w-4 text-ink-400" /> Disponibile per la spedizione</span>
                                <span class="mt-0.5 block text-xs text-ink-500">L'oggetto può essere spedito, oltre al ritiro a mano.</span>
                            </span>
                        </label>
                    </div>
                </section>

                <div class="flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-between">
                    <a href="{{ $editing ? route('listings.show', $listing) : route('listings.mine') }}" class="btn-ghost justify-center">Annulla</a>
                    <button type="submit" class="btn-primary btn-lg">
                        @if ($editing)
                            <x-icon name="check" class="h-5 w-5" /> Salva modifiche
                        @else
                            <x-icon name="sparkles" class="h-5 w-5" /> Pubblica annuncio
                        @endif
                    </button>
                </div>
            </div>

            {{-- Suggerimenti --}}
            <aside class="space-y-5 lg:sticky lg:top-32">
                <div class="rounded-3xl bg-ink-950 p-6 text-white">
                    <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-brand-300">
                        <x-icon name="sparkles" class="h-5 w-5" />
                    </span>
                    <h2 class="mt-4 font-display text-xl font-bold text-white">Un annuncio che funziona</h2>
                    <ul class="mt-4 space-y-3 text-sm leading-relaxed text-white/70">
                        <li class="flex gap-2.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint-400" /> Foto nitide, scattate con luce naturale.</li>
                        <li class="flex gap-2.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint-400" /> Titolo concreto, senza abbreviazioni strane.</li>
                        <li class="flex gap-2.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint-400" /> Difetti dichiarati: eviti perdite di tempo.</li>
                        <li class="flex gap-2.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint-400" /> Prezzo realistico: guarda annunci simili.</li>
                    </ul>
                </div>

                <div class="card p-6">
                    <h2 class="flex items-center gap-2 font-display text-lg font-bold text-ink-950">
                        <x-icon name="camera" class="h-5 w-5 text-brand-500" />
                        Foto migliori in 30 secondi
                    </h2>
                    <p class="mt-2 text-sm leading-relaxed text-ink-500">Metti l'oggetto su una superficie pulita, vicino a una finestra. Scatta da vicino e da lontano, senza flash. La prima foto sarà la copertina.</p>
                </div>

                <div class="flex items-start gap-3 rounded-3xl border border-mint-200 bg-mint-50 p-5">
                    <x-icon name="shield" class="mt-0.5 h-5 w-5 shrink-0 text-mint-700" />
                    <p class="text-sm leading-relaxed text-ink-700">Gli annunci sono pubblicati subito. Il team controlla le segnalazioni e può sospendere quelli che non rispettano le regole.</p>
                </div>
            </aside>
        </form>
    </div>
@endsection
