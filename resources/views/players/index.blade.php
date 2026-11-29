@extends('layouts.plantilla')

@section('title', 'Estudiantes de Tensor Academy')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">Comunidad</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">Directorio de Estudiantes</h1>
        </div>
        @can('admin')
            <a href="{{ route('players.create') }}" class="rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                + Registrar Estudiante
            </a>
        @endcan
    </div>

    <div class="overflow-x-auto rounded-2xl border border-slate-800 bg-slate-900/60">
        <table class="min-w-full divide-y divide-slate-800 text-sm">
            <thead class="bg-slate-900 text-xs uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-6 py-4 text-left">Estudiante</th>
                    <th class="px-6 py-4 text-left">ID / NIF</th>
                    <th class="px-6 py-4 text-left">Curso ML</th>
                    <th class="px-6 py-4 text-left">Equipo</th>
                    @can('admin')
                        <th class="px-6 py-4 text-right">Acciones</th>
                    @endcan
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @forelse ($players as $player)
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4">
                            <a href="{{ route('players.show', $player) }}" class="font-semibold text-white hover:text-indigo-300">{{ $player->full_name }}</a>
                            <span class="block text-xs text-slate-400">{{ $player->email ?? 'Sin email' }}</span>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-300">{{ $player->nif }}</td>
                        <td class="px-6 py-4 text-slate-300">{{ $player->course?->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-cyan-300">{{ $player->team?->name ?? '—' }}</td>
                        @can('admin')
                            <td class="px-6 py-4 text-right space-x-3 text-xs">
                                <a href="{{ route('players.edit', $player) }}" class="text-slate-300 hover:text-white">Editar</a>
                                <form action="{{ route('players.destroy', $player) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar estudiante?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                @empty
                    <tr>
                        <td colspan="@can('admin') 5 @else 4 @endcan" class="px-6 py-10 text-center text-slate-400">No hay estudiantes registrados todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
