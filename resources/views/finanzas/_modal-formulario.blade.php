<div
    x-data="{
        abierto: {{ $errors->any() ? 'true' : 'false' }},
        enviando: false,
        categoriasPorTipo: @js($categorias),
        form: {
            tipo: @js(old('tipo', 'ingreso')),
            categoria: @js(old('categoria', 'Leche')),
            monto: @js(old('monto', '')),
            fecha: @js(old('fecha', now()->format('Y-m-d'))),
            descripcion: @js(old('descripcion', ''))
        },
        get listaCategorias() {
            return this.categoriasPorTipo[this.form.tipo] || [];
        },
        cambiarTipo(nuevoTipo) {
            this.form.tipo = nuevoTipo;
            this.form.categoria = this.categoriasPorTipo[nuevoTipo][0] || '';
        },
        abrir(detalle) {
            this.enviando = false;
            const tipoInicial = detalle?.tipo || 'ingreso';
            this.form = {
                tipo: tipoInicial,
                categoria: this.categoriasPorTipo[tipoInicial][0] || '',
                monto: '',
                fecha: new Date().toISOString().slice(0, 10),
                descripcion: ''
            };
            this.abierto = true;
        }
    }"
    @abrir-modal-finanzas.window="abrir($event.detail)"
    @keydown.escape.window="if (!enviando) abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    style="display: none;"
>
    <div @click="if (!enviando) abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl"
                    :class="form.tipo === 'ingreso' ? 'bg-emerald-500/15 text-emerald-600 dark:text-emerald-400' : 'bg-rose-500/15 text-rose-600 dark:text-rose-400'">
                    <span class="material-symbols-outlined text-[22px]" x-text="form.tipo === 'ingreso' ? 'trending_up' : 'trending_down'"></span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="form.tipo === 'ingreso' ? 'Registrar Ingreso' : 'Registrar Gasto'"></h3>
            </div>
            <button type="button" @click="if (!enviando) abierto = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form
            method="POST"
            action="{{ route('finanzas.store') }}"
            @submit="if (enviando) { $event.preventDefault(); return; } enviando = true;"
            class="p-6 space-y-5 max-h-[82vh] overflow-y-auto"
        >
            @csrf
            <input type="hidden" name="tipo" x-model="form.tipo">

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/40 p-3 text-xs text-red-700 dark:text-red-300">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Pastilla deslizante Ingreso / Gasto --}}
            <div class="rounded-full bg-slate-100 dark:bg-slate-800 p-1">
                <div class="relative flex items-center">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-0 w-1/2 rounded-full shadow-sm transition-all duration-300 ease-in-out"
                        :class="form.tipo === 'ingreso' ? 'bg-emerald-600' : 'bg-rose-600'"
                        :style="form.tipo === 'gasto' ? 'transform: translateX(100%)' : 'transform: translateX(0%)'"
                    ></span>

                    <button
                        type="button"
                        @click="cambiarTipo('ingreso')"
                        :class="form.tipo === 'ingreso' ? 'text-white' : 'text-slate-600 dark:text-slate-400'"
                        class="relative z-10 flex w-1/2 items-center justify-center gap-2 rounded-full py-2 text-xs font-semibold transition-colors"
                    >
                        <span class="material-symbols-outlined text-[16px]">add_circle</span>
                        <span>Ingreso</span>
                    </button>

                    <button
                        type="button"
                        @click="cambiarTipo('gasto')"
                        :class="form.tipo === 'gasto' ? 'text-white' : 'text-slate-600 dark:text-slate-400'"
                        class="relative z-10 flex w-1/2 items-center justify-center gap-2 rounded-full py-2 text-xs font-semibold transition-colors"
                    >
                        <span class="material-symbols-outlined text-[16px]">remove_circle</span>
                        <span>Gasto</span>
                    </button>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Categoría *</label>
                    <select name="categoria" x-model="form.categoria" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        <template x-for="cat in listaCategorias" :key="cat">
                            <option :value="cat" x-text="cat"></option>
                        </template>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Monto (MXN) *</label>
                    <input type="number" step="0.01" min="0.01" name="monto" x-model="form.monto" required placeholder="0.00"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Fecha *</label>
                <input type="date" name="fecha" x-model="form.fecha" required
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Concepto / Descripción *</label>
                <input type="text" name="descripcion" x-model="form.descripcion" required placeholder="Ej. Venta de leche semanal / Compra de alimento"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-5">
                <button type="button" @click="abierto = false" :disabled="enviando"
                    class="inline-flex min-w-[115px] items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 px-6 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 whitespace-nowrap transition-colors">
                    Cancelar
                </button>
                <button type="submit" :disabled="enviando"
                    class="inline-flex min-w-[115px] items-center justify-center gap-2 rounded-xl bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 disabled:opacity-60 disabled:cursor-wait whitespace-nowrap transition-all">
                    <span x-show="enviando" class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                    <span x-text="enviando ? 'Guardando...' : 'Guardar'"></span>
                </button>
            </div>
        </form>
    </div>
</div>
