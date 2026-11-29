@extends('layouts.plantilla')

@section('title', __('Usuarios y Roles — Admin'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8" x-data="{ showCreateForm: {{ $errors->hasAny(['name', 'email', 'password', 'role']) ? 'true' : 'false' }} }">
    @include('admin.partials.nav', [
        'title' => __('Gestión de Usuarios y Roles'),
        'subtitle' => __('Administra cuentas registradas, asigna roles de Usuario común o Administrador y crea nuevos accesos.'),
    ])

    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-4">
        <div class="flex flex-wrap items-center gap-2.5 text-xs font-mono">
            <span class="rounded-xl border border-slate-800 bg-slate-900/70 px-3.5 py-2 text-slate-300">{{ __('Total:') }} <strong class="text-white">{{ $counts['total'] }}</strong></span>
            <span class="rounded-xl border border-indigo-500/30 bg-indigo-500/10 px-3.5 py-2 text-indigo-300">{{ __('Admins:') }} <strong>{{ $counts['admins'] }}</strong></span>
            <span class="rounded-xl border border-cyan-500/30 bg-cyan-500/10 px-3.5 py-2 text-cyan-300">{{ __('Usuarios comunes:') }} <strong>{{ $counts['students'] }}</strong></span>
        </div>

        <button @click="showCreateForm = !showCreateForm" type="button"
                class="w-full lg:w-auto inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-xs font-semibold text-white hover:bg-indigo-500 transition">
            <span x-text="showCreateForm ? @js(__('Ocultar formulario')) : @js(__('+ Crear Usuario'))">{{ __('+ Crear Usuario') }}</span>
        </button>
    </div>

    <div x-show="showCreateForm" x-transition x-cloak
         class="surface-card rounded-3xl border-indigo-500/30 p-5 sm:p-8">
        <h2 class="text-lg font-bold text-white mb-4">{{ __('Registrar Nuevo Usuario') }}</h2>
        <form action="{{ route('admin.users.store') }}" method="POST" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 items-end">
            @csrf
            <div>
                <label class="block text-xs text-slate-400 mb-1">{{ __('Nombre completo') }}</label>
                <input type="text" name="name" required value="{{ old('name') }}" placeholder="{{ __('Nombre y apellido') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">{{ __('Correo electrónico') }}</label>
                <input type="email" name="email" required value="{{ old('email') }}" placeholder="usuario@tensoracademy.ai"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">{{ __('Rol') }}</label>
                <select name="role" class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                    <option value="{{ \App\Models\User::ROLE_STUDENT }}" @selected(old('role') === \App\Models\User::ROLE_STUDENT)>{{ __('Usuario común') }}</option>
                    <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(old('role') === \App\Models\User::ROLE_ADMIN)>{{ __('Administrador') }}</option>
                </select>
            </div>
            <div>
                <label class="block text-xs text-slate-400 mb-1">{{ __('Contraseña') }}</label>
                <input type="password" name="password" required placeholder="{{ __('Mín. 8, letras y números') }}"
                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
            </div>
            <div class="sm:col-span-2 lg:col-span-1">
                <label class="block text-xs text-slate-400 mb-1">{{ __('Confirmar contraseña') }}</label>
                <div class="flex gap-2">
                    <input type="password" name="password_confirmation" required placeholder="{{ __('Repite contraseña') }}"
                           class="w-full min-w-0 rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                    <button type="submit" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500 shrink-0">
                        {{ __('Crear') }}
                    </button>
                </div>
            </div>
        </form>
    </div>

    <form method="GET" action="{{ route('admin.users.index') }}" class="surface-card grid grid-cols-1 md:grid-cols-4 gap-3.5 p-4">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="{{ __('Buscar por nombre o correo...') }}"
               class="md:col-span-2 rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-white placeholder-slate-500">
        <select name="role" class="rounded-xl border border-slate-700 bg-slate-950 px-4 py-2 text-sm text-slate-200">
            <option value="">{{ __('Todos los roles') }}</option>
            <option value="{{ \App\Models\User::ROLE_STUDENT }}" @selected(request('role') === \App\Models\User::ROLE_STUDENT)>{{ __('Usuario común') }}</option>
            <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected(request('role') === \App\Models\User::ROLE_ADMIN)>{{ __('Administrador') }}</option>
        </select>
        <div class="flex gap-2">
            <button type="submit" class="flex-1 rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">{{ __('Filtrar') }}</button>
            <a href="{{ route('admin.users.index') }}" class="rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-300 hover:text-white flex items-center">{{ __('Limpiar') }}</a>
        </div>
    </form>

    <div class="md:hidden space-y-3.5">
        @forelse ($users as $account)
            @php
                $isSelf = auth()->user()->is($account);
                $accountAvatar = $account->avatarUrl();
            @endphp
            <article class="surface-card p-5 space-y-3.5">
                <div class="flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($accountAvatar)
                            <img src="{{ $accountAvatar }}" alt="{{ $account->name }}" class="h-10 w-10 rounded-xl object-cover border border-indigo-500/40 shrink-0">
                        @else
                            <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-slate-800 text-xs font-bold text-white shrink-0">
                                {{ $account->initials() }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <p class="font-semibold text-white truncate">
                                {{ $account->name }}
                                @if ($isSelf)
                                    <span class="ml-1 rounded bg-emerald-500/15 px-1.5 py-0.5 text-[10px] font-mono text-emerald-300">{{ __('Tú') }}</span>
                                @endif
                            </p>
                            <p class="text-xs text-slate-400 truncate">{{ $account->email }}</p>
                        </div>
                    </div>
                    <span class="inline-flex rounded-full px-2.5 py-0.5 text-[11px] font-mono shrink-0 {{ $account->isAdmin() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-slate-800 text-cyan-300 border border-slate-700' }}">
                        {{ $account->roleLabel() }}
                    </span>
                </div>

                <div class="flex items-center justify-between text-xs text-slate-400 pt-2 border-t border-slate-800">
                    <span class="font-mono">{{ __(':courses cursos / :payments pagos', ['courses' => $account->enrollments_count, 'payments' => $account->payments_count]) }}</span>
                    <span>{{ $account->oauth_provider ? 'OAuth2: ' . ucfirst($account->oauth_provider) : __('Email / Contraseña') }}</span>
                </div>

                <div class="pt-2 border-t border-slate-800 flex flex-wrap items-center justify-between gap-2">
                    <form action="{{ route('admin.users.role.update', $account) }}" method="POST" class="flex-1 flex items-center gap-2 min-w-[180px]">
                        @csrf
                        @method('PATCH')
                        <select name="role" @disabled($isSelf)
                                class="flex-1 rounded-lg border border-slate-700 bg-slate-950 px-2.5 py-1.5 text-xs text-white disabled:opacity-50">
                            <option value="{{ \App\Models\User::ROLE_STUDENT }}" @selected(! $account->isAdmin())>{{ __('Usuario común') }}</option>
                            <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected($account->isAdmin())>{{ __('Administrador') }}</option>
                        </select>
                        <button type="submit" @disabled($isSelf)
                                class="rounded-lg border border-indigo-500/40 bg-indigo-500/10 px-3 py-1.5 text-xs font-semibold text-indigo-300 hover:bg-indigo-600 hover:text-white disabled:opacity-40 disabled:pointer-events-none transition">
                            {{ __('Actualizar') }}
                        </button>
                    </form>

                    <form action="{{ route('admin.users.destroy', $account) }}" method="POST"
                          onsubmit="return confirm(@js(__('¿Eliminar permanentemente a :name?', ['name' => $account->name])))">
                        @csrf
                        @method('DELETE')
                        <button type="submit" @disabled($isSelf)
                                class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 disabled:opacity-40 disabled:pointer-events-none transition">
                            {{ __('Eliminar') }}
                        </button>
                    </form>
                </div>
            </article>
        @empty
            <div class="surface-card p-8 text-center text-slate-400">{{ __('No se encontraron usuarios con ese criterio.') }}</div>
        @endforelse
    </div>

    <div class="hidden md:block overflow-hidden surface-card rounded-3xl">
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800 text-sm">
                <thead class="bg-slate-950/80 text-xs font-mono uppercase tracking-wider text-slate-400">
                    <tr>
                        <th class="px-6 py-4 text-left">{{ __('Usuario') }}</th>
                        <th class="px-6 py-4 text-left">{{ __('Rol Actual') }}</th>
                        <th class="px-6 py-4 text-center">{{ __('Cursos / Pagos') }}</th>
                        <th class="px-6 py-4 text-left">{{ __('Autenticación') }}</th>
                        <th class="px-6 py-4 text-right">{{ __('Cambiar Rol y Acciones') }}</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/80">
                    @forelse ($users as $account)
                        @php
                            $isSelf = auth()->user()->is($account);
                            $accountAvatar = $account->avatarUrl();
                        @endphp
                        <tr class="hover:bg-slate-800/30 transition">
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    @if ($accountAvatar)
                                        <img src="{{ $accountAvatar }}" alt="{{ $account->name }}" class="h-9 w-9 rounded-xl object-cover border border-indigo-500/40 shrink-0">
                                    @else
                                        <span class="flex h-9 w-9 items-center justify-center rounded-xl bg-slate-800 text-xs font-bold text-white shrink-0">
                                            {{ $account->initials() }}
                                        </span>
                                    @endif
                                    <div>
                                        <p class="font-semibold text-white">
                                            {{ $account->name }}
                                            @if ($isSelf)
                                                <span class="ml-1 rounded bg-emerald-500/15 px-1.5 py-0.5 text-[10px] font-mono text-emerald-300">{{ __('Tú') }}</span>
                                            @endif
                                        </p>
                                        <p class="text-xs text-slate-400">{{ $account->email }}</p>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="inline-flex rounded-full px-2.5 py-0.5 text-xs font-mono {{ $account->isAdmin() ? 'bg-indigo-500/20 text-indigo-300 border border-indigo-500/30' : 'bg-slate-800 text-cyan-300 border border-slate-700' }}">
                                    {{ $account->roleLabel() }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-center font-mono text-xs text-slate-300">
                                {{ $account->enrollments_count }} / {{ $account->payments_count }}
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-400">
                                {{ $account->oauth_provider ? 'OAuth2: ' . ucfirst($account->oauth_provider) : __('Email / Contraseña') }}
                            </td>
                            <td class="px-6 py-4 text-right">
                                <div class="inline-flex items-center gap-2">
                                    <form action="{{ route('admin.users.role.update', $account) }}" method="POST" class="inline-flex items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <select name="role" @disabled($isSelf)
                                                class="rounded-lg border border-slate-700 bg-slate-950 px-2.5 py-1.5 text-xs text-white disabled:opacity-50">
                                            <option value="{{ \App\Models\User::ROLE_STUDENT }}" @selected(! $account->isAdmin())>{{ __('Usuario común') }}</option>
                                            <option value="{{ \App\Models\User::ROLE_ADMIN }}" @selected($account->isAdmin())>{{ __('Administrador') }}</option>
                                        </select>
                                        <button type="submit" @disabled($isSelf)
                                                class="rounded-lg border border-indigo-500/40 bg-indigo-500/10 px-3 py-1.5 text-xs font-semibold text-indigo-300 hover:bg-indigo-600 hover:text-white disabled:opacity-40 disabled:pointer-events-none transition">
                                            {{ __('Actualizar') }}
                                        </button>
                                    </form>

                                    <form action="{{ route('admin.users.destroy', $account) }}" method="POST" class="inline"
                                          onsubmit="return confirm(@js(__('¿Eliminar permanentemente a :name?', ['name' => $account->name])))">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" @disabled($isSelf)
                                                class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 disabled:opacity-40 disabled:pointer-events-none transition">
                                            {{ __('Eliminar') }}
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-6 py-10 text-center text-slate-400">{{ __('No se encontraron usuarios con ese criterio.') }}</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($users->hasPages())
            <div class="border-t border-slate-800 px-6 py-4">
                {{ $users->links() }}
            </div>
        @endif
    </div>

    @if ($users->hasPages())
        <div class="md:hidden">
            {{ $users->links() }}
        </div>
    @endif
</div>
@endsection
