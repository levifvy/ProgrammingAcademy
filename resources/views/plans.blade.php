@extends('layouts.plantilla')

@section('title', 'Planes de Suscripción')

@section('content')
<div class="max-w-5xl mx-auto px-4 sm:px-6 lg:px-8 py-16">
    <div class="text-center max-w-2xl mx-auto mb-14">
        <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">Membresías Tensor Academy</p>
        <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Planes flexibles para tu carrera en IA</h1>
        <p class="mt-3 text-slate-400">Accede a todos los cursos de Machine Learning, laboratorios prácticos y competiciones de benchmarks.</p>
        <div class="mt-4 inline-flex items-center gap-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-1 text-xs font-mono text-indigo-300">
            <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
            Checkout interactivo con Stripe Simulator (tarjetas de prueba y 3D Secure)
        </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-8 flex flex-col">
            <span class="text-xs font-mono uppercase tracking-wider text-slate-400">Plan Mensual</span>
            <div class="mt-4 flex items-baseline gap-1">
                <span class="text-5xl font-extrabold text-white font-mono">€35</span>
                <span class="text-slate-400">/mes</span>
            </div>
            <p class="mt-3 text-sm text-slate-400">Ideal para empezar a tu ritmo sin compromisos a largo plazo.</p>
            <ul class="mt-6 space-y-3 text-sm text-slate-300 flex-1">
                <li>✓ Acceso 24/7 a todos los cursos de Machine Learning</li>
                <li>✓ Notebooks, datasets y código fuente completo</li>
                <li>✓ Participación en equipos y competiciones ML</li>
                <li>✓ Cancela en cualquier momento</li>
            </ul>
            <a href="{{ route('checkout.plan', 'monthly') }}" class="mt-8 block rounded-xl border border-indigo-500/50 bg-indigo-500/10 py-3 text-center text-sm font-semibold text-indigo-300 hover:bg-indigo-600 hover:text-white transition">
                Pagar Plan Mensual (€35) &rarr;
            </a>
        </div>

        <div class="relative rounded-3xl border border-indigo-500/60 bg-gradient-to-b from-indigo-950/60 to-slate-900/90 p-8 flex flex-col shadow-2xl shadow-indigo-950/50">
            <span class="absolute -top-3 right-6 rounded-full bg-indigo-600 px-3 py-1 text-xs font-semibold text-white">Ahorra 2 meses</span>
            <span class="text-xs font-mono uppercase tracking-wider text-cyan-300">Plan Anual Pro</span>
            <div class="mt-4 flex items-baseline gap-1">
                <span class="text-5xl font-extrabold text-white font-mono">€350</span>
                <span class="text-slate-400">/año</span>
            </div>
            <p class="mt-3 text-sm text-slate-300">La opción preferida para completar rutas completas de Deep Learning, LLMs y MLOps.</p>
            <ul class="mt-6 space-y-3 text-sm text-slate-200 flex-1">
                <li>✓ Todo lo incluido en el Plan Mensual</li>
                <li>✓ Acceso anticipado a nuevos cursos de IA y LLMs</li>
                <li>✓ Certificados verificados de Tensor Academy</li>
                <li>✓ Revisión prioritaria de proyectos y mentoría</li>
            </ul>
            <a href="{{ route('checkout.plan', 'annual') }}" class="mt-8 block rounded-xl bg-indigo-600 py-3 text-center text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/30">
                Pagar Plan Anual Pro (€350) &rarr;
            </a>
        </div>
    </div>
</div>
@endsection
