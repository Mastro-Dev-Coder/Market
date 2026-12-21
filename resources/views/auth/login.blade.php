@extends('layouts.app')

@section('title', 'Accedi — Vicino')

@section('content')
    <div class="container-page py-10 lg:py-16">
        <div class="mx-auto grid max-w-6xl items-stretch gap-8 lg:grid-cols-[1fr_0.9fr]">
            <div class="card p-7 sm:p-10">
                <span class="badge-soft"><x-icon name="user" class="h-3.5 w-3.5" /> Area personale</span>
                <h1 class="mt-4 font-display text-3xl font-extrabold tracking-[-0.035em] text-ink-950 sm:text-4xl">Bentornato su Vicino</h1>
                <p class="mt-2.5 text-sm leading-relaxed text-ink-500">Accedi per gestire i tuoi annunci, leggere i messaggi e continuare le trattative.</p>

                @if (session('status'))
                    <div class="mt-5 rounded-2xl border border-mint-200 bg-mint-50 px-4 py-3 text-sm font-medium text-mint-700">{{ session('status') }}</div>
                @endif

                <form id="login-form" method="POST" action="{{ route('login.store') }}" class="mt-7 space-y-5">
                    @csrf
                    <div>
                        <label for="email" class="label">Email</label>
                        <div class="relative">
                            <x-icon name="mail" class="pointer-events-none absolute left-4 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-ink-400" />
                            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username" placeholder="nome@esempio.it" class="input !pl-11 @error('email') input-error @enderror">
                        </div>
                        @error('email')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password" class="label">Password</label>
                        <div class="relative">
                            <x-icon name="lock" class="pointer-events-none absolute left-4 top-1/2 h-[18px] w-[18px] -translate-y-1/2 text-ink-400" />
                            <input id="password" type="password" name="password" required autocomplete="current-password" placeholder="La tua password" class="input !pl-11 @error('password') input-error @enderror">
                        </div>
                        @error('password')
                            <p class="error-text">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="flex items-center justify-between gap-3">
                        <label class="flex cursor-pointer items-center gap-2.5 text-sm text-ink-600">
                            <input type="checkbox" name="remember" value="1" class="h-4 w-4 rounded accent-brand-500" @checked(old('remember'))>
                            Ricordami su questo dispositivo
                        </label>
                    </div>

                    <button type="submit" class="btn-primary btn-lg w-full">
                        Accedi
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </button>
                </form>

                <div class="my-6 flex items-center gap-3">
                    <span class="h-px flex-1 bg-ink-100"></span>
                    <span class="text-xs font-medium text-ink-400">Account demo per provare subito</span>
                    <span class="h-px flex-1 bg-ink-100"></span>
                </div>

                <div class="grid gap-3 sm:grid-cols-2">
                    <button type="button" data-fill-email="demo@vicino.it" data-fill-password="password" class="group rounded-2xl border border-ink-200 bg-white p-4 text-left transition hover:border-brand-400 hover:bg-brand-50/50">
                        <span class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-sm font-bold text-ink-950"><x-icon name="user" class="h-4 w-4 text-brand-500" /> Utente demo</span>
                            <span class="text-[11px] font-semibold text-brand-600 opacity-0 transition group-hover:opacity-100">Compila</span>
                        </span>
                        <span class="mt-2 block text-xs leading-relaxed text-ink-500">demo@vicino.it<br>password</span>
                    </button>
                    <button type="button" data-fill-email="admin@vicino.it" data-fill-password="password" class="group rounded-2xl border border-ink-200 bg-ink-950 p-4 text-left text-white transition hover:border-brand-400 hover:bg-ink-900">
                        <span class="flex items-center justify-between gap-2">
                            <span class="flex items-center gap-2 text-sm font-bold"><x-icon name="shield" class="h-4 w-4 text-brand-400" /> Admin</span>
                            <span class="text-[11px] font-semibold text-brand-300 opacity-0 transition group-hover:opacity-100">Compila</span>
                        </span>
                        <span class="mt-2 block text-xs leading-relaxed text-white/60">admin@vicino.it<br>password</span>
                    </button>
                </div>

                <p class="mt-7 text-center text-sm text-ink-500">
                    Non hai ancora un account?
                    <a href="{{ route('register') }}" class="link-brand">Registrati gratis</a>
                </p>
            </div>

            <div class="relative hidden overflow-hidden rounded-[32px] bg-ink-950 p-10 text-white lg:flex lg:flex-col lg:justify-between">
                <img src="{{ asset('images/listings/sofa.jpg') }}" alt="" class="absolute inset-0 h-full w-full object-cover opacity-25">
                <div class="absolute inset-0 bg-gradient-to-b from-ink-950/70 via-ink-950/85 to-ink-950"></div>
                <div class="relative">
                    <span class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-3.5 py-1.5 text-xs font-semibold text-white/85 backdrop-blur">
                        <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                        Il mercato sotto casa
                    </span>
                    <h2 class="mt-6 max-w-sm font-display text-4xl font-extrabold leading-[1.02] tracking-[-0.035em]">Quello che non usi, per qualcuno è un affare.</h2>
                    <p class="mt-4 max-w-sm text-sm leading-relaxed text-white/65">Torna alle tue trattative, ai tuoi annunci e alle persone della tua zona.</p>
                </div>

                <div class="relative mt-10 space-y-3">
                    @foreach ([
                        ['message', 'Rispondi in un posto solo', 'Tutte le conversazioni con acquirenti e venditori, ordinate e sempre con te.'],
                        ['tag', 'Gestisci i tuoi annunci', 'Cambia stato, aggiorna il prezzo e metti in vetrina quello che vuoi vendere prima.'],
                        ['shield', 'Compra e vendi con calma', 'Consigli chiari e segnalazioni gestite dal team di Vicino.'],
                    ] as [$icon, $title, $text])
                        <div class="flex items-start gap-3.5 rounded-2xl border border-white/10 bg-white/[0.06] p-4 backdrop-blur">
                            <span class="grid h-10 w-10 shrink-0 place-items-center rounded-xl bg-white/10 text-brand-300">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                            <div>
                                <p class="text-sm font-bold text-white">{{ $title }}</p>
                                <p class="mt-1 text-xs leading-relaxed text-white/60">{{ $text }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
@endsection
