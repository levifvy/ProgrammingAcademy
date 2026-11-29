<header x-data="{ mobileOpen: false, adminOpen: false, userOpen: false, langOpen: false }"
        @keydown.escape.window="mobileOpen = false; adminOpen = false; userOpen = false; langOpen = false"
        class="sticky top-0 z-50 border-b border-slate-200/80 dark:border-slate-800/80 bg-white/85 dark:bg-slate-950/85 backdrop-blur-xl transition-colors duration-200">
    <nav class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-2 sm:gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group shrink-0">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-400 shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm sm:text-base font-bold tracking-tight text-slate-900 dark:text-white group-hover:text-indigo-600 dark:group-hover:text-indigo-300 transition">Tensor Academy</span>
                    <span class="hidden sm:block text-[10px] font-mono uppercase tracking-widest text-cyan-600 dark:text-cyan-400">Machine Learning &amp; AI</span>
                </div>
            </a>

            <div class="hidden xl:flex items-center gap-0.5 text-[13px] font-medium">
                @foreach ($navLinks as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-2 py-1.5 rounded-lg transition whitespace-nowrap {{ request()->routeIs($item['match']) ? 'bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 font-semibold border border-indigo-500/25' : 'text-slate-600 dark:text-slate-300 hover:text-slate-900 dark:hover:text-white hover:bg-slate-100 dark:hover:bg-slate-800/70' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-1.5 sm:gap-2 shrink-0">
                {{-- Light / Dark Theme Toggle --}}
                <button type="button"
                        @click="$store.theme.toggle()"
                        :aria-pressed="$store.theme.isDark.toString()"
                        :aria-label="$store.theme.isDark ? @js(__('Cambiar a modo claro')) : @js(__('Cambiar a modo oscuro'))"
                        :title="$store.theme.isDark ? @js(__('Modo claro')) : @js(__('Modo oscuro'))"
                        class="inline-flex items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-100/90 dark:bg-slate-900/90 p-2 text-slate-700 dark:text-slate-300 hover:border-indigo-400/70 hover:text-indigo-600 dark:hover:text-amber-300 transition shrink-0">
                    {{-- Sun icon shown when in dark mode (click switches to light) --}}
                    <svg x-show="$store.theme.isDark" class="h-4 w-4 text-amber-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3v1m0 16v1m9-9h-1M4 12H3m15.364-6.364l-.707.707M6.343 17.657l-.707.707m12.728 0l-.707-.707M6.343 6.343l-.707-.707M16 12a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    {{-- Moon icon shown when in light mode (click switches to dark) --}}
                    <svg x-show="!$store.theme.isDark" x-cloak class="h-4 w-4 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M20.354 15.354A9 9 0 018.646 3.646 9.003 9.003 0 0012 21a9.003 9.003 0 008.354-5.646z"/>
                    </svg>
                </button>

                {{-- Language Switcher Dropdown (visible on all viewports) --}}
                <div class="relative" @click.away="langOpen = false">
                    <button @click="langOpen = !langOpen" type="button"
                            aria-label="{{ __('Cambiar idioma') }}"
                            aria-haspopup="true"
                            :aria-expanded="langOpen.toString()"
                            class="inline-flex items-center gap-1 sm:gap-1.5 rounded-xl border border-slate-300 dark:border-slate-700 bg-slate-100/90 dark:bg-slate-900/90 px-2 sm:px-2.5 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-400/70 hover:text-indigo-600 dark:hover:text-white transition">
                        <svg class="h-3.5 w-3.5 text-indigo-600 dark:text-cyan-400 shrink-0" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9a9 9 0 01-9-9m9 9c1.657 0 3-4.03 3-9s-1.343-9-3-9m0 18c-1.657 0-3-4.03-3-9s1.343-9 3-9m-9 9a9 9 0 019-9"/>
                        </svg>
                        <span class="font-mono uppercase">{{ $availableLocales[$currentLocale]['code'] ?? strtoupper($currentLocale) }}</span>
                        <svg class="hidden sm:block h-3 w-3 text-slate-400 transition-transform" :class="langOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                        </svg>
                    </button>
                    <div x-show="langOpen" x-transition x-cloak
                         class="absolute right-0 mt-2 w-44 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl p-1.5 shadow-2xl shadow-slate-900/15 dark:shadow-black/60">
                        <p class="px-3 py-1.5 text-[10px] font-mono uppercase tracking-wider text-slate-400">{{ __('Idioma') }}</p>
                        @foreach ($availableLocales as $localeKey => $localeMeta)
                            <a href="{{ route('locale.switch', $localeKey) }}"
                               class="flex items-center justify-between rounded-xl px-3 py-2 text-xs font-medium transition {{ $currentLocale === $localeKey ? 'bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 font-semibold' : 'text-slate-700 dark:text-slate-200 hover:bg-slate-100 dark:hover:bg-slate-800' }}">
                                <span>{{ $localeMeta['native'] }}</span>
                                <span class="font-mono text-[10px] uppercase {{ $currentLocale === $localeKey ? 'text-indigo-600 dark:text-cyan-300' : 'text-slate-400' }}">
                                    {{ $localeMeta['code'] }}
                                </span>
                            </a>
                        @endforeach
                    </div>
                </div>

                @auth
                    @php $headerAvatar = auth()->user()->avatarUrl(); @endphp

                    @can('admin')
                        <div class="relative hidden sm:block" @click.away="adminOpen = false">
                            <button @click="adminOpen = !adminOpen" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-500/40 bg-indigo-500/10 px-3 py-2 text-xs font-semibold text-indigo-700 dark:text-indigo-200 hover:border-indigo-400 hover:text-indigo-900 dark:hover:text-white transition">
                                <span>{{ __('Gestionar') }}</span>
                                <svg class="h-3.5 w-3.5 text-indigo-600 dark:text-indigo-300 transition-transform" :class="adminOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="adminOpen" x-transition x-cloak
                                 class="absolute right-0 mt-2 w-60 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl p-1.5 shadow-2xl shadow-slate-900/15 dark:shadow-black/60">
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-indigo-700 dark:text-indigo-300 hover:bg-indigo-500/15">{{ __('Panel de Administrador') }}</a>
                                <a href="{{ route('admin.views.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('Gestionar Vistas de Usuario') }}</a>
                                <a href="{{ route('admin.users.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('Usuarios y Roles') }}</a>
                                <div class="my-1 border-t border-slate-200 dark:border-slate-800"></div>
                                <a href="{{ route('courses.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('+ Nuevo Curso ML') }}</a>
                                <a href="{{ route('categories.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('+ Nueva Especialización') }}</a>
                                <a href="{{ route('teams.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('+ Nuevo Equipo ML') }}</a>
                                <a href="{{ route('games.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('+ Nueva Competición') }}</a>
                                <div class="my-1 border-t border-slate-200 dark:border-slate-800"></div>
                                <a href="{{ route('players.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">{{ __('Directorio de Estudiantes') }}</a>
                                <a href="{{ route('players.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800">{{ __('+ Registrar Estudiante') }}</a>
                            </div>
                        </div>
                    @endcan

                    <div class="relative" @click.away="userOpen = false">
                        <button @click="userOpen = !userOpen" type="button"
                                class="flex items-center gap-2 rounded-xl border border-slate-200 dark:border-slate-700/90 bg-slate-100/80 dark:bg-slate-900/90 px-2.5 py-1.5 text-xs font-semibold text-slate-900 dark:text-white hover:border-indigo-400 transition">
                            @if ($headerAvatar)
                                <img src="{{ $headerAvatar }}" alt="{{ auth()->user()->name }}" class="h-6 w-6 rounded-lg object-cover ring-1 ring-indigo-400/40">
                            @else
                                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-cyan-500 text-[11px] font-bold text-white">{{ auth()->user()->initials() }}</span>
                            @endif
                            <span class="hidden sm:inline max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="hidden sm:block h-3.5 w-3.5 text-slate-400 transition-transform" :class="userOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="userOpen" x-transition x-cloak
                             class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white/95 dark:bg-slate-900/95 backdrop-blur-xl p-1.5 shadow-2xl shadow-slate-900/15 dark:shadow-black/60">
                            <div class="px-3 py-2 border-b border-slate-200 dark:border-slate-800 mb-1">
                                <p class="text-xs font-semibold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] font-mono uppercase tracking-wider text-cyan-700 dark:text-cyan-300 mt-0.5">{{ auth()->user()->roleLabel() }}</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('Mi Panel e Imágenes') }}</a>
                            @can('admin')
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-cyan-700 dark:text-cyan-300 hover:bg-indigo-500/15">{{ __('Panel de Administrador') }}</a>
                            @endcan
                            <a href="{{ route('payments.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-700 dark:text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-700 dark:hover:text-indigo-300">{{ __('Pagos y Facturas') }}</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left rounded-xl px-3 py-2 text-sm text-rose-600 dark:text-rose-300 hover:bg-rose-500/15">{{ __('Cerrar Sesión') }}</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2 text-xs font-semibold text-slate-700 dark:text-slate-200 hover:border-indigo-400 hover:text-slate-900 dark:hover:text-white transition whitespace-nowrap">
                        {{ __('Entrar') }}
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex rounded-xl bg-indigo-600 px-3 py-2 text-xs font-semibold text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/20 transition whitespace-nowrap">
                        {{ __('Registro') }}
                    </a>
                @endauth

                <button @click="mobileOpen = !mobileOpen" type="button" aria-label="{{ __('Abrir menú') }}"
                        class="xl:hidden inline-flex items-center justify-center rounded-xl border border-slate-200 dark:border-slate-800 bg-slate-100/80 dark:bg-slate-900 p-2 text-slate-700 dark:text-slate-300 hover:border-indigo-400/60 hover:text-slate-900 dark:hover:text-white transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileOpen" x-transition x-cloak class="xl:hidden border-t border-slate-200 dark:border-slate-800 py-4 space-y-3">
            {{-- Mobile Language & Theme Controls --}}
            <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/70 p-3 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <span class="text-[11px] font-mono uppercase tracking-wider text-slate-500 dark:text-slate-400">{{ __('Idioma') }}</span>
                    <button type="button"
                            @click="$store.theme.toggle()"
                            class="inline-flex items-center gap-1.5 rounded-lg border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-950 px-2.5 py-1 text-[11px] font-semibold text-slate-700 dark:text-slate-200">
                        <span x-show="$store.theme.isDark">{{ __('Modo claro') }}</span>
                        <span x-show="!$store.theme.isDark" x-cloak>{{ __('Modo oscuro') }}</span>
                    </button>
                </div>
                <div class="grid grid-cols-5 gap-1.5">
                    @foreach ($availableLocales as $localeKey => $localeMeta)
                        <a href="{{ route('locale.switch', $localeKey) }}"
                           class="rounded-lg px-2 py-1.5 text-center font-mono text-xs font-semibold transition {{ $currentLocale === $localeKey ? 'bg-indigo-600 text-white shadow-sm' : 'border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-950 text-slate-700 dark:text-slate-300 hover:border-indigo-400' }}"
                           title="{{ $localeMeta['native'] }}">
                            {{ $localeMeta['code'] }}
                        </a>
                    @endforeach
                </div>
            </div>

            @auth
                @php $mobileAvatar = auth()->user()->avatarUrl(); @endphp
                <div class="rounded-2xl border border-slate-200 dark:border-slate-800 bg-slate-100/70 dark:bg-slate-900/80 p-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($mobileAvatar)
                            <img src="{{ $mobileAvatar }}" alt="{{ auth()->user()->name }}" class="h-10 w-10 rounded-xl object-cover ring-1 ring-indigo-500/40 shrink-0">
                        @else
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-500 text-xs font-bold text-white shrink-0">{{ auth()->user()->initials() }}</span>
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-slate-900 dark:text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] font-mono text-cyan-700 dark:text-cyan-300">{{ auth()->user()->roleLabel() }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-2.5 py-1.5 text-xs font-semibold text-rose-700 dark:text-rose-300">
                            {{ __('Salir') }}
                        </button>
                    </form>
                </div>
            @endauth

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1">
                @foreach ($navLinks as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs($item['match']) ? 'bg-indigo-500/15 text-indigo-700 dark:text-indigo-300 font-semibold border border-indigo-500/25' : 'text-slate-700 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800/80' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="pt-3 border-t border-slate-200 dark:border-slate-800 grid grid-cols-2 gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-600 px-3 py-2.5 text-center text-xs font-semibold text-white">{{ __('Mi Panel') }}</a>
                    <a href="{{ route('payments.index') }}" class="rounded-xl bg-slate-200 dark:bg-slate-800 px-3 py-2.5 text-center text-xs font-semibold text-slate-800 dark:text-slate-200">{{ __('Pagos y Facturas') }}</a>
                    @can('admin')
                        <div class="col-span-2 pt-2 border-t border-slate-200 dark:border-slate-800/80 grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="col-span-2 rounded-xl border border-indigo-500/40 bg-indigo-500/15 px-3 py-2 text-center text-xs font-semibold text-indigo-700 dark:text-indigo-200">{{ __('Panel Admin') }}</a>
                            <a href="{{ route('admin.views.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-center text-xs font-medium text-slate-700 dark:text-slate-200">{{ __('Vistas') }}</a>
                            <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-center text-xs font-medium text-slate-700 dark:text-slate-200">{{ __('Usuarios') }}</a>
                            <a href="{{ route('courses.create') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-center text-xs font-medium text-indigo-700 dark:text-indigo-300">{{ __('+ Curso') }}</a>
                            <a href="{{ route('categories.create') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 px-3 py-2 text-center text-xs font-medium text-indigo-700 dark:text-indigo-300">{{ __('+ Especialización') }}</a>
                        </div>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="rounded-xl border border-slate-300 dark:border-slate-700 px-3 py-2.5 text-center text-xs font-semibold text-slate-700 dark:text-slate-200">{{ __('Iniciar Sesión') }}</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-indigo-600 px-3 py-2.5 text-center text-xs font-semibold text-white">{{ __('Crear Cuenta') }}</a>
                @endauth
            </div>
        </div>
    </nav>
</header>
