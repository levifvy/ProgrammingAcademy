@extends('layouts.plantilla')

@section('title', __('Estudiantes de Tensor Academy'))

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12"
     x-data="{
         expandedId: null,
         lightbox: { open: false, url: '', title: '', meta: '' },
         toggle(id) {
             this.expandedId = this.expandedId === id ? null : id;
         },
         openLightbox(url, title, meta) {
             this.lightbox = { open: true, url, title, meta };
         },
         closeLightbox() {
             this.lightbox.open = false;
         }
     }"
     @keydown.escape.window="closeLightbox()">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10">
        <div>
            <p class="text-xs font-mono uppercase tracking-widest text-cyan-400">{{ __('Comunidad') }}</p>
            <h1 class="mt-2 text-3xl sm:text-4xl font-extrabold text-white">{{ __('Directorio de Estudiantes') }}</h1>
            <p class="mt-2 text-sm text-slate-400">{{ __('Haz clic en el nombre de cualquier estudiante para desplegar las miniaturas de sus imágenes y proyectos.') }}</p>
        </div>
        @can('admin')
            <a href="{{ route('players.create') }}" class="w-full sm:w-auto text-center rounded-xl bg-indigo-600 px-5 py-3 text-sm font-semibold text-white hover:bg-indigo-500 transition shrink-0">
                {{ __('+ Registrar Estudiante') }}
            </a>
        @endcan
    </div>

    <div class="md:hidden space-y-3.5">
        @forelse ($players as $player)
            @php
                $thumbnails = $player->galleryThumbnails();
                $primaryAvatar = $thumbnails[0]['url'] ?? null;
            @endphp
            <article class="surface-card p-5 space-y-3">
                <div class="flex items-start justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        @if ($primaryAvatar)
                            <img src="{{ $primaryAvatar }}" alt="{{ $player->full_name }}" class="h-11 w-11 rounded-xl object-cover border border-indigo-500/40 shrink-0">
                        @else
                            <span class="flex h-11 w-11 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-500 text-xs font-bold text-white shrink-0">
                                {{ $player->initials() }}
                            </span>
                        @endif
                        <div class="min-w-0">
                            <button type="button" @click="toggle({{ $player->id }})"
                                    class="text-left text-base font-bold text-white hover:text-cyan-300 transition flex items-center gap-2 max-w-full">
                                <span class="truncate">{{ $player->full_name }}</span>
                                <span class="rounded-full bg-indigo-500/15 border border-indigo-500/30 px-2 py-0.5 text-[10px] font-mono text-indigo-300 shrink-0">
                                    {{ count($thumbnails) }} {{ count($thumbnails) === 1 ? __('foto') : __('fotos') }}
                                </span>
                            </button>
                            <p class="text-xs text-slate-400 truncate">{{ $player->email ?? __('Sin email') }}</p>
                        </div>
                    </div>
                    <span class="rounded-lg border border-slate-700 bg-slate-950 px-2.5 py-0.5 text-[11px] font-mono text-slate-300 shrink-0">
                        {{ $player->nif }}
                    </span>
                </div>

                <div x-show="expandedId === {{ $player->id }}" x-transition x-cloak
                     class="rounded-2xl border border-indigo-500/30 bg-slate-950/80 p-3.5 space-y-3">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-[11px] font-mono uppercase tracking-wider text-cyan-300">{{ __('Miniaturas de :name', ['name' => $player->full_name]) }}</span>
                        <a href="{{ route('players.show', $player) }}" class="text-xs font-semibold text-indigo-300 hover:text-white">{{ __('Ver perfil completo') }} &rarr;</a>
                    </div>
                    @if (count($thumbnails) > 0)
                        <div class="grid grid-cols-3 gap-2">
                            @foreach ($thumbnails as $thumb)
                                <button type="button"
                                        @click="openLightbox(@js($thumb['url']), @js($thumb['title']), @js($thumb['meta']))"
                                        class="group relative aspect-square overflow-hidden rounded-xl border border-slate-800 bg-slate-900">
                                    <img src="{{ $thumb['url'] }}" alt="{{ $thumb['title'] }}" class="h-full w-full object-cover group-hover:scale-105 transition">
                                </button>
                            @endforeach
                        </div>
                    @else
                        <p class="text-xs text-slate-400">{{ __('Este estudiante aún no tiene imágenes subidas.') }}</p>
                    @endif
                </div>

                <div class="grid grid-cols-2 gap-2 pt-3 border-t border-slate-800 text-xs">
                    <div>
                        <span class="block text-slate-500">{{ __('Curso ML') }}</span>
                        <span class="text-slate-200 font-medium line-clamp-1">{{ $player->course?->name ?? '—' }}</span>
                    </div>
                    <div>
                        <span class="block text-slate-500">{{ __('Equipo') }}</span>
                        <span class="text-cyan-300 font-medium line-clamp-1">{{ $player->team?->name ?? '—' }}</span>
                    </div>
                </div>

                @can('admin')
                    <div class="pt-3 border-t border-slate-800 flex items-center justify-end gap-3 text-xs">
                        <a href="{{ route('players.edit', $player) }}" class="rounded-lg border border-slate-700 px-3 py-1.5 text-slate-200 hover:text-white">{{ __('Editar') }}</a>
                        <form action="{{ route('players.destroy', $player) }}" method="POST" class="inline" onsubmit="return confirm(@js(__('¿Eliminar estudiante?')))">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-rose-300 hover:bg-rose-500/20">{{ __('Eliminar') }}</button>
                        </form>
                    </div>
                @endcan
            </article>
        @empty
            <div class="surface-card p-8 text-center text-slate-400">
                {{ __('No hay estudiantes registrados todavía.') }}
            </div>
        @endforelse
    </div>

    <div class="hidden md:block overflow-x-auto surface-card">
        <table class="min-w-full divide-y divide-slate-800 text-sm">
            <thead class="bg-slate-900/90 text-xs uppercase tracking-wider text-slate-400">
                <tr>
                    <th class="px-6 py-4 text-left">{{ __('Estudiante (clic para ver miniaturas)') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('ID / NIF') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Curso ML') }}</th>
                    <th class="px-6 py-4 text-left">{{ __('Equipo') }}</th>
                    @can('admin')
                        <th class="px-6 py-4 text-right">{{ __('Acciones') }}</th>
                    @endcan
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-800/80">
                @forelse ($players as $player)
                    @php
                        $thumbnails = $player->galleryThumbnails();
                        $primaryAvatar = $thumbnails[0]['url'] ?? null;
                    @endphp
                    <tr class="hover:bg-slate-800/40 transition">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                @if ($primaryAvatar)
                                    <img src="{{ $primaryAvatar }}" alt="{{ $player->full_name }}" class="h-10 w-10 rounded-xl object-cover border border-indigo-500/40 shrink-0">
                                @else
                                    <span class="flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-cyan-500 text-xs font-bold text-white shrink-0">
                                        {{ $player->initials() }}
                                    </span>
                                @endif
                                <div>
                                    <button type="button" @click="toggle({{ $player->id }})"
                                            class="font-semibold text-white hover:text-cyan-300 transition inline-flex items-center gap-2 text-left">
                                        <span>{{ $player->full_name }}</span>
                                        <span class="rounded-full border border-indigo-500/30 bg-indigo-500/15 px-2 py-0.5 text-[10px] font-mono text-indigo-300">
                                            {{ count($thumbnails) }} {{ count($thumbnails) === 1 ? __('miniatura') : __('miniaturas') }}
                                        </span>
                                    </button>
                                    <span class="block text-xs text-slate-400">{{ $player->email ?? __('Sin email') }}</span>
                                </div>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-mono text-xs text-slate-300">{{ $player->nif }}</td>
                        <td class="px-6 py-4 text-slate-300">{{ $player->course?->name ?? '—' }}</td>
                        <td class="px-6 py-4 text-cyan-300">{{ $player->team?->name ?? '—' }}</td>
                        @can('admin')
                            <td class="px-6 py-4 text-right space-x-3 text-xs">
                                <a href="{{ route('players.edit', $player) }}" class="text-slate-300 hover:text-white">{{ __('Editar') }}</a>
                                <form action="{{ route('players.destroy', $player) }}" method="POST" class="inline" onsubmit="return confirm(@js(__('¿Eliminar estudiante?')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-rose-400 hover:text-rose-300">{{ __('Eliminar') }}</button>
                                </form>
                            </td>
                        @endcan
                    </tr>
                    <tr x-show="expandedId === {{ $player->id }}" x-transition x-cloak class="bg-slate-950/75">
                        <td colspan="@can('admin') 5 @else 4 @endcan" class="px-6 py-5">
                            <div class="rounded-2xl border border-indigo-500/30 bg-slate-900/70 p-4 sm:p-5 space-y-4">
                                <div class="flex flex-wrap items-center justify-between gap-3">
                                    <div>
                                        <span class="text-[11px] font-mono uppercase tracking-widest text-cyan-400">{{ __('Galería de Miniaturas') }}</span>
                                        <h3 class="text-sm font-bold text-white">{{ $player->full_name }} &middot; {{ count($thumbnails) }} {{ count($thumbnails) === 1 ? __('imagen') : __('imágenes') }}</h3>
                                    </div>
                                    <a href="{{ route('players.show', $player) }}"
                                       class="rounded-xl border border-indigo-500/40 bg-indigo-500/15 px-3.5 py-1.5 text-xs font-semibold text-indigo-200 hover:bg-indigo-600 hover:text-white transition">
                                        {{ __('Ver perfil completo') }} &rarr;
                                    </a>
                                </div>

                                @if (count($thumbnails) > 0)
                                    <div class="grid grid-cols-2 sm:grid-cols-4 lg:grid-cols-6 gap-3">
                                        @foreach ($thumbnails as $thumb)
                                            <button type="button"
                                                    @click="openLightbox(@js($thumb['url']), @js($thumb['title']), @js($thumb['meta']))"
                                                    class="group rounded-xl border border-slate-800 bg-slate-950/90 overflow-hidden text-left hover:border-cyan-400/60 transition">
                                                <div class="aspect-square overflow-hidden bg-slate-900">
                                                    <img src="{{ $thumb['url'] }}" alt="{{ $thumb['title'] }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                                </div>
                                                <div class="p-2">
                                                    <p class="text-[11px] font-semibold text-white truncate">{{ $thumb['title'] }}</p>
                                                    <p class="text-[10px] font-mono text-slate-400 truncate">{{ $thumb['meta'] }}</p>
                                                </div>
                                            </button>
                                        @endforeach
                                    </div>
                                @else
                                    <p class="text-xs text-slate-400">{{ __('Este estudiante aún no tiene imágenes asociadas.') }}</p>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="@can('admin') 5 @else 4 @endcan" class="px-6 py-10 text-center text-slate-400">{{ __('No hay estudiantes registrados todavía.') }}</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div x-show="lightbox.open" x-transition.opacity x-cloak
         @click.self="closeLightbox()"
         class="keep-dark fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 backdrop-blur-md p-4">
        <div class="relative w-full max-w-2xl rounded-3xl border border-slate-800 bg-slate-900 p-4 sm:p-6 shadow-2xl">
            <div class="flex items-center justify-between gap-4 mb-4">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-bold text-white truncate" x-text="lightbox.title"></h3>
                    <p class="text-xs font-mono text-slate-400" x-text="lightbox.meta"></p>
                </div>
                <button type="button" @click="closeLightbox()" aria-label="{{ __('Cerrar imagen') }}"
                        class="rounded-xl border border-slate-700 bg-slate-950 px-3 py-1.5 text-xs font-semibold text-slate-300 hover:text-white">
                    {{ __('Cerrar') }} &times;
                </button>
            </div>
            <div class="overflow-hidden rounded-2xl border border-slate-800 bg-slate-950">
                <img :src="lightbox.url" :alt="lightbox.title" class="mx-auto max-h-[70vh] w-auto object-contain">
            </div>
        </div>
    </div>
</div>
@endsection
