@extends('layouts.plantilla')

@section('title', __('Editar') . ' ' . $course->name)

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <h1 class="text-3xl font-extrabold text-white mb-2">{{ __('Editar Curso ML') }}</h1>
    <p class="text-sm text-slate-400 mb-8">{{ $course->name }}</p>

    <form action="{{ route('courses.update', $course) }}" method="POST" enctype="multipart/form-data" class="space-y-6 surface-card p-6 sm:p-8">
        @csrf
        @method('PUT')
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Nombre del Curso') }}</label>
                <input type="text" name="name" required value="{{ old('name', $course->name) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Especialización') }}</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id', $course->category_id) == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Nivel') }}</label>
                <select name="level" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('level', $course->level) === $lvl)>{{ __($lvl) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Instructor') }}</label>
                <input type="text" name="instructor" required value="{{ old('instructor', $course->instructor) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Precio (€)') }}</label>
                <input type="number" step="0.01" min="0" name="price" required value="{{ old('price', $course->price) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Semanas') }}</label>
                <input type="number" min="1" max="52" name="duration_weeks" required value="{{ old('duration_weeks', $course->duration_weeks) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Horas totales') }}</label>
                <input type="number" min="1" max="500" name="hours" required value="{{ old('hours', $course->hours) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2 space-y-3">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300">{{ __('Portada actual y reemplazo opcional') }}</label>
                <img src="{{ $course->imageUrl() }}" alt="{{ $course->name }}" class="h-32 w-56 rounded-xl object-cover border border-slate-800">
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-300 file:mr-3 file:rounded-xl file:border-0 file:bg-indigo-600/20 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-indigo-300 hover:file:bg-indigo-600 hover:file:text-white">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Stack Tecnológico') }}</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack', $course->tech_stack) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Descripción') }}</label>
                <textarea name="description" rows="3" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('description', $course->description) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Resumen de referencia') }}</label>
                <textarea name="summary" rows="2" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('summary', $course->summary) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Prerrequisitos') }}</label>
                <input type="text" name="prerequisites" value="{{ old('prerequisites', $course->prerequisites) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Resultados de aprendizaje (uno por línea)') }}</label>
                <textarea name="learning_outcomes" rows="3" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('learning_outcomes', $course->learning_outcomes) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Temario') }}</label>
                <textarea name="syllabus" rows="4" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('syllabus', $course->syllabus) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Contenido detallado para suscriptores') }}</label>
                <textarea name="detailed_content" rows="6" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('detailed_content', $course->detailed_content) }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Recursos y Notebooks de laboratorio') }}</label>
                <textarea name="lab_resources" rows="3" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('lab_resources', $course->lab_resources) }}</textarea>
            </div>

            <div class="sm:col-span-2 flex items-center gap-3">
                <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', $course->is_featured))
                       class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-indigo-600">
                <label for="is_featured" class="text-sm text-slate-300">{{ __('Destacar este curso en la página de inicio') }}</label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('courses.show', $course) }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300 hover:text-white">{{ __('Cancelar') }}</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">{{ __('Actualizar Curso') }}</button>
        </div>
    </form>
</div>
@endsection
