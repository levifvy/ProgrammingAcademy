<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Game;
use App\Models\Team;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
    {
        $games = Game::with(['category', 'team1', 'team2'])->orderByDesc('game_date')->get();

        return view('games.index', compact('games'));
    }

    public function create()
    {
        $categories = Category::orderBy('name')->get();
        $teams = Team::with('category')->orderBy('name')->get();

        return view('games.create', compact('categories', 'teams'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'team1_id' => ['required', 'exists:teams,id'],
            'team2_id' => ['required', 'exists:teams,id', 'different:team1_id'],
            'dataset_name' => ['nullable', 'string', 'max:150'],
            'metric' => ['required', 'string', 'max:60'],
            'game_date' => ['nullable', 'date'],
        ]);

        $validated['game_date'] = $validated['game_date'] ?? now();
        $validated['game_winner'] = 'Pending';

        Game::create($validated);

        return redirect()->route('games.index')
            ->with('success', __('Competición ML creada correctamente.'));
    }

    public function show(Game $game)
    {
        $game->load(['category', 'team1', 'team2']);

        return view('games.show', compact('game'));
    }

    public function edit(Game $game)
    {
        $categories = Category::orderBy('name')->get();
        $teams = Team::orderBy('name')->get();

        return view('games.edit', compact('game', 'categories', 'teams'));
    }

    public function update(Request $request, Game $game)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'category_id' => ['required', 'exists:categories,id'],
            'team1_id' => ['required', 'exists:teams,id'],
            'team2_id' => ['required', 'exists:teams,id', 'different:team1_id'],
            'dataset_name' => ['nullable', 'string', 'max:150'],
            'metric' => ['required', 'string', 'max:60'],
            'game_winner' => ['nullable', 'string', 'max:120'],
            'game_date' => ['required', 'date'],
        ]);

        $validated['game_winner'] = ($validated['game_winner'] ?? null) ?: 'Pending';

        $game->update($validated);

        return redirect()->route('games.index')
            ->with('success', __('Competición ML actualizada correctamente.'));
    }

    public function destroy(Game $game)
    {
        $game->delete();

        return redirect()->route('games.index')
            ->with('success', __('Competición eliminada correctamente.'));
    }
}
