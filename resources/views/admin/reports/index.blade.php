@extends('layouts.admin')

@section('title', 'Segnalazioni')
@section('heading', 'Segnalazioni')

@php
    $statusLabels = config('vicino.report_statuses');
    $totalReports = $statusCounts->sum();
    $statusBadge = fn ($status) => match ($status) {
        'resolved' => 'badge-mint',
        'dismissed' => 'badge-soft',
        default => 'badge-amber',
    };
    $listingBadge = fn ($status) => match ($status) {
        'sold' => 'badge-ink',
        'reserved' => 'badge-amber',
        'suspended' => 'badge-red',
        default => 'badge-mint',
    };
@endphp

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Segnalazioni</h1>
            <p class="mt-1.5 text-sm text-ink-500">Esamina le segnalazioni degli utenti, annota l'esito e sospendi gli annunci che non rispettano le regole.</p>
        </div>
    </div>

    <div class="mt-6 flex flex-wrap gap-2">
        <a href="{{ route('admin.reports.index') }}" class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $status === '' ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-200 bg-white text-ink-600 hover:border-ink-400' }}">
            Tutte <span class="opacity-60">{{ $totalReports }}</span>
        </a>
        @foreach ($statusLabels as $value => $label)
            <a href="{{ route('admin.reports.index', ['status' => $value]) }}" class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $status === $value ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-200 bg-white text-ink-600 hover:border-ink-400' }}">
                {{ $label }} <span class="opacity-60">{{ $statusCounts[$value] ?? 0 }}</span>
            </a>
        @endforeach
    </div>

    <div class="mt-4 space-y-4">
        @forelse ($reports as $report)
            @php $reportListing = $report->listing; @endphp
            <article class="card p-5 sm:p-6">
                <div class="flex flex-wrap items-center justify-between gap-3 border-b border-ink-100 pb-4">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="{{ $statusBadge($report->status) }}">{{ $report->status_label }}</span>
                        <span class="badge-soft">Segnalazione #{{ $report->id }}</span>
                        <span class="text-xs text-ink-400">{{ $report->created_at->format('d/m/Y H:i') }} · {{ $report->created_at->diffForHumans() }}</span>
                    </div>
                    <form method="POST" action="{{ route('admin.reports.destroy', $report) }}" data-confirm="Eliminare definitivamente la segnalazione #{{ $report->id }}?">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-1.5 rounded-full px-2.5 py-1.5 text-xs font-semibold text-red-500 transition hover:bg-red-50 hover:text-red-700">
                            <x-icon name="trash" class="h-3.5 w-3.5" /> Elimina
                        </button>
                    </form>
                </div>

                <div class="mt-4 grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_340px]">
                    <div>
                        <h2 class="font-display text-xl font-bold text-ink-950">{{ $report->reason_label }}</h2>
                        @if ($report->details)
                            <p class="mt-2 whitespace-pre-line text-sm leading-relaxed text-ink-600">{{ $report->details }}</p>
                        @else
                            <p class="mt-2 text-sm italic text-ink-400">Nessun dettaglio aggiuntivo fornito dal segnalante.</p>
                        @endif

                        <div class="mt-4 flex flex-wrap items-center gap-x-4 gap-y-1.5 text-xs text-ink-500">
                            <span class="inline-flex items-center gap-1.5">
                                <x-icon name="user" class="h-3.5 w-3.5 text-ink-400" />
                                Segnalato da
                                @if ($report->user)
                                    <a href="{{ route('admin.users.index', ['q' => $report->user->email]) }}" class="font-semibold text-ink-800 hover:text-brand-600">{{ $report->user->name }}</a>
                                @else
                                    <span class="font-semibold text-ink-600">utente eliminato</span>
                                @endif
                            </span>
                            @if ($report->resolved_at)
                                <span class="inline-flex items-center gap-1.5"><x-icon name="check-circle" class="h-3.5 w-3.5 text-ink-400" /> Gestita il {{ $report->resolved_at->format('d/m/Y H:i') }}</span>
                            @endif
                        </div>

                        @if ($reportListing)
                            <div class="mt-5 flex flex-col gap-3 rounded-2xl border border-ink-100 bg-ink-50/60 p-4 sm:flex-row sm:items-center">
                                <div class="h-16 w-24 shrink-0 overflow-hidden rounded-xl bg-ink-100">
                                    <img src="{{ $reportListing->image_url }}" alt="" class="h-full w-full object-cover">
                                </div>
                                <div class="min-w-0 flex-1">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <span class="{{ $listingBadge($reportListing->status) }}">{{ $reportListing->status_label }}</span>
                                        <span class="text-[11px] text-ink-400">{{ $reportListing->category->name }} · #{{ $reportListing->id }}</span>
                                    </div>
                                    <p class="mt-1.5 truncate text-sm font-semibold text-ink-900">{{ $reportListing->title }}</p>
                                    <p class="mt-0.5 text-xs text-ink-500">
                                        {{ $reportListing->price_label }} · di {{ $reportListing->user->name }} · {{ $reportListing->city }}
                                    </p>
                                </div>
                                <div class="flex shrink-0 flex-wrap gap-2">
                                    @if ($reportListing->status !== 'suspended')
                                        <a href="{{ route('listings.show', $reportListing) }}" target="_blank" class="btn-outline btn-sm justify-center"><x-icon name="external-link" class="h-3.5 w-3.5" /> Apri</a>
                                    @endif
                                    <a href="{{ route('admin.listings.index', ['q' => $reportListing->slug]) }}" class="btn-dark btn-sm justify-center">Gestisci</a>
                                </div>
                            </div>
                        @endif
                    </div>

                    <form method="POST" action="{{ route('admin.reports.update', $report) }}" class="rounded-2xl border border-ink-100 bg-white p-4">
                        @csrf
                        @method('PATCH')
                        <p class="text-sm font-bold text-ink-950">Gestione della segnalazione</p>
                        <div class="mt-3">
                            <label for="status-{{ $report->id }}" class="label">Stato</label>
                            <select id="status-{{ $report->id }}" name="status" class="input !py-2.5">
                                @foreach ($statusLabels as $value => $label)
                                    <option value="{{ $value }}" @selected($report->status === $value)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="mt-3">
                            <label for="note-{{ $report->id }}" class="label">Nota interna</label>
                            <textarea id="note-{{ $report->id }}" name="admin_note" rows="4" maxlength="1000" class="input resize-y text-sm leading-relaxed" placeholder="Cosa hai verificato? Quale azione hai intrapreso?">{{ $report->admin_note }}</textarea>
                            <p class="hint">Visibile solo agli amministratori.</p>
                        </div>
                        <button type="submit" class="btn-primary btn-sm mt-4 w-full"><x-icon name="check" class="h-4 w-4" /> Salva aggiornamento</button>
                    </form>
                </div>
            </article>
        @empty
            <div class="card px-6 py-14 text-center">
                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-mint-100 text-mint-700"><x-icon name="shield" class="h-6 w-6" /></span>
                <p class="mt-3 font-display text-lg font-bold text-ink-950">Nessuna segnalazione in questa vista</p>
                <p class="mt-1 text-sm text-ink-500">Il mercato è tranquillo. Le nuove segnalazioni compariranno qui.</p>
            </div>
        @endforelse
    </div>

    {{ $reports->links('partials.pagination') }}
@endsection
