@if ($paginator->hasPages())
    <nav role="navigation" aria-label="Paginazione" class="mt-10 flex flex-col items-center justify-between gap-4 sm:flex-row">
        <p class="text-sm text-ink-500">
            Pagina <span class="font-semibold text-ink-900">{{ $paginator->currentPage() }}</span> di {{ $paginator->lastPage() }}
            <span class="mx-1 text-ink-300">·</span>
            {{ $paginator->total() }} {{ $paginator->total() === 1 ? 'risultato' : 'risultati' }}
        </p>

        <div class="flex items-center gap-1">
            @if ($paginator->onFirstPage())
                <span class="grid h-10 w-10 place-items-center rounded-full border border-ink-100 text-ink-300" aria-disabled="true">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                </span>
            @else
                <a href="{{ $paginator->previousPageUrl() }}" rel="prev" class="grid h-10 w-10 place-items-center rounded-full border border-ink-200 bg-white text-ink-700 transition hover:border-ink-950 hover:text-ink-950" aria-label="Pagina precedente">
                    <x-icon name="chevron-left" class="h-4 w-4" />
                </a>
            @endif

            <div class="hidden items-center gap-1 sm:flex">
                @foreach ($elements as $element)
                    @if (is_string($element))
                        <span class="grid h-10 w-8 place-items-center text-sm text-ink-400">{{ $element }}</span>
                    @endif

                    @if (is_array($element))
                        @foreach ($element as $page => $url)
                            @if ($page == $paginator->currentPage())
                                <span aria-current="page" class="grid h-10 w-10 place-items-center rounded-full bg-ink-950 text-sm font-bold text-white">{{ $page }}</span>
                            @else
                                <a href="{{ $url }}" class="grid h-10 w-10 place-items-center rounded-full border border-transparent text-sm font-semibold text-ink-600 transition hover:border-ink-200 hover:bg-white hover:text-ink-950">{{ $page }}</a>
                            @endif
                        @endforeach
                    @endif
                @endforeach
            </div>

            @if ($paginator->hasMorePages())
                <a href="{{ $paginator->nextPageUrl() }}" rel="next" class="grid h-10 w-10 place-items-center rounded-full border border-ink-200 bg-white text-ink-700 transition hover:border-ink-950 hover:text-ink-950" aria-label="Pagina successiva">
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </a>
            @else
                <span class="grid h-10 w-10 place-items-center rounded-full border border-ink-100 text-ink-300" aria-disabled="true">
                    <x-icon name="chevron-right" class="h-4 w-4" />
                </span>
            @endif
        </div>
    </nav>
@endif
