<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Opportunity;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class OpportunityController extends Controller
{
    public function index(): View
    {
        $opportunities = Opportunity::with('creator')->latest()->paginate(20);

        return view('admin.opportunities.index', ['opportunities' => $opportunities]);
    }

    public function create(): View
    {
        return view('admin.opportunities.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateOpportunity($request);
        $validated['created_by'] = $request->user()->id;
        $validated['slug'] = Str::slug($validated['title']).'-'.Str::lower(Str::random(6));
        $validated['verified'] = $request->boolean('verified');

        if ($request->boolean('publish')) {
            $validated['status'] = 'published';
            $validated['published_at'] = now();
            $validated['verified'] = true;
        } else {
            $validated['status'] = $validated['source_type'] === 'external' ? 'pending_verification' : 'draft';
        }

        if ($request->hasFile('poster_image')) {
            $validated['poster_image'] = $request->file('poster_image')->store('opportunity-posters', 'public');
        } else {
            unset($validated['poster_image']);
        }

        $opportunity = Opportunity::create($validated);

        return redirect()->route('admin.opportunities.edit', $opportunity)
            ->with('success', 'Informasi lomba berhasil disimpan.');
    }

    public function edit(Opportunity $opportunity): View
    {
        return view('admin.opportunities.edit', ['opportunity' => $opportunity]);
    }

    public function update(Request $request, Opportunity $opportunity): RedirectResponse
    {
        $validated = $this->validateOpportunity($request);
        $validated['slug'] = Str::slug($validated['title']);
        $validated['verified'] = $request->boolean('verified');

        if ($request->boolean('publish')) {
            $validated['status'] = 'published';
            $validated['published_at'] = now();
            $validated['verified'] = true;
        }

        if ($request->hasFile('poster_image')) {
            if ($opportunity->poster_image) {
                Storage::disk('public')->delete($opportunity->poster_image);
            }

            $validated['poster_image'] = $request->file('poster_image')->store('opportunity-posters', 'public');
        } else {
            unset($validated['poster_image']);
        }

        $opportunity->update($validated);

        return back()->with('success', 'Informasi lomba berhasil diperbarui.');
    }

    public function destroy(Opportunity $opportunity): RedirectResponse
    {
        if ($opportunity->poster_image) {
            Storage::disk('public')->delete($opportunity->poster_image);
        }

        $opportunity->delete();

        return redirect()->route('admin.opportunities.index')
            ->with('success', 'Informasi lomba berhasil dihapus.');
    }

    public function publish(Opportunity $opportunity): RedirectResponse
    {
        $opportunity->update([
            'status' => 'published',
            'verified' => true,
            'published_at' => now(),
        ]);

        return back()->with('success', 'Lomba telah diverifikasi dan dipublikasikan.');
    }

    public function unpublish(Opportunity $opportunity): RedirectResponse
    {
        $opportunity->update([
            'status' => 'draft',
            'verified' => false,
            'published_at' => null,
        ]);

        return back()->with('success', 'Lomba berhasil di-unpublish.');
    }

    public function close(Opportunity $opportunity): RedirectResponse
    {
        $opportunity->update(['status' => 'registration_closed']);

        return back()->with('success', 'Pendaftaran lomba ditutup.');
    }

    public function archive(Opportunity $opportunity): RedirectResponse
    {
        $opportunity->update(['status' => 'archived']);

        return back()->with('success', 'Lomba berhasil diarsipkan.');
    }

    /**
     * @return array<string, mixed>
     */
    private function validateOpportunity(Request $request): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'category' => ['required', 'in:game_jam,competition,workshop,volunteer'],
            'source_type' => ['required', 'in:internal,external'],
            'participation_mode' => ['required', 'in:individual,team,both'],
            'organizer' => ['nullable', 'string', 'max:255'],
            'description' => ['required', 'string', 'max:10000'],
            'eligibility' => ['nullable', 'string', 'max:3000'],
            'format' => ['nullable', 'string', 'max:255'],
            'location' => ['nullable', 'string', 'max:255'],
            'starts_at' => ['nullable', 'date'],
            'ends_at' => ['nullable', 'date', 'after_or_equal:starts_at'],
            'registration_deadline' => ['nullable', 'date'],
            'registration_url' => ['nullable', 'url', 'max:2048'],
            'source_name' => ['nullable', 'string', 'max:255'],
            'source_url' => ['nullable', 'url', 'max:2048'],
            'source_identifier' => ['nullable', 'string', 'max:255'],
            'poster_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ]);
    }
}
