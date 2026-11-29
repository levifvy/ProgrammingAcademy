@extends('layouts.plantilla')

@section('title', __('Sobre Tensor Academy'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-8 sm:p-12">
        <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Nuestra Misión') }}</p>
        <h1 class="mt-3 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Formando a la próxima generación de ingenieros de Machine Learning') }}</h1>
        <div class="mt-6 space-y-5 text-slate-300 leading-relaxed">
            <p>
                {!! __('<strong>Tensor Academy</strong> es una academia tecnológica enfocada exclusivamente en Machine Learning, Deep Learning, Modelos de Lenguaje (LLMs), Computer Vision y MLOps. Nacimos con la misión de cerrar la brecha entre la teoría matemática y el despliegue real de sistemas de inteligencia artificial en producción.') !!}
            </p>
            <p>
                {{ __('Nuestros programas combinan fundamentos sólidos en álgebra lineal, probabilidad y optimización con laboratorios prácticos en Python, PyTorch, Scikit-Learn, HuggingFace y herramientas modernas de MLOps.') }}
            </p>
            <p>
                {{ __('Además de los cursos estructurados, fomentamos el aprendizaje colaborativo mediante equipos de investigación y competiciones de benchmarks donde nuestros estudiantes evalúan modelos reales frente a métricas de precisión, F1-score y latencia.') }}
            </p>
        </div>

        <div class="mt-10 grid grid-cols-1 sm:grid-cols-3 gap-5">
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                <h2 class="font-bold text-white">{{ __('100% Práctico') }}</h2>
                <p class="mt-2 text-xs text-slate-400">{{ __('Cada módulo culmina con notebooks reproducibles, pipelines y despliegue en producción.') }}</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                <h2 class="font-bold text-white">{{ __('Rigor Matemático') }}</h2>
                <p class="mt-2 text-xs text-slate-400">{{ __('Entendemos cómo funcionan por dentro los algoritmos, gradientes y arquitecturas modernas.') }}</p>
            </div>
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5">
                <h2 class="font-bold text-white">{{ __('Comunidad & Retos') }}</h2>
                <p class="mt-2 text-xs text-slate-400">{{ __('Compite en equipos, comparte experimentos y construye un portafolio verificable de IA.') }}</p>
            </div>
        </div>
    </div>
</div>
@endsection
