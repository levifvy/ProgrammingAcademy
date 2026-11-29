@extends('layouts.plantilla')

@section('title', __('Gestión de Vistas de Usuario — Admin'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8">
    @include('admin.partials.nav', [
        'title' => __('Gestión de Vistas de Usuario'),
        'subtitle' => __('Configura qué secciones son visibles en la barra de navegación y quién puede acceder a cada vista (Invitados vs Usuarios comunes). Los administradores siempre conservan acceso total.'),
    ])

    <div class="lg:hidden space-y-4">
        @foreach ($settings as $setting)
            <form action="{{ route('admin.views.update', $setting) }}" method="POST"
                  class="surface-card p-5 space-y-4">
                @csrf
                @method('PATCH')
                <div class="flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <div class="flex flex-wrap items-center gap-2">
                            <h2 class="font-bold text-white">{{ __($setting->name) }}</h2>
                            <a href="{{ route($setting->route_name) }}" target="_blank" class="text-[11px] font-mono text-cyan-400 hover:underline">
                                {{ __('Abrir') }} &nearr;
                            </a>
                        </div>
                        <p class="text-xs text-slate-400 mt-1">{{ __($setting->description) }}</p>
                        <span class="inline-block mt-1 text-[11px] font-mono text-slate-500">{{ $setting->route_name }}</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-3 gap-2.5 pt-3 border-t border-slate-800 text-xs">
                    <label class="flex items-center justify-between gap-2 rounded-xl border border-slate-800 bg-slate-950/70 px-3 py-2 cursor-pointer">
                        <span class="text-slate-300">{{ __('Visible en menú') }}</span>
                        <input type="checkbox" name="visible_in_nav" value="1" @checked($setting->visible_in_nav)
                               class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-indigo-600">
                    </label>
                    <label class="flex items-center justify-between gap-2 rounded-xl border border-slate-800 bg-slate-950/70 px-3 py-2 cursor-pointer">
                        <span class="text-slate-300">{{ __('Invitados') }}</span>
                        <input type="checkbox" name="accessible_to_guests" value="1" @checked($setting->accessible_to_guests)
                               class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-cyan-500">
                    </label>
                    <label class="flex items-center justify-between gap-2 rounded-xl border border-slate-800 bg-slate-950/70 px-3 py-2 cursor-pointer">
                        <span class="text-slate-300">{{ __('Usuarios comunes') }}</span>
                        <input type="checkbox" name="accessible_to_users" value="1" @checked($setting->accessible_to_users)
                               class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-emerald-500">
                    </label>
                </div>

                <div class="flex items-center justify-between gap-3 pt-2">
                    <span class="text-[11px] font-mono text-slate-500">
                        {{ $setting->updatedBy ? __('Editado por :name', ['name' => $setting->updatedBy->name]) : __('Configuración inicial') }}
                    </span>
                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                        {{ __('Guardar') }}
                    </button>
                </div>
            </form>
        @endforeach
    </div>

    <div class="hidden lg:block overflow-hidden surface-card rounded-3xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800 text-sm">
                <thead class="bg-slate-950/80 text-xs font-mono uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-4 text-left">{{ __('Vista / Módulo') }}</th>
                        <th class="px-6 py-4 text-center">{{ __('Visible en Menú') }}</th>
                        <th class="px-6 py-4 text-center">{{ __('Acceso Invitados') }}</th>
                        <th class="px-6 py-4 text-center">{{ __('Acceso Usuarios Comunes') }}</th>
                        <th class="px-6 py-4 text-left">{{ __('Última Modificación') }}</th>
                        <th class="px-6 py-4 text-right">{{ __('Guardar') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @foreach ($settings as $setting)
                        @php $formId = 'view-setting-' . $setting->id; @endphp
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-2">
                                    <span class="font-semibold text-white">{{ __($setting->name) }}</span>
                                    <a href="{{ route($setting->route_name) }}" target="_blank" class="text-[11px] font-mono text-cyan-400 hover:underline">
                                        {{ __('Abrir') }} &nearr;
                                    </a>
                                </div>
                                <p class="text-xs text-slate-400 mt-1 max-w-md">{{ __($setting->description) }}</p>
                                <span class="inline-block mt-1 text-[11px] font-mono text-slate-500">{{ $setting->route_name }}</span>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <label class="inline-flex items-center justify-center gap-2 cursor-pointer">
                                    <input type="checkbox" form="{{ $formId }}" name="visible_in_nav" value="1"
                                           @checked($setting->visible_in_nav)
                                           class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-indigo-600 focus:ring-indigo-500">
                                    <span class="text-xs font-mono {{ $setting->visible_in_nav ? 'text-indigo-300' : 'text-slate-500' }}">
                                        {{ $setting->visible_in_nav ? __('Sí') : __('Oculto') }}
                                    </span>
                                </label>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <label class="inline-flex items-center justify-center gap-2 cursor-pointer">
                                    <input type="checkbox" form="{{ $formId }}" name="accessible_to_guests" value="1"
                                           @checked($setting->accessible_to_guests)
                                           class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-cyan-500 focus:ring-cyan-500">
                                    <span class="text-xs font-mono {{ $setting->accessible_to_guests ? 'text-cyan-300' : 'text-slate-500' }}">
                                        {{ $setting->accessible_to_guests ? __('Público') : __('Bloqueado') }}
                                    </span>
                                </label>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <label class="inline-flex items-center justify-center gap-2 cursor-pointer">
                                    <input type="checkbox" form="{{ $formId }}" name="accessible_to_users" value="1"
                                           @checked($setting->accessible_to_users)
                                           class="h-4 w-4 rounded border-slate-700 bg-slate-950 text-emerald-500 focus:ring-emerald-500">
                                    <span class="text-xs font-mono {{ $setting->accessible_to_users ? 'text-emerald-300' : 'text-rose-300' }}">
                                        {{ $setting->accessible_to_users ? __('Permitido') : __('Solo Admin') }}
                                    </span>
                                </label>
                            </td>

                            <td class="px-6 py-4 text-xs text-slate-400">
                                @if ($setting->updatedBy)
                                    <span class="block text-slate-300">{{ $setting->updatedBy->name }}</span>
                                    <span class="font-mono text-[11px] text-slate-500">{{ $setting->updated_at?->format('d/m/Y H:i') }}</span>
                                @else
                                    <span class="font-mono text-slate-500">{{ __('Configuración inicial') }}</span>
                                @endif
                            </td>

                            <td class="px-6 py-4 text-right">
                                <form id="{{ $formId }}" action="{{ route('admin.views.update', $setting) }}" method="POST" class="inline">
                                    @csrf
                                    @method('PATCH')
                                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                                        {{ __('Guardar') }}
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="surface-card rounded-3xl p-5 sm:p-8">
        <h2 class="text-lg font-bold text-white mb-2">{{ __('Matriz de Permisos por Rol') }}</h2>
        <p class="text-xs text-slate-400 mb-6">{{ __('Resumen de capacidades activas en la plataforma según el rol asignado al usuario.') }}</p>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
            <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-5 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-bold text-cyan-300">{{ __('Usuario Común (student)') }}</h3>
                    <span class="rounded-full bg-slate-800 px-2.5 py-0.5 text-[11px] font-mono text-slate-300">{{ __('Lectura y Matrícula') }}</span>
                </div>
                <ul class="space-y-1.5 text-xs text-slate-300">
                    <li>&bull; {{ __('Explorar vistas habilitadas por el administrador (Cursos, Rutas, Equipos, Ranking).') }}</li>
                    <li>&bull; {{ __('Matricularse en cursos y gestionar sus propios pagos/reembolsos.') }}</li>
                    <li>&bull; {{ __('Subir foto de perfil, gestionar galería de imágenes y cuentas OAuth2.') }}</li>
                    <li class="text-rose-300">&times; {{ __('Sin acceso a crear, editar o eliminar cursos, especializaciones, equipos o competiciones.') }}</li>
                    <li class="text-rose-300">&times; {{ __('Sin acceso al Panel de Administrador ni gestión de usuarios.') }}</li>
                </ul>
            </div>

            <div class="rounded-2xl border border-indigo-500/30 bg-indigo-50/70 dark:bg-indigo-950/20 p-5 space-y-2.5">
                <div class="flex items-center justify-between gap-2">
                    <h3 class="font-bold text-indigo-300">{{ __('Administrador (admin)') }}</h3>
                    <span class="rounded-full bg-indigo-500/20 px-2.5 py-0.5 text-[11px] font-mono text-indigo-300">{{ __('Control Total') }}</span>
                </div>
                <ul class="space-y-1.5 text-xs text-slate-300">
                    <li>&bull; {!! __('Acceso completo al Panel de Administrador (:path).', ['path' => '<code class="text-cyan-300">/admin</code>']) !!}</li>
                    <li>&bull; {{ __('Configurar visibilidad y acceso por rol de las vistas de usuario.') }}</li>
                    <li>&bull; {{ __('Crear usuarios y asignar/cambiar roles entre Usuario común y Administrador.') }}</li>
                    <li>&bull; {{ __('Crear, editar y eliminar cursos, especializaciones, equipos, competiciones y estudiantes.') }}</li>
                    <li>&bull; {{ __('Supervisar pagos globales, reembolsos y eventos webhook de Stripe.') }}</li>
                </ul>
            </div>
        </div>
    </div>
</div>
@endsection
