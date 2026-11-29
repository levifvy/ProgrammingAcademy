@extends('layouts.plantilla')

@section('title', __('Recursos de IA'))

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Ecosistema Tensor Academy') }}</p>
    <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white mb-8">{{ __('Recursos Recomendados de Machine Learning') }}</h1>
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-5">
        @foreach ([
            ['name' => 'PyTorch Docs', 'url' => 'https://pytorch.org/docs/', 'desc' => __('Documentación oficial de tensores, autograd y redes neuronales.')],
            ['name' => 'Scikit-Learn', 'url' => 'https://scikit-learn.org/', 'desc' => __('Guías de aprendizaje supervisado, no supervisado y pipelines.')],
            ['name' => 'HuggingFace Hub', 'url' => 'https://huggingface.co/', 'desc' => __('Modelos open-weight, datasets y librerías Transformers/PEFT.')],
            ['name' => 'Papers With Code', 'url' => 'https://paperswithcode.com/', 'desc' => __('Artículos científicos de ML junto con sus implementaciones.')],
            ['name' => 'Kaggle Datasets', 'url' => 'https://www.kaggle.com/datasets', 'desc' => __('Datasets públicos para practicar competiciones y benchmarks.')],
            ['name' => 'MLflow', 'url' => 'https://mlflow.org/', 'desc' => __('Tracking de experimentos y registro de modelos para MLOps.')],
        ] as $site)
            <a href="{{ $site['url'] }}" target="_blank" rel="noopener"
               class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 hover:border-indigo-500/50 transition">
                <h2 class="font-bold text-white">{{ $site['name'] }} &nearr;</h2>
                <p class="mt-2 text-sm text-slate-400">{{ $site['desc'] }}</p>
            </a>
        @endforeach
    </div>
</div>
@endsection
