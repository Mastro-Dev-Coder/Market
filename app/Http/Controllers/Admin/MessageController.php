<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Conversation;
use App\Models\Message;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class MessageController extends Controller
{
    public function index(Request $request): View
    {
        $q = trim((string) $request->query('q', ''));

        $query = Conversation::query()
            ->with(['listing.images', 'buyer', 'seller', 'latestMessage'])
            ->withCount('messages');

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->whereHas('listing', fn ($listing) => $listing->where('title', 'like', "%{$q}%"))
                    ->orWhereHas('buyer', fn ($user) => $user->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                    ->orWhereHas('seller', fn ($user) => $user->where('name', 'like', "%{$q}%")->orWhere('email', 'like', "%{$q}%"))
                    ->orWhereHas('messages', fn ($message) => $message->where('body', 'like', "%{$q}%"));
            });
        }

        $conversations = $query->orderByDesc('last_message_at')->paginate(8)->withQueryString();
        $conversations->load(['messages.sender']);

        $stats = [
            'conversations' => Conversation::count(),
            'messages' => Message::count(),
            'unread' => Message::whereNull('read_at')->count(),
        ];

        return view('admin.messages.index', compact('conversations', 'q', 'stats'));
    }
}
