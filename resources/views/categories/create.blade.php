@extends('layouts.plantilla')

@section('title', 'Nueva Especialización')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-white mb-2">Nueva Especialización ML</h1>
    <p class="text-sm text-slate-400 mb-8">Crea una nueva categoría de Machine Learning en Tensor Academy.</p>

    <form action="{{ route('categories.store') }}" method="POST" class="space-y-5 rounded-2xl border border-slate-800 bg-slate-900/70 p-8">
        @csrf
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nombre</label>
            <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ej. IA Generativa & Multimodal"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Descripción</label>
            <textarea name="description" rows="4" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>
        </div>
        <div class="flex justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('categories.index') }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300">Cancelar</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">Guardar</button>
        </div>
    </form>
</div>
@endsection
