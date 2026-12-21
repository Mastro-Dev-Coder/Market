@props(['rating' => 0, 'class' => 'h-4 w-4'])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-0.5']) }} aria-label="Valutazione {{ number_format((float) $rating, 1, ',', '.') }} su 5">
    @for ($i = 1; $i <= 5; $i++)
        <x-icon name="star" :class="$class.' '.($i <= round((float) $rating) ? 'text-amber-400' : 'text-ink-200')" />
    @endfor
</span>
