@extends('layouts.plantilla')

@section('title', __('Crear Cuenta'))

@section('content')
<div class="max-w-md mx-auto px-4 sm:px-6 py-16">
    <div class="rounded-3xl border border-slate-800 bg-slate-900/80 p-6 sm:p-8 shadow-2xl shadow-black/40">
        <div class="text-center mb-8">
            <span class="inline-block rounded-full bg-indigo-500/15 px-3 py-1 text-xs font-mono text-indigo-300">Tensor Academy</span>
            <h1 class="mt-3 text-2xl font-extrabold text-white">{{ __('Crea tu cuenta') }}</h1>
            <p class="mt-1 text-sm text-slate-400">{{ __('Regístrate con OAuth2 o con correo para gestionar tus cursos de ML.') }}</p>
        </div>

        <div class="grid grid-cols-2 gap-3">
            <a href="{{ route('oauth.redirect', 'google') }}"
               class="flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-xs font-semibold text-white hover:border-indigo-400 transition">
                <span>Google OAuth2</span>
            </a>
            <a href="{{ route('oauth.redirect', 'github') }}"
               class="flex items-center justify-center gap-2 rounded-xl border border-slate-700 bg-slate-950 px-3 py-2.5 text-xs font-semibold text-white hover:border-cyan-400 transition">
                <span>GitHub OAuth2</span>
            </a>
        </div>

        <div class="relative my-6">
            <div class="absolute inset-0 flex items-center"><div class="w-full border-t border-slate-800"></div></div>
            <div class="relative flex justify-center text-xs uppercase">
                <span class="bg-slate-900 px-3 font-mono text-slate-500">{{ __('o regístrate con email') }}</span>
            </div>
        </div>

        <form action="{{ route('register.store') }}" method="POST" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">{{ __('Nombre completo') }}</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="Ada Lovelace"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">{{ __('Correo electrónico') }}</label>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="ada@tensoracademy.ai"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">{{ __('Contraseña (mín. 8 caracteres, letras y números)') }}</label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>
            <div>
                <label class="block text-xs font-semibold uppercase tracking-wider text-slate-300 mb-1.5">{{ __('Confirmar contraseña') }}</label>
                <input type="password" name="password_confirmation" required placeholder="••••••••"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-4 py-2.5 text-sm text-white focus:border-indigo-500 focus:outline-none">
            </div>
            <button type="submit" class="w-full rounded-xl bg-indigo-600 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shadow-lg shadow-indigo-600/25">
                {{ __('Crear Cuenta') }}
            </button>
        </form>

        <p class="mt-6 text-center text-xs text-slate-400">
            {{ __('¿Ya tienes cuenta?') }}
            <a href="{{ route('login') }}" class="font-semibold text-indigo-400 hover:text-indigo-300">{{ __('Inicia sesión') }}</a>
        </p>
    </div>
</div>
@endsection
