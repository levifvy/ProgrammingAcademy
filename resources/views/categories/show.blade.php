@extends('layouts.plantilla')

@section('title', $category->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="mb-10 flex flex-col sm:flex-row sm:items-end justify-between gap-4">
        <div>
            <a href="{{ route('categories.index') }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">&larr; {{ __('Todas las especializaciones') }}</a>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ $category->name }}</h1>
            <p class="mt-2 text-slate-400 max-w-2xl">{{ $category->description }}</p>
        </div>
        @can('admin')
            <a href="{{ route('courses.create') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                {{ __('+ Agregar Curso aquí') }}
            </a>
        @endcan
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($category->courses as $course)
            <article class="group surface-card-hover flex flex-col overflow-hidden">
                <a href="{{ route('courses.show', $course) }}" class="keep-dark relative block aspect-[16/9] w-full overflow-hidden bg-slate-900">
                    <img src="{{ $course->imageUrl() }}" alt="{{ $course->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between">
                        <span class="rounded-full border border-slate-700 bg-slate-950/80 px-2.5 py-0.5 text-[11px] font-mono text-cyan-300">{{ __($course->level) }}</span>
                        <span class="font-mono text-sm font-bold text-white">€{{ number_format($course->price, 0) }}</span>
                    </div>
                </a>
                <div class="p-6 flex flex-col flex-1">
                    <h2 class="text-lg font-bold text-white hover:text-indigo-300">
                        <a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-400 flex-1">{{ $course->description }}</p>
                    <div class="mt-5 pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                        <span>{{ __(':weeks semanas · :hours h', ['weeks' => $course->duration_weeks, 'hours' => $course->hours]) }}</span>
                        <a href="{{ route('courses.show', $course) }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">{{ __('Ver curso') }} &rarr;</a>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-slate-800 bg-slate-900/60 p-10 text-center text-slate-400">
                {{ __('Todavía no hay cursos en esta especialización.') }}
            </div>
        @endforelse
    </div>
</div>
@endsection
