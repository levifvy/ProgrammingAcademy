@extends('layouts.plantilla')

@section('title', __('Nuevo Curso ML'))

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
    <h1 class="text-3xl font-extrabold text-white mb-2">{{ __('Crear Curso de Machine Learning') }}</h1>
    <p class="text-sm text-slate-400 mb-8">{{ __('Agrega un nuevo programa con portada realista y contenido técnico para suscriptores.') }}</p>

    <form action="{{ route('courses.store') }}" method="POST" enctype="multipart/form-data" class="space-y-6 surface-card p-6 sm:p-8">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Nombre del Curso') }}</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="{{ __('Ej. Generative AI con PyTorch y Diffusers') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Especialización') }}</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Nivel') }}</label>
                <select name="level" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('level', 'Intermediate') === $lvl)>{{ __($lvl) }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Instructor') }}</label>
                <input type="text" name="instructor" required value="{{ old('instructor', 'Levi Flores') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Precio (€)') }}</label>
                <input type="number" step="0.01" min="0" name="price" required value="{{ old('price', 59) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Semanas') }}</label>
                <input type="number" min="1" max="52" name="duration_weeks" required value="{{ old('duration_weeks', 8) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Horas totales') }}</label>
                <input type="number" min="1" max="500" name="hours" required value="{{ old('hours', 48) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Imagen de portada personalizada (opcional)') }}</label>
                <input type="file" name="image_file" accept="image/jpeg,image/png,image/webp"
                       class="block w-full text-xs text-slate-300 file:mr-3 file:rounded-xl file:border-0 file:bg-indigo-600/20 file:px-4 file:py-2 file:text-xs file:font-semibold file:text-indigo-300 hover:file:bg-indigo-600 hover:file:text-white">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Stack Tecnológico (separado por comas)') }}</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack', 'Python, PyTorch, Scikit-Learn') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Descripción corta (referencia pública)') }}</label>
                <textarea name="description" rows="3" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Resumen de referencia') }}</label>
                <textarea name="summary" rows="2" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('summary') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Prerrequisitos') }}</label>
                <input type="text" name="prerequisites" value="{{ old('prerequisites') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Resultados de aprendizaje (uno por línea)') }}</label>
                <textarea name="learning_outcomes" rows="3" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('learning_outcomes') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Temario (un módulo por línea)') }}</label>
                <textarea name="syllabus" rows="4" placeholder="{{ __('Módulo 1: ...') }}&#10;{{ __('Módulo 2: ...') }}"
                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('syllabus') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Contenido detallado para suscriptores (usa "## Título" para secciones)') }}</label>
                <textarea name="detailed_content" rows="6" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('detailed_content') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Recursos y Notebooks de laboratorio (uno por línea)') }}</label>
                <textarea name="lab_resources" rows="3" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('lab_resources') }}</textarea>
            </div>

            <div class="sm:col-span-2 flex items-center gap-3">
                <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', true))
                       class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-indigo-600">
                <label for="is_featured" class="text-sm text-slate-300">{{ __('Destacar este curso en la página de inicio') }}</label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('courses.index') }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300 hover:text-white">{{ __('Cancelar') }}</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">{{ __('Guardar Curso') }}</button>
        </div>
    </form>
</div>
@endsection
