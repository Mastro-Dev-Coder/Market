@extends('layouts.app')

@section('title', 'Notifiche — Vicino')

@php
    $unreadCount = auth()->user()->unreadNotifications()->count();
@endphp

@section('content')
    <div class="bg-ink-950 text-white">
        <div class="container-page py-9 lg:py-11">
            <p class="flex items-center gap-1.5 text-xs font-semibold text-brand-300">
                <x-icon name="bell" class="h-4 w-4" /> Aggiornamenti
            </p>
            <div class="mt-2 flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h1 class="font-display text-3xl font-extrabold tracking-[-0.035em] sm:text-4xl">Notifiche</h1>
                    <p class="mt-2 max-w-xl text-sm leading-relaxed text-white/65">Messaggi, recensioni e novità sui tuoi annunci. Tutto quello che è successo mentre non c'eri.</p>
                </div>
                @if ($unreadCount > 0)
                    <form method="POST" action="{{ route('notifications.read-all') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="inline-flex items-center gap-2 rounded-full border border-white/15 bg-white/10 px-4 py-2.5 text-xs font-semibold text-white transition hover:bg-white/20">
                            <x-icon name="check" class="h-4 w-4" /> Segna tutte come lette ({{ $unreadCount }})
                        </button>
                    </form>
                @endif
            </div>
        </div>
    </div>

    <div class="container-page py-8 lg:py-10">
        @if ($notifications->isEmpty())
            <x-empty-state icon="bell" title="Nessuna notifica, per ora" text="Quando ricevi un messaggio o una recensione, troverai qui l'avviso. Puoi anche attivare o disattivare gli avvisi dal tuo profilo.">
                <a href="{{ route('profile.edit') }}" class="btn-outline btn-sm">Preferenze notifiche</a>
                <a href="{{ route('dashboard') }}" class="btn-primary btn-sm">Torna alla dashboard</a>
            </x-empty-state>
        @else
            <div class="space-y-3">
                @foreach ($notifications as $notification)
                    @php
                        $data = $notification->data;
                        $isUnread = ! $notification->read_at;
                        $icon = ($data['icon'] ?? 'bell') === 'message' ? 'message' : 'star';
                    @endphp
                    <div class="card flex flex-col gap-4 p-4 transition sm:flex-row sm:items-center sm:p-5 {{ $isUnread ? '!border-brand-200 bg-brand-50/40' : '' }}">
                        <div class="flex min-w-0 flex-1 items-start gap-3.5">
                            <span class="mt-0.5 grid h-11 w-11 shrink-0 place-items-center rounded-2xl {{ $icon === 'message' ? 'bg-sky-100 text-sky-700' : 'bg-amber-100 text-amber-700' }}">
                                <x-icon :name="$icon" class="h-5 w-5" />
                            </span>
                            <div class="min-w-0 flex-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-semibold text-ink-950">{{ $data['title'] ?? 'Notifica' }}</p>
                                    @if ($isUnread)
                                        <span class="badge-brand">Nuova</span>
                                    @endif
                                </div>
                                <p class="mt-1 text-sm leading-relaxed text-ink-600">{{ $data['body'] ?? '' }}</p>
                                <p class="mt-1.5 flex items-center gap-1.5 text-xs text-ink-400">
                                    <x-icon name="clock" class="h-3.5 w-3.5" /> {{ $notification->created_at->diffForHumans() }}
                                </p>
                            </div>
                        </div>
                        <form method="POST" action="{{ route('notifications.read', $notification->id) }}" class="shrink-0">
                            @csrf
                            <button type="submit" class="btn-outline btn-sm w-full sm:w-auto">
                                Apri <x-icon name="arrow-right" class="h-3.5 w-3.5" />
                            </button>
                        </form>
                    </div>
                @endforeach
            </div>

            {{ $notifications->links('partials.pagination') }}
        @endif
    </div>
@endsection
