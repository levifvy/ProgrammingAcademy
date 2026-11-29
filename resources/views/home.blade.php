@extends('layouts.plantilla')

@section('title', 'Academia de Machine Learning & IA')

@section('content')
<section class="relative overflow-hidden border-b border-slate-800/70">
    <div class="pointer-events-none absolute inset-0 bg-[radial-gradient(ellipse_at_top,_rgba(99,102,241,0.22),_transparent_55%),radial-gradient(ellipse_at_bottom_right,_rgba(6,182,212,0.14),_transparent_50%)]"></div>
    <div class="relative max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-20 lg:py-28">
        <div class="max-w-3xl">
            <div class="inline-flex items-center gap-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1 text-xs font-mono text-indigo-300 mb-6">
                <span class="h-2 w-2 rounded-full bg-cyan-400 animate-pulse"></span>
                <span>TENSOR ACADEMY &middot; MACHINE LEARNING &amp; DEEP LEARNING</span>
            </div>
            <h1 class="text-4xl sm:text-5xl lg:text-6xl font-extrabold tracking-tight text-white leading-[1.08]">
                Domina el <span class="bg-gradient-to-r from-indigo-400 via-violet-400 to-cyan-300 bg-clip-text text-transparent">Machine Learning</span> desde la teoría hasta producción.
            </h1>
            <p class="mt-6 text-lg text-slate-300 leading-relaxed max-w-2xl">
                Aprende PyTorch, Scikit-Learn, LLMs, Computer Vision y MLOps con proyectos reales, competiciones estilo benchmark y mentoría enfocada en ingeniería de IA.
            </p>
            <div class="mt-8 flex flex-wrap items-center gap-4">
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl bg-indigo-600 px-6 py-3.5 text-sm font-semibold text-white shadow-lg shadow-indigo-600/30 hover:bg-indigo-500 transition">
                    <span>Explorar Cursos ML</span>
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 7l5 5m0 0l-5 5m5-5H6"/>
                    </svg>
                </a>
                <a href="{{ route('categories.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-900/80 px-6 py-3.5 text-sm font-semibold text-slate-200 hover:border-indigo-400/60 hover:text-white transition">
                    Ver Rutas de Especialización
                </a>
                <a href="{{ route('games.index') }}"
                   class="inline-flex items-center gap-2 rounded-xl border border-cyan-500/30 bg-cyan-500/10 px-5 py-3.5 text-sm font-semibold text-cyan-300 hover:bg-cyan-500/20 transition">
                    Competiciones ML
                </a>
            </div>
        </div>

        <div class="mt-14 grid grid-cols-2 sm:grid-cols-4 gap-4">
            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur">
                <p class="text-3xl font-bold text-white font-mono">{{ $stats['courses'] }}</p>
                <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">Cursos Especializados</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur">
                <p class="text-3xl font-bold text-cyan-300 font-mono">{{ $stats['categories'] }}</p>
                <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">Áreas de IA &amp; ML</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur">
                <p class="text-3xl font-bold text-indigo-300 font-mono">{{ number_format($stats['students']) }}+</p>
                <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">Estudiantes Activos</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5 backdrop-blur">
                <p class="text-3xl font-bold text-violet-300 font-mono">{{ $stats['competitions'] }}</p>
                <p class="mt-1 text-xs uppercase tracking-wider text-slate-400">Retos &amp; Benchmarks</p>
            </div>
        </div>
    </div>
</section>

<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">Catálogo Destacado</p>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-white">Cursos de Machine Learning</h2>
        </div>
        <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
            Ver todos los cursos &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @forelse ($featuredCourses as $course)
            <article class="group flex flex-col rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-indigo-500/50 hover:bg-slate-900 transition">
                <div class="flex items-center justify-between gap-2 mb-4">
                    <span class="inline-flex items-center rounded-lg bg-indigo-500/15 px-2.5 py-1 text-xs font-medium text-indigo-300">
                        {{ $course->category->name }}
                    </span>
                    <span class="rounded-full border border-slate-700 px-2.5 py-0.5 text-[11px] font-mono text-slate-300">
                        {{ $course->level }}
                    </span>
                </div>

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
                    <span>{{ $course->duration_weeks }} semanas &middot; {{ $course->hours }}h</span>
                    <span class="text-base font-bold text-white font-mono">€{{ number_format($course->price, 0) }}</span>
                </div>
            </article>
        @empty
            <div class="col-span-full rounded-2xl border border-slate-800 bg-slate-900/60 p-8 text-center text-slate-400">
                Aún no hay cursos destacados.@can('admin') <a href="{{ route('courses.create') }}" class="text-indigo-400 underline">Crea el primero</a>.@endcan
            </div>
        @endforelse
    </div>
</section>

<section class="border-y border-slate-800/80 bg-slate-900/30">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
            <div>
                <p class="text-xs font-mono uppercase tracking-widest text-indigo-400">Especializaciones</p>
                <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-white">Rutas de Aprendizaje en IA</h2>
            </div>
            <a href="{{ route('categories.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
                Explorar rutas &rarr;
            </a>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
            @foreach ($categories as $category)
                <a href="{{ route('categories.show', $category) }}"
                   class="group rounded-2xl border border-slate-800 bg-slate-950/70 p-6 hover:border-cyan-500/40 transition">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-bold text-white group-hover:text-cyan-300 transition">{{ $category->name }}</h3>
                        <span class="rounded-full bg-slate-800 px-2.5 py-1 text-xs font-mono text-slate-300">
                            {{ $category->courses_count }} cursos
                        </span>
                    </div>
                    <p class="mt-3 text-sm text-slate-400 line-clamp-2">{{ $category->description }}</p>
                </a>
            @endforeach
        </div>
    </div>
</section>

@if ($topTeams->isNotEmpty())
<section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-emerald-400">Leaderboard ML</p>
            <h2 class="mt-2 text-2xl sm:text-3xl font-bold text-white">Top Equipos de Investigación</h2>
        </div>
        <a href="{{ route('results.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300 transition">
            Ver ranking completo &rarr;
        </a>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        @foreach ($topTeams as $index => $team)
            <a href="{{ route('teams.show', $team) }}"
               class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-indigo-500/50 transition">
                <div class="flex items-center justify-between mb-3">
                    <span class="font-mono text-xs px-2.5 py-1 rounded-full {{ $index === 0 ? 'bg-amber-500/20 text-amber-300' : 'bg-slate-800 text-slate-300' }}">
                        #{{ $index + 1 }} Ranking
                    </span>
                    <span class="font-mono text-sm font-bold text-emerald-400">{{ $team->score }} pts</span>
                </div>
                <h3 class="text-lg font-bold text-white">{{ $team->name }}</h3>
                <p class="text-xs text-indigo-300 mt-1">{{ $team->category->name }}</p>
                <div class="mt-4 flex items-center justify-between text-xs text-slate-400 pt-3 border-t border-slate-800">
                    <span>Precisión media: <strong class="text-slate-200">{{ $team->accuracy_avg }}%</strong></span>
                    <span>{{ $team->challenges_won }} retos ganados</span>
                </div>
            </a>
        @endforeach
    </div>
</section>
@endif
@endsection
