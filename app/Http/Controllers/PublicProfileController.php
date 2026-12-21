<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PublicProfileController extends Controller
{
    public function show(Request $request, User $user): View
    {
        $viewer = $request->user();
        $isOwner = $viewer && $viewer->id === $user->id;

        abort_if($user->is_blocked && ! $isOwner && ! ($viewer && $viewer->is_admin), 404);

        $user->loadCount([
            'listings as active_listings_count' => fn ($query) => $query->active(),
            'listings as sold_listings_count' => fn ($query) => $query->where('status', 'sold'),
            'reviewsReceived as reviews_count' => fn ($query) => $query->where('is_visible', true),
        ]);
        $user->loadAvg(['reviewsReceived as reviews_avg_rating' => fn ($query) => $query->where('is_visible', true)], 'rating');

        $listings = $user->listings()
            ->active()
            ->with(['category', 'images'])
            ->withCount('favorites')
            ->latest('published_at')
            ->paginate(6, ['*'], 'annunci_page');

        $reviews = $user->reviewsReceived()
            ->where('is_visible', true)
            ->with(['reviewer', 'listing'])
            ->latest()
            ->paginate(5, ['*'], 'recensioni_page');

        $myReview = null;
        if ($viewer && ! $isOwner) {
            $myReview = Review::where('reviewer_id', $viewer->id)->where('seller_id', $user->id)->first();
        }

        return view('sellers.show', compact('user', 'listings', 'reviews', 'myReview', 'isOwner'));
    }
}
