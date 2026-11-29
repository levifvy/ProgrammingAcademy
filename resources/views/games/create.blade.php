@extends('layouts.plantilla')

@section('title', __('Nueva Competición ML'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-white mb-2">{{ __('Crear Competición ML') }}</h1>
    <p class="text-sm text-slate-400 mb-8">{{ __('Configura un enfrentamiento técnico de modelos entre dos equipos.') }}</p>

    <form action="{{ route('games.store') }}" method="POST" class="space-y-5 rounded-2xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Título del Reto') }}</label>
            <input type="text" name="title" required value="{{ old('title') }}" placeholder="{{ __('Ej. Multimodal Vision Benchmark 2026') }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Especialización') }}</label>
            <select name="category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Equipo 1') }}</label>
                <select name="team1_id" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Equipo 2') }}</label>
                <select name="team2_id" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}">{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Dataset') }}</label>
                <input type="text" name="dataset_name" value="{{ old('dataset_name', 'TensorBench-2026') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Métrica') }}</label>
                <input type="text" name="metric" required value="{{ old('metric', 'F1-Score') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Fecha') }}</label>
            <input type="datetime-local" name="game_date" value="{{ old('game_date', now()->format('Y-m-d\TH:i')) }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('games.index') }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300">{{ __('Cancelar') }}</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Crear Competición') }}</button>
        </div>
    </form>
</div>
@endsection
