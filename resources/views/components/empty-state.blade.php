@props(['icon' => 'search', 'title', 'text' => null])

<div {{ $attributes->merge(['class' => 'flex flex-col items-center justify-center rounded-3xl border border-dashed border-ink-200 bg-white/70 px-6 py-14 text-center']) }}>
    <span class="grid h-16 w-16 place-items-center rounded-2xl bg-brand-50 text-brand-500">
        <x-icon :name="$icon" class="h-8 w-8" />
    </span>
    <h3 class="mt-5 text-xl font-bold text-ink-950">{{ $title }}</h3>
    @if ($text)
        <p class="mt-2 max-w-md text-sm leading-relaxed text-ink-500">{{ $text }}</p>
    @endif
    @if (! $slot->isEmpty())
        <div class="mt-6 flex flex-wrap items-center justify-center gap-3">
            {{ $slot }}
        </div>
    @endif
</div>
