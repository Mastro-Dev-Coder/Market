<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class ProfileController extends Controller
{
    public function edit(Request $request): View
    {
        $user = $request->user();
        $user->loadAvg(['reviewsReceived as reviews_avg_rating' => fn ($query) => $query->where('is_visible', true)], 'rating');
        $user->loadCount([
            'reviewsReceived as reviews_count' => fn ($query) => $query->where('is_visible', true),
            'listings as active_listings_count' => fn ($query) => $query->where('status', 'active'),
        ]);

        return view('profile.edit', [
            'user' => $user,
            'regions' => config('locations.regions'),
            'coverColors' => User::COVER_COLORS,
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $user = $request->user();
        $cities = array_merge(...array_values(config('locations.regions')));

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'email', 'max:120', Rule::unique('users', 'email')->ignore($user->id)],
            'phone' => ['nullable', 'string', 'max:30', 'regex:/^[0-9 +().\-]{6,30}$/'],
            'region' => ['nullable', 'string', Rule::in(array_keys(config('locations.regions')))],
            'city' => ['nullable', 'string', 'max:80', Rule::in($cities)],
            'bio' => ['nullable', 'string', 'max:600'],
            'avatar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'cover_color' => ['required', 'string', Rule::in(array_keys(User::COVER_COLORS))],
            'show_phone' => ['nullable', 'boolean'],
            'notify_messages' => ['nullable', 'boolean'],
            'notify_reviews' => ['nullable', 'boolean'],
        ], [
            'avatar.max' => 'La foto profilo può pesare al massimo 2 MB.',
            'avatar.image' => 'La foto profilo deve essere un\'immagine.',
            'bio.max' => 'La bio può avere al massimo 600 caratteri.',
        ], [
            'name' => 'nome',
            'phone' => 'telefono',
            'region' => 'regione',
            'city' => 'città',
            'bio' => 'bio',
            'avatar' => 'foto profilo',
            'cover_color' => 'colore di copertina',
        ]);

        $avatarPath = $user->avatar;

        if ($request->hasFile('avatar')) {
            $newPath = $request->file('avatar')->store('avatars', 'public');

            if ($avatarPath && ! Str::startsWith($avatarPath, ['http', 'images/'])) {
                Storage::disk('public')->delete($avatarPath);
            }

            $avatarPath = $newPath;
        }

        $user->fill([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'] ?? null,
            'region' => $validated['region'] ?? null,
            'city' => $validated['city'] ?? null,
            'bio' => $validated['bio'] ?? null,
            'avatar' => $avatarPath,
            'cover_color' => $validated['cover_color'],
            'show_phone' => $request->boolean('show_phone'),
            'notify_messages' => $request->boolean('notify_messages'),
            'notify_reviews' => $request->boolean('notify_reviews'),
        ]);

        $user->save();

        return redirect()->route('profile.edit')
            ->with('status', 'Profilo aggiornato. Le modifiche sono già visibili nel tuo profilo pubblico.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
        ], [
            'current_password.current_password' => 'La password attuale non è corretta.',
            'password.confirmed' => 'Le due password non coincidono.',
        ], [
            'current_password' => 'password attuale',
            'password' => 'nuova password',
        ]);

        $request->user()->update([
            'password' => $validated['password'],
        ]);

        return redirect()->route('profile.edit')
            ->with('status', 'Password aggiornata correttamente.');
    }
}
