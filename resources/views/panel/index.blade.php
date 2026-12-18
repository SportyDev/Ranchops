@extends('layouts.app')

@section('titulo', 'Inicio')
@section('titulo_pagina', 'Resumen General')
@section('subtitulo_pagina', match ($rol) {
    'admin'       => 'Panel ejecutivo de la unidad ganadera',
    'veterinario' => 'Panel clínico, sanitario y reproductivo',
    default       => 'Panel operativo de ordeña diaria',
})

@section('acciones_cabecera')
    @if ($rol === 'vaquero')
        <a href="{{ route('produccion.index') }}"
            class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 transition-all">
            <span class="material-symbols-outlined text-[20px]">water_drop</span>
            <span>Ir a Ordeña</span>
        </a>
    @elseif ($rol === 'veterinario')
        <a href="{{ route('salud.index') }}"
            class="inline-flex items-center gap-2 whitespace-nowrap rounded-xl bg-primary px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 transition-all">
            <span class="material-symbols-outlined text-[20px]">medical_services</span>
            <span>Ir a Salud</span>
        </a>
    @endif
@endsection

@section('contenido')
    @if ($rol === 'admin')
        @include('panel._admin', $datos)
    @elseif ($rol === 'veterinario')
        @include('panel._veterinario', $datos)
    @else
        @include('panel._vaquero', $datos)
    @endif

    {{-- Chart.js CDN --}}
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.3/dist/chart.umd.min.js"></script>
@endsection
