@extends('layouts.plantilla')

@section('title', __('Resultado') . ' — ' . $result->team->name)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('results.index') }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">&larr; {{ __('Volver al Ranking') }}</a>

    <div class="mt-4 rounded-3xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-4">
            <div>
                <span class="rounded-lg bg-indigo-500/15 px-3 py-1 text-xs font-semibold text-indigo-300">{{ $result->category->name }}</span>
                <h1 class="mt-3 text-3xl font-extrabold text-white">{{ $result->team->name }}</h1>
            </div>
            @can('admin')
                <a href="{{ route('results.edit', $result) }}" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-200 hover:text-white">{{ __('Editar métricas') }}</a>
            @endcan
        </div>

        <div class="mt-8 grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">{{ __('Accuracy') }}</span>
                <p class="mt-1 text-2xl font-bold font-mono text-cyan-300">{{ $result->accuracy }}%</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">F1-Score</span>
                <p class="mt-1 text-2xl font-bold font-mono text-indigo-300">{{ $result->f1_score }}%</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">{{ __('Latencia') }}</span>
                <p class="mt-1 text-2xl font-bold font-mono text-white">{{ $result->latency_ms }} ms</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4">
                <span class="text-xs text-slate-400">{{ __('Puntos') }}</span>
                <p class="mt-1 text-2xl font-bold font-mono text-emerald-400">{{ $result->score }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
