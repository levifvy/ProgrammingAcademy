@extends('layouts.plantilla')

@section('title', 'Rutas de Especialización ML')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-indigo-400">Rutas de Aprendizaje</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Especializaciones en Machine Learning</h1>
            <p class="mt-2 text-slate-400">Organiza tu formación por áreas clave de la Inteligencia Artificial.</p>
        </div>
        @can('admin')
            <a href="{{ route('categories.create') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                + Nueva Especialización
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categories as $category)
            <div class="flex flex-col rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-indigo-500/50 transition">
                <div class="flex items-start justify-between gap-3">
                    <h2 class="text-xl font-bold text-white">
                        <a href="{{ route('categories.show', $category) }}" class="hover:text-indigo-300 transition">{{ $category->name }}</a>
                    </h2>
                    <span class="rounded-full bg-indigo-500/15 px-3 py-1 text-xs font-mono text-indigo-300 shrink-0">
                        {{ $category->courses_count }} cursos
                    </span>
                </div>
                <p class="mt-3 text-sm text-slate-400 flex-1">{{ $category->description ?? 'Ruta especializada en Machine Learning e IA.' }}</p>

                <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between text-xs">
                    <a href="{{ route('categories.show', $category) }}" class="font-semibold text-cyan-400 hover:text-cyan-300">Ver cursos &rarr;</a>
                    @can('admin')
                        <div class="flex items-center gap-3">
                            <a href="{{ route('categories.edit', $category) }}" class="text-slate-400 hover:text-white">Editar</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('¿Eliminar esta especialización y sus cursos asociados?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                            </form>
                        </div>
                    @endcan
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection
