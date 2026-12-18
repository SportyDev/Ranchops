@extends('layouts.app')

@section('titulo', 'Salud y Veterinaria')
@section('titulo_pagina', 'Salud y Veterinaria')
@section('subtitulo_pagina', 'Control clínico, tratamientos individuales, lotes y vacunación')

@section('acciones_cabecera')
    @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
        <button
            type="button"
            @click="$dispatch('abrir-modal-salud', { modo: 'crear' })"
            class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-primary/30 hover:opacity-95 transition-all"
        >
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Nuevo Registro Médico</span>
        </button>
    @endif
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

    {{-- Filtros + resumen discreto --}}
    <form method="GET" action="{{ route('salud.index') }}" class="mb-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar por arete, lote, diagnóstico o veterinario..."
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 pl-10 pr-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                >
            </div>

            <select name="categoria" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 pl-3.5 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Categoría: Todas</option>
                <option value="enfermedad" @selected(request('categoria') === 'enfermedad')>Enfermedad</option>
                <option value="vacuna" @selected(request('categoria') === 'vacuna')>Vacuna</option>
                <option value="revision" @selected(request('categoria') === 'revision')>Revisión</option>
            </select>

            <select name="estado" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 pl-3.5 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Estado: Todos</option>
                <option value="activo" @selected(request('estado') === 'activo')>En Tratamiento</option>
                <option value="programado" @selected(request('estado') === 'programado')>Programado</option>
                <option value="completado" @selected(request('estado') === 'completado')>Completado</option>
            </select>

            <div class="flex items-center gap-2 shrink-0">
                <button
                    type="submit"
                    title="Aplicar filtros"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white shadow-sm shadow-primary/25 hover:opacity-95 transition-all"
                >
                    <span class="material-symbols-outlined text-[20px]">search</span>
                </button>

                @if (request()->hasAny(['buscar', 'categoria', 'estado']))
                    <a
                        href="{{ route('salud.index') }}"
                        title="Limpiar filtros"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    >
                        <span class="material-symbols-outlined text-[20px]">restart_alt</span>
                    </a>
                @endif
            </div>
        </div>

        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-slate-100 dark:border-slate-800 pt-2.5 text-xs text-slate-500 dark:text-slate-400">
            <span>En tratamiento: <strong class="text-rose-600 dark:text-rose-400">{{ $resumen['activos'] }}</strong></span>
            <span>•</span>
            <span>Programados: <strong class="text-amber-600 dark:text-amber-400">{{ $resumen['programados'] }}</strong></span>
            <span>•</span>
            <span>Gasto del mes: <strong class="text-slate-900 dark:text-white">${{ number_format($resumen['gasto_mes'], 2) }} MXN</strong></span>
        </div>
    </form>

    @include('salud._tabla')
@endsection

@section('modales')
    @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
        @include('salud._modal-formulario')
        @include('salud._modal-eliminar')
    @endif
@endsection
