<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

class EnsureAccountIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->is_blocked) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            if ($request->expectsJson()) {
                abort(403, 'Account sospeso.');
            }

            return redirect()->route('login')
                ->with('error', 'Il tuo account è stato sospeso. Scrivi a assistenza@vicino.it per maggiori informazioni.');
        }

        return $next($request);
    }
}
