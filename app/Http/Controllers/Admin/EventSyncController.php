<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventSource;
use App\Models\EventSyncLog;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EventSyncController extends Controller
{
    public function index(): View
    {
        return view('admin.event-sync.index', [
            'sources' => EventSource::latest()->paginate(20),
            'logs' => EventSyncLog::with('eventSource')->latest('started_at')->limit(30)->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'base_url' => ['required', 'url', 'max:2048'],
            'active' => ['nullable', 'boolean'],
        ]);

        EventSource::create([
            'name' => $validated['name'],
            'base_url' => $validated['base_url'],
            'connector_type' => 'json_api',
            'active' => $request->boolean('active'),
        ]);

        return back()->with('success', 'Sumber event eksternal ditambahkan.');
    }

    public function toggle(EventSource $source): RedirectResponse
    {
        $source->update(['active' => ! $source->active]);

        return back()->with('success', 'Status sumber eksternal diperbarui.');
    }

    public function suggestions(): View
    {
        return view('admin.event-sync.suggestions', [
            'suggestions' => DB::table('opportunity_suggestions')
                ->join('users', 'users.id', '=', 'opportunity_suggestions.suggested_by')
                ->latest('opportunity_suggestions.created_at')
                ->paginate(20, ['opportunity_suggestions.*', 'users.name as suggested_name']),
        ]);
    }

    public function reviewSuggestion(Request $request, int $suggestion): RedirectResponse
    {
        $validated = $request->validate([
            'decision' => ['required', 'in:approved,rejected'],
        ]);

        DB::table('opportunity_suggestions')->where('id', $suggestion)->update([
            'status' => $validated['decision'],
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Saran lomba telah ditinjau.');
    }

    public function sync(): RedirectResponse
    {
        Artisan::call('opportunities:sync-external', ['--trigger' => 'manual']);

        return back()->with('success', 'Sinkronisasi manual selesai dijalankan. Periksa hasil dan error pada riwayat sinkronisasi.');
    }
}
