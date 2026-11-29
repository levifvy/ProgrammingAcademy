@extends('layouts.plantilla')

@section('title', 'Mi Panel — Tensor Academy')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="rounded-3xl border border-slate-800 bg-slate-900/70 p-8 mb-10 flex flex-col md:flex-row md:items-center justify-between gap-6">
        <div class="flex items-center gap-5">
            @if ($user->avatar)
                <img src="{{ $user->avatar }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-2xl object-cover border border-indigo-500/40">
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-cyan-400 text-xl font-bold text-white">
                    {{ $user->initials() }}
                </div>
            @endif
            <div>
                <div class="flex flex-wrap items-center gap-2">
                    <span class="rounded-full bg-indigo-500/15 px-2.5 py-0.5 text-[11px] font-mono uppercase text-indigo-300">{{ $user->roleLabel() }}</span>
                    @if ($user->oauth_provider)
                        <span class="rounded-full bg-emerald-500/15 px-2.5 py-0.5 text-[11px] font-mono text-emerald-300">
                            OAuth2: {{ ucfirst($user->oauth_provider) }} conectado
                        </span>
                    @endif
                </div>
                <h1 class="mt-1 text-2xl sm:text-3xl font-extrabold text-white">Hola, {{ $user->name }}</h1>
                <p class="text-sm text-slate-400">{{ $user->email }}</p>
            </div>
        </div>

        <div class="flex flex-wrap gap-3">
            @can('admin')
                <a href="{{ route('admin.dashboard') }}" class="rounded-xl border border-indigo-500/40 bg-indigo-500/15 px-5 py-2.5 text-sm font-semibold text-indigo-200 hover:bg-indigo-600 hover:text-white transition">
                    Panel de Administrador
                </a>
            @endcan
            <a href="{{ route('courses.index') }}" class="rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                Explorar Cursos ML
            </a>
            <form action="{{ route('logout') }}" method="POST">
                @csrf
                <button type="submit" class="rounded-xl border border-slate-700 bg-slate-950 px-5 py-2.5 text-sm font-semibold text-slate-300 hover:text-white transition">
                    Cerrar Sesión
                </button>
            </form>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <section class="space-y-4">
                <h2 class="text-xl font-bold text-white">Mis Cursos Inscritos ({{ $enrollments->count() }})</h2>
                @forelse ($enrollments as $enrollment)
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div>
                            <span class="text-xs font-mono text-indigo-300">{{ $enrollment->course->category->name }}</span>
                            <h3 class="mt-1 text-lg font-bold text-white">
                                <a href="{{ route('courses.show', $enrollment->course) }}" class="hover:text-indigo-300">{{ $enrollment->course->name }}</a>
                            </h3>
                            <p class="text-xs text-slate-400 mt-1">Plan: {{ ucfirst($enrollment->plan) }} &middot; Estado: <span class="text-emerald-400">{{ $enrollment->status }}</span></p>
                        </div>
                        <a href="{{ route('courses.show', $enrollment->course) }}" class="rounded-xl border border-indigo-500/40 bg-indigo-500/10 px-4 py-2 text-xs font-semibold text-indigo-300 hover:bg-indigo-600 hover:text-white transition shrink-0">
                            Ir al curso &rarr;
                        </a>
                    </div>
                @empty
                    <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-10 text-center">
                        <p class="text-slate-300">Todavía no estás inscrito en ningún curso de Machine Learning.</p>
                        <a href="{{ route('courses.index') }}" class="mt-4 inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500">
                            Descubrir cursos
                        </a>
                    </div>
                @endforelse
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">Mis Pagos y Recibos</h2>
                        <p class="text-xs text-slate-400">Historial reciente procesado con Stripe Simulator.</p>
                    </div>
                    <a href="{{ route('payments.index') }}" class="text-xs font-semibold text-indigo-300 hover:text-indigo-200">
                        Ver todos &rarr;
                    </a>
                </div>

                @forelse ($payments as $payment)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-white">{{ $payment->item_name }}</p>
                            <p class="text-xs text-slate-400 font-mono">
                                {{ $payment->invoiceNumber() }} &middot; {{ $payment->formattedAmount() }} &middot; {{ $payment->statusLabel() }}
                            </p>
                        </div>
                        @if (in_array($payment->status, ['pending', 'requires_action', 'failed'], true))
                            <a href="{{ route('checkout.show', $payment) }}" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">
                                Completar pago
                            </a>
                        @else
                            <a href="{{ route('payments.receipt', $payment) }}" class="rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs font-semibold text-slate-200 hover:border-indigo-400">
                                Ver recibo
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400">Aún no tienes pagos registrados. Explora nuestros <a href="{{ route('plans') }}" class="text-indigo-300 hover:underline">planes</a> o cursos.</p>
                @endforelse
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6 space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-white">Seguridad y Conexiones OAuth2</h2>
                    <p class="text-xs text-slate-400 mt-1">Gestiona tu proveedor OAuth2 (Google / GitHub) y tu contraseña local de respaldo.</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-white">Google OAuth2</p>
                            <p class="text-xs text-slate-400">
                                @if ($user->oauth_provider === 'google')
                                    <span class="text-emerald-400">Vinculado</span>
                                @elseif ($googleEnabled)
                                    Disponible para vincular
                                @else
                                    No configurado
                                @endif
                            </p>
                        </div>
                        @if ($user->oauth_provider === 'google')
                            <form action="{{ route('oauth.unlink') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                                    Desvincular
                                </button>
                            </form>
                        @elseif ($googleEnabled)
                            <a href="{{ route('oauth.redirect', 'google') }}" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">
                                Vincular
                            </a>
                        @endif
                    </div>

                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-white">GitHub OAuth2</p>
                            <p class="text-xs text-slate-400">
                                @if ($user->oauth_provider === 'github')
                                    <span class="text-emerald-400">Vinculado</span>
                                @elseif ($githubEnabled)
                                    Disponible para vincular
                                @else
                                    No configurado
                                @endif
                            </p>
                        </div>
                        @if ($user->oauth_provider === 'github')
                            <form action="{{ route('oauth.unlink') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                                    Desvincular
                                </button>
                            </form>
                        @elseif ($githubEnabled)
                            <a href="{{ route('oauth.redirect', 'github') }}" class="rounded-lg bg-slate-800 border border-slate-700 px-3 py-1.5 text-xs font-semibold text-white hover:border-cyan-400">
                                Vincular
                            </a>
                        @endif
                    </div>
                </div>

                <form action="{{ route('password.update') }}" method="POST" class="pt-4 border-t border-slate-800 space-y-4">
                    @csrf
                    @method('PUT')
                    <h3 class="text-sm font-semibold text-white">
                        {{ $user->password ? 'Cambiar contraseña local' : 'Establecer contraseña local de respaldo' }}
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if ($user->password)
                            <div class="sm:col-span-2">
                                <label class="block text-xs text-slate-400 mb-1">Contraseña actual</label>
                                <input type="password" name="current_password" required
                                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                            </div>
                        @endif
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Nueva contraseña (mín. 8, letras y números)</label>
                            <input type="password" name="password" required
                                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">Confirmar contraseña</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                        </div>
                    </div>
                    <button type="submit" class="rounded-xl bg-slate-800 border border-slate-700 px-4 py-2 text-xs font-semibold text-white hover:border-indigo-400 transition">
                        Guardar contraseña
                    </button>
                </form>
            </section>
        </div>

        <aside class="space-y-6">
            @can('admin')
                <div class="rounded-2xl border border-indigo-500/30 bg-slate-900/60 p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-indigo-300 mb-4">Accesos de Gestión (Admin)</h2>
                    <div class="space-y-2 text-sm">
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-xl border border-indigo-500/40 bg-indigo-500/10 px-4 py-2.5 font-semibold text-indigo-200 hover:bg-indigo-600 hover:text-white transition">Panel de Administrador</a>
                        <a href="{{ route('admin.views.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">Gestionar Vistas de Usuario</a>
                        <a href="{{ route('admin.users.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">Usuarios y Roles</a>
                        <a href="{{ route('courses.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">+ Nuevo Curso ML</a>
                        <a href="{{ route('categories.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">+ Nueva Especialización</a>
                        <a href="{{ route('teams.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">+ Nuevo Equipo ML</a>
                        <a href="{{ route('games.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">+ Nueva Competición</a>
                    </div>
                </div>
            @else
                <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-4">Accesos Rápidos</h2>
                    <div class="space-y-2 text-sm">
                        <a href="{{ route('courses.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">Catálogo de Cursos ML</a>
                        <a href="{{ route('categories.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">Rutas de Especialización</a>
                        <a href="{{ route('games.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">Competiciones &amp; Benchmarks</a>
                        <a href="{{ route('plans') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">Planes de Suscripción</a>
                        <a href="{{ route('payments.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50">Mis Pagos y Facturas</a>
                    </div>
                </div>
            @endcan

            <div class="rounded-2xl border border-slate-800 bg-slate-900/60 p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-4">Recomendados para ti</h2>
                <div class="space-y-3">
                    @foreach ($recommendedCourses as $course)
                        <a href="{{ route('courses.show', $course) }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 hover:border-cyan-500/40 transition">
                            <p class="text-sm font-semibold text-white">{{ $course->name }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ $course->level }} &middot; {{ $course->duration_weeks }} semanas</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
