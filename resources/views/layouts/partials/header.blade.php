<header x-data="{ mobileOpen: false, adminOpen: false, userOpen: false }" class="sticky top-0 z-50 border-b border-slate-800/80 bg-slate-950/85 backdrop-blur-xl">
    <nav class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex h-16 items-center justify-between gap-4">
            <a href="{{ route('home') }}" class="flex items-center gap-3 group shrink-0">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-400 shadow-lg shadow-indigo-500/25">
                    <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 3l8 4.5v9L12 21l-8-4.5v-9L12 3z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 12l8-4.5M12 12v9M12 12L4 7.5"/>
                    </svg>
                </div>
                <div class="leading-tight">
                    <span class="block text-base font-bold tracking-tight text-white group-hover:text-indigo-300 transition">Tensor Academy</span>
                    <span class="block text-[10px] font-mono uppercase tracking-widest text-cyan-400">Machine Learning &amp; AI</span>
                </div>
            </a>

            <div class="hidden xl:flex items-center gap-1 text-sm font-medium">
                @foreach ($navLinks as $item)
                    <a href="{{ route($item['route']) }}"
                       class="px-2.5 py-2 rounded-lg transition {{ request()->routeIs($item['match']) ? 'bg-indigo-500/15 text-indigo-300 font-semibold' : 'text-slate-300 hover:text-white hover:bg-slate-800/70' }}">
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </div>

            <div class="flex items-center gap-2">
                @auth
                    @can('admin')
                        <div class="relative hidden sm:block" @click.away="adminOpen = false">
                            <button @click="adminOpen = !adminOpen" type="button"
                                    class="inline-flex items-center gap-1.5 rounded-lg border border-indigo-500/40 bg-indigo-500/10 px-3 py-2 text-xs font-semibold text-indigo-200 hover:border-indigo-400 hover:text-white transition">
                                <span>Gestionar</span>
                                <svg class="h-3.5 w-3.5 text-indigo-300" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                                </svg>
                            </button>
                            <div x-show="adminOpen" x-transition style="display: none;"
                                 class="absolute right-0 mt-2 w-60 rounded-xl border border-slate-800 bg-slate-900 p-1.5 shadow-2xl shadow-black/50">
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-indigo-300 hover:bg-indigo-500/15 hover:text-white">Panel de Administrador</a>
                                <a href="{{ route('admin.views.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Gestionar Vistas de Usuario</a>
                                <a href="{{ route('admin.users.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Usuarios y Roles</a>
                                <div class="my-1 border-t border-slate-800"></div>
                                <a href="{{ route('courses.create') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nuevo Curso ML</a>
                                <a href="{{ route('categories.create') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nueva Especialización</a>
                                <a href="{{ route('teams.create') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nuevo Equipo ML</a>
                                <a href="{{ route('games.create') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">+ Nueva Competición</a>
                                <div class="my-1 border-t border-slate-800"></div>
                                <a href="{{ route('players.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">Directorio de Estudiantes</a>
                                <a href="{{ route('players.create') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-300 hover:bg-slate-800 hover:text-white">+ Registrar Estudiante</a>
                            </div>
                        </div>
                    @endcan

                    <div class="relative" @click.away="userOpen = false">
                        <button @click="userOpen = !userOpen" type="button"
                                class="flex items-center gap-2 rounded-xl border border-slate-700 bg-slate-900 px-2.5 py-1.5 text-xs font-semibold text-white hover:border-indigo-400 transition">
                            @if (auth()->user()->avatar)
                                <img src="{{ auth()->user()->avatar }}" alt="{{ auth()->user()->name }}" class="h-6 w-6 rounded-lg object-cover">
                            @else
                                <span class="flex h-6 w-6 items-center justify-center rounded-lg bg-indigo-600 text-[11px] font-bold">{{ auth()->user()->initials() }}</span>
                            @endif
                            <span class="hidden sm:inline max-w-[100px] truncate">{{ auth()->user()->name }}</span>
                        </button>
                        <div x-show="userOpen" x-transition style="display: none;"
                             class="absolute right-0 mt-2 w-52 rounded-xl border border-slate-800 bg-slate-900 p-1.5 shadow-2xl shadow-black/50">
                            <div class="px-3 py-1.5 text-[11px] font-mono uppercase tracking-wider text-slate-400 border-b border-slate-800 mb-1">
                                {{ auth()->user()->roleLabel() }}
                            </div>
                            <a href="{{ route('dashboard') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Mi Panel</a>
                            @can('admin')
                                <a href="{{ route('admin.dashboard') }}" class="block rounded-lg px-3 py-2 text-sm font-semibold text-cyan-300 hover:bg-indigo-500/15 hover:text-white">Panel de Administrador</a>
                            @endcan
                            <a href="{{ route('payments.index') }}" class="block rounded-lg px-3 py-2 text-sm text-slate-200 hover:bg-indigo-500/15 hover:text-indigo-300">Pagos y Facturas</a>
                            <form action="{{ route('logout') }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full text-left rounded-lg px-3 py-2 text-sm text-rose-300 hover:bg-rose-500/15">Cerrar Sesión</button>
                            </form>
                        </div>
                    </div>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex rounded-lg border border-slate-700 px-3 py-2 text-xs font-semibold text-slate-200 hover:border-indigo-400 hover:text-white transition">
                        Entrar
                    </a>
                    <a href="{{ route('register') }}" class="inline-flex rounded-lg bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                        Registro
                    </a>
                @endauth

                <button @click="mobileOpen = !mobileOpen" type="button"
                        class="xl:hidden inline-flex items-center justify-center rounded-lg border border-slate-800 bg-slate-900 p-2 text-slate-300 hover:text-white">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                        <path x-show="!mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16"/>
                        <path x-show="mobileOpen" stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>
        </div>

        <div x-show="mobileOpen" x-transition style="display: none;" class="xl:hidden border-t border-slate-800 py-3 space-y-1">
            @foreach ($navLinks as $item)
                <a href="{{ route($item['route']) }}"
                   class="block px-3 py-2 rounded-lg text-sm {{ request()->routeIs($item['match']) ? 'bg-indigo-500/15 text-indigo-300 font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                    {{ $item['label'] }}
                </a>
            @endforeach
            <div class="pt-2 mt-2 border-t border-slate-800 grid grid-cols-2 gap-2">
                @auth
                    <a href="{{ route('dashboard') }}" class="rounded-lg bg-indigo-600 px-3 py-2 text-center text-xs font-semibold text-white">Mi Panel</a>
                    <a href="{{ route('payments.index') }}" class="rounded-lg bg-slate-800 px-3 py-2 text-center text-xs font-semibold text-slate-200">Pagos y Facturas</a>
                    @can('admin')
                        <a href="{{ route('admin.dashboard') }}" class="col-span-2 rounded-lg border border-indigo-500/40 bg-indigo-500/15 px-3 py-2 text-center text-xs font-semibold text-indigo-200">Panel Admin</a>
                    @endcan
                @else
                    <a href="{{ route('login') }}" class="rounded-lg border border-slate-700 px-3 py-2 text-center text-xs font-semibold text-slate-200">Iniciar Sesión</a>
                    <a href="{{ route('register') }}" class="rounded-lg bg-indigo-600 px-3 py-2 text-center text-xs font-semibold text-white">Crear Cuenta</a>
                @endauth
            </div>
        </div>
    </nav>
</header>
