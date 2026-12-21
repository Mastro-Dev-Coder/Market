@if (session('status') || session('error') || session('info') || $errors->any())
    <div class="pointer-events-none fixed inset-x-0 top-24 z-[95] flex flex-col items-center gap-2 px-4" aria-live="polite">
        @if (session('status'))
            <div data-flash="status" class="pointer-events-auto flex w-full max-w-xl items-start gap-3 rounded-2xl border border-mint-200 bg-white px-4 py-3.5 text-sm font-medium text-ink-800 shadow-soft transition duration-300">
                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-mint-100 text-mint-700">
                    <x-icon name="check" class="h-3.5 w-3.5" />
                </span>
                <p class="flex-1 leading-relaxed">{{ session('status') }}</p>
                <button type="button" data-dismiss class="shrink-0 rounded-full p-1 text-ink-400 transition hover:bg-ink-100 hover:text-ink-900" aria-label="Chiudi messaggio">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif

        @if (session('error'))
            <div data-flash="alert" class="pointer-events-auto flex w-full max-w-xl items-start gap-3 rounded-2xl border border-red-200 bg-white px-4 py-3.5 text-sm font-medium text-ink-800 shadow-soft">
                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-red-100 text-red-600">
                    <x-icon name="alert" class="h-3.5 w-3.5" />
                </span>
                <p class="flex-1 leading-relaxed">{{ session('error') }}</p>
                <button type="button" data-dismiss class="shrink-0 rounded-full p-1 text-ink-400 transition hover:bg-ink-100 hover:text-ink-900" aria-label="Chiudi messaggio">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif

        @if (session('info'))
            <div data-flash="info" class="pointer-events-auto flex w-full max-w-xl items-start gap-3 rounded-2xl border border-sky-200 bg-white px-4 py-3.5 text-sm font-medium text-ink-800 shadow-soft transition duration-300">
                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-sky-100 text-sky-700">
                    <x-icon name="info" class="h-3.5 w-3.5" />
                </span>
                <p class="flex-1 leading-relaxed">{{ session('info') }}</p>
                <button type="button" data-dismiss class="shrink-0 rounded-full p-1 text-ink-400 transition hover:bg-ink-100 hover:text-ink-900" aria-label="Chiudi messaggio">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif

        @if ($errors->any())
            <div data-flash="alert" class="pointer-events-auto flex w-full max-w-xl items-start gap-3 rounded-2xl border border-red-200 bg-white px-4 py-3.5 text-sm font-medium text-ink-800 shadow-soft">
                <span class="mt-0.5 grid h-6 w-6 shrink-0 place-items-center rounded-full bg-red-100 text-red-600">
                    <x-icon name="alert" class="h-3.5 w-3.5" />
                </span>
                <div class="flex-1 leading-relaxed">
                    <p class="font-semibold text-ink-950">Controlla i campi evidenziati.</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5 text-red-700">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
                <button type="button" data-dismiss class="shrink-0 rounded-full p-1 text-ink-400 transition hover:bg-ink-100 hover:text-ink-900" aria-label="Chiudi messaggio">
                    <x-icon name="x" class="h-4 w-4" />
                </button>
            </div>
        @endif
    </div>
@endif
