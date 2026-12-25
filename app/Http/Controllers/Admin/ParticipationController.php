<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\OpportunityParticipation;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ParticipationController extends Controller
{
    public function index(): View
    {
        $participations = OpportunityParticipation::query()
            ->with(['opportunity', 'user', 'team'])
            ->latest()
            ->paginate(20);

        return view('admin.participations.index', ['participations' => $participations]);
    }

    public function approve(Request $request, OpportunityParticipation $participation): RedirectResponse
    {
        $participation->update([
            'status' => 'approved',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        if ($participation->team_id) {
            \DB::table('opportunity_teams')
                ->where('opportunity_id', $participation->opportunity_id)
                ->where('team_id', $participation->team_id)
                ->update(['status' => 'approved', 'updated_at' => now()]);
        }

        return back()->with('success', 'Pendaftaran partisipasi disetujui.');
    }

    public function reject(Request $request, OpportunityParticipation $participation): RedirectResponse
    {
        $participation->update([
            'status' => 'rejected',
            'reviewed_by' => $request->user()->id,
            'reviewed_at' => now(),
        ]);

        if ($participation->team_id) {
            \DB::table('opportunity_teams')
                ->where('opportunity_id', $participation->opportunity_id)
                ->where('team_id', $participation->team_id)
                ->update(['status' => 'rejected', 'updated_at' => now()]);
        }

        return back()->with('success', 'Pendaftaran partisipasi ditolak.');
    }
}
