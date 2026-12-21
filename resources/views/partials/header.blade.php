@php
    $currentUser = auth()->user();
    $unreadNotifCount = $headerNotifications->whereNull('read_at')->count();
@endphp

<header class="sticky top-0 z-40 border-b border-ink-100 bg-cream/92 backdrop-blur-xl">
    <div class="bg-ink-950 text-white">
        <div class="container-page flex h-9 items-center justify-between gap-4 text-[12px]">
            <p class="flex items-center gap-2 text-white/70">
                <span class="h-1.5 w-1.5 rounded-full bg-brand-400"></span>
                <span class="truncate">Annunci gratis, incontri di persona, zero commissioni.</span>
            </p>
            <nav class="hidden items-center gap-5 text-white/70 sm:flex" aria-label="Link utili">
                <a href="{{ route('pages.how') }}" class="transition hover:text-white">Come funziona</a>
                <a href="{{ route('pages.safety') }}" class="transition hover:text-white">Comprare in sicurezza</a>
                <a href="{{ route('pages.contact') }}" class="transition hover:text-white">Assistenza</a>
            </nav>
        </div>
    </div>

    <div class="container-page flex h-[72px] items-center gap-3 lg:gap-6">
        <x-logo />

        <form action="{{ route('listings.index') }}" method="GET" class="hidden flex-1 items-center gap-1 rounded-full border border-ink-200 bg-white p-1.5 shadow-[0_10px_30px_-24px_rgba(18,27,51,0.45)] lg:flex lg:max-w-2xl" role="search">
            <div class="flex min-w-0 flex-1 items-center gap-2 pl-3">
                <x-icon name="search" class="h-[18px] w-[18px] shrink-0 text-ink-400" />
                <input type="search" name="q" value="{{ request()->routeIs('listings.index') ? request('q') : '' }}" placeholder="Cerca un oggetto, un modello, una città..." class="w-full border-0 bg-transparent px-0 py-2 text-sm text-ink-900 placeholder:text-ink-400 focus:outline-none" aria-label="Cerca annunci">
            </div>
            <span class="hidden h-6 w-px bg-ink-100 xl:block"></span>
            <div class="hidden w-36 items-center gap-1.5 px-2 xl:flex">
                <x-icon name="map-pin" class="h-4 w-4 shrink-0 text-ink-400" />
                <input type="text" name="city" value="{{ request()->routeIs('listings.index') ? request('city') : '' }}" placeholder="Dove?" class="w-full border-0 bg-transparent px-0 py-2 text-sm placeholder:text-ink-400 focus:outline-none" aria-label="Città">
            </div>
            <button type="submit" class="btn-primary btn-sm shrink-0 px-4 py-2.5">Cerca</button>
        </form>

        <div class="ml-auto flex items-center gap-1 sm:gap-1.5">
            <a href="{{ route('listings.create') }}" class="btn-primary btn-sm hidden px-4 py-2.5 sm:inline-flex">
                <x-icon name="plus" class="h-4 w-4" />
                Pubblica annuncio
            </a>
            <a href="{{ route('listings.create') }}" class="btn-primary grid h-10 w-10 place-items-center !p-0 sm:hidden" aria-label="Pubblica annuncio">
                <x-icon name="plus" class="h-5 w-5" />
            </a>

            @auth
                <a href="{{ route('favorites.index') }}" class="icon-btn hidden sm:inline-flex" aria-label="Preferiti">
                    <x-icon name="heart" class="h-5 w-5" />
                </a>
                <a href="{{ route('conversations.index') }}" class="icon-btn hidden sm:inline-flex" aria-label="Messaggi{{ $headerUnreadMessages > 0 ? ', '.$headerUnreadMessages.' non letti' : '' }}">
                    <x-icon name="message" class="h-5 w-5" />
                    @if ($headerUnreadMessages > 0)
                        <span class="absolute right-0.5 top-0.5 grid min-w-[18px] place-items-center rounded-full bg-brand-500 px-1 text-[10px] font-bold leading-[18px] text-white ring-2 ring-cream">{{ $headerUnreadMessages > 9 ? '9+' : $headerUnreadMessages }}</span>
                    @endif
                </a>

                <div class="relative hidden sm:block">
                    <button type="button" class="icon-btn" data-dropdown-toggle="#notif-menu" aria-expanded="false" aria-label="Notifiche{{ $unreadNotifCount > 0 ? ', '.$unreadNotifCount.' non lette' : '' }}">
                        <x-icon name="bell" class="h-5 w-5" />
                        @if ($unreadNotifCount > 0)
                            <span class="absolute right-1.5 top-1.5 h-2.5 w-2.5 rounded-full bg-brand-500 ring-2 ring-cream"></span>
                        @endif
                    </button>
                    <div id="notif-menu" data-dropdown-menu class="absolute right-0 mt-2 hidden w-[340px] overflow-hidden rounded-3xl border border-ink-100 bg-white shadow-soft">
                        <div class="flex items-center justify-between border-b border-ink-100 px-4 py-3">
                            <p class="font-display text-lg font-bold text-ink-950">Notifiche</p>
                            @if ($unreadNotifCount > 0)
                                <span class="badge-brand">{{ $unreadNotifCount }} {{ $unreadNotifCount === 1 ? 'nuova' : 'nuove' }}</span>
                            @endif
                        </div>
                        @forelse ($headerNotifications as $notification)
                            @php $data = $notification->data; @endphp
                            <form method="POST" action="{{ route('notifications.read', $notification->id) }}">
                                @csrf
                                <button type="submit" class="flex w-full items-start gap-3 px-4 py-3 text-left transition hover:bg-ink-50 {{ $notification->read_at ? '' : 'bg-brand-50/60' }}">
                                    <span class="mt-0.5 grid h-9 w-9 shrink-0 place-items-center rounded-xl {{ ($data['icon'] ?? 'bell') === 'message' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700' }}">
                                        <x-icon :name="($data['icon'] ?? 'bell') === 'message' ? 'message' : 'star'" class="h-4 w-4" />
                                    </span>
                                    <span class="min-w-0 flex-1">
                                        <span class="block truncate text-sm font-semibold text-ink-900">{{ $data['title'] ?? 'Notifica' }}</span>
                                        <span class="mt-0.5 line-clamp-2 block text-xs leading-relaxed text-ink-500">{{ $data['body'] ?? '' }}</span>
                                        <span class="mt-1 block text-[11px] text-ink-400">{{ $notification->created_at->diffForHumans() }}</span>
                                    </span>
                                    @if (! $notification->read_at)
                                        <span class="mt-1.5 h-2 w-2 shrink-0 rounded-full bg-brand-500"></span>
                                    @endif
                                </button>
                            </form>
                        @empty
                            <div class="px-4 py-8 text-center">
                                <span class="mx-auto grid h-11 w-11 place-items-center rounded-2xl bg-ink-100 text-ink-500">
                                    <x-icon name="bell" class="h-5 w-5" />
                                </span>
                                <p class="mt-3 text-sm font-semibold text-ink-800">Nessuna notifica per ora</p>
                                <p class="mt-1 text-xs text-ink-500">Qui troverai messaggi e recensioni.</p>
                            </div>
                        @endforelse
                        <a href="{{ route('notifications.index') }}" class="flex items-center justify-center gap-1.5 border-t border-ink-100 px-4 py-3 text-sm font-semibold text-brand-600 transition hover:bg-brand-50">
                            Vedi tutte le notifiche
                            <x-icon name="arrow-right" class="h-4 w-4" />
                        </a>
                    </div>
                </div>

                <div class="relative hidden md:block">
                    <button type="button" class="flex items-center gap-2 rounded-full p-1 pr-2 transition hover:bg-ink-100" data-dropdown-toggle="#user-menu" aria-expanded="false" aria-label="Menu utente">
                        <x-avatar :user="$currentUser" class="h-9 w-9" text="text-xs" />
                        <span class="hidden max-w-[90px] truncate text-sm font-semibold text-ink-800 xl:block">{{ \Illuminate\Support\Str::before($currentUser->name, ' ') }}</span>
                        <x-icon name="chevron-down" class="hidden h-4 w-4 text-ink-400 xl:block" />
                    </button>
                    <div id="user-menu" data-dropdown-menu class="absolute right-0 mt-2 hidden w-64 rounded-3xl border border-ink-100 bg-white p-2 shadow-soft">
                        <div class="px-3 pb-2 pt-2">
                            <p class="truncate text-sm font-bold text-ink-950">{{ $currentUser->name }}</p>
                            <p class="truncate text-xs text-ink-500">{{ $currentUser->email }}</p>
                        </div>
                        <div class="my-1 h-px bg-ink-100"></div>
                        <a href="{{ route('dashboard') }}" class="flex items-center gap-2.5 rounded-2xl px-3 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-ink-50 hover:text-ink-950">
                            <x-icon name="grid" class="h-4 w-4 text-ink-400" /> Dashboard
                        </a>
                        <a href="{{ route('listings.mine') }}" class="flex items-center gap-2.5 rounded-2xl px-3 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-ink-50 hover:text-ink-950">
                            <x-icon name="tag" class="h-4 w-4 text-ink-400" /> I miei annunci
                        </a>
                        <a href="{{ route('favorites.index') }}" class="flex items-center gap-2.5 rounded-2xl px-3 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-ink-50 hover:text-ink-950">
                            <x-icon name="heart" class="h-4 w-4 text-ink-400" /> Preferiti
                        </a>
                        <a href="{{ route('conversations.index') }}" class="flex items-center justify-between gap-2.5 rounded-2xl px-3 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-ink-50 hover:text-ink-950">
                            <span class="flex items-center gap-2.5"><x-icon name="message" class="h-4 w-4 text-ink-400" /> Messaggi</span>
                            @if ($headerUnreadMessages > 0)
                                <span class="badge-brand">{{ $headerUnreadMessages }}</span>
                            @endif
                        </a>
                        <a href="{{ route('profile.edit') }}" class="flex items-center gap-2.5 rounded-2xl px-3 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-ink-50 hover:text-ink-950">
                            <x-icon name="user" class="h-4 w-4 text-ink-400" /> Profilo e impostazioni
                        </a>
                        <a href="{{ route('sellers.show', $currentUser) }}" class="flex items-center gap-2.5 rounded-2xl px-3 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-ink-50 hover:text-ink-950">
                            <x-icon name="eye" class="h-4 w-4 text-ink-400" /> Il mio profilo pubblico
                        </a>
                        @if ($currentUser->is_admin)
                            <div class="my-1 h-px bg-ink-100"></div>
                            <a href="{{ route('admin.dashboard') }}" class="flex items-center justify-between gap-2.5 rounded-2xl bg-ink-950 px-3 py-2.5 text-sm font-semibold text-white transition hover:bg-ink-800">
                                <span class="flex items-center gap-2.5"><x-icon name="shield" class="h-4 w-4 text-brand-400" /> Area admin</span>
                                <x-icon name="arrow-right" class="h-4 w-4" />
                            </a>
                        @endif
                        <div class="my-1 h-px bg-ink-100"></div>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="flex w-full items-center gap-2.5 rounded-2xl px-3 py-2.5 text-left text-sm font-medium text-red-600 transition hover:bg-red-50">
                                <x-icon name="logout" class="h-4 w-4" /> Esci
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <a href="{{ route('login') }}" class="hidden rounded-full px-4 py-2.5 text-sm font-semibold text-ink-800 transition hover:bg-ink-100 md:inline-flex">Accedi</a>
                <a href="{{ route('register') }}" class="btn-dark btn-sm hidden px-4 py-2.5 md:inline-flex">Registrati</a>
            @endauth

            <button type="button" class="icon-btn lg:hidden" data-mobile-toggle aria-controls="mobile-menu" aria-expanded="false" aria-label="Apri il menu">
                <x-icon name="menu" class="h-5 w-5" />
            </button>
        </div>
    </div>

    <div class="container-page pb-3 lg:hidden">
        <form action="{{ route('listings.index') }}" method="GET" class="flex items-center gap-1 rounded-full border border-ink-200 bg-white p-1.5" role="search">
            <div class="flex min-w-0 flex-1 items-center gap-2 pl-3">
                <x-icon name="search" class="h-4 w-4 shrink-0 text-ink-400" />
                <input type="search" name="q" value="{{ request()->routeIs('listings.index') ? request('q') : '' }}" placeholder="Cosa stai cercando?" class="w-full border-0 bg-transparent px-0 py-2 text-sm placeholder:text-ink-400 focus:outline-none" aria-label="Cerca annunci">
            </div>
            <button type="submit" class="btn-primary btn-sm shrink-0 px-4 py-2.5">Cerca</button>
        </form>
    </div>

    <nav class="hidden border-t border-ink-100 bg-white/70 md:block" aria-label="Categorie">
        <div class="container-page flex h-12 items-center gap-1 overflow-x-auto no-scrollbar">
            <a href="{{ route('listings.index') }}" class="inline-flex shrink-0 items-center gap-2 rounded-full px-3 py-2 text-sm font-semibold transition {{ request()->routeIs('listings.index') && ! request('category') ? 'bg-ink-950 text-white' : 'text-ink-800 hover:bg-ink-100' }}">
                <x-icon name="grid" class="h-4 w-4" />
                Tutte le categorie
            </a>
            @foreach ($navCategories->take(8) as $category)
                <a href="{{ route('listings.index', ['category' => $category->slug]) }}" class="shrink-0 rounded-full px-3 py-2 text-sm font-medium transition {{ request()->routeIs('listings.index') && request('category') === $category->slug ? 'bg-brand-50 text-brand-700' : 'text-ink-600 hover:bg-ink-100 hover:text-ink-950' }}">
                    {{ $category->name }}
                </a>
            @endforeach
            <a href="{{ route('pages.how') }}" class="ml-auto hidden shrink-0 items-center gap-1.5 rounded-full px-3 py-2 text-sm font-semibold text-brand-600 transition hover:bg-brand-50 lg:inline-flex">
                Vendi in 3 mosse
                <x-icon name="arrow-right" class="h-4 w-4" />
            </a>
        </div>
    </nav>
</header>

{{-- Menu mobile --}}
<div id="mobile-menu" class="fixed inset-0 z-[70] hidden lg:hidden" role="dialog" aria-modal="true" aria-label="Menu di navigazione">
    <button type="button" class="absolute inset-0 h-full w-full cursor-default bg-ink-950/55 backdrop-blur-sm" data-mobile-close aria-label="Chiudi il menu"></button>
    <div class="absolute right-0 top-0 flex h-full w-[90%] max-w-sm flex-col overflow-y-auto bg-cream shadow-soft">
        <div class="flex items-center justify-between border-b border-ink-100 px-5 py-4">
            <x-logo />
            <button type="button" class="icon-btn" data-mobile-close aria-label="Chiudi il menu">
                <x-icon name="x" class="h-5 w-5" />
            </button>
        </div>

        <div class="flex-1 px-5 py-5">
            @auth
                <div class="flex items-center gap-3 rounded-3xl border border-ink-100 bg-white p-4">
                    <x-avatar :user="$currentUser" class="h-12 w-12" />
                    <div class="min-w-0 flex-1">
                        <p class="truncate font-display text-lg font-bold leading-tight text-ink-950">{{ $currentUser->name }}</p>
                        <a href="{{ route('sellers.show', $currentUser) }}" class="text-xs font-semibold text-brand-600">Vedi profilo pubblico</a>
                    </div>
                </div>

                <div class="mt-4 grid grid-cols-2 gap-2">
                    <a href="{{ route('dashboard') }}" class="flex items-center gap-2 rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-ink-800 ring-1 ring-ink-100 transition hover:ring-ink-300">
                        <x-icon name="grid" class="h-4 w-4 text-brand-500" /> Dashboard
                    </a>
                    <a href="{{ route('listings.mine') }}" class="flex items-center gap-2 rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-ink-800 ring-1 ring-ink-100 transition hover:ring-ink-300">
                        <x-icon name="tag" class="h-4 w-4 text-brand-500" /> I miei annunci
                    </a>
                    <a href="{{ route('favorites.index') }}" class="flex items-center gap-2 rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-ink-800 ring-1 ring-ink-100 transition hover:ring-ink-300">
                        <x-icon name="heart" class="h-4 w-4 text-brand-500" /> Preferiti
                    </a>
                    <a href="{{ route('conversations.index') }}" class="flex items-center gap-2 rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-ink-800 ring-1 ring-ink-100 transition hover:ring-ink-300">
                        <x-icon name="message" class="h-4 w-4 text-brand-500" /> Messaggi
                        @if ($headerUnreadMessages > 0)
                            <span class="ml-auto badge-brand">{{ $headerUnreadMessages }}</span>
                        @endif
                    </a>
                    <a href="{{ route('notifications.index') }}" class="flex items-center gap-2 rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-ink-800 ring-1 ring-ink-100 transition hover:ring-ink-300">
                        <x-icon name="bell" class="h-4 w-4 text-brand-500" /> Notifiche
                        @if ($unreadNotifCount > 0)
                            <span class="ml-auto badge-brand">{{ $unreadNotifCount }}</span>
                        @endif
                    </a>
                    <a href="{{ route('profile.edit') }}" class="flex items-center gap-2 rounded-2xl bg-white px-3 py-3 text-sm font-semibold text-ink-800 ring-1 ring-ink-100 transition hover:ring-ink-300">
                        <x-icon name="settings" class="h-4 w-4 text-brand-500" /> Profilo
                    </a>
                </div>

                @if ($currentUser->is_admin)
                    <a href="{{ route('admin.dashboard') }}" class="mt-2 flex items-center justify-between rounded-2xl bg-ink-950 px-4 py-3 text-sm font-semibold text-white">
                        <span class="flex items-center gap-2"><x-icon name="shield" class="h-4 w-4 text-brand-400" /> Area amministrazione</span>
                        <x-icon name="arrow-right" class="h-4 w-4" />
                    </a>
                @endif
            @else
                <div class="rounded-3xl bg-ink-950 p-5 text-white">
                    <p class="font-display text-2xl font-bold leading-tight">Entra nel mercato sotto casa.</p>
                    <p class="mt-1.5 text-sm text-white/65">Salva annunci, scrivi ai venditori e pubblica in un minuto.</p>
                    <div class="mt-4 flex gap-2">
                        <a href="{{ route('register') }}" class="btn-primary btn-sm flex-1">Registrati</a>
                        <a href="{{ route('login') }}" class="btn-white btn-sm flex-1">Accedi</a>
                    </div>
                </div>
            @endauth

            <p class="mb-2 mt-6 px-1 text-xs font-bold uppercase tracking-wider text-ink-400">Categorie</p>
            <div class="space-y-0.5">
                @foreach ($navCategories as $category)
                    <a href="{{ route('listings.index', ['category' => $category->slug]) }}" class="flex items-center gap-3 rounded-2xl px-2 py-2.5 text-sm font-medium text-ink-800 transition hover:bg-white">
                        <span class="grid h-9 w-9 place-items-center rounded-xl" style="background-color: color-mix(in srgb, {{ $category->color }} 13%, white); color: {{ $category->color }};">
                            <x-icon :name="$category->icon" class="h-[18px] w-[18px]" />
                        </span>
                        {{ $category->name }}
                    </a>
                @endforeach
            </div>

            <p class="mb-2 mt-6 px-1 text-xs font-bold uppercase tracking-wider text-ink-400">Vicino</p>
            <div class="space-y-0.5">
                <a href="{{ route('pages.how') }}" class="block rounded-2xl px-2 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-white">Come funziona</a>
                <a href="{{ route('pages.safety') }}" class="block rounded-2xl px-2 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-white">Comprare in sicurezza</a>
                <a href="{{ route('pages.about') }}" class="block rounded-2xl px-2 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-white">Chi siamo</a>
                <a href="{{ route('pages.contact') }}" class="block rounded-2xl px-2 py-2.5 text-sm font-medium text-ink-700 transition hover:bg-white">Contatti</a>
            </div>
        </div>

        @auth
            <div class="border-t border-ink-100 p-5">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="btn-outline w-full text-red-600">
                        <x-icon name="logout" class="h-4 w-4" /> Esci dall'account
                    </button>
                </form>
            </div>
        @endauth
    </div>
</div>
