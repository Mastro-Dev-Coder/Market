@props(['href' => null, 'light' => false])

<a href="{{ $href ?? route('home') }}" {{ $attributes->merge(['class' => 'group inline-flex shrink-0 items-center gap-2.5']) }} aria-label="Vicino — Home">
    <span class="grid h-10 w-10 place-items-center rounded-[14px] bg-brand-500 text-white shadow-pop transition duration-300 group-hover:-rotate-6">
        <svg class="h-[22px] w-[22px]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
            <path d="M3.5 12.2 11 4.7h5.2a1 1 0 0 1 1 1V11l-7.5 7.5a1.5 1.5 0 0 1-2.1 0l-4.1-4.2a1.5 1.5 0 0 1 0-2.1Z" />
            <circle cx="15" cy="9" r="1.4" fill="currentColor" stroke="none" />
        </svg>
    </span>
    <span class="font-display text-[28px] font-extrabold leading-none tracking-[-0.05em] {{ $light ? 'text-white' : 'text-ink-950' }}">vicino<span class="text-brand-500">.</span></span>
</a>
