@extends('layouts.plantilla')

@section('title', __('Panel de Administrador — Tensor Academy'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10">
    @include('admin.partials.nav', [
        'title' => __('Panel de Administrador'),
        'subtitle' => __('Centro de control para configurar vistas de usuario, gestionar roles y administrar cursos o especializaciones.'),
    ])

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 mb-10">
        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Usuarios Totales') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-white font-mono">{{ $kpis['users_total'] }}</p>
            <p class="mt-1 text-xs text-slate-400">
                <span class="text-indigo-300">{{ __(':count admins', ['count' => $kpis['admins_total']]) }}</span> &middot;
                <span class="text-cyan-300">{{ __(':count usuarios comunes', ['count' => $kpis['students_total']]) }}</span>
            </p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Vistas Habilitadas (Usuario)') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-emerald-300 font-mono">{{ $kpis['views_enabled_users'] }} / {{ $kpis['views_total'] }}</p>
            <a href="{{ route('admin.views.index') }}" class="mt-1 inline-block text-xs text-indigo-400 hover:text-indigo-300">{{ __('Configurar vistas') }} &rarr;</a>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Catálogo Académico') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-cyan-300 font-mono">{{ $kpis['courses_total'] }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ __(':categories especializaciones · :teams equipos', ['categories' => $kpis['categories_total'], 'teams' => $kpis['teams_total']]) }}</p>
        </div>

        <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-5">
            <span class="text-xs font-mono uppercase text-slate-400">{{ __('Ingresos Aprobados') }}</span>
            <p class="mt-2 text-3xl font-extrabold text-white font-mono">€{{ number_format($kpis['revenue_cents'] / 100, 2, ',', '.') }}</p>
            <p class="mt-1 text-xs text-slate-400">{{ __(':enrollments inscripciones · :messages mensajes', ['enrollments' => $kpis['enrollments_total'], 'messages' => $kpis['messages_total']]) }}</p>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <section class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-white">{{ __('Estado de Vistas de Usuario') }}</h2>
                        <p class="text-xs text-slate-400">{{ __('Control de visibilidad en el menú y permisos de acceso para invitados y usuarios comunes.') }}</p>
                    </div>
                    <a href="{{ route('admin.views.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 shrink-0">{{ __('Gestionar todas') }} &rarr;</a>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    @foreach ($viewSettings as $setting)
                        <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ __($setting->name) }}</p>
                                <p class="text-[11px] font-mono text-slate-500">{{ $setting->route_name }}</p>
                            </div>
                            <div class="flex flex-wrap justify-end gap-1.5 text-[11px] font-mono">
                                <span class="rounded-md px-2 py-0.5 {{ $setting->visible_in_nav ? 'bg-indigo-500/15 text-indigo-300' : 'bg-slate-800 text-slate-500' }}">
                                    {{ $setting->visible_in_nav ? __('Nav ON') : __('Nav OFF') }}
                                </span>
                                <span class="rounded-md px-2 py-0.5 {{ $setting->accessible_to_users ? 'bg-emerald-500/15 text-emerald-300' : 'bg-rose-500/15 text-rose-300' }}">
                                    {{ $setting->accessible_to_users ? __('Usuarios OK') : __('Solo Admin') }}
                                </span>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>

            <section class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <div class="flex items-center justify-between gap-4 mb-5">
                    <div>
                        <h2 class="text-lg font-bold text-white">{{ __('Usuarios Recientes') }}</h2>
                        <p class="text-xs text-slate-400">{{ __('Últimas cuentas registradas con su rol actual.') }}</p>
                    </div>
                    <a href="{{ route('admin.users.index') }}" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300 shrink-0">{{ __('Administrar usuarios') }} &rarr;</a>
                </div>

                <div class="space-y-3">
                    @forelse ($recentUsers as $account)
                        <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex flex-wrap items-center justify-between gap-3">
                            <div>
                                <p class="text-sm font-semibold text-white">{{ $account->name }}</p>
                                <p class="text-xs text-slate-400">{{ $account->email }}</p>
                            </div>
                            <div class="flex items-center gap-3 text-xs">
                                <span class="text-slate-400 font-mono">{{ __(':count cursos', ['count' => $account->enrollments_count]) }}</span>
                                <span class="rounded-full px-2.5 py-0.5 font-mono {{ $account->isAdmin() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-slate-800 text-cyan-300 border border-slate-700' }}">
                                    {{ $account->roleLabel() }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <p class="text-sm text-slate-400">{{ __('No hay usuarios registrados.') }}</p>
                    @endforelse
                </div>
            </section>
        </div>

        <aside class="space-y-6">
            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-4">{{ __('Creación Exclusiva Admin') }}</h2>
                <div class="space-y-2 text-sm">
                    <a href="{{ route('courses.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/70 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 hover:text-white transition">{{ __('+ Crear Curso ML') }}</a>
                    <a href="{{ route('categories.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/70 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 hover:text-white transition">{{ __('+ Crear Especialización') }}</a>
                    <a href="{{ route('teams.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/70 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 hover:text-white transition">{{ __('+ Crear Equipo ML') }}</a>
                    <a href="{{ route('games.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/70 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 hover:text-white transition">{{ __('+ Crear Competición') }}</a>
                    <a href="{{ route('players.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/70 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 hover:text-white transition">{{ __('+ Registrar Estudiante') }}</a>
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-4">{{ __('Inscripciones Recientes') }}</h2>
                <div class="space-y-3">
                    @forelse ($recentEnrollments as $enrollment)
                        <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3">
                            <p class="text-xs font-semibold text-white">{{ $enrollment->student_name }}</p>
                            <p class="text-xs text-indigo-300 truncate">{{ $enrollment->course?->name ?? __('Curso eliminado') }}</p>
                            <p class="text-[11px] font-mono text-slate-500 mt-1">{{ ucfirst($enrollment->plan) }} &middot; {{ $enrollment->status }}</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">{{ __('Sin inscripciones recientes.') }}</p>
                    @endforelse
                </div>
            </div>

            <div class="rounded-2xl border border-slate-800 bg-slate-900/70 p-6">
                <div class="flex items-center justify-between mb-4">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300">{{ __('Mensajes Recientes') }}</h2>
                    <a href="{{ route('admin.content.index') }}#mensajes" class="text-xs text-indigo-400 hover:text-indigo-300">{{ __('Ver todos') }}</a>
                </div>
                <div class="space-y-3">
                    @forelse ($recentMessages as $message)
                        <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-3">
                            <p class="text-xs font-semibold text-white">{{ $message->subject }}</p>
                            <p class="text-[11px] text-slate-400">{{ $message->name }} ({{ $message->email }})</p>
                        </div>
                    @empty
                        <p class="text-xs text-slate-400">{{ __('No hay mensajes de contacto.') }}</p>
                    @endforelse
                </div>
            </div>
        </aside>
    </div>
</div>
@endsection
