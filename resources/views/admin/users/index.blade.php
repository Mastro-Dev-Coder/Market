@extends('layouts.admin')

@section('title', 'Utenti')
@section('heading', 'Utenti')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Utenti</h1>
            <p class="mt-1.5 text-sm text-ink-500">Gestisci ruoli, blocchi e account registrati. Vedi attività e contenuti di ogni persona.</p>
        </div>
        <span class="badge-soft w-fit"><x-icon name="users" class="h-4 w-4" /> {{ $users->total() }} {{ $users->total() === 1 ? 'utente' : 'utenti' }}</span>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="card mt-6 grid gap-3 p-4 sm:grid-cols-2 lg:grid-cols-[1.6fr_1fr_1fr_auto] lg:items-end">
        <div>
            <label for="q" class="label">Cerca</label>
            <div class="relative">
                <x-icon name="search" class="pointer-events-none absolute left-3.5 top-1/2 h-4 w-4 -translate-y-1/2 text-ink-400" />
                <input id="q" type="search" name="q" value="{{ $filters['q'] }}" placeholder="Nome, email o città..." class="input !py-2.5 !pl-10">
            </div>
        </div>
        <div>
            <label for="role" class="label">Ruolo</label>
            <select id="role" name="role" class="input !py-2.5">
                <option value="">Tutti i ruoli</option>
                <option value="admin" @selected($filters['role'] === 'admin')>Amministratori</option>
                <option value="user" @selected($filters['role'] === 'user')>Utenti</option>
            </select>
        </div>
        <div>
            <label for="status" class="label">Stato</label>
            <select id="status" name="status" class="input !py-2.5">
                <option value="">Tutti</option>
                <option value="active" @selected($filters['status'] === 'active')>Attivi</option>
                <option value="blocked" @selected($filters['status'] === 'blocked')>Bloccati</option>
            </select>
        </div>
        <div class="flex gap-2">
            <button type="submit" class="btn-dark !py-2.5">Filtra</button>
            <a href="{{ route('admin.users.index') }}" class="btn-ghost !py-2.5">Reset</a>
        </div>
    </form>

    <section class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[1000px] text-left text-sm">
                <thead class="bg-ink-50/70 text-[11px] font-bold uppercase tracking-wide text-ink-400">
                    <tr>
                        <th class="px-5 py-3.5">Utente</th>
                        <th class="px-4 py-3.5">Ruolo e stato</th>
                        <th class="px-4 py-3.5">Attività</th>
                        <th class="px-4 py-3.5">Iscritto</th>
                        <th class="px-5 py-3.5 text-right">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($users as $user)
                        @php $isSelf = $user->id === auth()->id(); @endphp
                        <tr class="align-top transition hover:bg-ink-50/40">
                            <td class="px-5 py-4">
                                <div class="flex items-center gap-3">
                                    <x-avatar :user="$user" class="h-11 w-11" text="text-xs" />
                                    <div class="min-w-0">
                                        <div class="flex items-center gap-2">
                                            <a href="{{ $user->is_blocked && ! $isSelf ? '#' : route('sellers.show', $user) }}" @if (! $user->is_blocked || $isSelf) target="_blank" @endif class="max-w-[190px] truncate font-semibold text-ink-900 hover:text-brand-600">{{ $user->name }}</a>
                                            @if ($isSelf)
                                                <span class="badge-soft">Tu</span>
                                            @endif
                                        </div>
                                        <p class="mt-0.5 max-w-[220px] truncate text-xs text-ink-400">{{ $user->email }}</p>
                                        <p class="mt-0.5 text-xs text-ink-400">{{ $user->city ? $user->city.($user->region ? ', '.$user->region : '') : 'Città non indicata' }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-1.5">
                                    @if ($user->is_admin)
                                        <span class="badge-ink"><x-icon name="shield" class="h-3 w-3 text-brand-400" /> Admin</span>
                                    @else
                                        <span class="badge-soft">Utente</span>
                                    @endif
                                    @if ($user->is_blocked)
                                        <span class="badge-red"><x-icon name="ban" class="h-3 w-3" /> Bloccato</span>
                                    @else
                                        <span class="badge-mint"><span class="h-1.5 w-1.5 rounded-full bg-mint-500"></span> Attivo</span>
                                    @endif
                                </div>
                                <p class="mt-2 text-[11px] text-ink-400">
                                    {{ $user->show_phone && $user->phone ? 'Tel. visibile: '.$user->phone : 'Telefono non pubblico' }}
                                </p>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex flex-wrap gap-x-4 gap-y-1.5 text-xs text-ink-500">
                                    <a href="{{ route('admin.listings.index', ['q' => $user->email]) }}" class="inline-flex items-center gap-1.5 font-medium hover:text-brand-600"><x-icon name="tag" class="h-3.5 w-3.5" /> {{ $user->listings_count }} annunci</a>
                                    <span class="inline-flex items-center gap-1.5"><x-icon name="star" class="h-3.5 w-3.5" /> {{ $user->reviews_count }} recensioni</span>
                                    <span class="inline-flex items-center gap-1.5"><x-icon name="heart" class="h-3.5 w-3.5" /> {{ $user->favorites_count }} preferiti</span>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-xs text-ink-500">
                                <p>{{ $user->created_at->format('d/m/Y') }}</p>
                                <p class="mt-0.5 text-ink-400">{{ $user->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-5 py-4">
                                <div class="flex flex-wrap items-center justify-end gap-1.5">
                                    <a href="{{ $user->is_blocked && ! $isSelf ? '#' : route('sellers.show', $user) }}" @if (! $user->is_blocked || $isSelf) target="_blank" @endif class="grid h-9 w-9 place-items-center rounded-full text-ink-500 transition hover:bg-ink-100 hover:text-ink-950" title="Vedi profilo pubblico" aria-label="Vedi profilo pubblico">
                                        <x-icon name="external-link" class="h-4 w-4" />
                                    </a>

                                    @unless ($isSelf)
                                        <form method="POST" action="{{ route('admin.users.admin', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-full border border-ink-200 bg-white px-3 py-1.5 text-xs font-semibold text-ink-700 transition hover:border-ink-900">
                                                {{ $user->is_admin ? 'Rimuovi admin' : 'Rendi admin' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.block', $user) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit" class="rounded-full border px-3 py-1.5 text-xs font-semibold transition {{ $user->is_blocked ? 'border-mint-300 bg-mint-50 text-mint-700 hover:bg-mint-100' : 'border-amber-300 bg-amber-50 text-amber-800 hover:bg-amber-100' }}">
                                                {{ $user->is_blocked ? 'Sblocca' : 'Blocca' }}
                                            </button>
                                        </form>
                                        <form method="POST" action="{{ route('admin.users.destroy', $user) }}" data-confirm="Eliminare l'utente {{ $user->name }}? Verranno eliminati anche i suoi annunci, messaggi e recensioni. L'operazione non si può annullare.">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="grid h-9 w-9 place-items-center rounded-full text-red-500 transition hover:bg-red-50 hover:text-red-700" title="Elimina utente" aria-label="Elimina utente">
                                                <x-icon name="trash" class="h-4 w-4" />
                                            </button>
                                        </form>
                                    @endunless
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-14 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-ink-100 text-ink-400"><x-icon name="users" class="h-6 w-6" /></span>
                                <p class="mt-3 font-semibold text-ink-800">Nessun utente trovato</p>
                                <p class="mt-1 text-sm text-ink-500">Prova a cambiare i filtri di ricerca.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $users->links('partials.pagination') }}

    <div class="mt-6 flex items-start gap-3 rounded-2xl border border-amber-200 bg-amber-50 p-4 text-xs leading-relaxed text-amber-900">
        <x-icon name="info" class="mt-0.5 h-4 w-4 shrink-0" />
        <p><strong>Attenzione:</strong> un utente bloccato non può accedere e viene disconnesso alla richiesta successiva. Gli annunci restano visibili finché non li sospendi o elimini dalla sezione Annunci. L'eliminazione dell'utente cancella anche tutti i suoi contenuti.</p>
    </div>
@endsection
