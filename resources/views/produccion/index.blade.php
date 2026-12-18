@extends('layouts.app')

@section('titulo', 'Producción de Leche')
@section('titulo_pagina', 'Producción de Leche')
@section('subtitulo_pagina', 'Registro diario de ordeña por turno y vaca')

@section('acciones_cabecera')
    @if (in_array(Auth::user()->role, ['admin', 'vaquero'], true))
        <button
            type="button"
            @click="$dispatch('abrir-modal-produccion', { modo: 'crear' })"
            class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-primary/30 hover:opacity-95 transition-all"
        >
            <span class="material-symbols-outlined text-[20px]">add</span>
            <span>Registrar Ordeña</span>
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

    {{-- Filtros, selector rápido de días y resumen discreto --}}
    <div class="mb-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm space-y-3">
        {{-- Selector rápido de días --}}
        <div class="flex flex-wrap items-center justify-between gap-3">
            <div class="flex flex-wrap items-center gap-1.5">
                @php
                    $periodos = [
                        ''       => 'Todo',
                        'hoy'    => 'Hoy',
                        'ayer'   => 'Ayer',
                        'semana' => 'Últimos 7 días',
                        'mes'    => 'Este mes',
                    ];
                @endphp
                @foreach ($periodos as $clave => $etiqueta)
                    @php $activo = ($periodo ?? '') === $clave && !request()->hasAny(['desde', 'hasta']); @endphp
                    <a
                        href="{{ route('produccion.index', array_filter(['periodo' => $clave, 'turno' => request('turno'), 'buscar' => request('buscar')])) }}"
                        class="rounded-lg px-3 py-1.5 text-xs font-semibold transition-colors {{ $activo
                            ? 'bg-primary text-white shadow-sm'
                            : 'bg-slate-100 dark:bg-slate-800 text-slate-600 dark:text-slate-300 hover:bg-slate-200 dark:hover:bg-slate-700' }}"
                    >
                        {{ $etiqueta }}
                    </a>
                @endforeach
            </div>

            {{-- Resumen discreto en una línea --}}
            <div class="flex flex-wrap items-center gap-x-4 gap-y-1 text-xs text-slate-500 dark:text-slate-400">
                <span>Total: <strong class="text-slate-900 dark:text-white">{{ number_format($resumen['total_litros'], 2) }} L</strong></span>
                <span>•</span>
                <span>Mañana: <strong class="text-amber-600 dark:text-amber-400">{{ number_format($resumen['manana'], 2) }} L</strong></span>
                <span>•</span>
                <span>Tarde: <strong class="text-indigo-600 dark:text-indigo-400">{{ number_format($resumen['tarde'], 2) }} L</strong></span>
                <span>•</span>
                <span>Registros: <strong class="text-slate-800 dark:text-slate-200">{{ $resumen['registros'] }}</strong></span>
            </div>
        </div>

        {{-- Formulario de filtros detallados --}}
        <form method="GET" action="{{ route('produccion.index') }}" class="flex flex-col lg:flex-row lg:items-center gap-3 border-t border-slate-100 dark:border-slate-800 pt-3">
            <div class="flex items-center gap-2">
                <input type="date" name="desde" value="{{ request('desde') }}" title="Desde"
                    class="w-full sm:w-auto rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2 px-3 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <span class="text-xs text-slate-400">a</span>
                <input type="date" name="hasta" value="{{ request('hasta') }}" title="Hasta"
                    class="w-full sm:w-auto rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2 px-3 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
            </div>

            <select name="turno" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2 pl-3 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Turno: Todos</option>
                <option value="manana" @selected(request('turno') === 'manana')>Mañana</option>
                <option value="tarde" @selected(request('turno') === 'tarde')>Tarde</option>
            </select>

            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                <input type="text" name="buscar" value="{{ request('buscar') }}" placeholder="Buscar arete o nombre..."
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 pl-10 pr-4 py-2 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div class="flex items-center gap-2">
                <button type="submit" class="inline-flex items-center justify-center whitespace-nowrap rounded-xl bg-primary px-5 py-2 text-sm font-semibold text-white hover:opacity-95 transition-all">
                    Filtrar
                </button>
                @if (request()->hasAny(['periodo', 'desde', 'hasta', 'turno', 'buscar']))
                    <a href="{{ route('produccion.index') }}" class="inline-flex items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 p-2 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800" title="Limpiar filtros">
                        <span class="material-symbols-outlined text-[20px]">restart_alt</span>
                    </a>
                @endif
            </div>
        </form>
    </div>

    {{-- Tabla --}}
    @include('produccion._tabla')
@endsection

@section('modales')
    @if (in_array(Auth::user()->role, ['admin', 'vaquero'], true))
        @include('produccion._modal-formulario')
    @endif

    @if (Auth::user()->role === 'admin')
        @include('produccion._modal-eliminar')
    @endif
@endsection
