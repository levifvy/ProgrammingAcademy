@extends('layouts.plantilla')

@section('title', 'Levi Flores — Fundador')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <a href="{{ route('ourteam') }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">&larr; Volver a Fundador</a>

    <div class="mt-6 rounded-3xl border border-slate-800 bg-slate-900/70 p-8 sm:p-12 grid grid-cols-1 md:grid-cols-3 gap-8 items-center">
        <div class="md:col-span-2 space-y-4">
            <span class="inline-block rounded-full bg-indigo-500/15 px-3 py-1 text-xs font-mono text-indigo-300">CEO &amp; Founder</span>
            <h1 class="text-3xl sm:text-4xl font-extrabold text-white">Levi Flores</h1>
            <p class="text-slate-300 leading-relaxed">
                Levi Flores, fundador y CEO residente en Barcelona, lidera <strong>Tensor Academy</strong> con una visión clara: transformar la enseñanza del Machine Learning y la Inteligencia Artificial en una experiencia accesible, rigurosa y orientada a proyectos reales.
            </p>
            <p class="text-slate-300 leading-relaxed">
                Con una sólida trayectoria en desarrollo de software, arquitecturas modernas y ciencia de datos, su enfoque combina teoría comprensible con práctica intensiva en Python, PyTorch y sistemas de IA en producción.
            </p>
        </div>
        <div class="flex justify-center">
            <img src="{{ asset('img/foto_levi.jpg') }}" alt="Levi Flores"
                 class="w-60 h-60 rounded-2xl object-cover border border-slate-700 shadow-2xl">
        </div>
    </div>
</div>
@endsection
