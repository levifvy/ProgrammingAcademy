@extends('layouts.plantilla')

@section('title', $player->full_name)

@section('content')
@php
    $thumbnails = $player->galleryThumbnails();
    $primaryAvatar = $thumbnails[0]['url'] ?? null;
@endphp
<div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-10 sm:py-12"
     x-data="{
         lightbox: { open: false, url: '', title: '', meta: '' },
         openLightbox(url, title, meta) {
             this.lightbox = { open: true, url, title, meta };
         },
         closeLightbox() {
             this.lightbox.open = false;
         }
     }"
     @keydown.escape.window="closeLightbox()">
    <a href="{{ route('players.index') }}" class="text-xs font-mono text-indigo-400 hover:text-indigo-300">&larr; {{ __('Volver a Estudiantes') }}</a>

    <div class="mt-4 surface-card rounded-3xl p-6 sm:p-8 space-y-8">
        <div class="flex flex-col sm:flex-row sm:items-start justify-between gap-5">
            <div class="flex items-center gap-4 sm:gap-5">
                @if ($primaryAvatar)
                    <img src="{{ $primaryAvatar }}" alt="{{ $player->full_name }}"
                         class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl object-cover border-2 border-indigo-500/40 shadow-lg shrink-0">
                @else
                    <div class="flex h-20 w-20 sm:h-24 sm:w-24 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-cyan-400 text-2xl font-bold text-white shrink-0">
                        {{ $player->initials() }}
                    </div>
                @endif
                <div>
                    <span class="rounded-full bg-indigo-500/15 px-3 py-1 text-xs font-mono text-indigo-300">{{ __('Estudiante ML') }}</span>
                    <h1 class="mt-2.5 text-2xl sm:text-3xl font-extrabold text-white">{{ $player->full_name }}</h1>
                    <p class="mt-1 text-sm text-slate-400">{{ $player->email ?? __('Sin correo registrado') }}</p>
                </div>
            </div>
            @can('admin')
                <a href="{{ route('players.edit', $player) }}" class="self-start rounded-xl border border-slate-700 px-4 py-2 text-xs font-semibold text-slate-200 hover:text-white">{{ __('Editar') }}</a>
            @endcan
        </div>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">{{ __('Identificador (NIF)') }}</dt>
                <dd class="mt-1 font-mono text-white">{{ $player->nif }}</dd>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">{{ __('Edad') }}</dt>
                <dd class="mt-1 text-white">{{ __(':age años', ['age' => $player->age]) }}</dd>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">{{ __('Curso Activo') }}</dt>
                <dd class="mt-1 text-indigo-300">{{ $player->course?->name ?? __('Sin curso asignado') }}</dd>
            </div>
            <div class="rounded-xl border border-slate-800 bg-slate-950/60 p-4">
                <dt class="text-xs text-slate-400">{{ __('Equipo ML') }}</dt>
                <dd class="mt-1 text-cyan-300">{{ $player->team?->name ?? __('Sin equipo asignado') }}</dd>
            </div>
        </dl>

        <section class="pt-6 border-t border-slate-800">
            <div class="flex items-center justify-between gap-3 mb-4">
                <div>
                    <h2 class="text-lg font-bold text-white">{{ __('Galería de Imágenes del Estudiante') }}</h2>
                    <p class="text-xs text-slate-400">{{ __('Miniaturas del retrato y proyectos subidos por :name.', ['name' => $player->full_name]) }}</p>
                </div>
                <span class="rounded-full border border-slate-700 bg-slate-950 px-3 py-1 text-xs font-mono text-cyan-300">
                    {{ count($thumbnails) }} {{ count($thumbnails) === 1 ? __('imagen') : __('imágenes') }}
                </span>
            </div>

            @if (count($thumbnails) > 0)
                <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-4">
                    @foreach ($thumbnails as $thumb)
                        <button type="button"
                                @click="openLightbox(@js($thumb['url']), @js($thumb['title']), @js($thumb['meta']))"
                                class="group rounded-2xl border border-slate-800 bg-slate-950/80 overflow-hidden text-left hover:border-indigo-500/50 transition">
                            <div class="aspect-square overflow-hidden bg-slate-900">
                                <img src="{{ $thumb['url'] }}" alt="{{ $thumb['title'] }}" class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                            </div>
                            <div class="p-3">
                                <p class="text-xs font-semibold text-white truncate">{{ $thumb['title'] }}</p>
                                <p class="text-[11px] font-mono text-slate-400 truncate mt-0.5">{{ $thumb['meta'] }}</p>
                            </div>
                        </button>
                    @endforeach
                </div>
            @else
                <div class="rounded-2xl border border-dashed border-slate-800 bg-slate-950/40 p-6 text-center text-xs text-slate-400">
                    {{ __('Este estudiante aún no tiene imágenes registradas.') }}
                </div>
            @endif
        </section>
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
