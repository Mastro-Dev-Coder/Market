@extends('layouts.app')

@section('title', $user->name.' — Profilo venditore | Vicino')
@section('meta_description', 'Scopri il profilo di '.$user->name.' su Vicino: annunci attivi, recensioni e informazioni.')

@php
    $viewer = auth()->user();
    $firstName = \Illuminate\Support\Str::before($user->name, ' ');
    $rating = $user->reviews_count > 0 ? (float) $user->reviews_avg_rating : 0;
@endphp

@section('content')
    <div class="bg-cream pb-10 pt-6">
        <div class="container-page">
            <nav class="flex items-center gap-1.5 text-xs text-ink-400 sm:text-sm" aria-label="Breadcrumb">
                <a href="{{ route('home') }}" class="transition hover:text-ink-900">Home</a>
                <x-icon name="chevron-right" class="h-3.5 w-3.5" />
                <span class="text-ink-600">Profilo di {{ $user->name }}</span>
            </nav>

            <div class="mt-4 overflow-hidden rounded-[32px] border border-ink-100 bg-white shadow-card">
                <div class="cover-gradient relative h-36 sm:h-48" style="--cover: {{ $user->cover_hex }};">
                    <div class="hero-pattern absolute inset-0 opacity-40"></div>
                    <div class="absolute -right-10 -top-16 h-56 w-56 rounded-full border-[28px] border-white/10"></div>
                    <div class="absolute bottom-5 left-6 hidden items-center gap-2 rounded-full bg-white/15 px-3.5 py-1.5 text-xs font-semibold text-white backdrop-blur sm:inline-flex">
                        <x-icon name="map-pin" class="h-3.5 w-3.5" />
                        {{ $user->city ? $user->city.($user->region ? ', '.$user->region : '') : 'Italia' }}
                    </div>
                </div>

                <div class="px-5 pb-7 sm:px-8">
                    <div class="-mt-12 flex flex-col gap-5 sm:-mt-14 sm:flex-row sm:items-end sm:justify-between">
                        <div class="flex flex-col gap-4 sm:flex-row sm:items-end">
                            @if ($user->avatar_url)
                                <img src="{{ $user->avatar_url }}" alt="{{ $user->name }}" class="h-24 w-24 shrink-0 rounded-[28px] object-cover shadow-card ring-4 ring-white sm:h-28 sm:w-28">
                            @else
                                <span class="grid h-24 w-24 shrink-0 place-items-center rounded-[28px] font-display text-4xl font-extrabold text-white shadow-card ring-4 ring-white sm:h-28 sm:w-28" style="background-color: {{ $user->cover_hex }};">{{ $user->initials }}</span>
                            @endif
                            <div class="pb-1">
                                <div class="flex flex-wrap items-center gap-2">
                                    <h1 class="font-display text-3xl font-extrabold tracking-[-0.035em] text-ink-950 sm:text-4xl">{{ $user->name }}</h1>
                                    @if ($user->is_admin)
                                        <span class="badge-ink"><x-icon name="shield" class="h-3 w-3 text-brand-400" /> Team Vicino</span>
                                    @endif
                                    @if ($user->is_blocked)
                                        <span class="badge-red">Account bloccato</span>
                                    @endif
                                </div>
                                <p class="mt-1.5 flex flex-wrap items-center gap-x-4 gap-y-1 text-sm text-ink-500">
                                    <span class="inline-flex items-center gap-1.5"><x-icon name="clock" class="h-4 w-4 text-ink-400" /> Su Vicino da {{ $user->created_at->translatedFormat('F Y') }}</span>
                                    @if ($user->city)
                                        <span class="inline-flex items-center gap-1.5"><x-icon name="map-pin" class="h-4 w-4 text-ink-400" /> {{ $user->city }}{{ $user->region ? ', '.$user->region : '' }}</span>
                                    @endif
                                </p>
                            </div>
                        </div>

                        <div class="flex flex-wrap gap-2.5">
                            @if ($isOwner)
                                <a href="{{ route('profile.edit') }}" class="btn-dark btn-sm"><x-icon name="settings" class="h-4 w-4" /> Modifica profilo</a>
                            @elseif ($user->show_phone && $user->phone)
                                <button type="button" class="btn-outline btn-sm" data-phone-reveal data-phone-target="#profile-phone"><x-icon name="phone" class="h-4 w-4" /> Mostra telefono</button>
                            @endif
                            <a href="#annunci" class="btn-primary btn-sm">Vedi gli annunci <x-icon name="arrow-right" class="h-4 w-4" /></a>
                        </div>
                    </div>

                    @if (! $isOwner && $user->show_phone && $user->phone)
                        <a id="profile-phone" href="tel:{{ preg_replace('/\s+/', '', $user->phone) }}" class="mt-4 hidden w-fit items-center gap-2 rounded-full bg-mint-600 px-4 py-2.5 text-sm font-semibold text-white transition hover:bg-mint-700">
                            <x-icon name="phone" class="h-4 w-4" /> {{ $user->phone }}
                        </a>
                    @endif

                    <div class="mt-6 grid grid-cols-1 gap-6 lg:grid-cols-[minmax(0,1fr)_auto] lg:items-end">
                        <div class="max-w-2xl">
                            @if ($user->bio)
                                <p class="text-[15px] leading-relaxed text-ink-600">{{ $user->bio }}</p>
                            @else
                                <p class="text-sm italic text-ink-400">{{ $firstName }} non ha ancora scritto una bio.</p>
                            @endif
                        </div>

                        <div class="flex flex-wrap items-center gap-3">
                            <div class="flex items-center gap-3 rounded-2xl bg-ink-50 px-4 py-3">
                                <x-star-rating :rating="$rating" class="h-[18px] w-[18px]" />
                                <div>
                                    <p class="font-display text-lg font-extrabold leading-none text-ink-950">{{ $user->reviews_count > 0 ? number_format($rating, 1, ',', '.') : 'Nuovo' }}</p>
                                    <p class="mt-1 text-[11px] text-ink-500">{{ $user->reviews_count }} {{ $user->reviews_count === 1 ? 'recensione' : 'recensioni' }}</p>
                                </div>
                            </div>
                            <div class="rounded-2xl bg-ink-50 px-4 py-3">
                                <p class="font-display text-lg font-extrabold leading-none text-ink-950">{{ $user->active_listings_count }}</p>
                                <p class="mt-1 text-[11px] text-ink-500">Annunci attivi</p>
                            </div>
                            <div class="rounded-2xl bg-ink-50 px-4 py-3">
                                <p class="font-display text-lg font-extrabold leading-none text-ink-950">{{ $user->sold_listings_count }}</p>
                                <p class="mt-1 text-[11px] text-ink-500">Venduti</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container-page pb-16">
        {{-- Annunci --}}
        <section id="annunci" class="scroll-mt-32">
            <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
                <div>
                    <h2 class="section-title">Annunci attivi</h2>
                    <p class="mt-2 text-sm text-ink-500 sm:text-base">Tutto quello che {{ $firstName }} ha in vendita in questo momento.</p>
                </div>
                @if ($listings->total() > 0)
                    <span class="badge-soft w-fit">{{ $listings->total() }} {{ $listings->total() === 1 ? 'annuncio' : 'annunci' }}</span>
                @endif
            </div>

            @if ($listings->isEmpty())
                <div class="mt-6">
                    <x-empty-state icon="tag" title="{{ $firstName }} non ha annunci attivi" text="Torna a trovarci presto oppure sfoglia gli altri annunci disponibili vicino a te.">
                        <a href="{{ route('listings.index') }}" class="btn-primary btn-sm">Sfoglia gli annunci</a>
                    </x-empty-state>
                </div>
            @else
                <div class="mt-7 grid gap-5 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach ($listings as $listing)
                        <x-listing-card :listing="$listing" />
                    @endforeach
                </div>
                {{ $listings->links('partials.pagination') }}
            @endif
        </section>

        {{-- Recensioni --}}
        <section id="recensioni" class="mt-16 scroll-mt-32 border-t border-ink-100 pt-12">
            <div class="grid grid-cols-1 items-start gap-8 lg:grid-cols-[minmax(0,1fr)_360px]">
                <div>
                    <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                        <div>
                            <h2 class="section-title">Recensioni</h2>
                            <p class="mt-2 text-sm text-ink-500 sm:text-base">Cosa dicono le persone che hanno trattato con {{ $firstName }}.</p>
                        </div>
                        @if ($user->reviews_count > 0)
                            <div class="flex items-center gap-2.5 rounded-2xl border border-ink-100 bg-white px-4 py-2.5">
                                <x-star-rating :rating="$rating" class="h-4 w-4" />
                                <span class="font-display text-xl font-extrabold text-ink-950">{{ number_format($rating, 1, ',', '.') }}</span>
                                <span class="text-xs text-ink-500">/ 5</span>
                            </div>
                        @endif
                    </div>

                    <div class="mt-6 space-y-4" id="lista-recensioni">
                        @forelse ($reviews as $review)
                            <article class="card p-5 sm:p-6">
                                <div class="flex items-start justify-between gap-4">
                                    <div class="flex min-w-0 items-center gap-3">
                                        <x-avatar :user="$review->reviewer" class="h-11 w-11" text="text-xs" />
                                        <div class="min-w-0">
                                            <a href="{{ route('sellers.show', $review->reviewer) }}" class="block truncate text-sm font-bold text-ink-950 hover:text-brand-600">{{ $review->reviewer->name }}</a>
                                            <p class="mt-0.5 text-xs text-ink-400">{{ $review->created_at->diffForHumans() }}</p>
                                        </div>
                                    </div>
                                    <x-star-rating :rating="$review->rating" class="h-4 w-4 shrink-0" />
                                </div>
                                <p class="mt-4 whitespace-pre-line text-sm leading-relaxed text-ink-600">{{ $review->body }}</p>
                                @if ($review->listing)
                                    <a href="{{ $review->listing->status === 'suspended' ? '#' : route('listings.show', $review->listing) }}" class="mt-3 inline-flex items-center gap-1.5 rounded-full bg-ink-50 px-3 py-1.5 text-[11px] font-semibold text-ink-500 transition hover:bg-ink-100 hover:text-ink-800">
                                        <x-icon name="tag" class="h-3 w-3" /> {{ \Illuminate\Support\Str::limit($review->listing->title, 46) }}
                                    </a>
                                @endif
                            </article>
                        @empty
                            <x-empty-state icon="star" title="Ancora nessuna recensione" text="{{ $firstName }} non ha ancora ricevuto recensioni. Se hai già trattato con questa persona, puoi essere il primo a lasciarne una." />
                        @endforelse
                    </div>

                    {{ $reviews->links('partials.pagination') }}
                </div>

                <aside class="space-y-5 lg:sticky lg:top-32">
                    @if ($isOwner)
                        <div class="rounded-3xl bg-ink-950 p-6 text-white">
                            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-white/10 text-brand-300"><x-icon name="star" class="h-5 w-5" /></span>
                            <h3 class="mt-4 font-display text-xl font-bold">Questa è la tua vetrina</h3>
                            <p class="mt-2 text-sm leading-relaxed text-white/65">Foto, copertina, bio e privacy: personalizza il profilo per ispirare fiducia a chi vuole comprare da te.</p>
                            <a href="{{ route('profile.edit') }}" class="btn-white btn-sm mt-5"><x-icon name="settings" class="h-4 w-4" /> Modifica profilo</a>
                        </div>
                    @elseif ($viewer)
                        <div class="card p-6">
                            <h3 class="font-display text-xl font-bold text-ink-950">{{ $myReview ? 'Aggiorna la tua recensione' : 'Lascia una recensione' }}</h3>
                            <p class="mt-1.5 text-sm leading-relaxed text-ink-500">Hai comprato o venduto con {{ $firstName }}? Racconta com'è andata: aiuti gli altri a fidarsi.</p>

                            <form method="POST" action="{{ route('reviews.store', $user) }}" class="mt-5 space-y-4">
                                @csrf
                                <fieldset>
                                    <legend class="label">Valutazione <span class="text-brand-500">*</span></legend>
                                    <div class="flex flex-wrap gap-2">
                                        @for ($i = 1; $i <= 5; $i++)
                                            <label class="cursor-pointer">
                                                <input type="radio" name="rating" value="{{ $i }}" class="peer sr-only" @checked((string) old('rating', $myReview->rating ?? 5) === (string) $i)>
                                                <span class="flex h-11 w-12 flex-col items-center justify-center gap-0.5 rounded-2xl border border-ink-100 bg-white text-ink-300 transition hover:border-amber-300 peer-checked:border-amber-300 peer-checked:bg-amber-50 peer-checked:text-amber-500 peer-focus-visible:ring-4 peer-focus-visible:ring-amber-300/30">
                                                    <x-icon name="star" class="h-4 w-4" />
                                                    <span class="text-[10px] font-bold text-ink-500 peer-checked:text-amber-700">{{ $i }}</span>
                                                </span>
                                            </label>
                                        @endfor
                                    </div>
                                    @error('rating')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </fieldset>

                                <div>
                                    <label for="review-body" class="label">La tua esperienza <span class="text-brand-500">*</span></label>
                                    <textarea id="review-body" name="body" rows="5" required minlength="10" maxlength="800" class="input resize-y leading-relaxed @error('body') input-error @enderror" placeholder="Com'è stata la trattativa? L'oggetto era come descritto?">{{ old('body', $myReview->body ?? '') }}</textarea>
                                    @error('body')
                                        <p class="error-text">{{ $message }}</p>
                                    @enderror
                                </div>

                                <button type="submit" class="btn-primary w-full">
                                    <x-icon name="star" class="h-4 w-4" /> {{ $myReview ? 'Aggiorna recensione' : 'Pubblica recensione' }}
                                </button>
                                <p class="hint text-center">Le recensioni sono pubbliche e visibili a tutti.</p>
                            </form>
                        </div>
                    @else
                        <div class="rounded-3xl border border-ink-100 bg-white p-6">
                            <span class="grid h-11 w-11 place-items-center rounded-2xl bg-amber-100 text-amber-600"><x-icon name="star" class="h-5 w-5" /></span>
                            <h3 class="mt-4 font-display text-xl font-bold text-ink-950">Hai già trattato con {{ $firstName }}?</h3>
                            <p class="mt-2 text-sm leading-relaxed text-ink-500">Accedi per lasciare una recensione e raccontare la tua esperienza.</p>
                            <a href="{{ route('login') }}" class="btn-primary btn-sm mt-5 w-full">Accedi per recensire</a>
                        </div>
                    @endif

                    <div class="flex items-start gap-3 rounded-3xl border border-mint-200 bg-mint-50 p-5">
                        <x-icon name="shield" class="mt-0.5 h-5 w-5 shrink-0 text-mint-700" />
                        <p class="text-sm leading-relaxed text-ink-700">Le recensioni sono controllate dal team di Vicino. Quelle che violano le regole vengono rimosse.</p>
                    </div>
                </aside>
            </div>
        </section>
    </div>
@endsection
