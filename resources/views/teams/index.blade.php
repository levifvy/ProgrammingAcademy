@extends('layouts.plantilla')

@section('title', __('Equipos de Investigación ML'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Comunidad de Investigación') }}</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Equipos de Machine Learning') }}</h1>
            <p class="mt-2 text-slate-400">{{ __('Colabora en laboratorios, entrena modelos y compite en los benchmarks de Tensor Academy.') }}</p>
        </div>
        @can('admin')
            <a href="{{ route('teams.create') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                {{ __('+ Nuevo Equipo ML') }}
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($teams as $team)
            <article class="flex flex-col rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-indigo-500/50 transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="rounded-lg bg-indigo-500/15 px-2.5 py-1 text-xs font-medium text-indigo-300">{{ $team->category->name }}</span>
                    <span class="font-mono text-sm font-bold text-emerald-400">{{ $team->score }} pts</span>
                </div>
                <h2 class="text-xl font-bold text-white hover:text-indigo-300">
                    <a href="{{ route('teams.show', $team) }}">{{ $team->name }}</a>
                </h2>
                <p class="mt-2 text-sm text-slate-400 flex-1">{{ $team->description }}</p>

                <div class="mt-5 pt-4 border-t border-slate-800 grid grid-cols-3 gap-2 text-center text-xs">
                    <div class="rounded-lg bg-slate-950/70 p-2">
                        <span class="block font-mono font-bold text-white">{{ $team->accuracy_avg }}%</span>
                        <span class="text-slate-500">{{ __('Accuracy') }}</span>
                    </div>
                    <div class="rounded-lg bg-slate-950/70 p-2">
                        <span class="block font-mono font-bold text-white">{{ $team->models_submitted }}</span>
                        <span class="text-slate-500">{{ __('Modelos') }}</span>
                    </div>
                    <div class="rounded-lg bg-slate-950/70 p-2">
                        <span class="block font-mono font-bold text-white">{{ $team->players_count }}</span>
                        <span class="text-slate-500">{{ __('Miembros') }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
