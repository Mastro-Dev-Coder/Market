<?php

namespace App\Http\Controllers;

use App\Models\Favorite;
use App\Models\Listing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class FavoriteController extends Controller
{
    public function index(Request $request): View
    {
        $favorites = Favorite::query()
            ->where('user_id', $request->user()->id)
            ->whereHas('listing')
            ->with(['listing.category', 'listing.images'])
            ->latest()
            ->paginate(12);

        return view('favorites.index', compact('favorites'));
    }

    public function toggle(Request $request, Listing $listing): JsonResponse|RedirectResponse
    {
        abort_if($listing->status === 'suspended', 404);

        $user = $request->user();
        $favorite = Favorite::where('user_id', $user->id)->where('listing_id', $listing->id)->first();

        if ($favorite) {
            $favorite->delete();
            $favorited = false;
            $message = 'Annuncio rimosso dai preferiti.';
        } else {
            Favorite::create([
                'user_id' => $user->id,
                'listing_id' => $listing->id,
            ]);
            $favorited = true;
            $message = 'Annuncio salvato nei preferiti.';
        }

        $count = Favorite::where('listing_id', $listing->id)->count();

        if ($request->expectsJson()) {
            return response()->json([
                'favorited' => $favorited,
                'count' => $count,
                'message' => $message,
            ]);
        }

        return back()->with('status', $message);
    }
}
