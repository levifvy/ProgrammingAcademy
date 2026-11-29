@extends('layouts.plantilla')

@section('title', __('Mi Panel — Tensor Academy'))

@section('content')
@php
    $avatarUrl = $user->avatarUrl();
@endphp
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8 sm:py-12"
     x-data="{
         avatarPreview: null,
         avatarFileName: '',
         galleryPreview: null,
         galleryFileName: '',
         draggingGallery: false,
         lightbox: { open: false, url: '', title: '', meta: '' },
         openLightbox(url, title, meta) {
             this.lightbox = { open: true, url, title, meta };
         },
         closeLightbox() {
             this.lightbox.open = false;
         },
         onAvatarSelected(event) {
             const file = event.target.files[0];
             if (!file) return;
             this.avatarFileName = file.name;
             this.avatarPreview = URL.createObjectURL(file);
         },
         onGallerySelected(file) {
             if (!file) return;
             this.galleryFileName = file.name;
             this.galleryPreview = URL.createObjectURL(file);
         },
         handleDrop(event) {
             this.draggingGallery = false;
             const files = event.dataTransfer.files;
             if (!files || !files.length) return;
             const input = this.$refs.galleryInput;
             input.files = files;
             this.onGallerySelected(files[0]);
         }
     }"
     @keydown.escape.window="closeLightbox()">

    <div class="surface-card p-6 sm:p-8 mb-8 sm:mb-10 relative overflow-hidden">
        <div aria-hidden="true" class="pointer-events-none absolute -top-24 -right-24 h-64 w-64 rounded-full bg-indigo-500/15 blur-3xl"></div>

        <div class="relative flex flex-col lg:flex-row lg:items-center justify-between gap-6">
            <div class="flex flex-col sm:flex-row sm:items-center gap-5">
                <div class="relative self-start shrink-0">
                    @if ($avatarUrl)
                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}"
                             class="h-20 w-20 sm:h-24 sm:w-24 rounded-2xl object-cover border-2 border-indigo-500/50 shadow-lg shadow-indigo-950/50">
                    @else
                        <div class="flex h-20 w-20 sm:h-24 sm:w-24 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 via-violet-500 to-cyan-400 text-2xl font-extrabold text-white shadow-lg shadow-indigo-500/25">
                            {{ $user->initials() }}
                        </div>
                    @endif
                    <a href="#galeria-personal"
                       title="{{ __('Cambiar foto de perfil') }}"
                       class="absolute -bottom-2 -right-2 flex h-8 w-8 items-center justify-center rounded-xl border border-slate-700 bg-slate-900 text-cyan-300 hover:border-indigo-400 hover:text-white shadow-md transition">
                        <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </a>
                </div>

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-2">
                        <span class="rounded-full border border-indigo-500/30 bg-indigo-500/15 px-3 py-0.5 text-[11px] font-mono uppercase text-indigo-300">
                            {{ $user->roleLabel() }}
                        </span>
                        <span class="rounded-full border px-3 py-0.5 text-[11px] font-mono {{ $hasPaidPlan ? 'border-emerald-500/30 bg-emerald-500/15 text-emerald-300' : 'border-amber-500/30 bg-amber-500/10 text-amber-300' }}">
                            {{ $activePlanLabel ?? __('Sin plan de pago · Solo referencias') }}
                        </span>
                        @if ($user->oauth_provider)
                            <span class="rounded-full border border-emerald-500/30 bg-emerald-500/15 px-3 py-0.5 text-[11px] font-mono text-emerald-300">
                                {{ __('OAuth2: :provider conectado', ['provider' => ucfirst($user->oauth_provider)]) }}
                            </span>
                        @endif
                    </div>
                    <h1 class="mt-2 text-2xl sm:text-3xl font-extrabold text-white break-words">{{ __('Hola, :name', ['name' => $user->name]) }}</h1>
                    <p class="text-sm text-slate-400 break-all">{{ $user->email }}</p>

                    <div class="mt-4 flex flex-wrap gap-2 text-xs font-mono">
                        <span class="rounded-xl border border-slate-800 bg-slate-950/80 px-3 py-1.5 text-slate-300">
                            {!! __(':count cursos inscritos', ['count' => '<strong class="text-white">' . $enrollments->count() . '</strong>']) !!}
                        </span>
                        <span class="rounded-xl border border-slate-800 bg-slate-950/80 px-3 py-1.5 text-slate-300">
                            {!! __(':count imágenes en galería', ['count' => '<strong class="text-cyan-300">' . $userImages->count() . '</strong>']) !!}
                        </span>
                        <span class="rounded-xl border border-slate-800 bg-slate-950/80 px-3 py-1.5 text-slate-300">
                            {!! __(':count pagos recientes', ['count' => '<strong class="text-indigo-300">' . $payments->count() . '</strong>']) !!}
                        </span>
                    </div>
                </div>
            </div>

            <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row flex-wrap gap-2.5 shrink-0">
                @can('admin')
                    <a href="{{ route('admin.dashboard') }}" class="w-full sm:w-auto text-center rounded-xl border border-indigo-500/40 bg-indigo-500/15 px-5 py-2.5 text-sm font-semibold text-indigo-200 hover:bg-indigo-600 hover:text-white transition">
                        {{ __('Panel de Administrador') }}
                    </a>
                @elseif (! $hasPaidPlan)
                    <a href="{{ route('plans') }}" class="w-full sm:w-auto text-center rounded-xl border border-amber-500/40 bg-amber-500/15 px-5 py-2.5 text-sm font-semibold text-amber-200 hover:bg-amber-500 hover:text-slate-950 transition">
                        {{ __('Activar Plan de Pago') }}
                    </a>
                @endcan
                <a href="{{ route('courses.index') }}" class="w-full sm:w-auto text-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 shadow-lg shadow-indigo-600/20 transition">
                    {{ __('Explorar Cursos ML') }}
                </a>
                <form action="{{ route('logout') }}" method="POST" class="w-full sm:w-auto">
                    @csrf
                    <button type="submit" class="w-full sm:w-auto rounded-xl border border-slate-700 bg-slate-950 px-5 py-2.5 text-sm font-semibold text-slate-300 hover:border-rose-500/40 hover:text-white transition">
                        {{ __('Cerrar Sesión') }}
                    </button>
                </form>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-8">
            <section id="galeria-personal" class="surface-card p-5 sm:p-6 space-y-6">
                <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                    <div>
                        <span class="text-[11px] font-mono uppercase tracking-widest text-cyan-400">{{ __('Multimedia Personal') }}</span>
                        <h2 class="mt-1 text-xl font-bold text-white">{{ __('Mi Foto de Perfil y Galería de Imágenes') }}</h2>
                        <p class="text-xs text-slate-400 mt-0.5">{{ __('Personaliza tu avatar o guarda imágenes, diagramas y certificados en tu espacio privado.') }}</p>
                    </div>
                    <span class="self-start sm:self-center rounded-full border border-slate-700 bg-slate-950/80 px-3 py-1 text-xs font-mono text-cyan-300">
                        {{ $userImages->count() }} {{ $userImages->count() === 1 ? __('imagen') : __('imágenes') }}
                    </span>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4 sm:p-5 flex flex-col justify-between gap-4">
                        <div>
                            <h3 class="text-sm font-bold text-white">{{ __('Foto de Perfil (Avatar)') }}</h3>
                            <p class="text-xs text-slate-400 mt-1">{{ __('Formatos JPG, PNG, WEBP o GIF (máx. 4 MB).') }}</p>

                            <div class="mt-4 flex items-center gap-4">
                                <template x-if="avatarPreview">
                                    <img :src="avatarPreview" alt="{{ __('Vista previa del avatar') }}" class="h-16 w-16 rounded-2xl object-cover border border-cyan-400/60 shrink-0">
                                </template>
                                <template x-if="!avatarPreview">
                                    @if ($avatarUrl)
                                        <img src="{{ $avatarUrl }}" alt="{{ $user->name }}" class="h-16 w-16 rounded-2xl object-cover border border-indigo-500/40 shrink-0">
                                    @else
                                        <div class="flex h-16 w-16 items-center justify-center rounded-2xl bg-gradient-to-br from-indigo-500 to-cyan-400 text-lg font-bold text-white shrink-0">
                                            {{ $user->initials() }}
                                        </div>
                                    @endif
                                </template>
                                <div class="min-w-0">
                                    <p class="text-xs font-medium text-slate-200 truncate" x-text="avatarFileName || @js($avatarUrl ? __('Avatar activo') : __('Sin foto personalizada'))"></p>
                                    <p class="text-[11px] text-slate-500 mt-0.5">{{ __('Visible en tu barra superior y panel.') }}</p>
                                </div>
                            </div>
                        </div>

                        <div class="space-y-2.5">
                            <form action="{{ route('dashboard.avatar.update') }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                @csrf
                                <label class="block">
                                    <span class="sr-only">{{ __('Seleccionar foto de perfil') }}</span>
                                    <input type="file" name="avatar" accept="image/jpeg,image/png,image/webp,image/gif" required
                                           @change="onAvatarSelected($event)"
                                           class="block w-full text-xs text-slate-300 file:mr-3 file:rounded-xl file:border-0 file:bg-indigo-600/20 file:px-3.5 file:py-2 file:text-xs file:font-semibold file:text-indigo-300 hover:file:bg-indigo-600 hover:file:text-white cursor-pointer">
                                </label>
                                <button type="submit" class="w-full rounded-xl bg-indigo-600 px-4 py-2.5 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                                    {{ __('Guardar Foto de Perfil') }}
                                </button>
                            </form>

                            @if ($user->avatar)
                                <form action="{{ route('dashboard.avatar.destroy') }}" method="POST" onsubmit="return confirm(@js(__('¿Eliminar tu foto de perfil actual?')))">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="w-full rounded-xl border border-rose-500/35 bg-rose-500/10 px-4 py-2 text-xs font-semibold text-rose-300 hover:bg-rose-500/20 transition">
                                        {{ __('Quitar Foto Actual') }}
                                    </button>
                                </form>
                            @endif
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-800 bg-slate-950/70 p-4 sm:p-5">
                        <h3 class="text-sm font-bold text-white">{{ __('Subir Imagen a Mi Galería') }}</h3>
                        <p class="text-xs text-slate-400 mt-1">{{ __('Arrastra una imagen o selecciónala desde tu dispositivo (máx. 5 MB).') }}</p>

                        <form action="{{ route('dashboard.images.store') }}" method="POST" enctype="multipart/form-data" class="mt-4 space-y-3.5">
                            @csrf
                            <div @dragover.prevent="draggingGallery = true"
                                 @dragleave.prevent="draggingGallery = false"
                                 @drop.prevent="handleDrop($event)"
                                 :class="draggingGallery ? 'border-cyan-400 bg-cyan-500/10' : 'border-slate-700 bg-slate-900/60'"
                                 class="rounded-2xl border-2 border-dashed p-4 text-center transition">
                                <input x-ref="galleryInput" type="file" name="image" id="gallery-image-input"
                                       accept="image/jpeg,image/png,image/webp,image/gif" required
                                       @change="onGallerySelected($event.target.files[0])"
                                       class="sr-only">

                                <template x-if="galleryPreview">
                                    <div class="space-y-2">
                                        <img :src="galleryPreview" alt="{{ __('Vista previa') }}" class="mx-auto h-28 w-full rounded-xl object-cover border border-slate-700">
                                        <p class="text-xs font-mono text-cyan-300 truncate" x-text="galleryFileName"></p>
                                    </div>
                                </template>

                                <template x-if="!galleryPreview">
                                    <div class="py-2">
                                        <svg class="mx-auto h-8 w-8 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.75">
                                            <path stroke-linecap="round" stroke-linejoin="round" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="mt-2 text-xs text-slate-300">{{ __('Suelta tu imagen aquí o') }}</p>
                                    </div>
                                </template>

                                <label for="gallery-image-input"
                                       class="mt-2 inline-flex cursor-pointer items-center gap-1.5 rounded-xl border border-indigo-500/40 bg-indigo-500/15 px-3.5 py-1.5 text-xs font-semibold text-indigo-200 hover:bg-indigo-600 hover:text-white transition">
                                    {{ __('Seleccionar archivo') }}
                                </label>
                            </div>

                            <div>
                                <label for="gallery-image-title" class="block text-xs text-slate-400 mb-1">{{ __('Título o descripción (opcional)') }}</label>
                                <input id="gallery-image-title" type="text" name="title" maxlength="120" value="{{ old('title') }}"
                                       placeholder="{{ __('Ej: Mi proyecto PyTorch, Avatar...') }}"
                                       class="w-full rounded-xl border border-slate-700 bg-slate-900 px-3.5 py-2 text-sm text-white placeholder-slate-500">
                            </div>

                            <label class="flex items-center gap-2 text-xs text-slate-300 cursor-pointer">
                                <input type="checkbox" name="use_as_avatar" value="1" class="rounded border-slate-700 bg-slate-900 text-indigo-600">
                                <span>{{ __('Usar también como mi foto de perfil') }}</span>
                            </label>

                            <button type="submit" class="w-full rounded-xl bg-gradient-to-r from-indigo-600 to-cyan-600 px-4 py-2.5 text-xs font-semibold text-white hover:from-indigo-500 hover:to-cyan-500 transition shadow-md shadow-indigo-950/40">
                                {{ __('Subir Imagen a Galería') }}
                            </button>
                        </form>
                    </div>
                </div>

                @if ($userImages->isNotEmpty())
                    <div class="pt-2 border-t border-slate-800/80">
                        <h3 class="text-sm font-bold text-white mb-4">{{ __('Imágenes guardadas (:count)', ['count' => $userImages->count()]) }}</h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-4">
                            @foreach ($userImages as $image)
                                <article class="group rounded-2xl border border-slate-800 bg-slate-950/75 overflow-hidden flex flex-col hover:border-indigo-500/50 transition">
                                    <button type="button"
                                            @click="openLightbox(@js($image->url()), @js($image->title ?: $image->original_name), @js($image->formattedSize() . ' · ' . $image->created_at?->format('d/m/Y')))"
                                            class="keep-dark relative aspect-[4/3] w-full overflow-hidden bg-slate-900 text-left">
                                        <img src="{{ $image->url() }}" alt="{{ $image->title ?: $image->original_name }}"
                                             class="h-full w-full object-cover group-hover:scale-105 transition duration-300">
                                        <span class="absolute bottom-2 right-2 rounded-lg bg-slate-950/80 px-2 py-0.5 text-[10px] font-mono text-slate-200 backdrop-blur">
                                            {{ __('Ampliar') }}
                                        </span>
                                    </button>
                                    <div class="p-3.5 flex-1 flex flex-col justify-between gap-3">
                                        <div>
                                            <p class="text-sm font-semibold text-white truncate">{{ $image->title ?: $image->original_name }}</p>
                                            <p class="text-[11px] font-mono text-slate-400 mt-0.5">{{ $image->formattedSize() }} &middot; {{ $image->created_at?->format('d/m/Y') }}</p>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            <form action="{{ route('dashboard.images.avatar', $image) }}" method="POST" class="flex-1">
                                                @csrf
                                                <button type="submit" class="w-full rounded-lg border border-indigo-500/35 bg-indigo-500/10 px-2.5 py-1.5 text-[11px] font-semibold text-indigo-300 hover:bg-indigo-600 hover:text-white transition">
                                                    {{ __('Usar avatar') }}
                                                </button>
                                            </form>
                                            <form action="{{ route('dashboard.images.destroy', $image) }}" method="POST" onsubmit="return confirm(@js(__('¿Eliminar esta imagen de tu galería?')))">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-rose-500/35 bg-rose-500/10 px-2.5 py-1.5 text-[11px] font-semibold text-rose-300 hover:bg-rose-500/20 transition">
                                                    {{ __('Eliminar') }}
                                                </button>
                                            </form>
                                        </div>
                                    </div>
                                </article>
                            @endforeach
                        </div>
                    </div>
                @else
                    <div class="rounded-2xl border border-dashed border-slate-800 bg-slate-950/40 p-6 text-center text-xs text-slate-400">
                        {{ __('Tu galería personal está vacía. Sube tu primera imagen arriba para tenerla siempre disponible.') }}
                    </div>
                @endif
            </section>

            <section class="space-y-4">
                <h2 class="text-xl font-bold text-white">{{ __('Mis Cursos Inscritos (:count)', ['count' => $enrollments->count()]) }}</h2>
                @forelse ($enrollments as $enrollment)
                    <div class="surface-card-hover p-5 sm:p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
                        <div class="min-w-0">
                            <span class="text-xs font-mono text-indigo-300">{{ $enrollment->course->category->name }}</span>
                            <h3 class="mt-1 text-lg font-bold text-white">
                                <a href="{{ route('courses.show', $enrollment->course) }}" class="hover:text-indigo-300 transition">{{ $enrollment->course->name }}</a>
                            </h3>
                            <p class="text-xs text-slate-400 mt-1">{{ __('Plan:') }} {{ ucfirst($enrollment->plan) }} &middot; {{ __('Estado:') }} <span class="text-emerald-400">{{ $enrollment->status }}</span></p>
                        </div>
                        <a href="{{ route('courses.show', $enrollment->course) }}" class="w-full sm:w-auto text-center rounded-xl border border-indigo-500/40 bg-indigo-500/10 px-4 py-2 text-xs font-semibold text-indigo-300 hover:bg-indigo-600 hover:text-white transition shrink-0">
                            {{ __('Ir al curso') }} &rarr;
                        </a>
                    </div>
                @empty
                    <div class="surface-card p-8 sm:p-10 text-center">
                        <p class="text-slate-300">{{ __('Todavía no estás inscrito en ningún curso de Machine Learning.') }}</p>
                        <a href="{{ route('courses.index') }}" class="mt-4 inline-block rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-500 transition">
                            {{ __('Descubrir cursos') }}
                        </a>
                    </div>
                @endforelse
            </section>

            <section class="surface-card p-5 sm:p-6 space-y-4">
                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-lg font-bold text-white">{{ __('Mis Pagos y Recibos') }}</h2>
                        <p class="text-xs text-slate-400">{{ __('Historial reciente procesado con Stripe Simulator.') }}</p>
                    </div>
                    <a href="{{ route('payments.index') }}" class="text-xs font-semibold text-indigo-300 hover:text-indigo-200 shrink-0">
                        {{ __('Ver todos') }} &rarr;
                    </a>
                </div>

                @forelse ($payments as $payment)
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex flex-col sm:flex-row sm:items-center justify-between gap-3">
                        <div class="min-w-0">
                            <p class="text-sm font-semibold text-white truncate">{{ $payment->item_name }}</p>
                            <p class="text-xs text-slate-400 font-mono">
                                {{ $payment->invoiceNumber() }} &middot; {{ $payment->formattedAmount() }} &middot; {{ $payment->statusLabel() }}
                            </p>
                        </div>
                        @if (in_array($payment->status, ['pending', 'requires_action', 'failed'], true))
                            <a href="{{ route('checkout.show', $payment) }}" class="w-full sm:w-auto text-center rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">
                                {{ __('Completar pago') }}
                            </a>
                        @else
                            <a href="{{ route('payments.receipt', $payment) }}" class="w-full sm:w-auto text-center rounded-lg border border-slate-700 bg-slate-900 px-3 py-1.5 text-xs font-semibold text-slate-200 hover:border-indigo-400">
                                {{ __('Ver recibo') }}
                            </a>
                        @endif
                    </div>
                @empty
                    <p class="text-xs text-slate-400">{!! __('Aún no tienes pagos registrados. Explora nuestros :plans o cursos.', ['plans' => '<a href="' . route('plans') . '" class="text-indigo-300 hover:underline">' . e(__('planes')) . '</a>']) !!}</p>
                @endforelse
            </section>

            <section class="surface-card p-5 sm:p-6 space-y-6">
                <div>
                    <h2 class="text-lg font-bold text-white">{{ __('Seguridad y Conexiones OAuth2') }}</h2>
                    <p class="text-xs text-slate-400 mt-1">{{ __('Gestiona tu proveedor OAuth2 (Google / GitHub) y tu contraseña local de respaldo.') }}</p>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-white">Google OAuth2</p>
                            <p class="text-xs text-slate-400">
                                @if ($user->oauth_provider === 'google')
                                    <span class="text-emerald-400">{{ __('Vinculado') }}</span>
                                @elseif ($googleEnabled)
                                    {{ __('Disponible para vincular') }}
                                @else
                                    {{ __('No configurado') }}
                                @endif
                            </p>
                        </div>
                        @if ($user->oauth_provider === 'google')
                            <form action="{{ route('oauth.unlink') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                                    {{ __('Desvincular') }}
                                </button>
                            </form>
                        @elseif ($googleEnabled)
                            <a href="{{ route('oauth.redirect', 'google') }}" class="rounded-lg bg-indigo-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-indigo-500">
                                {{ __('Vincular') }}
                            </a>
                        @endif
                    </div>

                    <div class="rounded-xl border border-slate-800 bg-slate-950/70 p-4 flex items-center justify-between gap-3">
                        <div>
                            <p class="text-sm font-semibold text-white">GitHub OAuth2</p>
                            <p class="text-xs text-slate-400">
                                @if ($user->oauth_provider === 'github')
                                    <span class="text-emerald-400">{{ __('Vinculado') }}</span>
                                @elseif ($githubEnabled)
                                    {{ __('Disponible para vincular') }}
                                @else
                                    {{ __('No configurado') }}
                                @endif
                            </p>
                        </div>
                        @if ($user->oauth_provider === 'github')
                            <form action="{{ route('oauth.unlink') }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="rounded-lg border border-rose-500/40 bg-rose-500/10 px-3 py-1.5 text-xs font-semibold text-rose-300 hover:bg-rose-500/20">
                                    {{ __('Desvincular') }}
                                </button>
                            </form>
                        @elseif ($githubEnabled)
                            <a href="{{ route('oauth.redirect', 'github') }}" class="rounded-lg bg-slate-800 border border-slate-700 px-3 py-1.5 text-xs font-semibold text-white hover:border-cyan-400">
                                {{ __('Vincular') }}
                            </a>
                        @endif
                    </div>
                </div>

                <form action="{{ route('password.update') }}" method="POST" class="pt-4 border-t border-slate-800 space-y-4">
                    @csrf
                    @method('PUT')
                    <h3 class="text-sm font-semibold text-white">
                        {{ $user->password ? __('Cambiar contraseña local') : __('Establecer contraseña local de respaldo') }}
                    </h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                        @if ($user->password)
                            <div class="sm:col-span-2">
                                <label class="block text-xs text-slate-400 mb-1">{{ __('Contraseña actual') }}</label>
                                <input type="password" name="current_password" required
                                       class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                            </div>
                        @endif
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">{{ __('Nueva contraseña (mín. 8, letras y números)') }}</label>
                            <input type="password" name="password" required
                                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                        </div>
                        <div>
                            <label class="block text-xs text-slate-400 mb-1">{{ __('Confirmar contraseña') }}</label>
                            <input type="password" name="password_confirmation" required
                                   class="w-full rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-sm text-white">
                        </div>
                    </div>
                    <button type="submit" class="w-full sm:w-auto rounded-xl bg-slate-800 border border-slate-700 px-4 py-2 text-xs font-semibold text-white hover:border-indigo-400 transition">
                        {{ __('Guardar contraseña') }}
                    </button>
                </form>
            </section>
        </div>

        <aside class="space-y-6">
            @can('admin')
                <div class="surface-card border-indigo-500/30 p-5 sm:p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-indigo-300 mb-4">{{ __('Accesos de Gestión (Admin)') }}</h2>
                    <div class="space-y-2 text-sm">
                        <a href="{{ route('admin.dashboard') }}" class="block rounded-xl border border-indigo-500/40 bg-indigo-500/10 px-4 py-2.5 font-semibold text-indigo-200 hover:bg-indigo-600 hover:text-white transition">{{ __('Panel de Administrador') }}</a>
                        <a href="{{ route('admin.views.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('Gestionar Vistas de Usuario') }}</a>
                        <a href="{{ route('admin.users.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('Usuarios y Roles') }}</a>
                        <a href="{{ route('courses.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('+ Nuevo Curso ML') }}</a>
                        <a href="{{ route('categories.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('+ Nueva Especialización') }}</a>
                        <a href="{{ route('teams.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('+ Nuevo Equipo ML') }}</a>
                        <a href="{{ route('games.create') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('+ Nueva Competición') }}</a>
                    </div>
                </div>
            @else
                <div class="surface-card p-5 sm:p-6">
                    <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-4">{{ __('Accesos Rápidos') }}</h2>
                    <div class="space-y-2 text-sm">
                        <a href="{{ route('courses.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('Catálogo de Cursos ML') }}</a>
                        <a href="{{ route('categories.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('Rutas de Especialización') }}</a>
                        <a href="{{ route('games.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('Competiciones & Benchmarks') }}</a>
                        <a href="{{ route('plans') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('Planes de Suscripción') }}</a>
                        <a href="{{ route('payments.index') }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 px-4 py-2.5 text-slate-200 hover:border-indigo-500/50 transition">{{ __('Mis Pagos y Facturas') }}</a>
                    </div>
                </div>
            @endcan

            <div class="surface-card p-5 sm:p-6">
                <h2 class="text-sm font-bold uppercase tracking-wider text-slate-300 mb-4">{{ __('Recomendados para ti') }}</h2>
                <div class="space-y-3">
                    @foreach ($recommendedCourses as $course)
                        <a href="{{ route('courses.show', $course) }}" class="block rounded-xl border border-slate-800 bg-slate-950/60 p-3.5 hover:border-cyan-500/40 transition">
                            <p class="text-sm font-semibold text-white">{{ $course->name }}</p>
                            <p class="text-xs text-slate-400 mt-1">{{ __($course->level) }} &middot; {{ __(':count semanas', ['count' => $course->duration_weeks]) }}</p>
                        </a>
                    @endforeach
                </div>
            </div>
        </aside>
    </div>

    <div x-show="lightbox.open" x-transition.opacity x-cloak
         @click.self="closeLightbox()"
         class="keep-dark fixed inset-0 z-50 flex items-center justify-center bg-slate-950/90 backdrop-blur-md p-4">
        <div class="relative w-full max-w-3xl rounded-3xl border border-slate-800 bg-slate-900 p-4 sm:p-6 shadow-2xl">
            <div class="flex items-center justify-between gap-4 mb-4">
                <div class="min-w-0">
                    <h3 class="text-base sm:text-lg font-bold text-white truncate" x-text="lightbox.title"></h3>
                    <p class="text-xs font-mono text-slate-400" x-text="lightbox.meta"></p>
                </div>
                <button type="button" @click="closeLightbox()" aria-label="{{ __('Cerrar vista ampliada') }}"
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
