<?php

namespace App\Http\Controllers;

use App\Models\Listing;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function store(Request $request, Listing $listing): RedirectResponse
    {
        if ($listing->user_id === $request->user()->id) {
            return back()->with('error', 'Non puoi segnalare un tuo annuncio.');
        }

        $validated = $request->validate([
            'reason' => ['required', 'string', Rule::in(array_keys(config('vicino.report_reasons')))],
            'details' => ['nullable', 'string', 'max:500'],
        ], [
            'reason.required' => 'Scegli il motivo della segnalazione.',
            'reason.in' => 'Scegli un motivo valido dall\'elenco.',
        ], [
            'reason' => 'motivo',
            'details' => 'dettagli',
        ]);

        $alreadyReported = $listing->reports()
            ->where('user_id', $request->user()->id)
            ->where('status', 'open')
            ->exists();

        if ($alreadyReported) {
            return back()->with('info', 'Hai già segnalato questo annuncio. Il nostro team lo sta verificando.');
        }

        $listing->reports()->create([
            'user_id' => $request->user()->id,
            'reason' => $validated['reason'],
            'details' => $validated['details'] ?? null,
            'status' => 'open',
        ]);

        return back()->with('status', 'Segnalazione inviata. Il nostro team la verificherà il prima possibile.');
    }
}
