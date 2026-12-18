@php
    $esAdmin = Auth::user()->role === 'admin';
    $modulosConstructor = [
        ['clave' => 'inventario',   'nombre' => 'Inventario',   'icono' => 'view_list'],
        ['clave' => 'produccion',   'nombre' => 'Producción',   'icono' => 'water_drop'],
        ['clave' => 'salud',        'nombre' => 'Salud',        'icono' => 'mixture_med'],
        ['clave' => 'reproduccion', 'nombre' => 'Reproducción', 'icono' => 'event'],
    ];
    if ($esAdmin) {
        $modulosConstructor[] = ['clave' => 'finanzas', 'nombre' => 'Finanzas', 'icono' => 'payments'];
    }
@endphp

<div
    x-data="{
        abierto: {{ $errors->any() ? 'true' : 'false' }},
        categoria: @js(old('categoria', 'inventario')),
        formato: @js(old('formato', 'pdf')),
        desde: @js(old('desde', '')),
        hasta: @js(old('hasta', '')),
        estado: @js(old('estado', '')),
        buscar: @js(old('buscar', ''))
    }"
    @abrir-modal-reporte.window="abierto = true"
    @keydown.escape.window="abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    style="display: none;"
>
    <div @click="abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-2xl overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        {{-- Cabecera --}}
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[22px]">analytics</span>
                </div>
                <div>
                    <h3 class="text-base font-bold text-slate-900 dark:text-white">Constructor de Reportes</h3>
                    <p class="text-xs text-slate-500 dark:text-slate-400">Configura los filtros exactos para tu exportación de datos.</p>
                </div>
            </div>
            <button type="button" @click="abierto = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form method="POST" action="{{ route('reportes.personalizado') }}" class="p-6 space-y-5 max-h-[82vh] overflow-y-auto">
            @csrf
            <input type="hidden" name="categoria" x-model="categoria">

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/40 p-3 text-xs text-red-700 dark:text-red-300">
                    {{ $errors->first() }}
                </div>
            @endif

            {{-- 1. Selecciona el Módulo Base --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2.5">1. Selecciona el Módulo Base</label>
                <div class="flex flex-wrap sm:flex-nowrap gap-2.5">
                    @foreach ($modulosConstructor as $mod)
                        <button
                            type="button"
                            @click="categoria = '{{ $mod['clave'] }}'"
                            :class="categoria === '{{ $mod['clave'] }}'
                                ? 'border-primary bg-primary/5 dark:bg-primary/15 text-primary ring-1 ring-primary'
                                : 'border-slate-200 dark:border-slate-700 text-slate-600 dark:text-slate-400 hover:border-slate-300 dark:hover:border-slate-600'"
                            class="flex flex-1 min-w-[90px] flex-col items-center justify-center gap-1.5 rounded-xl border p-3 text-xs font-semibold transition-all"
                        >
                            <span class="material-symbols-outlined text-[22px]">{{ $mod['icono'] }}</span>
                            <span>{{ $mod['nombre'] }}</span>
                        </button>
                    @endforeach
                </div>
            </div>


            {{-- Rango de fechas --}}
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 rounded-xl bg-slate-50 dark:bg-slate-800/50 p-4 border border-slate-100 dark:border-slate-800">
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1.5">Fecha Desde</label>
                    <input type="date" name="desde" x-model="desde"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>
                <div>
                    <label class="block text-xs font-semibold text-slate-600 dark:text-slate-400 mb-1.5">Fecha Hasta</label>
                    <input type="date" name="hasta" x-model="hasta"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>
            </div>

            {{-- 2. Filtros Adicionales --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2.5">2. Filtros Adicionales (Opcional)</label>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <select name="estado" x-model="estado" :disabled="categoria !== 'inventario'"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-700 dark:text-slate-200 focus:border-primary focus:ring-primary disabled:opacity-50">
                        <option value="">Estado del Animal: Cualquiera</option>
                        <option value="En Ordeña">En Ordeña</option>
                        <option value="Lactante">Lactante</option>
                        <option value="Gestante">Gestante</option>
                        <option value="Seca">Seca</option>
                        <option value="Becerro/a">Becerro/a</option>
                        <option value="Toro">Toro</option>
                    </select>

                    <input type="text" name="buscar" x-model="buscar" placeholder="Filtrar por ID, Arete o Concepto..."
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>
            </div>

            {{-- 3. Formato de Salida --}}
            <div>
                <label class="block text-xs font-bold text-slate-700 dark:text-slate-300 mb-2.5">3. Formato de Salida</label>
                <div class="flex flex-wrap items-center gap-6">
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                        <input type="radio" name="formato" value="pdf" x-model="formato" class="text-primary focus:ring-primary">
                        <span class="material-symbols-outlined text-[18px] text-rose-600 dark:text-rose-400">picture_as_pdf</span>
                        <span>Documento PDF</span>
                    </label>
                    <label class="inline-flex items-center gap-2 text-sm text-slate-700 dark:text-slate-300 cursor-pointer">
                        <input type="radio" name="formato" value="csv" x-model="formato" class="text-primary focus:ring-primary">
                        <span class="material-symbols-outlined text-[18px] text-emerald-600 dark:text-emerald-400">table_view</span>
                        <span>Hoja de Excel (CSV)</span>
                    </label>
                </div>
            </div>

            {{-- Botones --}}
            <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-5">
                <button type="button" @click="abierto = false"
                    class="inline-flex min-w-[115px] items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 px-6 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 whitespace-nowrap transition-colors">
                    Cancelar
                </button>
                <button type="submit"
                    class="inline-flex items-center justify-center gap-2 rounded-xl bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 whitespace-nowrap transition-all">
                    <span class="material-symbols-outlined text-[18px]">download</span>
                    <span>Generar y Descargar</span>
                </button>
            </div>
        </form>
    </div>
</div>
