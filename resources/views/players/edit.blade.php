@extends('layouts.plantilla')

@section('title', __('Editar Estudiante'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-white mb-6">{{ __('Editar Estudiante') }}</h1>

    <form action="{{ route('players.update', $player) }}" method="POST" enctype="multipart/form-data" class="space-y-5 rounded-2xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Nombre') }}</label>
                <input type="text" name="name" required value="{{ old('name', $player->name) }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Apellidos') }}</label>
                <input type="text" name="last_name" required value="{{ old('last_name', $player->last_name) }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Email') }}</label>
                <input type="email" name="email" value="{{ old('email', $player->email) }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Edad') }}</label>
                <input type="number" name="age" min="14" max="100" required value="{{ old('age', $player->age) }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('ID / NIF') }}</label>
            <input type="text" name="nif" required value="{{ old('nif', $player->nif) }}" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
        </div>
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Curso ML') }}</label>
                <select name="course_id" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
                    <option value="">{{ __('Ninguno') }}</option>
                    @foreach ($courses as $course)
                        <option value="{{ $course->id }}" @selected($player->course_id == $course->id)>{{ $course->name }}</option>
                    @endforeach
                </select>
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Equipo ML') }}</label>
                <select name="team_id" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white">
                    <option value="">{{ __('Ninguno') }}</option>
                    @foreach ($teams as $team)
                        <option value="{{ $team->id }}" @selected($player->team_id == $team->id)>{{ $team->name }}</option>
                    @endforeach
                </select>
            </div>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('players.index') }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300">{{ __('Cancelar') }}</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Actualizar') }}</button>
        </div>
    </form>
</div>
@endsection
