<?php

namespace App\Http\Controllers;

use App\Models\Opportunity;
use App\Models\OpportunityParticipation;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class OpportunityController extends Controller
{
    public function index(Request $request): View
    {
        $opportunities = Opportunity::query()
            ->where('status', 'published')
            ->where('verified', true)
            ->when($request->filled('category'), fn ($query) => $query->where('category', $request->string('category')->toString()))
            ->when($request->filled('source_type'), fn ($query) => $query->where('source_type', $request->string('source_type')->toString()))
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();
                $query->where(function ($nested) use ($search): void {
                    $nested->where('title', 'like', '%'.$search.'%')
                        ->orWhere('organizer', 'like', '%'.$search.'%')
                        ->orWhere('description', 'like', '%'.$search.'%');
                });
            })
            ->latest('published_at')
            ->paginate(12)
            ->withQueryString();

        return view('opportunities.index', [
            'opportunities' => $opportunities,
            'search' => $request->string('search')->toString(),
            'category' => $request->string('category')->toString(),
            'sourceType' => $request->string('source_type')->toString(),
        ]);
    }

    public function show(Opportunity $opportunity): View
    {
        abort_unless($opportunity->isPublished(), 404);

        $opportunity->load(['teams.memberships.user']);

        return view('opportunities.show', ['opportunity' => $opportunity]);
    }

    public function registerTeam(Request $request, Opportunity $opportunity): RedirectResponse
    {
        abort_unless($opportunity->isPublished(), 404);

        if (! in_array($opportunity->participation_mode, ['team', 'both'], true)) {
            return back()->withErrors(['team' => 'Lomba ini tidak menerima pendaftaran tim.']);
        }

        $validated = $request->validate([
            'team_id' => ['required', 'integer', 'exists:teams,id'],
        ]);

        $team = Team::findOrFail($validated['team_id']);

        if ($team->captain_id !== $request->user()->id) {
            abort(403, 'Hanya ketua tim yang dapat mendaftarkan tim ke lomba.');
        }

        $teamOwnsOpportunity = DB::table('opportunity_participations')
            ->where('opportunity_id', $opportunity->id)
            ->where('team_id', $team->id)
            ->whereIn('status', ['pending', 'approved', 'self_reported'])
            ->exists();

        if ($teamOwnsOpportunity) {
            return back()->withErrors(['team' => 'Tim sudah terdaftar pada lomba ini.']);
        }

        $selectedMemberIds = $team->memberships()
            ->where('status', 'active')
            ->pluck('user_id');

        $memberOnAnotherTeam = DB::table('opportunity_participations')
            ->join('team_memberships', 'team_memberships.team_id', '=', 'opportunity_participations.team_id')
            ->where('opportunity_participations.opportunity_id', $opportunity->id)
            ->where('opportunity_participations.team_id', '!=', $team->id)
            ->whereIn('opportunity_participations.status', ['pending', 'approved', 'self_reported'])
            ->where('team_memberships.status', 'active')
            ->whereIn('team_memberships.user_id', $selectedMemberIds)
            ->exists();

        if ($memberOnAnotherTeam) {
            return back()->withErrors(['team' => 'Satu atau lebih anggota sudah tercatat pada tim lain untuk lomba ini.']);
        }

        DB::transaction(function () use ($opportunity, $team, $request): void {
            OpportunityParticipation::create([
                'opportunity_id' => $opportunity->id,
                'user_id' => $request->user()->id,
                'team_id' => $team->id,
                'participant_type' => 'team',
                'status' => $opportunity->source_type === 'external' ? 'self_reported' : 'pending',
                'note' => $opportunity->source_type === 'external'
                    ? 'Eksternal: pendaftaran dilakukan di platform penyelenggara.'
                    : 'Menunggu persetujuan Admin/panitia.',
            ]);

            DB::table('opportunity_teams')->updateOrInsert(
                ['opportunity_id' => $opportunity->id, 'team_id' => $team->id],
                [
                    'status' => $opportunity->source_type === 'external' ? 'approved' : 'pending',
                    'registered_by' => $request->user()->id,
                    'updated_at' => now(),
                    'created_at' => now(),
                ]
            );
        });

        if ($opportunity->source_type === 'external' && $opportunity->registration_url) {
            return redirect()->away($opportunity->registration_url);
        }

        return back()->with('success', 'Tim berhasil didaftarkan dan menunggu persetujuan.');
    }

    public function registerIndividual(Request $request, Opportunity $opportunity): RedirectResponse
    {
        abort_unless($opportunity->isPublished(), 404);

        if (! in_array($opportunity->participation_mode, ['individual', 'both'], true)) {
            return back()->withErrors(['participation' => 'Lomba ini tidak menerima pendaftaran individu.']);
        }

        $existing = OpportunityParticipation::query()
            ->where('opportunity_id', $opportunity->id)
            ->where('user_id', $request->user()->id)
            ->whereIn('status', ['pending', 'approved', 'self_reported'])
            ->exists();

        if ($existing) {
            return back()->withErrors(['participation' => 'Anda sudah terdaftar pada lomba ini.']);
        }

        OpportunityParticipation::create([
            'opportunity_id' => $opportunity->id,
            'user_id' => $request->user()->id,
            'team_id' => null,
            'participant_type' => 'individual',
            'status' => $opportunity->source_type === 'external' ? 'self_reported' : 'pending',
            'note' => $opportunity->source_type === 'external'
                ? 'Pendaftaran eksternal dilakukan di platform penyelenggara.'
                : 'Menunggu persetujuan Admin/panitia.',
        ]);

        if ($opportunity->source_type === 'external' && $opportunity->registration_url) {
            return redirect()->away($opportunity->registration_url);
        }

        return back()->with('success', 'Pendaftaran individu berhasil dikirim.');
    }

    public function toggleBookmark(Request $request, Opportunity $opportunity): RedirectResponse
    {
        abort_unless($opportunity->isPublished(), 404);

        $existing = DB::table('opportunity_bookmarks')
            ->where('user_id', $request->user()->id)
            ->where('opportunity_id', $opportunity->id)
            ->exists();

        if ($existing) {
            DB::table('opportunity_bookmarks')
                ->where('user_id', $request->user()->id)
                ->where('opportunity_id', $opportunity->id)
                ->delete();

            return back()->with('success', 'Bookmark lomba dihapus.');
        }

        DB::table('opportunity_bookmarks')->insert([
            'user_id' => $request->user()->id,
            'opportunity_id' => $opportunity->id,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Lomba berhasil ditambahkan ke bookmark.');
    }

    public function suggest(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'url' => ['required', 'url', 'max:2048'],
            'note' => ['nullable', 'string', 'max:2000'],
        ]);

        DB::table('opportunity_suggestions')->insert([
            'suggested_by' => $request->user()->id,
            'title' => $validated['title'],
            'url' => $validated['url'],
            'note' => $validated['note'] ?? null,
            'status' => 'pending',
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        return back()->with('success', 'Saran lomba dikirim untuk ditinjau Admin.');
    }
}
