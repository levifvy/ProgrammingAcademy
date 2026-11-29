@extends('layouts.plantilla')

@section('title', __('Contacto'))

@section('content')
<div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-10">
        <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Hablemos') }}</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Contacta con Tensor Academy') }}</h1>
        <p class="mt-3 text-slate-400">{{ __('¿Dudas sobre un curso de Machine Learning, formación para empresas o becas? Escríbenos.') }}</p>
    </div>

    <form action="{{ route('contactUs.store') }}" method="POST" class="space-y-5 rounded-3xl border border-slate-800 bg-slate-900/70 p-6 sm:p-8">
        @csrf
        <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Nombre') }}</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="{{ __('Tu nombre') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Email') }}</label>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="{{ __('tu@email.com') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Asunto') }}</label>
            <input type="text" name="subject" required value="{{ old('subject') }}" placeholder="{{ __('Ej. Consulta sobre el curso de LLMs y RAG') }}"
                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
        </div>
        <div>
            <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-2">{{ __('Mensaje') }}</label>
            <textarea name="message" rows="5" required placeholder="{{ __('Cuéntanos en qué podemos ayudarte...') }}"
                      class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">{{ old('message') }}</textarea>
        </div>
        <button type="submit" class="w-full rounded-xl bg-indigo-600 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/25">
            {{ __('Enviar Mensaje') }}
        </button>
    </form>
</div>
@endsection
