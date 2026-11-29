@extends('layouts.plantilla')

@section('title', __('Academia de Machine Learning & IA'))

@section('content')
<section class="relative overflow-hidden border-b border-slate-800/70">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(99,102,241,0.22),_transparent_55%),radial-gradient(ellipse_at_bottom_right,_rgba(6,182,212,0.14),_transparent_50%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-8 items-center">
            <div class="lg:col-span-7">
                <div class="inline-flex items-center gap-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1 text-[11px] sm:text-xs font-mono text-indigo-300 mb-6">
                    <span class="h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
                    <span>TENSOR ACADEMY &middot; MACHINE LEARNING &amp; DEEP LEARNING</span>
                </div>
                <h1 class="text-3xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.08]">
                    {!! __('Domina el :highlight desde la teoría hasta producción.', [
                        'highlight' => '<span class="bg-gradient-to-r from-indigo-600 via-violet-600 to-cyan-600 dark:from-indigo-400 dark:via-violet-400 dark:to-cyan-300 bg-clip-text text-transparent">Machine Learning</span>',
                    ]) !!}
                </h1>
                <p class="mt-5 sm:mt-6 text-base sm:text-lg text-slate-300 leading-relaxed max-w-2xl">
                    {{ __('Aprende PyTorch, Scikit-Learn, LLMs, Computer Vision y MLOps con proyectos reales, competiciones estilo benchmark y mentoría enfocada en ingeniería de IA.') }}
                </p>
                <div class="mt-8 flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-3 sm:gap-4">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 transition">
                        <span>{{ __('Explorar Cursos ML') }}</span>
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                        </svg>
                    </a>
                    <a href="{{ route('categories.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-6 py-3.5 text-sm font-semibold text-slate-200 hover:border-indigo-400/60 hover:text-white transition">
                        {{ __('Ver Rutas de Especialización') }}
                    </a>
                    <a href="{{ route('games.index') }}"
                       class="inline-flex items-center justify-center gap-2 rounded-xl border border-cyan-500/30 bg-cyan-500/10 px-5 py-3.5 text-sm font-semibold text-cyan-300 hover:bg-cyan-500/20 transition">
                        {{ __('Competiciones ML') }}
                    </a>
                </div>
            </div>

            <div class="lg:col-span-5">
                <div class="surface-card p-6 sm:p-7 border-indigo-500/30 relative overflow-hidden">
                    <div aria-hidden="true" class="pointer-events-none absolute -top-16 -right-16 h-40 w-40 rounded-full bg-cyan-500/15 blur-2xl"></div>
                    <div class="flex items-center justify-between gap-2 pb-4 border-b border-slate-800">
                        <div>
                            <span class="text-[11px] font-mono uppercase tracking-widest text-cyan-400">{{ __('Resumen Tensor Lab') }}</span>
                            <h2 class="text-base font-bold text-white mt-0.5">{{ __('Ecosistema de Entrenamiento') }}</h2>
                        </div>
                        <span class="rounded-full bg-emerald-500/15 border border-emerald-500/30 px-2.5 py-0.5 text-[11px] font-mono text-emerald-300">{{ __('Arena en Vivo') }}</span>
                    </div>

                    <div class="mt-4 space-y-2.5 text-xs">
                        <div class="rounded-xl border border-slate-800 bg-slate-950/75 p-3 flex items-center justify-between gap-3">
                            <span class="font-semibold text-white">PyTorch &amp; Deep Learning</span>
                            <span class="font-mono text-indigo-300">CUDA / Transformers</span>
                        </div>
                        <div class="rounded-xl border border-slate-800 bg-slate-950/75 p-3 flex items-center justify-between gap-3">
                            <span class="font-semibold text-white">{{ __('LLMs, RAG y Agentes') }}</span>
                            <span class="font-mono text-cyan-300">LoRA / vLLM / Qdrant</span>
                        </div>
                        <div class="rounded-xl border border-slate-800 bg-slate-950/75 p-3 flex items-center justify-between gap-3">
                            <span class="font-semibold text-white">{{ __('MLOps en Producción') }}</span>
                            <span class="font-mono text-emerald-300">Docker / MLflow / K8s</span>
                        </div>
                    </div>

                    <div class="mt-5 pt-4 border-t border-slate-800 flex items-center justify-between gap-3 text-xs">
                        @auth
                            <span class="text-slate-400">{{ __('Sesión activa:') }} <strong class="text-white">{{ auth()->user()->name }}</strong></span>
                            <a href="{{ route('dashboard') }}" class="font-semibold text-cyan-300 hover:text-cyan-200">{{ __('Ir a Mi Panel') }} &rarr;</a>
                        @else
                            <span class="text-slate-400">{{ __('Únete gratis y sube tus proyectos') }}</span>
                            <a href="{{ route('register') }}" class="font-semibold text-indigo-300 hover:text-indigo-200">{{ __('Crear Cuenta') }} &rarr;</a>
                        @endauth
                    </div>
                </div>
            </div>
        </div>

        <div class="mt-12 sm:mt-14 grid grid-cols-2 lg:grid-cols-4 gap-3.5 sm:gap-4">
            <div class="surface-card p-4 sm:p-5">
                <p class="text-2xl sm:text-3xl font-bold text-white font-mono">{{ $stats['courses'] }}</p>
                <p class="mt-1 text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">{{ __('Cursos Especializados') }}</p>
            </div>
            <div class="surface-card p-4 sm:p-5">
                <p class="text-2xl sm:text-3xl font-bold text-cyan-300 font-mono">{{ $stats['categories'] }}</p>
                <p class="mt-1 text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">{{ __('Áreas de IA & ML') }}</p>
            </div>
            <div class="surface-card p-4 sm:p-5">
                <p class="text-2xl sm:text-3xl font-bold text-indigo-300 font-mono">{{ number_format($stats['students']) }}+</p>
                <p class="mt-1 text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">{{ __('Estudiantes Activos') }}</p>
            </div>
            <div class="surface-card p-4 sm:p-5">
                <p class="text-2xl sm:text-3xl font-bold text-violet-300 font-mono">{{ $stats['competitions'] }}</p>
                <p class="mt-1 text-[11px] sm:text-xs uppercase tracking-wider text-slate-400">{{ __('Retos & Benchmarks') }}</p>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Catálogo Destacado') }}</p>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-white">{{ __('Cursos de Machine Learning') }}</h2>
        </div>
        <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
            {{ __('Ver todos los cursos') }} &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($featuredCourses as $course)
            @php
                $levelBadge = match ($course->level) {
                    'Beginner' => 'border-emerald-500/30 bg-emerald-500/10 text-emerald-300',
                    'Intermediate' => 'border-cyan-500/30 bg-cyan-500/10 text-cyan-300',
                    default => 'border-violet-500/30 bg-violet-500/10 text-violet-300',
                };
            @endphp
            <article class="group surface-card-hover flex flex-col overflow-hidden">
                <a href="{{ route('courses.show', $course) }}" class="keep-dark relative block aspect-[16/9] w-full overflow-hidden bg-slate-900">
                    <img src="{{ $course->imageUrl() }}" alt="{{ $course->name }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-500">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950/90 via-slate-950/20 to-transparent"></div>
                    <div class="absolute bottom-3 left-4 right-4 flex items-center justify-between gap-2">
                        <span class="inline-flex items-center rounded-lg bg-slate-950/80 backdrop-blur px-2.5 py-1 text-[11px] font-medium text-indigo-300 border border-indigo-500/30">
                            {{ $course->category->name }}
                        </span>
                        <span class="rounded-full border px-2.5 py-0.5 text-[11px] font-mono backdrop-blur bg-slate-950/75 {{ $levelBadge }}">
                            {{ __($course->level) }}
                        </span>
                    </div>
                </a>

                <div class="p-6 flex flex-col flex-1">
                    <h3 class="text-lg font-bold text-white group-hover:text-indigo-300 transition leading-snug">
                        <a href="{{ route('courses.show', $course) }}">{{ $course->name }}</a>
                    </h3>
                    <p class="mt-2.5 text-sm text-slate-400 line-clamp-3 flex-1">
                        {{ $course->description }}
                    </p>

                    @if ($course->techStackList())
                        <div class="mt-4 flex flex-wrap gap-1.5">
                            @foreach (array_slice($course->techStackList(), 0, 4) as $tech)
                                <span class="rounded-md bg-slate-800/90 px-2 py-0.5 text-[11px] font-mono text-cyan-300">{{ $tech }}</span>
                            @endforeach
                        </div>
                    @endif

                    <div class="mt-6 pt-4 border-t border-slate-800 flex items-center justify-between text-xs text-slate-400">
                        <span>{{ __(':weeks semanas · :hours h', ['weeks' => $course->duration_weeks, 'hours' => $course->hours]) }}</span>
                        <span class="text-base font-bold text-white font-mono">€{{ number_format($course->price, 0) }}</span>
                    </div>
                </div>
            </article>
        @empty
            <div class="col-span-full surface-card p-8 text-center text-slate-400">
                {{ __('Aún no hay cursos destacados.') }}@can('admin') <a href="{{ route('courses.create') }}" class="text-indigo-400 underline">{{ __('Crea el primero') }}</a>.@endcan
            </div>
        @endforelse
    </div>
</section>

<section class="border-y border-slate-800/80 bg-slate-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10">
            <div>
                <p class="text-xs font-mono uppercase tracking-widest text-indigo-400">{{ __('Especializaciones') }}</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-white">{{ __('Rutas de Aprendizaje en IA') }}</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
                {{ __('Explorar rutas') }} &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($categories as $category)
                <a href="{{ route('categories.show', $category) }}"
                   class="group surface-card-hover p-6 block">
                    <div class="flex items-center justify-between gap-2">
                        <h3 class="text-base font-bold text-white group-hover:text-cyan-300 transition">{{ $category->name }}</h3>
                        <span class="rounded-full bg-slate-800 px-2.5 py-1 text-xs font-mono text-slate-300 shrink-0">
                            {{ __(':count cursos', ['count' => $category->courses_count]) }}
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-slate-400 line-clamp-2">{{ $category->description }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($topTeams->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-emerald-400">{{ __('Leaderboard ML') }}</p>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-white">{{ __('Top Equipos de Investigación') }}</h2>
        </div>
        <a href="{{ route('results.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
            {{ __('Ver ranking completo') }} &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($topTeams as $index => $team)
            <a href="{{ route('teams.show', $team) }}"
               class="surface-card-hover p-6 block">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-mono text-xs px-2.5 py-1 rounded-full {{ $index === 0 ? 'bg-amber-500/20 text-amber-300' : 'bg-slate-800 text-slate-300' }}">
                        #{{ $index + 1 }} {{ __('Ranking') }}
                    </span>
                    <span class="font-mono text-sm font-bold text-emerald-400">{{ $team->score }} pts</span>
                </div>
                <h3 class="text-lg font-bold text-white">{{ $team->name }}</h3>
                <p class="text-xs text-indigo-300 mt-1">{{ $team->category->name }}</p>
                <div class="mt-4 flex items-center justify-between text-xs text-slate-400 pt-3 border-t border-slate-800">
                    <span>{{ __('Precisión media:') }} <strong class="text-slate-200">{{ $team->accuracy_avg }}%</strong></span>
                    <span>{{ __(':count retos ganados', ['count' => $team->challenges_won]) }}</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection
