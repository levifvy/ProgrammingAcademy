<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Team;
use Illuminate\Http\Request;

class ResultController extends Controller
{
    public function index()
    {
        $teams = Team::with('category')->withCount('players')->orderByDesc('score')->get();

        return view('results.index', compact('teams'));
    }

    public function show(Result $result)
    {
        $result->load(['category', 'team']);

        return view('results.show', compact('result'));
    }

    public function edit(Result $result)
    {
        $result->load(['category', 'team']);

        return view('results.edit', compact('result'));
    }

    public function update(Request $request, Result $result)
    {
        $validated = $request->validate([
            'accuracy' => ['required', 'numeric', 'min:0', 'max:100'],
            'f1_score' => ['required', 'numeric', 'min:0', 'max:100'],
            'latency_ms' => ['required', 'integer', 'min:1'],
            'score' => ['required', 'integer', 'min:0'],
        ]);

        $result->update($validated);

        return redirect()->route('results.index')
            ->with('success', __('Métricas de ranking actualizadas.'));
    }
}
