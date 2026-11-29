@extends('layouts.plantilla')

@section('title', __('Rutas de Especialización ML'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-indigo-400">{{ __('Rutas de Aprendizaje') }}</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Especializaciones en Machine Learning') }}</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-400">{{ __('Organiza tu formación por áreas clave de la Inteligencia Artificial.') }}</p>
        </div>
        @can('admin')
            <a href="{{ route('categories.create') }}" class="w-full sm:w-auto text-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                {{ __('+ Nueva Especialización') }}
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach ($categories as $category)
            <article class="surface-card-hover flex flex-col overflow-hidden">
                <div class="h-1 w-full bg-gradient-to-r from-indigo-500 via-violet-500 to-cyan-400"></div>
                <div class="p-6 flex flex-col flex-1">
                    <div class="flex items-start justify-between gap-3">
                        <h2 class="text-xl font-bold text-white">
                            <a href="{{ route('categories.show', $category) }}" class="hover:text-indigo-300 transition">{{ $category->name }}</a>
                        </h2>
                        <span class="rounded-full bg-indigo-500/15 px-3 py-1 text-xs font-mono text-indigo-300 shrink-0">
                            {{ __(':count cursos', ['count' => $category->courses_count]) }}
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-slate-400 flex-1">{{ $category->description ?? __('Ruta especializada en Machine Learning e IA.') }}</p>

                    <div class="mt-6 pt-4 border-t border-slate-800 flex flex-wrap items-center justify-between gap-3 text-xs">
                        <a href="{{ route('categories.show', $category) }}" class="font-semibold text-cyan-400 hover:text-cyan-300">{{ __('Ver cursos') }} &rarr;</a>
                        @can('admin')
                            <div class="flex items-center gap-3">
                                <a href="{{ route('categories.edit', $category) }}" class="text-slate-400 hover:text-white">{{ __('Editar') }}</a>
                                <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm(@js(__('¿Eliminar esta especialización y sus cursos asociados?')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300">{{ __('Eliminar') }}</button>
                                </form>
                            </div>
                        @endcan
                    </div>
                </div>
            </article>
        @endforeach
    </div>
</div>
@endsection
