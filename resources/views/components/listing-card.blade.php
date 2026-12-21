@props(['listing', 'favorited' => null])

@php
    $isFav = $favorited ?? (auth()->check() && auth()->user()->hasFavorited($listing->id));
    $statusClasses = match ($listing->status) {
        'sold' => 'bg-ink-950/90 text-white',
        'reserved' => 'bg-amber-400 text-ink-950',
        'suspended' => 'bg-red-600 text-white',
        default => 'bg-white/95 text-ink-800',
    };
@endphp

<article class="group relative flex flex-col overflow-hidden rounded-3xl border border-ink-100 bg-white transition duration-300 hover:-translate-y-1 hover:border-ink-200 hover:shadow-card">
    <a href="{{ route('listings.show', $listing) }}" class="relative block aspect-[4/3] overflow-hidden bg-ink-100" aria-label="{{ $listing->title }}">
        <img src="{{ $listing->image_url }}" alt="{{ $listing->title }}" loading="lazy" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
        <div class="absolute left-3 top-3 flex flex-wrap gap-1.5">
            @if ($listing->is_featured_now)
                <span class="badge bg-ink-950/85 text-white backdrop-blur"><x-icon name="sparkles" class="h-3 w-3 text-sun" /> In vetrina</span>
            @endif
            @if ($listing->status !== 'active')
                <span class="badge {{ $statusClasses }}">{{ $listing->status_label }}</span>
            @endif
        </div>
    </a>

    <form method="POST" action="{{ route('favorites.toggle', $listing) }}" class="absolute right-3 top-3 z-10" @auth data-favorite-form data-listing-id="{{ $listing->id }}" @endauth>
        @csrf
        <button type="submit" aria-pressed="{{ $isFav ? 'true' : 'false' }}" aria-label="{{ $isFav ? 'Rimuovi dai preferiti' : 'Salva nei preferiti' }}" class="grid h-9 w-9 place-items-center rounded-full bg-white/95 shadow-sm backdrop-blur transition hover:scale-110 {{ $isFav ? 'text-brand-500' : 'text-ink-500 hover:text-brand-500' }}">
            <svg class="h-[18px] w-[18px]" viewBox="0 0 24 24" fill="{{ $isFav ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M12 20.5s-7.5-4.6-7.5-10.2A4.3 4.3 0 0 1 12 7a4.3 4.3 0 0 1 7.5 3.3C19.5 15.9 12 20.5 12 20.5Z" />
            </svg>
        </button>
    </form>

    <div class="flex flex-1 flex-col p-4">
        <div class="flex items-start justify-between gap-3">
            <p class="font-display text-[22px] font-extrabold leading-none {{ $listing->is_free ? 'text-mint-600' : 'text-ink-950' }}">{{ $listing->price_label }}</p>
            @if ($listing->negotiable && ! $listing->is_free)
                <span class="mt-0.5 text-[11px] font-semibold text-ink-400">Trattabile</span>
            @endif
        </div>

        <a href="{{ route('listings.show', $listing) }}" class="mt-2 line-clamp-2 font-semibold leading-snug text-ink-900 transition group-hover:text-brand-600">{{ $listing->title }}</a>

        <p class="mt-2 flex items-center gap-1 text-xs text-ink-500">
            <x-icon name="map-pin" class="h-3.5 w-3.5 shrink-0" />
            <span class="truncate">{{ $listing->city }}@if ($listing->region), {{ $listing->region }}@endif</span>
        </p>

        <div class="mt-auto flex items-center justify-between gap-2 pt-4">
            @if ($listing->category)
                <span class="inline-flex max-w-[65%] items-center gap-1.5 truncate rounded-full px-2.5 py-1 text-[11px] font-bold" style="background-color: color-mix(in srgb, {{ $listing->category->color }} 12%, white); color: {{ $listing->category->color }};">
                    <x-icon :name="$listing->category->icon" class="h-3.5 w-3.5 shrink-0" />
                    <span class="truncate">{{ $listing->category->name }}</span>
                </span>
            @endif
            <span class="shrink-0 text-[11px] text-ink-400">{{ $listing->published_at?->diffForHumans(short: true) }}</span>
        </div>
    </div>
</article>
