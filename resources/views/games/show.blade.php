@extends('layouts.plantilla')

@section('title', $game->title ?? __('Competición ML'))

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('games.index') }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">&larr; {{ __('Volver a Competiciones') }}</a>

    <div class="mt-4 rounded-3xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <span class="rounded-lg bg-indigo-500/15 px-3 py-1 text-xs font-semibold text-indigo-300">{{ $game->category->name }}</span>
                <h1 class="mt-3 text-3xl font-extrabold text-white">{{ $game->title ?? 'ML Benchmark #' . $game->id }}</h1>
                <p class="mt-1 text-xs font-mono text-slate-400">{{ __('Fecha:') }} {{ $game->game_date?->format('d/m/Y H:i') }} &middot; {{ __('Métrica:') }} {{ $game->metric }}</p>
            </div>
            @can('admin')
                <div class="flex gap-2">
                    <a href="{{ route('games.edit', $game) }}" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-200">{{ __('Editar') }}</a>
                    <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm(@js(__('¿Eliminar esta competición?')))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-2 text-xs font-semibold text-rose-300">{{ __('Eliminar') }}</button>
                    </form>
                </div>
            @endcan
        </div>

        <div class="mt-8 grid grid-cols-1 md:grid-cols-2 gap-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-6 text-center">
                <span class="text-xs font-mono uppercase text-slate-400">{{ __('Equipo A') }}</span>
                <h2 class="mt-2 text-xl font-bold text-white">{{ $game->team1->name }}</h2>
                <p class="mt-1 text-sm font-mono text-emerald-400">{{ $game->team1->score }} pts</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-6 text-center">
                <span class="text-xs font-mono uppercase text-slate-400">{{ __('Equipo B') }}</span>
                <h2 class="mt-2 text-xl font-bold text-white">{{ $game->team2->name }}</h2>
                <p class="mt-1 text-sm font-mono text-emerald-400">{{ $game->team2->score }} pts</p>
            </div>
        </div>

        @can('admin')
            <div class="mt-8 rounded-2xl border border-slate-800 bg-slate-950/60 p-6">
                <h3 class="text-sm font-bold text-white mb-4">{{ __('Registrar evaluación de modelos') }}</h3>
                <form action="{{ route('teams.storeResults') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-3 gap-4 items-end">
                    @csrf
                    <input type="hidden" name="team_id1" value="{{ $game->team1_id }}">
                    <input type="hidden" name="team_id2" value="{{ $game->team2_id }}">
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">{{ __('Accuracy :team (%)', ['team' => $game->team1->name]) }}</label>
                        <input type="number" step="0.01" min="0" max="100" name="accuracy1" required value="94.50"
                               class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white">
                    </div>
                    <div>
                        <label class="block text-xs text-slate-400 mb-1">{{ __('Accuracy :team (%)', ['team' => $game->team2->name]) }}</label>
                        <input type="number" step="0.01" min="0" max="100" name="accuracy2" required value="92.80"
                               class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-sm text-white">
                    </div>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                        {{ __('Guardar Resultado') }}
                    </button>
                </form>
            </div>
        @endcan
    </div>
</div>
@endsection
