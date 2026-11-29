@extends('layouts.plantilla')

@section('title', __('Todos los Cursos'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4 mb-8">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Listado Completo') }}</p>
            <h1 class="mt-1 text-3xl font-extrabold text-white">{{ __('Todos los Cursos de Tensor Academy') }}</h1>
        </div>
        <a href="{{ route('courses.index') }}" class="text-sm font-semibold text-indigo-400 hover:text-indigo-300">{{ __('Ir al buscador') }} &rarr;</a>
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-slate-900/60">
        <table class="min-w-full divide-y divide-slate-800 text-sm">
            <thead class="bg-slate-900 text-xs uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-6 py-4 text-left">{{ __('Curso') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Especialización') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Nivel') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Duración') }}</th>
                    <th class="px-6 py-4 text-right">{{ __('Precio') }}</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @foreach ($courses as $course)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4 font-semibold text-white">
                            <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-300">{{ $course->name }}</a>
                        </td>
                        <td class="px-6 py-4 text-slate-300">{{ $course->category->name }}</td>
                        <td class="px-6 py-4"><span class="rounded-full bg-slate-800 px-2.5 py-0.5 text-xs font-mono text-cyan-300">{{ __($course->level) }}</span></td>
                        <td class="px-6 py-4 text-slate-400">{{ __(':weeks semanas (:hours h)', ['weeks' => $course->duration_weeks, 'hours' => $course->hours]) }}</td>
                        <td class="px-6 py-4 text-right font-mono font-bold text-white">€{{ number_format($course->price, 2) }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
