<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Listing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ListingController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'status' => trim((string) $request->query('status', '')),
            'category' => trim((string) $request->query('category', '')),
            'featured' => (string) $request->query('featured', ''),
        ];

        $query = Listing::query()
            ->with(['user', 'category', 'images'])
            ->withCount([
                'favorites',
                'reports',
                'reports as open_reports_count' => fn ($sub) => $sub->where('status', 'open'),
            ]);

        if ($filters['q'] !== '') {
            $term = $filters['q'];
            $query->where(function ($sub) use ($term) {
                $sub->where('title', 'like', "%{$term}%")
                    ->orWhere('slug', 'like', "%{$term}%")
                    ->orWhereHas('user', fn ($user) => $user->where('name', 'like', "%{$term}%")->orWhere('email', 'like', "%{$term}%"))
                    ->orWhereHas('category', fn ($category) => $category->where('name', 'like', "%{$term}%"));
            });
        }

        if ($filters['status'] !== '' && array_key_exists($filters['status'], config('vicino.statuses'))) {
            $query->where('status', $filters['status']);
        }

        if ($filters['category'] !== '') {
            $query->whereHas('category', fn ($category) => $category->where('slug', $filters['category']));
        }

        if ($filters['featured'] === '1') {
            $query->featured();
        }

        $listings = $query->latest()->paginate(12)->withQueryString();

        $categories = Category::orderBy('sort_order')->get();
        $statusCounts = Listing::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('admin.listings.index', compact('listings', 'categories', 'filters', 'statusCounts'));
    }

    public function updateStatus(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', 'in:active,reserved,sold,suspended'],
        ]);

        $listing->status = $validated['status'];
        $listing->sold_at = $validated['status'] === 'sold' ? ($listing->sold_at ?? now()) : null;
        $listing->save();

        return back()->with('status', 'Annuncio "'.$listing->title.'" aggiornato: '.$listing->status_label.'.');
    }

    public function toggleFeatured(Listing $listing): RedirectResponse
    {
        if ($listing->is_featured_now) {
            $listing->update(['is_featured' => false, 'featured_until' => null]);

            return back()->with('status', 'Annuncio rimosso dalla vetrina.');
        }

        $listing->update(['is_featured' => true, 'featured_until' => now()->addDays(7)]);

        return back()->with('status', 'Annuncio messo in vetrina per 7 giorni.');
    }

    public function destroy(Listing $listing): RedirectResponse
    {
        $listing->load('images');
        foreach ($listing->images as $image) {
            $image->deleteFile();
        }

        $title = $listing->title;
        $listing->delete();

        return back()->with('status', 'Annuncio "'.$title.'" eliminato definitivamente.');
    }
}
