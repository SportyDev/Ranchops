<div
    x-data="{
        abierto: {{ $errors->any() ? 'true' : 'false' }},
        modo: 'crear',
        enviando: false,
        animalesLista: @js($animales),
        busquedaAnimal: '',
        dropdownAbierto: false,
        form: {
            id: null,
            animal_id: @js(old('animal_id', '')),
            fecha_servicio: @js(old('fecha_servicio', now()->format('Y-m-d'))),
            metodo: @js(old('metodo', 'Inseminación Artificial')),
            toro_semen: @js(old('toro_semen', '')),
            estado: @js(old('estado', 'observacion')),
            fecha_parto_estimada: @js(old('fecha_parto_estimada', ''))
        },
        get actionUrl() {
            return this.modo === 'editar' ? `/reproduccion/${this.form.id}` : '{{ route('reproduccion.store') }}';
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
        calcularParto() {
            if (this.form.estado === 'gestante' && this.form.fecha_servicio) {
                const fecha = new Date(this.form.fecha_servicio + 'T00:00:00');
                fecha.setDate(fecha.getDate() + 283);
                this.form.fecha_parto_estimada = fecha.toISOString().slice(0, 10);
            } else if (this.form.estado !== 'gestante') {
                this.form.fecha_parto_estimada = '';
            }
        },
        abrir(detalle) {
            this.enviando = false;
            this.dropdownAbierto = false;
            this.modo = detalle.modo;

            if (detalle.modo === 'editar' && detalle.registro) {
                this.form = { ...detalle.registro };
                const encontrada = this.animalesLista.find(a => String(a.id) === String(this.form.animal_id));
                this.busquedaAnimal = encontrada
                    ? encontrada.arete + (encontrada.nombre ? ' — ' + encontrada.nombre : '')
                    : '';
            } else {
                this.busquedaAnimal = '';
                this.form = {
                    id: null,
                    animal_id: '',
                    fecha_servicio: new Date().toISOString().slice(0, 10),
                    metodo: 'Inseminación Artificial',
                    toro_semen: '',
                    estado: 'observacion',
                    fecha_parto_estimada: ''
                };
            }
            this.abierto = true;
        }
    }"
    @abrir-modal-reproduccion.window="abrir($event.detail)"
    @keydown.escape.window="if (!enviando) abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    style="display: none;"
>
    <div @click="if (!enviando) abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-xl overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-4">
                <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[22px]">event</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="modo === 'editar' ? 'Editar Servicio Reproductivo' : 'Registrar Servicio Reproductivo'"></h3>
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

            {{-- Buscador dinámico de vaca --}}
            <div class="relative" @click.away="dropdownAbierto = false">
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">
                    Vaca (Arete o Nombre) *
                </label>

                <input type="hidden" name="animal_id" x-model="form.animal_id">

                <div class="relative">
                    <span class="material-symbols-outlined absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-[20px]">search</span>
                    <input
                        type="text"
                        x-model="busquedaAnimal"
                        @focus="dropdownAbierto = true"
                        @input="form.animal_id = ''; dropdownAbierto = true"
                        placeholder="Escribe el arete o nombre de la hembra..."
                        autocomplete="off"
                        required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 pl-10 pr-10 py-2.5 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary"
                    >
                    <button
                        type="button"
                        x-show="busquedaAnimal.length > 0"
                        @click="limpiarAnimal()"
                        class="absolute right-3 top-1/2 -translate-y-1/2 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200"
                    >
                        <span class="material-symbols-outlined text-[18px]">close</span>
                    </button>
                </div>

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
                        No se encontraron hembras con ese ID o nombre.
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Fecha de Servicio *</label>
                    <input type="date" name="fecha_servicio" x-model="form.fecha_servicio" @change="calcularParto()" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Método *</label>
                    <select name="metodo" x-model="form.metodo" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        <option value="Inseminación Artificial">Inseminación Artificial</option>
                        <option value="Monta Natural">Monta Natural</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Toro o Clave de Semen</label>
                <input type="text" name="toro_semen" x-model="form.toro_semen" placeholder="Ej. Semen Holstein H-12 / Toro Rex"
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Estado *</label>
                    <select name="estado" x-model="form.estado" @change="calcularParto()" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        <option value="observacion">En Observación</option>
                        <option value="gestante">Gestante Confirmada</option>
                        <option value="vacia">Vacía / Falló</option>
                    </select>
                </div>

                <div x-show="form.estado === 'gestante'">
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Parto Estimado (+283 días)</label>
                    <input type="date" name="fecha_parto_estimada" x-model="form.fecha_parto_estimada"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-5">
                <button type="button" @click="abierto = false" :disabled="enviando"
                    class="inline-flex min-w-[115px] items-center justify-center rounded-xl border border-slate-300 dark:border-slate-700 px-6 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 whitespace-nowrap transition-colors">
                    Cancelar
                </button>
                <button type="submit" :disabled="enviando"
                    class="inline-flex min-w-[115px] items-center justify-center gap-2 rounded-xl bg-primary px-6 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 disabled:opacity-60 disabled:cursor-wait whitespace-nowrap transition-all">
                    <span x-show="enviando" class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                    <span x-text="enviando ? 'Guardando...' : (modo === 'editar' ? 'Actualizar' : 'Guardar')"></span>
                </button>
            </div>
        </form>
    </div>
</div>
