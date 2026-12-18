<div
    x-data="{
        abierto: {{ $errors->any() ? 'true' : 'false' }},
        modo: 'crear',
        alcance: 'individual',
        enviando: false,
        animalesLista: @js($animales),
        busquedaAnimal: '',
        dropdownAbierto: false,
        form: {
            id: null,
            animal_id: @js(old('animal_id', '')),
            lote_nombre: @js(old('lote_nombre', '')),
            fecha: @js(old('fecha', now()->format('Y-m-d'))),
            categoria: @js(old('categoria', 'revision')),
            diagnostico_tratamiento: @js(old('diagnostico_tratamiento', '')),
            estado: @js(old('estado', 'activo')),
            veterinario: @js(old('veterinario', '')),
            costo: @js(old('costo', '0'))
        },
        get actionUrl() {
            return this.modo === 'editar' ? `/salud/\${this.form.id}` : '{{ route('salud.store') }}';
        },
        get animalesFiltrados() {
            const q = this.busquedaAnimal.trim().toLowerCase();
            if (!q) return this.animalesLista.slice(0, 8);
            return this.animalesLista
                .filter(a =>
                    (a.arete && a.arete.toLowerCase().includes(q)) ||
                    (a.nombre && a.nombre.toLowerCase().includes(q))
                )
                .slice(0, 8);
        },
        seleccionarAnimal(animal) {
            this.form.animal_id = String(animal.id);
            this.busquedaAnimal = animal.arete + (animal.nombre ? ' — ' + animal.nombre : '');
            this.dropdownAbierto = false;
        },
        limpiarAnimal() {
            this.form.animal_id = '';
            this.busquedaAnimal = '';
            this.dropdownAbierto = true;
        },
        abrir(detalle) {
            this.enviando = false;
            this.dropdownAbierto = false;
            this.modo = detalle.modo;

            if (detalle.modo === 'editar' && detalle.registro) {
                this.form = { ...detalle.registro };
                this.alcance = this.form.animal_id ? 'individual' : 'lote';

                const encontrado = this.animalesLista.find(a => String(a.id) === String(this.form.animal_id));
                this.busquedaAnimal = encontrado
                    ? encontrado.arete + (encontrado.nombre ? ' — ' + encontrado.nombre : '')
                    : '';
            } else {
                this.alcance = 'individual';
                this.busquedaAnimal = '';
                this.form = {
                    id: null,
                    animal_id: '',
                    lote_nombre: '',
                    fecha: new Date().toISOString().slice(0, 10),
                    categoria: 'revision',
                    diagnostico_tratamiento: '',
                    estado: 'activo',
                    veterinario: '',
                    costo: '0'
                };
            }
            this.abierto = true;
        },
        cambiarAlcance(tipo) {
            this.alcance = tipo;
            this.dropdownAbierto = false;
            if (tipo === 'individual') {
                this.form.lote_nombre = '';
            } else {
                this.form.animal_id = '';
                this.busquedaAnimal = '';
            }
        }
    }"
    @abrir-modal-salud.window="abrir($event.detail)"
    @keydown.escape.window="if (!enviando) abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    style="display: none;"
>
    <div @click="if (!enviando) abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        {{-- Cabecera --}}
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[22px]">medical_services</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="modo === 'editar' ? 'Editar Registro Médico' : 'Nuevo Registro Médico'"></h3>
            </div>
            <button type="button" @click="if (!enviando) abierto = false" class="rounded-lg p-1.5 text-slate-400 hover:bg-slate-100 dark:hover:bg-slate-800 hover:text-slate-600 dark:hover:text-slate-200 transition-colors">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form
            method="POST"
            :action="actionUrl"
            @submit="if (enviando) { $event.preventDefault(); return; } enviando = true;"
            class="p-6 space-y-5 max-h-[82vh] overflow-y-auto"
        >
            @csrf
            <template x-if="modo === 'editar'">
                <input type="hidden" name="_method" value="PUT">
            </template>

            @if ($errors->any())
                <div class="rounded-xl border border-red-200 dark:border-red-800 bg-red-50 dark:bg-red-950/40 p-3 text-xs text-red-700 dark:text-red-300">
                    <ul class="list-disc pl-4 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Tab  deslizante --}}
            <div class="rounded-full bg-slate-100 dark:bg-slate-800 p-1">
                <div class="relative flex items-center">
                    <span
                        class="pointer-events-none absolute inset-y-0 left-0 w-1/2 rounded-full bg-primary shadow-sm transition-transform duration-300 ease-in-out"
                        :style="alcance === 'lote' ? 'transform: translateX(100%)' : 'transform: translateX(0%)'"
                    ></span>

                    <button
                        type="button"
                        @click="cambiarAlcance('individual')"
                        :class="alcance === 'individual' ? 'text-white' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                        class="relative z-10 flex w-1/2 items-center justify-center gap-2 rounded-full py-2 text-xs font-semibold transition-colors duration-200"
                    >
                        <span class="material-symbols-outlined text-[16px]">pets</span>
                        <span>Animal Individual</span>
                    </button>

                    <button
                        type="button"
                        @click="cambiarAlcance('lote')"
                        :class="alcance === 'lote' ? 'text-white' : 'text-slate-600 dark:text-slate-400 hover:text-slate-900 dark:hover:text-white'"
                        class="relative z-10 flex w-1/2 items-center justify-center gap-2 rounded-full py-2 text-xs font-semibold transition-colors duration-200"
                    >
                        <span class="material-symbols-outlined text-[16px]">groups</span>
                        <span>Por Lote</span>
                    </button>
                </div>
            </div>


            {{-- Buscador dinámico de animal --}}
            <div x-show="alcance === 'individual'" class="relative" @click.away="dropdownAbierto = false">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">
                    Buscar Animal (Arete o Nombre)
                </label>

                <input type="hidden" name="animal_id" x-model="form.animal_id">

                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                    <input
                        type="text"
                        x-model="busquedaAnimal"
                        @focus="dropdownAbierto = true"
                        @input="form.animal_id = ''; dropdownAbierto = true"
                        placeholder="Escribe el ID de arete o nombre..."
                        autocomplete="off"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 pl-10 pr-10 py-2.5 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                    >
                    <button
                        type="button"
                        x-show="busquedaAnimal.length > 0"
                        @click="limpiarAnimal()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                        title="Limpiar selección"
                    >
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

                {{-- Lista desplegable de resultados --}}
                <div
                    x-show="dropdownAbierto"
                    x-transition
                    class="absolute z-30 mt-1.5 w-full overflow-hidden rounded-xl border border-slate-200 dark:border-slate-700 bg-white dark:bg-slate-800 shadow-lg max-h-52 overflow-y-auto"
                    style="display: none;"
                >
                    <template x-for="animal in animalesFiltrados" :key="animal.id">
                        <button
                            type="button"
                            @click="seleccionarAnimal(animal)"
                            class="flex w-full items-center justify-between px-4 py-2.5 text-left text-sm hover:bg-primary/10 dark:hover:bg-primary/20 transition-colors"
                            :class="String(form.animal_id) === String(animal.id) ? 'bg-primary/10 dark:bg-primary/20' : ''"
                        >
                            <div>
                                <span class="font-mono font-semibold text-slate-900 dark:text-white" x-text="animal.arete"></span>
                                <span class="ml-2 text-xs text-slate-500 dark:text-slate-400" x-text="animal.nombre || 'Sin nombre'"></span>
                            </div>
                            <span x-show="String(form.animal_id) === String(animal.id)" class="material-symbols-outlined text-[18px] text-primary">check</span>
                        </button>
                    </template>

                    <div x-show="animalesFiltrados.length === 0" class="px-4 py-3 text-center text-xs text-slate-500 dark:text-slate-400">
                        No se encontraron animales con ese ID o nombre.
                    </div>
                </div>
            </div>

            {{-- Campo de Lote --}}
            <div x-show="alcance === 'lote'" style="display: none;">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Nombre del Lote</label>
                <input type="text" name="lote_nombre" x-model="form.lote_nombre" placeholder="Ej. Todo el hato adulto / Lote Becerros"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Fecha *</label>
                    <input type="date" name="fecha" x-model="form.fecha" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Categoría *</label>
                    <select name="categoria" x-model="form.categoria" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        <option value="enfermedad">Enfermedad</option>
                        <option value="vacuna">Vacuna</option>
                        <option value="revision">Revisión</option>
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Estado *</label>
                    <select name="estado" x-model="form.estado" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        <option value="activo">En Tratamiento</option>
                        <option value="programado">Programado</option>
                        <option value="completado">Completado</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Diagnóstico o Procedimiento *</label>
                <input type="text" name="diagnostico_tratamiento" x-model="form.diagnostico_tratamiento" required placeholder="Ej. Desparasitación Ivermectina 1%"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Veterinario / Responsable</label>
                    <input type="text" name="veterinario" x-model="form.veterinario" placeholder="Ej. Dr. Alejandro Ríos"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Costo (MXN)</label>
                    <input type="number" step="0.01" min="0" name="costo" x-model="form.costo" placeholder="0.00"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-4">
                <button type="button" @click="abierto = false" :disabled="enviando"
                    class="rounded-xl border border-slate-300 dark:border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 whitespace-nowrap">
                    Cancelar
                </button>
                <button type="submit" :disabled="enviando"
                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 disabled:opacity-60 disabled:cursor-wait whitespace-nowrap transition-all">
                    <span x-show="enviando" class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                    <span x-text="enviando ? 'Guardando...' : (modo === 'editar' ? 'Actualizar' : 'Guardar')"></span>
                </button>
            </div>
        </form>
    </div>
</div>
