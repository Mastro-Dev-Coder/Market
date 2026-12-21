<?php

namespace App\Http\Controllers;

use App\Http\Requests\ListingRequest;
use App\Models\Category;
use App\Models\Favorite;
use App\Models\Listing;
use App\Models\ListingImage;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'category' => trim((string) $request->query('category', '')),
            'region' => trim((string) $request->query('region', '')),
            'city' => trim((string) $request->query('city', '')),
            'min_price' => trim((string) $request->query('min_price', '')),
            'max_price' => trim((string) $request->query('max_price', '')),
            'condition' => trim((string) $request->query('condition', '')),
            'shipping' => (string) $request->query('shipping', ''),
            'sort' => trim((string) $request->query('sort', 'recent')),
        ];

        $query = Listing::query()
            ->active()
            ->with(['category', 'images', 'user'])
            ->withCount(['favorites']);

        if ($filters['q'] !== '') {
            $term = $filters['q'];
            $query->where(function ($sub) use ($term) {
                $sub->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('city', 'like', "%{$term}%")
                    ->orWhere('region', 'like', "%{$term}%");
            });
        }

        $activeCategory = null;
        if ($filters['category'] !== '') {
            $activeCategory = Category::where('slug', $filters['category'])->first();
            if ($activeCategory) {
                $query->where('category_id', $activeCategory->id);
            }
        }

        if ($filters['region'] !== '') {
            $query->where('region', $filters['region']);
        }

        if ($filters['city'] !== '') {
            $query->where('city', 'like', '%'.$filters['city'].'%');
        }

        if ($filters['min_price'] !== '' && is_numeric($filters['min_price'])) {
            $query->where('price', '>=', (float) $filters['min_price']);
        }

        if ($filters['max_price'] !== '' && is_numeric($filters['max_price'])) {
            $query->where('price', '<=', (float) $filters['max_price']);
        }

        if ($filters['condition'] !== '' && array_key_exists($filters['condition'], config('vicino.conditions'))) {
            $query->where('condition', $filters['condition']);
        }

        if ($filters['shipping'] === '1') {
            $query->where('shipping', true);
        }

        match ($filters['sort']) {
            'price_asc' => $query->orderBy('price')->latest('published_at'),
            'price_desc' => $query->orderByDesc('price')->latest('published_at'),
            'popular' => $query->orderByDesc('views_count'),
            default => $query->orderByDesc('is_featured')->latest('published_at'),
        };

        $listings = $query->paginate(12)->withQueryString();

        $categories = Category::where('is_active', true)
            ->withCount(['listings as active_listings_count' => fn ($sub) => $sub->active()])
            ->orderBy('sort_order')
            ->get();

        $regions = config('locations.regions');

        return view('listings.index', compact('listings', 'categories', 'activeCategory', 'filters', 'regions'));
    }

    public function show(Request $request, Listing $listing): View
    {
        $user = $request->user();
        $isOwner = $user && $user->id === $listing->user_id;
        $isAdmin = $user && $user->is_admin;

        abort_if($listing->status === 'suspended' && ! $isOwner && ! $isAdmin, 404);

        $sessionKey = 'viewed_listing_'.$listing->id;
        if (! $isOwner && ! $request->session()->has($sessionKey)) {
            $listing->increment('views_count');
            $request->session()->put($sessionKey, true);
        }

        $listing->load(['category', 'images', 'user']);

        $seller = $listing->user;
        $seller->loadAvg(['reviewsReceived as reviews_avg_rating' => fn ($query) => $query->where('is_visible', true)], 'rating');
        $seller->loadCount([
            'reviewsReceived as reviews_count' => fn ($query) => $query->where('is_visible', true),
            'listings as seller_active_listings_count' => fn ($query) => $query->where('status', 'active'),
        ]);

        $reviews = $seller->reviewsReceived()
            ->where('is_visible', true)
            ->with('reviewer')
            ->latest()
            ->take(3)
            ->get();

        $isFavorited = $user ? $user->hasFavorited($listing->id) : false;
        $favoritesCount = $listing->favorites()->count();

        $similar = Listing::query()
            ->active()
            ->where('category_id', $listing->category_id)
            ->whereKeyNot($listing->id)
            ->with(['category', 'images'])
            ->withCount('favorites')
            ->latest('published_at')
            ->take(4)
            ->get();

        $existingConversation = null;
        if ($user && ! $isOwner) {
            $existingConversation = $listing->conversations()
                ->where('buyer_id', $user->id)
                ->first();
        }

        return view('listings.show', compact(
            'listing',
            'seller',
            'reviews',
            'isOwner',
            'isAdmin',
            'isFavorited',
            'favoritesCount',
            'similar',
            'existingConversation',
        ));
    }

    public function create(): View
    {
        return view('listings.form', [
            'listing' => null,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'regions' => config('locations.regions'),
            'conditions' => config('vicino.conditions'),
        ]);
    }

    public function store(ListingRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $listing = DB::transaction(function () use ($request, $data) {
            $listing = $request->user()->listings()->create([
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'slug' => $this->uniqueSlug($data['title']),
                'description' => $data['description'],
                'price' => $data['price'] ?? 0,
                'condition' => $data['condition'],
                'region' => $data['region'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'phone' => $data['phone'] ?? null,
                'show_phone' => $request->boolean('show_phone'),
                'negotiable' => $request->boolean('negotiable'),
                'shipping' => $request->boolean('shipping'),
                'status' => 'active',
                'published_at' => now(),
            ]);

            foreach ($request->file('images', []) as $index => $file) {
                $path = $file->store('listings', 'public');
                $listing->images()->create([
                    'path' => $path,
                    'sort_order' => $index,
                ]);
            }

            return $listing;
        });

        return redirect()->route('listings.show', $listing)
            ->with('status', 'Il tuo annuncio è online! Ora puoi condividerlo o modificarlo quando vuoi.');
    }

    public function edit(Listing $listing): View
    {
        $this->authorize('update', $listing);

        $listing->load('images');

        return view('listings.form', [
            'listing' => $listing,
            'categories' => Category::where('is_active', true)->orderBy('sort_order')->get(),
            'regions' => config('locations.regions'),
            'conditions' => config('vicino.conditions'),
        ]);
    }

    public function update(ListingRequest $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);

        $data = $request->validated();
        $removeIds = array_map('intval', $data['remove_images'] ?? []);

        $imagesToRemove = $listing->images()->whereIn('id', $removeIds)->get();
        $remainingCount = $listing->images()->count() - $imagesToRemove->count();
        $newFiles = $request->file('images', []);

        if ($remainingCount + count($newFiles) > 6) {
            throw ValidationException::withMessages([
                'images' => 'Puoi avere al massimo 6 foto per annuncio. Rimuovine qualcuna oppure caricane meno.',
            ]);
        }

        if ($remainingCount + count($newFiles) < 1) {
            throw ValidationException::withMessages([
                'images' => 'Ogni annuncio deve avere almeno una foto.',
            ]);
        }

        DB::transaction(function () use ($request, $listing, $data, $imagesToRemove, $newFiles) {
            $listing->update([
                'category_id' => $data['category_id'],
                'title' => $data['title'],
                'description' => $data['description'],
                'price' => $data['price'] ?? 0,
                'condition' => $data['condition'],
                'region' => $data['region'],
                'city' => $data['city'],
                'postal_code' => $data['postal_code'] ?? null,
                'phone' => $data['phone'] ?? null,
                'show_phone' => $request->boolean('show_phone'),
                'negotiable' => $request->boolean('negotiable'),
                'shipping' => $request->boolean('shipping'),
            ]);

            foreach ($imagesToRemove as $image) {
                $image->deleteFile();
                $image->delete();
            }

            $maxSort = (int) $listing->images()->max('sort_order');

            foreach ($newFiles as $index => $file) {
                $path = $file->store('listings', 'public');
                $listing->images()->create([
                    'path' => $path,
                    'sort_order' => $maxSort + 1 + $index,
                ]);
            }
        });

        return redirect()->route('listings.show', $listing)
            ->with('status', 'Annuncio aggiornato correttamente.');
    }

    public function destroy(Listing $listing): RedirectResponse
    {
        $this->authorize('delete', $listing);

        $listing->load('images');
        foreach ($listing->images as $image) {
            $image->deleteFile();
        }

        $listing->delete();

        return redirect()->route('listings.mine')
            ->with('status', 'Annuncio eliminato.');
    }

    public function mine(Request $request): View
    {
        $user = $request->user();

        $listings = $user->listings()
            ->with(['category', 'images'])
            ->withCount(['favorites', 'conversations'])
            ->latest()
            ->paginate(8);

        $listingIds = $user->listings()->pluck('id');

        $stats = [
            'total' => $listingIds->count(),
            'active' => Listing::where('user_id', $user->id)->where('status', 'active')->count(),
            'views' => (int) Listing::where('user_id', $user->id)->sum('views_count'),
            'favorites' => Favorite::whereIn('listing_id', $listingIds)->count(),
        ];

        return view('listings.mine', compact('listings', 'stats'));
    }

    public function status(Request $request, Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);

        $validated = $request->validate([
            'status' => ['required', Rule::in(['active', 'reserved', 'sold'])],
        ]);

        $listing->status = $validated['status'];
        $listing->sold_at = $validated['status'] === 'sold' ? ($listing->sold_at ?? now()) : null;
        $listing->save();

        return back()->with('status', 'Stato dell\'annuncio aggiornato: '.$listing->status_label.'.');
    }

    public function feature(Listing $listing): RedirectResponse
    {
        $this->authorize('update', $listing);

        if ($listing->is_featured_now) {
            $listing->update(['is_featured' => false, 'featured_until' => null]);

            return back()->with('status', 'L\'annuncio non è più in vetrina.');
        }

        $listing->update([
            'is_featured' => true,
            'featured_until' => now()->addDays(7),
        ]);

        return back()->with('status', 'Annuncio in vetrina per 7 giorni. Comparirà in evidenza nella home e tra i primi risultati.');
    }

    public function destroyImage(Listing $listing, ListingImage $image): RedirectResponse
    {
        $this->authorize('update', $listing);

        abort_unless($image->listing_id === $listing->id, 404);

        if ($listing->images()->count() <= 1) {
            return back()->with('error', 'Devi lasciare almeno una foto nell\'annuncio. Caricane una nuova prima di rimuovere questa.');
        }

        $image->deleteFile();
        $image->delete();

        return back()->with('status', 'Foto rimossa.');
    }

    private function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'annuncio';
        $slug = $base;
        $counter = 2;

        while (Listing::where('slug', $slug)->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))->exists()) {
            $slug = $base.'-'.$counter;
            $counter++;
        }

        return $slug;
    }
}
