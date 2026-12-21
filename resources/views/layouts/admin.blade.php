<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Dashboard') — Admin Vicino</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-[#f3f5f9] font-sans text-ink-900 antialiased">
    @php
        $adminUser = auth()->user();
        $linkBase = 'flex items-center gap-3 rounded-2xl px-3.5 py-2.5 text-sm font-medium transition';
        $linkActive = 'bg-white/10 text-white';
        $linkIdle = 'text-white/55 hover:bg-white/5 hover:text-white';
    @endphp

    <div class="flex min-h-screen">
        {{-- Sidebar --}}
        <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 flex w-64 -translate-x-full flex-col bg-ink-950 text-white transition-transform duration-300 lg:static lg:translate-x-0">
            <div class="flex items-center justify-between gap-3 px-5 pb-5 pt-6">
                <x-logo :href="route('admin.dashboard')" light />
                <button type="button" class="icon-btn !text-white/70 hover:!bg-white/10 hover:!text-white lg:hidden" data-admin-close aria-label="Chiudi menu admin">
                    <x-icon name="x" class="h-5 w-5" />
                </button>
            </div>

            <div class="px-5">
                <span class="inline-flex items-center gap-1.5 rounded-full border border-brand-400/30 bg-brand-500/15 px-3 py-1 text-[11px] font-bold text-brand-300">
                    <x-icon name="shield" class="h-3.5 w-3.5" /> Pannello amministratore
                </span>
            </div>

            <nav class="mt-5 flex-1 space-y-6 overflow-y-auto px-3 pb-6">
                <div>
                    <p class="px-3.5 pb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-white/35">Gestione</p>
                    <div class="space-y-1">
                        <a href="{{ route('admin.dashboard') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.dashboard') ? $linkActive : $linkIdle }}">
                            <x-icon name="grid" class="h-[18px] w-[18px]" /> Dashboard
                        </a>
                        <a href="{{ route('admin.listings.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.listings.*') ? $linkActive : $linkIdle }}">
                            <x-icon name="tag" class="h-[18px] w-[18px]" /> Annunci
                        </a>
                        <a href="{{ route('admin.users.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.users.*') ? $linkActive : $linkIdle }}">
                            <x-icon name="users" class="h-[18px] w-[18px]" /> Utenti
                        </a>
                        <a href="{{ route('admin.categories.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.categories.*') ? $linkActive : $linkIdle }}">
                            <x-icon name="folder" class="h-[18px] w-[18px]" /> Categorie
                        </a>
                        <a href="{{ route('admin.reports.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.reports.*') ? $linkActive : $linkIdle }}">
                            <span class="flex flex-1 items-center gap-3"><x-icon name="flag" class="h-[18px] w-[18px]" /> Segnalazioni</span>
                            @if ($adminOpenReports > 0)
                                <span class="grid min-w-[22px] place-items-center rounded-full bg-brand-500 px-1.5 text-[11px] font-bold leading-[22px] text-white">{{ $adminOpenReports }}</span>
                            @endif
                        </a>
                        <a href="{{ route('admin.reviews.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.reviews.*') ? $linkActive : $linkIdle }}">
                            <x-icon name="star" class="h-[18px] w-[18px]" /> Recensioni
                        </a>
                        <a href="{{ route('admin.messages.index') }}" class="{{ $linkBase }} {{ request()->routeIs('admin.messages.*') ? $linkActive : $linkIdle }}">
                            <x-icon name="chat" class="h-[18px] w-[18px]" /> Messaggi
                        </a>
                    </div>
                </div>

                <div>
                    <p class="px-3.5 pb-2 text-[10px] font-bold uppercase tracking-[0.14em] text-white/35">Scorciatoie</p>
                    <div class="space-y-1">
                        <a href="{{ route('home') }}" class="{{ $linkBase }} {{ $linkIdle }}">
                            <x-icon name="home" class="h-[18px] w-[18px]" /> Vai al sito
                        </a>
                        <a href="{{ route('dashboard') }}" class="{{ $linkBase }} {{ $linkIdle }}">
                            <x-icon name="user" class="h-[18px] w-[18px]" /> Dashboard utente
                        </a>
                        <a href="{{ route('listings.create') }}" class="{{ $linkBase }} {{ $linkIdle }}">
                            <x-icon name="plus" class="h-[18px] w-[18px]" /> Nuovo annuncio
                        </a>
                    </div>
                </div>
            </nav>

            <div class="border-t border-white/10 p-4">
                <div class="flex items-center gap-3">
                    <x-avatar :user="$adminUser" class="h-10 w-10" text="text-xs" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate text-sm font-semibold text-white">{{ $adminUser->name }}</p>
                        <p class="truncate text-[11px] text-white/45">{{ $adminUser->email }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="grid h-9 w-9 place-items-center rounded-full text-white/55 transition hover:bg-white/10 hover:text-white" aria-label="Esci" title="Esci">
                            <x-icon name="logout" class="h-[18px] w-[18px]" />
                        </button>
                    </form>
                </div>
            </div>
        </aside>

        <div id="admin-overlay" class="fixed inset-0 z-40 hidden bg-ink-950/50 backdrop-blur-sm lg:hidden"></div>

        {{-- Contenuto --}}
        <div class="flex min-w-0 flex-1 flex-col">
            <header class="sticky top-0 z-30 flex h-16 items-center justify-between gap-4 border-b border-ink-100 bg-white/90 px-4 backdrop-blur-xl lg:px-8">
                <div class="flex items-center gap-3">
                    <button type="button" class="icon-btn lg:hidden" data-admin-menu aria-label="Apri menu admin">
                        <x-icon name="menu" class="h-5 w-5" />
                    </button>
                    <p class="flex items-center gap-2 text-sm text-ink-400">
                        <span class="hidden sm:inline">Amministrazione</span>
                        <x-icon name="chevron-right" class="hidden h-3.5 w-3.5 sm:inline" />
                        <span class="font-semibold text-ink-900">@yield('heading', 'Dashboard')</span>
                    </p>
                </div>
                <div class="flex items-center gap-2">
                    <a href="{{ route('home') }}" class="btn-ghost btn-sm hidden sm:inline-flex">
                        <x-icon name="external-link" class="h-4 w-4" /> Vai al sito
                    </a>
                    <span class="hidden items-center gap-1.5 rounded-full bg-ink-950 px-3 py-1.5 text-[11px] font-bold text-white sm:inline-flex">
                        <span class="h-1.5 w-1.5 rounded-full bg-mint-400"></span> Admin
                    </span>
                    <x-avatar :user="$adminUser" class="h-9 w-9" text="text-xs" />
                </div>
            </header>

            <main class="flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>

            <footer class="px-4 pb-6 text-xs text-ink-400 sm:px-6 lg:px-8">
                Vicino · Pannello di amministrazione · Dati aggiornati in tempo reale
            </footer>
        </div>
    </div>

    @include('partials.flash')
</body>
</html>
