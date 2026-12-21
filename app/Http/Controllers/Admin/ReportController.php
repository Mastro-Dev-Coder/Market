<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Report;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ReportController extends Controller
{
    public function index(Request $request): View
    {
        $status = trim((string) $request->query('status', ''));

        $query = Report::query()->with(['listing.images', 'listing.user', 'user']);

        if ($status !== '' && array_key_exists($status, config('vicino.report_statuses'))) {
            $query->where('status', $status);
        }

        $reports = $query->latest()->paginate(10)->withQueryString();

        $statusCounts = Report::query()
            ->selectRaw('status, count(*) as aggregate')
            ->groupBy('status')
            ->pluck('aggregate', 'status');

        return view('admin.reports.index', compact('reports', 'status', 'statusCounts'));
    }

    public function update(Request $request, Report $report): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(array_keys(config('vicino.report_statuses')))],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ], [], [
            'status' => 'stato',
            'admin_note' => 'nota interna',
        ]);

        $report->update([
            'status' => $validated['status'],
            'admin_note' => $validated['admin_note'] ?? null,
            'resolved_at' => $validated['status'] === 'open' ? null : now(),
        ]);

        return back()->with('status', 'Segnalazione #'.$report->id.' aggiornata: '.$report->status_label.'.');
    }

    public function destroy(Report $report): RedirectResponse
    {
        $id = $report->id;
        $report->delete();

        return back()->with('status', 'Segnalazione #'.$id.' eliminata.');
    }
}
