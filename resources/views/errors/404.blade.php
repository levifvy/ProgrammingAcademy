@extends('layouts.plantilla')

@section('title', __('Página no encontrada (404)'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="surface-card rounded-3xl p-8 sm:p-10 text-center">
        <span class="inline-flex items-center rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-xs font-mono uppercase tracking-widest text-indigo-700 dark:text-indigo-300">
            {{ __('Error 404 · Página no encontrada') }}
        </span>
        <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-slate-900 dark:text-white">{{ __('Esta ruta no existe en Tensor Academy') }}</h1>
        <p class="mt-3 text-sm text-slate-600 dark:text-slate-300 leading-relaxed">
            {{ __('La página que buscas pudo haberse movido o eliminado. Explora el catálogo de Machine Learning o vuelve al inicio.') }}
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                {{ __('Volver al Inicio') }}
            </a>
            <a href="{{ route('courses.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-5 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-400 transition">
                {{ __('Explorar Cursos ML') }}
            </a>
        </div>
    </div>
</div>
@endsection
