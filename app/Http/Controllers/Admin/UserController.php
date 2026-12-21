<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserController extends Controller
{
    public function index(Request $request): View
    {
        $filters = [
            'q' => trim((string) $request->query('q', '')),
            'role' => trim((string) $request->query('role', '')),
            'status' => trim((string) $request->query('status', '')),
        ];

        $query = User::query()->withCount([
            'listings',
            'reviewsReceived as reviews_count',
            'favorites',
        ]);

        if ($filters['q'] !== '') {
            $term = $filters['q'];
            $query->where(function ($sub) use ($term) {
                $sub->where('name', 'like', "%{$term}%")
                    ->orWhere('email', 'like', "%{$term}%")
                    ->orWhere('city', 'like', "%{$term}%");
            });
        }

        if ($filters['role'] === 'admin') {
            $query->where('is_admin', true);
        } elseif ($filters['role'] === 'user') {
            $query->where('is_admin', false);
        }

        if ($filters['status'] === 'blocked') {
            $query->where('is_blocked', true);
        } elseif ($filters['status'] === 'active') {
            $query->where('is_blocked', false);
        }

        $users = $query->latest()->paginate(10)->withQueryString();

        return view('admin.users.index', compact('users', 'filters'));
    }

    public function toggleAdmin(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Non puoi modificare il tuo stesso ruolo di amministratore.');
        }

        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->with('error', 'Deve rimanere almeno un amministratore.');
        }

        $user->update(['is_admin' => ! $user->is_admin]);

        return back()->with('status', $user->is_admin
            ? $user->name.' ora è un amministratore.'
            : $user->name.' non è più un amministratore.');
    }

    public function toggleBlock(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Non puoi bloccare il tuo stesso account.');
        }

        $user->update(['is_blocked' => ! $user->is_blocked]);

        return back()->with('status', $user->is_blocked
            ? $user->name.' è stato bloccato. Non potrà più accedere né ricevere messaggi.'
            : $user->name.' è stato sbloccato.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Non puoi eliminare il tuo stesso account dall\'area admin.');
        }

        if ($user->is_admin && User::where('is_admin', true)->count() <= 1) {
            return back()->with('error', 'Deve rimanere almeno un amministratore.');
        }

        $user->load('listings.images');
        foreach ($user->listings as $listing) {
            foreach ($listing->images as $image) {
                $image->deleteFile();
            }
        }

        $name = $user->name;
        $user->delete();

        return back()->with('status', 'Utente "'.$name.'" e tutti i suoi contenuti sono stati eliminati.');
    }
}
