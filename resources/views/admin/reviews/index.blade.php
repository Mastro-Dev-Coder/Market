@extends('layouts.admin')

@section('title', 'Recensioni')
@section('heading', 'Recensioni')

@section('content')
    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
        <div>
            <h1 class="font-display text-3xl font-extrabold tracking-[-0.03em] text-ink-950">Recensioni</h1>
            <p class="mt-1.5 text-sm text-ink-500">Modera le recensioni tra utenti: nascondi quelle non conformi o eliminale definitivamente.</p>
        </div>
    </div>

    <div class="mt-6 grid grid-cols-2 gap-3 sm:gap-4 lg:grid-cols-4">
        <div class="card p-4 sm:p-5">
            <p class="text-xs font-medium text-ink-400">Recensioni totali</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-ink-950">{{ $stats['total'] }}</p>
        </div>
        <div class="card p-4 sm:p-5">
            <p class="text-xs font-medium text-ink-400">Visibili</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-mint-600">{{ $stats['visible'] }}</p>
        </div>
        <div class="card p-4 sm:p-5">
            <p class="text-xs font-medium text-ink-400">Nascoste</p>
            <p class="mt-2 font-display text-3xl font-extrabold text-ink-950">{{ $stats['hidden'] }}</p>
        </div>
        <div class="card p-4 sm:p-5">
            <p class="text-xs font-medium text-ink-400">Voto medio</p>
            <p class="mt-2 flex items-center gap-2 font-display text-3xl font-extrabold text-ink-950">{{ number_format($stats['average'], 1, ',', '.') }} <x-icon name="star" class="h-5 w-5 text-amber-400" /></p>
        </div>
    </div>

    <div class="mt-4 flex flex-wrap gap-2">
        @foreach (['' => 'Tutte', 'visible' => 'Visibili', 'hidden' => 'Nascoste'] as $value => $label)
            <a href="{{ route('admin.reviews.index', $value !== '' ? ['filter' => $value] : []) }}" class="inline-flex items-center gap-1.5 rounded-full border px-3.5 py-1.5 text-xs font-semibold transition {{ $filter === $value ? 'border-ink-950 bg-ink-950 text-white' : 'border-ink-200 bg-white text-ink-600 hover:border-ink-400' }}">
                {{ $label }}
            </a>
        @endforeach
    </div>

    <section class="card mt-4 overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full min-w-[980px] text-left text-sm">
                <thead class="bg-ink-50/70 text-[11px] font-bold uppercase tracking-wide text-ink-400">
                    <tr>
                        <th class="px-5 py-3.5">Recensione</th>
                        <th class="px-4 py-3.5">Autore → Venditore</th>
                        <th class="px-4 py-3.5">Voto</th>
                        <th class="px-4 py-3.5">Data</th>
                        <th class="px-4 py-3.5">Visibilità</th>
                        <th class="px-5 py-3.5 text-right">Azioni</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-ink-100">
                    @forelse ($reviews as $review)
                        <tr class="align-top transition hover:bg-ink-50/40">
                            <td class="px-5 py-4">
                                <p class="max-w-[360px] whitespace-pre-line text-sm leading-relaxed text-ink-700">{{ $review->body }}</p>
                                @if ($review->listing)
                                    <p class="mt-1.5 flex items-center gap-1.5 text-xs text-ink-400"><x-icon name="tag" class="h-3.5 w-3.5" /> {{ \Illuminate\Support\Str::limit($review->listing->title, 60) }}</p>
                                @else
                                    <p class="mt-1.5 text-xs italic text-ink-400">Nessun annuncio collegato</p>
                                @endif
                                <p class="mt-1 text-[11px] text-ink-300">#{{ $review->id }}</p>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center gap-2.5">
                                    <x-avatar :user="$review->reviewer" class="h-8 w-8" text="text-[10px]" />
                                    <div class="min-w-0">
                                        <p class="max-w-[130px] truncate text-xs font-semibold text-ink-900">{{ $review->reviewer->name }}</p>
                                        <p class="text-[11px] text-ink-400">ha recensito</p>
                                    </div>
                                </div>
                                <div class="mt-2 flex items-center gap-2.5">
                                    <x-avatar :user="$review->seller" class="h-8 w-8" text="text-[10px]" />
                                    <a href="{{ route('sellers.show', $review->seller) }}" target="_blank" class="max-w-[130px] truncate text-xs font-semibold text-brand-600 hover:underline">{{ $review->seller->name }}</a>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4">
                                <x-star-rating :rating="$review->rating" class="h-4 w-4" />
                                <p class="mt-1 text-xs font-semibold text-ink-500">{{ $review->rating }} / 5</p>
                            </td>
                            <td class="whitespace-nowrap px-4 py-4 text-xs text-ink-500">
                                <p>{{ $review->created_at->format('d/m/Y') }}</p>
                                <p class="mt-0.5 text-ink-400">{{ $review->created_at->diffForHumans() }}</p>
                            </td>
                            <td class="px-4 py-4">
                                @if ($review->is_visible)
                                    <span class="badge-mint">Visibile</span>
                                @else
                                    <span class="badge-soft">Nascosta</span>
                                @endif
                                <form method="POST" action="{{ route('admin.reviews.visibility', $review) }}" class="mt-2">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-full border border-ink-200 bg-white px-3 py-1.5 text-xs font-semibold text-ink-700 transition hover:border-ink-900">
                                        {{ $review->is_visible ? 'Nascondi' : 'Ripristina' }}
                                    </button>
                                </form>
                            </td>
                            <td class="px-5 py-4 text-right">
                                <form method="POST" action="{{ route('admin.reviews.destroy', $review) }}" data-confirm="Eliminare definitivamente la recensione #{{ $review->id }}?">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="grid h-9 w-9 place-items-center rounded-full text-red-500 transition hover:bg-red-50 hover:text-red-700" aria-label="Elimina recensione #{{ $review->id }}" title="Elimina recensione">
                                        <x-icon name="trash" class="h-4 w-4" />
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-14 text-center">
                                <span class="mx-auto grid h-12 w-12 place-items-center rounded-2xl bg-ink-100 text-ink-400"><x-icon name="star" class="h-6 w-6" /></span>
                                <p class="mt-3 font-semibold text-ink-800">Nessuna recensione in questa vista</p>
                                <p class="mt-1 text-sm text-ink-500">Le recensioni degli utenti compariranno qui.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{ $reviews->links('partials.pagination') }}
@endsection
