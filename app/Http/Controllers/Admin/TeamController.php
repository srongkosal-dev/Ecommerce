<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Team;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        return view('admin.teams.index', ['teams' => Team::withCount('products')->orderBy('type')->orderBy('sort_order')->get()]);
    }

    public function create(): View
    {
        return view('admin.teams.form', ['team' => new Team(['type' => 'club', 'sort_order' => Team::max('sort_order') + 1])]);
    }

    public function store(Request $request): RedirectResponse
    {
        Team::create($this->validated($request));
        Cache::forget('nav.teams');

        return redirect()->route('admin.teams.index')->with('success', 'Team created.');
    }

    public function edit(Team $team): View
    {
        return view('admin.teams.form', ['team' => $team]);
    }

    public function update(Request $request, Team $team): RedirectResponse
    {
        $team->update($this->validated($request, $team));
        Cache::forget('nav.teams');

        return redirect()->route('admin.teams.index')->with('success', 'Team updated.');
    }

    public function destroy(Team $team): RedirectResponse
    {
        $team->delete();
        Cache::forget('nav.teams');

        return back()->with('success', 'Team deleted.');
    }

    private function validated(Request $request, ?Team $team = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'slug' => ['nullable', 'alpha_dash', 'max:120', Rule::unique('teams')->ignore($team?->id)],
            'type' => ['required', 'in:national,club'],
            'sort_order' => ['required', 'integer', 'min:0'],
            'logo_upload' => ['nullable', 'image', 'max:2048'],
        ]);
        $data['slug'] = ($data['slug'] ?? null) ?: Str::slug($data['name']);
        if ($request->hasFile('logo_upload')) {
            $data['logo'] = 'storage/'.$request->file('logo_upload')->store('teams', 'public');
        }
        unset($data['logo_upload']);

        return $data;
    }
}
