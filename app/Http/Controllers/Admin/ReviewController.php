<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Review;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $filter = trim((string) $request->query('filter', ''));

        $query = Review::query()->with(['reviewer', 'seller', 'listing']);

        if ($filter === 'hidden') {
            $query->where('is_visible', false);
        } elseif ($filter === 'visible') {
            $query->where('is_visible', true);
        }

        $reviews = $query->latest()->paginate(12)->withQueryString();

        $stats = [
            'total' => Review::count(),
            'visible' => Review::where('is_visible', true)->count(),
            'hidden' => Review::where('is_visible', false)->count(),
            'average' => round((float) Review::avg('rating'), 1),
        ];

        return view('admin.reviews.index', compact('reviews', 'filter', 'stats'));
    }

    public function toggleVisibility(Review $review): RedirectResponse
    {
        $review->update(['is_visible' => ! $review->is_visible]);

        return back()->with('status', $review->is_visible
            ? 'Recensione #'.$review->id.' nuovamente visibile.'
            : 'Recensione #'.$review->id.' nascosta dal profilo pubblico.');
    }

    public function destroy(Review $review): RedirectResponse
    {
        $id = $review->id;
        $review->delete();

        return back()->with('status', 'Recensione #'.$id.' eliminata definitivamente.');
    }
}
