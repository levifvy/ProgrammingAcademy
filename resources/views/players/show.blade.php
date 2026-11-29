@extends('layouts.plantilla')

@section('title', $player->full_name)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <a href="{{ route('players.index') }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">&larr; Volver a Estudiantes</a>
    <div class="mt-4 rounded-3xl border border-slate-800 bg-slate-900/70 p-8">
        <div class="flex items-start justify-between gap-4">
            <div>
                <span class="rounded-full bg-indigo-500/15 px-3 py-1 text-xs font-mono text-indigo-300">ML Student</span>
                <h1 class="mt-3 text-3xl font-extrabold text-white">{{ $player->full_name }}</h1>
                <p class="mt-1 text-sm text-slate-400">{{ $player->email ?? 'Sin correo registrado' }}</p>
            </div>
            @can('admin')
                <a href="{{ route('players.edit', $player) }}" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-200">Editar</a>
            @endcan
        </div>

        <dl class="mt-8 grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">Identificador (NIF)</dt>
                <dd class="mt-1 font-mono text-white">{{ $player->nif }}</dd>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">Edad</dt>
                <dd class="mt-1 text-white">{{ $player->age }} años</dd>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">Curso Activo</dt>
                <dd class="mt-1 text-indigo-300">{{ $player->course?->name ?? 'Sin curso asignado' }}</dd>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">Equipo ML</dt>
                <dd class="mt-1 text-cyan-300">{{ $player->team?->name ?? 'Sin equipo asignado' }}</dd>
            </div>
        </dl>
    </div>
</div>
@endsection
