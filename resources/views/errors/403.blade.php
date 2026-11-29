@extends('layouts.plantilla')

@section('title', __('Acceso Restringido (403)'))

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-20">
    <div class="rounded-3xl border border-rose-500/30 bg-slate-900/80 p-8 sm:p-10 text-center shadow-2xl shadow-black/40">
        <span class="inline-flex items-center rounded-full border border-rose-500/30 bg-rose-500/10 px-3 py-1 text-xs font-mono uppercase tracking-widest text-rose-300">
            {{ __('Error 403 · Acceso Restringido') }}
        </span>
        <h1 class="mt-4 text-3xl sm:text-4xl font-extrabold text-white">{{ __('No tienes permisos para acceder') }}</h1>
        <p class="mt-3 text-sm text-slate-300 leading-relaxed">
            {{ $exception->getMessage() ?: __('No tienes permisos para acceder a esta sección.') }}
        </p>

        <div class="mt-8 flex flex-wrap items-center justify-center gap-3">
            <a href="{{ route('home') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                {{ __('Volver al Inicio') }}
            </a>
            @auth
                <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-700 bg-slate-950 px-5 py-2.5 text-sm font-semibold text-slate-200 hover:border-indigo-400 hover:text-white transition">
                    {{ __('Ir a Mi Panel') }}
                </a>
            @endauth
        </div>
    </div>
</div>
@endsection
