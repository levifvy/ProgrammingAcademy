@extends('layouts.plantilla')

@section('title', __('Competiciones & Benchmarks ML'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">Tensor Arena</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Competiciones de Machine Learning') }}</h1>
            <p class="mt-2 text-slate-400">{{ __('Desafíos técnicos entre equipos sobre datasets reales y métricas estandarizadas.') }}</p>
        </div>
        @can('admin')
            <a href="{{ route('games.create') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                {{ __('+ Nueva Competición') }}
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($games as $game)
            <article class="flex flex-col rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-cyan-500/40 transition">
                <div class="flex items-center justify-between gap-2 mb-3">
                    <span class="rounded-lg bg-indigo-500/15 px-2.5 py-1 text-xs font-medium text-indigo-300">{{ $game->category->name }}</span>
                    <span class="font-mono text-[11px] text-slate-400">{{ $game->game_date?->translatedFormat('d M Y') }}</span>
                </div>
                <h2 class="text-lg font-bold text-white">
                    <a href="{{ route('games.show', $game) }}" class="hover:text-cyan-300 transition">{{ $game->title ?? 'ML Benchmark #' . $game->id }}</a>
                </h2>
                <div class="mt-4 rounded-xl border border-slate-800 bg-slate-950/70 p-3.5 text-sm flex items-center justify-between gap-2">
                    <span class="font-semibold text-white truncate">{{ $game->team1->name }}</span>
                    <span class="font-mono text-xs text-cyan-400 shrink-0">VS</span>
                    <span class="font-semibold text-white truncate text-right">{{ $game->team2->name }}</span>
                </div>
                <div class="mt-4 space-y-1 text-xs text-slate-400 flex-1">
                    <p>{{ __('Dataset:') }} <span class="text-slate-200">{{ $game->dataset_name ?? 'Tensor Open Dataset' }}</span></p>
                    <p>{{ __('Métrica:') }} <span class="font-mono text-cyan-300">{{ $game->metric }}</span></p>
                    <p>{{ __('Ganador:') }} <span class="font-semibold text-emerald-400">{{ $game->game_winner }}</span></p>
                </div>
                <div class="mt-5 pt-4 border-t border-slate-800 flex items-center justify-between text-xs">
                    <a href="{{ route('games.show', $game) }}" class="font-semibold text-indigo-400 hover:text-indigo-300">{{ __('Ver detalles') }} &rarr;</a>
                    @can('admin')
                        <a href="{{ route('games.edit', $game) }}" class="text-slate-400 hover:text-white">{{ __('Editar') }}</a>
                    @endcan
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-slate-800 bg-slate-900/60 p-10 text-center text-slate-400">
                {{ __('No hay competiciones registradas todavía.') }}
            </div>
        @endforelse
    </div>
</div>
@endsection
