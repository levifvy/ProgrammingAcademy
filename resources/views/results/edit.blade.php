@extends('layouts.plantilla')

@section('title', __('Editar Resultado') . ' — ' . $result->team->name)

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-white mb-2">{{ __('Editar Métricas de Benchmark') }}</h1>
    <p class="text-sm text-slate-400 mb-8">{{ $result->team->name }} &middot; {{ $result->category->name }}</p>

    <form action="{{ route('results.update', $result) }}" method="POST" class="space-y-5 rounded-2xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Accuracy (%)') }}</label>
                <input type="number" step="0.01" min="0" max="100" name="accuracy" required value="{{ old('accuracy', $result->accuracy) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('F1-Score (%)') }}</label>
                <input type="number" step="0.01" min="0" max="100" name="f1_score" required value="{{ old('f1_score', $result->f1_score) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Latencia (ms)') }}</label>
                <input type="number" min="1" name="latency_ms" required value="{{ old('latency_ms', $result->latency_ms) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Puntos') }}</label>
                <input type="number" min="0" name="score" required value="{{ old('score', $result->score) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('results.index') }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300">{{ __('Cancelar') }}</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Actualizar') }}</button>
        </div>
    </form>
</div>
@endsection
