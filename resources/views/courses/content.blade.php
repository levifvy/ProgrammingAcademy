@extends('layouts.plantilla')

@section('title', __('Aula') . ' — ' . $course->name)

@section('content')
<div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12 space-y-8">
    <div class="flex flex-wrap items-center justify-between gap-3">
        <a href="{{ route('courses.show', $course) }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">
            &larr; {{ __('Volver a la ficha del curso') }}
        </a>
        <span class="rounded-full border border-emerald-500/40 bg-emerald-500/15 px-3 py-1 text-xs font-mono text-emerald-300">
            {{ $activePlanLabel }}
        </span>
    </div>

    <div class="surface-card overflow-hidden">
        <div class="keep-dark relative aspect-[21/9] w-full overflow-hidden bg-slate-900">
            <img src="{{ $course->imageUrl() }}" alt="{{ $course->name }}" class="h-full w-full object-cover">
            <div class="absolute inset-0 bg-gradient-to-t from-slate-950 via-slate-950/45 to-transparent"></div>
            <div class="absolute bottom-4 left-5 right-5 sm:bottom-6 sm:left-8 sm:right-8">
                <span class="rounded-lg bg-indigo-500/25 border border-indigo-400/30 px-2.5 py-1 text-xs font-medium text-indigo-200">
                    {{ $course->category->name }}
                </span>
                <h1 class="mt-2.5 text-2xl sm:text-4xl font-extrabold text-white">{{ $course->name }}</h1>
                <p class="mt-1 text-xs sm:text-sm text-slate-300">{{ __('Instructor: :instructor · :weeks semanas (:hours h)', ['instructor' => $course->instructor, 'weeks' => $course->duration_weeks, 'hours' => $course->hours]) }}</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8 items-start">
        <div class="lg:col-span-2 space-y-6">
            @if ($course->detailedSections())
                @foreach ($course->detailedSections() as $idx => $section)
                    <section id="seccion-{{ $idx + 1 }}" class="surface-card p-5 sm:p-8 space-y-3">
                        <span class="text-[11px] font-mono uppercase tracking-widest text-cyan-400">{{ __('Lección :num', ['num' => str_pad($idx + 1, 2, '0', STR_PAD_LEFT)]) }}</span>
                        <h2 class="text-xl font-bold text-white">{{ $section['title'] }}</h2>
                        <div class="text-sm sm:text-base text-slate-300 leading-relaxed whitespace-pre-line">{{ $section['body'] }}</div>
                    </section>
                @endforeach
            @endif

            @if ($course->video_url)
                <section class="surface-card p-5 sm:p-6">
                    <h2 class="text-lg font-bold text-white mb-4">{{ __('Clase Grabada del Programa') }}</h2>
                    <div class="aspect-video overflow-hidden rounded-xl border border-slate-800">
                        <iframe class="w-full h-full" src="{{ $course->video_url }}" title="{{ $course->name }}" frameborder="0" allowfullscreen></iframe>
                    </div>
                </section>
            @endif
        </div>

        <aside class="space-y-6 lg:sticky lg:top-24">
            @if ($course->syllabusModules())
                <div class="surface-card p-5 sm:p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-4">{{ __('Módulos del Curso') }}</h2>
                    <ol class="space-y-2.5 text-xs">
                        @foreach ($course->syllabusModules() as $idx => $module)
                            <li class="rounded-xl border border-slate-800 bg-slate-950/70 p-3 text-slate-200">
                                <span class="font-mono text-indigo-300 mr-1.5">{{ str_pad($idx + 1, 2, '0', STR_PAD_LEFT) }}.</span>
                                {{ $module }}
                            </li>
                        @endforeach
                    </ol>
                </div>
            @endif

            @if ($course->labResourcesList())
                <div class="surface-card p-5 sm:p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-cyan-300 mb-4">{{ __('Notebooks y Recursos') }}</h2>
                    <ul class="space-y-2.5 text-xs">
                        @foreach ($course->labResourcesList() as $resource)
                            <li class="rounded-xl border border-slate-800 bg-slate-950/70 p-3 text-slate-200 break-words">
                                {{ $resource }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </aside>
    </div>
</div>
@endsection
