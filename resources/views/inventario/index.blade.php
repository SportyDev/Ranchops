@extends('layouts.app')

@section('titulo', 'Inventario de Ganado')
@section('titulo_pagina', 'Inventario de Ganado')
@section('subtitulo_pagina', 'Control maestro, identificación por arete y estado productivo')

@section('acciones_cabecera')
    @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
        <button
            type="button"
            @click="$dispatch('abrir-modal-animal', { modo: 'crear' })"
            class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-primary/30 hover:opacity-95 transition-all"
        >
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Agregar Animal</span>
        </button>
    @endif
@endsection

@section('contenido')
    {{-- Alerta de éxito --}}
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

    {{-- Barra de filtros + contador discreto --}}
    <form method="GET" action="{{ route('inventario.index') }}" class="mb-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <div class="flex flex-col md:flex-row md:items-center gap-3">
            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar por arete o nombre..."
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 pl-10 pr-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                >
            </div>

            <select name="estado" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 pl-3.5 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Estado: Todos</option>
                @foreach ($estadosDisponibles as $est)
                    <option value="{{ $est }}" @selected(request('estado') === $est)>{{ $est }}</option>
                @endforeach
            </select>

            <select name="raza" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 pl-3.5 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Raza: Todas</option>
                @foreach ($razasDisponibles as $rz)
                    <option value="{{ $rz }}" @selected(request('raza') === $rz)>{{ $rz }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white hover:opacity-95 transition-all">
                    Filtrar
                </button>
                @if (request()->hasAny(['buscar', 'estado', 'raza']))
                    <a href="{{ route('inventario.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 p-2.5 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" title="Limpiar filtros">
                        <span class="material-symbols-outlined text-[20px]">restart_alt</span>
                    </a>
                @endif
            </div>
        </div>

        {{-- Resumen discreto en una sola línea --}}
        <div class="mt-3 flex flex-wrap items-center gap-x-4 gap-y-1 border-t border-slate-100 dark:border-slate-800 pt-2.5 text-xs text-slate-500 dark:text-slate-400">
            <span>Total: <strong class="text-slate-800 dark:text-slate-200">{{ $estadisticas['total'] }}</strong></span>
            <span>•</span>
            <span>En ordeña: <strong class="text-emerald-600 dark:text-emerald-400">{{ $estadisticas['en_ordena'] }}</strong></span>
            <span>•</span>
            <span>Gestantes: <strong class="text-violet-600 dark:text-violet-400">{{ $estadisticas['gestantes'] }}</strong></span>
            <span>•</span>
            <span>Becerros: <strong class="text-sky-600 dark:text-sky-400">{{ $estadisticas['becerros'] }}</strong></span>
        </div>
    </form>

    {{-- Tabla de animales --}}
    @include('inventario._tabla')
@endsection

@section('modales')
    @if (in_array(Auth::user()->role, ['admin', 'veterinario'], true))
        @include('inventario._modal-formulario')
    @endif

    @if (Auth::user()->role === 'admin')
        @include('inventario._modal-eliminar')
    @endif
@endsection
