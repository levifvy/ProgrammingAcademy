<div class="surface-card rounded-3xl p-5 sm:p-8 mb-8">
    <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-5">
        <div>
            <div class="inline-flex items-center gap-2 rounded-full border border-indigo-500/30 bg-indigo-500/10 px-3 py-1 text-[11px] font-mono uppercase tracking-wider text-indigo-300">
                <span class="h-2 w-2 rounded-full bg-emerald-400"></span>
                <span>{{ __('Administración Exclusiva') }}</span>
            </div>
            <h1 class="mt-3 text-2xl sm:text-3xl font-extrabold text-white">{{ $title ?? __('Panel de Administrador') }}</h1>
            <p class="mt-1 text-xs sm:text-sm text-slate-400">{{ $subtitle ?? __('Gestiona vistas de usuario, roles de acceso y el catálogo académico de Tensor Academy.') }}</p>
        </div>

        <div class="flex flex-wrap items-center gap-2">
            <a href="{{ route('courses.create') }}" class="rounded-xl bg-indigo-600 px-3.5 py-2 text-xs font-semibold text-white hover:bg-indigo-500 transition">
                {{ __('+ Nuevo Curso') }}
            </a>
            <a href="{{ route('categories.create') }}" class="rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-xs font-semibold text-slate-200 hover:border-indigo-400 hover:text-white transition">
                {{ __('+ Nueva Especialización') }}
            </a>
            <a href="{{ route('dashboard') }}" class="rounded-xl border border-slate-700 bg-slate-950 px-3.5 py-2 text-xs font-semibold text-slate-300 hover:text-white transition">
                {{ __('Mi Panel Personal') }} &rarr;
            </a>
        </div>
    </div>

    <div class="mt-6 pt-5 border-t border-slate-800 flex items-center gap-2 overflow-x-auto pb-1 scrollbar-thin">
        @php
            $adminTabs = [
                ['route' => 'admin.dashboard', 'match' => 'admin.dashboard', 'label' => __('Resumen')],
                ['route' => 'admin.views.index', 'match' => 'admin.views.*', 'label' => __('Vistas de Usuario')],
                ['route' => 'admin.users.index', 'match' => 'admin.users.*', 'label' => __('Usuarios y Roles')],
                ['route' => 'admin.content.index', 'match' => 'admin.content.*', 'label' => __('Contenido ML')],
                ['route' => 'payments.index', 'match' => 'payments.*', 'label' => __('Pagos y Webhooks')],
            ];
        @endphp
        @foreach ($adminTabs as $tab)
            <a href="{{ route($tab['route']) }}"
               class="whitespace-nowrap shrink-0 rounded-xl px-4 py-2 text-xs font-semibold transition {{ request()->routeIs($tab['match']) ? 'bg-indigo-600 text-white shadow-lg shadow-indigo-600/20' : 'border border-slate-800 bg-slate-950/70 text-slate-300 hover:border-indigo-500/40 hover:text-white' }}">
                {{ $tab['label'] }}
            </a>
        @endforeach
    </div>
</div>
