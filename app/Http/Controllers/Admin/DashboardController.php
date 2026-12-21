<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Listing;
use App\Models\Message;
use App\Models\Report;
use App\Models\Review;
use App\Models\User;
use Illuminate\Contracts\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $months = collect(range(5, 0))->map(fn ($i) => now()->subMonthsNoOverflow($i)->startOfMonth());
        $start = $months->first();

        $usersByMonth = User::where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn ($user) => $user->created_at->format('Y-m'))
            ->map->count();

        $listingsByMonth = Listing::where('created_at', '>=', $start)
            ->get(['created_at'])
            ->groupBy(fn ($listing) => $listing->created_at->format('Y-m'))
            ->map->count();

        $chart = $months->map(fn ($month) => [
            'label' => ucfirst($month->translatedFormat('M')),
            'full' => ucfirst($month->translatedFormat('F Y')),
            'users' => $usersByMonth[$month->format('Y-m')] ?? 0,
            'listings' => $listingsByMonth[$month->format('Y-m')] ?? 0,
        ]);

        $chartMax = max(1, (int) $chart->max(fn ($row) => max($row['users'], $row['listings'])));

        $stats = [
            'users' => User::count(),
            'admins' => User::where('is_admin', true)->count(),
            'blocked_users' => User::where('is_blocked', true)->count(),
            'listings' => Listing::count(),
            'active_listings' => Listing::where('status', 'active')->count(),
            'reserved_listings' => Listing::where('status', 'reserved')->count(),
            'sold_listings' => Listing::where('status', 'sold')->count(),
            'suspended_listings' => Listing::where('status', 'suspended')->count(),
            'featured_listings' => Listing::featured()->count(),
            'views' => (int) Listing::sum('views_count'),
            'favorites' => Favorite::count(),
            'conversations' => Conversation::count(),
            'messages' => Message::count(),
            'reviews' => Review::count(),
            'open_reports' => Report::where('status', 'open')->count(),
            'reports' => Report::count(),
            'categories' => Category::count(),
        ];

        $categoryStats = Category::query()
            ->withCount(['listings', 'listings as active_listings_count' => fn ($query) => $query->active()])
            ->orderByDesc('listings_count')
            ->get();
        $categoryMax = max(1, (int) $categoryStats->max('listings_count'));

        $recentUsers = User::withCount('listings')->latest()->take(5)->get();
        $recentListings = Listing::with(['user', 'category', 'images'])->latest()->take(6)->get();
        $openReports = Report::where('status', 'open')->with(['listing', 'user'])->latest()->take(5)->get();

        return view('admin.dashboard', compact(
            'chart',
            'chartMax',
            'stats',
            'categoryStats',
            'categoryMax',
            'recentUsers',
            'recentListings',
            'openReports',
        ));
    }
}
