@php
    $usuario = Auth::user();
    $rol = $usuario->role ?? 'vaquero';

    $enlaces = [
        [
            'nombre' => 'Inicio',
            'url'    => '/panel',
            'activo' => request()->is('panel'),
            'icono'  => 'bar_chart_4_bars',
            'roles'  => ['admin', 'veterinario', 'vaquero'],
        ],
        [
            'nombre' => 'Inventario de Ganado',
            'url'    => '/inventario',
            'activo' => request()->is('inventario*'),
            'icono'  => 'view_list',
            'roles'  => ['admin', 'veterinario', 'vaquero'],
        ],
        [
            'nombre' => 'Producción de Leche',
            'url'    => '/produccion',
            'activo' => request()->is('produccion*'),
            'icono'  => 'water_drop',
            'roles'  => ['admin', 'veterinario', 'vaquero'],
        ],
        [
            'nombre' => 'Salud y Veterinaria',
            'url'    => '/salud',
            'activo' => request()->is('salud*'),
            'icono'  => 'mixture_med',
            'roles'  => ['admin', 'veterinario', 'vaquero'],
        ],
        [
            'nombre' => 'Reproducción',
            'url'    => '/reproduccion',
            'activo' => request()->is('reproduccion*'),
            'icono'  => 'event',
            'roles'  => ['admin', 'veterinario', 'vaquero'],
        ],
        [
            'nombre' => 'Finanzas',
            'url'    => '/finanzas',
            'activo' => request()->is('finanzas*'),
            'icono'  => 'payments',
            'roles'  => ['admin'],
        ],
        [
            'nombre' => 'Reportes',
            'url'    => '/reportes',
            'activo' => request()->is('reportes*'),
            'icono'  => 'description',
            'roles'  => ['admin', 'veterinario'],
        ],
        [
            'nombre' => 'Configuración',
            'url'    => '/configuracion',
            'activo' => request()->is('configuracion*'),
            'icono'  => 'settings',
            'roles'  => ['admin'],
        ],
    ];
@endphp

<aside
    id="sidebar"
    :class="mobileOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
    class="fixed inset-y-0 left-0 z-50 flex h-full w-64 flex-col border-r border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 transition-transform duration-300 ease-in-out lg:static shrink-0 overflow-x-hidden shadow-lg lg:shadow-none"
>
    <div class="flex h-full flex-col justify-between p-3.5">
        {{-- Cabecera del Sidebar --}}
        <div class="flex flex-col gap-6">
            <div class="flex items-center justify-between px-1.5 py-1 min-h-[44px] center-on-collapse">
                <a href="/panel" class="flex items-center gap-3 hide-on-collapse">
                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 dark:bg-primary/20 text-primary">
                        <span class="material-symbols-outlined text-2xl">agriculture</span>
                    </div>
                    <div class="flex flex-col whitespace-nowrap">
                        <span class="text-base font-extrabold tracking-tight text-slate-900 dark:text-white leading-tight">RanchOps</span>
                        <span class="text-[10px] font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Gestión Ganadera</span>
                    </div>
                </a>

                {{-- Botón colapsar (Escritorio) --}}
                <button
                    type="button"
                    @click="toggleSidebar()"
                    class="hidden lg:flex items-center justify-center rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-primary transition-colors"
                    title="Expandir o contraer menú"
                >
                    <span class="material-symbols-outlined text-[20px]" x-text="sidebarClosed ? 'menu' : 'menu_open'">menu_open</span>
                </button>

                {{-- Botón cerrar (Móvil) --}}
                <button
                    type="button"
                    @click="mobileOpen = false"
                    class="lg:hidden rounded-lg p-1.5 text-slate-400 hover:text-red-500 transition-colors"
                >
                    <span class="material-symbols-outlined">close</span>
                </button>
            </div>

            {{-- Navegación --}}
            <nav class="flex flex-col gap-1">
                @foreach ($enlaces as $item)
                    @if (in_array($rol, $item['roles'], true))
                        <a
                            href="{{ $item['url'] }}"
                            title="{{ $item['nombre'] }}"
                            class="group flex items-center gap-3 rounded-xl px-3 py-2.5 text-sm font-medium transition-all center-on-collapse
                            {{ $item['activo']
                                ? 'bg-primary text-white shadow-sm shadow-primary/30 font-semibold'
                                : 'text-slate-600 dark:text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800/70 hover:text-slate-900 dark:hover:text-white' }}"
                        >
                            <span class="material-symbols-outlined shrink-0 text-[22px]">{{ $item['icono'] }}</span>
                            <span class="hide-on-collapse whitespace-nowrap truncate">{{ $item['nombre'] }}</span>
                        </a>
                    @endif
                @endforeach
            </nav>
        </div>

        {{-- Pie de usuario --}}
        <div class="mt-auto border-t border-slate-200 dark:border-slate-800 pt-3">
            <div class="flex items-center justify-between gap-2 px-1.5 py-1 center-on-collapse">
                <div class="flex items-center gap-3 min-w-0">
                    <div class="flex h-9 w-9 shrink-0 items-center justify-center rounded-full bg-primary text-white font-bold text-sm shadow-sm">
                        {{ strtoupper(substr($usuario->name ?? 'U', 0, 1)) }}
                    </div>

                    <div class="hide-on-collapse flex flex-col min-w-0">
                        <span class="text-sm font-bold text-slate-900 dark:text-white truncate">{{ $usuario->name ?? 'Usuario' }}</span>
                        <span class="text-[11px] text-slate-500 dark:text-slate-400 truncate">{{ $usuario->email ?? '' }}</span>
                        <div class="mt-1">
                            @if ($rol === 'admin')
                                <span class="inline-flex rounded-md bg-primary/15 px-2 py-0.5 text-[10px] font-bold uppercase text-primary">Administrador</span>
                            @elseif ($rol === 'veterinario')
                                <span class="inline-flex rounded-md bg-amber-500/15 px-2 py-0.5 text-[10px] font-bold uppercase text-amber-600 dark:text-amber-400">Veterinario</span>
                            @else
                                <span class="inline-flex rounded-md bg-sky-500/15 px-2 py-0.5 text-[10px] font-bold uppercase text-sky-600 dark:text-sky-400">Vaquero</span>
                            @endif
                        </div>
                    </div>
                </div>

                <button
                    type="button"
                    @click="modalLogout = true"
                    class="hide-on-collapse rounded-lg p-1.5 text-slate-400 hover:bg-red-50 dark:hover:bg-red-500/10 hover:text-red-600 dark:hover:text-red-400 transition-colors shrink-0"
                    title="Cerrar sesión"
                >
                    <span class="material-symbols-outlined text-[20px]">logout</span>
                </button>
            </div>
        </div>
    </div>
</aside>
