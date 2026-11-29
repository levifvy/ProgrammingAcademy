@extends('layouts.plantilla')

@section('title', __('Nuevo Equipo ML'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-white mb-2">{{ __('Crear Equipo de Investigación ML') }}</h1>
    <p class="text-sm text-slate-400 mb-8">{{ __('Forma un squad para participar en benchmarks y hackathons de Tensor Academy.') }}</p>

    <form action="{{ route('teams.store') }}" method="POST" class="space-y-5 rounded-2xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Nombre del Equipo') }}</label>
            <input type="text" name="name" required value="{{ old('name') }}" placeholder="{{ __('Ej. Attention Heads Lab') }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Especialización') }}</label>
            <select name="category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Descripción') }}</label>
            <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('teams.index') }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300">{{ __('Cancelar') }}</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">{{ __('Crear Equipo') }}</button>
        </div>
    </form>
</div>
@endsection
