@extends('layouts.admin')

@section('title', 'Dashboard')
@section('heading', 'Dashboard')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Panoramica</h1>
            <p class="mt-1.5 text-sm text-ink-500">Tutto quello che succede su Vicino, in un colpo d'occhio. Oggi è {{ ucfirst(now()->translatedFormat('l d F Y')) }}.</p>
        </div>
        <div class="flex flex-wrap gap-2">
            <a href="{{ route('admin.reports.index') }}" class="btn-outline btn-sm">
                <x-icon name="flag" class="h-4 w-4" /> Segnalazioni
                @if ($stats['open_reports'] > 0)
                    <span class="badge-brand">{{ $stats['open_reports'] }}</span>
                @endif
            </a>
            <a href="{{ route('admin.listings.index') }}" class="btn-dark btn-sm"><x-icon name="tag" class="h-4 w-4" /> Gestisci annunci</a>
        </div>
    </div>

    {{-- KPI principali --}}
    <div class="mt-7 grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        <a href="{{ route('admin.listings.index', ['status' => 'active']) }}" class="card group p-5 transition hover:-translate-y-0.5 hover:shadow-card">
            <div class="flex items-center justify-between">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-mint-100 text-mint-700"><x-icon name="tag" class="h-5 w-5" /></span>
                <x-icon name="arrow-right" class="h-4 w-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" />
            </div>
            <p class="mt-4 font-display text-4xl font-extrabold text-ink-950">{{ number_format($stats['active_listings'], 0, ',', '.') }}</p>
            <p class="mt-1 text-sm font-semibold text-ink-700">Annunci attivi</p>
            <p class="mt-0.5 text-xs text-ink-400">{{ $stats['listings'] }} totali · {{ $stats['suspended_listings'] }} sospesi · {{ $stats['reserved_listings'] }} riservati</p>
        </a>

        <a href="{{ route('admin.users.index') }}" class="card group p-5 transition hover:-translate-y-0.5 hover:shadow-card">
            <div class="flex items-center justify-between">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-sky-100 text-sky-700"><x-icon name="users" class="h-5 w-5" /></span>
                <x-icon name="arrow-right" class="h-4 w-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" />
            </div>
            <p class="mt-4 font-display text-4xl font-extrabold text-ink-950">{{ number_format($stats['users'], 0, ',', '.') }}</p>
            <p class="mt-1 text-sm font-semibold text-ink-700">Utenti registrati</p>
            <p class="mt-0.5 text-xs text-ink-400">{{ $stats['admins'] }} amministratori · {{ $stats['blocked_users'] }} bloccati</p>
        </a>

        <a href="{{ route('admin.messages.index') }}" class="card group p-5 transition hover:-translate-y-0.5 hover:shadow-card">
            <div class="flex items-center justify-between">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-brand-50 text-brand-500"><x-icon name="chat" class="h-5 w-5" /></span>
                <x-icon name="arrow-right" class="h-4 w-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" />
            </div>
            <p class="mt-4 font-display text-4xl font-extrabold text-ink-950">{{ number_format($stats['conversations'], 0, ',', '.') }}</p>
            <p class="mt-1 text-sm font-semibold text-ink-700">Conversazioni</p>
            <p class="mt-0.5 text-xs text-ink-400">{{ number_format($stats['messages'], 0, ',', '.') }} messaggi scambiati</p>
        </a>

        <a href="{{ route('admin.reports.index', ['status' => 'open']) }}" class="card group p-5 transition hover:-translate-y-0.5 hover:shadow-card {{ $stats['open_reports'] > 0 ? '!border-brand-200 bg-brand-50/40' : '' }}">
            <div class="flex items-center justify-between">
                <span class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-100 text-amber-700"><x-icon name="flag" class="h-5 w-5" /></span>
                <x-icon name="arrow-right" class="h-4 w-4 text-ink-300 transition group-hover:translate-x-0.5 group-hover:text-ink-700" />
            </div>
            <p class="mt-4 font-display text-4xl font-extrabold {{ $stats['open_reports'] > 0 ? 'text-brand-600' : 'text-ink-950' }}">{{ $stats['open_reports'] }}</p>
            <p class="mt-1 text-sm font-semibold text-ink-700">Segnalazioni aperte</p>
            <p class="mt-0.5 text-xs text-ink-400">{{ $stats['reports'] }} totali dall'inizio</p>
        </a>
    </div>

    {{-- Numeri secondari --}}
    <div class="card mt-4 grid grid-cols-2 divide-ink-100 sm:grid-cols-3 sm:divide-x lg:grid-cols-6">
        @foreach ([
            ['In vetrina', $stats['featured_listings'], 'sparkles'],
            ['Venduti', $stats['sold_listings'], 'check-circle'],
            ['Preferiti', $stats['favorites'], 'heart'],
            ['Recensioni', $stats['reviews'], 'star'],
            ['Visualizzazioni', $stats['views'], 'eye'],
            ['Categorie', $stats['categories'], 'folder'],
        ] as [$label, $value, $icon])
            <div class="flex items-center gap-3 px-4 py-4 sm:px-5">
                <span class="grid h-9 w-9 shrink-0 place-items-center rounded-xl bg-ink-50 text-ink-500"><x-icon :name="$icon" class="h-4 w-4" /></span>
                <div class="min-w-0">
                    <p class="font-display text-xl font-extrabold leading-none text-ink-950">{{ number_format($value, 0, ',', '.') }}</p>
                    <p class="mt-1 truncate text-[11px] font-medium text-ink-400">{{ $label }}</p>
                </div>
            </div>
        @endforeach
    </div>

    {{-- Grafici --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-[1.15fr_0.85fr]">
        <section class="card p-5 sm:p-6">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <h2 class="font-display text-xl font-bold text-ink-950">Andamento ultimi 6 mesi</h2>
                    <p class="mt-1 text-sm text-ink-500">Nuovi annunci pubblicati e nuove iscrizioni, mese per mese.</p>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold text-ink-500">
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-brand-500"></span> Annunci</span>
                    <span class="flex items-center gap-1.5"><span class="h-2.5 w-2.5 rounded-sm bg-ink-900"></span> Utenti</span>
                </div>
            </div>

            <div class="mt-7 flex h-60 items-end gap-2 border-b border-ink-100 pb-0 sm:gap-5">
                @foreach ($chart as $row)
                    <div class="flex h-full flex-1 flex-col items-center justify-end gap-2" title="{{ $row['full'] }}: {{ $row['listings'] }} annunci, {{ $row['users'] }} utenti">
                        <div class="flex h-[calc(100%-1.75rem)] w-full items-end justify-center gap-1.5 sm:gap-2.5">
                            <div class="flex h-full flex-col items-center justify-end" style="width: 42%;">
                                <span class="mb-1 text-[10px] font-bold text-brand-600">{{ $row['listings'] }}</span>
                                <div class="w-full max-w-[26px] rounded-t-lg bg-brand-500 transition-all" style="height: {{ max(3, round($row['listings'] / $chartMax * 100)) }}%;"></div>
                            </div>
                            <div class="flex h-full flex-col items-center justify-end" style="width: 42%;">
                                <span class="mb-1 text-[10px] font-bold text-ink-600">{{ $row['users'] }}</span>
                                <div class="w-full max-w-[26px] rounded-t-lg bg-ink-900 transition-all" style="height: {{ max(3, round($row['users'] / $chartMax * 100)) }}%;"></div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="mt-2 flex gap-2 sm:gap-5">
                @foreach ($chart as $row)
                    <span class="flex-1 text-center text-xs font-semibold text-ink-500">{{ $row['label'] }}</span>
                @endforeach
            </div>
        </section>

        <section class="card p-5 sm:p-6">
            <h2 class="font-display text-xl font-bold text-ink-950">Annunci per categoria</h2>
            <p class="mt-1 text-sm text-ink-500">Dove si concentra l'offerta del mercato.</p>

            <div class="mt-5 space-y-4">
                @foreach ($categoryStats as $category)
                    <div>
                        <div class="flex items-center justify-between gap-3 text-sm">
                            <span class="flex min-w-0 items-center gap-2 font-semibold text-ink-800">
                                <span class="h-2.5 w-2.5 shrink-0 rounded-full" style="background-color: {{ $category->color }};"></span>
                                <span class="truncate">{{ $category->name }}</span>
                            </span>
                            <span class="shrink-0 text-xs text-ink-500"><strong class="text-ink-900">{{ $category->listings_count }}</strong> totali · {{ $category->active_listings_count }} attivi</span>
                        </div>
                        <div class="mt-1.5 h-2 overflow-hidden rounded-full bg-ink-100">
                            <div class="h-full rounded-full" style="width: {{ max(3, round($category->listings_count / $categoryMax * 100)) }}%; background-color: {{ $category->color }};"></div>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    {{-- Tabelle recenti --}}
    <div class="mt-6 grid gap-6 xl:grid-cols-[1.25fr_0.75fr]">
        <section class="card overflow-hidden">
            <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4 sm:px-6">
                <div>
                    <h2 class="font-display text-xl font-bold text-ink-950">Ultimi annunci pubblicati</h2>
                    <p class="mt-0.5 text-xs text-ink-400">Gli ultimi movimenti del mercato</p>
                </div>
                <a href="{{ route('admin.listings.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">Tutti <x-icon name="arrow-right" class="h-4 w-4" /></a>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full min-w-[620px] text-left text-sm">
                    <thead class="bg-ink-50/70 text-[11px] font-bold uppercase tracking-wide text-ink-400">
                        <tr>
                            <th class="px-5 py-3 sm:px-6">Annuncio</th>
                            <th class="px-4 py-3">Venditore</th>
                            <th class="px-4 py-3">Prezzo</th>
                            <th class="px-4 py-3">Stato</th>
                            <th class="px-5 py-3 text-right sm:px-6">Visite</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-ink-100">
                        @forelse ($recentListings as $listing)
                            @php
                                $statusClass = match ($listing->status) {
                                    'sold' => 'badge-ink',
                                    'reserved' => 'badge-amber',
                                    'suspended' => 'badge-red',
                                    default => 'badge-mint',
                                };
                            @endphp
                            <tr class="transition hover:bg-ink-50/50">
                                <td class="px-5 py-3 sm:px-6">
                                    <a href="{{ route('listings.show', $listing) }}" class="flex items-center gap-3">
                                        <img src="{{ $listing->image_url }}" alt="" class="h-11 w-14 shrink-0 rounded-xl object-cover">
                                        <span class="min-w-0">
                                            <span class="block max-w-[240px] truncate font-semibold text-ink-900">{{ $listing->title }}</span>
                                            <span class="mt-0.5 block text-xs text-ink-400">{{ $listing->category->name }} · {{ $listing->created_at->format('d/m/Y') }}</span>
                                        </span>
                                    </a>
                                </td>
                                <td class="px-4 py-3">
                                    <a href="{{ route('admin.users.index', ['q' => $listing->user->email]) }}" class="font-medium text-ink-700 hover:text-brand-600">{{ $listing->user->name }}</a>
                                </td>
                                <td class="px-4 py-3 font-display font-bold text-ink-950">{{ $listing->price_label }}</td>
                                <td class="px-4 py-3"><span class="{{ $statusClass }}">{{ $listing->status_label }}</span></td>
                                <td class="px-5 py-3 text-right text-ink-500 sm:px-6">{{ number_format($listing->views_count, 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-6 py-10 text-center text-ink-400">Nessun annuncio presente.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <div class="space-y-6">
            <section class="card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4">
                    <h2 class="font-display text-xl font-bold text-ink-950">Nuovi utenti</h2>
                    <a href="{{ route('admin.users.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">Tutti <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
                <ul class="divide-y divide-ink-100">
                    @foreach ($recentUsers as $user)
                        <li class="flex items-center gap-3 px-5 py-3.5">
                            <x-avatar :user="$user" class="h-10 w-10" text="text-xs" />
                            <div class="min-w-0 flex-1">
                                <p class="truncate text-sm font-semibold text-ink-900">{{ $user->name }}</p>
                                <p class="truncate text-xs text-ink-400">{{ $user->email }}</p>
                            </div>
                            <div class="shrink-0 text-right">
                                <p class="text-xs font-semibold text-ink-700">{{ $user->listings_count }} ann.</p>
                                <p class="mt-0.5 text-[11px] text-ink-400">{{ $user->created_at->diffForHumans(short: true) }}</p>
                            </div>
                        </li>
                    @endforeach
                </ul>
            </section>

            <section class="card overflow-hidden">
                <div class="flex items-center justify-between gap-3 border-b border-ink-100 px-5 py-4">
                    <h2 class="font-display text-xl font-bold text-ink-950">Segnalazioni aperte</h2>
                    <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1 text-sm font-semibold text-brand-600 hover:text-brand-700">Tutte <x-icon name="arrow-right" class="h-4 w-4" /></a>
                </div>
                <ul class="divide-y divide-ink-100">
                    @forelse ($openReports as $report)
                        <li class="px-5 py-3.5">
                            <div class="flex items-start justify-between gap-3">
                                <p class="text-sm font-semibold text-ink-900">{{ $report->reason_label }}</p>
                                <span class="shrink-0 text-[11px] text-ink-400">{{ $report->created_at->diffForHumans(short: true) }}</span>
                            </div>
                            <a href="{{ $report->listing->status === 'suspended' ? route('admin.listings.index', ['q' => $report->listing->slug]) : route('listings.show', $report->listing) }}" class="mt-1 block truncate text-xs font-medium text-brand-600 hover:underline">{{ $report->listing->title }}</a>
                            @if ($report->details)
                                <p class="mt-1.5 line-clamp-2 text-xs leading-relaxed text-ink-500">{{ $report->details }}</p>
                            @endif
                        </li>
                    @empty
                        <li class="px-5 py-8 text-center text-sm text-ink-400">Nessuna segnalazione aperta. Ottimo lavoro!</li>
                    @endforelse
                </ul>
            </section>
        </div>
    </div>
@endsection
