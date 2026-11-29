<footer class="border-t border-slate-200/80 dark:border-slate-800/80 bg-white/90 dark:bg-slate-950/90 mt-16 sm:mt-20 transition-colors duration-200">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12">
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            <div class="sm:col-span-2">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-400 shadow-md shadow-indigo-500/20">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-slate-900 dark:text-white">Tensor Academy</span>
                </div>
                <p class="mt-4 text-sm text-slate-600 dark:text-slate-400 max-w-md leading-relaxed">
                    {{ __('Academia especializada en Machine Learning, Deep Learning, LLMs, Computer Vision y MLOps. Formación práctica orientada a producción e investigación aplicada.') }}
                </p>
                <p class="mt-3 text-xs font-mono text-slate-500">
                    Powered by Laravel 13 &middot; PHP {{ PHP_VERSION }}
                </p>

                @if (!empty($availableLocales))
                    <div class="mt-4 flex flex-wrap items-center gap-1.5">
                        @foreach ($availableLocales as $localeKey => $localeMeta)
                            <a href="{{ route('locale.switch', $localeKey) }}"
                               class="rounded-lg px-2.5 py-1 text-[11px] font-mono transition {{ ($currentLocale ?? 'es') === $localeKey ? 'bg-indigo-600 text-white font-semibold' : 'border border-slate-200 dark:border-slate-800 text-slate-600 dark:text-slate-400 hover:border-indigo-400 hover:text-indigo-600 dark:hover:text-indigo-300' }}">
                                {{ $localeMeta['native'] }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-300">{{ __('Plataforma') }}</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('courses.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Catálogo de Cursos ML') }}</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Rutas de Especialización') }}</a></li>
                    <li><a href="{{ route('games.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Competiciones & Benchmarks') }}</a></li>
                    <li><a href="{{ route('results.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Leaderboard de Equipos') }}</a></li>
                    <li><a href="{{ route('plans') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Planes de Suscripción') }}</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-700 dark:text-slate-300">{{ __('Academia') }}</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-600 dark:text-slate-400">
                    <li><a href="{{ route('about') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Sobre Tensor Academy') }}</a></li>
                    <li><a href="{{ route('players.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Comunidad de Estudiantes') }}</a></li>
                    <li><a href="{{ route('contactUs.index') }}" class="hover:text-indigo-600 dark:hover:text-indigo-300 transition">{{ __('Contacto') }}</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-200/80 dark:border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-slate-500 text-center sm:text-left">
            <p>&copy; {{ date('Y') }} Tensor Academy. {{ __('Todos los derechos reservados.') }}</p>
            <p>{{ __('Barcelona · Formación Global en Inteligencia Artificial') }}</p>
        </div>
    </div>
</footer>
