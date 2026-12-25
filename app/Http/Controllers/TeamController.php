<?php

namespace App\Http\Controllers;

use App\Models\DevelopmentRole;
use App\Models\Recruitment;
use App\Models\Team;
use App\Models\TeamMembership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(Request $request): View
    {
        $teams = Team::withCount(['memberships' => fn ($query) => $query->where('status', 'active')])
            ->latest()
            ->paginate(12);

        return view('teams.index', ['teams' => $teams]);
    }

    public function create(): View
    {
        return view('teams.create', ['roles' => DevelopmentRole::orderBy('name')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'role_ids' => ['required', 'array', 'min:1'],
            'role_ids.*' => ['required', 'integer', 'distinct', 'exists:development_roles,id'],
            'slot_counts' => ['required', 'array'],
        ]);

        $roleRequirements = [];

        foreach ($validated['role_ids'] as $roleId) {
            $slotCount = (int) $request->input("slot_counts.$roleId", 0);

            if ($slotCount < 1 || $slotCount > 20) {
                return back()->withInput()->withErrors(["slot_counts.$roleId" => 'Jumlah slot harus antara 1 sampai 20.']);
            }

            $roleRequirements[] = ['development_role_id' => $roleId, 'slot_count' => $slotCount];
        }

        $team = DB::transaction(function () use ($request, $validated, $roleRequirements): Team {
            $team = Team::create([
                'captain_id' => $request->user()->id,
                'name' => $validated['name'],
                'description' => $validated['description'] ?? null,
            ]);

            TeamMembership::create([
                'team_id' => $team->id,
                'user_id' => $request->user()->id,
                'development_role_id' => null,
                'status' => 'active',
            ]);

            foreach ($roleRequirements as $roleRequirement) {
                Recruitment::create([
                    'team_id' => $team->id,
                    'development_role_id' => $roleRequirement['development_role_id'],
                    'slot_count' => $roleRequirement['slot_count'],
                    'description' => $validated['description'] ?? null,
                    'status' => 'open',
                ]);
            }

            return $team;
        });

        return redirect()->route('teams.show', $team)
            ->with('success', 'Tim berhasil dibuat beserta lowongan recruitment untuk setiap role.');
    }

    public function show(Team $team): View
    {
        $team->load(['captain', 'memberships.user', 'memberships.developmentRole', 'recruitments.developmentRole']);

        return view('teams.show', [
            'team' => $team,
            'roles' => DevelopmentRole::orderBy('name')->get(),
        ]);
    }

    public function edit(Team $team): View
    {
        Gate::authorize('manage', $team);

        return view('teams.edit', ['team' => $team]);
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        Gate::authorize('manage', $team);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
        ]);

        $team->update($validated);

        return redirect()->route('teams.show', $team)->with('success', 'Informasi tim diperbarui.');
    }

    public function transfer(Request $request, Team $team): RedirectResponse
    {
        Gate::authorize('manage', $team);

        $validated = $request->validate([
            'captain_id' => ['required', 'integer', 'exists:users,id'],
        ]);

        $membership = TeamMembership::query()
            ->where('team_id', $team->id)
            ->where('user_id', $validated['captain_id'])
            ->where('status', 'active')
            ->first();

        if (! $membership) {
            return back()->withErrors(['captain_id' => 'Pengguna harus menjadi anggota aktif tim.']);
        }

        DB::transaction(function () use ($team, $membership): void {
            $oldCaptainId = $team->captain_id;

            $team->update(['captain_id' => $membership->user_id]);

            DB::table('team_leadership_transfers')->insert([
                'team_id' => $team->id,
                'from_user_id' => $oldCaptainId,
                'to_user_id' => $membership->user_id,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        });

        return back()->with('success', 'Ketua tim berhasil dialihkan.');
    }

    public function updateRole(Request $request, Team $team, TeamMembership $membership): RedirectResponse
    {
        Gate::authorize('manage', $team);

        abort_unless($membership->team_id === $team->id, 404);

        $validated = $request->validate([
            'development_role_id' => ['nullable', 'integer', 'exists:development_roles,id'],
        ]);

        $membership->update(['development_role_id' => $validated['development_role_id'] ?? null]);

        return back()->with('success', 'Role anggota tim berhasil diperbarui.');
    }

    public function removeMember(Request $request, Team $team, TeamMembership $membership): RedirectResponse
    {
        Gate::authorize('manage', $team);

        abort_unless($membership->team_id === $team->id, 404);

        if ($membership->user_id === $team->captain_id) {
            return back()->withErrors(['member' => 'Ketua tim tidak dapat dihapus sendiri.']);
        }

        $membership->update(['status' => 'left']);

        return back()->with('success', 'Anggota telah dikeluarkan dari tim.');
    }
}
