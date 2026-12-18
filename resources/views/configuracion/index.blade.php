@extends('layouts.app')

@section('titulo', 'Configuración')
@section('titulo_pagina', 'Configuración de Usuarios')
@section('subtitulo_pagina', 'Administración de cuentas, roles de acceso y contraseñas')

@section('acciones_cabecera')
    <button
        type="button"
        @click="$dispatch('abrir-modal-usuario', { modo: 'crear' })"
        class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-primary/30 hover:opacity-95 transition-all"
    >
        <span class="material-symbols-outlined text-[20px]">person_add</span>
        <span>Nuevo Usuario</span>
    </button>
@endsection

@section('contenido')
    @if (session('exito'))
        <div
            x-data="{ visible: true }"
            x-show="visible"
            x-transition
            class="mb-5 flex items-center justify-between rounded-xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50 dark:bg-emerald-950/40 px-4 py-3 text-sm text-emerald-800 dark:text-emerald-300"
        >
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">check_circle</span>
                <span>{{ session('exito') }}</span>
            </div>
            <button type="button" @click="visible = false" class="hover:opacity-70">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    @if (session('error'))
        <div
            x-data="{ visible: true }"
            x-show="visible"
            x-transition
            class="mb-5 flex items-center justify-between rounded-xl border border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/40 px-4 py-3 text-sm text-rose-800 dark:text-rose-300"
        >
            <div class="flex items-center gap-2">
                <span class="material-symbols-outlined text-[20px]">error</span>
                <span>{{ session('error') }}</span>
            </div>
            <button type="button" @click="visible = false" class="hover:opacity-70">
                <span class="material-symbols-outlined text-[18px]">close</span>
            </button>
        </div>
    @endif

    {{-- Barra de filtros + resumen discreto --}}
    <form method="GET" action="{{ route('configuracion.index') }}" class="mb-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar por nombre o correo electrónico..."
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 pl-10 pr-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                >
            </div>

            <select name="role" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 pl-3.5 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Rol: Todos</option>
                <option value="admin" @selected(request('role') === 'admin')>Administrador</option>
                <option value="veterinario" @selected(request('role') === 'veterinario')>Veterinario</option>
                <option value="vaquero" @selected(request('role') === 'vaquero')>Vaquero</option>
            </select>

            <div class="flex items-center gap-2 shrink-0">
                <button
                    type="submit"
                    title="Aplicar filtros"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white shadow-sm shadow-primary/25 hover:opacity-95 transition-all"
                >
                    <span class="material-symbols-outlined text-[20px]">search</span>
                </button>

                @if (request()->hasAny(['buscar', 'role']))
                    <a
                        href="{{ route('configuracion.index') }}"
                        title="Limpiar filtros"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    >
                        <span class="material-symbols-outlined text-[20px]">restart_alt</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-slate-100 dark:border-slate-800 pt-2.5 text-xs text-slate-500 dark:text-slate-400">
            <span>Total usuarios: <strong class="text-slate-900 dark:text-white">{{ $resumen['total'] }}</strong></span>
            <span>•</span>
            <span>Administradores: <strong class="text-primary">{{ $resumen['admins'] }}</strong></span>
            <span>•</span>
            <span>Veterinarios: <strong class="text-sky-600 dark:text-sky-400">{{ $resumen['veterinarios'] }}</strong></span>
            <span>•</span>
            <span>Vaqueros: <strong class="text-emerald-600 dark:text-emerald-400">{{ $resumen['vaqueros'] }}</strong></span>
        </div>
    </form>

    @include('configuracion._tabla')
@endsection

@section('modales')
    @include('configuracion._modal-formulario')
    @include('configuracion._modal-eliminar')
@endsection
