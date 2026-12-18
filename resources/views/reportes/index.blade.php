@extends('layouts.app')

@section('titulo', 'Reportes y Auditoría')
@section('titulo_pagina', 'Reportes y Auditoría')
@section('subtitulo_pagina', 'Generación de documentos y exportación de datos operativos y financieros')

@section('acciones_cabecera')
    <button
        type="button"
        @click="$dispatch('abrir-modal-reporte')"
        class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm shadow-primary/30 hover:opacity-95 transition-all"
    >
        <span class="material-symbols-outlined text-[20px]">tune</span>
        <span>Reporte Personalizado</span>
    </button>
@endsection

@section('contenido')
    @php
        $tarjetasRapidas = [
            [
                'clave' => 'inventario',
                'nombre' => 'Censo de Ganado',
                'desc' => 'Listado completo de animales activos, razas, edades y estado actual.',
                'icono' => 'view_list',
                'color' => 'bg-primary/10 text-primary',
            ],
            [
                'clave' => 'produccion',
                'nombre' => 'Producción Lechera',
                'desc' => 'Rendimiento, turnos de ordeña y totales registrados en el rancho.',
                'icono' => 'water_drop',
                'color' => 'bg-sky-500/10 text-sky-600 dark:text-sky-400',
            ],
            [
                'clave' => 'salud',
                'nombre' => 'Historial Sanitario',
                'desc' => 'Tratamientos activos, vacunas por lote y costos médicos generados.',
                'icono' => 'mixture_med',
                'color' => 'bg-amber-500/10 text-amber-600 dark:text-amber-400',
            ],
        ];
    @endphp

    {{-- Sección: Exportación Rápida (3 columnas simétricas) --}}
    <div class="mb-6">
        <h2 class="mb-3 text-sm font-bold text-slate-800 dark:text-slate-200">Exportación Rápida</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            @foreach ($tarjetasRapidas as $card)
                <div class="flex flex-col justify-between rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 p-5 shadow-sm">
                    <div>
                        <div class="flex items-center gap-3">
                            <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl {{ $card['color'] }}">
                                <span class="material-symbols-outlined text-[22px]">{{ $card['icono'] }}</span>
                            </div>
                            <h3 class="text-sm font-bold text-slate-900 dark:text-white">{{ $card['nombre'] }}</h3>
                        </div>
                        <p class="mt-3 text-xs leading-relaxed text-slate-500 dark:text-slate-400">
                            {{ $card['desc'] }}
                        </p>
                    </div>

                    <div class="mt-5 grid grid-cols-2 gap-2.5">
                        <a
                            href="{{ route('reportes.exportar_pdf', $card['clave']) }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-rose-200 dark:border-rose-800/60 bg-rose-50 dark:bg-rose-950/40 px-3 py-2 text-xs font-semibold text-rose-700 dark:text-rose-400 hover:bg-rose-100 dark:hover:bg-rose-900/40 transition-colors"
                        >
                            <span class="material-symbols-outlined text-[16px]">picture_as_pdf</span>
                            <span>PDF</span>
                        </a>
                        <a
                            href="{{ route('reportes.exportar', $card['clave']) }}"
                            class="inline-flex items-center justify-center gap-1.5 rounded-xl border border-emerald-200 dark:border-emerald-800/60 bg-emerald-50 dark:bg-emerald-950/40 px-3 py-2 text-xs font-semibold text-emerald-700 dark:text-emerald-400 hover:bg-emerald-100 dark:hover:bg-emerald-900/40 transition-colors"
                        >
                            <span class="material-symbols-outlined text-[16px]">table_view</span>
                            <span>Excel</span>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    {{-- Encabezado + Buscador del Archivo Histórico --}}
    <div class="mb-3 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
        <h2 class="text-sm font-bold text-slate-800 dark:text-slate-200">Archivo Histórico</h2>

        <form method="GET" action="{{ route('reportes.index') }}" class="flex items-center gap-2">
            <div class="relative flex-1 sm:w-64">
                <span class="material-symbols-outlined absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-[18px]">search</span>
                <input
                    type="text"
                    name="buscar"
                    value="{{ request('buscar') }}"
                    placeholder="Buscar reporte..."
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 pl-9 pr-3 py-2 text-xs text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                >
            </div>
            <button
                type="submit"
                title="Buscar en historial"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl bg-primary text-white shadow-sm hover:opacity-95 transition-all"
            >
                <span class="material-symbols-outlined text-[18px]">search</span>
            </button>
            @if (request()->filled('buscar'))
                <a
                    href="{{ route('reportes.index') }}"
                    title="Limpiar búsqueda"
                    class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-900 text-slate-600 dark:text-slate-300 hover:bg-slate-100 dark:hover:bg-slate-800"
                >
                    <span class="material-symbols-outlined text-[18px]">restart_alt</span>
                </a>
            @endif
        </form>
    </div>

    {{-- Tabla de historial --}}
    @include('reportes._tabla-historial')
@endsection

@section('modales')
    @include('reportes._modal-personalizado')
@endsection
