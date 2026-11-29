@php
    $initialTheme = request()->cookie('tensor_theme', 'dark') === 'light' ? 'light' : 'dark';
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="{{ $initialTheme }}" data-theme="{{ $initialTheme }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Tensor Academy') — Tensor Academy</title>
    <link rel="icon" type="image/svg+xml" href="{{ asset('favicon.svg') }}">
    <link rel="alternate icon" type="image/x-icon" href="{{ asset('favicon.ico') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=JetBrains+Mono:wght@400;500;600&display=swap" rel="stylesheet">
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('tensor_theme');
                if (saved === 'light' || saved === 'dark') {
                    var root = document.documentElement;
                    root.classList.remove('light', 'dark');
                    root.classList.add(saved);
                    root.dataset.theme = saved;
                }
            } catch (e) {}
        })();
    </script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen flex flex-col overflow-x-hidden bg-slate-50 text-slate-900 dark:bg-slate-950 dark:text-slate-100 relative transition-colors duration-200">
    <div aria-hidden="true" class="pointer-events-none fixed inset-0 -z-10 overflow-hidden">
        <div class="absolute -top-40 left-1/2 h-[34rem] w-[62rem] -translate-x-1/2 rounded-full bg-indigo-500/10 dark:bg-indigo-600/12 blur-3xl"></div>
        <div class="absolute top-1/3 -right-32 h-[26rem] w-[26rem] rounded-full bg-cyan-500/10 dark:bg-cyan-500/8 blur-3xl"></div>
        <div class="absolute bottom-0 -left-32 h-[24rem] w-[24rem] rounded-full bg-violet-500/10 dark:bg-violet-600/8 blur-3xl"></div>
        <div class="absolute inset-0 bg-grid-pattern opacity-60 dark:opacity-40"></div>
    </div>

    @include('layouts.partials.header')

    @if (session('success'))
        <div x-data="{ show: true }" x-show="show" x-transition x-cloak
             class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-5">
            <div class="flex items-center justify-between gap-4 rounded-2xl border border-emerald-500/35 bg-emerald-500/10 backdrop-blur-md px-4 py-3 text-sm text-emerald-800 dark:text-emerald-200 shadow-lg shadow-emerald-950/10 dark:shadow-emerald-950/20">
                <div class="flex items-center gap-3 min-w-0">
                    <svg class="h-5 w-5 text-emerald-600 dark:text-emerald-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span class="break-words">{{ session('success') }}</span>
                </div>
                <button type="button" @click="show = false" aria-label="{{ __('Cerrar aviso') }}" class="rounded-lg p-1 text-emerald-700 dark:text-emerald-300 hover:bg-emerald-500/15 hover:text-emerald-950 dark:hover:text-white transition shrink-0">&times;</button>
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div x-data="{ show: true }" x-show="show" x-transition x-cloak
             class="max-w-7xl mx-auto w-full px-4 sm:px-6 lg:px-8 pt-5">
            <div class="rounded-2xl border border-rose-500/35 bg-rose-500/10 backdrop-blur-md px-4 py-3.5 text-sm text-rose-800 dark:text-rose-200 shadow-lg shadow-rose-950/10 dark:shadow-rose-950/20">
                <div class="flex items-start justify-between gap-3">
                    <div>
                        <p class="font-semibold mb-1">{{ __('Por favor corrige los siguientes errores:') }}</p>
                        <ul class="list-disc list-inside space-y-0.5 text-rose-700 dark:text-rose-300 text-xs sm:text-sm">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" @click="show = false" aria-label="{{ __('Cerrar errores') }}" class="rounded-lg p-1 text-rose-700 dark:text-rose-300 hover:bg-rose-500/15 hover:text-rose-950 dark:hover:text-white transition shrink-0">&times;</button>
                </div>
            </div>
        </div>
    @endif

    <main class="flex-1 w-full">
        @yield('content')
    </main>

    @include('layouts.partials.footer')
</body>
</html>
