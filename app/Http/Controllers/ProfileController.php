<?php

namespace App\Http\Controllers;

use App\Models\OpportunityParticipation;
use App\Models\Skill;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function dashboard(Request $request): View
    {
        $user = $request->user()->load([
            'skills',
            'teamMemberships.team',
            'recruitmentApplications.recruitment.team',
        ]);

        $participations = OpportunityParticipation::query()
            ->with(['opportunity', 'team'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();

        $bookmarks = DB::table('opportunity_bookmarks')
            ->join('opportunities', 'opportunities.id', '=', 'opportunity_bookmarks.opportunity_id')
            ->where('opportunity_bookmarks.user_id', $user->id)
            ->where('opportunities.status', 'published')
            ->latest('opportunity_bookmarks.created_at')
            ->limit(6)
            ->get(['opportunities.id', 'opportunities.title', 'opportunities.slug']);

        return view('dashboard', compact('user', 'participations', 'bookmarks'));
    }

    public function edit(Request $request): View
    {
        $user = $request->user()->load('skills');

        return view('profile.edit', [
            'user' => $user,
            'skills' => Skill::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'display_name' => ['required', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:1000'],
            'skills' => ['array'],
            'skills.*' => ['integer', 'exists:skills,id'],
        ]);

        $request->user()->update([
            'display_name' => $validated['display_name'],
            'bio' => $validated['bio'] ?? null,
        ]);

        $request->user()->skills()->sync($validated['skills'] ?? []);

        return back()->with('success', 'Profile berhasil diperbarui.');
    }
}
