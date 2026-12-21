<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Favorite;
use App\Models\Listing;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user();
        $listingIds = $user->listings()->pluck('id');

        $stats = [
            'active' => Listing::where('user_id', $user->id)->where('status', 'active')->count(),
            'total' => $listingIds->count(),
            'views' => (int) Listing::where('user_id', $user->id)->sum('views_count'),
            'favorites' => Favorite::whereIn('listing_id', $listingIds)->count(),
            'unread_messages' => $user->unreadMessagesCount(),
            'conversations' => Conversation::where('buyer_id', $user->id)->orWhere('seller_id', $user->id)->count(),
        ];

        $recentListings = $user->listings()
            ->with(['category', 'images'])
            ->withCount('favorites')
            ->latest()
            ->take(4)
            ->get();

        $recentConversations = Conversation::query()
            ->where(function ($query) use ($user) {
                $query->where('buyer_id', $user->id)->orWhere('seller_id', $user->id);
            })
            ->with(['listing.images', 'buyer', 'seller', 'latestMessage'])
            ->withCount([
                'messages as unread_count' => fn ($query) => $query->where('sender_id', '!=', $user->id)->whereNull('read_at'),
            ])
            ->orderByDesc('last_message_at')
            ->take(3)
            ->get();

        $recentReviews = $user->reviewsReceived()
            ->where('is_visible', true)
            ->with(['reviewer', 'listing'])
            ->latest()
            ->take(3)
            ->get();

        $user->loadAvg(['reviewsReceived as reviews_avg_rating' => fn ($query) => $query->where('is_visible', true)], 'rating');
        $user->loadCount(['reviewsReceived as reviews_count' => fn ($query) => $query->where('is_visible', true)]);

        $profileFields = [
            'Foto profilo' => filled($user->avatar),
            'Bio' => filled($user->bio),
            'Città' => filled($user->city),
            'Telefono' => filled($user->phone),
            'Colore di copertina' => filled($user->cover_color),
        ];
        $completedFields = collect($profileFields)->filter()->count();
        $profileCompletion = (int) round($completedFields / count($profileFields) * 100);

        return view('dashboard.index', compact(
            'stats',
            'recentListings',
            'recentConversations',
            'recentReviews',
            'profileFields',
            'profileCompletion',
        ));
    }
}
