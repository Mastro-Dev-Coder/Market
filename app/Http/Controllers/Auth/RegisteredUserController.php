<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rules\Password;

class RegisteredUserController extends Controller
{
    public function create(): View
    {
        return view('auth.register');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:60'],
            'email' => ['required', 'string', 'email', 'max:120', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)->letters()->numbers()],
            'terms' => ['accepted'],
        ], [
            'email.unique' => 'Esiste già un account con questa email. Prova ad accedere.',
            'password.confirmed' => 'Le due password non coincidono.',
            'terms.accepted' => 'Devi accettare i termini e l\'informativa privacy per registrarti.',
        ], [
            'name' => 'nome',
            'email' => 'email',
            'password' => 'password',
            'terms' => 'condizioni',
        ]);

        $coverKeys = array_keys(User::COVER_COLORS);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'cover_color' => $coverKeys[array_rand($coverKeys)],
            'last_seen_at' => now(),
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('status', 'Benvenuto su Vicino, '.$user->name.'! Personalizza il profilo e pubblica il tuo primo annuncio.');
    }
}
