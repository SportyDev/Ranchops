@extends('layouts.app')

@section('titulo', 'Finanzas')
@section('titulo_pagina', 'Finanzas y Comercialización')
@section('subtitulo_pagina', 'Balance general, ingresos por ventas y control de gastos operativos')

@section('acciones_cabecera')
    <div class="flex items-center gap-2">
        <button
            type="button"
            @click="$dispatch('abrir-modal-finanzas', { tipo: 'gasto' })"
            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl border border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/40 px-4 py-2.5 text-sm font-semibold text-rose-700 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/40 transition-all"
        >
            <span class="material-symbols-outlined text-[18px]">remove</span>
            <span class="hidden sm:inline">Registrar Gasto</span>
        </button>

        <button
            type="button"
            @click="$dispatch('abrir-modal-finanzas', { tipo: 'ingreso' })"
            class="inline-flex items-center gap-1.5 whitespace-nowrap rounded-xl bg-emerald-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-emerald-600/25 hover:bg-emerald-500 transition-all"
        >
            <span class="material-symbols-outlined text-[18px]">add</span>
            <span class="hidden sm:inline">Registrar Ingreso</span>
        </button>
    </div>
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

    {{-- Balance General del Mes --}}
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-5">
        {{-- Ingresos --}}
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 border-l-4 border-l-emerald-500 bg-white dark:bg-slate-900 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Ingresos (Este Mes)</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">
                ${{ number_format($balance['ingresos'], 2) }} <span class="text-xs font-medium text-slate-400">MXN</span>
            </p>
            <div class="mt-3 space-y-1 border-t border-slate-100 dark:border-slate-800 pt-2.5 text-xs text-slate-500 dark:text-slate-400">
                <div class="flex justify-between">
                    <span>Leche:</span>
                    <strong class="text-slate-700 dark:text-slate-300">${{ number_format($balance['leche'], 2) }}</strong>
                </div>
                <div class="flex justify-between">
                    <span>Venta Ganado:</span>
                    <strong class="text-slate-700 dark:text-slate-300">${{ number_format($balance['venta_ganado'], 2) }}</strong>
                </div>
            </div>
        </div>

        {{-- Gastos --}}
        <div class="rounded-2xl border border-slate-200 dark:border-slate-800 border-l-4 border-l-rose-500 bg-white dark:bg-slate-900 p-5 shadow-sm">
            <p class="text-xs font-semibold uppercase tracking-wider text-slate-500 dark:text-slate-400">Gastos Operativos (Este Mes)</p>
            <p class="mt-2 text-2xl font-extrabold text-slate-900 dark:text-white">
                ${{ number_format($balance['gastos'], 2) }} <span class="text-xs font-medium text-slate-400">MXN</span>
            </p>
            <div class="mt-3 space-y-1 border-t border-slate-100 dark:border-slate-800 pt-2.5 text-xs text-slate-500 dark:text-slate-400">
                <div class="flex justify-between">
                    <span>Alimento / Veterinaria:</span>
                    <strong class="text-slate-700 dark:text-slate-300">${{ number_format($balance['alimento'] + $balance['veterinaria'], 2) }}</strong>
                </div>
                <div class="flex justify-between">
                    <span>Nómina / Otros:</span>
                    <strong class="text-slate-700 dark:text-slate-300">${{ number_format($balance['nomina_otros'], 2) }}</strong>
                </div>
            </div>
        </div>

        {{-- Utilidad Neta --}}
        <div class="rounded-2xl border border-primary/20 dark:border-primary/30 bg-primary/5 dark:bg-primary/10 p-5 shadow-sm flex flex-col justify-between">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-primary">Utilidad Neta (Este Mes)</p>
                <p class="mt-2 text-2xl font-extrabold {{ $balance['utilidad'] >= 0 ? 'text-primary dark:text-white' : 'text-rose-600 dark:text-rose-400' }}">
                    {{ $balance['utilidad'] < 0 ? '-' : '' }}${{ number_format(abs($balance['utilidad']), 2) }}
                    <span class="text-xs font-medium text-slate-500 dark:text-slate-400">MXN</span>
                </p>
            </div>
            <div class="mt-3 flex items-center justify-between border-t border-primary/15 pt-2.5 text-xs">
                <span class="text-slate-600 dark:text-slate-400">Margen de ganancia:</span>
                <span class="inline-flex items-center rounded-full px-2.5 py-0.5 font-bold {{ $balance['margen'] >= 0 ? 'bg-emerald-500/15 text-emerald-700 dark:text-emerald-400' : 'bg-rose-500/15 text-rose-700 dark:text-rose-400' }}">
                    {{ number_format($balance['margen'], 1) }}%
                </span>
            </div>
        </div>
    </div>

    {{-- Barra de filtros --}}
    <form method="GET" action="{{ route('finanzas.index') }}" class="mb-5 rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-4 shadow-sm">
        <div class="flex flex-col lg:flex-row lg:items-center gap-3">
            <div class="relative flex-1">
                <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar concepto o categoría..."
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 pl-10 pr-4 py-2.5 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                >
            </div>

            <select name="tipo" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 pl-3.5 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Tipo: Todos</option>
                <option value="ingreso" @selected(request('tipo') === 'ingreso')>Solo Ingresos</option>
                <option value="gasto" @selected(request('tipo') === 'gasto')>Solo Gastos</option>
            </select>

            <select name="categoria" class="rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 pl-3.5 pr-9 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <option value="">Categoría: Todas</option>
                @foreach (['Leche', 'Venta Ganado', 'Alimento', 'Veterinaria', 'Nómina', 'Otros'] as $cat)
                    <option value="{{ $cat }}" @selected(request('categoria') === $cat)>{{ $cat }}</option>
                @endforeach
            </select>

            <div class="flex items-center gap-2">
                <input type="date" name="desde" value="{{ request('desde') }}" title="Desde"
                    class="w-full sm:w-auto rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 px-3 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
                <input type="date" name="hasta" value="{{ request('hasta') }}" title="Hasta"
                    class="w-full sm:w-auto rounded-xl border-slate-300 dark:border-slate-700 bg-slate-50 dark:bg-slate-800/60 py-2.5 px-3 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary">
            </div>

            <div class="flex items-center gap-2 shrink-0">
                <button
                    type="submit"
                    title="Aplicar filtros"
                    class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-primary text-white shadow-sm shadow-primary/25 hover:opacity-95 transition-all"
                >
                    <span class="material-symbols-outlined text-[20px]">search</span>
                </button>

                @if (request()->hasAny(['buscar', 'tipo', 'categoria', 'desde', 'hasta']))
                    <a
                        href="{{ route('finanzas.index') }}"
                        title="Limpiar filtros"
                        class="inline-flex h-10 w-10 items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800 transition-colors"
                    >
                        <span class="material-symbols-outlined text-[20px]">restart_alt</span>
                    </a>
                @endif
            </div>
        </div>
    </form>

    @include('finanzas._tabla')
@endsection

@section('modales')
    @include('finanzas._modal-formulario')
@endsection
