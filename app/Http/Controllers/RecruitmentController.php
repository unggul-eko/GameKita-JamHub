<?php

namespace App\Http\Controllers;

use App\Models\DevelopmentRole;
use App\Models\Recruitment;
use App\Models\RecruitmentApplication;
use App\Models\Team;
use App\Models\TeamMembership;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class RecruitmentController extends Controller
{
    public function index(Request $request): View
    {
        $recruitments = Recruitment::query()
            ->with(['team', 'developmentRole'])
            ->where('status', 'open')
            ->when($request->filled('search'), function ($query) use ($request): void {
                $search = $request->string('search')->trim()->toString();

                $query->where(function ($nestedQuery) use ($search): void {
                    $nestedQuery->where('description', 'like', '%'.$search.'%')
                        ->orWhereHas('team', fn ($teamQuery) => $teamQuery->where('name', 'like', '%'.$search.'%'))
                        ->orWhereHas('developmentRole', fn ($roleQuery) => $roleQuery->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('recruitments.index', [
            'recruitments' => $recruitments,
            'search' => $request->string('search')->toString(),
        ]);
    }

    public function create(Team $team): View
    {
        Gate::authorize('manage', $team);

        return view('recruitments.create', [
            'team' => $team,
            'roles' => DevelopmentRole::orderBy('name')->get(),
        ]);
    }

    public function store(Request $request, Team $team): RedirectResponse
    {
        Gate::authorize('manage', $team);

        $validated = $request->validate([
            'development_role_id' => ['required', 'integer', 'exists:development_roles,id'],
            'slot_count' => ['required', 'integer', 'min:1', 'max:20'],
            'description' => ['nullable', 'string', 'max:2000'],
            'deadline' => ['nullable', 'date', 'after:now'],
        ]);

        $recruitment = $team->recruitments()->create($validated);

        return redirect()->route('recruitments.show', $recruitment)->with('success', 'Lowongan recruitment berhasil dibuat.');
    }

    public function show(Recruitment $recruitment): View
    {
        $recruitment->load([
            'team.captain',
            'developmentRole',
            'applications.user.skills',
        ]);

        return view('recruitments.show', ['recruitment' => $recruitment]);
    }

    public function apply(Request $request, Recruitment $recruitment): RedirectResponse
    {
        $validated = $request->validate([
            'message' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            DB::transaction(function () use ($request, $recruitment, $validated): void {
                $lockedRecruitment = Recruitment::query()
                    ->whereKey($recruitment->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedRecruitment->status !== 'open') {
                    throw new \RuntimeException('Lowongan sudah ditutup atau penuh.');
                }

                if ($lockedRecruitment->deadline && $lockedRecruitment->deadline->isPast()) {
                    throw new \RuntimeException('Deadline lowongan sudah lewat.');
                }

                $acceptedCount = RecruitmentApplication::query()
                    ->where('recruitment_id', $lockedRecruitment->id)
                    ->where('status', 'accepted')
                    ->count();

                if ($acceptedCount >= $lockedRecruitment->slot_count) {
                    throw new \RuntimeException('Lowongan sudah penuh.');
                }

                $activeApplication = RecruitmentApplication::query()
                    ->where('recruitment_id', $lockedRecruitment->id)
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'pending')
                    ->exists();

                if ($activeApplication) {
                    throw new \RuntimeException('Anda sudah memiliki lamaran pending untuk lowongan ini.');
                }

                $existingMembership = TeamMembership::query()
                    ->where('team_id', $lockedRecruitment->team_id)
                    ->where('user_id', $request->user()->id)
                    ->where('status', 'active')
                    ->exists();

                if ($existingMembership) {
                    throw new \RuntimeException('Anda sudah menjadi anggota tim ini.');
                }

                $lockedRecruitment->applications()->create([
                    'user_id' => $request->user()->id,
                    'message' => $validated['message'] ?? null,
                    'status' => 'pending',
                ]);
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['recruitment' => $exception->getMessage()]);
        }

        return back()->with('success', 'Lamaran berhasil dikirim dan menunggu persetujuan ketua tim.');
    }

    public function accept(Request $request, RecruitmentApplication $application): RedirectResponse
    {
        Gate::authorize('manage', $application->recruitment->team);

        try {
            DB::transaction(function () use ($application): void {
                $recruitment = Recruitment::query()
                    ->whereKey($application->recruitment_id)
                    ->lockForUpdate()
                    ->firstOrFail();

                $lockedApplication = RecruitmentApplication::query()
                    ->whereKey($application->id)
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($lockedApplication->status !== 'pending') {
                    throw new \RuntimeException('Lamaran sudah tidak berstatus pending.');
                }

                if ($recruitment->status !== 'open') {
                    throw new \RuntimeException('Lowongan sudah ditutup.');
                }

                $acceptedCount = RecruitmentApplication::query()
                    ->where('recruitment_id', $recruitment->id)
                    ->where('status', 'accepted')
                    ->count();

                if ($acceptedCount >= $recruitment->slot_count) {
                    throw new \RuntimeException('Slot lowongan sudah penuh.');
                }

                $membership = TeamMembership::query()
                    ->where('team_id', $recruitment->team_id)
                    ->where('user_id', $lockedApplication->user_id)
                    ->first();

                if ($membership) {
                    $membership->update([
                        'development_role_id' => $recruitment->development_role_id,
                        'status' => 'active',
                    ]);
                } else {
                    TeamMembership::create([
                        'team_id' => $recruitment->team_id,
                        'user_id' => $lockedApplication->user_id,
                        'development_role_id' => $recruitment->development_role_id,
                        'status' => 'active',
                    ]);
                }

                $lockedApplication->update(['status' => 'accepted']);

                if (($acceptedCount + 1) >= $recruitment->slot_count) {
                    $recruitment->update(['status' => 'closed']);
                }
            });
        } catch (\RuntimeException $exception) {
            return back()->withErrors(['application' => $exception->getMessage()]);
        }

        return back()->with('success', 'Lamaran diterima dan anggota ditambahkan ke tim.');
    }

    public function reject(Request $request, RecruitmentApplication $application): RedirectResponse
    {
        Gate::authorize('manage', $application->recruitment->team);

        if ($application->status !== 'pending') {
            return back()->withErrors(['application' => 'Lamaran sudah diproses.']);
        }

        $application->update(['status' => 'rejected']);

        return back()->with('success', 'Lamaran ditolak. Member dapat mengirim lamaran baru jika lowongan masih terbuka.');
    }
}
