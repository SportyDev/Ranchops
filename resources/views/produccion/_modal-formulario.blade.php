<div
    x-data="{
        abierto: {{ $errors->any() ? 'true' : 'false' }},
        modo: 'crear',
        enviando: false,
        form: {
            id: null,
            animal_id: @js(old('animal_id', '')),
            litros: @js(old('litros', '')),
            turno: @js(old('turno', now()->hour < 12 ? 'manana' : 'tarde')),
            fecha_registro: @js(old('fecha_registro', now()->format('Y-m-d\TH:i')))
        },
        get actionUrl() {
            return this.modo === 'editar' ? `/produccion/${this.form.id}` : '{{ route('produccion.store') }}';
        },
        abrir(detalle) {
            this.enviando = false;
            this.modo = detalle.modo;
            if (detalle.modo === 'editar' && detalle.registro) {
                this.form = { ...detalle.registro };
            } else {
                const ahora = new Date();
                const localIso = new Date(ahora.getTime() - ahora.getTimezoneOffset() * 60000).toISOString().slice(0, 16);
                this.form = {
                    id: null,
                    animal_id: '',
                    litros: '',
                    turno: ahora.getHours() < 12 ? 'manana' : 'tarde',
                    fecha_registro: localIso
                };
            }
            this.abierto = true;
        }
    }"
    @abrir-modal-produccion.window="abrir($event.detail)"
    @keydown.escape.window="if (!enviando) abierto = false"
    x-show="abierto"
    x-transition.opacity
    class="fixed inset-0 z-[100] flex items-center justify-center p-4 sm:p-6"
    style="display: none;"
>
    <div @click="if (!enviando) abierto = false" class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm"></div>

    <div class="relative z-10 w-full max-w-lg overflow-hidden rounded-2xl border border-slate-200 dark:border-slate-800 bg-white dark:bg-slate-900 shadow-2xl">
        <div class="flex items-center justify-between border-b border-slate-100 dark:border-slate-800 px-6 py-4">
            <div class="flex items-center gap-2.5">
                <div class="flex h-9 w-9 items-center justify-center rounded-xl bg-primary/10 text-primary">
                    <span class="material-symbols-outlined text-[20px]">water_drop</span>
                </div>
                <h3 class="text-base font-bold text-slate-900 dark:text-white" x-text="modo === 'editar' ? 'Editar Ordeña' : 'Registrar Ordeña'"></h3>
            </div>
            <button type="button" @click="if (!enviando) abierto = false" class="rounded-lg p-1 text-slate-400 hover:text-slate-600 dark:hover:text-slate-200">
                <span class="material-symbols-outlined">close</span>
            </button>
        </div>

        <form
            method="POST"
            :action="actionUrl"
            @submit="if (enviando) { $event.preventDefault(); return; } enviando = true;"
            class="p-6 space-y-4 max-h-[85vh] overflow-y-auto"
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

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Vaca Ordeñada *</label>
                <select name="animal_id" x-model="form.animal_id" required
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                    <option value="">Selecciona una vaca...</option>
                    @foreach ($animales as $vaca)
                        <option value="{{ $vaca->id }}">{{ $vaca->arete }} {{ $vaca->nombre ? '— ' . $vaca->nombre : '' }}</option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Litros (L) *</label>
                    <input type="number" step="0.01" min="0.1" max="999.99" name="litros" x-model="form.litros" required placeholder="Ej. 15.50"
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                </div>

                <div>
                    <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Turno *</label>
                    <select name="turno" x-model="form.turno" required
                        class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
                        <option value="manana">Mañana</option>
                        <option value="tarde">Tarde</option>
                    </select>
                </div>
            </div>

            <div>
                <label class="block text-xs font-semibold uppercase tracking-wide text-slate-600 dark:text-slate-400 mb-1.5">Fecha y Hora *</label>
                <input type="datetime-local" name="fecha_registro" x-model="form.fecha_registro" required
                    class="w-full rounded-xl border-slate-300 dark:border-slate-700 bg-white dark:bg-slate-800 text-sm text-slate-900 dark:text-white focus:border-primary focus:ring-primary">
            </div>

            <div class="flex items-center justify-end gap-3 border-t border-slate-100 dark:border-slate-800 pt-4">
                <button type="button" @click="abierto = false" :disabled="enviando"
                    class="rounded-xl border border-slate-300 dark:border-slate-700 px-5 py-2.5 text-sm font-semibold text-slate-700 dark:text-slate-300 hover:bg-slate-50 dark:hover:bg-slate-800 disabled:opacity-50 whitespace-nowrap">
                    Cancelar
                </button>
                <button type="submit" :disabled="enviando"
                    class="inline-flex items-center gap-2 rounded-xl bg-primary px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:opacity-95 disabled:opacity-60 disabled:cursor-wait whitespace-nowrap transition-all">
                    <span x-show="enviando" class="material-symbols-outlined animate-spin text-[18px]">sync</span>
                    <span x-text="enviando ? 'Guardando...' : (modo === 'editar' ? 'Actualizar' : 'Guardar Registro')"></span>
                </button>
            </div>
        </form>
    </div>
</div>
