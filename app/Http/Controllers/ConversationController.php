<?php

namespace App\Http\Controllers;

use App\Models\Conversation;
use App\Models\Listing;
use App\Notifications\MarketplaceNotification;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ConversationController extends Controller
{
    public function index(Request $request): View
    {
        $userId = $request->user()->id;

        $conversations = Conversation::query()
            ->where(function ($query) use ($userId) {
                $query->where('buyer_id', $userId)->orWhere('seller_id', $userId);
            })
            ->with(['listing.images', 'buyer', 'seller', 'latestMessage'])
            ->withCount([
                'messages as unread_count' => fn ($query) => $query->where('sender_id', '!=', $userId)->whereNull('read_at'),
            ])
            ->orderByDesc('last_message_at')
            ->paginate(10);

        return view('conversations.index', compact('conversations'));
    }

    public function show(Request $request, Conversation $conversation): View
    {
        $this->authorize('view', $conversation);

        $userId = $request->user()->id;

        $conversation->load(['listing.images', 'listing.category', 'buyer', 'seller']);
        $messages = $conversation->messages()->with('sender')->get();

        $conversation->messages()
            ->where('sender_id', '!=', $userId)
            ->whereNull('read_at')
            ->update(['read_at' => now()]);

        $other = $conversation->otherParticipant($userId);

        return view('conversations.show', compact('conversation', 'messages', 'other'));
    }

    public function start(Request $request, Listing $listing): RedirectResponse
    {
        $validated = $request->validate([
            'body' => ['required', 'string', 'min:2', 'max:2000'],
        ], [], ['body' => 'messaggio']);

        $buyer = $request->user();

        if ($listing->user_id === $buyer->id) {
            return back()->with('error', 'Non puoi inviare un messaggio a te stesso.');
        }

        if (! in_array($listing->status, ['active', 'reserved'], true)) {
            return back()->with('error', 'Questo annuncio non è più disponibile. Puoi scrivere al venditore solo per annunci attivi o riservati.');
        }

        $conversation = Conversation::firstOrCreate(
            [
                'listing_id' => $listing->id,
                'buyer_id' => $buyer->id,
                'seller_id' => $listing->user_id,
            ],
            ['last_message_at' => now()]
        );

        $conversation->messages()->create([
            'sender_id' => $buyer->id,
            'body' => $validated['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        $seller = $listing->user;
        if ($seller && $seller->notify_messages) {
            $seller->notify(new MarketplaceNotification(
                title: 'Nuovo messaggio da '.$buyer->name,
                body: Str::limit($validated['body'], 120),
                url: route('conversations.show', $conversation, false),
                icon: 'message',
            ));
        }

        return redirect()->route('conversations.show', $conversation)
            ->with('status', 'Messaggio inviato. Continua la conversazione qui.');
    }

    public function reply(Request $request, Conversation $conversation): RedirectResponse
    {
        $this->authorize('view', $conversation);

        $validated = $request->validate([
            'body' => ['required', 'string', 'min:1', 'max:2000'],
        ], [], ['body' => 'messaggio']);

        $sender = $request->user();
        $other = $conversation->otherParticipant($sender->id);

        $conversation->messages()->create([
            'sender_id' => $sender->id,
            'body' => $validated['body'],
        ]);

        $conversation->update(['last_message_at' => now()]);

        if ($other && $other->notify_messages) {
            $other->notify(new MarketplaceNotification(
                title: 'Nuovo messaggio da '.$sender->name,
                body: Str::limit($validated['body'], 120),
                url: route('conversations.show', $conversation, false),
                icon: 'message',
            ));
        }

        return redirect()->to(route('conversations.show', $conversation, false).'#ultimo');
    }
}
