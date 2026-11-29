@extends('layouts.plantilla')

@section('title', $course->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <nav class="mb-6 text-xs text-slate-400 flex items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-white">Inicio</a>
        <span>/</span>
        <a href="{{ route('courses.index') }}" class="hover:text-white">Cursos ML</a>
        <span>/</span>
        <span class="text-indigo-300">{{ $course->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-8">
                <div class="flex flex-wrap items-center gap-3 mb-4">
                    <a href="{{ route('categories.show', $course->category) }}" class="rounded-lg bg-indigo-500/15 px-3 py-1 text-xs font-semibold text-indigo-300 hover:bg-indigo-500/25">
                        {{ $course->category->name }}
                    </a>
                    <span class="rounded-full border border-slate-700 px-3 py-1 text-xs font-mono text-cyan-300">{{ $course->level }}</span>
                    <span class="text-xs text-amber-300 font-mono">★ {{ $course->rating }}</span>
                    <span class="text-xs text-slate-400">{{ $course->students_count }} estudiantes</span>
                </div>

                <h1 class="text-3xl sm:text-4xl font-extrabold text-white leading-tight">{{ $course->name }}</h1>
                <p class="mt-4 text-slate-300 leading-relaxed">{{ $course->description }}</p>

                <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-4 pt-6 border-t border-slate-800">
                    <div>
                        <span class="block text-xs text-slate-400">Instructor</span>
                        <span class="text-sm font-semibold text-white">{{ $course->instructor }}</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400">Duración</span>
                        <span class="text-sm font-semibold text-white">{{ $course->duration_weeks }} semanas</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400">Carga práctica</span>
                        <span class="text-sm font-semibold text-white">{{ $course->hours }} horas</span>
                    </div>
                    <div>
                        <span class="block text-xs text-slate-400">Inversión</span>
                        <span class="text-sm font-bold text-cyan-300 font-mono">€{{ number_format($course->price, 2) }}</span>
                    </div>
                </div>

                @if ($course->techStackList())
                    <div class="mt-6">
                        <h2 class="text-xs font-mono uppercase tracking-wider text-slate-400 mb-2">Stack Tecnológico</h2>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($course->techStackList() as $tech)
                                <span class="rounded-lg border border-slate-700 bg-slate-950 px-3 py-1 text-xs font-mono text-cyan-300">{{ $tech }}</span>
                            @endforeach
                        </div>
                    </div>
                @endif
            </div>

            @if ($course->syllabusModules())
                <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-8">
                    <h2 class="text-xl font-bold text-white mb-5">Temario del Programa</h2>
                    <ol class="space-y-3">
                        @foreach ($course->syllabusModules() as $idx => $module)
                            <li class="flex items-start gap-4 rounded-xl border border-slate-800/80 bg-slate-950/60 p-4">
                                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-indigo-500/20 font-mono text-xs font-bold text-indigo-300">
                                    {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                </span>
                                <span class="text-sm text-slate-200 leading-relaxed">{{ $module }}</span>
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if ($course->video_url)
                <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                    <h2 class="text-lg font-bold text-white mb-4">Clase Introductoria</h2>
                    <div class="aspect-video overflow-hidden rounded-xl border border-slate-800">
                        <iframe class="w-full h-full" src="{{ $course->video_url }}" title="{{ $course->name }}" frameborder="0" allowfullscreen></iframe>
                    </div>
                </div>
            @endif
        </div>

        <aside class="space-y-6">
            <div x-data="{ plan: 'single', prices: { single: '€{{ number_format($course->price, 0) }}', monthly: '€35/mes', annual: '€350/año' } }"
                 class="rounded-2xl border border-indigo-500/30 bg-slate-900/90 p-6 shadow-xl shadow-indigo-950/30">
                <div class="flex items-baseline justify-between mb-4">
                    <span class="text-sm font-semibold text-indigo-300">Matrícula con Stripe Simulator</span>
                    <span class="text-3xl font-extrabold text-white font-mono" x-text="prices[plan]">€{{ number_format($course->price, 0) }}</span>
                </div>
                <p class="text-xs text-slate-400 mb-5">Completa tu inscripción en el simulador oficial de Stripe (sin cargos reales) y queda matriculado al instante.</p>

                <form action="{{ route('checkout.course', $course) }}" method="POST" class="space-y-4">
                    @csrf
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Nombre completo</label>
                        <input type="text" name="student_name" required value="{{ old('student_name', auth()->user()?->name) }}" placeholder="Tu nombre"
                               class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Correo electrónico</label>
                        <input type="email" name="student_email" required value="{{ old('student_email', auth()->user()?->email) }}" placeholder="tu@email.com"
                               class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    </div>
                    <div>
                        <label class="block text-xs font-medium text-slate-300 mb-1">Modalidad</label>
                        <select name="plan" x-model="plan" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                            <option value="single">Curso individual (€{{ number_format($course->price, 0) }})</option>
                            <option value="monthly">Plan Pro Mensual (€35/mes)</option>
                            <option value="annual">Plan Pro Anual (€350/año)</option>
                        </select>
                    </div>
                    <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/25">
                        Pagar con Stripe Simulator &rarr;
                    </button>
                </form>
            </div>

            @can('admin')
                <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-5 flex items-center justify-between gap-3">
                    <a href="{{ route('courses.edit', $course) }}" class="flex-1 rounded-xl border border-slate-700 bg-slate-800/80 px-4 py-2.5 text-center text-xs font-semibold text-slate-200 hover:text-white">
                        Editar curso
                    </a>
                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="flex-1" onsubmit="return confirm('¿Eliminar el curso {{ $course->name }}?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="w-full rounded-xl border border-rose-500/40 bg-rose-500/10 px-4 py-2.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                            Eliminar
                        </button>
                    </form>
                </div>
            @endcan

            @if ($relatedCourses->isNotEmpty())
                <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                    <h3 class="text-sm font-bold text-white mb-4">Cursos relacionados</h3>
                    <div class="space-y-3">
                        @foreach ($relatedCourses as $rel)
                            <a href="{{ route('courses.show', $rel) }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 hover:border-indigo-500/40 transition">
                                <p class="text-sm font-semibold text-white">{{ $rel->name }}</p>
                                <p class="text-xs text-slate-400 mt-1">{{ $rel->level }} &middot; {{ $rel->duration_weeks }} semanas</p>
                            </a>
                        @endforeach
                    </div>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
