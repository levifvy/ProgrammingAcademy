<footer class="border-t border-slate-800/80 bg-slate-950 mt-20">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3">
                    <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-400">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                        </svg>
                    </div>
                    <span class="text-lg font-bold text-white">Tensor Academy</span>
                </div>
                <p class="mt-4 text-sm text-slate-400 max-w-md leading-relaxed">
                    Academia especializada en Machine Learning, Deep Learning, LLMs, Computer Vision y MLOps. Formación práctica orientada a producción e investigación aplicada.
                </p>
                <p class="mt-3 text-xs font-mono text-slate-500">
                    Powered by Laravel 13 &middot; PHP {{ PHP_VERSION }}
                </p>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300">Plataforma</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('courses.index') }}" class="hover:text-indigo-300 transition">Catálogo de Cursos ML</a></li>
                    <li><a href="{{ route('categories.index') }}" class="hover:text-indigo-300 transition">Rutas de Especialización</a></li>
                    <li><a href="{{ route('games.index') }}" class="hover:text-indigo-300 transition">Competiciones & Benchmarks</a></li>
                    <li><a href="{{ route('results.index') }}" class="hover:text-indigo-300 transition">Leaderboard de Equipos</a></li>
                    <li><a href="{{ route('plans') }}" class="hover:text-indigo-300 transition">Planes de Suscripción</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-xs font-semibold uppercase tracking-wider text-slate-300">Academia</h3>
                <ul class="mt-4 space-y-2.5 text-sm text-slate-400">
                    <li><a href="{{ route('about') }}" class="hover:text-indigo-300 transition">Sobre Tensor Academy</a></li>
                    <li><a href="{{ route('ourteam') }}" class="hover:text-indigo-300 transition">Fundador</a></li>
                    <li><a href="{{ route('players.index') }}" class="hover:text-indigo-300 transition">Comunidad de Estudiantes</a></li>
                    <li><a href="{{ route('contactUs.index') }}" class="hover:text-indigo-300 transition">Contacto</a></li>
                </ul>
            </div>
        </div>

        <div class="mt-10 pt-6 border-t border-slate-800/80 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs text-slate-500">
            <p>&copy; {{ date('Y') }} Tensor Academy. Todos los derechos reservados.</p>
            <p>Barcelona &middot; Formación Global en Inteligencia Artificial</p>
        </div>
    </div>
</footer>
