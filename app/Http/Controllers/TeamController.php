<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class TeamController extends Controller
{
    public function index()
    {
        $teams = Team::with(['category'])->withCount('players')->orderByDesc('score')->get();

        return view('teams.index', compact('teams'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();

        return view('teams.create', compact('categories'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120', 'unique:teams,name'],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $team = Team::create($validated);

        return redirect()->route('teams.show', $team)
            ->with('success', __('Equipo de investigación ML creado correctamente.'));
    }

    public function show(Team $team)
    {
        $team->load(['category', 'players', 'results']);

        return view('teams.show', compact('team'));
    }

    public function edit(Team $team)
    {
        $categories = Category::orderBy('name')->get();

        return view('teams.edit', compact('team', 'categories'));
    }

    public function update(Request $request, Team $team)
    {
        $validated = $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:120', Rule::unique('teams', 'name')->ignore($team->id)],
            'description' => ['required', 'string', 'max:1000'],
        ]);

        $validated['slug'] = Str::slug($validated['name']);
        $team->update($validated);

        return redirect()->route('teams.show', $team)
            ->with('success', __('Equipo actualizado correctamente.'));
    }

    public function destroy(Team $team)
    {
        $team->delete();

        return redirect()->route('teams.index')
            ->with('success', __('Equipo eliminado correctamente.'));
    }

    public function storeResults(Request $request)
    {
        $validated = $request->validate([
            'team_id1' => ['required', 'exists:teams,id'],
            'team_id2' => ['required', 'exists:teams,id', 'different:team_id1'],
            'accuracy1' => ['required', 'numeric', 'min:0', 'max:100'],
            'accuracy2' => ['required', 'numeric', 'min:0', 'max:100'],
        ]);

        $team1 = Team::findOrFail($validated['team_id1']);
        $team2 = Team::findOrFail($validated['team_id2']);

        $acc1 = (float) $validated['accuracy1'];
        $acc2 = (float) $validated['accuracy2'];

        $team1->models_submitted += 1;
        $team2->models_submitted += 1;
        $team1->accuracy_avg = round(($team1->accuracy_avg + $acc1) / ($team1->accuracy_avg > 0 ? 2 : 1), 2);
        $team2->accuracy_avg = round(($team2->accuracy_avg + $acc2) / ($team2->accuracy_avg > 0 ? 2 : 1), 2);

        if ($acc1 > $acc2) {
            $team1->challenges_won += 1;
            $team1->score += 25;
            $team2->score += 10;
        } elseif ($acc2 > $acc1) {
            $team2->challenges_won += 1;
            $team2->score += 25;
            $team1->score += 10;
        } else {
            $team1->score += 15;
            $team2->score += 15;
        }

        $team1->save();
        $team2->save();

        return redirect()->route('results.index')
            ->with('success', __('Resultados del benchmark registrados correctamente.'));
    }
}
