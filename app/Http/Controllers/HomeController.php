<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Listing;
use App\Models\User;
use Illuminate\Contracts\View\View;

class HomeController extends Controller
{
    public function index(): View
    {
        $categories = Category::query()
            ->where('is_active', true)
            ->withCount(['listings as active_listings_count' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->get();

        $featured = Listing::query()
            ->active()
            ->featured()
            ->with(['category', 'images', 'user'])
            ->withCount('favorites')
            ->latest('published_at')
            ->take(4)
            ->get();

        $recent = Listing::query()
            ->active()
            ->with(['category', 'images', 'user'])
            ->withCount('favorites')
            ->latest('published_at')
            ->take(8)
            ->get();

        $heroListings = $featured->take(3);
        if ($heroListings->count() < 3) {
            $heroListings = $heroListings->concat($recent)->unique('id')->take(3);
        }

        $stats = [
            'active_listings' => Listing::active()->count(),
            'sellers' => User::where('is_blocked', false)->count(),
            'categories' => Category::where('is_active', true)->count(),
            'cities' => Listing::active()->distinct()->count('city'),
        ];

        return view('home', compact('categories', 'featured', 'recent', 'heroListings', 'stats'));
    }
}
