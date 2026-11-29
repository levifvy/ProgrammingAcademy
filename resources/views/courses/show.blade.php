@extends('layouts.plantilla')

@section('title', $course->name)

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12">
    <nav class="mb-6 text-xs text-slate-400 flex flex-wrap items-center gap-2">
        <a href="{{ route('home') }}" class="hover:text-white">Inicio</a>
        <span>/</span>
        <a href="{{ route('courses.index') }}" class="hover:text-white">Cursos ML</a>
        <span>/</span>
        <span class="text-indigo-300 break-words">{{ $course->name }}</span>
    </nav>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="lg:col-span-2 space-y-6 sm:space-y-8">
            <div class="surface-card overflow-hidden">
                <div class="relative aspect-[16/9] w-full overflow-hidden bg-slate-900">
                    <img src="{{ $course->imageUrl() }}" alt="{{ $course->name }}" class="h-full w-full object-cover">
                    <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/35 to-transparent"></div>
                    <div class="absolute top-4 right-4">
                        @if ($hasCourseAccess)
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-emerald-500/40 bg-emerald-500/20 backdrop-blur px-3 py-1 text-xs font-mono text-emerald-200">
                                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                                {{ $activePlanLabel }}
                            </span>
                        @else
                            <span class="inline-flex items-center gap-1.5 rounded-full border border-amber-500/40 bg-slate-950/85 backdrop-blur px-3 py-1 text-xs font-mono text-amber-300">
                                Solo Referencias &middot; Requiere Plan de Pago
                            </span>
                        @endif
                    </div>
                </div>

                <div class="p-5 sm:p-8">
                    <div class="flex flex-wrap items-center gap-2.5 sm:gap-3 mb-4">
                        <a href="{{ route('categories.show', $course->category) }}" class="rounded-lg bg-indigo-500/15 px-3 py-1 text-xs font-semibold text-indigo-300 hover:bg-indigo-500/25">
                            {{ $course->category->name }}
                        </a>
                        <span class="rounded-full border border-slate-700 px-3 py-1 text-xs font-mono text-cyan-300">{{ $course->level }}</span>
                        <span class="text-xs text-amber-300 font-mono">★ {{ $course->rating }}</span>
                        <span class="text-xs text-slate-400">{{ $course->students_count }} estudiantes</span>
                    </div>

                    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <h1 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight">{{ $course->name }}</h1>
                        @if ($hasCourseAccess)
                            <a href="{{ route('courses.content', $course) }}"
                               class="shrink-0 rounded-xl bg-emerald-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-emerald-500 transition shadow-lg shadow-emerald-950/40 text-center">
                                Abrir Aula Completa &rarr;
                            </a>
                        @endif
                    </div>

                    <p class="mt-4 text-sm sm:text-base text-slate-300 leading-relaxed">{{ $course->summary ?: $course->description }}</p>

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
                            <h2 class="text-xs font-mono uppercase tracking-wider text-slate-400 mb-2">Stack Tecnológico (Referencia)</h2>
                            <div class="flex flex-wrap gap-2">
                                @foreach ($course->techStackList() as $tech)
                                    <span class="rounded-lg border border-slate-700 bg-slate-950 px-3 py-1 text-xs font-mono text-cyan-300">{{ $tech }}</span>
                                @endforeach
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            @if ($course->learningOutcomesList() || $course->prerequisites)
                <div class="surface-card p-5 sm:p-8 space-y-5">
                    <div>
                        <span class="text-[11px] font-mono uppercase tracking-widest text-cyan-400">Referencia Académica</span>
                        <h2 class="mt-1 text-xl font-bold text-white">Qué aprenderás y Prerrequisitos</h2>
                    </div>

                    @if ($course->learningOutcomesList())
                        <ul class="grid grid-cols-1 sm:grid-cols-2 gap-3 text-sm text-slate-200">
                            @foreach ($course->learningOutcomesList() as $outcome)
                                <li class="flex items-start gap-2.5 rounded-xl border border-slate-800 bg-slate-950/60 p-3.5">
                                    <span class="text-emerald-400 font-bold shrink-0">&check;</span>
                                    <span>{{ $outcome }}</span>
                                </li>
                            @endforeach
                        </ul>
                    @endif

                    @if ($course->prerequisites)
                        <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4 text-xs sm:text-sm text-slate-300">
                            <span class="font-mono uppercase text-[11px] text-indigo-300 block mb-1">Prerrequisitos recomendados</span>
                            {{ $course->prerequisites }}
                        </div>
                    @endif
                </div>
            @endif

            @if ($hasCourseAccess)
                @if ($course->syllabusModules())
                    <div class="surface-card p-5 sm:p-8">
                        <div class="flex items-center justify-between gap-3 mb-5">
                            <h2 class="text-xl font-bold text-white">Temario Completo del Programa</h2>
                            <span class="rounded-full bg-emerald-500/15 border border-emerald-500/30 px-3 py-0.5 text-[11px] font-mono text-emerald-300">Desbloqueado</span>
                        </div>
                        <ol class="space-y-3">
                            @foreach ($course->syllabusModules() as $idx => $module)
                                <li class="flex items-start gap-3.5 sm:gap-4 rounded-xl border border-slate-800/80 bg-slate-950/60 p-4">
                                    <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-lg bg-indigo-500/20 font-mono text-xs font-bold text-indigo-300">
                                        {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                    </span>
                                    <span class="text-sm text-slate-200 leading-relaxed">{{ $module }}</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                @if ($course->detailedSections())
                    <div class="surface-card p-5 sm:p-8 space-y-6">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-mono uppercase tracking-widest text-emerald-400">Contenido Exclusivo de Suscriptores</span>
                                <h2 class="mt-1 text-xl font-bold text-white">Lecciones y Desarrollo Técnico</h2>
                            </div>
                            <a href="{{ route('courses.content', $course) }}" class="text-xs font-semibold text-cyan-300 hover:underline">
                                Ver en modo Aula &rarr;
                            </a>
                        </div>

                        <div class="space-y-5">
                            @foreach ($course->detailedSections() as $section)
                                <article class="rounded-2xl border border-slate-800 bg-slate-950/75 p-5 space-y-3">
                                    <h3 class="text-base sm:text-lg font-bold text-indigo-300">{{ $section['title'] }}</h3>
                                    <div class="text-sm text-slate-300 leading-relaxed whitespace-pre-line font-sans">{{ $section['body'] }}</div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @endif

                @if ($course->video_url)
                    <div class="surface-card p-5 sm:p-6">
                        <h2 class="text-lg font-bold text-white mb-4">Clase Introductoria en Vídeo</h2>
                        <div class="aspect-video overflow-hidden rounded-xl border border-slate-800">
                            <iframe class="w-full h-full" src="{{ $course->video_url }}" title="{{ $course->name }}" frameborder="0" allowfullscreen></iframe>
                        </div>
                    </div>
                @endif

                @if ($course->labResourcesList())
                    <div class="surface-card p-5 sm:p-8">
                        <h2 class="text-lg font-bold text-white mb-4">Notebooks, Datasets y Recursos de Laboratorio</h2>
                        <ul class="space-y-2.5 text-sm">
                            @foreach ($course->labResourcesList() as $resource)
                                <li class="flex items-center gap-3 rounded-xl border border-slate-800 bg-slate-950/70 px-4 py-3 text-slate-200">
                                    <span class="rounded-lg bg-cyan-500/15 px-2 py-0.5 text-[11px] font-mono text-cyan-300 shrink-0">LAB</span>
                                    <span class="break-words">{{ $resource }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            @else
                @if ($course->syllabusModules())
                    <div class="surface-card p-5 sm:p-8 space-y-4">
                        <div class="flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <span class="text-[11px] font-mono uppercase tracking-widest text-amber-400">Vista Previa de Referencia</span>
                                <h2 class="mt-1 text-xl font-bold text-white">Índice de Módulos ({{ count($course->syllabusModules()) }})</h2>
                            </div>
                            <span class="rounded-full border border-amber-500/30 bg-amber-500/10 px-3 py-1 text-[11px] font-mono text-amber-300">
                                Contenido bloqueado
                            </span>
                        </div>

                        <ol class="space-y-2.5">
                            @foreach ($course->syllabusModules() as $idx => $module)
                                <li class="flex items-center justify-between gap-3 rounded-xl border border-slate-800/80 bg-slate-950/60 px-4 py-3 text-sm text-slate-300">
                                    <div class="flex items-center gap-3 min-w-0">
                                        <span class="flex h-6 w-6 shrink-0 items-center justify-center rounded-md bg-slate-800 font-mono text-[11px] text-slate-400">
                                            {{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}
                                        </span>
                                        <span class="truncate">{{ $module }}</span>
                                    </div>
                                    <span class="text-[11px] font-mono text-amber-300 shrink-0">Solo plan de pago</span>
                                </li>
                            @endforeach
                        </ol>
                    </div>
                @endif

                <div class="rounded-3xl border border-amber-500/35 bg-gradient-to-br from-slate-900/95 via-indigo-950/40 to-slate-900/95 p-6 sm:p-8 shadow-2xl shadow-black/40 space-y-5">
                    <div class="flex items-start gap-4">
                        <div class="flex h-11 w-11 items-center justify-center rounded-2xl border border-amber-500/40 bg-amber-500/15 text-amber-300 shrink-0">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"/>
                            </svg>
                        </div>
                        <div>
                            <span class="text-xs font-mono uppercase tracking-widest text-amber-300">Contenido Completo Restringido</span>
                            <h2 class="mt-1 text-xl sm:text-2xl font-extrabold text-white">Activa un plan de pago para acceder a las lecciones, vídeo y notebooks</h2>
                            <p class="mt-2 text-sm text-slate-300 leading-relaxed">
                                Los usuarios sin suscripción solo pueden consultar las referencias generales del curso. Adquiere este curso individual o suscríbete a un <strong>Plan Pro Mensual / Anual</strong> para desbloquear todo el material práctico de Tensor Academy.
                            </p>
                        </div>
                    </div>

                    <div class="flex flex-col sm:flex-row flex-wrap gap-3 pt-2">
                        <a href="{{ route('checkout.plan', 'monthly') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-indigo-500/45 bg-indigo-500/15 px-5 py-3 text-xs sm:text-sm font-semibold text-indigo-200 hover:bg-indigo-600 hover:text-white transition">
                            Plan Pro Mensual (€35/mes) &rarr;
                        </a>
                        <a href="{{ route('checkout.plan', 'annual') }}"
                           class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-3 text-xs sm:text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/25">
                            Plan Pro Anual (€350/año) &rarr;
                        </a>
                        <a href="{{ route('plans') }}"
                           class="inline-flex items-center justify-center rounded-xl border border-slate-700 bg-slate-950 px-5 py-3 text-xs sm:text-sm font-semibold text-slate-300 hover:text-white transition">
                            Comparar Planes
                        </a>
                    </div>
                </div>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-24">
            <div x-data="{ plan: 'single', prices: { single: '€{{ number_format($course->price, 0) }}', monthly: '€35/mes', annual: '€350/año' } }"
                 class="rounded-2xl border border-indigo-500/30 bg-slate-900/90 backdrop-blur-md p-5 sm:p-6 shadow-xl shadow-indigo-950/30">
                <div class="flex items-baseline justify-between gap-3 mb-4">
                    <span class="text-sm font-semibold text-indigo-300">
                        {{ $hasCourseAccess ? 'Acceso Activo al Curso' : 'Matrícula con Stripe Simulator' }}
                    </span>
                    <span class="text-2xl sm:text-3xl font-extrabold text-white font-mono shrink-0" x-text="prices[plan]">€{{ number_format($course->price, 0) }}</span>
                </div>

                @if ($hasCourseAccess)
                    <p class="text-xs text-emerald-300 mb-4">
                        Tu cuenta dispone de <strong>{{ $activePlanLabel }}</strong>. Ya tienes desbloqueado el contenido técnico, la clase en vídeo y los notebooks.
                    </p>
                    <a href="{{ route('courses.content', $course) }}"
                       class="mb-5 block w-full rounded-xl bg-emerald-600 px-4 py-3 text-center text-sm font-semibold text-white hover:bg-emerald-500 transition">
                        Entrar al Aula del Curso &rarr;
                    </a>
                @else
                    <p class="text-xs text-slate-400 mb-5">Completa tu pago en el simulador oficial de Stripe (sin cargos reales) para desbloquear al instante todo el contenido del curso.</p>
                @endif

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
                <div class="surface-card p-5 flex items-center justify-between gap-3">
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
                <div class="surface-card p-5 sm:p-6">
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
