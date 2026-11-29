@extends('layouts.plantilla')

@section('title', 'Nuevo Curso ML')

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <h1 class="text-3xl font-extrabold text-white mb-2">Crear Curso de Machine Learning</h1>
    <p class="text-sm text-slate-400 mb-8">Agrega un nuevo programa al catálogo de Tensor Academy.</p>

    <form action="{{ route('courses.store') }}" method="POST" class="space-y-6 rounded-2xl border border-slate-800 bg-slate-900/70 p-8">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nombre del Curso</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ej. Generative AI con PyTorch y Diffusers"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Especialización</label>
                <select name="category_id" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @foreach ($categories as $category)
                        <option value="{{ $category->id }}" @selected(old('category_id') == $category->id)>{{ $category->name }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Nivel</label>
                <select name="level" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
                    @foreach (['Beginner', 'Intermediate', 'Advanced'] as $lvl)
                        <option value="{{ $lvl }}" @selected(old('level', 'Intermediate') === $lvl)>{{ $lvl }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Instructor</label>
                <input type="text" name="instructor" required value="{{ old('instructor', 'Levi Flores') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Precio (€)</label>
                <input type="number" step="0.01" min="0" name="price" required value="{{ old('price', 59) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Semanas</label>
                <input type="number" min="1" max="52" name="duration_weeks" required value="{{ old('duration_weeks', 8) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Horas totales</label>
                <input type="number" min="1" max="500" name="hours" required value="{{ old('hours', 48) }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Stack Tecnológico (separado por comas)</label>
                <input type="text" name="tech_stack" value="{{ old('tech_stack', 'Python, PyTorch, Scikit-Learn') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Descripción</label>
                <textarea name="description" rows="4" required class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('description') }}</textarea>
            </div>

            <div class="sm:col-span-2">
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">Temario (un módulo por línea)</label>
                <textarea name="syllabus" rows="5" placeholder="Módulo 1: ...&#10;Módulo 2: ..."
                          class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('syllabus') }}</textarea>
            </div>

            <div class="sm:col-span-2 flex items-center gap-3">
                <input id="is_featured" type="checkbox" name="is_featured" value="1" @checked(old('is_featured', true))
                       class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-indigo-600">
                <label for="is_featured" class="text-sm text-slate-300">Destacar este curso en la página de inicio</label>
            </div>
        </div>

        <div class="flex items-center justify-end gap-3 pt-4 border-t border-slate-800">
            <a href="{{ route('courses.index') }}" class="rounded-xl border border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-300 hover:text-white">Cancelar</a>
            <button type="submit" class="rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">Guardar Curso</button>
        </div>
    </form>
</div>
@endsection
