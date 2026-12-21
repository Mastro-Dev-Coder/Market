<?php

namespace App\Http\Controllers;

use App\Models\Review;
use App\Models\User;
use App\Notifications\MarketplaceNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ReviewController extends Controller
{
    public function store(Request $request, User $user): RedirectResponse
    {
        $seller = $user;
        $reviewer = $request->user();

        if ($reviewer->id === $seller->id) {
            return back()->with('error', 'Non puoi lasciare una recensione a te stesso.');
        }

        if ($seller->is_blocked) {
            abort(404);
        }

        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'body' => ['required', 'string', 'min:10', 'max:800'],
            'listing_id' => ['nullable', 'integer', 'exists:listings,id'],
        ], [
            'rating.required' => 'Scegli una valutazione da 1 a 5 stelle.',
            'rating.between' => 'La valutazione deve essere tra 1 e 5 stelle.',
            'body.min' => 'Scrivi almeno 10 caratteri per raccontare la tua esperienza.',
        ], [
            'rating' => 'valutazione',
            'body' => 'recensione',
        ]);

        $listingId = null;
        if (! empty($validated['listing_id'])) {
            $listing = $seller->listings()->whereKey($validated['listing_id'])->first();
            $listingId = $listing?->id;
        }

        $review = Review::updateOrCreate(
            [
                'reviewer_id' => $reviewer->id,
                'seller_id' => $seller->id,
            ],
            [
                'listing_id' => $listingId,
                'rating' => $validated['rating'],
                'body' => $validated['body'],
                'is_visible' => true,
            ]
        );

        if (! $review->wasRecentlyCreated && $seller->notify_reviews) {
            $seller->notify(new MarketplaceNotification(
                title: 'Recensione aggiornata da '.$reviewer->name,
                body: Str::limit($validated['body'], 120),
                url: route('sellers.show', $seller, false).'#recensioni',
                icon: 'star',
            ));
        } elseif ($review->wasRecentlyCreated && $seller->notify_reviews) {
            $seller->notify(new MarketplaceNotification(
                title: 'Nuova recensione da '.$reviewer->name,
                body: Str::limit($validated['body'], 120),
                url: route('sellers.show', $seller, false).'#recensioni',
                icon: 'star',
            ));
        }

        return redirect()->to(route('sellers.show', $seller, false).'#recensioni')
            ->with('status', $review->wasRecentlyCreated ? 'Grazie! La tua recensione è stata pubblicata.' : 'La tua recensione è stata aggiornata.');
    }
}
