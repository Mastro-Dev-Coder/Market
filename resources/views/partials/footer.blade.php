@php
    $footerCategories = \App\Models\Category::where('is_active', true)->orderBy('sort_order')->take(6)->get();
@endphp

<footer class="mt-20 bg-ink-950 text-white">
    <div class="container-page pb-10 pt-14">
        <div class="grid gap-10 lg:grid-cols-[1.3fr_1fr_1fr_1fr]">
            <div>
                <x-logo light />
                <p class="mt-5 max-w-xs text-sm leading-relaxed text-white/60">
                    Il mercato di quartiere, online. Compra e vendi vicino a te, con annunci gratuiti e incontri di persona.
                </p>
                <div class="mt-6 inline-flex items-center gap-2 rounded-full border border-white/10 bg-white/5 px-4 py-2 text-xs font-medium text-white/70">
                    <span class="h-1.5 w-1.5 rounded-full bg-mint-400"></span>
                    Zero commissioni. Sempre.
                </div>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">Comprare</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-white/60">
                    <li><a href="{{ route('listings.index') }}" class="transition hover:text-white">Tutti gli annunci</a></li>
                    <li><a href="{{ route('listings.index', ['sort' => 'popular']) }}" class="transition hover:text-white">Più visti</a></li>
                    <li><a href="{{ route('listings.index', ['sort' => 'price_asc']) }}" class="transition hover:text-white">Prezzo più basso</a></li>
                    <li><a href="{{ route('pages.safety') }}" class="transition hover:text-white">Comprare in sicurezza</a></li>
                    <li><a href="{{ route('favorites.index') }}" class="transition hover:text-white">I tuoi preferiti</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">Vendere</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-white/60">
                    <li><a href="{{ route('listings.create') }}" class="transition hover:text-white">Pubblica un annuncio</a></li>
                    <li><a href="{{ route('pages.how') }}" class="transition hover:text-white">Come funziona</a></li>
                    <li><a href="{{ route('listings.mine') }}" class="transition hover:text-white">I miei annunci</a></li>
                    <li><a href="{{ route('dashboard') }}" class="transition hover:text-white">Dashboard</a></li>
                    <li><a href="{{ route('profile.edit') }}" class="transition hover:text-white">Personalizza il profilo</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold text-white">Categorie</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-white/60">
                    @foreach ($footerCategories as $category)
                        <li><a href="{{ route('listings.index', ['category' => $category->slug]) }}" class="transition hover:text-white">{{ $category->name }}</a></li>
                    @endforeach
                </ul>
            </div>
        </div>

        <div class="mt-12 flex flex-col gap-4 border-t border-white/10 pt-6 text-xs text-white/45 sm:flex-row sm:items-center sm:justify-between">
            <p>© {{ date('Y') }} Vicino — Il mercato sotto casa. Tutti i diritti riservati.</p>
            <div class="flex flex-wrap items-center gap-x-5 gap-y-2">
                <a href="{{ route('pages.about') }}" class="transition hover:text-white">Chi siamo</a>
                <a href="{{ route('pages.contact') }}" class="transition hover:text-white">Contatti</a>
                <a href="{{ route('pages.safety') }}" class="transition hover:text-white">Sicurezza</a>
                <span class="inline-flex items-center gap-1.5"><span class="h-1.5 w-1.5 rounded-full bg-brand-500"></span> Fatto con cura in Italia</span>
            </div>
        </div>
    </div>
</footer>
