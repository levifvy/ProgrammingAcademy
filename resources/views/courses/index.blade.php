@extends('layouts.plantilla')

@section('title', __('Cursos de Machine Learning'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <div class="flex flex-col md:flex-row md:items-end justify-between gap-6 mb-8 sm:mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Catálogo Tensor Academy') }}</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Cursos de Machine Learning') }}</h1>
            <p class="mt-2 text-sm sm:text-base text-slate-400">{{ __('Explora programas prácticos en ML supervisado, Deep Learning, LLMs, Computer Vision y MLOps.') }}</p>
        </div>
        @can('admin')
            <a href="{{ route('courses.create') }}"
               class="w-full md:w-auto inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                {{ __('+ Nuevo Curso ML') }}
            </a>
        @endcan
    </div>

    <form method="GET" action="{{ route('courses.index') }}" class="mb-8 sm:mb-10 surface-card p-4 sm:p-5 grid grid-cols-1 md:grid-cols-12 gap-3.5">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Buscar por tema, PyTorch, RAG, MLOps...') }}"
               class="md:col-span-5 rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white placeholder-slate-500 focus:border-indigo-500 focus:outline-none">

        <select name="category" class="md:col-span-4 rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-slate-200 focus:border-indigo-500 focus:outline-none">
            <option value="">{{ __('Todas las especializaciones') }}</option>
            @foreach ($categories as $category)
                <option value="{{ $category->id }}" @selected(request('category') == $category->id)>
                    {{ $category->name }} ({{ $category->courses_count }})
                </option>
            @endforeach
        </select>

        <div class="md:col-span-3 flex flex-wrap sm:flex-nowrap gap-2">
            <select name="level" class="flex-1 min-w-0 rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-sm text-slate-200 focus:border-indigo-500 focus:outline-none">
                <option value="">{{ __('Nivel') }}</option>
                @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                    <option value="{{ $lvl }}" @selected(request('level') === $lvl)>{{ __($lvl) }}</option>
                @endforeach
            </select>
            <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                {{ __('Filtrar') }}
            </button>
            @if (request()->filled('search') || request()->filled('category') || request()->filled('level'))
                <a href="{{ route('courses.index') }}" class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-xs font-semibold text-slate-300 hover:text-white flex items-center shrink-0">
                    {{ __('Limpiar') }}
                </a>
            @endif
        </div>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($courses as $course)
            @php
                $levelBadge = match ($course->level) {
                    'Beginner' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
                    'Intermediate' => 'border-cyan-500/30 bg-cyan-500/10 text-cyan-300',
                    default => 'border-violet-500/30 bg-violet-500/10 text-violet-300',
                };
                $isUnlocked = $hasGlobalPaidPlan || in_array($course->id, $unlockedCourseIds ?? [], true);
            @endphp
            <article class="group surface-card-hover flex flex-col overflow-hidden">
                <a href="{{ route('courses.show', $course) }}" class="keep-dark relative block aspect-[16/9] w-full overflow-hidden bg-slate-900">
                    <img src="{{ $course->imageUrl() }}" alt="{{ $course->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                    <span class="absolute top-3 right-3 rounded-full px-2.5 py-0.5 text-[10px] font-mono backdrop-blur {{ $isUnlocked ? 'bg-emerald-500/20 text-emerald-200 border border-emerald-500/40' : 'bg-slate-950/80 text-amber-300 border border-amber-500/30' }}">
                        {{ $isUnlocked ? __('Acceso incluido') : __('Plan de pago') }}
                    </span>
                    <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between gap-2">
                        <span class="rounded-lg bg-slate-950/80 backdrop-blur px-2.5 py-1 text-[11px] font-medium text-indigo-300 border border-indigo-500/30 truncate">
                            {{ $course->category->name }}
                        </span>
                        <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-mono backdrop-blur bg-slate-950/75 shrink-0 {{ $levelBadge }}">
                            {{ __($course->level) }}
                        </span>
                    </div>
                </a>

                <div class="p-6 flex flex-col flex-1">
                    <h2 class="text-lg font-bold text-white group-hover:text-indigo-300 transition">
                        <a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a>
                    </h2>
                    <p class="mt-2 text-sm text-slate-400 line-clamp-3 flex-1">{{ $course->description }}</p>

                    @if ($course->techStackList())
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach (array_slice($course->techStackList(), 0, 4) as $tech)
                                <span class="rounded-md bg-slate-800 px-2 py-0.5 text-[11px] font-mono text-cyan-300">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                        <div>
                            <span class="block text-slate-300 font-medium">{{ $course->instructor }}</span>
                            <span>{{ __(':weeks sem · :hours h', ['weeks' => $course->duration_weeks, 'hours' => $course->hours]) }} &middot; ★ {{ $course->rating }}</span>
                        </div>
                        <div class="text-right">
                            <span class="block text-lg font-bold text-white font-mono">€{{ number_format($course->price, 0) }}</span>
                            <a href="{{ route('courses.show', $course) }}" class="text-indigo-400 hover:text-indigo-300 font-semibold">
                                {{ $isUnlocked ? __('Abrir curso') : __('Ver referencias') }} &rarr;
                            </a>
                        </div>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full surface-card p-10 sm:p-12 text-center">
                <p class="text-slate-300 font-medium">{{ __('No se encontraron cursos con esos filtros.') }}</p>
                <a href="{{ route('courses.index') }}" class="mt-4 inline-block text-sm text-indigo-400 hover:underline">{{ __('Limpiar filtros') }}</a>
            </div>
        @endforelse
    </div>

    <div class="mt-10">
        {{ $courses->links() }}
    </div>
</div>
@endsection
