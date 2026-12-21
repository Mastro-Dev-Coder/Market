@extends('layouts.app')

@section('title', 'Registrati — Vicino')

@section('content')
    <div class="container-page py-10 lg:py-16">
        <div class="mx-auto grid max-w-6xl items-stretch gap-8 lg:grid-cols-[0.9fr_1fr]">
            <div class="relative hidden overflow-hidden rounded-[32px] bg-ink-950 p-10 text-white lg:flex lg:flex-col lg:justify-between">
                <img src="{{ asset('images/listings/bike.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
                <div class="absolute inset-0 bg-gradient-to-b from-ink-950/70 via-ink-950/85 to-ink-950"></div>
                <div class="relative">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85 backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                        Gratis, davvero
                    </span>
                    <h2 class="mt-6 max-w-sm font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.035em]">Da cosa cominciamo? Dallo svuotare quel ripostiglio.</h2>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/65">Crea il tuo account, pubblica il primo annuncio e incontra chi abita vicino a te.</p>
                </div>

                <ul class="relative mt-10 space-y-4">
                    @foreach ([
                        'Pubblica annunci senza limiti e senza commissioni.',
                        'Scrivi e ricevi messaggi in una chat dedicata.',
                        'Salva i preferiti e ritrova subito quello che ti piace.',
                        'Personalizza il profilo: foto, bio, copertina e privacy.',
                    ] as $benefit)
                        <li class="flex items-start gap-3 text-sm leading-relaxed text-white/75">
                            <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-mint-500 text-ink-950">
                                <x-icon name="check" class="h-3.5 w-3.5" />
                            </span>
                            {{ $benefit }}
                        </li>
                    @endforeach
                </ul>
            </div>

            <div class="card p-7 sm:p-10">
                <span class="badge-soft"><x-icon name="sparkles" class="h-3.5 w-3.5" /> Nuovo account</span>
                <h1 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.035em] text-ink-950 sm:text-4xl">Crea il tuo account</h1>
                <p class="mt-2.5 text-sm leading-relaxed text-ink-500">Bastano pochi secondi. Potrai personalizzare il profilo quando vuoi.</p>

                <form method="POST" action="{{ route('register.store') }}" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="name" class="label">Nome e cognome</label>
                        <div class="relative">
                            <x-icon name="user" class="pointer-events-none absolute left-4 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-ink-400" />
                            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name" maxlength="60" placeholder="Es. Giulia Ferri" class="input !pl-11 @error('name') input-error @enderror">
                        </div>
                        @error('name')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="email" class="label">Email</label>
                        <div class="relative">
                            <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-ink-400" />
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email" maxlength="120" placeholder="nome@esempio.it" class="input !pl-11 @error('email') input-error @enderror">
                        </div>
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid gap-5 sm:grid-cols-2">
                        <div>
                            <label for="password" class="label">Password</label>
                            <div class="relative">
                                <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-ink-400" />
                                <input id="password" type="password" name="password" required autocomplete="new-password" placeholder="Almeno 8 caratteri" class="input !pl-11 @error('password') input-error @enderror">
                            </div>
                            @error('password')
                                <p class="error-text">{{ $message }}</p>
                            @enderror
                        </div>
                        <div>
                            <label for="password_confirmation" class="label">Ripeti password</label>
                            <div class="relative">
                                <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-ink-400" />
                                <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password" placeholder="Ripeti la password" class="input !pl-11">
                            </div>
                        </div>
                    </div>
                    <p class="hint -mt-2">Almeno 8 caratteri, con una lettera e un numero.</p>

                    <label class="flex cursor-pointer items-start gap-3 rounded-2xl border border-ink-100 bg-ink-50/60 px-4 py-3.5">
                        <input type="checkbox" name="terms" value="1" required class="mt-0.5 h-4 w-4 rounded accent-brand-500" @checked(old('terms'))>
                        <span class="text-sm leading-relaxed text-ink-600">
                            Ho letto e accetto i termini del servizio e l'informativa privacy. I miei dati saranno usati solo per far funzionare Vicino.
                        </span>
                    </label>
                    @error('terms')
                        <p class="error-text -mt-2">{{ $message }}</p>
                    @enderror

                    <button type="submit" class="btn-primary btn-lg w-full">
                        Crea il mio account
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </form>

                <p class="mt-7 text-center text-sm text-ink-500">
                    Hai già un account?
                    <a href="{{ route('login') }}" class="link-brand">Accedi</a>
                </p>
            </div>
        </div>
    </div>
@endsection
