@extends('layouts.plantilla')

@section('title', 'Fundador — Tensor Academy')

@section('content')
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center mb-12">
        <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">Liderazgo</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Fundador de Tensor Academy</h1>
        <p class="mt-3 text-slate-400">Impulsando la educación práctica en Machine Learning e Inteligencia Artificial.</p>
    </div>

    <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-8 sm:p-10 flex flex-col md:flex-row items-center gap-8">
        <div class="shrink-0">
            <img src="{{ asset('img/levi.png') }}" alt="Levi Flores"
                 class="h-48 w-48 rounded-2xl object-cover border-2 border-indigo-500/40 shadow-xl shadow-indigo-950/40">
        </div>
        <div class="text-center md:text-left">
            <span class="inline-block rounded-full bg-indigo-500/15 px-3 py-1 text-xs font-mono text-indigo-300">Founder &amp; CEO</span>
            <h2 class="mt-3 text-2xl sm:text-3xl font-bold text-white">Levi Flores</h2>
            <p class="mt-3 text-sm text-slate-300 leading-relaxed">
                Ingeniero de software y educador tecnológico afincado en Barcelona. Fundador de <strong>Tensor Academy</strong>, dedicado a democratizar el aprendizaje riguroso y aplicado del Machine Learning, Deep Learning y la ingeniería de IA para estudiantes y profesionales de todo el mundo.
            </p>
            <div class="mt-6 flex flex-wrap justify-center md:justify-start gap-3">
                <a href="{{ route('levi') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                    Ver Biografía Completa
                </a>
                <a href="{{ route('courses.index') }}" class="rounded-xl border border-slate-700 bg-slate-950 px-5 py-2.5 text-sm font-semibold text-slate-200 hover:border-indigo-400 transition">
                    Explorar Cursos
                </a>
            </div>
        </div>
    </div>
</div>
@endsection
