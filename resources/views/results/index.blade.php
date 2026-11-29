@extends('layouts.plantilla')

@section('title', 'Leaderboard — Tensor Academy')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10">
        <p class="text-xs font-mono uppercase tracking-widest text-emerald-400">Leaderboard Global</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Ranking de Equipos ML</h1>
        <p class="mt-2 text-slate-400">Clasificación en tiempo real basada en precisión de modelos, retos ganados y benchmarks completados.</p>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-slate-900/60">
        <table class="min-w-full divide-y divide-slate-800 text-sm">
            <thead class="bg-slate-900 text-xs uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-6 py-4 text-left">Pos</th>
                    <th class="px-6 py-4 text-left">Equipo</th>
                    <th class="px-6 py-4 text-left">Especialización</th>
                    <th class="px-6 py-4 text-center">Precisión Media</th>
                    <th class="px-6 py-4 text-center">Modelos</th>
                    <th class="px-6 py-4 text-center">Retos Ganados</th>
                    <th class="px-6 py-4 text-right">Puntos</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @foreach ($teams as $index => $team)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-mono font-bold {{ $index === 0 ? 'text-amber-400' : 'text-slate-400' }}">
                            #{{ $index + 1 }}
                        </td>
                        <td class="px-6 py-4 font-semibold text-white">
                            <a href="{{ route('teams.show', $team) }}" class="hover:text-indigo-300">{{ $team->name }}</a>
                        </td>
                        <td class="px-6 py-4 text-slate-300">{{ $team->category->name }}</td>
                        <td class="px-6 py-4 text-center font-mono text-cyan-300">{{ $team->accuracy_avg }}%</td>
                        <td class="px-6 py-4 text-center font-mono text-slate-300">{{ $team->models_submitted }}</td>
                        <td class="px-6 py-4 text-center font-mono text-indigo-300">{{ $team->challenges_won }}</td>
                        <td class="px-6 py-4 text-right font-mono text-base font-bold text-emerald-400">{{ $team->score }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
