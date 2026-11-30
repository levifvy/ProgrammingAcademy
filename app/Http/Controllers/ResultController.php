<?php

namespace App\Http\Controllers;

use App\Models\Result;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ResultController extends Controller
{
    public function index()
    {
        $teams = Team::with('category')->withCount('players')->orderByDesc('score')->get();

        return view('results.index', compact('teams'));
    }

    public function show(Result $result)
    {
        $this->loadWithCurrentRanking($result);

        return view('results.show', compact('result'));
    }

    public function edit(Result $result)
    {
        $this->loadWithCurrentRanking($result);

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

        // The public ranking is built from teams, so both must change together
        DB::transaction(function () use ($result, $validated): void {
            $result->update($validated);
            $result->team->update([
                'accuracy_avg' => $validated['accuracy'],
                'score' => $validated['score'],
            ]);
        });

        return redirect()->route('results.index')
            ->with('success', __('Métricas de ranking actualizadas.'));
    }

    /**
     * Benchmarks update the team directly, so show its current values
     * instead of a stale copy that could later overwrite the ranking.
     */
    private function loadWithCurrentRanking(Result $result): void
    {
        $result->load(['category', 'team']);
        $result->accuracy = $result->team->accuracy_avg;
        $result->score = $result->team->score;
    }
}
