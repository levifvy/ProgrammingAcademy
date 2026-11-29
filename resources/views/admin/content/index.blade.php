@extends('layouts.plantilla')

@section('title', 'Contenido ML — Admin')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-10 space-y-8 sm:space-y-10">
    @include('admin.partials.nav', [
        'title' => 'Gestión Centralizada de Contenido ML',
        'subtitle' => 'Administra cursos, especializaciones, equipos, competiciones, estudiantes y mensajes desde un único panel exclusivo para administradores.',
    ])

    <section class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
        <div class="flex flex-wrap items-center justify-between gap-4 mb-5">
            <div>
                <h2 class="text-lg font-bold text-white">Cursos de Machine Learning ({{ $courses->count() }})</h2>
                <p class="text-xs text-slate-400">Creación, edición y borrado exclusivos de administrador.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="rounded-xl bg-indigo-600 px-4 py-2 text-xs font-semibold text-white hover:bg-indigo-500">+ Nuevo Curso ML</a>
        </div>

        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-slate-800 text-sm">
                <thead class="text-xs font-mono uppercase text-slate-400">
                    <tr>
                        <th class="py-3 pr-4 text-left">Curso</th>
                        <th class="py-3 px-4 text-left">Especialización</th>
                        <th class="py-3 px-4 text-left">Nivel</th>
                        <th class="py-3 px-4 text-right">Precio</th>
                        <th class="py-3 pl-4 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-800/70">
                    @foreach ($courses as $course)
                        <tr>
                            <td class="py-3 pr-4 font-semibold text-white">
                                <a href="{{ route('courses.show', $course) }}" class="hover:text-indigo-300">{{ $course->name }}</a>
                            </td>
                            <td class="py-3 px-4 text-slate-300">{{ $course->category->name }}</td>
                            <td class="py-3 px-4 font-mono text-xs text-cyan-300">{{ $course->level }}</td>
                            <td class="py-3 px-4 text-right font-mono text-white">€{{ number_format($course->price, 2) }}</td>
                            <td class="py-3 pl-4 text-right text-xs space-x-3">
                                <a href="{{ route('courses.edit', $course) }}" class="text-indigo-300 hover:text-white">Editar</a>
                                <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('¿Eliminar curso {{ $course->name }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <section class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-bold text-white">Especializaciones ({{ $categories->count() }})</h2>
                <a href="{{ route('categories.create') }}" class="rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500">+ Nueva</a>
            </div>
            <div class="space-y-3">
                @foreach ($categories as $category)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-white">{{ $category->name }}</p>
                            <p class="text-xs text-slate-400">{{ $category->courses_count }} cursos &middot; {{ $category->teams_count }} equipos</p>
                        </div>
                        <div class="flex items-center gap-3 text-xs shrink-0">
                            <a href="{{ route('categories.edit', $category) }}" class="text-indigo-300 hover:text-white">Editar</a>
                            <form action="{{ route('categories.destroy', $category) }}" method="POST" onsubmit="return confirm('¿Eliminar especialización {{ $category->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-bold text-white">Equipos ML ({{ $teams->count() }})</h2>
                <a href="{{ route('teams.create') }}" class="rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500">+ Nuevo</a>
            </div>
            <div class="space-y-3">
                @foreach ($teams as $team)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-white">{{ $team->name }}</p>
                            <p class="text-xs text-slate-400">{{ $team->category->name }} &middot; {{ $team->score }} pts</p>
                        </div>
                        <div class="flex items-center gap-3 text-xs shrink-0">
                            <a href="{{ route('teams.edit', $team) }}" class="text-indigo-300 hover:text-white">Editar</a>
                            <form action="{{ route('teams.destroy', $team) }}" method="POST" onsubmit="return confirm('¿Eliminar equipo {{ $team->name }}?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <section class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-bold text-white">Competiciones ({{ $games->count() }})</h2>
                <a href="{{ route('games.create') }}" class="rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500">+ Nueva</a>
            </div>
            <div class="space-y-3">
                @foreach ($games as $game)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-white">{{ $game->title ?? 'Benchmark #' . $game->id }}</p>
                            <p class="text-xs text-slate-400">{{ $game->team1->name }} vs {{ $game->team2->name }}</p>
                        </div>
                        <div class="flex items-center gap-3 text-xs shrink-0">
                            <a href="{{ route('games.edit', $game) }}" class="text-indigo-300 hover:text-white">Editar</a>
                            <form action="{{ route('games.destroy', $game) }}" method="POST" onsubmit="return confirm('¿Eliminar competición?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>

        <section class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
            <div class="flex items-center justify-between gap-4 mb-5">
                <h2 class="text-lg font-bold text-white">Estudiantes ({{ $players->count() }})</h2>
                <a href="{{ route('players.create') }}" class="rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500">+ Registrar</a>
            </div>
            <div class="space-y-3">
                @foreach ($players as $player)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="font-semibold text-white">{{ $player->full_name }}</p>
                            <p class="text-xs text-slate-400">{{ $player->nif }} &middot; {{ $player->course?->name ?? 'Sin curso' }}</p>
                        </div>
                        <div class="flex items-center gap-3 text-xs shrink-0">
                            <a href="{{ route('players.edit', $player) }}" class="text-indigo-300 hover:text-white">Editar</a>
                            <form action="{{ route('players.destroy', $player) }}" method="POST" onsubmit="return confirm('¿Eliminar estudiante?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="text-rose-400 hover:text-rose-300">Eliminar</button>
                            </form>
                        </div>
                    </div>
                @endforeach
            </div>
        </section>
    </div>

    <section id="mensajes" class="rounded-3xl border border-slate-800 bg-slate-900/70 p-6">
        <h2 class="text-lg font-bold text-white mb-4">Mensajes de Contacto ({{ $messages->count() }})</h2>
        <div class="space-y-3">
            @forelse ($messages as $message)
                <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                    <div>
                        <p class="font-semibold text-white">{{ $message->subject }}</p>
                        <p class="text-xs text-indigo-300">{{ $message->name }} &middot; {{ $message->email }} &middot; {{ $message->created_at?->format('d/m/Y H:i') }}</p>
                        <p class="mt-2 text-xs text-slate-300">{{ $message->message }}</p>
                    </div>
                    <form action="{{ route('admin.messages.destroy', $message) }}" method="POST" onsubmit="return confirm('¿Eliminar mensaje?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 shrink-0">
                            Eliminar
                        </button>
                    </form>
                </div>
            @empty
                <p class="text-sm text-slate-400">No hay mensajes de contacto registrados.</p>
            @endforelse
        </div>
    </section>
</div>
@endsection
