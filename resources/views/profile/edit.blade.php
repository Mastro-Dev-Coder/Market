@extends('layouts.app')

@section('title', 'Profilo e impostazioni — Vicino')

@php
    $currentRegion = old('region', $user->region ?? '');
    $currentCity = old('city', $user->city ?? '');
    $currentCover = old('cover_color', $user->cover_color);
    $coverHex = $coverColors[$currentCover]['hex'] ?? $user->cover_hex;
@endphp

@section('content')
    <div class="bg-ink-950 text-white">
        <div class="container-page flex flex-col gap-5 py-9 sm:flex-row sm:items-end sm:justify-between lg:py-11">
            <div>
                <p class="flex items-center gap-1.5 text-xs font-semibold text-brand-300">
                    <x-icon name="settings" class="h-4 w-4" /> Impostazioni account
                </p>
                <h1 class="mt-2 font-display text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">Profilo e personalizzazione</h1>
                <p class="mt-2 max-w-xl text-sm leading-relaxed text-white/65">Decidi come ti vedono gli altri utenti: foto, copertina, bio e preferenze di contatto.</p>
            </div>
            <a href="{{ route('sellers.show', $user) }}" class="inline-flex w-fit shrink-0 items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20">
                <x-icon name="eye" class="h-4 w-4" /> Vedi profilo pubblico
            </a>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_340px]">
            <div class="space-y-6">
                <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf
                    @method('PUT')

                    {{-- Chi sei --}}
                    <section class="card p-6 sm:p-7">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-500"><x-icon name="user" class="h-[18px] w-[18px]" /></span>
                            <h2 class="font-display text-2xl font-bold text-ink-950">Chi sei</h2>
                        </div>

                        <div class="mt-6 flex flex-col gap-5 border-b border-ink-100 pb-6 sm:flex-row sm:items-center">
                            <div class="relative w-fit shrink-0">
                                <img id="avatar-preview" src="{{ $user->avatar_url ?? '' }}" alt="Foto profilo" class="h-20 w-20 rounded-full object-cover shadow-card ring-4 ring-white {{ $user->avatar_url ? '' : 'hidden' }}">
                                <span id="avatar-fallback" class="grid h-20 w-20 place-items-center rounded-full font-display text-2xl font-extrabold text-white shadow-card ring-4 ring-white {{ $user->avatar_url ? 'hidden' : '' }}" style="background-color: {{ $coverHex }};">{{ $user->initials }}</span>
                            </div>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-bold text-ink-950">Foto profilo</p>
                                <p class="mt-1 text-xs leading-relaxed text-ink-500">Un volto (o un logo) rende il profilo più affidabile. JPG, PNG o WEBP, massimo 2 MB.</p>
                                <div class="mt-3">
                                    <input id="avatar" type="file" name="avatar" accept="image/jpeg,image/png,image/webp" class="sr-only" data-avatar-input data-avatar-preview="#avatar-preview" data-avatar-fallback="#avatar-fallback">
                                    <label for="avatar" class="btn-outline btn-sm cursor-pointer">
                                        <x-icon name="camera" class="h-4 w-4" /> {{ $user->avatar ? 'Cambia foto' : 'Carica una foto' }}
                                    </label>
                                    @error('avatar')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 grid gap-5 sm:grid-cols-2">
                            <div>
                                <label for="name" class="label">Nome e cognome <span class="text-brand-500">*</span></label>
                                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="60" class="input @error('name') input-error @enderror">
                                @error('name')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="email" class="label">Email <span class="text-brand-500">*</span></label>
                                <input id="email" type="email" name="email" value="{{ old('email', $user->email) }}" required maxlength="120" class="input @error('email') input-error @enderror">
                                @error('email')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="phone" class="label">Telefono <span class="font-normal text-ink-400">(facoltativo)</span></label>
                                <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="30" placeholder="Es. +39 347 123 4567" class="input @error('phone') input-error @enderror">
                                @error('phone')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label for="region" class="label">Regione</label>
                                <select id="region" name="region" class="input @error('region') input-error @enderror" data-region-select data-city-target="#city-select">
                                    <option value="">Non indicare</option>
                                    @foreach (array_keys($regions) as $region)
                                        <option value="{{ $region }}" @selected($currentRegion === $region)>{{ $region }}</option>
                                    @endforeach
                                </select>
                                @error('region')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="city-select" class="label">Città</label>
                                <select id="city-select" name="city" class="input @error('city') input-error @enderror" data-cities='@json($regions)' data-placeholder="Scegli la città" data-all="1" data-selected="{{ $currentCity }}">
                                    <option value="">Scegli la città</option>
                                </select>
                                @error('city')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>
                            <div class="sm:col-span-2">
                                <div class="flex items-center justify-between gap-3">
                                    <label for="bio" class="label">Bio <span class="font-normal text-ink-400">(facoltativo)</span></label>
                                    <span class="mb-1.5 text-xs text-ink-400"><span id="bio-count">{{ strlen(old('bio', $user->bio ?? '')) }}</span>/600</span>
                                </div>
                                <textarea id="bio" name="bio" rows="4" maxlength="600" data-counter="#bio-count" class="input resize-y leading-relaxed @error('bio') input-error @enderror" placeholder="Racconta in due righe chi sei, cosa vendi di solito e come preferisci essere contattato.">{{ old('bio', $user->bio) }}</textarea>
                                @error('bio')
                                    <p class="error-text">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </section>

                    {{-- Copertina --}}
                    <section class="card p-6 sm:p-7">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-500"><x-icon name="image" class="h-[18px] w-[18px]" /></span>
                            <div>
                                <h2 class="font-display text-2xl font-bold text-ink-950">Colore di copertina</h2>
                                <p class="mt-0.5 text-sm text-ink-500">Scegli lo sfondo del tuo profilo pubblico.</p>
                            </div>
                        </div>

                        <div class="mt-5 grid grid-cols-2 gap-3 sm:grid-cols-3">
                            @foreach ($coverColors as $key => $color)
                                <label class="flex cursor-pointer items-center gap-3 rounded-2xl border border-ink-100 bg-white p-3 transition hover:border-ink-300 has-[:checked]:border-ink-950 has-[:checked]:bg-ink-50 {{ $currentCover === $key ? 'ring-2 ring-ink-950 ring-offset-2' : '' }}" data-cover-option>
                                    <input type="radio" name="cover_color" value="{{ $key }}" class="sr-only" data-cover-radio @checked($currentCover === $key)>
                                    <span class="h-9 w-9 shrink-0 rounded-full shadow-inner ring-2 ring-white" style="background-color: {{ $color['hex'] }};"></span>
                                    <span class="min-w-0">
                                        <span class="block text-sm font-bold text-ink-950">{{ $color['label'] }}</span>
                                        <span class="block truncate text-[11px] text-ink-400">{{ $color['hex'] }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('cover_color')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </section>

                    {{-- Privacy e notifiche --}}
                    <section class="card p-6 sm:p-7">
                        <div class="flex items-center gap-3">
                            <span class="grid h-9 w-9 place-items-center rounded-xl bg-brand-50 text-brand-500"><x-icon name="shield" class="h-[18px] w-[18px]" /></span>
                            <div>
                                <h2 class="font-display text-2xl font-bold text-ink-950">Privacy e notifiche</h2>
                                <p class="mt-0.5 text-sm text-ink-500">Decidi cosa mostrare e quando farti avvisare.</p>
                            </div>
                        </div>

                        <div class="mt-5 space-y-3">
                            @foreach ([
                                ['show_phone', 'Mostra il mio telefono negli annunci', 'Il numero compare solo negli annunci in cui scegli di mostrarlo. Puoi cambiarlo anche durante la pubblicazione.', $user->show_phone],
                                ['notify_messages', 'Avvisami quando ricevo un messaggio', 'Ricevi una notifica nell\'area personale per ogni nuovo messaggio ricevuto.', $user->notify_messages],
                                ['notify_reviews', 'Avvisami quando ricevo una recensione', 'Ti avvisiamo quando un utente lascia o aggiorna una recensione sul tuo profilo.', $user->notify_reviews],
                            ] as [$name, $title, $text, $default])
                                <label class="flex cursor-pointer items-start gap-3.5 rounded-2xl border border-ink-100 bg-ink-50/60 px-4 py-4 transition hover:border-ink-200">
                                    <input type="hidden" name="{{ $name }}" value="0">
                                    <input type="checkbox" name="{{ $name }}" value="1" class="mt-0.5 h-4 w-4 rounded accent-brand-500" @checked((bool) old($name, $default))>
                                    <span>
                                        <span class="block text-sm font-semibold text-ink-900">{{ $title }}</span>
                                        <span class="mt-0.5 block text-xs leading-relaxed text-ink-500">{{ $text }}</span>
                                    </span>
                                </label>
                            @endforeach
                        </div>

                        <div class="mt-6 flex flex-col-reverse gap-3 sm:flex-row sm:items-center sm:justify-end">
                            <a href="{{ route('dashboard') }}" class="btn-ghost justify-center">Annulla</a>
                            <button type="submit" class="btn-primary">
                                <x-icon name="check" class="h-4 w-4" /> Salva modifiche
                            </button>
                        </div>
                    </section>
                </form>

                {{-- Password --}}
                <form method="POST" action="{{ route('profile.password') }}" class="card p-6 sm:p-7">
                    @csrf
                    @method('PUT')
                    <div class="flex items-center gap-3">
                        <span class="grid h-9 w-9 place-items-center rounded-xl bg-ink-100 text-ink-700"><x-icon name="lock" class="h-[18px] w-[18px]" /></span>
                        <div>
                            <h2 class="font-display text-2xl font-bold text-ink-950">Cambia password</h2>
                            <p class="mt-0.5 text-sm text-ink-500">Almeno 8 caratteri, con una lettera e un numero.</p>
                        </div>
                    </div>

                    <div class="mt-5 grid gap-5 sm:grid-cols-3">
                        <div>
                            <label for="current_password" class="label">Password attuale</label>
                            <input id="current_password" type="password" name="current_password" required autocomplete="current-password" class="input @error('current_password') input-error @enderror">
                            @error('current_password')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password" class="label">Nuova password</label>
                            <input id="password" type="password" name="password" required autocomplete="new-password" class="input @error('password') input-error @enderror">
                            @error('password')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Ripeti nuova password</label>
                            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" class="input">
                        </div>
                    </div>

                    <div class="mt-5 flex justify-end">
                        <button type="submit" class="btn-dark">
                            <x-icon name="lock" class="h-4 w-4" /> Aggiorna password
                        </button>
                    </div>
                </form>
            </div>

            {{-- Anteprima --}}
            <aside class="space-y-5 lg:sticky lg:top-32">
                <div class="card overflow-hidden">
                    <div class="cover-gradient relative h-28" data-cover-preview style="--cover: {{ $coverHex }};">
                        <div class="hero-pattern absolute inset-0 opacity-40"></div>
                        <span class="absolute right-4 top-4 rounded-full bg-white/15 px-3 py-1 text-[11px] font-semibold text-white backdrop-blur">Anteprima profilo</span>
                    </div>
                    <div class="px-6 pb-6">
                        <div class="-mt-10 flex items-end justify-between gap-3">
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="" class="h-20 w-20 rounded-full object-cover shadow-card ring-4 ring-white">
                            @else
                                <span class="grid h-20 w-20 place-items-center rounded-full font-display text-2xl font-extrabold text-white shadow-card ring-4 ring-white" style="background-color: {{ $coverHex }};">{{ $user->initials }}</span>
                            @endif
                            <span class="badge-mint mb-1"><x-icon name="check-circle" class="h-3.5 w-3.5" /> Profilo attivo</span>
                        </div>
                        <h2 class="mt-4 font-display text-2xl font-extrabold text-ink-950">{{ $user->name }}</h2>
                        <p class="mt-1 flex items-center gap-1.5 text-sm text-ink-500">
                            <x-icon name="map-pin" class="h-4 w-4 text-ink-400" />
                            {{ $user->city ? $user->city.($user->region ? ', '.$user->region : '') : 'Città non indicata' }}
                        </p>
                        @if ($user->bio)
                            <p class="mt-3 line-clamp-4 text-sm leading-relaxed text-ink-600">{{ $user->bio }}</p>
                        @else
                            <p class="mt-3 rounded-2xl bg-ink-50 px-4 py-3 text-xs leading-relaxed text-ink-500">La tua bio apparirà qui. Racconta in due righe che tipo di venditore sei.</p>
                        @endif

                        <div class="mt-5 grid grid-cols-2 gap-3 border-t border-ink-100 pt-5 text-center">
                            <div class="rounded-2xl bg-ink-50 px-3 py-3">
                                <p class="font-display text-2xl font-extrabold text-ink-950">{{ $user->active_listings_count }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-ink-500">Annunci attivi</p>
                            </div>
                            <div class="rounded-2xl bg-ink-50 px-3 py-3">
                                <p class="font-display text-2xl font-extrabold text-ink-950">{{ $user->reviews_count > 0 ? number_format((float) $user->reviews_avg_rating, 1, ',', '.') : '—' }}</p>
                                <p class="mt-0.5 text-[11px] font-medium text-ink-500">Valutazione media</p>
                            </div>
                        </div>

                        <a href="{{ route('sellers.show', $user) }}" class="btn-outline btn-sm mt-5 w-full">
                            Apri il profilo pubblico <x-icon name="external-link" class="h-4 w-4" />
                        </a>
                    </div>
                </div>

                <div class="card p-6">
                    <h2 class="flex items-center gap-2 font-display text-lg font-bold text-ink-950">
                        <x-icon name="sparkles" class="h-5 w-5 text-brand-500" /> Piccoli ritocchi, grandi differenze
                    </h2>
                    <ul class="mt-3 space-y-2.5 text-sm leading-relaxed text-ink-600">
                        <li class="flex gap-2.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint-600" /> Una foto profilo reale aumenta le risposte.</li>
                        <li class="flex gap-2.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint-600" /> Indica la tua città: aiuta chi cerca vicino a te.</li>
                        <li class="flex gap-2.5"><x-icon name="check" class="mt-0.5 h-4 w-4 shrink-0 text-mint-600" /> Una bio breve e concreta ispira fiducia.</li>
                    </ul>
                </div>
            </aside>
        </div>
    </div>
@endsection
