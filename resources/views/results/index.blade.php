@extends('layouts.plantilla')

@section('title', __('Leaderboard — Tensor Academy'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="mb-8 sm:mb-10">
        <p class="text-xs font-mono uppercase tracking-widest text-emerald-400">{{ __('Leaderboard Global') }}</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Ranking de Equipos ML') }}</h1>
        <p class="mt-2 text-sm sm:text-base text-slate-400">{{ __('Clasificación en tiempo real basada en precisión de modelos, retos ganados y benchmarks completados.') }}</p>
    </div>

    <div class="md:hidden space-y-3.5">
        @foreach ($teams as $index => $team)
            @php
                $medalClass = match ($index) {
                    0 => 'bg-amber-500/20 text-amber-300 border-amber-500/30',
                    1 => 'bg-slate-400/20 text-slate-200 border-slate-400/30',
                    2 => 'bg-orange-500/20 text-orange-300 border-orange-500/30',
                    default => 'bg-slate-800 text-slate-400 border-slate-700',
                };
            @endphp
            <article class="surface-card p-5 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="rounded-full border px-2.5 py-0.5 text-xs font-mono font-bold shrink-0 {{ $medalClass }}">
                            #{{ $index + 1 }}
                        </span>
                        <div class="min-w-0">
                            <h2 class="font-bold text-white truncate">
                                <a href="{{ route('teams.show', $team) }}" class="hover:text-indigo-300">{{ $team->name }}</a>
                            </h2>
                            <p class="text-xs text-slate-400 truncate">{{ $team->category->name }}</p>
                        </div>
                    </div>
                    <span class="font-mono text-base font-bold text-emerald-400 shrink-0">{{ $team->score }} pts</span>
                </div>

                <div class="grid grid-cols-3 gap-2 pt-3 border-t border-slate-800 text-center text-xs">
                    <div class="rounded-lg bg-slate-950/70 p-2">
                        <span class="block font-mono font-bold text-cyan-300">{{ $team->accuracy_avg }}%</span>
                        <span class="text-[11px] text-slate-500">{{ __('Precisión') }}</span>
                    </div>
                    <div class="rounded-lg bg-slate-950/70 p-2">
                        <span class="block font-mono font-bold text-slate-200">{{ $team->models_submitted }}</span>
                        <span class="text-[11px] text-slate-500">{{ __('Modelos') }}</span>
                    </div>
                    <div class="rounded-lg bg-slate-950/70 p-2">
                        <span class="block font-mono font-bold text-indigo-300">{{ $team->challenges_won }}</span>
                        <span class="text-[11px] text-slate-500">{{ __('Retos') }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </div>

    <div class="hidden md:block overflow-x-auto surface-card">
        <table class="min-w-full divide-y divide-slate-800 text-sm">
            <thead class="bg-slate-900/90 text-xs uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-6 py-4 text-left">{{ __('Pos') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Equipo') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Especialización') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('Precisión Media') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('Modelos') }}</th>
                    <th class="px-6 py-4 text-center">{{ __('Retos Ganados') }}</th>
                    <th class="px-6 py-4 text-right">{{ __('Puntos') }}</th>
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
