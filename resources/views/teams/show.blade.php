@extends('layouts.plantilla')

@section('title', $team->name)

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('teams.index') }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">&larr; {{ __('Todos los equipos') }}</a>

    <div class="mt-4 rounded-3xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <span class="rounded-lg bg-indigo-500/15 px-3 py-1 text-xs font-semibold text-indigo-300">{{ $team->category->name }}</span>
                <h1 class="mt-3 text-3xl font-extrabold text-white">{{ $team->name }}</h1>
                <p class="mt-2 text-slate-300 max-w-2xl">{{ $team->description }}</p>
            </div>
            @can('admin')
                <div class="flex gap-2 shrink-0">
                    <a href="{{ route('teams.edit', $team) }}" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-200 hover:text-white">{{ __('Editar') }}</a>
                    <form action="{{ route('teams.destroy', $team) }}" method="POST" onsubmit="return confirm(@js(__('¿Eliminar equipo :name?', ['name' => $team->name])))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-2 text-xs font-semibold text-rose-300">{{ __('Eliminar') }}</button>
                    </form>
                </div>
            @endcan
        </div>

        <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">{{ __('Puntuación') }}</span>
                <p class="mt-1 text-2xl font-bold font-mono text-emerald-400">{{ $team->score }}</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">{{ __('Precisión Media') }}</span>
                <p class="mt-1 text-2xl font-bold font-mono text-cyan-300">{{ $team->accuracy_avg }}%</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">{{ __('Modelos Enviados') }}</span>
                <p class="mt-1 text-2xl font-bold font-mono text-white">{{ $team->models_submitted }}</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">{{ __('Retos Ganados') }}</span>
                <p class="mt-1 text-2xl font-bold font-mono text-indigo-300">{{ $team->challenges_won }}</p>
            </div>
        </div>

        <div class="mt-8">
            <h2 class="text-lg font-bold text-white mb-4">{{ __('Integrantes (:count)', ['count' => $team->players->count()]) }}</h2>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                @forelse ($team->players as $student)
                    <a href="{{ route('players.show', $student) }}" class="rounded-xl border border-slate-800 bg-slate-950/60 p-4 hover:border-indigo-500/40 transition flex items-center justify-between">
                        <div>
                            <p class="font-semibold text-white">{{ $student->full_name }}</p>
                            <p class="text-xs text-slate-400">{{ $student->email ?? $student->nif }}</p>
                        </div>
                        <span class="text-xs font-mono text-cyan-400">{{ __('Ver perfil') }} &rarr;</span>
                    </a>
                @empty
                    <p class="text-sm text-slate-400">{{ __('Aún no hay estudiantes asignados a este equipo.') }}</p>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection
