<header x-data="{ mobileOpen: false, adminOpen: false, userOpen: false }"
        @keydown.escape.window="mobileOpen = false; adminOpen = false; userOpen = false"
        class="sticky top-0 z-50 border-b border-slate-800/80 bg-slate-950/85 backdrop-blur-xl">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-3">
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 sm:gap-3 group shrink-0">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-400 shadow-lg shadow-indigo-500/25 group-hover:scale-105 transition">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-sm sm:text-base font-bold tracking-tight text-white group-hover:text-indigo-300 transition">Tensor Academy</span>
                    <span class="block text-[9px] sm:text-[10px] font-mono uppercase tracking-widest text-cyan-400">Machine Learning &amp; AI</span>
                </div>
            </a>

            <div class="hidden xl:flex items-center gap-1 text-sm font-medium">
                @foreach ($navLinks as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-2.5 py-2 rounded-lg transition whitespace-nowrap {{ request()->routeIs($item['match']) ? 'bg-indigo-500/15 text-indigo-300 font-semibold border border-indigo-500/25' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                @auth
                    @php $headerAvatar = auth()->user()->avatarUrl(); @endphp

                    @can('admin')
                        <div class="relative hidden sm:block" @click.away="adminOpen = false">
                            <button @click="adminOpen = !adminOpen" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-xl border border-indigo-500/40 bg-indigo-500/10 px-3 py-2 text-xs font-semibold text-indigo-200 hover:border-indigo-400 hover:text-white transition">
                                <span>Gestionar</span>
                                <svg class="h-3.5 w-3.5 text-indigo-300 transition-transform" :class="adminOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="adminOpen" x-transition x-cloak
                                 class="absolute right-0 mt-2 w-60 rounded-2xl border border-slate-800 bg-slate-900/95 backdrop-blur-xl p-1.5 shadow-2xl shadow-black/60">
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-indigo-300 hover:bg-indigo-500/15 hover:text-white">Panel de Administrador</a>
                                <a href="{{ route('admin.views.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Gestionar Vistas de Usuario</a>
                                <a href="{{ route('admin.users.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Usuarios y Roles</a>
                                <div class="my-1 border-t border-slate-800"></div>
                                <a href="{{ route('courses.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nuevo Curso ML</a>
                                <a href="{{ route('categories.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nueva Especialización</a>
                                <a href="{{ route('teams.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nuevo Equipo ML</a>
                                <a href="{{ route('games.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nueva Competición</a>
                                <div class="my-1 border-t border-slate-800"></div>
                                <a href="{{ route('players.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Directorio de Estudiantes</a>
                                <a href="{{ route('players.create') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">+ Registrar Estudiante</a>
                            </div>
                        </div>
                    @endcan

                    <div class="relative" @click.away="userOpen = false">
                        <button @click="userOpen = !userOpen" type="button"
                                class="flex items-center gap-2 rounded-xl border border-slate-700/90 bg-slate-900/90 px-2.5 py-1.5 text-xs font-semibold text-white hover:border-indigo-400 transition">
                            @if ($headerAvatar)
                                <img src="{{ $headerAvatar }}" alt="{{ auth()->user()->name }}" class="h-6 w-6 rounded-lg object-cover ring-1 ring-indigo-400/40">
                            @else
                                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-gradient-to-br from-indigo-600 to-cyan-500 text-[11px] font-bold">{{ auth()->user()->initials() }}</span>
                            @endif
                            <span class="hidden sm:inline max-w-[110px] truncate">{{ auth()->user()->name }}</span>
                            <svg class="hidden sm:block h-3.5 w-3.5 text-slate-400 transition-transform" :class="userOpen ? 'rotate-180' : ''" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </button>
                        <div x-show="userOpen" x-transition x-cloak
                             class="absolute right-0 mt-2 w-56 rounded-2xl border border-slate-800 bg-slate-900/95 backdrop-blur-xl p-1.5 shadow-2xl shadow-black/60">
                            <div class="px-3 py-2 border-b border-slate-800 mb-1">
                                <p class="text-xs font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                                <p class="text-[10px] font-mono uppercase tracking-wider text-cyan-300 mt-0.5">{{ auth()->user()->roleLabel() }}</p>
                            </div>
                            <a href="{{ route('dashboard') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Mi Panel e Imágenes</a>
                            @can('admin')
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-xl px-3 py-2 text-sm font-semibold text-cyan-300 hover:bg-indigo-500/15 hover:text-white">Panel de Administrador</a>
                            @endcan
                            <a href="{{ route('payments.index') }}" class="block rounded-xl px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Pagos y Facturas</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left rounded-xl px-3 py-2 text-sm text-rose-300 hover:bg-rose-500/15">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex rounded-xl border border-slate-700 px-3.5 py-2 text-xs font-semibold text-slate-200 hover:border-indigo-400 hover:text-white transition">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500 shadow-md shadow-indigo-600/20 transition">
                        Registro
                    </a>
                @endauth

                <button @click="mobileOpen = !mobileOpen" type="button" aria-label="Abrir menú"
                        class="xl:hidden inline-flex items-center justify-center rounded-xl border border-slate-800 bg-slate-900 p-2 text-slate-300 hover:border-indigo-400/60 hover:text-white transition">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" x-cloak stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileOpen" x-transition x-cloak class="xl:hidden border-t border-slate-800 py-4 space-y-3">
            @auth
                @php $mobileAvatar = auth()->user()->avatarUrl(); @endphp
                <div class="rounded-2xl border border-slate-800 bg-slate-900/80 p-3 flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($mobileAvatar)
                            <img src="{{ $mobileAvatar }}" alt="{{ auth()->user()->name }}" class="h-10 w-10 rounded-xl object-cover ring-1 ring-indigo-500/40 shrink-0">
                        @else
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-500 text-xs font-bold text-white shrink-0">{{ auth()->user()->initials() }}</span>
                        @endif
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                            <p class="text-[11px] font-mono text-cyan-300">{{ auth()->user()->roleLabel() }}</p>
                        </div>
                    </div>
                    <form action="{{ route('logout') }}" method="POST" class="shrink-0">
                        @csrf
                        <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-2.5 py-1.5 text-xs font-semibold text-rose-300">
                            Salir
                        </button>
                    </form>
                </div>
            @endauth

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-1">
                @foreach ($navLinks as $item)
                    <a href="{{ route($item['route']) }}"
                       class="block px-3.5 py-2.5 rounded-xl text-sm transition {{ request()->routeIs($item['match']) ? 'bg-indigo-500/15 text-indigo-300 font-semibold border border-indigo-500/25' : 'text-slate-300 hover:bg-slate-800/80 hover:text-white' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="pt-3 border-t border-slate-800 grid grid-cols-2 gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-xl bg-indigo-600 px-3 py-2.5 text-center text-xs font-semibold text-white">Mi Panel</a>
                    <a href="{{ route('payments.index') }}" class="rounded-xl bg-slate-800 px-3 py-2.5 text-center text-xs font-semibold text-slate-200">Pagos y Facturas</a>
                    @can('admin')
                        <div class="col-span-2 pt-2 border-t border-slate-800/80 grid grid-cols-2 gap-2">
                            <a href="{{ route('admin.dashboard') }}" class="col-span-2 rounded-xl border border-indigo-500/40 bg-indigo-500/15 px-3 py-2 text-center text-xs font-semibold text-indigo-200">Panel Admin</a>
                            <a href="{{ route('admin.views.index') }}" class="rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-center text-xs font-medium text-slate-200">Vistas</a>
                            <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-center text-xs font-medium text-slate-200">Usuarios</a>
                            <a href="{{ route('courses.create') }}" class="rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-center text-xs font-medium text-indigo-300">+ Curso</a>
                            <a href="{{ route('categories.create') }}" class="rounded-xl border border-slate-700 bg-slate-900 px-3 py-2 text-center text-xs font-medium text-indigo-300">+ Especialización</a>
                        </div>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="rounded-xl border border-slate-700 px-3 py-2.5 text-center text-xs font-semibold text-slate-200">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-indigo-600 px-3 py-2.5 text-center text-xs font-semibold text-white">Crear Cuenta</a>
                @endauth
            </div>
        </div>
    </nav>
</header>
